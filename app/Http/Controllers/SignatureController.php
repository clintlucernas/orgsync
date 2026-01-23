<?php

namespace App\Http\Controllers;

use App\Models\OrgLetter;
use App\Models\SignatoryRouting;
use App\Models\Event;
use App\Models\User;
use App\Services\PdfSignatureService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SignatureController extends Controller
{
    private $signatureService;

    public function __construct(PdfSignatureService $signatureService)
    {
        $this->signatureService = $signatureService;
    }

    public function getPendingDocuments()
    {
        try {
            // Try to get user from session if Auth::user() doesn't work
            $user = Auth::user();
            
            if (!$user) {
                // Fallback: get user info from session
                $username = session('username');
                if ($username) {
                    $user = User::where('username', $username)->first();
                }
            }
            
            if (!$user) {
                Log::warning('User not authenticated in getPendingDocuments', [
                    'session_username' => session('username'),
                    'session_user_role' => session('user_role'),
                    'auth_check' => Auth::check(),
                ]);
                
                return response()->json([
                    'success' => true,
                    'documents' => [] // Return empty array instead of error
                ]);
            }
            
            // Get pending documents where this user is the current signatory
            $pendingRoutings = SignatoryRouting::where('signatory_user_id', $user->user_id)
                ->where('status', 'pending')
                ->with(['document.event', 'document.organization'])
                ->orderBy('created_at', 'desc')
                ->get();

            $documents = $pendingRoutings->map(function ($routing) {
                return [
                    'routing_id' => $routing->routing_id,
                    'document_id' => $routing->document_id,
                    'document_type' => $routing->document->document_type,
                    'event_name' => $routing->document->event?->event_name ?? 'N/A',
                    'organization_name' => $routing->document->organization?->organization_name ?? 'N/A',
                    'sequence_order' => $routing->sequence_order,
                    'created_at' => $routing->created_at->format('M d, Y'),
                    'original_file_path' => $routing->document->original_file_path,
                ];
            });

            return response()->json([
                'success' => true,
                'documents' => $documents
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching pending documents: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'session_username' => session('username'),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error fetching pending documents: ' . $e->getMessage()
            ], 500);
        }
    }

    public function signDocument(Request $request)
    {
        try {
            $request->validate([
                'routing_id' => 'required|exists:signatory_routing,routing_id',
                'x_position' => 'nullable|numeric',
                'y_position' => 'nullable|numeric',
                // Allow optional uploaded PNG/JPEG signature (transparent PNG recommended)
                'signature_file' => 'nullable|file|mimes:png,jpeg,jpg|max:2048',
            ]);

            $user = Auth::user();
            
            // Get the routing entry
            $routing = SignatoryRouting::with('document')->findOrFail($request->routing_id);

            // Verify this user is the signatory
            if ($routing->signatory_user_id !== $user->user_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not authorized to sign this document'
                ], 403);
            }

            // Verify status is pending
            if ($routing->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'This document is not pending your signature'
                ], 400);
            }

            $document = $routing->document;
            
            // Get the file path (use signed version if exists, otherwise original)
            $filePath = $document->signed_file_path ?? $document->original_file_path;
            $fullPath = storage_path('app/public/' . $filePath);

            if (!file_exists($fullPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document file not found'
                ], 404);
            }

            // Decide which signature source to send: uploaded file, data-URL (canvas), or fallback to box-signing
            $signedRelativePath = null;
            $savedSignatureImagePath = null;

            // Custom position based on provided x/y or sequence order fallback
            $customPosition = [
                'x' => $request->x_position ?? 50,
                'y' => $request->y_position ?? (50 + ($routing->sequence_order - 1) * 70),
                'page' => $request->input('page') ?? -1
            ];

            if ($request->hasFile('signature_file') || $request->filled('signature_image')) {
                // Normalize signature data (data URL)
                if ($request->hasFile('signature_file')) {
                    $file = $request->file('signature_file');
                    $mime = $file->getMimeType();
                    $contents = file_get_contents($file->getRealPath());
                    $signatureDataUrl = 'data:' . $mime . ';base64,' . base64_encode($contents);

                    // Persist uploaded file to storage/public/signatures/{user}
                    $ext = $file->getClientOriginalExtension() ?: 'png';
                    $filename = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                    $savePath = "signatures/{$user->user_id}/{$filename}";
                    Storage::disk('public')->put($savePath, $contents);
                    $savedSignatureImagePath = $savePath;
                } else {
                    // signature_image is a data URL from canvas
                    $signatureDataUrl = $request->signature_image;

                    // decode and persist
                    if (preg_match('/^data:(image\/\w+);base64,(.*)$/', $signatureDataUrl, $matches)) {
                        $mime = $matches[1];
                        $base64 = $matches[2];
                        $contents = base64_decode($base64);
                        $ext = strpos($mime, 'png') !== false ? 'png' : 'jpg';
                        $filename = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                        $savePath = "signatures/{$user->user_id}/{$filename}";
                        Storage::disk('public')->put($savePath, $contents);
                        $savedSignatureImagePath = $savePath;
                    } else {
                        throw new \Exception('Invalid signature image data');
                    }
                }

                // When using an image (uploaded or canvas), do not include signer name/date text under the image
                $signedRelativePath = $this->signatureService->embedSignatureWithRoleDetection(
                    $document->original_file_path,
                    $signatureDataUrl,
                    $user->first_name . ' ' . $user->last_name,
                    $routing->signatory_role,
                    now()->format('M d, Y'),
                    $customPosition,
                    false // includeSignerInfo = false for image signatures
                );

                if (!$signedRelativePath) {
                    throw new \Exception('Failed to embed signature image');
                }
            } else {
                // Use PHP signature service (text/drawn box) when no explicit image data was provided
                $signatureData = $this->signatureService->signDocument(
                    $fullPath,
                    $user->first_name . ' ' . $user->last_name,
                    $routing->signatory_role,
                    now()->format('Y-m-d H:i:s'),
                    -1, // Last page
                    $request->x_position ?? 50,
                    $request->y_position ?? (50 + ($routing->sequence_order - 1) * 70)
                );

                if (!$signatureData['success']) {
                    throw new \Exception('Signature error: ' . $signatureData['message']);
                }

                // Extract the signed file path relative to storage/app/public
                $signedFullPath = $signatureData['signed_document_path'];
                $signedRelativePath = str_replace(storage_path('app/public/'), '', $signedFullPath);
                $signedRelativePath = str_replace(storage_path('app/public\\'), '', $signedRelativePath);
                $signedRelativePath = str_replace('\\', '/', $signedRelativePath);

                // For non-image signing we may have signature hash returned by the service
                $signatureHash = $signatureData['signature_hash'] ?? null;
            }

            // Prepare signature hash (generate if not provided by the signing service)
            $signatureHash = $signatureData['signature_hash'] ?? null;
            if (!$signatureHash) {
                // use PdfSignatureService to produce a deterministic hash
                $signatureHash = $this->signatureService->generateSignatureHash(
                    $user->first_name . ' ' . $user->last_name,
                    $routing->signatory_role,
                    now()->format('M d, Y')
                );
            }

            // Update routing status and attach signature image path when available
            $updatePayload = [
                'status' => 'approved',
                'signature_hash' => $signatureHash,
                'signed_at' => now(),
            ];

            if (!empty($savedSignatureImagePath)) {
                $updatePayload['signature_image_path'] = $savedSignatureImagePath;
            }

            $routing->update($updatePayload);

            // Update event approval for this role (e.g., SAS) immediately
            if ($document->event) {
                $this->updateEventApprovalStatus($document->event, $routing->signatory_role);
            }

            // Update document with new signed path
            $document->update([
                'signed_file_path' => $signedRelativePath,
            ]);

            // If a signature image was saved, also attach it to the routing record (already done above) and return it
            $responseExtra = [];
            if (!empty($savedSignatureImagePath)) {
                $responseExtra['signature_image_path'] = $savedSignatureImagePath;
            }

            // Activate next signatory in sequence
            $nextRouting = SignatoryRouting::where('document_id', $document->document_id)
                ->where('sequence_order', $routing->sequence_order + 1)
                ->first();

            if ($nextRouting) {
                $nextRouting->update([
                    'status' => 'pending',
                    'notified_at' => now(),
                ]);
            } else {
                // All signatures complete
                $document->update(['status' => 'completed']);
                
                // Update event approval status based on role
                if ($document->event) {
                    $this->updateEventApprovalStatus($document->event, $routing->signatory_role);
                }
            }

            return response()->json(array_merge([
                'success' => true,
                'message' => 'Document signed successfully',
                'signature_hash' => $signatureHash,
            ], $responseExtra ?? []));

        } catch (\Exception $e) {
            Log::error('Error signing document: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error signing document: ' . $e->getMessage()
            ], 500);
        }
    }

    public function rejectDocument(Request $request)
    {
        try {
            $request->validate([
                'routing_id' => 'required|exists:signatory_routing,routing_id',
                'rejection_reason' => 'required|string|max:500',
            ]);

            $user = Auth::user();
            
            $routing = SignatoryRouting::with('document')->findOrFail($request->routing_id);

            // Verify authorization
            if ($routing->signatory_user_id !== $user->user_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not authorized to reject this document'
                ], 403);
            }

            if ($routing->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'This document is not pending your action'
                ], 400);
            }

            // Update routing
            $routing->update([
                'status' => 'rejected',
                'rejection_reason' => $request->rejection_reason,
                'signed_at' => now(),
            ]);

            // Mark document as rejected
            $routing->document->update(['status' => 'rejected']);

            // Mark all other pending routings for this document as rejected
            SignatoryRouting::where('document_id', $routing->document_id)
                ->where('routing_id', '!=', $routing->routing_id)
                ->whereIn('status', ['pending', 'waiting'])
                ->update(['status' => 'rejected']);

            // Update event status if applicable
            if ($routing->document->event) {
                $this->updateEventRejectionStatus($routing->document->event, $routing->signatory_role, $request->rejection_reason);
            }

            return response()->json([
                'success' => true,
                'message' => 'Document rejected successfully',
            ]);

        } catch (\Exception $e) {
            Log::error('Error rejecting document: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error rejecting document'
            ], 500);
        }
    }

    private function updateEventApprovalStatus(Event $event, string $role)
    {
        // Map role to actual Event fields
        $statusMap = [
            'Adviser' => ['status' => 'adviser_status', 'date' => 'adviser_approved_at', 'notes' => 'adviser_remarks'],
            'College Dean' => ['status' => 'dean_status', 'date' => 'dean_approved_at', 'notes' => 'dean_remarks'],
            'Campus Director' => ['status' => 'campus_director_status', 'date' => 'campus_director_approved_at', 'notes' => 'campus_director_remarks'],
            'SAS' => ['status' => 'sas_status', 'date' => 'sas_approved_at', 'notes' => 'sas_remarks'],
            'SAS Staff' => ['status' => 'sas_status', 'date' => 'sas_approved_at', 'notes' => 'sas_remarks'],
        ];

        if (!isset($statusMap[$role])) {
            return;
        }

        $fields = $statusMap[$role];

        $event->update([
            $fields['status'] => 'approved',
            $fields['date'] => now(),
        ]);

        // Check if all approvals are complete
        $deanRequired = $event->requiresDeanApproval();
        $adviserOk = $event->adviser_status === 'approved';
        $cdOk = $event->campus_director_status === 'approved';
        $deanOk = !$deanRequired || $event->dean_status === 'approved';

        if ($adviserOk && $cdOk && $deanOk) {
            $event->update(['overall_status' => 'approved', 'final_approved_at' => now()]);
        }
    }

    private function updateEventRejectionStatus(Event $event, string $role, string $reason)
    {
        $statusMap = [
            'Adviser' => ['status' => 'adviser_status', 'date' => 'adviser_approved_at', 'notes' => 'adviser_remarks'],
            'College Dean' => ['status' => 'dean_status', 'date' => 'dean_approved_at', 'notes' => 'dean_remarks'],
            'Campus Director' => ['status' => 'campus_director_status', 'date' => 'campus_director_approved_at', 'notes' => 'campus_director_remarks'],
            'SAS' => ['status' => 'sas_status', 'date' => 'sas_approved_at', 'notes' => 'sas_remarks'],
            'SAS Staff' => ['status' => 'sas_status', 'date' => 'sas_approved_at', 'notes' => 'sas_remarks'],
        ];

        if (!isset($statusMap[$role])) {
            return;
        }

        $fields = $statusMap[$role];

        $event->update([
            $fields['status'] => 'rejected',
            $fields['date'] => now(),
            $fields['notes'] => $reason,
            'overall_status' => 'rejected',
        ]);
    }

    public function downloadDocument($documentId)
    {
        try {
            $document = OrgLetter::findOrFail($documentId);
            
            // Use signed version if available, otherwise original
            $filePath = $document->signed_file_path ?? $document->original_file_path;
            $fullPath = storage_path('app/public/' . $filePath);

            if (!file_exists($fullPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File not found'
                ], 404);
            }

            return response()->download($fullPath);

        } catch (\Exception $e) {
            Log::error('Error downloading document: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error downloading document'
            ], 500);
        }
    }
    
    /**
     * Get signature position for the current user based on their role
     * This helps the frontend position the signature correctly on the document
     */
    public function getSignaturePosition(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                // Fallback: get user info from session
                $username = session('username');
                if ($username) {
                    $user = User::where('username', $username)->first();
                }
            }
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            // Determine user role from session or user data
            $userRole = session('user_role') ?? $user->user_role ?? 'Adviser';
            
            // Map session roles to signature roles
            $roleMapping = [
                'adviser' => 'Adviser',
                'Adviser' => 'Adviser',
                'dean' => 'College Dean',
                'Dean' => 'College Dean',
                'College Dean' => 'College Dean',
                'college_dean' => 'College Dean',
                'director' => 'Campus Director',
                'Director' => 'Campus Director',
                'Campus Director' => 'Campus Director',
                'campus_director' => 'Campus Director',
                'sas' => 'SAS Staff',
                'SAS' => 'SAS Staff',
                'sas_admin' => 'SAS Staff'
            ];
            
            $signatureRole = $roleMapping[$userRole] ?? 'Adviser';
            
            // Get document path if provided
            $documentPath = $request->input('document_path');
            
            if ($documentPath) {
                // Detect position based on actual document
                $positionData = $this->signatureService->detectSignatoryPosition($documentPath, $signatureRole);
            } else {
                // Return default position for role
                $positionData = [
                    'success' => true,
                    'position' => $this->signatureService->getSignaturePositionForRole($signatureRole),
                    'page' => 1,
                    'role' => $signatureRole
                ];
            }
            
            return response()->json([
                'success' => true,
                'user_role' => $signatureRole,
                'user_name' => $user->complete_name ?? $user->first_name . ' ' . $user->last_name,
                'position' => $positionData['position'],
                'page' => $positionData['page'] ?? 1,
                'page_count' => $positionData['page_count'] ?? 1,
                'message' => "Signature position detected for {$signatureRole}"
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error getting signature position: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error getting signature position'
            ], 500);
        }
    }
    
    /**
     * Sign a document with role-based automatic positioning
     */
    public function signDocumentWithRoleDetection(Request $request)
    {
        try {
            $request->validate([
                'document_path' => 'required|string',
                // Allow either base64 signature_image OR an uploaded signature_file (PNG/JPEG)
                'signature_image' => 'nullable|string',
                'signature_file' => 'nullable|file|mimes:png,jpeg,jpg|max:2048',
                'position' => 'nullable|array',
                'pin' => 'required|string|size:6'
            ]);
            
            $user = Auth::user();
            
            if (!$user) {
                $username = session('username');
                if ($username) {
                    $user = User::where('username', $username)->first();
                }
            }
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            // Verify PIN
            if ($user->signature_pin !== $request->pin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid PIN'
                ], 403);
            }
            
            // Get user role
            $userRole = session('user_role') ?? $user->user_role ?? 'Adviser';
            $roleMapping = [
                'adviser' => 'Adviser',
                'Adviser' => 'Adviser',
                'dean' => 'College Dean',
                'Dean' => 'College Dean',
                'College Dean' => 'College Dean',
                'director' => 'Campus Director',
                'Director' => 'Campus Director',
                'Campus Director' => 'Campus Director',
                // SAS roles (apply same role as SAS Staff)
                'sas' => 'SAS Staff',
                'SAS' => 'SAS Staff',
                'sas_admin' => 'SAS Staff',
                'sas_staff' => 'SAS Staff',
            ];
            $signatureRole = $roleMapping[$userRole] ?? 'Adviser';
            
            // Get signer name
            $signerName = $user->complete_name ?? ($user->first_name . ' ' . $user->last_name);
            $date = now()->format('M d, Y');
            
            // Get custom position if provided
            $customPosition = null;
            if ($request->has('position')) {
                $customPosition = $request->input('position');
            }
            
            // If an uploaded file was provided, convert to data URL and persist it; otherwise use signature_image string
            $signatureImageSource = $request->signature_image;
            $includeSignerInfo = true; // default - include name/date for drawn signatures
            $returnedImagePath = null;

            if ($request->hasFile('signature_file')) {
                $file = $request->file('signature_file');
                $mime = $file->getMimeType();
                $contents = file_get_contents($file->getRealPath());
                $signatureImageSource = 'data:' . $mime . ';base64,' . base64_encode($contents);
                $includeSignerInfo = false; // uploaded PNG -> do not include name/date

                // Persist uploaded file
                $ext = $file->getClientOriginalExtension() ?: 'png';
                $filename = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                $savedPath = "signatures/{$user->user_id}/{$filename}";
                Storage::disk('public')->put($savedPath, $contents);
                $returnedImagePath = $savedPath;
            }

            // Sign the document with role-based positioning
            $signedPath = $this->signatureService->embedSignatureWithRoleDetection(
                $request->document_path,
                $signatureImageSource,
                $signerName,
                $signatureRole,
                $date,
                $customPosition,
                $includeSignerInfo
            );
            
            if (!$signedPath) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to sign document'
                ], 500);
            }
            
            $resp = [
                'success' => true,
                'signed_path' => $signedPath,
                'signer_name' => $signerName,
                'signer_role' => $signatureRole,
                'signed_at' => $date,
                'message' => "Document signed successfully by {$signerName} ({$signatureRole})"
            ];

            if (!empty($returnedImagePath)) {
                $resp['signature_image_path'] = $returnedImagePath;
            }

            return response()->json($resp);
            
        } catch (\Exception $e) {
            Log::error('Error in signDocumentWithRoleDetection: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error signing document: ' . $e->getMessage()
            ], 500);
        }
    }
}

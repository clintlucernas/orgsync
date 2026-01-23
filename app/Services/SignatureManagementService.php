<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use setasign\Fpdi\Fpdi;

class SignatureManagementService
{
    /**
     * Signatory roles in approval order
     */
    const APPROVAL_ORDER = [
        'sas' => 1,
        'adviser' => 2,
        'college_dean' => 3,
        'campus_director' => 4
    ];

    /**
     * Process SAS approval - add watermark only (no signature required)
     * 
     * @param string $eventId
     * @param string $userId
     * @param string $userName
     * @param string|null $remarks
     * @return array
     */
    public function processSasApproval($eventId, $userId, $userName, $remarks = null)
    {
        try {
            DB::beginTransaction();

            // Get event documents that have SAS label
            $documents = DB::table('event_documents')
                ->where('event_id', $eventId)
                ->where('requires_signature', 1)
                ->get();

            $processedDocs = [];

            foreach ($documents as $document) {
                // Check if document has SAS label
                if ($this->documentHasSasLabel($document->file_path)) {
                    // Apply "APPROVED" watermark to document
                    $watermarkedPath = $this->applyApprovedWatermark(
                        $document->file_path,
                        'SAS',
                        $userName,
                        now()->format('M d, Y')
                    );
                    
                    if ($watermarkedPath) {
                        $processedDocs[] = [
                            'document_id' => $document->id,
                            'watermarked_path' => $watermarkedPath
                        ];
                    }
                }
            }

            // Create signature record (watermark-only for SAS)
            $signatureId = DB::table('event_signatures')->insertGetId([
                'event_id' => $eventId,
                'event_document_id' => $documents->first()->id ?? null,
                'signatory_role' => 'sas',
                'signatory_user_id' => $userId,
                'signatory_name' => $userName,
                'signature_status' => 'signed',
                'signature_data' => json_encode(['type' => 'watermark_only']),
                'signing_order' => self::APPROVAL_ORDER['sas'],
                'comments' => $remarks,
                'signed_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Update event approval status
            $this->updateEventApprovalStatus($eventId, 'sas', 'approved', $userId, $remarks);

            DB::commit();

            return [
                'success' => true,
                'message' => 'SAS approval processed successfully with watermark',
                'signature_id' => $signatureId,
                'processed_documents' => $processedDocs
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('SAS approval processing failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to process SAS approval: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Process signature approval (for College Dean, Adviser, Campus Director)
     * Supports both digital signature pad and uploaded PNG signature
     * 
     * @param string $eventId
     * @param string $signatoryRole
     * @param string $userId
     * @param string $userName
     * @param string|null $signatureData Base64 encoded signature from pad
     * @param \Illuminate\Http\UploadedFile|null $signatureFile Uploaded PNG file
     * @param string|null $remarks
     * @return array
     */
    public function processSignatureApproval($eventId, $signatoryRole, $userId, $userName, $signatureData = null, $signatureFile = null, $remarks = null)
    {
        try {
            DB::beginTransaction();

            // Validate signatory role
            if (!in_array($signatoryRole, ['adviser', 'college_dean', 'campus_director'])) {
                throw new \Exception('Invalid signatory role');
            }

            // Either signature data or signature file is required
            if (empty($signatureData) && empty($signatureFile)) {
                throw new \Exception('Signature is required (either digital or uploaded)');
            }

            // Process signature image
            $signatureImagePath = null;
            
            if ($signatureFile) {
                // Handle uploaded PNG file
                $signatureImagePath = $this->storeUploadedSignature($signatureFile, $eventId, $signatoryRole);
            } elseif ($signatureData) {
                // Handle digital signature from signature pad
                $signatureImagePath = $this->storeDigitalSignature($signatureData, $eventId, $signatoryRole);
            }

            // Get event documents
            $documents = DB::table('event_documents')
                ->where('event_id', $eventId)
                ->where('requires_signature', 1)
                ->get();

            $processedDocs = [];

            foreach ($documents as $document) {
                // Check if signature position has been detected for this role
                $hasDetectedPosition = $this->checkSignaturePositionDetected($document->file_path, $signatoryRole);
                
                // Apply signature to document if position is available
                if ($hasDetectedPosition && $signatureImagePath) {
                    $signedPath = $this->applySignatureToDocument(
                        $document->file_path,
                        $signatureImagePath,
                        $this->getRoleLabel($signatoryRole),
                        $userName,
                        now()->format('M d, Y'),
                        $signatoryRole,
                        false // uploaded/digital signature image -> do not include name/date under image
                    );

                    if ($signedPath) {
                        // Update the document record with the signed path
                        DB::table('event_documents')
                            ->where('id', $document->id)
                            ->update([
                                'signed_file_path' => $signedPath,
                                'updated_at' => now()
                            ]);

                        $processedDocs[] = [
                            'document_id' => $document->id,
                            'signed_path' => $signedPath,
                            'role' => $signatoryRole
                        ];
                    }
                } else {
                    // Apply watermark for tracking purposes
                    $watermarkedPath = $this->applyApprovedWatermark(
                        $document->file_path,
                        $this->getRoleLabel($signatoryRole),
                        $userName,
                        now()->format('M d, Y')
                    );
                    
                    if ($watermarkedPath) {
                        $processedDocs[] = [
                            'document_id' => $document->id,
                            'watermarked_path' => $watermarkedPath
                        ];
                    }
                }
            }

            // Create signature record
            $signatureId = DB::table('event_signatures')->insertGetId([
                'event_id' => $eventId,
                'event_document_id' => $documents->first()->id ?? null,
                'signatory_role' => $signatoryRole,
                'signatory_user_id' => $userId,
                'signatory_name' => $userName,
                'signature_status' => 'signed',
                'signature_data' => $signatureData ? json_encode(['type' => 'digital_pad', 'data' => $signatureData]) : null,
                'signature_image_path' => $signatureImagePath,
                'signing_order' => self::APPROVAL_ORDER[$signatoryRole],
                'comments' => $remarks,
                'signed_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Update event approval status
            $statusField = $this->getStatusFieldForRole($signatoryRole);
            $this->updateEventApprovalStatus($eventId, $signatoryRole, 'approved', $userId, $remarks);

            // Check if all approvals are complete
            $isFullyApproved = $this->checkIfFullyApproved($eventId);
            
            if ($isFullyApproved) {
                // Apply all signatures to documents
                $this->applyFinalSignaturesToDocuments($eventId);
                
                // Update overall event status
                $this->markEventAsFullyApproved($eventId);
            }

            DB::commit();

            return [
                'success' => true,
                'message' => ucfirst(str_replace('_', ' ', $signatoryRole)) . ' approval processed successfully',
                'signature_id' => $signatureId,
                'processed_documents' => $processedDocs,
                'is_fully_approved' => $isFullyApproved
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Signature approval processing failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to process signature: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Check if document has SAS label
     */
    private function documentHasSasLabel($filePath)
    {
        // For now, assume documents requiring signature have SAS label
        // In production, you could parse the PDF to detect specific labels
        return true;
    }

    /**
     * Apply "APPROVED" watermark to document
     */
    public function applyApprovedWatermark($filePath, $roleLabel, $approverName, $approvalDate)
    {
        try {
            $fullPath = Storage::disk('public')->path($filePath);
            
            if (!file_exists($fullPath)) {
                Log::warning("Document not found for watermarking: {$filePath}");
                return null;
            }

            // Create watermarked file name
            $pathInfo = pathinfo($filePath);
            $watermarkedFileName = $pathInfo['filename'] . '_watermarked_' . Str::slug($roleLabel) . '.' . $pathInfo['extension'];
            $watermarkedPath = $pathInfo['dirname'] . '/' . $watermarkedFileName;
            $watermarkedFullPath = Storage::disk('public')->path($watermarkedPath);

            // Create FPDI instance and add watermark
            $pdf = new Fpdi();
            $pageCount = $pdf->setSourceFile($fullPath);

            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                $tplId = $pdf->importPage($pageNo);
                $size = $pdf->getTemplateSize($tplId);
                
                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $pdf->useTemplate($tplId);

                // Add watermark on first page
                if ($pageNo === 1) {
                    // Position watermark (top right area where SAS signature typically goes)
                    $x = $size['width'] - 70;
                    $y = 30;

                    // Draw approval box
                    $pdf->SetDrawColor(0, 128, 0); // Green border
                    $pdf->SetFillColor(240, 255, 240); // Light green background
                    $pdf->Rect($x, $y, 60, 25, 'DF');

                    // Add "APPROVED" text
                    $pdf->SetFont('Helvetica', 'B', 14);
                    $pdf->SetTextColor(0, 128, 0);
                    $pdf->SetXY($x + 5, $y + 3);
                    $pdf->Cell(50, 6, 'APPROVED', 0, 0, 'C');

                    // Add role and name
                    $pdf->SetFont('Helvetica', '', 8);
                    $pdf->SetTextColor(0, 0, 0);
                    $pdf->SetXY($x + 5, $y + 10);
                    $pdf->Cell(50, 4, $roleLabel, 0, 0, 'C');
                    $pdf->SetXY($x + 5, $y + 14);
                    $pdf->Cell(50, 4, $approverName, 0, 0, 'C');
                    $pdf->SetXY($x + 5, $y + 18);
                    $pdf->Cell(50, 4, $approvalDate, 0, 0, 'C');
                }
            }

            $pdf->Output($watermarkedFullPath, 'F');

            return $watermarkedPath;

        } catch (\Exception $e) {
            Log::error('Failed to apply watermark: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Store uploaded signature file
     */
    private function storeUploadedSignature($file, $eventId, $role)
    {
        $filename = "signature_{$eventId}_{$role}_" . time() . '.png';
        $path = $file->storeAs('signatures/uploads', $filename, 'public');
        return $path;
    }

    /**
     * Store digital signature from signature pad (Base64)
     */
    private function storeDigitalSignature($base64Data, $eventId, $role)
    {
        // Remove data URL prefix if present
        $base64Data = preg_replace('/^data:image\/\w+;base64,/', '', $base64Data);
        $imageData = base64_decode($base64Data);
        
        $filename = "signature_{$eventId}_{$role}_" . time() . '.png';
        $path = 'signatures/digital/' . $filename;
        
        Storage::disk('public')->put($path, $imageData);
        
        return $path;
    }

    /**
     * Get role label for display
     */
    private function getRoleLabel($role)
    {
        return match($role) {
            'sas' => 'SAS',
            'adviser' => 'Adviser',
            'college_dean' => 'College Dean',
            'campus_director' => 'Campus Director',
            default => ucfirst(str_replace('_', ' ', $role))
        };
    }

    /**
     * Check if signature position has been detected for a document and role
     */
    private function checkSignaturePositionDetected($documentPath, $role)
    {
        // For now, assume all documents have detected positions
        // In production, you could check a signature_positions metadata table
        return true;
    }

    /**
     * Apply signature to document with role-based positioning
     */
    private function applySignatureToDocument($documentPath, $signatureImagePath, $roleLabel, $signerName, $date, $role, $includeSignerInfo = true)
    {
        try {
            $fullDocPath = Storage::disk('public')->path($documentPath);
            $fullSigPath = Storage::disk('public')->path($signatureImagePath);
            
            if (!file_exists($fullDocPath) || !file_exists($fullSigPath)) {
                return null;
            }
            
            // Create output path
            $pathInfo = pathinfo($documentPath);
            $roleSlug = strtolower(str_replace(' ', '_', $role));
            $signedFileName = $pathInfo['filename'] . '_signed_' . $roleSlug . '_' . time() . '.' . $pathInfo['extension'];
            $signedPath = $pathInfo['dirname'] . '/' . $signedFileName;
            $fullSignedPath = Storage::disk('public')->path($signedPath);
            
            // Use FPDI to add signature
            $pdf = new Fpdi();
            $pageCount = $pdf->setSourceFile($fullDocPath);
            
            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                $tplId = $pdf->importPage($pageNo);
                $size = $pdf->getTemplateSize($tplId);
                
                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $pdf->useTemplate($tplId);
                
                // Add signature on last page
                if ($pageNo === $pageCount) {
                    // Get role-based position using PdfSignatureService
                    $pdfSigService = new \App\Services\PdfSignatureService();
                    $position = $pdfSigService->getSignaturePositionForRole($roleLabel, $size['width'], $size['height']);
                    
                    $x = $position['x'];
                    $y = $position['y'];
                    
                    // Add signature image (PNG transparency is preserved if supported by FPDF)
                    $pdf->Image($fullSigPath, $x, $y, 40, 15);
                    
                    // Add name and date below signature only if requested
                    if ($includeSignerInfo) {
                        $pdf->SetFont('Helvetica', 'B', 8);
                        $pdf->SetTextColor(0, 0, 0);
                        $pdf->SetXY($x, $y + 16);
                        $pdf->Cell(40, 4, $signerName, 0, 0, 'C');
                        
                        $pdf->SetFont('Helvetica', '', 7);
                        $pdf->SetXY($x, $y + 20);
                        $pdf->Cell(40, 3, $roleLabel, 0, 0, 'C');
                        
                        $pdf->SetXY($x, $y + 23);
                        $pdf->Cell(40, 3, $date, 0, 0, 'C');
                    }
                }
            }
            
            $pdf->Output($fullSignedPath, 'F');
            
            return $signedPath;
            
        } catch (\Exception $e) {
            Log::error('Failed to apply signature to document: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get status field name for role
     */
    private function getStatusFieldForRole($role)
    {
        return match($role) {
            'sas' => 'sas_status',
            'adviser' => 'adviser_status',
            'college_dean' => 'dean_status',
            'campus_director' => 'campus_director_status',
            default => null
        };
    }

    /**
     * Update event approval status in the events table
     */
    private function updateEventApprovalStatus($eventId, $role, $status, $userId, $remarks = null)
    {
        $updateData = [];
        $now = now();

        // Use Schema checks to avoid updating columns that may not exist
        $schema = DB::getSchemaBuilder();

        switch ($role) {
            case 'sas':
                $updateData['sas_status'] = $status;
                if ($schema->hasColumn('events', 'sas_approved_at')) {
                    $updateData['sas_approved_at'] = $now;
                }
                if ($schema->hasColumn('events', 'sas_approved_by')) {
                    $updateData['sas_approved_by'] = $userId;
                }
                break;
            case 'adviser':
                $updateData['adviser_status'] = $status;
                if ($schema->hasColumn('events', 'adviser_approved_at')) {
                    $updateData['adviser_approved_at'] = $now;
                }
                if ($schema->hasColumn('events', 'adviser_approved_by')) {
                    $updateData['adviser_approved_by'] = $userId;
                }
                break;
            case 'college_dean':
                $updateData['dean_status'] = $status;
                if ($schema->hasColumn('events', 'dean_approved_at')) {
                    $updateData['dean_approved_at'] = $now;
                }
                if ($schema->hasColumn('events', 'dean_approved_by')) {
                    $updateData['dean_approved_by'] = $userId;
                }
                break;
            case 'campus_director':
                $updateData['campus_director_status'] = $status;
                if ($schema->hasColumn('events', 'campus_director_approved_at')) {
                    $updateData['campus_director_approved_at'] = $now;
                }
                if ($schema->hasColumn('events', 'campus_director_approved_by')) {
                    $updateData['campus_director_approved_by'] = $userId;
                }
                break;
        }

        // Update events table
        DB::table('events')
            ->where('id', $eventId)
            ->update(array_merge($updateData, ['updated_at' => $now]));

        // Also update any approval tracking columns if they exist
        try {
            // Check if events_org table exists and has approval columns
            if (DB::getSchemaBuilder()->hasTable('org_events')) {
                DB::table('org_events')
                    ->where('event_id', $eventId)
                    ->update($updateData);
            }
        } catch (\Exception $e) {
            Log::info('org_events table update skipped: ' . $e->getMessage());
        }
    }

    /**
     * Check if event is fully approved by all required signatories
     */
    public function checkIfFullyApproved($eventId)
    {
        // Get event details to determine if dean approval is required
        $event = DB::table('events')
            ->join('organization_details', 'events.orgs_id', '=', 'organization_details.orgs_id')
            ->where('events.id', $eventId)
            ->select('organization_details.orgs_type')
            ->first();

        $isDepartmental = $event && strtolower($event->orgs_type ?? '') === 'departmental';

        // Get all signatures for this event
        $signatures = DB::table('event_signatures')
            ->where('event_id', $eventId)
            ->where('signature_status', 'signed')
            ->pluck('signatory_role')
            ->toArray();

        // Required signatures
        $requiredSignatures = ['sas', 'adviser', 'campus_director'];
        if ($isDepartmental) {
            $requiredSignatures[] = 'college_dean';
        }

        // Check if all required signatures are present
        foreach ($requiredSignatures as $required) {
            if (!in_array($required, $signatures)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Apply final signatures to documents after all approvals
     */
    private function applyFinalSignaturesToDocuments($eventId)
    {
        try {
            // Get all signatures for this event
            $signatures = DB::table('event_signatures')
                ->where('event_id', $eventId)
                ->where('signature_status', 'signed')
                ->whereNotNull('signature_image_path')
                ->orderBy('signing_order')
                ->get();

            // Get all documents
            $documents = DB::table('event_documents')
                ->where('event_id', $eventId)
                ->where('requires_signature', 1)
                ->get();

            foreach ($documents as $document) {
                $filePath = $document->watermarked_path ?? $document->file_path;
                $fullPath = Storage::disk('public')->path($filePath);

                if (!file_exists($fullPath)) {
                    continue;
                }

                // Apply all signatures to document
                $signedPath = $this->applySignaturesToPdf($fullPath, $signatures, $document);

                if ($signedPath) {
                    // Update document with signed path
                    DB::table('event_documents')
                        ->where('id', $document->id)
                        ->update([
                            'signed_file_path' => $signedPath,
                            'signature_completed' => 1,
                            'updated_at' => now()
                        ]);
                }
            }

        } catch (\Exception $e) {
            Log::error('Failed to apply final signatures: ' . $e->getMessage());
        }
    }

    /**
     * Apply multiple signatures to a PDF document
     */
    private function applySignaturesToPdf($pdfPath, $signatures, $document)
    {
        try {
            $pdf = new Fpdi();
            $pageCount = $pdf->setSourceFile($pdfPath);

            // Define signature positions based on role
            $signaturePositions = [
                'adviser' => ['x' => 20, 'y' => 230],
                'college_dean' => ['x' => 80, 'y' => 230],
                'campus_director' => ['x' => 140, 'y' => 230],
            ];

            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                $tplId = $pdf->importPage($pageNo);
                $size = $pdf->getTemplateSize($tplId);
                
                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $pdf->useTemplate($tplId);

                // Apply signatures on last page
                if ($pageNo === $pageCount) {
                    foreach ($signatures as $signature) {
                        if (isset($signaturePositions[$signature->signatory_role]) && $signature->signature_image_path) {
                            $pos = $signaturePositions[$signature->signatory_role];
                            $sigPath = Storage::disk('public')->path($signature->signature_image_path);
                            
                            if (file_exists($sigPath)) {
                                // Add signature image
                                $pdf->Image($sigPath, $pos['x'], $pos['y'], 40, 15);
                                
                                // Add name and date below signature
                                $pdf->SetFont('Helvetica', '', 8);
                                $pdf->SetXY($pos['x'], $pos['y'] + 16);
                                $pdf->Cell(40, 4, $signature->signatory_name, 0, 0, 'C');
                                $pdf->SetXY($pos['x'], $pos['y'] + 20);
                                $pdf->Cell(40, 4, date('M d, Y', strtotime($signature->signed_at)), 0, 0, 'C');
                            }
                        }
                    }
                }
            }

            // Save signed document
            $pathInfo = pathinfo($document->file_path);
            $signedFileName = $pathInfo['filename'] . '_signed.' . $pathInfo['extension'];
            $signedPath = $pathInfo['dirname'] . '/' . $signedFileName;
            $signedFullPath = Storage::disk('public')->path($signedPath);

            $pdf->Output($signedFullPath, 'F');

            return $signedPath;

        } catch (\Exception $e) {
            Log::error('Failed to apply signatures to PDF: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Mark event as fully approved
     */
    private function markEventAsFullyApproved($eventId)
    {
        // Update events table status
        DB::table('events')
            ->where('id', $eventId)
            ->update([
                'overall_status' => 'APPROVED',
                'updated_at' => now()
            ]);

        Log::info("Event {$eventId} is now fully approved");
    }

    /**
     * Get event signatures with status
     */
    public function getEventSignatureStatus($eventId)
    {
        $signatures = DB::table('event_signatures')
            ->where('event_id', $eventId)
            ->orderBy('signing_order')
            ->get();

        // Determine required signatories
        $event = DB::table('events')
            ->join('organization_details', 'events.orgs_id', '=', 'organization_details.orgs_id')
            ->where('events.id', $eventId)
            ->select('organization_details.orgs_type')
            ->first();

        $isDepartmental = $event && strtolower($event->orgs_type ?? '') === 'departmental';

        $requiredRoles = ['sas', 'adviser', 'campus_director'];
        if ($isDepartmental) {
            array_splice($requiredRoles, 2, 0, ['college_dean']);
        }

        $signatureStatus = [];
        foreach ($requiredRoles as $index => $role) {
            $signature = $signatures->firstWhere('signatory_role', $role);
            $signatureStatus[] = [
                'role' => $role,
                'label' => $this->getRoleLabel($role),
                'order' => $index + 1,
                'status' => $signature ? $signature->signature_status : 'pending',
                'signed_at' => $signature ? $signature->signed_at : null,
                'signatory_name' => $signature ? $signature->signatory_name : null,
                'has_signature_image' => $signature ? !empty($signature->signature_image_path) : false
            ];
        }

        return [
            'signatures' => $signatureStatus,
            'is_departmental' => $isDepartmental,
            'is_fully_approved' => $this->checkIfFullyApproved($eventId)
        ];
    }

    /**
     * Reject event approval
     */
    public function rejectApproval($eventId, $role, $userId, $userName, $reason)
    {
        try {
            DB::beginTransaction();

            // Create rejection record
            DB::table('event_signatures')->insert([
                'event_id' => $eventId,
                'event_document_id' => null,
                'signatory_role' => $role,
                'signatory_user_id' => $userId,
                'signatory_name' => $userName,
                'signature_status' => 'declined',
                'comments' => $reason,
                'signing_order' => self::APPROVAL_ORDER[$role],
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Update event status to rejected
            DB::table('events')
                ->where('id', $eventId)
                ->update([
                    'overall_status' => 'REJECTED',
                    'updated_at' => now()
                ]);

            DB::commit();

            return [
                'success' => true,
                'message' => 'Event has been rejected'
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Event rejection failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to reject event: ' . $e->getMessage()
            ];
        }
    }
}

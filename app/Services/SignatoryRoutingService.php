<?php

namespace App\Services;

use App\Models\User;
use App\Models\Organization;
use App\Models\OrganizationApplication;
use App\Models\OrganizationDetail;
use App\Models\SignatoryRouting;
use App\Models\OrgLetter;
use App\Models\Event;
use App\Models\College;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class SignatoryRoutingService
{
    /**
     * Signatory Routing Flow:
     * 
     * Unified/Not Affiliated Organizations: Adviser -> SAS -> Campus Director
     * Departmental/College-Affiliated Organizations: Adviser -> College Dean -> SAS -> Campus Director
     */

    /**
     * Determine if an organization is affiliated to a college (departmental)
     * 
     * @param mixed $organization Organization model or OrganizationApplication
     * @return bool
     */
    public function isDepartmental($organization): bool
    {
        return $this->isCollegeAffiliated($organization);
    }

    /**
     * Check if organization is affiliated to a college
     * Uses the enum-based organization type (CAS, COE, CME, COT, COED, CCICT = affiliated)
     * 
     * @param mixed $organization Organization model or OrganizationApplication
     * @return bool
     */
    public function isCollegeAffiliated($organization): bool
    {
        $orgType = null;
        $collegeId = null;

        // Handle different model types
        if ($organization instanceof OrganizationApplication) {
            $orgType = $organization->organization_type;
            $collegeId = $organization->college_id;
        } elseif ($organization instanceof Organization) {
            $collegeId = $organization->college_id;
            $orgType = $organization->orgs_type;
            // Check if organization has type in details
            if ($organization->organizationDetail) {
                $orgType = $orgType ?? $organization->organizationDetail->orgs_type;
                $collegeId = $collegeId ?? $organization->organizationDetail->college_id;
            }
        } elseif ($organization instanceof OrganizationDetail) {
            $orgType = $organization->orgs_type;
            $collegeId = $organization->college_id;
        } elseif (is_object($organization)) {
            // Generic object - try common field names
            $orgType = $organization->organization_type ?? 
                       $organization->orgs_type ?? 
                       $organization->type ?? null;
            $collegeId = $organization->college_id ?? null;
        }

        // If college_id is set, it's affiliated
        if ($collegeId) {
            return true;
        }

        // Use College helper to check if it's a college code enum value
        return College::isAffiliatedType($orgType);
    }

    /**
     * Get the college ID for an organization
     */
    public function getOrganizationCollegeId($organization): ?int
    {
        $orgType = null;
        $collegeId = null;

        if ($organization instanceof OrganizationApplication) {
            $orgType = $organization->organization_type;
            $collegeId = $organization->college_id;
        } elseif ($organization instanceof Organization) {
            $collegeId = $organization->college_id;
            $orgType = $organization->orgs_type;
            if ($organization->organizationDetail) {
                $collegeId = $collegeId ?? $organization->organizationDetail->college_id;
                $orgType = $orgType ?? $organization->organizationDetail->orgs_type;
            }
        } elseif ($organization instanceof OrganizationDetail) {
            $orgType = $organization->orgs_type;
            $collegeId = $organization->college_id;
        }

        // Return college_id if already set
        if ($collegeId) {
            return $collegeId;
        }

        // Derive from org_type if it's a college code
        return College::getCollegeIdFromOrgType($orgType);
    }

    /**
     * Check if organization is NOT affiliated (unified)
     * 
     * @param mixed $organization
     * @return bool
     */
    public function isNotAffiliated($organization): bool
    {
        return !$this->isCollegeAffiliated($organization);
    }

    /**
     * Get the signatory sequence for a request based on organization type
     * 
     * @param mixed $organization
     * @param string|null $requestType Type of request (event, letter, accreditation, etc.)
     * @return array
     */
    public function getSignatorySequence($organization, ?string $requestType = null): array
    {
        $signatories = [];
        $isDepartmental = $this->isDepartmental($organization);
        
        Log::info('Building signatory sequence', [
            'organization_type' => $isDepartmental ? 'departmental' : 'unified',
            'request_type' => $requestType
        ]);

        // Step 1: Adviser (Always first)
        $adviser = $this->getAdviser($organization);
        if ($adviser) {
            $signatories[] = [
                'role' => 'Adviser',
                'user_id' => $adviser->user_id,
                'name' => $adviser->complete_name ?? $adviser->name ?? 'Organization Adviser',
                'email' => $adviser->user_email ?? $adviser->email,
                'sequence' => 1
            ];
        } else {
            $signatories[] = [
                'role' => 'Adviser',
                'user_id' => null,
                'name' => 'Organization Adviser (Pending)',
                'email' => null,
                'sequence' => 1
            ];
        }

        // Step 2: College Dean (Only for Departmental)
        if ($isDepartmental) {
            $dean = $this->getCollegeDean($organization);
            if ($dean) {
                $signatories[] = [
                    'role' => 'College Dean',
                    'user_id' => $dean->user_id,
                    'name' => $dean->complete_name ?? $dean->name ?? 'College Dean',
                    'email' => $dean->user_email ?? $dean->email,
                    'sequence' => 2
                ];
            } else {
                $signatories[] = [
                    'role' => 'College Dean',
                    'user_id' => null,
                    'name' => 'College Dean (Pending Assignment)',
                    'email' => null,
                    'sequence' => 2
                ];
            }
        }

        // Step 3: SAS Staff
        $sasStaff = $this->getSasStaff();
        $sasSequence = $isDepartmental ? 3 : 2;
        if ($sasStaff) {
            $signatories[] = [
                'role' => 'SAS',
                'user_id' => $sasStaff->user_id,
                'name' => $sasStaff->complete_name ?? $sasStaff->name ?? 'SAS Staff',
                'email' => $sasStaff->user_email ?? $sasStaff->email,
                'sequence' => $sasSequence
            ];
        } else {
            $signatories[] = [
                'role' => 'SAS',
                'user_id' => null,
                'name' => 'SAS Staff (Pending)',
                'email' => null,
                'sequence' => $sasSequence
            ];
        }

        // Step 4: Campus Director (Always last)
        $campusDirector = $this->getCampusDirector();
        $cdSequence = $isDepartmental ? 4 : 3;
        if ($campusDirector) {
            $signatories[] = [
                'role' => 'Campus Director',
                'user_id' => $campusDirector->user_id,
                'name' => $campusDirector->complete_name ?? $campusDirector->name ?? 'Campus Director',
                'email' => $campusDirector->user_email ?? $campusDirector->email,
                'sequence' => $cdSequence
            ];
        } else {
            $signatories[] = [
                'role' => 'Campus Director',
                'user_id' => null,
                'name' => 'Campus Director (Pending)',
                'email' => null,
                'sequence' => $cdSequence
            ];
        }

        return $signatories;
    }

    /**
     * Create signatory routing entries for a document/request
     * 
     * @param string $documentId The document or request ID
     * @param mixed $organization The organization
     * @param string $requestType The type of request
     * @return array Created routing entries
     */
    public function createRoutingForDocument(string $documentId, $organization, string $requestType = 'general'): array
    {
        $signatories = $this->getSignatorySequence($organization, $requestType);
        $createdRoutes = [];

        try {
            DB::beginTransaction();

            foreach ($signatories as $signatory) {
                $routing = SignatoryRouting::create([
                    'document_id' => $documentId,
                    'signatory_role' => $signatory['role'],
                    'signatory_user_id' => $signatory['user_id'],
                    'sequence_order' => $signatory['sequence'],
                    'status' => $signatory['sequence'] === 1 ? 'pending' : 'waiting',
                    'notified_at' => $signatory['sequence'] === 1 ? now() : null,
                ]);
                
                $createdRoutes[] = $routing;
            }

            DB::commit();
            
            Log::info('Created signatory routing', [
                'document_id' => $documentId,
                'routes_count' => count($createdRoutes),
                'organization_type' => $this->isDepartmental($organization) ? 'departmental' : 'unified'
            ]);

            return $createdRoutes;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create signatory routing: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get the current pending signatory for a document
     * 
     * @param string $documentId
     * @return SignatoryRouting|null
     */
    public function getCurrentPendingSignatory(string $documentId): ?SignatoryRouting
    {
        return SignatoryRouting::where('document_id', $documentId)
            ->where('status', 'pending')
            ->orderBy('sequence_order')
            ->first();
    }

    /**
     * Approve current signatory step and advance to next
     * 
     * @param string $documentId
     * @param string $userId
     * @param string|null $remarks
     * @param string|null $signatureHash
     * @return bool
     */
    public function approveCurrentStep(string $documentId, string $userId, ?string $remarks = null, ?string $signatureHash = null): bool
    {
        try {
            DB::beginTransaction();

            $currentStep = $this->getCurrentPendingSignatory($documentId);
            
            if (!$currentStep) {
                Log::warning('No pending step found for approval', ['document_id' => $documentId]);
                return false;
            }

            // Verify the user is authorized to approve this step
            if ($currentStep->signatory_user_id && $currentStep->signatory_user_id !== $userId) {
                Log::warning('User not authorized to approve this step', [
                    'document_id' => $documentId,
                    'expected_user' => $currentStep->signatory_user_id,
                    'actual_user' => $userId
                ]);
                return false;
            }

            // Update current step as approved
            $currentStep->update([
                'status' => 'approved',
                'remarks' => $remarks,
                'signature_hash' => $signatureHash,
                'acted_at' => now(),
                'ip_address' => request()->ip(),
            ]);

            // Advance to next step
            $nextStep = SignatoryRouting::where('document_id', $documentId)
                ->where('sequence_order', '>', $currentStep->sequence_order)
                ->where('status', 'waiting')
                ->orderBy('sequence_order')
                ->first();

            if ($nextStep) {
                $nextStep->update([
                    'status' => 'pending',
                    'notified_at' => now(),
                ]);
                
                // TODO: Send notification to next signatory
                $this->notifySignatory($nextStep);
            }

            DB::commit();
            
            Log::info('Approved signatory step', [
                'document_id' => $documentId,
                'step' => $currentStep->signatory_role,
                'next_step' => $nextStep ? $nextStep->signatory_role : 'completed'
            ]);

            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to approve signatory step: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Reject current signatory step
     * 
     * @param string $documentId
     * @param string $userId
     * @param string $remarks Required rejection reason
     * @return bool
     */
    public function rejectCurrentStep(string $documentId, string $userId, string $remarks): bool
    {
        try {
            DB::beginTransaction();

            $currentStep = $this->getCurrentPendingSignatory($documentId);
            
            if (!$currentStep) {
                return false;
            }

            // Update current step as rejected
            $currentStep->update([
                'status' => 'rejected',
                'remarks' => $remarks,
                'acted_at' => now(),
                'ip_address' => request()->ip(),
            ]);

            // Mark all subsequent steps as cancelled
            SignatoryRouting::where('document_id', $documentId)
                ->where('sequence_order', '>', $currentStep->sequence_order)
                ->update(['status' => 'cancelled']);

            DB::commit();
            
            Log::info('Rejected signatory step', [
                'document_id' => $documentId,
                'step' => $currentStep->signatory_role,
                'reason' => $remarks
            ]);

            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to reject signatory step: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get routing status summary for a document
     * 
     * @param string $documentId
     * @return array
     */
    public function getRoutingStatus(string $documentId): array
    {
        $routes = SignatoryRouting::where('document_id', $documentId)
            ->orderBy('sequence_order')
            ->get();

        $status = [
            'total_steps' => $routes->count(),
            'completed_steps' => $routes->where('status', 'approved')->count(),
            'current_step' => null,
            'is_complete' => false,
            'is_rejected' => false,
            'steps' => []
        ];

        foreach ($routes as $route) {
            $stepInfo = [
                'sequence' => $route->sequence_order,
                'role' => $route->signatory_role,
                'status' => $route->status,
                'signatory_name' => $route->signatory ? $route->signatory->complete_name : 'Pending Assignment',
                'acted_at' => $route->acted_at,
                'remarks' => $route->remarks,
            ];

            $status['steps'][] = $stepInfo;

            if ($route->status === 'pending') {
                $status['current_step'] = $stepInfo;
            }

            if ($route->status === 'rejected') {
                $status['is_rejected'] = true;
            }
        }

        $status['is_complete'] = $status['completed_steps'] === $status['total_steps'] && $status['total_steps'] > 0;
        $status['progress_percentage'] = $status['total_steps'] > 0 
            ? round(($status['completed_steps'] / $status['total_steps']) * 100) 
            : 0;

        return $status;
    }

    /**
     * Check if a user can act on a document
     * 
     * @param string $documentId
     * @param string $userId
     * @return bool
     */
    public function canUserActOnDocument(string $documentId, string $userId): bool
    {
        $currentStep = $this->getCurrentPendingSignatory($documentId);
        
        if (!$currentStep) {
            return false;
        }

        // Check if user is the assigned signatory
        if ($currentStep->signatory_user_id === $userId) {
            return true;
        }

        // Check if user has the required role
        $user = User::find($userId);
        if (!$user) {
            return false;
        }

        $roleMap = [
            'Adviser' => ['adviser', 'Adviser'],
            'College Dean' => ['College Dean', 'Dean'],
            'SAS' => ['SAS Admin', 'Co-SAS Staff', 'SAS'],
            'Campus Director' => ['Campus Director'],
        ];

        $allowedRoles = $roleMap[$currentStep->signatory_role] ?? [];
        
        return in_array($user->user_role, $allowedRoles);
    }

    /**
     * Get the adviser for an organization
     */
    protected function getAdviser($organization): ?User
    {
        // Try to get from organization's adviser_username
        if ($organization instanceof Organization && $organization->adviser_username) {
            $adviser = User::where('username', $organization->adviser_username)->first();
            if ($adviser) return $adviser;
        }

        // Try from OrganizationApplication
        if ($organization instanceof OrganizationApplication && $organization->adviser_username) {
            $adviser = User::where('username', $organization->adviser_username)->first();
            if ($adviser) return $adviser;
        }

        // Try from orgs_id relationship
        if (isset($organization->orgs_id)) {
            $adviser = User::where('orgs_id', $organization->orgs_id)
                ->where('user_role', 'adviser')
                ->where('account_status', 'active')
                ->first();
            if ($adviser) return $adviser;
        }

        return null;
    }

    /**
     * Get the College Dean for an organization's college
     * First checks the dean table, then falls back to colleges table and user lookup
     */
    protected function getCollegeDean($organization): ?User
    {
        $collegeId = $this->getOrganizationCollegeId($organization);
        $collegeCode = null;

        // Get college code from various sources
        if ($organization instanceof OrganizationApplication) {
            $collegeCode = $organization->organization_type ?? $organization->organization_college ?? $organization->college_affiliate;
        } elseif ($organization instanceof Organization) {
            $collegeCode = $organization->orgs_type;
            if ($organization->organizationDetail) {
                $collegeCode = $collegeCode ?? $organization->organizationDetail->orgs_type ?? $organization->organizationDetail->orgs_college;
            }
        } elseif ($organization instanceof OrganizationDetail) {
            $collegeCode = $organization->orgs_type ?? $organization->orgs_college;
        } elseif (is_object($organization)) {
            $collegeCode = $organization->organization_type ?? 
                           $organization->orgs_type ?? 
                           $organization->organization_college ??
                           $organization->orgs_college ?? 
                           $organization->college ?? null;
        }

        // First try to get dean from the dean table
        $dean = null;
        if ($collegeId) {
            $dean = \App\Models\Dean::where('college_id', $collegeId)
                ->where('is_active', true)
                ->first();
        }
        
        if (!$dean && $collegeCode && College::isAffiliatedType($collegeCode)) {
            $dean = \App\Models\Dean::where('college_code', $collegeCode)
                ->where('is_active', true)
                ->first();
        }
        
        // If found in dean table, get the user record
        if ($dean && $dean->user_id) {
            $user = User::where('user_id', $dean->user_id)->first();
            if ($user) {
                return $user;
            }
        }

        // Fallback: try to get dean from the colleges table via college_id
        if ($collegeId) {
            $college = College::find($collegeId);
            if ($college) {
                // Try college_dean_id first, then dean_user_id
                $deanUser = $college->getAssignedDean();
                if ($deanUser) {
                    return $deanUser;
                }
            }
        }

        // Try to find college by code and get dean from there
        if ($collegeCode && College::isAffiliatedType($collegeCode)) {
            $college = College::getByCode($collegeCode);
            if ($college) {
                $deanUser = $college->getAssignedDean();
                if ($deanUser) {
                    return $deanUser;
                }
            }
        }

        // Fallback: Find dean by department matching
        if (!$collegeCode && !$collegeId) {
            return null;
        }

        return User::whereIn('user_role', ['College Dean', 'college_dean', 'college dean'])
            ->where('account_status', 'active')
            ->where(function($query) use ($collegeCode, $collegeId) {
                if ($collegeCode) {
                    $query->where('department', $collegeCode)
                          ->orWhere('department', College::getCollegeName($collegeCode));
                }
                if ($collegeId) {
                    $code = College::getCodeById($collegeId);
                    if ($code) {
                        $query->orWhere('department', $code);
                    }
                }
            })
            ->first();
    }

    /**
     * Get SAS Staff (Admin or Co-SAS)
     */
    protected function getSasStaff(): ?User
    {
        return User::whereIn('user_role', ['SAS Admin', 'Co-SAS Staff'])
            ->where('account_status', 'active')
            ->orderByRaw("FIELD(user_role, 'SAS Admin', 'Co-SAS Staff')")
            ->first();
    }

    /**
     * Get Campus Director
     */
    protected function getCampusDirector(): ?User
    {
        return User::where('user_role', 'Campus Director')
            ->where('account_status', 'active')
            ->first();
    }

    /**
     * Send notification to a signatory
     */
    protected function notifySignatory(SignatoryRouting $routing): void
    {
        // TODO: Implement email/notification sending
        Log::info('Notification should be sent to signatory', [
            'routing_id' => $routing->routing_id,
            'role' => $routing->signatory_role,
            'user_id' => $routing->signatory_user_id
        ]);
    }

    /**
     * Get routing flow description
     * 
     * @param bool $isDepartmental
     * @return string
     */
    public function getRoutingFlowDescription(bool $isDepartmental): string
    {
        if ($isDepartmental) {
            return 'Adviser → College Dean → SAS → Campus Director';
        }
        return 'Adviser → SAS → Campus Director';
    }
}

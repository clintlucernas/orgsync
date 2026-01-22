<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OfficerController extends Controller
{
    /**
     * Store a new officer
     */
    public function store(Request $request)
    {
        try {
            $orgsId = session('orgs_id');
            
            if (!$orgsId) {
                return response()->json(['success' => false, 'message' => 'Organization not found']);
            }
            
            $validated = $request->validate([
                'stud_full_name' => 'required|string|max:100',
                'stud_id_number' => 'required|string|max:20',
                'offi_det_position' => 'required|string|max:100',
                'offi_det_program' => 'nullable|string|max:100',
                'offi_det_email' => 'nullable|email|max:255',
                'offi_det_contact' => 'nullable|string|max:50',
                'offi_det_id' => 'nullable|string', // For updates
            ]);
            
            $isUpdate = !empty($validated['offi_det_id']);
            
            if ($isUpdate) {
                // Update existing officer
                DB::table('orgsofficers_details')
                    ->where('offi_det_id', $validated['offi_det_id'])
                    ->update([
                        'offi_det_position' => $validated['offi_det_position'],
                        'offi_det_program' => $validated['offi_det_program'] ?? null,
                        'offi_det_email' => $validated['offi_det_email'] ?? null,
                        'offi_det_contact' => $validated['offi_det_contact'] ?? null,
                        'offi_det_updated_at' => now(),
                    ]);
                
                DB::table('orgsofficers')
                    ->where('offi_det_id', $validated['offi_det_id'])
                    ->update([
                        'stud_full_name' => $validated['stud_full_name'],
                        'stud_id_number' => $validated['stud_id_number'],
                        'stud_updated_at' => now(),
                    ]);
                
                return response()->json(['success' => true, 'message' => 'Officer updated successfully']);
            } else {
                // Insert new officer details (trigger will generate offi_det_id)
                DB::table('orgsofficers_details')->insert([
                    'stud_id_number' => $validated['stud_id_number'],
                    'offi_det_college' => '', // Default empty
                    'offi_det_position' => $validated['offi_det_position'],
                    'offi_det_program' => $validated['offi_det_program'] ?? null,
                    'offi_det_email' => $validated['offi_det_email'] ?? null,
                    'offi_det_contact' => $validated['offi_det_contact'] ?? null,
                    'offi_det_created_at' => now(),
                    'offi_det_updated_at' => now(),
                ]);
                
                // Get the last inserted offi_det_id
                $lastDetail = DB::table('orgsofficers_details')
                    ->where('stud_id_number', $validated['stud_id_number'])
                    ->orderBy('seq_id', 'desc')
                    ->first();
                
                if ($lastDetail) {
                    // Get orgs_details_id from organization
                    $orgsDetails = DB::table('organization_details')
                        ->where('orgs_id', $orgsId)
                        ->first();
                    
                    $orgsDetailsId = $orgsDetails->orgs_details_id ?? $orgsId;
                    
                    // Insert into orgsofficers
                    DB::table('orgsofficers')->insert([
                        'stud_id_number' => $validated['stud_id_number'],
                        'orgs_id' => $orgsId,
                        'offi_det_id' => $lastDetail->offi_det_id,
                        'orgs_details_id' => $orgsDetailsId,
                        'stud_full_name' => $validated['stud_full_name'],
                        'stud_created_at' => now(),
                        'stud_updated_at' => now(),
                    ]);
                }
                
                return response()->json(['success' => true, 'message' => 'Officer added successfully']);
            }
        } catch (\Exception $e) {
            Log::error('Error saving officer: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to save officer: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Get officer details
     */
    public function show($id)
    {
        try {
            $officer = DB::table('orgsofficers')
                ->join('orgsofficers_details', 'orgsofficers.offi_det_id', '=', 'orgsofficers_details.offi_det_id')
                ->where('orgsofficers.offi_det_id', $id)
                ->select('orgsofficers.*', 'orgsofficers_details.*')
                ->first();
            
            if (!$officer) {
                return response()->json(['success' => false, 'message' => 'Officer not found']);
            }
            
            return response()->json(['success' => true, 'officer' => $officer]);
        } catch (\Exception $e) {
            Log::error('Error fetching officer: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to fetch officer']);
        }
    }
    
    /**
     * Update officer
     */
    public function update(Request $request, $id)
    {
        // Reuse store method with offi_det_id
        $request->merge(['offi_det_id' => $id]);
        return $this->store($request);
    }
    
    /**
     * Delete officer
     */
    public function destroy($id)
    {
        try {
            $orgsId = session('orgs_id');
            
            // Verify the officer belongs to this organization
            $officer = DB::table('orgsofficers')
                ->where('offi_det_id', $id)
                ->where('orgs_id', $orgsId)
                ->first();
            
            if (!$officer) {
                return response()->json(['success' => false, 'message' => 'Officer not found or access denied']);
            }
            
            // Delete from orgsofficers first (foreign key constraint)
            DB::table('orgsofficers')->where('offi_det_id', $id)->delete();
            
            // Delete from orgsofficers_details
            DB::table('orgsofficers_details')->where('offi_det_id', $id)->delete();
            
            return response()->json(['success' => true, 'message' => 'Officer removed successfully']);
        } catch (\Exception $e) {
            Log::error('Error deleting officer: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to remove officer']);
        }
    }
}

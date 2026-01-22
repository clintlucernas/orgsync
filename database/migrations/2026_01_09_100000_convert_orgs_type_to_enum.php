<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Organization type enum values
     * - Not Affiliated: University-wide/unified organizations (not affiliated with any college)
     * - CAS, COE, CME, COT, COED, CCICT: College-affiliated (departmental) organizations
     */
    private const ORG_TYPES = ['Not Affiliated', 'CAS', 'COE', 'CME', 'COT', 'COED', 'CCICT'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, normalize existing data in organizations table
        $this->normalizeOrganizationsData();
        
        // Normalize existing data in organization_details table
        $this->normalizeOrganizationDetailsData();
        
        // Normalize existing data in organization_applications table
        $this->normalizeOrganizationApplicationsData();
        
        // Convert organizations.orgs_type to enum
        DB::statement("ALTER TABLE organizations MODIFY COLUMN orgs_type ENUM('Not Affiliated', 'CAS', 'COE', 'CME', 'COT', 'COED', 'CCICT') NOT NULL DEFAULT 'Not Affiliated'");
        
        // Convert organization_details.orgs_type to enum
        DB::statement("ALTER TABLE organization_details MODIFY COLUMN orgs_type ENUM('Not Affiliated', 'CAS', 'COE', 'CME', 'COT', 'COED', 'CCICT') NOT NULL DEFAULT 'Not Affiliated'");
        
        // Convert organization_applications.organization_type to enum
        DB::statement("ALTER TABLE organization_applications MODIFY COLUMN organization_type ENUM('Not Affiliated', 'CAS', 'COE', 'CME', 'COT', 'COED', 'CCICT') NOT NULL DEFAULT 'Not Affiliated'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to varchar
        DB::statement("ALTER TABLE organizations MODIFY COLUMN orgs_type VARCHAR(100) NULL");
        DB::statement("ALTER TABLE organization_details MODIFY COLUMN orgs_type VARCHAR(100) NOT NULL");
        DB::statement("ALTER TABLE organization_applications MODIFY COLUMN organization_type VARCHAR(255) NULL");
    }
    
    /**
     * Normalize data in organizations table
     */
    private function normalizeOrganizationsData(): void
    {
        // Map old values to new enum values
        $mappings = [
            // Unified/Not affiliated variations
            ['old' => 'unified', 'new' => 'Not Affiliated'],
            ['old' => 'UNIFIED', 'new' => 'Not Affiliated'],
            ['old' => 'not affiliated', 'new' => 'Not Affiliated'],
            ['old' => 'not-affiliated', 'new' => 'Not Affiliated'],
            ['old' => 'university-wide', 'new' => 'Not Affiliated'],
            ['old' => 'university wide', 'new' => 'Not Affiliated'],
            ['old' => 'student_organization', 'new' => 'Not Affiliated'],
            ['old' => '', 'new' => 'Not Affiliated'],
            // College codes (ensure uppercase)
            ['old' => 'cas', 'new' => 'CAS'],
            ['old' => 'coe', 'new' => 'COE'],
            ['old' => 'cme', 'new' => 'CME'],
            ['old' => 'cot', 'new' => 'COT'],
            ['old' => 'coed', 'new' => 'COED'],
            ['old' => 'ccict', 'new' => 'CCICT'],
            // College full names
            ['old' => 'College of Arts and Sciences', 'new' => 'CAS'],
            ['old' => 'College of Engineering', 'new' => 'COE'],
            ['old' => 'College of Management and Entrepreneurship', 'new' => 'CME'],
            ['old' => 'College of Technology', 'new' => 'COT'],
            ['old' => 'College of Education', 'new' => 'COED'],
            ['old' => 'College of Computer, Information and Communications Technology', 'new' => 'CCICT'],
        ];
        
        foreach ($mappings as $mapping) {
            DB::table('organizations')
                ->whereRaw('LOWER(orgs_type) = ?', [strtolower($mapping['old'])])
                ->update(['orgs_type' => $mapping['new']]);
        }
        
        // Set NULL values to default
        DB::table('organizations')
            ->whereNull('orgs_type')
            ->update(['orgs_type' => 'Not Affiliated']);
    }
    
    /**
     * Normalize data in organization_details table
     */
    private function normalizeOrganizationDetailsData(): void
    {
        $mappings = [
            ['old' => 'unified', 'new' => 'Not Affiliated'],
            ['old' => 'UNIFIED', 'new' => 'Not Affiliated'],
            ['old' => 'not affiliated', 'new' => 'Not Affiliated'],
            ['old' => 'not-affiliated', 'new' => 'Not Affiliated'],
            ['old' => 'university-wide', 'new' => 'Not Affiliated'],
            ['old' => 'university wide', 'new' => 'Not Affiliated'],
            ['old' => 'departmental', 'new' => 'Not Affiliated'], // Will be updated based on college_id
            ['old' => '', 'new' => 'Not Affiliated'],
            ['old' => 'cas', 'new' => 'CAS'],
            ['old' => 'coe', 'new' => 'COE'],
            ['old' => 'cme', 'new' => 'CME'],
            ['old' => 'cot', 'new' => 'COT'],
            ['old' => 'coed', 'new' => 'COED'],
            ['old' => 'ccict', 'new' => 'CCICT'],
            ['old' => 'College of Arts and Sciences', 'new' => 'CAS'],
            ['old' => 'College of Engineering', 'new' => 'COE'],
            ['old' => 'College of Management and Entrepreneurship', 'new' => 'CME'],
            ['old' => 'College of Technology', 'new' => 'COT'],
            ['old' => 'College of Education', 'new' => 'COED'],
            ['old' => 'College of Computer, Information and Communications Technology', 'new' => 'CCICT'],
        ];
        
        foreach ($mappings as $mapping) {
            DB::table('organization_details')
                ->whereRaw('LOWER(orgs_type) = ?', [strtolower($mapping['old'])])
                ->update(['orgs_type' => $mapping['new']]);
        }
        
        // Update based on college_id if available
        $collegeMap = [1 => 'CAS', 2 => 'COE', 3 => 'CME', 4 => 'COT', 5 => 'COED', 6 => 'CCICT'];
        foreach ($collegeMap as $collegeId => $collegeCode) {
            DB::table('organization_details')
                ->where('college_id', $collegeId)
                ->update(['orgs_type' => $collegeCode]);
        }
        
        // Set NULL values to default
        DB::table('organization_details')
            ->whereNull('orgs_type')
            ->orWhere('orgs_type', '')
            ->update(['orgs_type' => 'Not Affiliated']);
    }
    
    /**
     * Normalize data in organization_applications table
     */
    private function normalizeOrganizationApplicationsData(): void
    {
        $mappings = [
            ['old' => 'unified', 'new' => 'Not Affiliated'],
            ['old' => 'UNIFIED', 'new' => 'Not Affiliated'],
            ['old' => 'departmental', 'new' => 'Not Affiliated'], // Will be updated based on college
            ['old' => '', 'new' => 'Not Affiliated'],
            ['old' => 'cas', 'new' => 'CAS'],
            ['old' => 'coe', 'new' => 'COE'],
            ['old' => 'cme', 'new' => 'CME'],
            ['old' => 'cot', 'new' => 'COT'],
            ['old' => 'coed', 'new' => 'COED'],
            ['old' => 'ccict', 'new' => 'CCICT'],
        ];
        
        foreach ($mappings as $mapping) {
            DB::table('organization_applications')
                ->whereRaw('LOWER(organization_type) = ?', [strtolower($mapping['old'])])
                ->update(['organization_type' => $mapping['new']]);
        }
        
        // Update departmental orgs based on organization_college column
        $collegeNameMap = [
            'College of Arts and Sciences' => 'CAS',
            'College of Engineering' => 'COE',
            'College of Management and Entrepreneurship' => 'CME',
            'College of Technology' => 'COT',
            'College of Education' => 'COED',
            'College of Computer, Information and Communications Technology' => 'CCICT',
            'CAS' => 'CAS',
            'COE' => 'COE',
            'CME' => 'CME',
            'COT' => 'COT',
            'COED' => 'COED',
            'CCICT' => 'CCICT',
        ];
        
        foreach ($collegeNameMap as $collegeName => $collegeCode) {
            DB::table('organization_applications')
                ->where('organization_college', $collegeName)
                ->whereNotIn('organization_type', ['CAS', 'COE', 'CME', 'COT', 'COED', 'CCICT'])
                ->update(['organization_type' => $collegeCode]);
        }
        
        // Set NULL values to default
        DB::table('organization_applications')
            ->whereNull('organization_type')
            ->update(['organization_type' => 'Not Affiliated']);
    }
};

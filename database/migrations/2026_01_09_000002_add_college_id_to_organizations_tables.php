<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add college_id to organizations table
        if (Schema::hasTable('organizations') && !Schema::hasColumn('organizations', 'college_id')) {
            Schema::table('organizations', function (Blueprint $table) {
                $table->unsignedTinyInteger('college_id')->nullable()->after('orgs_type');
            });
        }

        // Add college_id to organization_details table
        if (Schema::hasTable('organization_details') && !Schema::hasColumn('organization_details', 'college_id')) {
            Schema::table('organization_details', function (Blueprint $table) {
                // Add after orgs_college if it exists, otherwise just add the column
                if (Schema::hasColumn('organization_details', 'orgs_college')) {
                    $table->unsignedTinyInteger('college_id')->nullable()->after('orgs_college');
                } else {
                    $table->unsignedTinyInteger('college_id')->nullable();
                }
            });
        }

        // Add college_id to organization_applications table if not exists
        if (Schema::hasTable('organization_applications') && !Schema::hasColumn('organization_applications', 'college_id')) {
            Schema::table('organization_applications', function (Blueprint $table) {
                // Add after organization_college if it exists, otherwise just add the column
                if (Schema::hasColumn('organization_applications', 'organization_college')) {
                    $table->unsignedTinyInteger('college_id')->nullable()->after('organization_college');
                } else {
                    $table->unsignedTinyInteger('college_id')->nullable();
                }
            });
        }

        // Update orgs_type column in organization_details to have proper values
        // unified = 'Not Affiliated', departmental = college code (CAS, COE, etc.)
        
        // Map existing organization_college values to college_id
        $collegeMapping = [
            'CAS' => 1,
            'COE' => 2,
            'CME' => 3,
            'COT' => 4,
            'COED' => 5,
            'CCICT' => 6,
            'College of Arts and Sciences' => 1,
            'College of Engineering' => 2,
            'College of Management and Entrepreneurship' => 3,
            'College of Technology' => 4,
            'College of Education' => 5,
            'College of Computer, Information and Communications Technology' => 6,
        ];

        // Update organization_details with college_id based on orgs_college (only if orgs_college column exists)
        if (Schema::hasTable('organization_details') && Schema::hasColumn('organization_details', 'orgs_college')) {
            foreach ($collegeMapping as $collegeName => $collegeId) {
                DB::table('organization_details')
                    ->where('orgs_college', 'LIKE', "%{$collegeName}%")
                    ->update(['college_id' => $collegeId]);
            }
        }

        // Update organization_applications with college_id based on organization_college
        if (Schema::hasTable('organization_applications') && Schema::hasColumn('organization_applications', 'organization_college')) {
            foreach ($collegeMapping as $collegeName => $collegeId) {
                DB::table('organization_applications')
                    ->where('organization_college', 'LIKE', "%{$collegeName}%")
                    ->update(['college_id' => $collegeId]);
            }
        }

        // Update orgs_type in organization_details (only if required columns exist)
        if (Schema::hasTable('organization_details') && Schema::hasColumn('organization_details', 'orgs_college')) {
            // For unified organizations (no college), set orgs_type to 'Not Affiliated'
            DB::table('organization_details')
                ->whereNull('college_id')
                ->orWhere('orgs_type', 'LIKE', '%unified%')
                ->update(['orgs_type' => 'Not Affiliated', 'orgs_college' => 'Not Affiliated']);

            // For departmental organizations, update orgs_type to the college code
            if (Schema::hasTable('colleges')) {
                $colleges = DB::table('colleges')->get();
                foreach ($colleges as $college) {
                    DB::table('organization_details')
                        ->where('college_id', $college->college_id)
                        ->update([
                            'orgs_type' => $college->college_code,
                            'orgs_college' => $college->college_code
                        ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('organizations') && Schema::hasColumn('organizations', 'college_id')) {
            Schema::table('organizations', function (Blueprint $table) {
                $table->dropColumn('college_id');
            });
        }

        if (Schema::hasTable('organization_details') && Schema::hasColumn('organization_details', 'college_id')) {
            Schema::table('organization_details', function (Blueprint $table) {
                $table->dropColumn('college_id');
            });
        }

        if (Schema::hasTable('organization_applications') && Schema::hasColumn('organization_applications', 'college_id')) {
            Schema::table('organization_applications', function (Blueprint $table) {
                $table->dropColumn('college_id');
            });
        }
    }
};

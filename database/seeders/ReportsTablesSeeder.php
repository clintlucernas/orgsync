<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReportsTablesSeeder extends Seeder
{
    public function run()
    {
        // Try to find at least one organization to attach records to
        $org = DB::table('organization')->first();

        if (!$org) {
            // If there is no organization, create a small dummy org if migrations permit
            $orgs_id = 'ORGS0001';
            // Be careful not to duplicate; only insert if not exists
            $exists = DB::table('organization')->where('orgs_id', $orgs_id)->exists();
            if (!$exists) {
                DB::table('organization')->insert([
                    'orgs_id' => $orgs_id,
                    'user_id' => 1,
                    'orgs_name' => 'Sample Organization',
                    'orgs_type' => 'sample',
                    'orgs_status' => 1,
                    'abbreviation' => 'SAMPLE',
                    'email' => 'org@example.com',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $org = DB::table('organization')->where('orgs_id', $orgs_id)->first();
        }

        // seed org_events (detect which org column is present)
        if (DB::getSchemaBuilder()->hasTable('org_events')) {
            $orgCol = DB::getSchemaBuilder()->hasColumn('org_events', 'orgs_id') ? 'orgs_id' : (DB::getSchemaBuilder()->hasColumn('org_events', 'org_id') ? 'org_id' : null);
            $orgVal = $orgCol === 'orgs_id' ? ($org->orgs_id ?? null) : ($org->id ?? $org->orgs_id ?? null);

            $rows = [
                [
                    ($orgCol ?? 'orgs_id') => $orgVal,
                    'event_name' => 'Community Cleanup',
                    'award_earned' => null,
                    'is_sdg_event' => 1,
                    'is_collab_sao' => 0,
                    'submission_late_count' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    ($orgCol ?? 'orgs_id') => $orgVal,
                    'event_name' => 'Student Forum',
                    'award_earned' => 'Best Presentation',
                    'is_sdg_event' => 0,
                    'is_collab_sao' => 1,
                    'submission_late_count' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ];

            DB::table('org_events')->insert($rows);
        }

        // seed org_financials (detect which org column is present)
        if (DB::getSchemaBuilder()->hasTable('org_financials')) {
            $orgCol = DB::getSchemaBuilder()->hasColumn('org_financials', 'orgs_id') ? 'orgs_id' : (DB::getSchemaBuilder()->hasColumn('org_financials', 'org_id') ? 'org_id' : null);
            $orgVal = $orgCol === 'orgs_id' ? ($org->orgs_id ?? null) : ($org->id ?? $org->orgs_id ?? null);

            $rows = [
                [
                    ($orgCol ?? 'orgs_id') => $orgVal,
                    'expense' => 250.00,
                    'profit' => 500.00,
                    'total_money' => 1250.00,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    ($orgCol ?? 'orgs_id') => $orgVal,
                    'expense' => 100.00,
                    'profit' => 150.00,
                    'total_money' => 500.00,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ];

            DB::table('org_financials')->insert($rows);
        }
    }
}

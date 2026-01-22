<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Check table counts
echo "=== Table Counts ===\n";
echo "organization_applications: " . DB::table('organization_applications')->count() . "\n";
echo "organization: " . DB::table('organization')->count() . "\n";
echo "organization_details: " . DB::table('organization_details')->count() . "\n";
echo "\n";

// Check organization_details table (the main orgs table)
echo "=== Organization Details ===\n";
$orgsDetails = DB::table('organization_details')
    ->select('orgs_id', 'orgs_name', 'orgs_type', 'orgs_college', 'orgs_status')
    ->get();
foreach ($orgsDetails as $org) {
    echo "- {$org->orgs_name} (ID: {$org->orgs_id}, Type: {$org->orgs_type}, College: {$org->orgs_college}, Status: {$org->orgs_status})\n";
}

// Check events for these organizations
echo "\n=== Events by Organization ===\n";
$events = DB::table('event')
    ->join('organization_details', 'event.orgs_id', '=', 'organization_details.orgs_id')
    ->select('organization_details.orgs_name', 'event.ev_status', DB::raw('count(*) as cnt'))
    ->groupBy('organization_details.orgs_name', 'event.ev_status')
    ->get();
foreach ($events as $e) {
    echo "{$e->orgs_name}: {$e->ev_status} = {$e->cnt}\n";
}

// Check completed events with finance reports
echo "\n=== Completed Events ===\n";
$completed = DB::table('event as e')
    ->join('event_details as ed', 'e.event_det_id', '=', 'ed.event_det_id')
    ->where('e.ev_status', 'COMPLETED')
    ->select('e.event_id', 'ed.ev_name', 'e.orgs_id', 'e.ev_status')
    ->get();
foreach ($completed as $evt) {
    echo "- {$evt->ev_name} (ID: {$evt->event_id}, Org: {$evt->orgs_id})\n";
}

// Check finance reports
echo "\n=== Finance Reports ===\n";
$financeCount = DB::table('event_finance_reports')->count();
echo "Total finance reports: {$financeCount}\n";
$financeReports = DB::table('event_finance_reports')
    ->select('event_id', 'total_expenses', 'total_income', 'created_at')
    ->get();
foreach ($financeReports as $fr) {
    echo "- Event ID: {$fr->event_id}, Expenses: {$fr->total_expenses}, Income: {$fr->total_income}\n";
}

foreach ($accredited as $org) {
    echo "- {$org->organization_name}\n";
    echo "  OrgSync ID: {$org->orgsync_organization_id}\n";
    echo "  Adviser: {$org->adviser_name} ({$org->adviser_email})\n";
    echo "  SAS Status: {$org->sas_approval_status}, CD Status: {$org->cd_approval_status}\n\n";
}

// Check all organizations with status
echo "\n=== All Organization Applications Status Summary ===\n";
$summary = DB::table('organization_applications')
    ->selectRaw("final_status, count(*) as cnt")
    ->groupBy('final_status')
    ->get();

foreach ($summary as $row) {
    echo "{$row->final_status}: {$row->cnt}\n";
}

// Check completed events
echo "\n=== Completed Events Summary ===\n";
$completedEvents = DB::table('event')
    ->whereIn(DB::raw('UPPER(ev_status)'), ['COMPLETED', 'DONE'])
    ->count();
echo "Completed events: {$completedEvents}\n";

// Also check events table
$eventStatuses = DB::table('event')
    ->selectRaw("ev_status, count(*) as cnt")
    ->groupBy('ev_status')
    ->get();

echo "\n=== Event Status Summary ===\n";
foreach ($eventStatuses as $row) {
    echo "{$row->ev_status}: {$row->cnt}\n";
}

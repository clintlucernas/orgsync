<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckOrgsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:orgs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check organizations and users data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Organization table structure:');
        $columns = DB::select("DESCRIBE organization");
        foreach ($columns as $column) {
            $this->line("Column: {$column->Field}, Type: {$column->Type}, Key: {$column->Key}, Extra: {$column->Extra}");
        }
        
        $this->info('\nOrganizations:');
        $orgs = DB::table('organization')->get();
        foreach ($orgs as $org) {
            $this->line("ID: {$org->orgs_id}, Name: {$org->orgs_name}, Email: {$org->email}, Username: {$org->username}");
        }

        $this->info('\nUsers table columns:');
        $columns = DB::select("DESCRIBE users");
        foreach ($columns as $column) {
            $this->line("Column: {$column->Field}, Type: {$column->Type}");
        }
        
        $this->info('\nUsers with orgs_id:');
        $users = DB::table('users')->whereNotNull('orgs_id')->get();
        foreach ($users as $user) {
            $this->line("Username: {$user->username}, orgs_id: {$user->orgs_id}, Role: {$user->user_role}");
        }
        
        $this->info('\nAll users with organization roles:');
        $orgUsers = DB::table('users')->whereIn('user_role', ['organization_limited', 'organization_full'])->get();
        foreach ($orgUsers as $user) {
            $this->line("Username: {$user->username}, orgs_id: {$user->orgs_id}, Role: {$user->user_role}");
        }
        
        $this->info('\nTesting next orgs_id generation:');
        // Get the latest orgs_id from the database
        $latestId = DB::table('organization')
            ->whereRaw("orgs_id LIKE 'ORGS%'")
            ->orderByRaw("CAST(SUBSTRING(orgs_id, 5) AS UNSIGNED) DESC")
            ->value('orgs_id');
        
        $this->line("Latest ID in DB: {$latestId}");
        
        if ($latestId) {
            $numericPart = (int) substr($latestId, 4);
            $nextNumber = $numericPart + 1;
        } else {
            $nextNumber = 1;
        }
        
        $nextId = 'ORGS' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        $this->line("Next generated ID would be: {$nextId}");
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\IdGeneratorService;

class ManageIdCounters extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'id:manage {action} {table?} {--value=0}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Manage ID counters for auto-generated IDs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $action = $this->argument('action');
        $table = $this->argument('table');
        
        switch ($action) {
            case 'show':
                $this->showCounters($table);
                break;
                
            case 'reset':
                $this->resetCounter($table);
                break;
                
            case 'generate':
                $this->generateId($table);
                break;
                
            case 'init':
                $this->initCounter($table);
                break;
                
            default:
                $this->error('Invalid action. Available actions: show, reset, generate, init');
                $this->line('');
                $this->line('Examples:');
                $this->line('  php artisan id:manage show                    # Show all counters');
                $this->line('  php artisan id:manage show users              # Show specific counter');
                $this->line('  php artisan id:manage reset users --value=10  # Reset counter to 10');
                $this->line('  php artisan id:manage generate organizations  # Generate next ID');
                $this->line('  php artisan id:manage init newtable           # Initialize new counter');
        }
    }
    
    private function showCounters($table = null)
    {
        if ($table) {
            $counter = IdGeneratorService::getCounterInfo($table);
            if (empty($counter)) {
                $this->error("Counter for table '{$table}' not found.");
                return;
            }
            
            $this->table(['Field', 'Value'], [
                ['Table Name', $counter['table_name']],
                ['Prefix', $counter['prefix']],
                ['Current Number', $counter['current_number']],
                ['Padding', $counter['padding']],
                ['Next ID', $counter['prefix'] . str_pad($counter['current_number'] + 1, $counter['padding'], '0', STR_PAD_LEFT)],
                ['Updated At', $counter['updated_at']],
            ]);
        } else {
            $counters = IdGeneratorService::getAllCounters();
            
            $tableData = [];
            foreach ($counters as $counter) {
                $nextId = $counter->prefix . str_pad($counter->current_number + 1, $counter->padding, '0', STR_PAD_LEFT);
                $tableData[] = [
                    $counter->table_name,
                    $counter->prefix,
                    $counter->current_number,
                    $nextId,
                    $counter->updated_at
                ];
            }
            
            $this->table(['Table', 'Prefix', 'Current #', 'Next ID', 'Updated'], $tableData);
        }
    }
    
    private function resetCounter($table)
    {
        if (!$table) {
            $this->error('Table name is required for reset action.');
            return;
        }
        
        $value = (int) $this->option('value');
        
        if ($this->confirm("Reset counter for '{$table}' to {$value}?")) {
            if (IdGeneratorService::resetCounter($table, $value)) {
                $this->info("Counter for '{$table}' reset to {$value}.");
            } else {
                $this->error("Failed to reset counter for '{$table}'.");
            }
        }
    }
    
    private function generateId($table)
    {
        if (!$table) {
            $this->error('Table name is required for generate action.');
            return;
        }
        
        try {
            $nextId = IdGeneratorService::generateNextId($table);
            $this->info("Generated ID: {$nextId}");
        } catch (\Exception $e) {
            $this->error("Failed to generate ID: " . $e->getMessage());
        }
    }
    
    private function initCounter($table)
    {
        if (!$table) {
            $this->error('Table name is required for init action.');
            return;
        }
        
        $prefix = $this->ask("Enter prefix for {$table}", strtoupper(substr($table, 0, 4)));
        $padding = (int) $this->ask('Enter padding length', 4);
        
        if (IdGeneratorService::initializeCounter($table, $prefix, $padding)) {
            $this->info("Counter initialized for '{$table}' with prefix '{$prefix}' and padding {$padding}.");
        } else {
            $this->error("Failed to initialize counter for '{$table}'.");
        }
    }
}

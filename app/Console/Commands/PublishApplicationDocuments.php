<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OrganizationApplication;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublishApplicationDocuments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orgsync:publish-docs {--dry-run : Show what would be done without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Copy uploaded application documents into the public storage disk and update DB paths';

    /**
     * Mapping of model fields to destination folder under public disk.
     *
     * @var array
     */
    protected $fieldMap = [
        'cor_file_path' => 'cor_files',
        'student_id_photo_path' => 'student_id_photos',
        'constitution_bylaws_path' => 'constitution_bylaws',
        'officers_list_path' => 'officers_lists',
        'members_list_path' => 'members_lists',
        'activity_plan_path' => 'activity_plans',
        'endorsement_letter_path' => 'endorsement_letters',
        'logo_path' => 'organization_logos'
    ];

    public function handle()
    {
        $dry = $this->option('dry-run');

        $this->info('Starting publish of application documents' . ($dry ? ' (dry run)' : ''));

        $apps = OrganizationApplication::all();
        $total = $apps->count();
        $this->info("Found {$total} application(s) to process.");

        $copied = 0;
        $skipped = 0;
        $errors = 0;

        foreach ($apps as $app) {
            $this->line("Processing application ID={$app->id} ({$app->organization_name})...");

            foreach ($this->fieldMap as $field => $folder) {
                $path = data_get($app, $field);
                if (!$path) {
                    $this->line("  - {$field}: no file set, skipping");
                    $skipped++;
                    continue;
                }

                // If already on public disk (exists), skip
                if (Storage::disk('public')->exists($path)) {
                    $this->line("  - {$field}: already in public disk ({$path}), skipping");
                    $skipped++;
                    continue;
                }

                // Check if file exists on default disk
                if (!Storage::exists($path) && !Storage::disk('local')->exists($path) && !Storage::disk('public')->exists($path)) {
                    $this->warn("  - {$field}: source file not found: {$path}");
                    $errors++;
                    continue;
                }

                try {
                    // read from whichever disk has the file
                    $sourceDisk = Storage::disk('local');
                    if (Storage::disk('public')->exists($path)) {
                        $sourceDisk = Storage::disk('public');
                    } elseif (Storage::exists($path)) {
                        $sourceDisk = Storage::disk(config('filesystems.default'));
                    }

                    $basename = basename($path);
                    $safeName = Str::slug(pathinfo($basename, PATHINFO_FILENAME));
                    $ext = pathinfo($basename, PATHINFO_EXTENSION);
                    $newName = $app->id . '_' . $safeName . ($ext ? '.' . $ext : '');
                    $destPath = $folder . '/' . $newName;

                    $this->line("  - {$field}: will copy to public/{$destPath}");

                    if ($dry) {
                        $copied++;
                        continue;
                    }

                    // Read stream and put to public disk
                    $stream = $sourceDisk->readStream($path);
                    if ($stream === false) {
                        // fallback to get
                        $contents = $sourceDisk->get($path);
                        Storage::disk('public')->put($destPath, $contents);
                    } else {
                        Storage::disk('public')->put($destPath, $stream);
                        if (is_resource($stream)) {
                            fclose($stream);
                        }
                    }

                    // update DB field to new public-relative path
                    $app->{$field} = $destPath;
                    $app->save();

                    $this->line("    -> copied and updated field {$field} to {$destPath}");
                    $copied++;

                } catch (\Exception $e) {
                    $this->error("    -> error copying {$path}: " . $e->getMessage());
                    $errors++;
                }
            }
        }

        $this->info('Done. Summary:');
        $this->info("  copied: {$copied}");
        $this->info("  skipped: {$skipped}");
        $this->info("  errors: {$errors}");

        return 0;
    }
}

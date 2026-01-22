<?php
// Simple test: create an announcement record to confirm model uses modern columns
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Announcement;

try {
    $ann = Announcement::create([
        'title' => 'Test Announcement - 2026-01-15',
        'message' => 'This is a test announcement created by automated test.',
        'is_emergency' => false,
        'is_active' => true,
        'created_by' => 'automated_test',
        'target_audience' => 'all',
        'published_at' => now(),
        'views_count' => 0
    ]);

    echo "Created announcement ID: " . ($ann->id ?? 'N/A') . "\n";
    echo "Stored title column: " . (\Illuminate\Support\Facades\DB::table('announcements')->where('id', $ann->id)->value('title')) . "\n";
    echo "Stored content column: " . (\Illuminate\Support\Facades\DB::table('announcements')->where('id', $ann->id)->value('content')) . "\n";
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}

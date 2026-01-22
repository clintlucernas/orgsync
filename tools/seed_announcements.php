<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Announcement;

// Create sample announcements
$announcements = [
    [
        'title' => 'Welcome to OrgSync+',
        'content' => 'We are excited to announce the launch of the new announcements feature! Stay tuned for important updates and events from SAS and your organization advisers.',
        'type' => 'important',
        'priority' => 'high',
        'target_audience' => 'all',
        'published_at' => now(),
        'is_active' => true,
        'is_pinned' => true,
        'created_by' => 'System'
    ],
    [
        'title' => 'Upcoming Accreditation Deadline',
        'content' => 'All student organizations are reminded that the accreditation renewal deadline is approaching. Please ensure all required documents are submitted by the end of the month.',
        'type' => 'event',
        'priority' => 'urgent',
        'target_audience' => 'organizations',
        'published_at' => now(),
        'expires_at' => now()->addMonth(),
        'is_active' => true,
        'is_pinned' => false,
        'created_by' => 'SAS Admin'
    ],
    [
        'title' => 'System Maintenance Notice',
        'content' => 'The OrgSync+ system will undergo scheduled maintenance this weekend. Please save your work and expect brief interruptions during this time.',
        'type' => 'maintenance',
        'priority' => 'normal',
        'target_audience' => 'all',
        'published_at' => now(),
        'expires_at' => now()->addWeek(),
        'is_active' => true,
        'is_pinned' => false,
        'created_by' => 'IT Department'
    ],
    [
        'title' => 'New Event Submission Guidelines',
        'content' => 'Please review the updated guidelines for submitting event proposals. The new requirements include additional documentation for SDG-aligned events.',
        'type' => 'general',
        'priority' => 'normal',
        'target_audience' => 'organizations',
        'published_at' => now(),
        'is_active' => true,
        'is_pinned' => false,
        'created_by' => 'SAS Admin'
    ]
];

foreach ($announcements as $data) {
    $announcement = Announcement::create($data);
    echo "Created announcement: {$announcement->title}\n";
}

echo "\nSample announcements created successfully!\n";

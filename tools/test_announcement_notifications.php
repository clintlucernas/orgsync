<?php
// Test: create announcement and invoke private notification creator via reflection
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Announcement;
use App\Models\UserNotification;
use App\Http\Controllers\SasAnnouncementController;

$ann = Announcement::create([
    'title' => 'Notification Test ' . time(),
    'message' => 'Notification test content',
    'is_emergency' => false,
    'is_active' => true,
    'created_by' => 'SAS Admin Test',
    'target_audience' => 'all',
    'published_at' => now(),
    'views_count' => 0
]);

$before = UserNotification::where('announcement_id', $ann->id)->count();

$controller = new SasAnnouncementController();
$ref = new ReflectionClass($controller);
$method = $ref->getMethod('createNotificationsForAnnouncement');
$method->setAccessible(true);
$method->invoke($controller, $ann);

$after = UserNotification::where('announcement_id', $ann->id)->count();

echo "Notifications before: {$before}\n";
echo "Notifications after: {$after}\n";
if ($after > $before) echo "Notifications created successfully.\n";
else echo "No notifications created.\n";

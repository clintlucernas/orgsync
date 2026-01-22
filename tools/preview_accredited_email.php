<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\OrganizationApplication;
use App\Mail\OrganizationAccountCreated;

// Get an approved application or create sample data for testing
$appRecord = OrganizationApplication::where('sas_approval_status', 'approved')->first();

if (!$appRecord) {
    // Use any available application for testing
    $appRecord = OrganizationApplication::first();
}

if (!$appRecord) {
    // Create a mock application for preview purposes
    $appRecord = new OrganizationApplication([
        'organization_name' => 'Sample Student Organization',
        'abbreviation' => 'SSO',
        'organization_email' => 'sso@example.com',
        'president_name' => 'John Doe',
        'cd_comments' => 'Approved with commendation',
        'internal_notes' => 'Excellent application and documentation'
    ]);
}

// Generate credentials based on abbreviation
$abbrev = strtolower(preg_replace('/[^a-z0-9]/', '', $appRecord->abbreviation ?? 'org'));
$credentials = [
    'username' => $abbrev . 'orgsync',
    'password' => $abbrev . 'orgsyncplus$2025'
];

$loginUrl = config('app.url') . '/login';
$organizationEmail = $appRecord->organization_email ?? $appRecord->email_address ?? 'organization@example.com';

$mail = new OrganizationAccountCreated($appRecord, $credentials, $loginUrl, $organizationEmail);

try {
    $html = $mail->render();
    
    // Create directory if it doesn't exist
    $dir = storage_path('app/email-previews');
    if (!file_exists($dir)) {
        mkdir($dir, 0755, true);
    }
    
    // Save preview file
    $filename = 'accredited_organization_email_' . date('Y-m-d_H-i-s') . '.html';
    $filepath = $dir . '/' . $filename;
    file_put_contents($filepath, $html);
    
    echo "✅ Email preview generated successfully!\n";
    echo "📁 File saved to: {$filepath}\n";
    echo "🌐 Open the file in your browser to preview the email\n\n";
    
    echo "📧 Email Details:\n";
    echo "   Organization: {$appRecord->organization_name}\n";
    echo "   Email To: {$organizationEmail}\n";
    echo "   Username: {$credentials['username']}\n";
    echo "   Password: {$credentials['password']}\n";
    echo "   Login URL: {$loginUrl}\n";
    
} catch (Exception $e) {
    echo "❌ Error generating email preview: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
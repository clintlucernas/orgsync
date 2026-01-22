<?php
require __DIR__ . '/../vendor/autoload.php';

// Create a mock organization application data
$mockData = [
    'organizationName' => 'Computer Science Society',
    'abbreviation' => 'CSS',
    'organizationEmail' => 'css@ctu.edu.ph',
    'presidentName' => 'Maria Santos',
    'username' => 'cssorgsync',
    'password' => 'cssorgsyncplus$2025',
    'loginUrl' => 'https://orgsync.ctu.edu.ph/login',
    'approvalDate' => date('F d, Y'),
    'approvalTime' => date('h:i A'),
    'cdNotes' => '',
    'finalApprovalNotes' => ''
];

// Read the email template
$templatePath = __DIR__ . '/../resources/views/emails/organization-account-created.blade.php';
$template = file_get_contents($templatePath);

// Simple template variable replacement (for preview purposes)
$html = str_replace([
    '{{ $organizationName }}',
    '{{ $username }}',
    '{{ $password }}',
    '{{ $loginUrl }}',
    "{{ asset('graphics/email_coverImage.jpg') }}",
    "{{ date('Y') }}"
], [
    $mockData['organizationName'],
    $mockData['username'],
    $mockData['password'],
    $mockData['loginUrl'],
    '/graphics/email_coverImage.jpg',
    date('Y')
], $template);

// Remove Blade directives for preview
$html = preg_replace('/@if\([^}]+\).*?@endif/s', '', $html);
$html = preg_replace('/@push\([^}]+\).*?@endpush/s', '', $html);

// Create directory if it doesn't exist
$dir = __DIR__ . '/../storage/app/email-previews';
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

echo "📧 Mock Email Details:\n";
echo "   Organization: {$mockData['organizationName']}\n";
echo "   Email To: {$mockData['organizationEmail']}\n";
echo "   Username: {$mockData['username']}\n";
echo "   Password: {$mockData['password']}\n";
echo "   Login URL: {$mockData['loginUrl']}\n\n";

echo "🎨 Email Structure Implemented:\n";
echo "   ✓ Cover image (email_coverImage.jpg)\n";
echo "   ✓ Personalized greeting with organization name\n";
echo "   ✓ Official accreditation message\n";
echo "   ✓ Login credentials section\n";
echo "   ✓ Password change reminder\n";
echo "   ✓ Website section (placeholder for official link)\n";
echo "   ✓ Contact information (Facebook & email)\n";
echo "   ✓ Professional footer\n";
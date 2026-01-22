<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Official Accredited Organization - OrgSync+</title>
    <style>
        body { 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial; 
            background: #f4f6f9; 
            margin: 0; 
            padding: 0; 
            line-height: 1.6;
        }
        .container { 
            max-width: 700px; 
            margin: 32px auto; 
            background: white; 
            border-radius: 8px; 
            overflow: hidden; 
            box-shadow: 0 6px 18px rgba(0,0,0,0.08); 
        }
        .cover-image { 
            width: 100%; 
            height: 200px; 
            overflow: hidden;
            text-align: center;
        }
        .cover-image img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }
        .content { 
            padding: 30px; 
            color: #333; 
        }
        .greeting { 
            font-size: 18px; 
            font-weight: 600; 
            margin-bottom: 20px; 
            color: #2c3e50;
        }
        .main-text { 
            font-size: 16px; 
            margin-bottom: 25px; 
            color: #34495e;
            line-height: 1.7;
        }
        .credentials-section {
            background: #f8fbff;
            border: 2px solid #3498db;
            border-radius: 8px;
            padding: 25px;
            margin: 25px 0;
        }
        .credentials-title {
            font-size: 18px;
            font-weight: 700;
            color: #2980b9;
            margin-bottom: 20px;
            text-align: center;
        }
        .credential-item {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .credential-label {
            font-weight: 600;
            color: #2c3e50;
            min-width: 100px;
            margin-right: 10px;
        }
        .credential-value {
            font-family: 'Courier New', monospace;
            font-size: 16px;
            font-weight: 700;
            color: #2980b9;
            background: #fff;
            padding: 8px 12px;
            border-radius: 4px;
            border: 1px solid #bdc3c7;
            flex: 1;
        }
        .password-note {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 6px;
            padding: 15px;
            margin: 20px 0;
            color: #856404;
        }
        .website-section {
            background: #e8f5e8;
            border: 1px solid #a8d8a8;
            border-radius: 6px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }
        .website-note {
            color: #27ae60;
            font-style: italic;
            margin: 10px 0;
        }
        .contact-section {
            border-top: 2px solid #ecf0f1;
            padding-top: 20px;
            margin-top: 30px;
        }
        .contact-info {
            font-size: 15px;
            color: #7f8c8d;
            margin: 8px 0;
        }
        .contact-link {
            color: #3498db;
            text-decoration: none;
        }
        .contact-link:hover {
            text-decoration: underline;
        }
        .footer {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 20px 30px;
            text-align: center;
            font-size: 14px;
        }
        .signature {
            margin-top: 30px;
            font-weight: 600;
            color: #2c3e50;
        }
        @media (max-width: 600px) {
            .container { margin: 12px; }
            .content { padding: 20px; }
            .credential-item { flex-direction: column; align-items: flex-start; }
            .credential-label { margin-bottom: 5px; }
            .credential-value { width: 100%; box-sizing: border-box; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Cover Image -->
        <div class="cover-image">
            @php
                $imagePath = public_path('graphics/orgsync-bg.jpg');
                $imageExists = file_exists($imagePath);
                $imageTooLarge = $imageExists && filesize($imagePath) > 500000;
                
                // For Laravel Mailables, we need to use asset URL or data URI
                if ($imageExists && !$imageTooLarge) {
                    $imageData = base64_encode(file_get_contents($imagePath));
                    $mimeType = mime_content_type($imagePath);
                    $dataUri = "data:{$mimeType};base64,{$imageData}";
                }
            @endphp
            
            @if($imageExists && !$imageTooLarge)
                <!-- Use data URI for inline image -->
                <img src="{{ $dataUri }}" 
                     alt="CTU Student Affairs Office" 
                     style="width: 100%; height: 200px; object-fit: cover; display: block;">
            @else
                <!-- Lightweight gradient header to prevent email clipping -->
                <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; font-weight: 600; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                    <div style="text-align: center; padding: 20px;">
                        <div style="font-size: 48px; margin-bottom: 10px;">🏛️</div>
                        <div style="font-size: 20px; font-weight: 700;">Student Affairs Office</div>
                        <div style="font-size: 16px; margin-top: 8px; opacity: 0.9;">Cebu Technological University</div>
                    </div>
                </div>
            @endif
        </div>

        <div class="content">
            <!-- Greeting -->
            <div class="greeting">Dear {{ $organizationName }},</div>

            <!-- Main Message -->
            <div class="main-text">
                🎉 <strong>Congratulations!</strong> 🎉
            </div>

            <div class="main-text">
                We are pleased to inform you that <strong>{{ $organizationName }}</strong> has successfully completed the final approval process and is now officially recognized as a <strong>FULLY ACCREDITED ORGANIZATION</strong> of Cebu Technological University - Main Campus under the Student Affairs and Services Office (SAS).
            </div>

            <div class="main-text">
                Your organization now has <strong>complete access to all OrgSync+ features and services</strong>. You can now utilize the full capabilities of the platform to manage your organization's activities, events, and member engagement.
            </div>

            <div class="credentials-section">
                <div class="credentials-title">✓ Full Accreditation Complete</div>
                <div style="text-align: center; color: #27ae60; font-size: 16px; margin-top: 10px;">
                    You may now log in using the credentials sent to you during SAS approval to access all OrgSync+ features.
                </div>
            </div>

            <!-- Website Section -->
            <div class="website-section">
                <strong>If you wish to proceed directly to the website:</strong>
                <div class="website-note">(Official link will be provided soon)</div>
            </div>

            <!-- Contact Information -->
            <div class="contact-section">
                <div class="main-text">
                    If you have other concerns, kindly message us at 
                    <a href="https://www.facebook.com/CTUSAO" class="contact-link" target="_blank">https://www.facebook.com/CTUSAO</a> 
                    or email us at 
                    <a href="mailto:sao@ctu.edu.ph" class="contact-link">sao@ctu.edu.ph</a>
                </div>
            </div>

            <!-- Signature -->
            <div class="signature">
                Thank you.
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <strong>Student Affairs and Services Office (SAS)</strong><br>
            Cebu Technological University - Main Campus<br>
            © {{ date('Y') }} OrgSync+ · All rights reserved
        </div>
    </div>
</body>
</html>
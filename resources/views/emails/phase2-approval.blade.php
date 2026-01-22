<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Official Accredited Organization - Certificate of Accreditation</title>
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
        .certificate-section {
            background: #f8fbff;
            border: 2px solid #3498db;
            border-radius: 8px;
            padding: 25px;
            margin: 25px 0;
            text-align: center;
        }
        .certificate-title {
            font-size: 18px;
            font-weight: 700;
            color: #2980b9;
            margin-bottom: 15px;
        }
        .certificate-note {
            font-size: 14px;
            color: #7f8c8d;
            font-style: italic;
        }
        .contact-section {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 6px;
            padding: 20px;
            margin: 25px 0;
        }
        .contact-text {
            font-size: 15px;
            color: #856404;
            margin-bottom: 10px;
        }
        .contact-link {
            color: #3498db;
            text-decoration: none;
        }
        .contact-link:hover {
            text-decoration: underline;
        }
        .signature {
            margin-top: 30px;
            font-size: 16px;
            color: #2c3e50;
        }
        .footer {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 25px;
            font-size: 14px;
        }
        .gradient-fallback {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Cover Image -->
        <div class="cover-image">
            @php
                $imagePath = public_path('images/email_coverImage.jpg');
                $imageExists = file_exists($imagePath);
                $imageSize = $imageExists ? filesize($imagePath) : 0;
            @endphp
            
            @if($imageExists && $imageSize < 1048576)
                <img src="{{ asset('images/email_coverImage.jpg') }}" alt="CTU Cover Image">
            @else
                <div class="gradient-fallback">
                    <div>
                        <div style="font-size: 48px; margin-bottom: 10px;">🏛️</div>
                        <div style="font-size: 20px; font-weight: 700;">Student Affairs Office</div>
                        <div style="font-size: 16px; margin-top: 8px; opacity: 0.9;">Cebu Technological University</div>
                    </div>
                </div>
            @endif
        </div>

        <div class="content">
            <!-- Greeting -->
            <div class="greeting">Greetings!</div>

            <!-- Main Message -->
            <div class="main-text">
                We would like to inform you that <strong>{{ $organizationName }}</strong> has been recognized as <strong>OFFICIAL ACCREDITED ORGANIZATION</strong> of Cebu Technological University - Main Campus under Student Affairs and Services Office (SAS).
            </div>

            <!-- Certificate Section -->
            <div class="certificate-section">
                <div class="certificate-title">Certificate of Accreditation (COA)</div>
                <div class="certificate-note">
                    Below is your Certificate of Accreditation. You may save this file as it serves as an official document.
                </div>
                <!-- Note: Certificate attachment would be handled in the controller -->
            </div>

            <div class="main-text">
                <strong>Congratulations</strong> and we're looking forward to your achievements as one organization.
            </div>

            <!-- Contact Information -->
            <div class="contact-section">
                <div class="contact-text">
                    If you have other concerns, kindly message us on Facebook: 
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
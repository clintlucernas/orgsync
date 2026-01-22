<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SAS Approval - OrgSync+ Limited Access</title>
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
        .note-section {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 6px;
            padding: 20px;
            margin: 25px 0;
            color: #856404;
        }
        .note-title {
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 10px;
            text-transform: uppercase;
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
            <img src="{{ asset('graphics/emailCover.jpg') }}" 
                 alt="OrgSync+ Email Cover" 
                 style="width: 100%; height: 200px; object-fit: cover; display: block;">
        </div>

        <div class="content">
            <!-- Greeting -->
            <div class="greeting">Dear {{ $organizationName }},</div>

            <!-- Main Message -->
            <div class="main-text">
                We would like to inform you that <strong>{{ $organizationName }}</strong> has been <strong>approved by the Student Affairs and Services (SAS)</strong> for initial accreditation.
            </div>

            <div class="main-text">
                Below is your login credentials for the OrgSync+ System:
            </div>

            <!-- Login Credentials -->
            <div class="credentials-section">
                <div class="credentials-title">Login Credentials</div>
                
                <div class="credential-item">
                    <span class="credential-label">Username:</span>
                    <div class="credential-value">{{ $username }}</div>
                </div>

                <div class="credential-item">
                    <span class="credential-label">Password:</span>
                    <div class="credential-value">{{ $password }}</div>
                </div>
            </div>

            <!-- Important Note -->
            <div class="note-section">
                <div class="note-title">NOTE:</div>
                <div>Upon logging in to the system, please change your desired password. Your access to the system is <strong>LIMITED</strong> wherein you can track realtime process of your organization application for accreditation.</div>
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
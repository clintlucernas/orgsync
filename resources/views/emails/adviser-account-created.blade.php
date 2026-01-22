<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adviser Account Created</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #0b63e6 0%, #1e3a8a 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 30px 25px;
        }
        .greeting {
            font-size: 18px;
            color: #1e3a8a;
            margin-bottom: 20px;
        }
        .message {
            margin-bottom: 25px;
            line-height: 1.8;
        }
        .credentials-box {
            background: #f8fafc;
            border: 2px solid #0b63e6;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
        }
        .credentials-box h3 {
            margin-top: 0;
            color: #0b63e6;
            font-size: 16px;
        }
        .credential-item {
            margin: 12px 0;
            padding: 10px;
            background: white;
            border-radius: 5px;
            border-left: 3px solid #0b63e6;
        }
        .credential-label {
            font-weight: 600;
            color: #666;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .credential-value {
            font-size: 16px;
            font-family: 'Courier New', monospace;
            color: #0f172a;
            font-weight: 600;
        }
        .btn {
            display: inline-block;
            padding: 14px 30px;
            background: #0b63e6;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin: 20px 0;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #1e3a8a;
        }
        .important-notice {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .important-notice strong {
            color: #856404;
        }
        .footer {
            background: #f8fafc;
            padding: 20px;
            text-align: center;
            font-size: 13px;
            color: #666;
            border-top: 1px solid #e6e9ef;
        }
        .organization-info {
            background: #e0f2fe;
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
            border-left: 4px solid #0284c7;
        }
        .steps {
            margin: 20px 0;
        }
        .step {
            margin: 10px 0;
            padding-left: 25px;
            position: relative;
        }
        .step:before {
            content: "→";
            position: absolute;
            left: 0;
            color: #0b63e6;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎓 Welcome to OrgSync+</h1>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">Your Organization Adviser Account is Ready</p>
        </div>
        
        <div class="content">
            <div class="greeting">
                Hello {{ $adviserName }},
            </div>
            
            <div class="message">
                <p>Congratulations! Your account as an <strong>Organization Adviser</strong> has been successfully created in the OrgSync+ system.</p>
                
                <div class="organization-info">
                    <strong>Organization:</strong> {{ $organizationName }} ({{ $organizationAbbreviation }})<br>
                    <strong>Your Role:</strong> Organization Adviser
                </div>
                
                <p>You have been appointed as the official adviser for <strong>{{ $organizationName }}</strong>. This role grants you access to manage and oversee the organization's activities, events, and member management within the OrgSync+ platform.</p>
            </div>
            
            <div class="credentials-box">
                <h3>🔐 Your Login Credentials</h3>
                <div class="credential-item">
                    <div class="credential-label">Username</div>
                    <div class="credential-value">{{ $username }}</div>
                </div>
                <div class="credential-item">
                    <div class="credential-label">Temporary Password</div>
                    <div class="credential-value">{{ $temporaryPassword }}</div>
                </div>
            </div>
            
            <div class="important-notice">
                <strong>⚠️ Important Security Notice:</strong>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>This is a <strong>temporary password</strong> that you must change upon your first login</li>
                    <li>Do not share your credentials with anyone</li>
                    <li>Keep this email secure or delete it after changing your password</li>
                </ul>
            </div>
            
            <div class="steps">
                <h3 style="color: #0b63e6;">Getting Started:</h3>
                <div class="step">Visit the OrgSync+ login page</div>
                <div class="step">Enter your username and temporary password</div>
                <div class="step">Create a new secure password when prompted</div>
                <div class="step">Complete your profile information</div>
                <div class="step">Start managing {{ $organizationAbbreviation }} activities!</div>
            </div>
            
            <div style="text-align: center;">
                <a href="{{ $loginUrl }}" class="btn">Login to OrgSync+</a>
            </div>
            
            <div class="message" style="margin-top: 30px;">
                <h4 style="color: #0b63e6;">As an Organization Adviser, you can:</h4>
                <ul>
                    <li>Monitor organization activities and events</li>
                    <li>Approve member registrations and applications</li>
                    <li>Access organization reports and analytics</li>
                    <li>Communicate with organization members</li>
                    <li>Oversee event planning and execution</li>
                </ul>
            </div>
            
            <p style="margin-top: 30px;">
                If you have any questions or need assistance, please contact the Student Affairs Services (SAS) office.
            </p>
            
            <p style="color: #666; font-style: italic; margin-top: 25px;">
                This account was created and approved by the SAS Admin team as part of the organization registration process for {{ $organizationName }}.
            </p>
        </div>
        
        <div class="footer">
            <p><strong>OrgSync+ - Student Organization Management System</strong></p>
            <p>Cebu Technological University | Student Affairs Services</p>
            <p style="margin-top: 10px; font-size: 12px;">
                This is an automated message. Please do not reply to this email.
            </p>
        </div>
    </div>
</body>
</html>

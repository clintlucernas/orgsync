<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Dean Invitation</title>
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
            margin: 30px auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #002b5c, #0a567f);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
        }
        .content h2 {
            color: #002b5c;
            font-size: 20px;
            margin-top: 0;
        }
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #002b5c;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .info-box strong {
            color: #002b5c;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background: #002b5c;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
        }
        .button:hover {
            background: #0a567f;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
        .warning {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎓 College Dean Account Invitation</h1>
            <p>OrgSync+ Student Organization Management System</p>
        </div>
        
        <div class="content">
            <h2>Welcome to OrgSync+!</h2>
            
            <p>You have been invited to create your College Dean account for the OrgSync+ system.</p>
            
            <div class="info-box">
                <strong>College:</strong> {{ $data['college'] }}<br>
                <strong>Invitation Expires:</strong> {{ $data['expires_at'] }}
            </div>
            
            <p>As a College Dean, you will have access to:</p>
            <ul>
                <li>Review and approve student organization applications</li>
                <li>Monitor organization activities and events</li>
                <li>Access comprehensive reporting and analytics</li>
                <li>Manage organizations within your college</li>
            </ul>
            
            <div style="text-align: center;">
                <a href="{{ $data['invitation_link'] }}" class="button">Accept Invitation & Create Account</a>
            </div>
            
            <div class="warning">
                <strong>⚠️ Important:</strong> This invitation link will expire on {{ $data['expires_at'] }}. Please complete your account setup before this date.
            </div>
            
            <p style="font-size: 12px; color: #666;">
                If the button above doesn't work, copy and paste this link into your browser:<br>
                <a href="{{ $data['invitation_link'] }}" style="color: #002b5c; word-break: break-all;">{{ $data['invitation_link'] }}</a>
            </p>
        </div>
        
        <div class="footer">
            <p>This is an automated email from OrgSync+ Student Organization Management System.<br>
            If you received this email in error, please ignore it.</p>
            <p>&copy; {{ date('Y') }} OrgSync+. All rights reserved.</p>
        </div>
    </div>
</body>
</html>

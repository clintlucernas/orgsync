<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OrgSync+ Adviser Invitation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            text-align: center;
            color: white;
        }
        .email-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
        }
        .email-body {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        .message-content {
            margin: 20px 0;
            line-height: 1.8;
        }
        .credentials-box {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 25px 0;
            border-radius: 5px;
        }
        .credential-item {
            margin: 12px 0;
            font-size: 15px;
        }
        .credential-label {
            font-weight: 600;
            color: #495057;
            display: inline-block;
            min-width: 180px;
        }
        .credential-value {
            color: #212529;
            font-family: 'Courier New', monospace;
            background: white;
            padding: 4px 8px;
            border-radius: 3px;
            display: inline-block;
            font-weight: bold;
        }
        .important-note {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .important-note strong {
            color: #856404;
        }
        .security-note {
            background: #d1ecf1;
            border-left: 4px solid #17a2b8;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
            font-size: 14px;
        }
        .cta-button {
            display: inline-block;
            padding: 14px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            margin: 25px 0;
            font-weight: 600;
            text-align: center;
            transition: transform 0.2s;
        }
        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        .email-footer {
            background: #2c3e50;
            color: #ecf0f1;
            text-align: center;
            padding: 20px;
            font-size: 13px;
        }
        .email-footer p {
            margin: 5px 0;
        }
        .organization-info {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .invitation-highlight {
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            border: 2px solid #4caf50;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
        }
        .invitation-highlight h3 {
            color: #2e7d32;
            margin: 0 0 10px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>🎓 OrgSync+ Adviser Invitation</h1>
        </div>
        
        <div class="email-body">
            <p class="greeting">Dear {{ $name }},</p>
            
            <div class="invitation-highlight">
                <h3>🎉 You Have Been Chosen as an Organization Adviser!</h3>
                <p style="margin: 0;">The Campus Director has selected you as the official adviser for <strong>{{ $organization_name }}</strong></p>
            </div>

            <div class="message-content">
                <p>Congratulations! You have been officially appointed as the adviser for <strong>{{ $organization_name }} ({{ $organization_abbreviation }})</strong>.</p>
                
                <p>Your OrgSync+ account has been created and you can now access the system using the credentials below.</p>
            </div>

            <div class="organization-info">
                <strong>📋 Organization Details:</strong><br>
                <strong>Name:</strong> {{ $organization_name }}<br>
                <strong>Abbreviation:</strong> {{ $organization_abbreviation }}
            </div>

            <div class="credentials-box">
                <h5 style="margin-top: 0; color: #667eea;">🔐 Your Login Credentials</h5>
                <div class="credential-item">
                    <span class="credential-label">📧 Email Address:</span>
                    <span class="credential-value">{{ $email }}</span>
                </div>
                <div class="credential-item">
                    <span class="credential-label">🔑 Password:</span>
                    <span class="credential-value">{{ $password }}</span>
                </div>
            </div>

            <div class="important-note">
                <strong>⚠️ Important - Password Change Required:</strong>
                <p style="margin-bottom: 0;">Upon your first login, you will be <strong>required to change your password</strong> to your desired password for security purposes. Please choose a strong password that you can remember.</p>
            </div>

            <div class="security-note">
                <strong>🔒 Security Reminder:</strong>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <li>Never share your login credentials with anyone</li>
                    <li>Change your password immediately after first login</li>
                    <li>Use a strong password with a mix of letters, numbers, and symbols</li>
                    <li>Log out when you're done using the system</li>
                </ul>
            </div>

            <div style="text-align: center;">
                <a href="{{ $login_url }}" class="cta-button">🔐 Login to OrgSync+</a>
            </div>

            <div class="message-content">
                <p><strong>As an organization adviser, you will have access to:</strong></p>
                <ul>
                    <li>✅ Organization dashboard and management tools</li>
                    <li>✅ Event approval and monitoring</li>
                    <li>✅ Member management oversight</li>
                    <li>✅ Document signing and approvals</li>
                    <li>✅ Reporting and analytics</li>
                </ul>
            </div>

            <p>If you have any questions or need assistance, please contact the Student Affairs and Services (SAS) office.</p>

            <p style="margin-top: 30px;">
                Best regards,<br>
                <strong>Campus Director</strong><br>
                <em>via OrgSync+ System</em>
            </p>
        </div>
        
        <div class="email-footer">
            <p><strong>OrgSync+ - Student Organization Management System</strong></p>
            <p>This is an automated invitation email from the Campus Director.</p>
            <p>&copy; {{ date('Y') }} OrgSync+. All rights reserved.</p>
        </div>
    </div>
</body>
</html>

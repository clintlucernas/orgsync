<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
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
            color: #666;
            font-size: 14px;
            border-top: 1px solid #e2e8f0;
        }
        .divider {
            height: 1px;
            background: linear-gradient(to right, transparent, #cbd5e1, transparent);
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔒 Password Reset</h1>
        </div>
        
        <div class="content">
            <div class="greeting">
                Hello!
            </div>
            
            <div class="message">
                <p>Your password for <strong>OrgSync+</strong> has been reset by an administrator. Below are your new login credentials:</p>
            </div>

            <div class="credentials-box">
                <h3>🔑 Your New Login Credentials</h3>
                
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
                    <li>This is a <strong>temporary password</strong></li>
                    <li>Please change it immediately after your first login</li>
                    <li>Keep your credentials secure and do not share them</li>
                    <li>If you did not request this password reset, please contact the administrator immediately</li>
                </ul>
            </div>

            <div style="text-align: center;">
                <a href="{{ $loginUrl }}" class="btn">Login to OrgSync+</a>
            </div>

            <div class="divider"></div>

            <div class="message">
                <p><strong>Next Steps:</strong></p>
                <ol>
                    <li>Click the button above or visit <a href="{{ $loginUrl }}">{{ $loginUrl }}</a></li>
                    <li>Enter your username and temporary password</li>
                    <li>Change your password in your account settings</li>
                    <li>Start using OrgSync+</li>
                </ol>
            </div>

            <div class="message">
                <p>If you have any questions or need assistance, please contact the system administrator.</p>
            </div>
        </div>

        <div class="footer">
            <p>This is an automated message from <strong>OrgSync+</strong></p>
            <p style="margin-top: 10px; font-size: 12px; color: #94a3b8;">
                © {{ date('Y') }} OrgSync+ | Ateneo de Davao University
            </p>
        </div>
    </div>
</body>
</html>

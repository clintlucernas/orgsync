<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adviser Approval Status</title>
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
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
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
            color: #991b1b;
            margin-bottom: 20px;
        }
        .message {
            margin-bottom: 25px;
            line-height: 1.8;
        }
        .rejection-box {
            background: #fef2f2;
            border: 2px solid #dc2626;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
        }
        .rejection-box h3 {
            margin-top: 0;
            color: #dc2626;
            font-size: 16px;
        }
        .rejection-reason {
            background: white;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #dc2626;
            margin-top: 15px;
        }
        .organization-info {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
            border-left: 4px solid #64748b;
        }
        .next-steps {
            background: #dbeafe;
            border-left: 4px solid #2563eb;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .next-steps h4 {
            margin-top: 0;
            color: #1e40af;
        }
        .footer {
            background: #f8fafc;
            padding: 20px;
            text-align: center;
            font-size: 13px;
            color: #666;
            border-top: 1px solid #e6e9ef;
        }
        .contact-box {
            background: #f0fdf4;
            border: 1px solid #86efac;
            border-radius: 6px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚠️ Adviser Approval Status</h1>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">Action Required</p>
        </div>
        
        <div class="content">
            <div class="greeting">
                Dear {{ $presidentName }},
            </div>
            
            <div class="message">
                <p>We are writing to inform you about the status of your organization's adviser approval request.</p>
                
                <div class="organization-info">
                    <strong>Organization:</strong> {{ $organizationName }}<br>
                    <strong>Proposed Adviser:</strong> {{ $adviserName }}<br>
                    <strong>Status:</strong> <span style="color: #dc2626; font-weight: 600;">Not Approved</span>
                </div>
            </div>
            
            <div class="rejection-box">
                <h3>📋 Review Comments</h3>
                <p>The Student Affairs Services (SAS) team has reviewed your adviser appointment and provided the following feedback:</p>
                <div class="rejection-reason">
                    {{ $rejectionReason }}
                </div>
            </div>
            
            <div class="next-steps">
                <h4>What You Need to Do:</h4>
                <ol style="margin: 10px 0; padding-left: 20px;">
                    <li>Review the feedback provided above carefully</li>
                    <li>Address the concerns raised by the SAS team</li>
                    <li>Prepare necessary documentation or corrections</li>
                    <li>Contact the SAS office for guidance if needed</li>
                    <li>Resubmit your adviser appointment if required</li>
                </ol>
            </div>
            
            <div class="contact-box">
                <h4 style="margin-top: 0; color: #16a34a;">📞 Need Assistance?</h4>
                <p style="margin: 10px 0;">
                    Contact the Student Affairs Services office for clarification or assistance with your adviser appointment.
                </p>
                <p style="margin: 5px 0;">
                    <strong>Email:</strong> {{ $supportEmail }}<br>
                    <strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM
                </p>
            </div>
            
            <div class="message" style="margin-top: 30px;">
                <p><strong>Important Reminders:</strong></p>
                <ul>
                    <li>Your organization application process is temporarily on hold pending adviser approval</li>
                    <li>You must have an approved adviser to proceed with organization registration</li>
                    <li>Ensure all required documents are complete and accurate</li>
                    <li>The adviser must meet all university requirements for the role</li>
                </ul>
            </div>
            
            <p style="margin-top: 30px;">
                We appreciate your understanding and cooperation. The SAS team is committed to supporting student organizations and ensuring all requirements are met for successful registration.
            </p>
            
            <p style="color: #666; font-style: italic; margin-top: 25px;">
                If you believe this decision was made in error or have additional information to provide, please contact the SAS office immediately.
            </p>
        </div>
        
        <div class="footer">
            <p><strong>OrgSync+ - Student Organization Management System</strong></p>
            <p>Cebu Technological University | Student Affairs Services</p>
            <p style="margin-top: 10px; font-size: 12px;">
                This is an automated message. Please do not reply to this email.<br>
                For inquiries, contact {{ $supportEmail }}
            </p>
        </div>
    </div>
</body>
</html>

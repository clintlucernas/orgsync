<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Submitted for Approval</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .email-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }
        .email-body {
            padding: 30px;
        }
        .info-box {
            background: #f8fafc;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .info-row {
            margin: 10px 0;
        }
        .info-label {
            font-weight: 600;
            color: #475569;
            display: inline-block;
            min-width: 150px;
        }
        .info-value {
            color: #1e293b;
        }
        .sdg-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }
        .sdg-badge {
            background: #667eea;
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .event-type-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .inside-event {
            background: #dbeafe;
            color: #1e40af;
        }
        .outside-event {
            background: #dcfce7;
            color: #166534;
        }
        .action-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 14px 32px;
            text-decoration: none;
            border-radius: 8px;
            margin: 20px 0;
            font-weight: 600;
            text-align: center;
        }
        .footer {
            background: #f8fafc;
            padding: 20px;
            text-align: center;
            font-size: 13px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
        }
        .status-pending {
            color: #f59e0b;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>📅 New Event Submitted for Approval</h1>
        </div>
        
        <div class="email-body">
            <p>Dear <strong>{{ $recipientRole }}</strong>,</p>
            
            <p>A new event has been submitted by <strong>{{ $organization->organization_name }}</strong> and requires your approval.</p>
            
            <div class="info-box">
                <h3 style="margin-top: 0; color: #334155;">Event Details</h3>
                
                <div class="info-row">
                    <span class="info-label">Event Name:</span>
                    <span class="info-value"><strong>{{ $event->event_name }}</strong></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Organization:</span>
                    <span class="info-value">{{ $organization->organization_name }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">College:</span>
                    <span class="info-value">{{ $organization->college }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Location:</span>
                    <span class="info-value">{{ $event->location }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Event Date:</span>
                    <span class="info-value">{{ $event->start_date->format('F d, Y') }} - {{ $event->end_date->format('F d, Y') }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Event Type:</span>
                    <span class="event-type-badge {{ $event->event_type === 'inside' ? 'inside-event' : 'outside-event' }}">
                        {{ $event->event_type }} Event
                    </span>
                </div>
                
                @if($event->is_sdg_aligned && $event->selected_sdgs)
                <div class="info-row">
                    <span class="info-label">SDG Aligned:</span>
                    <div class="sdg-list">
                        @foreach($event->selected_sdgs as $sdg)
                            <span class="sdg-badge">SDG {{ $sdg }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <div class="info-row" style="margin-top: 15px;">
                    <span class="info-label">Description:</span>
                    <p class="info-value" style="margin: 5px 0;">{{ $event->description }}</p>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Approval Status:</span>
                    <span class="status-pending">⏳ Pending Your Approval</span>
                </div>
            </div>
            
            <div style="text-align: center;">
                <a href="{{ url('/dashboard') }}" class="action-button">
                    Review & Approve Event
                </a>
            </div>
            
            <div style="margin-top: 20px; padding: 15px; background: #fef3c7; border-radius: 8px; border-left: 4px solid #f59e0b;">
                <p style="margin: 0; color: #92400e; font-size: 14px;">
                    <strong>⚠️ Action Required:</strong> Please review this event submission and provide your approval or feedback at your earliest convenience.
                </p>
            </div>
            
            <p style="margin-top: 25px; color: #64748b; font-size: 14px;">
                This event requires approval from:
            </p>
            <ul style="color: #64748b; font-size: 14px;">
                <li>Organization Adviser</li>
                <li>SAS Staff / Co-SAS Staff</li>
                <li>College Dean</li>
                <li>Campus Director</li>
            </ul>
        </div>
        
        <div class="footer">
            <p style="margin: 5px 0;">
                <strong>OrgSync - Organization Management System</strong>
            </p>
            <p style="margin: 5px 0;">
                Cebu Technological University
            </p>
            <p style="margin: 5px 0; font-size: 12px;">
                This is an automated notification. Please do not reply to this email.
            </p>
        </div>
    </div>
</body>
</html>

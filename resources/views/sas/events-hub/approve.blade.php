<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Approve Event - {{ $event->event_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
            padding: 40px 20px;
        }
        .approval-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 40px;
        }
        .event-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .documents-section {
            margin: 30px 0;
        }
        .document-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>
<body>
    <div class="approval-container">
        <div class="event-header">
            <h2><i class="fas fa-check-circle"></i> Approve Event</h2>
            <h4>{{ $event->event_name }}</h4>
            @if(isset($organization))
                <p class="mb-0"><i class="fas fa-building"></i> {{ $organization->orgs_name ?? 'N/A' }}</p>
            @endif
        </div>

        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            <strong>SAS Approval</strong> - You are about to approve this event. Please review the documents below before approving.
        </div>

        <div class="documents-section">
            <h5><i class="fas fa-file-alt"></i> Submitted Documents</h5>
            
            @php
                $documents = [];
                if (!empty($event->letter_of_intent)) $documents['Letter of Intent'] = $event->letter_of_intent;
                if (!empty($event->letter_for_venue)) $documents['Letter for Venue'] = $event->letter_for_venue;
                if (!empty($event->letter_for_participation)) $documents['Letter for Participation'] = $event->letter_for_participation;
                if (!empty($event->outside_event_form)) $documents['Outside Event Form'] = $event->outside_event_form;
                if (!empty($event->recommending_approval)) $documents['Recommending Approval'] = $event->recommending_approval;
            @endphp

            @if(count($documents) > 0)
                @foreach($documents as $docName => $docPath)
                    <div class="document-item">
                        <span><i class="fas fa-file-pdf text-danger"></i> {{ $docName }}</span>
                        <a href="{{ asset('storage/' . $docPath) }}" target="_blank" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i> View
                        </a>
                    </div>
                @endforeach
            @else
                <div class="alert alert-warning">No documents uploaded</div>
            @endif
        </div>

        <form action="{{ route('sas.events-hub.approve.submit', $event->id) }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="remarks" class="form-label">Remarks (Optional)</label>
                <textarea name="remarks" id="remarks" class="form-control" rows="3" placeholder="Enter any remarks or comments..."></textarea>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-success btn-lg">
                    <i class="fas fa-check-circle"></i> Approve Event
                </button>
                <a href="{{ route('sas.events-hub.show', $event->id) }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

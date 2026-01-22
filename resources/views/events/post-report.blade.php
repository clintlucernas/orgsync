@extends('layouts.dashboard')

@section('title', 'Post-Event Report | OrgSync+')

@section('dashboard-title', 'Post-Event Report')

@section('sidebar')
    @include('partials.student-organization-sidebar')
@endsection

@push('styles')
<style>
    .post-report-wrapper {
        background: white;
        padding: 30px;
        margin: 20px 20px 20px 220px;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(3,10,24,0.08);
    }

    .page-title {
        color: #002b5c;
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .event-info {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 30px;
    }

    .event-info p {
        margin: 5px 0;
        font-size: 14px;
    }

    .form-section {
        margin-bottom: 30px;
    }

    .form-section h3 {
        font-size: 16px;
        font-weight: 600;
        color: #002b5c;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #002b5c;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 500;
        color: #495057;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 14px;
    }

    .form-group textarea {
        min-height: 100px;
        resize: vertical;
    }

    .file-upload {
        border: 2px dashed #ced4da;
        padding: 20px;
        text-align: center;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .file-upload:hover {
        border-color: #002b5c;
        background: #f8f9fa;
    }

    .file-upload input[type="file"] {
        display: none;
    }

    .btn {
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
    }

    .btn-primary {
        background: #002b5c;
        color: white;
    }

    .btn-primary:hover {
        background: #001a3a;
    }

    .btn-success {
        background: #28a745;
        color: white;
    }

    .btn-success:hover {
        background: #218838;
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background: #545b62;
    }

    .alert {
        padding: 12px 20px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .button-group {
        display: flex;
        gap: 10px;
        margin-top: 30px;
    }

    .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }

    .badge-success {
        background: #d4edda;
        color: #155724;
    }

    .badge-warning {
        background: #fff3cd;
        color: #856404;
    }
</style>
@endpush

@section('main-content')
<div class="post-report-wrapper">
    <h1 class="page-title">Post-Event Report</h1>

    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
    @endif

    @if($existingReport && $existingReport->submission_status == 'SUBMITTED')
    <div class="alert alert-success">
        <i class="fas fa-info-circle"></i> This post-event report has been submitted. You can update it if needed.
    </div>
    @endif

    <div class="event-info">
        <p><strong>Event:</strong> {{ $event->ev_name }}</p>
        <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($event->ev_start_date)->format('F d, Y') }} - {{ \Carbon\Carbon::parse($event->ev_end_date)->format('F d, Y') }}</p>
        <p><strong>Location:</strong> {{ $event->ev_loc }}</p>
        @if($existingReport)
        <p><strong>Status:</strong> 
            <span class="badge {{ $existingReport->submission_status == 'SUBMITTED' ? 'badge-success' : 'badge-warning' }}">
                {{ $existingReport->submission_status }}
            </span>
        </p>
        @endif
    </div>

    <form method="POST" action="{{ route('events.post-reports.store', $event->event_id) }}" enctype="multipart/form-data">
        @csrf

        <div class="form-section">
            <h3>Event Summary</h3>
            
            <div class="form-group">
                <label>Number of Participants (from attendance records)</label>
                <input type="text" value="{{ $participantCount }}" readonly style="background: #e9ecef; cursor: not-allowed;">
                <p style="font-size: 12px; color: #6c757d; margin-top: 5px;">
                    <i class="fas fa-info-circle"></i> This count is automatically retrieved from the attendance form.
                </p>
            </div>

            <div class="form-group">
                <label>Event Summary <span style="color: #dc3545;">*</span></label>
                <textarea name="event_summary" required placeholder="Provide a brief summary of the event...">{{ old('event_summary', $existingReport->event_summary ?? '') }}</textarea>
            </div>
        </div>

        <div class="form-section">
            <h3>Achievements & Awards</h3>
            
            <div class="form-group">
                <label>Key Achievements</label>
                <textarea name="achievements" placeholder="List the key achievements from this event...">{{ old('achievements', $existingReport->achievements ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label>Awards Won</label>
                <textarea name="awards_won" placeholder="List any awards, recognitions, or certificates received...">{{ old('awards_won', $existingReport->awards_won ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label>Certificates/Awards Documents</label>
                <div class="file-upload" onclick="document.getElementById('certificates').click()">
                    <i class="fas fa-upload" style="font-size: 24px; color: #6c757d; margin-bottom: 10px;"></i>
                    <p style="margin: 0; color: #6c757d;">Click to upload certificates or award documents</p>
                    <p style="margin: 5px 0 0 0; font-size: 12px; color: #999;">PDF, JPG, JPEG, PNG (Max 10MB)</p>
                </div>
                <input type="file" id="certificates" name="certificates" accept=".pdf,.jpg,.jpeg,.png">
                @if($existingReport && $existingReport->certificates_path)
                <p style="margin-top: 10px; font-size: 13px;">
                    Current file: <a href="{{ asset($existingReport->certificates_path) }}" target="_blank">View Document</a>
                </p>
                @endif
            </div>
        </div>

        <div class="form-section">
            <h3>Event Photos</h3>
            
            <div class="form-group">
                <label>Event Photos</label>
                <div class="file-upload" onclick="document.getElementById('photos').click()">
                    <i class="fas fa-images" style="font-size: 24px; color: #6c757d; margin-bottom: 10px;"></i>
                    <p style="margin: 0; color: #6c757d;">Click to upload event photos</p>
                    <p style="margin: 5px 0 0 0; font-size: 12px; color: #999;">JPG, JPEG, PNG, ZIP (Max 20MB)</p>
                </div>
                <input type="file" id="photos" name="photos" accept=".jpg,.jpeg,.png,.zip">
                @if($existingReport && $existingReport->photos_path)
                <p style="margin-top: 10px; font-size: 13px;">
                    Current file: <a href="{{ asset($existingReport->photos_path) }}" target="_blank">View Photos</a>
                </p>
                @endif
            </div>
        </div>

        <div class="form-section">
            <h3>Challenges & Recommendations</h3>
            
            <div class="form-group">
                <label>Challenges Faced</label>
                <textarea name="challenges_faced" placeholder="Describe any challenges or difficulties encountered...">{{ old('challenges_faced', $existingReport->challenges_faced ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label>Recommendations for Future Events</label>
                <textarea name="recommendations" placeholder="Provide recommendations for improving future events...">{{ old('recommendations', $existingReport->recommendations ?? '') }}</textarea>
            </div>
        </div>

        <div class="button-group">
            <button type="submit" name="draft" class="btn btn-secondary">
                <i class="fas fa-save"></i> Save as Draft
            </button>
            <button type="submit" name="submit" class="btn btn-success">
                <i class="fas fa-paper-plane"></i> Submit Report
            </button>
            <a href="{{ url('/events-hub') }}" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Back to Events
            </a>
        </div>
    </form>
</div>
@endsection

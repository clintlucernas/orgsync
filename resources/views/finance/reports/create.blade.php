@extends('layouts.dashboard')

@section('title', 'Create Finance Report | OrgSync+')

@section('dashboard-title', 'Create Finance Report')

@section('sidebar')
    @include('partials.student-organization-sidebar')
@endsection

@push('styles')
<style>
    .create-report-wrapper {
        background: white !important;
        padding: 30px !important;
        margin: 20px 20px 20px 220px !important;
        border-radius: 8px !important;
        box-shadow: 0 4px 20px rgba(3,10,24,0.08) !important;
        max-width: 800px;
    }

    .page-title {
        color: #002b5c !important;
        font-size: 24px !important;
        font-weight: 600 !important;
        margin-bottom: 20px !important;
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

    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 14px;
        background: white;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .btn-submit {
        padding: 12px 30px;
        background: #002b5c;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-submit:hover {
        background: #001a3a;
    }

    .btn-cancel {
        padding: 12px 30px;
        background: #6c757d;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
    }

    .btn-cancel:hover {
        background: #545b62;
        color: white;
    }

    .alert {
        padding: 12px 20px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .alert-info {
        background: #d1ecf1;
        color: #0c5460;
        border: 1px solid #bee5eb;
    }

    .alert-warning {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }
</style>
@endpush

@section('main-content')
<div class="create-report-wrapper">
    <h1 class="page-title">Create Finance Report</h1>

    @if($events->count() == 0)
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i>
        <strong>No Events Available</strong><br>
        You don't have any completed events without finance reports yet.
    </div>
    <a href="{{ route('finance.reports.index') }}" class="btn-cancel">
        <i class="fas fa-arrow-left"></i> Back to Reports
    </a>
    @else
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i>
        Select a completed event to create a finance report. You can add income and expenses after creating the report.
    </div>

    <form method="POST" action="{{ route('finance.reports.store') }}">
        @csrf
        
        <div class="form-group">
            <label for="event_id">Select Event <span style="color: red;">*</span></label>
            <select name="event_id" id="event_id" required>
                <option value="">-- Select an Event --</option>
                @foreach($events as $event)
                    <option value="{{ $event->event_id }}" {{ old('event_id', $eventId) == $event->event_id ? 'selected' : '' }}>
                        {{ $event->event_name }} ({{ \Carbon\Carbon::parse($event->ev_end_date)->format('M d, Y') }})
                    </option>
                @endforeach
            </select>
            @error('event_id')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="remarks">Remarks (Optional)</label>
            <textarea name="remarks" id="remarks" placeholder="Add any notes or remarks about this finance report...">{{ old('remarks') }}</textarea>
            @error('remarks')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn-submit">
                <i class="fas fa-plus"></i> Create Report
            </button>
            <a href="{{ route('finance.reports.index') }}" class="btn-cancel">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
    @endif
</div>
@endsection

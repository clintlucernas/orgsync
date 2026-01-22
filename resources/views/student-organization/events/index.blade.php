@extends('layouts.app')

@section('title', 'My Events')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">My Events</h1>
        <a href="{{ route('organization.events.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create New Event
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            @if($events->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-calendar-alt fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No events yet</h5>
                    <p class="text-muted">Create your first event to get started</p>
                    <a href="{{ route('organization.events.create') }}" class="btn btn-primary">
                        Create Event
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($events as $event)
                                <tr>
                                    <td>
                                        <strong>{{ $event->event_name }}</strong>
                                        @if($event->is_sdg_aligned)
                                            <span class="badge bg-success ms-1">
                                                <i class="fas fa-leaf"></i> SDG Aligned
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $event->event_type === 'inside' ? 'bg-info' : 'bg-warning' }}">
                                            {{ ucfirst($event->event_type) }}
                                        </span>
                                    </td>
                                    <td>{{ $event->start_date->format('M d, Y') }}</td>
                                    <td>{{ Str::limit($event->location, 30) }}</td>
                                    <td>
                                        @php
                                            $status = $event->getCurrentWorkflowStatus();
                                            $badgeClass = match(true) {
                                                str_contains($status, 'Approved') => 'bg-success',
                                                str_contains($status, 'Rejected') => 'bg-danger',
                                                str_contains($status, 'Pending') => 'bg-warning text-dark',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">
                                            {{ $status }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('organization.events.show', $event) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

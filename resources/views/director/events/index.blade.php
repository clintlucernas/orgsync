@extends('layouts.app')

@section('title', 'Events Pending Review')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 mb-4">Events Pending Director Approval</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            @if($events->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No events pending review</h5>
                    <p class="text-muted">All events have been processed</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Organization</th>
                                <th>Type</th>
                                <th>Date</th>
                                <th>Submitted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($events as $event)
                                <tr>
                                    <td>
                                        <strong>{{ $event->event_name }}</strong>
                                        @if($event->is_sdg_aligned)
                                            <br><span class="badge bg-success badge-sm">SDG Aligned</span>
                                        @endif
                                    </td>
                                    <td>{{ $event->organization->organization_name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge {{ $event->event_type === 'inside' ? 'bg-info' : 'bg-warning' }}">
                                            {{ ucfirst($event->event_type) }}
                                        </span>
                                    </td>
                                    <td>{{ $event->start_date->format('M d, Y') }}</td>
                                    <td>{{ $event->created_at->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('events.signatures.director.show', $event) }}" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> Review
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

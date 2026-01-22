@extends('layouts.app')

@section('title', 'Event Details')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">{{ $event->event_name }}</h1>
        <a href="{{ route('organization.events.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Events
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Event Information -->
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Event Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Event Type:</strong></div>
                        <div class="col-md-8">
                            <span class="badge {{ $event->event_type === 'inside' ? 'bg-info' : 'bg-warning' }}">
                                {{ ucfirst($event->event_type) }} Event
                            </span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Venue/Location:</strong></div>
                        <div class="col-md-8">{{ $event->location }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Start Date:</strong></div>
                        <div class="col-md-8">{{ $event->start_date->format('F d, Y') }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4"><strong>End Date:</strong></div>
                        <div class="col-md-8">{{ $event->end_date->format('F d, Y') }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Description:</strong></div>
                        <div class="col-md-8">{{ $event->description }}</div>
                    </div>

                    @if($event->is_sdg_aligned && $event->selected_sdgs)
                        <div class="row mb-3">
                            <div class="col-md-4"><strong>SDG Alignment:</strong></div>
                            <div class="col-md-8">
                                @foreach($event->selected_sdgs as $sdg)
                                    <span class="badge bg-success me-1">SDG {{ $sdg }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-4"><strong>Submitted:</strong></div>
                        <div class="col-md-8">{{ $event->created_at->format('F d, Y h:i A') }}</div>
                    </div>
                </div>
            </div>

            <!-- Documents -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-file-pdf"></i> Event Documents</h5>
                </div>
                <div class="card-body">
                    @if($event->letter_of_intent)
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 border-bottom">
                            <div>
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                <strong>Letter of Intent</strong>
                            </div>
                            <a href="{{ route('organization.events.download', [$event, 'letter_of_intent']) }}" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                    @endif

                    @if($event->letter_for_venue)
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 border-bottom">
                            <div>
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                <strong>{{ $event->event_type === 'inside' ? 'Program Flow / Letter for Venue' : 'Letter from Adviser' }}</strong>
                            </div>
                            <a href="{{ route('organization.events.download', [$event, 'letter_for_venue']) }}" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                    @endif

                    @if($event->event_type === 'outside')
                        @if($event->outside_event_form)
                            <div class="d-flex justify-content-between align-items-center mb-2 p-2 border-bottom">
                                <div>
                                    <i class="fas fa-file-pdf text-danger me-2"></i>
                                    <strong>Outside Event Form</strong>
                                </div>
                                <a href="{{ route('organization.events.download', [$event, 'outside_event_form']) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                        @endif

                        @if($event->letter_for_participation)
                            <div class="d-flex justify-content-between align-items-center mb-2 p-2 border-bottom">
                                <div>
                                    <i class="fas fa-file-pdf text-danger me-2"></i>
                                    <strong>List of Participants</strong>
                                </div>
                                <a href="{{ route('organization.events.download', [$event, 'letter_for_participation']) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                        @endif

                        @if($event->recommending_approval)
                            <div class="d-flex justify-content-between align-items-center mb-2 p-2 border-bottom">
                                <div>
                                    <i class="fas fa-file-pdf text-danger me-2"></i>
                                    <strong>Letter for Campus Director</strong>
                                </div>
                                <a href="{{ route('organization.events.download', [$event, 'recommending_approval']) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                        @endif
                    @endif

                    @if($event->other_documents && is_array(json_decode($event->other_documents, true)))
                        @foreach(json_decode($event->other_documents) as $index => $doc)
                            <div class="d-flex justify-content-between align-items-center mb-2 p-2 border-bottom">
                                <div>
                                    <i class="fas fa-file-pdf text-danger me-2"></i>
                                    <strong>Other Document {{ $index + 1 }}</strong>
                                </div>
                                <a href="{{ Storage::url($doc) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <!-- Approval Workflow -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-tasks"></i> Approval Workflow</h5>
                </div>
                <div class="card-body">
                    <!-- Overall Status -->
                    <div class="text-center mb-4">
                        @php
                            $statusBadge = match($event->overall_status) {
                                'approved' => 'bg-success',
                                'rejected' => 'bg-danger',
                                'cancelled' => 'bg-secondary',
                                default => 'bg-warning text-dark'
                            };
                        @endphp
                        <h4>
                            <span class="badge {{ $statusBadge }}">
                                {{ strtoupper(str_replace('_', ' ', $event->overall_status)) }}
                            </span>
                        </h4>
                        <p class="text-muted small">{{ $event->getCurrentWorkflowStatus() }}</p>
                    </div>

                    <hr>

                    <!-- Workflow Steps -->
                    <div class="workflow-steps">
                        <!-- SAS Review -->
                        <div class="workflow-step mb-3">
                            <div class="d-flex align-items-start">
                                <div class="me-3">
                                    @if($event->sas_status === 'approved')
                                        <i class="fas fa-check-circle fa-2x text-success"></i>
                                    @elseif($event->sas_status === 'rejected')
                                        <i class="fas fa-times-circle fa-2x text-danger"></i>
                                    @else
                                        <i class="fas fa-clock fa-2x text-warning"></i>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <strong>SAS Staff</strong>
                                    <br>
                                    <span class="badge badge-sm {{ $event->sas_status === 'approved' ? 'bg-success' : ($event->sas_status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                        {{ ucfirst($event->sas_status) }}
                                    </span>
                                    @if($event->sas_approved_at)
                                        <br><small class="text-muted">{{ $event->sas_approved_at->format('M d, Y') }}</small>
                                    @endif
                                    @if($event->sas_remarks)
                                        <br><small class="text-muted fst-italic">{{ $event->sas_remarks }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Adviser Review -->
                        <div class="workflow-step mb-3">
                            <div class="d-flex align-items-start">
                                <div class="me-3">
                                    @if($event->adviser_status === 'approved')
                                        <i class="fas fa-check-circle fa-2x text-success"></i>
                                    @elseif($event->adviser_status === 'rejected')
                                        <i class="fas fa-times-circle fa-2x text-danger"></i>
                                    @else
                                        <i class="fas fa-clock fa-2x text-muted"></i>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <strong>Adviser</strong>
                                    <br>
                                    <span class="badge badge-sm {{ $event->adviser_status === 'approved' ? 'bg-success' : ($event->adviser_status === 'rejected' ? 'bg-danger' : 'bg-secondary') }}">
                                        {{ ucfirst($event->adviser_status) }}
                                    </span>
                                    @if($event->adviser_approved_at)
                                        <br><small class="text-muted">{{ $event->adviser_approved_at->format('M d, Y') }}</small>
                                    @endif
                                    @if($event->adviser_remarks)
                                        <br><small class="text-muted fst-italic">{{ $event->adviser_remarks }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Dean Review (if departmental) -->
                        @if($event->requiresDeanApproval())
                            <div class="workflow-step mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="me-3">
                                        @if($event->dean_status === 'approved')
                                            <i class="fas fa-check-circle fa-2x text-success"></i>
                                        @elseif($event->dean_status === 'rejected')
                                            <i class="fas fa-times-circle fa-2x text-danger"></i>
                                        @else
                                            <i class="fas fa-clock fa-2x text-muted"></i>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <strong>College Dean</strong>
                                        <br>
                                        <span class="badge badge-sm {{ $event->dean_status === 'approved' ? 'bg-success' : ($event->dean_status === 'rejected' ? 'bg-danger' : 'bg-secondary') }}">
                                            {{ ucfirst($event->dean_status) }}
                                        </span>
                                        @if($event->dean_approved_at)
                                            <br><small class="text-muted">{{ $event->dean_approved_at->format('M d, Y') }}</small>
                                        @endif
                                        @if($event->dean_remarks)
                                            <br><small class="text-muted fst-italic">{{ $event->dean_remarks }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Director Review -->
                        <div class="workflow-step mb-3">
                            <div class="d-flex align-items-start">
                                <div class="me-3">
                                    @if($event->campus_director_status === 'approved')
                                        <i class="fas fa-check-circle fa-2x text-success"></i>
                                    @elseif($event->campus_director_status === 'rejected')
                                        <i class="fas fa-times-circle fa-2x text-danger"></i>
                                    @else
                                        <i class="fas fa-clock fa-2x text-muted"></i>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <strong>Campus Director</strong>
                                    <br>
                                    <span class="badge badge-sm {{ $event->campus_director_status === 'approved' ? 'bg-success' : ($event->campus_director_status === 'rejected' ? 'bg-danger' : 'bg-secondary') }}">
                                        {{ ucfirst($event->campus_director_status) }}
                                    </span>
                                    @if($event->campus_director_approved_at)
                                        <br><small class="text-muted">{{ $event->campus_director_approved_at->format('M d, Y') }}</small>
                                    @endif
                                    @if($event->campus_director_remarks)
                                        <br><small class="text-muted fst-italic">{{ $event->campus_director_remarks }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($event->final_approved_at)
                        <div class="alert alert-success mt-3 mb-0">
                            <i class="fas fa-check-circle"></i>
                            <strong>Event Approved!</strong>
                            <br>
                            <small>{{ $event->final_approved_at->format('F d, Y h:i A') }}</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

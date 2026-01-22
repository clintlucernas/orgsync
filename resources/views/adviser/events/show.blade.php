@extends('layouts.app')

@section('title', 'Review Event')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">Review Event</h1>
        <a href="{{ route('events.signatures.adviser.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <!-- Event Details Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Event Information</h5>
                </div>
                <div class="card-body">
                    <h4 class="mb-3">{{ $event->event_name }}</h4>
                    
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Organization:</strong></div>
                        <div class="col-md-8">{{ $event->organization->organization_name ?? 'N/A' }}</div>
                    </div>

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
                        <div class="col-md-4"><strong>Date Range:</strong></div>
                        <div class="col-md-8">
                            {{ $event->start_date->format('F d, Y') }} - {{ $event->end_date->format('F d, Y') }}
                        </div>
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
                        <div class="col-md-8">
                            {{ $event->created_at->format('F d, Y h:i A') }}
                            ({{ $event->created_at->diffForHumans() }})
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-file-pdf"></i> Event Documents</h5>
                </div>
                <div class="card-body">
                    @if($event->letter_of_intent)
                        <div class="d-flex justify-content-between align-items-center mb-2 p-3 border rounded">
                            <div>
                                <i class="fas fa-file-pdf text-danger fa-2x me-3"></i>
                                <strong>Letter of Intent</strong>
                            </div>
                            <a href="{{ route('organization.events.download', [$event, 'letter_of_intent']) }}" 
                               class="btn btn-outline-primary" target="_blank">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                    @endif

                    @if($event->letter_for_venue)
                        <div class="d-flex justify-content-between align-items-center mb-2 p-3 border rounded">
                            <div>
                                <i class="fas fa-file-pdf text-danger fa-2x me-3"></i>
                                <strong>{{ $event->event_type === 'inside' ? 'Program Flow / Letter for Venue' : 'Letter from Adviser' }}</strong>
                            </div>
                            <a href="{{ route('organization.events.download', [$event, 'letter_for_venue']) }}" 
                               class="btn btn-outline-primary" target="_blank">
                                <i class="fas fa-download"></i> Download
                            </a>
                        </div>
                    @endif

                    @if($event->event_type === 'outside')
                        @if($event->outside_event_form)
                            <div class="d-flex justify-content-between align-items-center mb-2 p-3 border rounded">
                                <div>
                                    <i class="fas fa-file-pdf text-danger fa-2x me-3"></i>
                                    <strong>Outside Event Form</strong>
                                </div>
                                <a href="{{ route('organization.events.download', [$event, 'outside_event_form']) }}" 
                                   class="btn btn-outline-primary" target="_blank">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                        @endif

                        @if($event->letter_for_participation)
                            <div class="d-flex justify-content-between align-items-center mb-2 p-3 border rounded">
                                <div>
                                    <i class="fas fa-file-pdf text-danger fa-2x me-3"></i>
                                    <strong>List of Participants</strong>
                                </div>
                                <a href="{{ route('organization.events.download', [$event, 'letter_for_participation']) }}" 
                                   class="btn btn-outline-primary" target="_blank">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                        @endif

                        @if($event->recommending_approval)
                            <div class="d-flex justify-content-between align-items-center mb-2 p-3 border rounded">
                                <div>
                                    <i class="fas fa-file-pdf text-danger fa-2x me-3"></i>
                                    <strong>Letter for Campus Director</strong>
                                </div>
                                <a href="{{ route('organization.events.download', [$event, 'recommending_approval']) }}" 
                                   class="btn btn-outline-primary" target="_blank">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        <!-- Action Panel -->
        <div class="col-md-4">
            <div class="card shadow-sm border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-pen-fancy"></i> Your Action</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Review the event details and documents, then provide your signature to approve or reject the event.</p>

                    <!-- Approve Form -->
                    <form action="{{ route('events.signatures.adviser.sign', $event) }}" method="POST" id="approveForm" enctype="multipart/form-data" class="mb-3">
                        @csrf
                        
                        <!-- Signature Options -->
                        <div class="mb-3">
                            <label class="form-label">Signature <span class="text-danger">*</span></label>
                            <ul class="nav nav-tabs mb-3" id="signatureTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="draw-tab" data-bs-toggle="tab" data-bs-target="#draw-pane" type="button">
                                        <i class="fas fa-pen"></i> Draw
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="upload-tab" data-bs-toggle="tab" data-bs-target="#upload-pane" type="button">
                                        <i class="fas fa-upload"></i> Upload
                                    </button>
                                </li>
                            </ul>
                            
                            <div class="tab-content" id="signatureTabContent">
                                <!-- Draw Signature Tab -->
                                <div class="tab-pane fade show active" id="draw-pane">
                                    <div class="border rounded" style="background: #fff;">
                                        <canvas id="signaturePad" style="width: 100%; height: 200px; cursor: crosshair; touch-action: none;"></canvas>
                                    </div>
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearSignature()">
                                            <i class="fas fa-eraser"></i> Clear
                                        </button>
                                        <small class="text-muted ms-2">Draw your signature above</small>
                                    </div>
                                    <input type="hidden" name="signature_data" id="signature_data">
                                </div>
                                
                                <!-- Upload Signature Tab -->
                                <div class="tab-pane fade" id="upload-pane">
                                    <input type="file" class="form-control" name="signature_file" id="signature_file" accept="image/png">
                                    <small class="text-muted">Upload a PNG image of your signature</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="approve_remarks" class="form-label">Remarks (Optional)</label>
                            <textarea class="form-control" id="approve_remarks" name="remarks" 
                                      rows="3" placeholder="Add any comments or notes..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 btn-lg" onclick="return validateApproval()">
                            <i class="fas fa-check-circle"></i> Approve Event
                        </button>
                    </form>

                    <hr>

                    <!-- Reject Form -->
                    <form action="{{ route('events.signatures.adviser.reject', $event) }}" method="POST" 
                          onsubmit="return confirm('Are you sure you want to reject this event?');">
                        @csrf
                        <div class="mb-3">
                            <label for="reject_remarks" class="form-label">
                                Reason for Rejection <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control" id="reject_remarks" name="remarks" 
                                      rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-times-circle"></i> Reject Event
                        </button>
                    </form>
                </div>
            </div>

            <!-- Workflow Info -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Workflow Info</h6>
                </div>
                <div class="card-body">
                    <p class="small mb-2"><strong>After your approval, this event will be forwarded to:</strong></p>
                    <ul class="small mb-0">
                        @if($event->requiresDeanApproval())
                            <li>College Dean</li>
                        @endif
                        <li>Campus Director</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Signature Pad Implementation
    let canvas, ctx, isDrawing = false, lastX = 0, lastY = 0;
    
    document.addEventListener('DOMContentLoaded', function() {
        canvas = document.getElementById('signaturePad');
        ctx = canvas.getContext('2d');
        
        // Set canvas size
        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);
        
        // Setup drawing
        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDrawing);
        canvas.addEventListener('mouseout', stopDrawing);
        
        // Touch events for mobile
        canvas.addEventListener('touchstart', handleTouchStart, { passive: false });
        canvas.addEventListener('touchmove', handleTouchMove, { passive: false });
        canvas.addEventListener('touchend', stopDrawing);
        
        // Setup signature pad style
        ctx.strokeStyle = '#000';
        ctx.lineWidth = 2;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
    });
    
    function resizeCanvas() {
        const rect = canvas.getBoundingClientRect();
        canvas.width = rect.width;
        canvas.height = rect.height;
        ctx.strokeStyle = '#000';
        ctx.lineWidth = 2;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
    }
    
    function startDrawing(e) {
        isDrawing = true;
        [lastX, lastY] = [e.offsetX, e.offsetY];
    }
    
    function draw(e) {
        if (!isDrawing) return;
        ctx.beginPath();
        ctx.moveTo(lastX, lastY);
        ctx.lineTo(e.offsetX, e.offsetY);
        ctx.stroke();
        [lastX, lastY] = [e.offsetX, e.offsetY];
    }
    
    function stopDrawing() {
        isDrawing = false;
    }
    
    function handleTouchStart(e) {
        e.preventDefault();
        const touch = e.touches[0];
        const rect = canvas.getBoundingClientRect();
        isDrawing = true;
        lastX = touch.clientX - rect.left;
        lastY = touch.clientY - rect.top;
    }
    
    function handleTouchMove(e) {
        e.preventDefault();
        if (!isDrawing) return;
        const touch = e.touches[0];
        const rect = canvas.getBoundingClientRect();
        const x = touch.clientX - rect.left;
        const y = touch.clientY - rect.top;
        ctx.beginPath();
        ctx.moveTo(lastX, lastY);
        ctx.lineTo(x, y);
        ctx.stroke();
        lastX = x;
        lastY = y;
    }
    
    function clearSignature() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        document.getElementById('signature_data').value = '';
    }
    
    function validateApproval() {
        const activeTab = document.querySelector('#signatureTabs .nav-link.active').id;
        const signatureData = document.getElementById('signature_data');
        const signatureFile = document.getElementById('signature_file');
        
        if (activeTab === 'draw-tab') {
            // Check if signature pad has content
            const signatureContent = canvas.toDataURL('image/png');
            if (isCanvasBlank()) {
                alert('Please draw your signature before approving.');
                return false;
            }
            // Save signature data
            signatureData.value = signatureContent;
        } else {
            // Check if file is uploaded
            if (!signatureFile.files || signatureFile.files.length === 0) {
                alert('Please upload your signature file before approving.');
                return false;
            }
        }
        
        return true;
    }
    
    function isCanvasBlank() {
        const blank = document.createElement('canvas');
        blank.width = canvas.width;
        blank.height = canvas.height;
        return canvas.toDataURL() === blank.toDataURL();
    }
</script>
@endsection

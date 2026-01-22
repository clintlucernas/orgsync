{{-- Event Approval Modal Component --}}
{{-- Include signature pad JS before this component --}}
@props(['role' => 'sas', 'requiresSignature' => false])

{{-- Approval Modal --}}
<div class="modal fade" id="event-approval-modal" tabindex="-1" aria-labelledby="approvalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="approvalModalLabel">
                    <i class="fas fa-check-circle me-2"></i>Approve Event
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{-- Watermark Only Section (for SAS) --}}
                <div id="watermark-only-section" class="{{ $requiresSignature ? 'd-none' : '' }}">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Your approval will add an <strong>"APPROVED"</strong> watermark to the event documents.
                        No digital signature is required for SAS approval.
                    </div>
                    
                    <div class="mb-3">
                        <label for="approval-remarks-sas" class="form-label">Remarks (Optional)</label>
                        <textarea class="form-control" id="approval-remarks-sas" rows="3" 
                            placeholder="Add any remarks or notes..."></textarea>
                    </div>
                </div>

                {{-- Signature Section (for College Dean, Adviser, Campus Director) --}}
                <div id="signature-section" class="{{ !$requiresSignature ? 'd-none' : '' }}">
                    <div class="alert alert-warning">
                        <i class="fas fa-signature me-2"></i>
                        Please provide your signature to approve this event. You can either draw your signature 
                        or upload a PNG image of your signature.
                    </div>

                    {{-- Signature Method Tabs --}}
                    <ul class="nav nav-tabs mb-3" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tab-draw-signature" data-bs-toggle="tab" 
                                type="button" role="tab">
                                <i class="fas fa-pen me-1"></i> Draw Signature
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-upload-signature" data-bs-toggle="tab" 
                                type="button" role="tab">
                                <i class="fas fa-upload me-1"></i> Upload PNG
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        {{-- Draw Signature Tab --}}
                        <div class="tab-pane fade show active" id="draw-signature-container" role="tabpanel">
                            <div class="signature-pad-container border rounded p-2 mb-3" style="background: #f8f9fa;">
                                <canvas id="signature-canvas" 
                                    style="width: 100%; height: 200px; border: 1px dashed #ccc; background: white; cursor: crosshair;">
                                </canvas>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <small class="text-muted">
                                    <i class="fas fa-hand-pointer me-1"></i> 
                                    Draw your signature in the box above
                                </small>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="clear-signature">
                                    <i class="fas fa-eraser me-1"></i> Clear
                                </button>
                            </div>
                        </div>

                        {{-- Upload Signature Tab --}}
                        <div class="tab-pane fade" id="upload-signature-container" role="tabpanel">
                            <div class="mb-3">
                                <label for="signature-upload" class="form-label">Upload Signature Image (PNG only)</label>
                                <input type="file" class="form-control" id="signature-upload" 
                                    accept="image/png" name="signature_file">
                                <small class="text-muted">Maximum file size: 2MB</small>
                            </div>
                            <div id="signature-preview" class="text-center">
                                {{-- Preview will be shown here --}}
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-secondary mt-3">
                        <i class="fas fa-eye-slash me-2"></i>
                        <strong>Note:</strong> Your signature will be hidden on documents until all signatories have approved.
                        Once fully approved, signatures will be visible on the final documents.
                    </div>

                    <div class="mb-3">
                        <label for="approval-remarks" class="form-label">Remarks (Optional)</label>
                        <textarea class="form-control" id="approval-remarks" rows="3" 
                            placeholder="Add any remarks or notes..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="submit-approval">
                    <i class="fas fa-check me-1"></i> Approve Event
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Rejection Modal --}}
<div class="modal fade" id="event-rejection-modal" tabindex="-1" aria-labelledby="rejectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="rejectionModalLabel">
                    <i class="fas fa-times-circle me-2"></i>Reject Event
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Please provide a reason for rejecting this event. This will be visible to the organization.
                </div>
                
                <div class="mb-3">
                    <label for="rejection-reason" class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="rejection-reason" rows="4" required
                        placeholder="Enter the reason for rejection..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="submit-rejection">
                    <i class="fas fa-times me-1"></i> Reject Event
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Signature Status Display Component --}}
<div class="signature-status-template d-none" id="signature-status-template">
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0"><i class="fas fa-signature me-2"></i>Approval Status</h6>
        </div>
        <div class="card-body">
            <div class="approval-timeline">
                {{-- Timeline items will be populated dynamically --}}
            </div>
        </div>
    </div>
</div>

<style>
.signature-pad-container {
    position: relative;
}

.signature-pad-container canvas {
    touch-action: none;
}

.uploaded-signature-preview img {
    max-width: 100%;
    max-height: 150px;
    border: 1px solid #ddd;
    padding: 10px;
    background: white;
}

.approval-timeline {
    position: relative;
    padding-left: 30px;
}

.approval-timeline::before {
    content: '';
    position: absolute;
    left: 10px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.approval-timeline-item {
    position: relative;
    padding-bottom: 20px;
}

.approval-timeline-item:last-child {
    padding-bottom: 0;
}

.approval-timeline-item::before {
    content: '';
    position: absolute;
    left: -24px;
    top: 0;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #6c757d;
    border: 2px solid white;
    box-shadow: 0 0 0 2px #6c757d;
}

.approval-timeline-item.completed::before {
    background: #198754;
    box-shadow: 0 0 0 2px #198754;
}

.approval-timeline-item.rejected::before {
    background: #dc3545;
    box-shadow: 0 0 0 2px #dc3545;
}

.approval-timeline-item.pending::before {
    background: #ffc107;
    box-shadow: 0 0 0 2px #ffc107;
}

.approval-timeline-item.current::before {
    background: #0d6efd;
    box-shadow: 0 0 0 2px #0d6efd;
    animation: pulse 1.5s ease-in-out infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 2px #0d6efd; }
    50% { box-shadow: 0 0 0 6px rgba(13, 110, 253, 0.3); }
    100% { box-shadow: 0 0 0 2px #0d6efd; }
}
</style>

@push('scripts')
<script src="{{ asset('js/signature-pad.js') }}"></script>
@endpush

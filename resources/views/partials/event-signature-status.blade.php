{{-- Event Signature Status Timeline Partial --}}
{{-- Usage: @include('partials.event-signature-status', ['eventId' => $event->event_id]) --}}

<div class="card mb-4 shadow-sm" id="signature-status-card">
    <div class="card-header bg-primary text-white">
        <h6 class="mb-0">
            <i class="fas fa-file-signature me-2"></i>Approval Workflow Status
        </h6>
    </div>
    <div class="card-body">
        <div id="signature-status-content">
            <div class="text-center py-3">
                <div class="spinner-border spinner-border-sm text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <span class="ms-2">Loading approval status...</span>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const eventId = '{{ $eventId ?? "" }}';
    if (!eventId) return;

    fetchSignatureStatus(eventId);
});

async function fetchSignatureStatus(eventId) {
    try {
        const response = await fetch(`/events/${eventId}/signature-status`);
        const result = await response.json();

        if (result.success) {
            renderSignatureStatus(result.data);
        } else {
            showSignatureError('Failed to load approval status');
        }
    } catch (error) {
        console.error('Error fetching signature status:', error);
        showSignatureError('Unable to load approval status');
    }
}

function renderSignatureStatus(data) {
    const container = document.getElementById('signature-status-content');
    const signatures = data.signatures || [];
    const isFullyApproved = data.is_fully_approved;
    const isDepartmental = data.is_departmental;

    let html = '<div class="approval-workflow">';

    // Overall status badge
    if (isFullyApproved) {
        html += `
            <div class="alert alert-success d-flex align-items-center mb-4">
                <i class="fas fa-check-circle fa-2x me-3"></i>
                <div>
                    <strong>Fully Approved</strong>
                    <p class="mb-0 small">All required signatories have approved this event.</p>
                </div>
            </div>
        `;
    }

    // Organization type indicator
    html += `
        <div class="mb-3">
            <span class="badge bg-secondary">
                <i class="fas fa-building me-1"></i>
                ${isDepartmental ? 'Departmental Organization' : 'Non-Departmental Organization'}
            </span>
            ${isDepartmental ? '<small class="text-muted ms-2">(Requires College Dean approval)</small>' : ''}
        </div>
    `;

    // Timeline
    html += '<div class="approval-timeline">';

    signatures.forEach((sig, index) => {
        const statusClass = getStatusClass(sig.status);
        const statusIcon = getStatusIcon(sig.status);
        const statusBadge = getStatusBadge(sig.status);
        const isNext = sig.status === 'pending' && (index === 0 || signatures[index - 1].status === 'signed');

        html += `
            <div class="approval-timeline-item ${statusClass} ${isNext ? 'current' : ''}">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="mb-1">
                            ${statusIcon} ${sig.label}
                        </h6>
                        <p class="mb-0 small text-muted">
                            Step ${sig.order} in approval workflow
                        </p>
                        ${sig.signatory_name ? `<p class="mb-0 small"><strong>Signed by:</strong> ${sig.signatory_name}</p>` : ''}
                        ${sig.signed_at ? `<p class="mb-0 small text-muted">${formatDate(sig.signed_at)}</p>` : ''}
                    </div>
                    <div>
                        ${statusBadge}
                    </div>
                </div>
                ${sig.has_signature_image && isFullyApproved ? 
                    '<small class="text-success"><i class="fas fa-signature me-1"></i>Digital signature applied</small>' : 
                    (sig.status === 'signed' ? '<small class="text-info"><i class="fas fa-stamp me-1"></i>Watermark applied</small>' : '')}
            </div>
        `;
    });

    html += '</div></div>';

    container.innerHTML = html;
}

function getStatusClass(status) {
    switch (status) {
        case 'signed': return 'completed';
        case 'declined': return 'rejected';
        case 'pending': return 'pending';
        default: return '';
    }
}

function getStatusIcon(status) {
    switch (status) {
        case 'signed': return '<i class="fas fa-check-circle text-success"></i>';
        case 'declined': return '<i class="fas fa-times-circle text-danger"></i>';
        case 'pending': return '<i class="fas fa-clock text-warning"></i>';
        default: return '<i class="fas fa-circle text-secondary"></i>';
    }
}

function getStatusBadge(status) {
    switch (status) {
        case 'signed': return '<span class="badge bg-success">Approved</span>';
        case 'declined': return '<span class="badge bg-danger">Rejected</span>';
        case 'pending': return '<span class="badge bg-warning text-dark">Pending</span>';
        default: return '<span class="badge bg-secondary">Not Started</span>';
    }
}

function formatDate(dateString) {
    const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

function showSignatureError(message) {
    document.getElementById('signature-status-content').innerHTML = `
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle me-2"></i>${message}
        </div>
    `;
}
</script>

<style>
.approval-workflow {
    padding: 0;
}

.approval-timeline {
    position: relative;
    padding-left: 35px;
}

.approval-timeline::before {
    content: '';
    position: absolute;
    left: 12px;
    top: 5px;
    bottom: 5px;
    width: 3px;
    background: linear-gradient(180deg, #dee2e6 0%, #dee2e6 100%);
    border-radius: 2px;
}

.approval-timeline-item {
    position: relative;
    padding: 15px;
    margin-bottom: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 3px solid #dee2e6;
    transition: all 0.3s ease;
}

.approval-timeline-item:last-child {
    margin-bottom: 0;
}

.approval-timeline-item::before {
    content: '';
    position: absolute;
    left: -27px;
    top: 20px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: #fff;
    border: 3px solid #6c757d;
    z-index: 1;
}

.approval-timeline-item.completed {
    border-left-color: #198754;
    background: #f0fff4;
}

.approval-timeline-item.completed::before {
    border-color: #198754;
    background: #198754;
}

.approval-timeline-item.rejected {
    border-left-color: #dc3545;
    background: #fff5f5;
}

.approval-timeline-item.rejected::before {
    border-color: #dc3545;
    background: #dc3545;
}

.approval-timeline-item.pending {
    border-left-color: #ffc107;
}

.approval-timeline-item.pending::before {
    border-color: #ffc107;
}

.approval-timeline-item.current {
    border-left-color: #0d6efd;
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
}

.approval-timeline-item.current::before {
    border-color: #0d6efd;
    animation: pulse 1.5s ease-in-out infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.4); }
    70% { box-shadow: 0 0 0 8px rgba(13, 110, 253, 0); }
    100% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0); }
}

.approval-timeline-item h6 {
    font-weight: 600;
}
</style>

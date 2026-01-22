/**
 * Signature Pad Component for OrgSync+ Event Approvals
 * Supports both drawing signatures and uploading PNG files
 */

class SignaturePadManager {
    constructor(options = {}) {
        this.canvas = null;
        this.ctx = null;
        this.isDrawing = false;
        this.isEmpty = true;
        this.options = {
            canvasId: options.canvasId || 'signature-canvas',
            containerId: options.containerId || 'signature-container',
            uploadInputId: options.uploadInputId || 'signature-upload',
            clearBtnId: options.clearBtnId || 'clear-signature',
            submitBtnId: options.submitBtnId || 'submit-signature',
            previewId: options.previewId || 'signature-preview',
            lineWidth: options.lineWidth || 2,
            strokeStyle: options.strokeStyle || '#000000',
            backgroundColor: options.backgroundColor || '#ffffff',
            ...options
        };
        
        this.signatureType = 'draw'; // 'draw' or 'upload'
        this.uploadedFile = null;
        
        this.init();
    }

    init() {
        this.canvas = document.getElementById(this.options.canvasId);
        if (!this.canvas) {
            console.error('Signature canvas not found');
            return;
        }

        this.ctx = this.canvas.getContext('2d');
        this.setupCanvas();
        this.bindEvents();
    }

    setupCanvas() {
        // Set canvas size
        const container = this.canvas.parentElement;
        this.canvas.width = container.offsetWidth || 400;
        this.canvas.height = 200;

        // Set initial background
        this.ctx.fillStyle = this.options.backgroundColor;
        this.ctx.fillRect(0, 0, this.canvas.width, this.canvas.height);

        // Set line style
        this.ctx.strokeStyle = this.options.strokeStyle;
        this.ctx.lineWidth = this.options.lineWidth;
        this.ctx.lineCap = 'round';
        this.ctx.lineJoin = 'round';
    }

    bindEvents() {
        // Mouse events
        this.canvas.addEventListener('mousedown', (e) => this.startDrawing(e));
        this.canvas.addEventListener('mousemove', (e) => this.draw(e));
        this.canvas.addEventListener('mouseup', () => this.stopDrawing());
        this.canvas.addEventListener('mouseout', () => this.stopDrawing());

        // Touch events for mobile
        this.canvas.addEventListener('touchstart', (e) => this.startDrawing(e));
        this.canvas.addEventListener('touchmove', (e) => this.draw(e));
        this.canvas.addEventListener('touchend', () => this.stopDrawing());

        // Clear button
        const clearBtn = document.getElementById(this.options.clearBtnId);
        if (clearBtn) {
            clearBtn.addEventListener('click', () => this.clear());
        }

        // Upload input
        const uploadInput = document.getElementById(this.options.uploadInputId);
        if (uploadInput) {
            uploadInput.addEventListener('change', (e) => this.handleFileUpload(e));
        }

        // Tab switching (draw vs upload)
        const drawTab = document.getElementById('tab-draw-signature');
        const uploadTab = document.getElementById('tab-upload-signature');
        
        if (drawTab) {
            drawTab.addEventListener('click', () => this.switchMode('draw'));
        }
        if (uploadTab) {
            uploadTab.addEventListener('click', () => this.switchMode('upload'));
        }
    }

    getCoordinates(e) {
        const rect = this.canvas.getBoundingClientRect();
        let x, y;

        if (e.touches && e.touches.length > 0) {
            x = e.touches[0].clientX - rect.left;
            y = e.touches[0].clientY - rect.top;
        } else {
            x = e.clientX - rect.left;
            y = e.clientY - rect.top;
        }

        return { x, y };
    }

    startDrawing(e) {
        e.preventDefault();
        this.isDrawing = true;
        this.isEmpty = false;
        
        const { x, y } = this.getCoordinates(e);
        this.ctx.beginPath();
        this.ctx.moveTo(x, y);
    }

    draw(e) {
        if (!this.isDrawing) return;
        e.preventDefault();

        const { x, y } = this.getCoordinates(e);
        this.ctx.lineTo(x, y);
        this.ctx.stroke();
    }

    stopDrawing() {
        this.isDrawing = false;
    }

    clear() {
        this.ctx.fillStyle = this.options.backgroundColor;
        this.ctx.fillRect(0, 0, this.canvas.width, this.canvas.height);
        this.isEmpty = true;
        this.uploadedFile = null;
        
        // Clear preview
        const preview = document.getElementById(this.options.previewId);
        if (preview) {
            preview.innerHTML = '';
        }

        // Clear file input
        const uploadInput = document.getElementById(this.options.uploadInputId);
        if (uploadInput) {
            uploadInput.value = '';
        }
    }

    handleFileUpload(e) {
        const file = e.target.files[0];
        if (!file) return;

        // Validate file type
        if (!file.type.match('image/png')) {
            alert('Please upload a PNG file');
            e.target.value = '';
            return;
        }

        // Validate file size (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('File size must be less than 2MB');
            e.target.value = '';
            return;
        }

        this.uploadedFile = file;
        this.signatureType = 'upload';
        this.isEmpty = false;

        // Show preview
        const reader = new FileReader();
        reader.onload = (event) => {
            const preview = document.getElementById(this.options.previewId);
            if (preview) {
                preview.innerHTML = `
                    <div class="uploaded-signature-preview">
                        <img src="${event.target.result}" alt="Uploaded Signature" 
                             style="max-width: 100%; max-height: 150px; border: 1px solid #ddd; padding: 10px;">
                        <p class="text-muted mt-2">Uploaded signature preview</p>
                    </div>
                `;
            }
        };
        reader.readAsDataURL(file);
    }

    switchMode(mode) {
        this.signatureType = mode;
        
        const drawContainer = document.getElementById('draw-signature-container');
        const uploadContainer = document.getElementById('upload-signature-container');
        const drawTab = document.getElementById('tab-draw-signature');
        const uploadTab = document.getElementById('tab-upload-signature');

        if (mode === 'draw') {
            drawContainer?.classList.remove('d-none');
            uploadContainer?.classList.add('d-none');
            drawTab?.classList.add('active');
            uploadTab?.classList.remove('active');
        } else {
            drawContainer?.classList.add('d-none');
            uploadContainer?.classList.remove('d-none');
            drawTab?.classList.remove('active');
            uploadTab?.classList.add('active');
        }
    }

    getSignatureData() {
        if (this.signatureType === 'upload' && this.uploadedFile) {
            return {
                type: 'upload',
                file: this.uploadedFile
            };
        }

        if (this.signatureType === 'draw' && !this.isEmpty) {
            return {
                type: 'draw',
                data: this.canvas.toDataURL('image/png')
            };
        }

        return null;
    }

    isSignatureEmpty() {
        return this.isEmpty && !this.uploadedFile;
    }
}

/**
 * Event Approval Modal Handler
 */
class EventApprovalModal {
    constructor(options = {}) {
        this.signaturePad = null;
        this.eventId = null;
        this.signatoryRole = null;
        this.approvalType = null; // 'approve' or 'reject'
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        this.options = {
            modalId: options.modalId || 'event-approval-modal',
            requiresSignature: options.requiresSignature || false,
            ...options
        };
        
        this.init();
    }

    init() {
        this.bindModalEvents();
    }

    bindModalEvents() {
        // Approve button
        document.querySelectorAll('.btn-approve-event').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const eventId = e.target.dataset.eventId;
                const role = e.target.dataset.role;
                const requiresSignature = e.target.dataset.requiresSignature === 'true';
                this.openApprovalModal(eventId, role, requiresSignature);
            });
        });

        // Reject button
        document.querySelectorAll('.btn-reject-event').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const eventId = e.target.dataset.eventId;
                const role = e.target.dataset.role;
                this.openRejectionModal(eventId, role);
            });
        });

        // Submit approval
        document.getElementById('submit-approval')?.addEventListener('click', () => {
            this.submitApproval();
        });

        // Submit rejection
        document.getElementById('submit-rejection')?.addEventListener('click', () => {
            this.submitRejection();
        });
    }

    openApprovalModal(eventId, role, requiresSignature) {
        this.eventId = eventId;
        this.signatoryRole = role;
        this.approvalType = 'approve';

        const modal = document.getElementById(this.options.modalId);
        if (!modal) return;

        // Update modal title
        const title = modal.querySelector('.modal-title');
        if (title) {
            title.textContent = `Approve Event - ${this.formatRole(role)}`;
        }

        // Show/hide signature section
        const signatureSection = document.getElementById('signature-section');
        const watermarkOnlySection = document.getElementById('watermark-only-section');

        if (requiresSignature && role !== 'sas') {
            signatureSection?.classList.remove('d-none');
            watermarkOnlySection?.classList.add('d-none');
            
            // Initialize signature pad
            if (!this.signaturePad) {
                this.signaturePad = new SignaturePadManager();
            } else {
                this.signaturePad.clear();
            }
        } else {
            signatureSection?.classList.add('d-none');
            watermarkOnlySection?.classList.remove('d-none');
        }

        // Show modal
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
    }

    openRejectionModal(eventId, role) {
        this.eventId = eventId;
        this.signatoryRole = role;
        this.approvalType = 'reject';

        const modal = document.getElementById('event-rejection-modal');
        if (!modal) return;

        // Update modal title
        const title = modal.querySelector('.modal-title');
        if (title) {
            title.textContent = `Reject Event - ${this.formatRole(role)}`;
        }

        // Clear reason field
        const reasonField = document.getElementById('rejection-reason');
        if (reasonField) {
            reasonField.value = '';
        }

        // Show modal
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
    }

    async submitApproval() {
        const submitBtn = document.getElementById('submit-approval');
        const originalText = submitBtn?.innerHTML;
        
        try {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';

            const formData = new FormData();
            formData.append('event_id', this.eventId);
            formData.append('signatory_role', this.signatoryRole);
            formData.append('remarks', document.getElementById('approval-remarks')?.value || '');
            formData.append('_token', this.csrfToken);

            // Add signature data if required
            if (this.signatoryRole !== 'sas' && this.signaturePad) {
                const signatureData = this.signaturePad.getSignatureData();
                
                if (!signatureData) {
                    alert('Please provide a signature');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                    return;
                }

                if (signatureData.type === 'draw') {
                    formData.append('signature_data', signatureData.data);
                } else if (signatureData.type === 'upload') {
                    formData.append('signature_file', signatureData.file);
                }
            }

            const response = await fetch('/events/approve', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const result = await response.json();

            if (result.success) {
                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById(this.options.modalId));
                modal?.hide();

                // Show success message
                this.showNotification('success', result.message || 'Event approved successfully');

                // Reload page after short delay
                setTimeout(() => window.location.reload(), 1500);
            } else {
                this.showNotification('error', result.message || 'Failed to approve event');
            }

        } catch (error) {
            console.error('Approval error:', error);
            this.showNotification('error', 'An error occurred while processing approval');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    }

    async submitRejection() {
        const submitBtn = document.getElementById('submit-rejection');
        const originalText = submitBtn?.innerHTML;
        const reason = document.getElementById('rejection-reason')?.value;

        if (!reason || reason.trim() === '') {
            alert('Please provide a reason for rejection');
            return;
        }

        try {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';

            const response = await fetch('/events/reject', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    event_id: this.eventId,
                    signatory_role: this.signatoryRole,
                    reason: reason
                })
            });

            const result = await response.json();

            if (result.success) {
                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('event-rejection-modal'));
                modal?.hide();

                // Show success message
                this.showNotification('success', result.message || 'Event rejected');

                // Reload page after short delay
                setTimeout(() => window.location.reload(), 1500);
            } else {
                this.showNotification('error', result.message || 'Failed to reject event');
            }

        } catch (error) {
            console.error('Rejection error:', error);
            this.showNotification('error', 'An error occurred while processing rejection');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    }

    formatRole(role) {
        const roleNames = {
            'sas': 'SAS',
            'adviser': 'Adviser',
            'college_dean': 'College Dean',
            'campus_director': 'Campus Director'
        };
        return roleNames[role] || role;
    }

    showNotification(type, message) {
        // Use toastr if available, otherwise use alert
        if (typeof toastr !== 'undefined') {
            toastr[type](message);
        } else {
            alert(message);
        }
    }
}

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    // Initialize approval modal handler if elements exist
    if (document.querySelector('.btn-approve-event') || document.querySelector('.btn-reject-event')) {
        window.eventApprovalModal = new EventApprovalModal();
    }
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { SignaturePadManager, EventApprovalModal };
}

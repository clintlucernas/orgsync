/**
 * Document Signature Approval Functions
 * Shared across SAS Admin, Adviser, Dean, and Campus Director dashboards
 */

// Role-based signature position constants
const SIGNATURE_POSITIONS = {
    'Adviser': { percentX: 10, percentY: 82, label: 'Organization Adviser' },
    'College Dean': { percentX: 38, percentY: 82, label: 'College Dean' },
    'Campus Director': { percentX: 66, percentY: 82, label: 'Campus Director' },
    'SAS Staff': { percentX: 38, percentY: 90, label: 'SAS Staff' }
};

/**
 * Get the current user's signature position based on their role
 * @param {string} documentPath - Optional path to document for detection
 * @returns {Promise<object>} Position data with role and coordinates
 */
async function getSignaturePositionForCurrentUser(documentPath = null) {
    try {
        let url = '/signatures/position';
        if (documentPath) {
            url += `?document_path=${encodeURIComponent(documentPath)}`;
        }
        
        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            return {
                success: true,
                role: data.user_role,
                userName: data.user_name,
                position: data.position,
                page: data.page,
                pageCount: data.page_count
            };
        }
        
        // Fallback to Adviser position
        return {
            success: false,
            role: 'Adviser',
            position: SIGNATURE_POSITIONS['Adviser'],
            page: 1
        };
        
    } catch (error) {
        console.error('Error getting signature position:', error);
        return {
            success: false,
            role: 'Adviser',
            position: SIGNATURE_POSITIONS['Adviser'],
            page: 1
        };
    }
}

/**
 * Sign a document with automatic role-based positioning
 * @param {string} documentPath - Path to the document
 * @param {string} signatureImage - Base64 encoded signature image
 * @param {string} pin - User's signature PIN
 * @param {object} customPosition - Optional custom position override
 * @returns {Promise<object>} Result of signing operation
 */
async function signDocumentWithRoleDetection(documentPath, signatureImage, pin, customPosition = null) {
    try {
        const requestBody = {
            document_path: documentPath,
            signature_image: signatureImage,
            pin: pin
        };
        
        if (customPosition) {
            requestBody.position = customPosition;
        }
        
        const response = await fetch('/signatures/sign-with-role', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify(requestBody)
        });
        
        const data = await response.json();
        return data;
        
    } catch (error) {
        console.error('Error signing document with role detection:', error);
        return {
            success: false,
            message: 'Failed to sign document: ' + error.message
        };
    }
}

/**
 * Position the signature overlay on the document based on user role
 * @param {HTMLElement} overlay - The signature overlay element
 * @param {HTMLElement} pdfCanvas - The PDF canvas element
 * @param {string} userRole - The user's role (Adviser, College Dean, Campus Director)
 */
function positionSignatureByRole(overlay, pdfCanvas, userRole) {
    if (!overlay || !pdfCanvas) return;
    
    const position = SIGNATURE_POSITIONS[userRole] || SIGNATURE_POSITIONS['Adviser'];
    const canvasRect = pdfCanvas.getBoundingClientRect();
    
    // Calculate position based on percentage
    const x = (position.percentX / 100) * canvasRect.width;
    const y = (position.percentY / 100) * canvasRect.height;
    
    // Position the overlay relative to the container
    overlay.style.left = `${x}px`;
    overlay.style.top = `${y}px`;
    
    // Add role label if not present
    let roleLabel = overlay.querySelector('.role-label');
    if (!roleLabel) {
        roleLabel = document.createElement('div');
        roleLabel.className = 'role-label';
        roleLabel.style.cssText = 'text-align: center; font-size: 8px; color: #666; margin-top: 2px;';
        overlay.appendChild(roleLabel);
    }
    roleLabel.textContent = position.label;
}

/**
 * Highlight the signature area for a specific role on the document
 * @param {HTMLElement} container - The container element
 * @param {string} userRole - The user's role
 */
function highlightSignatureArea(container, userRole) {
    // Remove existing highlight
    const existingHighlight = container.querySelector('.signature-highlight');
    if (existingHighlight) {
        existingHighlight.remove();
    }
    
    const position = SIGNATURE_POSITIONS[userRole] || SIGNATURE_POSITIONS['Adviser'];
    
    const highlight = document.createElement('div');
    highlight.className = 'signature-highlight';
    highlight.style.cssText = `
        position: absolute;
        left: ${position.percentX}%;
        top: ${position.percentY}%;
        width: 120px;
        height: 60px;
        border: 2px dashed #28a745;
        background: rgba(40, 167, 69, 0.1);
        border-radius: 4px;
        pointer-events: none;
        z-index: 5;
    `;
    
    const label = document.createElement('div');
    label.style.cssText = `
        position: absolute;
        top: -20px;
        left: 0;
        font-size: 10px;
        color: #28a745;
        font-weight: bold;
    `;
    label.textContent = `Sign here: ${position.label}`;
    highlight.appendChild(label);
    
    container.appendChild(highlight);
}

async function loadPendingDocumentsForRole(tableId, badgeId = null) {
    try {
        const response = await fetch('/signatures/pending');
        const data = await response.json();

        const tbody = document.querySelector(`#${tableId} tbody`);
        
        if (data.success && data.documents.length > 0) {
            tbody.innerHTML = data.documents.map(doc => `
                <tr>
                    <td>${doc.document_type}</td>
                    <td>${doc.event_name}</td>
                    <td>${doc.organization_name}</td>
                    <td>${doc.created_at}</td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick="viewDocumentFile('${doc.document_id}')">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <button class="btn btn-sm btn-success" onclick="signDocumentFile('${doc.routing_id}', '${tableId}', '${badgeId}')">
                            <i class="fas fa-signature"></i> Sign
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="rejectDocumentFile('${doc.routing_id}', '${tableId}', '${badgeId}')">
                            <i class="fas fa-times"></i> Reject
                        </button>
                    </td>
                </tr>
            `).join('');
            
            // Update badge count if badge exists
            if (badgeId) {
                const badge = document.getElementById(badgeId);
                if (badge) {
                    badge.textContent = data.documents.length;
                    badge.style.display = 'inline';
                }
            }
        } else {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center">No pending documents</td></tr>';
            
            if (badgeId) {
                const badge = document.getElementById(badgeId);
                if (badge) {
                    badge.style.display = 'none';
                }
            }
        }
    } catch (error) {
        console.error('Error loading pending documents:', error);
        const tbody = document.querySelector(`#${tableId} tbody`);
        if (tbody) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-danger">Error loading documents</td></tr>';
        }
    }
}

async function viewDocumentFile(documentId) {
    window.open(`/signatures/download/${documentId}`, '_blank');
}

async function signDocumentFile(routingId, tableId, badgeId) {
    const result = await Swal.fire({
        title: 'Sign Document',
        html: `
            <p>Are you sure you want to digitally sign this document?</p>
            <p class="text-muted small">Your signature will be added to the PDF document.</p>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-pen"></i> Yes, Sign It',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#28a745'
    });

    if (result.isConfirmed) {
        Swal.fire({
            title: 'Signing Document...',
            html: 'Please wait while we apply your digital signature.',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        try {
            const response = await fetch('/signatures/sign', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ routing_id: routingId })
            });

            const data = await response.json();

            if (data.success) {
                await Swal.fire({
                    title: 'Signed Successfully!',
                    text: data.message,
                    icon: 'success',
                    confirmButtonColor: '#28a745'
                });
                loadPendingDocumentsForRole(tableId, badgeId);
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message,
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
            }
        } catch (error) {
            console.error('Error signing document:', error);
            Swal.fire({
                title: 'Error',
                text: 'Failed to sign document. Please try again.',
                icon: 'error',
                confirmButtonColor: '#dc3545'
            });
        }
    }
}

async function rejectDocumentFile(routingId, tableId, badgeId) {
    const { value: reason } = await Swal.fire({
        title: 'Reject Document',
        html: `
            <p>Please provide a reason for rejecting this document.</p>
            <p class="text-muted small">This will be recorded and shared with the organization.</p>
        `,
        input: 'textarea',
        inputLabel: 'Rejection Reason',
        inputPlaceholder: 'Enter detailed reason for rejection...',
        inputAttributes: {
            'aria-label': 'Rejection reason',
            'rows': 4
        },
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-times"></i> Reject Document',
        confirmButtonColor: '#dc3545',
        cancelButtonText: 'Cancel',
        inputValidator: (value) => {
            if (!value || value.trim().length < 10) {
                return 'Please provide a detailed reason (minimum 10 characters)';
            }
        }
    });

    if (reason) {
        Swal.fire({
            title: 'Rejecting Document...',
            html: 'Please wait while we process the rejection.',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        try {
            const response = await fetch('/signatures/reject', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ 
                    routing_id: routingId,
                    rejection_reason: reason.trim()
                })
            });

            const data = await response.json();

            if (data.success) {
                await Swal.fire({
                    title: 'Document Rejected',
                    text: data.message,
                    icon: 'success',
                    confirmButtonColor: '#28a745'
                });
                loadPendingDocumentsForRole(tableId, badgeId);
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message,
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
            }
        } catch (error) {
            console.error('Error rejecting document:', error);
            Swal.fire({
                title: 'Error',
                text: 'Failed to reject document. Please try again.',
                icon: 'error',
                confirmButtonColor: '#dc3545'
            });
        }
    }
}

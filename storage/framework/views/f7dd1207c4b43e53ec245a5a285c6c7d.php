

<?php $__env->startSection('title', 'College Dean Dashboard | OrgSync+'); ?>
<?php $__env->startSection('dashboard-title', 'College Dean Dashboard'); ?>

<?php $__env->startSection('sidebar'); ?>
<?php echo $__env->make('partials.dean-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>

<!-- Dashboard Section - Clean Overview -->
<div id="dashboard" class="dashboard-content">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-tachometer-alt"></i> <span id="collegeName">College Dashboard</span></h3>
            <div class="live-data-indicator">
                <span class="live-indicator"></span>
                <small>Real-time Data</small>
                <div class="data-timestamp" id="lastUpdated">Loading...</div>
            </div>
        </div>

        <!-- Welcome Message -->
        <div class="welcome-section" id="welcomeSection">
            <div class="welcome-content">
                <h2>Welcome, <?php echo e(session('complete_name', 'College Dean')); ?></h2>
                <p class="welcome-subtitle" id="collegeWelcome">Loading your college data...</p>
            </div>
        </div>

        <!-- Quick Access Menu -->
        <div class="quick-access-grid">
            <a href="#" class="quick-access-card" data-section="organizations" onclick="showSection('organizations'); return false;">
                <div class="quick-icon"><i class="fas fa-building"></i></div>
                <div class="quick-label">Organizations</div>
                <div class="quick-count" id="quickOrgCount">-</div>
            </a>
            <a href="#" class="quick-access-card" data-section="events" onclick="showSection('events'); return false;">
                <div class="quick-icon"><i class="fas fa-calendar-check"></i></div>
                <div class="quick-label">Events</div>
                <div class="quick-count" id="quickEventCount">-</div>
            </a>
            <a href="#" class="quick-access-card warning" data-section="approvals" onclick="showSection('approvals'); return false;">
                <div class="quick-icon"><i class="fas fa-file-signature"></i></div>
                <div class="quick-label">Pending Approvals</div>
                <div class="quick-count" id="quickPendingCount">-</div>
            </a>
            <a href="#" class="quick-access-card" data-section="requests" onclick="showSection('requests'); return false;">
                <div class="quick-icon"><i class="fas fa-file-alt"></i></div>
                <div class="quick-label">Requests</div>
                <div class="quick-count" id="quickRequestCount">-</div>
            </a>
        </div>
    </div>
</div>

<!-- Approvals Section -->
<div id="approvals" class="dashboard-content" style="display: none;">
    <div id="approvalsSection" class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-check-circle"></i> Pending Approvals</h3>
            <div class="header-actions">
                <button id="refreshApprovalsBtn" class="btn btn-secondary" onclick="loadDeanPendingDocuments(); loadDeanPendingApplications();">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>

        <!-- Pending Documents Table -->
        <div class="table-container">
            <table class="data-table" id="deanPendingDocumentsTable">
                <thead>
                    <tr>
                        <th>Document Type</th>
                        <th>Event/Request Name</th>
                        <th>Organization</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="6" class="text-center">
                            <i class="fas fa-spinner fa-spin"></i> Loading pending documents...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pending Signatures (Dean) -->
        <div class="section-header" style="margin-top: 20px; display:flex; justify-content:space-between; align-items:center;">
            <h4 style="margin:0;"><i class="fas fa-file-signature"></i> Pending Signatures</h4>
            <button class="btn btn-secondary" onclick="loadDeanPendingSignatures()"><i class="fas fa-sync-alt"></i> Refresh</button>
        </div>
        <div class="table-container" style="margin-top:10px;">
            <table class="data-table" id="deanPendingSignaturesTable">
                <thead>
                    <tr>
                        <th>Document Type</th>
                        <th>Event/Request</th>
                        <th>Organization</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading pending signatures...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Organization Applications Pending Dean Endorsement -->
        <div class="section-header" style="margin-top: 20px;">
            <h4 style="margin: 0;"><i class="fas fa-university"></i> Organization Applications Requiring Your Endorsement</h4>
            <div class="header-actions">
                <button id="refreshAppApprovalsBtn" class="btn btn-secondary" onclick="loadDeanPendingApplications()">
                    <i class="fas fa-sync-alt"></i> Refresh Applications
                </button>
            </div>
        </div>
        <div class="table-container">
            <table class="data-table" id="deanPendingApplicationsTable">
                <thead>
                    <tr>
                        <th>Tracking #</th>
                        <th>Organization</th>
                        <th>Abbreviation</th>
                        <th>President</th>
                        <th>Submitted</th>
                        <th>Days Pending</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="7" class="text-center">
                            <i class="fas fa-spinner fa-spin"></i> Loading pending applications...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Organizations Section -->
<div id="organizations" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-building"></i> College Organizations</h3>
            <div class="header-actions">
                <button id="refreshOrgsBtn" class="btn btn-secondary" onclick="loadCollegeOrganizations()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>

        <!-- Organization Stats Summary -->
        <div class="org-stats-summary" id="orgStatsSummary">
            <div class="org-stat-item">
                <span class="stat-number" id="totalOrgsCount">0</span>
                <span class="stat-label">Total Organizations</span>
            </div>
            <div class="org-stat-item success">
                <span class="stat-number" id="activeOrgsCount">0</span>
                <span class="stat-label">Active</span>
            </div>
            <div class="org-stat-item warning">
                <span class="stat-number" id="pendingOrgsCount">0</span>
                <span class="stat-label">Pending</span>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <button class="filter-btn active" data-filter="all" onclick="filterOrganizations('all')">
                <i class="fas fa-th"></i> All
            </button>
            <button class="filter-btn" data-filter="active" onclick="filterOrganizations('active')">
                <i class="fas fa-check-circle"></i> Active
            </button>
            <button class="filter-btn" data-filter="pending" onclick="filterOrganizations('pending')">
                <i class="fas fa-clock"></i> Pending
            </button>
        </div>

        <div class="table-container">
            <table class="data-table" id="collegeOrgsTable">
                <thead>
                    <tr>
                        <th>Organization</th>
                        <th>Type</th>
                        <th>Adviser</th>
                        <th>Members</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="6" class="text-center">
                            <i class="fas fa-spinner fa-spin"></i> Loading organizations...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Accreditation Section -->
<div id="accreditation" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-certificate"></i> Accreditation Status</h3>
        </div>
        
        <div class="content-placeholder">
            <i class="fas fa-certificate fa-3x"></i>
            <p>Accreditation status and management will be displayed here.</p>
        </div>
    </div>
</div>

<!-- Requirements Section -->
<div id="requirements" class="dashboard-content" style="display: none;">
    <?php echo $__env->make('requirements.index-content', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>

<!-- Operations: Announcement Section -->
<div id="announcement" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-bullhorn"></i> Announcements</h3>
        </div>
        <div id="announcements-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading announcements...</p>
        </div>
    </div>
</div>

<!-- Operations: Calendar Section -->
<div id="calendar" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-calendar-alt"></i> Calendar</h3>
        </div>
        <div id="calendar-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading calendar...</p>
        </div>
    </div>
</div>

<!-- Operations: Events Section -->
<div id="events" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h3><i class="fas fa-calendar-check"></i> College Events</h3>
            <button class="btn btn-secondary" onclick="loadCollegeEvents()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
        
        <!-- Event Stats Summary -->
        <div class="org-stats-summary" id="eventStatsSummary">
            <div class="org-stat-item">
                <span class="stat-number" id="totalEventsCount">0</span>
                <span class="stat-label">Total Events</span>
            </div>
            <div class="org-stat-item success">
                <span class="stat-number" id="approvedEventsCount">0</span>
                <span class="stat-label">Approved</span>
            </div>
            <div class="org-stat-item warning">
                <span class="stat-number" id="pendingEventsCount">0</span>
                <span class="stat-label">Pending</span>
            </div>
        </div>
        
        <div class="table-container">
            <table class="data-table" id="collegeEventsTable">
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Organization</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="6" class="text-center">
                            <i class="fas fa-spinner fa-spin"></i> Loading events...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Operations: Finance Section -->
<div id="finance" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h3><i class="fas fa-coins"></i> Finance</h3>
            <button type="button" class="btn btn-primary" onclick="openFinanceReportsModal()">
                <i class="fas fa-expand"></i> Open Finance Reports
            </button>
        </div>
        <div id="finance-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading finance data...</p>
        </div>
    </div>
</div>

<!-- Operations: Leaderboard Section -->
<div id="leaderboard" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div id="standalone-leaderboard-container">
            <p class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading leaderboard...</p>
        </div>
    </div>
</div>

<!-- Operations: Organizations Section (under Operations) -->
<div id="dean-organizations" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h3><i class="fas fa-building"></i> Organizations Management</h3>
            <button class="btn btn-secondary" onclick="loadDeanOrganizations()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
        <div id="dean-organizations-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading organizations...</p>
        </div>
    </div>
</div>

<!-- Operations: Reports Section -->
<div id="reports" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-chart-bar"></i> Reports & Analytics</h3>
        </div>
        <div id="analytics-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading analytics...</p>
        </div>
    </div>
</div>

<!-- Operations: Requests Section -->
<div id="requests" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center;">
            <h3><i class="fas fa-file-alt"></i> Event & Document Requests</h3>
            <button class="btn btn-secondary" onclick="loadDeanRequests()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
        <div id="dean-requests-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading requests...</p>
        </div>
    </div>
</div>

<!-- Finance Reports Modal -->
<div class="modal fade" id="financeReportsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 95%; margin: 20px auto;">
        <div class="modal-content" style="height: 90vh;">
            <div class="modal-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); color: white;">
                <h5 class="modal-title"><i class="fas fa-coins"></i> Finance Reports</h5>
                <button type="button" class="close" data-dismiss="modal" style="color: white; opacity: 1;">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 0; overflow: hidden;">
                <iframe id="financeReportsIframe" src="" style="width: 100%; height: calc(90vh - 60px); border: none;"></iframe>
            </div>
        </div>
    </div>
</div>

<!-- Document Action Modal -->
<div class="modal fade" id="documentActionModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="documentActionTitle">Document Action</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="documentActionContent">
                    <p id="documentActionMessage"></p>
                    <div class="form-group" id="remarksGroup" style="display: none;">
                        <label for="documentRemarks">Remarks <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="documentRemarks" rows="3" placeholder="Enter your remarks..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmDocumentAction">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Dean Approval Confirmation Modal -->
<div id="deanApprovalModal" class="dean-modal-overlay" style="display: none;">
    <div class="dean-modal-container">
        <div class="dean-modal-header" id="deanModalHeader">
            <div class="dean-modal-icon" id="deanModalIcon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3 id="deanModalTitle">Confirm Approval</h3>
        </div>
        <div class="dean-modal-body">
            <p id="deanModalMessage">Are you sure you want to approve this document?</p>
            <div id="deanModalRemarksSection" class="dean-remarks-section" style="display: none;">
                <label for="deanModalRemarks"><i class="fas fa-comment-alt"></i> Remarks <span class="text-danger">*</span></label>
                <textarea id="deanModalRemarks" class="dean-remarks-input" rows="3" placeholder="Enter your remarks or reason..."></textarea>
                <small class="dean-remarks-hint">Minimum 10 characters required</small>
            </div>
        </div>
        <div class="dean-modal-footer">
            <button type="button" class="dean-btn dean-btn-cancel" onclick="closeDeanModal()">
                <i class="fas fa-times"></i> Cancel
            </button>
            <button type="button" class="dean-btn dean-btn-confirm" id="deanModalConfirmBtn" onclick="executeDeanAction()">
                <i class="fas fa-check"></i> <span id="deanModalConfirmText">Confirm</span>
            </button>
        </div>
    </div>
</div>

<!-- Dean Notification Toast -->
<div id="deanNotificationToast" class="dean-toast" style="display: none;">
    <div class="dean-toast-icon" id="deanToastIcon">
        <i class="fas fa-check-circle"></i>
    </div>
    <div class="dean-toast-content">
        <span id="deanToastMessage">Operation completed successfully!</span>
    </div>
    <button class="dean-toast-close" onclick="hideDeanToast()">
        <i class="fas fa-times"></i>
    </button>
</div>

<!-- Dean Event Details Modal -->
<div id="deanEventDetailsModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 10000; justify-content: center; align-items: center;">
    <div class="modal-content" style="background: white; border-radius: 12px; max-width: 800px; width: 95%; max-height: 90vh; overflow-y: auto; position: relative; box-shadow: 0 25px 50px rgba(0,0,0,0.3);">
        <div class="modal-header" style="position: sticky; top: 0; background: linear-gradient(135deg, #1177bb 0%, #0a567f 100%); color: white; padding: 20px 25px; border-radius: 12px 12px 0 0;">
            <h3 style="margin: 0; font-size: 1.4rem; font-weight: 600;"><i class="fas fa-calendar-alt"></i> Event Details</h3>
            <button onclick="closeDeanEventModal()" style="position: absolute; top: 15px; right: 20px; background: none; border: none; color: white; font-size: 24px; cursor: pointer;">&times;</button>
        </div>
        <div class="modal-body" style="padding: 25px;" id="deanEventDetailsContent">
            <div class="text-center">
                <i class="fas fa-spinner fa-spin fa-2x"></i>
                <p>Loading event details...</p>
            </div>
        </div>
        <div class="modal-footer" style="padding: 15px 25px; background: #f8f9fa; border-top: 1px solid #dee2e6; border-radius: 0 0 12px 12px; display: flex; justify-content: flex-end; gap: 10px;" id="deanEventDetailsFooter">
            <button type="button" class="btn btn-secondary" onclick="closeDeanEventModal()"><i class="fas fa-times"></i> Close</button>
        </div>
    </div>
</div>

<!-- Dean Signature Modal for Event Approval -->
<div id="deanSignatureModal" class="dean-modal-overlay" style="display: none;">
    <div class="dean-modal-container dean-signature-modal">
        <div class="dean-modal-header" style="background: linear-gradient(135deg, #1177bb, #0a567f);">
            <div class="dean-modal-icon">
                <i class="fas fa-pen-fancy"></i>
            </div>
            <h3>Review & Sign Document</h3>
            <button type="button" class="dean-close-btn" onclick="closeDeanSignatureModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="dean-modal-body" style="max-height: 70vh; overflow-y: auto;">
            <!-- Event Info -->
            <div id="deanEventInfo" class="dean-event-info mb-3 p-3 bg-light rounded">
                <div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading event details...</div>
            </div>
            
            <!-- Document List -->
            <div class="dean-documents-list mb-3">
                <h6><i class="fas fa-file-pdf text-danger"></i> Event Documents</h6>
                <div id="deanDocumentsList" class="list-group">
                    <div class="text-center text-muted p-3">Loading documents...</div>
                </div>
            </div>
            
            <!-- Signature Section -->
            <div class="dean-signature-section">
                <h6><i class="fas fa-signature"></i> Your Signature</h6>
                <ul class="nav nav-tabs mb-3" id="deanSignatureTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" href="#deanDrawSignature" onclick="switchDeanSignatureTab('draw', event)">
                            <i class="fas fa-pen"></i> Draw Signature
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" href="#deanUploadSignature" onclick="switchDeanSignatureTab('upload', event)">
                            <i class="fas fa-upload"></i> Upload Image
                        </a>
                    </li>
                </ul>
                
                <div class="tab-content" id="deanSignatureTabContent">
                    <!-- Draw Signature Tab -->
                    <div class="tab-pane fade show active" id="deanDrawSignature">
                        <div class="dean-signature-pad-container">
                            <canvas id="deanSignaturePad" width="500" height="150"></canvas>
                        </div>
                        <div class="mt-2 d-flex justify-content-between align-items-center">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearDeanSignature()">
                                <i class="fas fa-eraser"></i> Clear
                            </button>
                            <small class="text-muted">Draw your signature above</small>
                        </div>
                    </div>
                    
                    <!-- Upload Signature Tab -->
                    <div class="tab-pane fade" id="deanUploadSignature">
                        <div class="dean-upload-area p-4 border rounded text-center">
                            <input type="file" class="d-none" id="deanSignatureUpload" accept="image/png,image/jpeg" onchange="handleDeanSignatureUpload(this)">
                            <div id="deanUploadPreview" style="display: none;">
                                <img id="deanUploadedSignature" src="" style="max-width: 200px; max-height: 100px;">
                                <br>
                                <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="clearDeanUpload()">
                                    <i class="fas fa-times"></i> Remove
                                </button>
                            </div>
                            <div id="deanUploadPlaceholder">
                                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-2"></i>
                                <p class="mb-2">Upload your signature image (PNG or JPG)</p>
                                <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('deanSignatureUpload').click()">
                                    <i class="fas fa-file-image"></i> Choose File
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Remarks Section -->
            <div class="dean-remarks-section mt-3">
                <label for="deanSignatureRemarks"><i class="fas fa-comment-alt"></i> Remarks (Optional)</label>
                <textarea id="deanSignatureRemarks" class="form-control" rows="2" placeholder="Add any comments or notes..."></textarea>
            </div>
        </div>
        <div class="dean-modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeDeanSignatureModal()">
                <i class="fas fa-times"></i> Cancel
            </button>
            <button type="button" class="btn btn-danger" onclick="rejectEventWithSignature()">
                <i class="fas fa-times-circle"></i> Reject
            </button>
            <button type="button" class="btn btn-success" id="deanSignApproveBtn" onclick="approveEventWithSignature()">
                <i class="fas fa-check-circle"></i> Approve & Sign
            </button>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
:root {
    --accent: #1177bb;
    --bg: #f7fbfd;
    --primary: #0a567f;
    --success: #28a745;
    --warning: #ffc107;
    --danger: #dc3545;
    --info: #17a2b8;
    --secondary: #6c757d;
}

/* Main Content Layout */
.main-content {
    margin-left: 250px;
    margin-top: 80px;
    padding: 20px;
    transition: margin-left 0.3s ease;
}

.sas-sidebar.collapsed + .main-content {
    margin-left: 60px;
}

/* Dashboard Content Sections */
.dashboard-content {
    animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Content Section */
.content-section {
    background: transparent;
}

.content-section.full-width {
    width: 100%;
}

/* Section Header */
.section-header {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 20px 30px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.section-header h3 {
    margin: 0;
    color: #002b5c;
    font-size: 1.5rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-header h3 i {
    color: #007bff;
}

/* Welcome Section */
.welcome-section {
    background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
    border-radius: 16px;
    padding: 30px 40px;
    margin-bottom: 25px;
    color: white;
    box-shadow: 0 8px 30px rgba(30, 58, 138, 0.3);
}

.welcome-content h2 {
    margin: 0 0 10px 0;
    font-size: 1.8rem;
    font-weight: 600;
}

.welcome-subtitle {
    margin: 0;
    font-size: 1.1rem;
    opacity: 0.9;
}

/* Quick Access Grid */
.quick-access-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 25px;
}

.quick-access-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 16px;
    padding: 25px;
    text-align: center;
    text-decoration: none;
    color: inherit;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 2px solid transparent;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
}

.quick-access-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
    border-color: #007bff;
    text-decoration: none;
    color: inherit;
}

.quick-access-card.warning:hover {
    border-color: #ffc107;
}

.quick-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #007bff, #0056b3);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
}

.quick-access-card.warning .quick-icon {
    background: linear-gradient(135deg, #ffc107, #e0a800);
}

.quick-icon i {
    font-size: 1.6rem;
    color: white;
}

.quick-label {
    font-size: 0.95rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
}

.quick-count {
    font-size: 1.8rem;
    font-weight: 700;
    color: #007bff;
}

.quick-access-card.warning .quick-count {
    color: #e0a800;
}

/* Live Data Indicator */
.live-data-indicator {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #666;
}

.live-indicator {
    width: 8px;
    height: 8px;
    background: #28a745;
    border-radius: 50%;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.6; transform: scale(1.2); }
}

.data-timestamp {
    font-size: 0.85rem;
    color: #666;
}

/* Organization Stats Summary */
.org-stats-summary {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.org-stat-item {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 15px 25px;
    display: flex;
    flex-direction: column;
    align-items: center;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border-left: 4px solid #007bff;
}

.org-stat-item.success {
    border-left-color: #28a745;
}

.org-stat-item.warning {
    border-left-color: #ffc107;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: #333;
}

.stat-label {
    font-size: 0.85rem;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Header Actions */
.header-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

/* Filter Tabs */
.filter-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.filter-btn {
    background: rgba(255, 255, 255, 0.95);
    border: 2px solid #e9ecef;
    color: #495057;
    padding: 10px 18px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.filter-btn:hover {
    background: #f8f9fa;
    border-color: #adb5bd;
    transform: translateY(-2px);
}

.filter-btn.active {
    background: #007bff;
    border-color: #007bff;
    color: white;
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
}

/* Table Container */
.table-container {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    overflow-x: auto;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th,
.data-table td {
    padding: 15px 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

.data-table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #333;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.data-table tbody tr {
    transition: all 0.2s ease;
}

.data-table tbody tr:hover {
    background-color: #f0f8ff;
}

.org-cell {
    display: flex;
    flex-direction: column;
}

.org-cell strong {
    color: #333;
    font-size: 0.95rem;
}

.org-cell small {
    color: #666;
    font-size: 0.8rem;
}

/* Status Badges */
.status-badge {
    padding: 5px 10px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    display: inline-block;
}

.status-badge.success { background: #d4edda; color: #155724; }
.status-badge.warning { background: #fff3cd; color: #856404; }
.status-badge.danger { background: #f8d7da; color: #721c24; }
.status-badge.secondary { background: #e2e3e5; color: #495057; }
.status-badge.primary { background: #d1ecf1; color: #0c5460; }

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 5px;
    align-items: center;
}

.btn-icon {
    width: 32px;
    height: 32px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.btn-icon.btn-primary { background: #007bff; color: white; }
.btn-icon.btn-primary:hover { background: #0056b3; transform: translateY(-2px); }
.btn-icon.btn-success { background: #28a745; color: white; }
.btn-icon.btn-success:hover { background: #1e7e34; transform: translateY(-2px); }
.btn-icon.btn-danger { background: #dc3545; color: white; }
.btn-icon.btn-danger:hover { background: #c82333; transform: translateY(-2px); }

/* Buttons */
.btn {
    padding: 8px 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-secondary { background: #6c757d; color: white; }
.btn-secondary:hover { background: #545b62; transform: translateY(-2px); }
.btn-primary { background: #007bff; color: white; }
.btn-primary:hover { background: #0056b3; transform: translateY(-2px); }
.btn-success { background: #28a745; color: white; }
.btn-success:hover { background: #1e7e34; transform: translateY(-2px); }

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.empty-state i {
    font-size: 4rem;
    color: #ccc;
    margin-bottom: 20px;
}

.empty-state p {
    font-size: 1.1rem;
    margin: 10px 0;
}

/* Content Placeholder */
.content-placeholder {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 60px 40px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.content-placeholder i {
    font-size: 4rem;
    color: #007bff;
    margin-bottom: 20px;
    opacity: 0.7;
}

.content-placeholder p {
    color: #666;
    font-size: 1.1rem;
}

/* Utility */
.text-center { text-align: center; }

/* SAS Admin Sidebar Uniform Design */
.sas-sidebar {
    position: fixed !important;
    top: 80px !important;
    left: 0 !important;
    width: 260px !important;
    height: calc(100vh - 80px) !important;
    background: linear-gradient(135deg, #1e3a8a, #1e40af) !important;
    box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1) !important;
    z-index: 999 !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    transition: all 0.3s ease !important;
}

.sas-sidebar.collapsed { width: 60px !important; }
.sas-sidebar.collapsed .menu-label { display: none !important; }
.sas-sidebar.collapsed .nav-text { display: none !important; }
.sas-sidebar.collapsed .nav-link { padding: 15px 10px !important; justify-content: center !important; }
.sas-sidebar.collapsed .nav-icon { margin-right: 0 !important; }
.sas-sidebar.collapsed .submenu-arrow { display: none !important; }
.sas-sidebar.collapsed .submenu { display: none !important; }

.sidebar-header {
    padding: 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.menu-toggle {
    background: none;
    border: none;
    color: white;
    font-size: 16px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    padding: 0;
}

.sidebar-nav { padding: 10px 0; }
.nav-menu { list-style: none; margin: 0; padding: 0; }
.nav-item { margin: 0; }

.nav-link {
    display: flex !important;
    align-items: center !important;
    padding: 15px 20px !important;
    color: rgba(255, 255, 255, 0.8) !important;
    text-decoration: none !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    transition: all 0.3s ease !important;
    border-left: 3px solid transparent !important;
}

.nav-link:hover {
    background: rgba(255, 255, 255, 0.1) !important;
    color: white !important;
    border-left-color: rgba(255, 255, 255, 0.3) !important;
}

.nav-link.active {
    background: rgba(255, 255, 255, 0.15) !important;
    color: white !important;
    border-left-color: #60a5fa !important;
}

.nav-icon {
    width: 20px;
    height: 20px;
    margin-right: 15px;
    font-size: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.nav-text {
    flex: 1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Responsive */
@media (max-width: 768px) {
    .sas-sidebar { width: 240px; transform: translateX(-100%); }
    .sas-sidebar.active { transform: translateX(0); }
    .main-content { margin-left: 0; padding: 15px; }
    .quick-access-grid { grid-template-columns: repeat(2, 1fr); }
    .org-stats-summary { flex-direction: column; }
}

/* ========================================
   Dean Approval Modal Styles
   ======================================== */
.dean-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(4px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.dean-modal-container {
    background: white;
    border-radius: 16px;
    width: 100%;
    max-width: 450px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
    overflow: hidden;
}

.dean-modal-header {
    padding: 30px 30px 20px;
    text-align: center;
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
}

.dean-modal-header.reject {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
}

.dean-modal-icon {
    width: 70px;
    height: 70px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 32px;
}

.dean-modal-header h3 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 600;
}

.dean-modal-body {
    padding: 25px 30px;
}

.dean-modal-body p {
    text-align: center;
    color: #333;
    font-size: 1.05rem;
    margin: 0 0 20px;
    line-height: 1.6;
}

.dean-remarks-section {
    margin-top: 15px;
}

.dean-remarks-section label {
    display: block;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    font-size: 0.95rem;
}

.dean-remarks-section label i {
    margin-right: 5px;
    color: #007bff;
}

.dean-remarks-input {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 0.95rem;
    resize: vertical;
    transition: border-color 0.3s ease;
}

.dean-remarks-input:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}

.dean-remarks-hint {
    display: block;
    color: #666;
    font-size: 0.8rem;
    margin-top: 5px;
}

.dean-modal-footer {
    display: flex;
    gap: 12px;
    padding: 20px 30px 25px;
    background: #f8f9fa;
}

.dean-btn {
    flex: 1;
    padding: 12px 20px;
    border: none;
    border-radius: 10px;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s ease;
}

.dean-btn-cancel {
    background: #e9ecef;
    color: #495057;
}

.dean-btn-cancel:hover {
    background: #dee2e6;
}

.dean-btn-confirm {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
}

.dean-btn-confirm:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.4);
}

.dean-btn-confirm.reject {
    background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
}

.dean-btn-confirm.reject:hover {
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
}

.dean-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none !important;
}

/* Dean Toast Notification */
.dean-toast {
    position: fixed;
    top: 100px;
    right: 20px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px 20px;
    z-index: 10000;
    min-width: 300px;
    max-width: 450px;
    border-left: 4px solid #28a745;
}

.dean-toast.error {
    border-left-color: #dc3545;
}

.dean-toast.warning {
    border-left-color: #ffc107;
}

.dean-toast-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.dean-toast.error .dean-toast-icon {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.dean-toast.warning .dean-toast-icon {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.dean-toast-content {
    flex: 1;
    font-size: 0.95rem;
    color: #333;
    font-weight: 500;
}

.dean-toast-close {
    background: none;
    border: none;
    color: #999;
    cursor: pointer;
    padding: 5px;
    font-size: 1rem;
}

.dean-toast-close:hover {
    color: #333;
}

/* ========================================
   Dean Signature Modal Styles
   ======================================== */
.dean-signature-modal {
    max-width: 700px !important;
}

.dean-signature-modal .dean-modal-header {
    position: relative;
}

.dean-close-btn {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.dean-close-btn:hover {
    background: rgba(255,255,255,0.3);
}

.dean-event-info {
    border-left: 4px solid #1177bb;
}

.dean-documents-list .list-group-item {
    border-left: 3px solid transparent;
    transition: all 0.3s ease;
}

.dean-documents-list .list-group-item:hover {
    border-left-color: #007bff;
    background: #f8f9fa;
}

.dean-signature-pad-container {
    border: 2px solid #28a745;
    border-radius: 8px;
    background: white;
    overflow: hidden;
}

.dean-signature-pad-container canvas {
    display: block;
    width: 100%;
    cursor: crosshair;
    touch-action: none;
    -webkit-user-select: none;
    user-select: none;
    -ms-touch-action: none;
}

.dean-upload-area {
    background: #f8f9fa;
    min-height: 150px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.dean-signature-section .nav-tabs .nav-link {
    color: #666;
    border: none;
    padding: 8px 16px;
}

.dean-signature-section .nav-tabs .nav-link.active {
    color: #28a745;
    border-bottom: 2px solid #28a745;
    background: none;
}

/* ========================================
   Remove Ghost/Animation Effects from User Profile
   ======================================== */

/* Remove hover animation effects from user icon */
.user-menu-toggle {
    transition: none !important;
}

.user-menu-toggle:hover {
    transform: none !important;
    filter: none !important;
}

.user-menu-toggle:active {
    transform: none !important;
}

/* Remove glow/shadow effects from profile avatar */
.profile-avatar {
    box-shadow: none !important;
    border: 4px solid #3b82f6 !important;
}

/* Remove modal close button hover effects */
.user-modal .modal-close {
    transition: none !important;
}

.user-modal .modal-close:hover {
    transform: none !important;
}

/* Remove pulse animation from live indicator if needed */
.live-indicator {
    animation: none !important;
    opacity: 1 !important;
    transform: none !important;
}

/* Remove transition effects from user menu dropdown */
.user-menu {
    transition: none !important;
}

/* Remove any shimmer/skeleton loading effects */
.user-header,
.profile-avatar-section,
.profile-info-section {
    animation: none !important;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Organization Hub API Base for Dean
    var ORG_HUB_API_BASE = '/dean';
</script>

<!-- Preload FullCalendar assets to reduce initial calendar load time -->
<script>
(function preloadFullCalendarAssets() {
    try {
        var preconnect = document.createElement('link');
        preconnect.rel = 'preconnect';
        preconnect.href = 'https://cdn.jsdelivr.net';
        document.head.appendChild(preconnect);

        var preloadScript = document.createElement('link');
        preloadScript.rel = 'preload';
        preloadScript.as = 'script';
        preloadScript.href = 'https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js';
        document.head.appendChild(preloadScript);

        // Load CSS early so calendar styles appear immediately
        var cssLink = document.createElement('link');
        cssLink.rel = 'stylesheet';
        cssLink.href = 'https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css';
        document.head.appendChild(cssLink);

        // Begin loading the FullCalendar script (deferred)
        var s = document.createElement('script');
        s.src = 'https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js';
        s.defer = true;
        document.head.appendChild(s);
    } catch (e) {
        console.warn('FullCalendar preload failed', e);
    }
})();
</script>

<script src="<?php echo e(asset('js/organization-hub.js')); ?>"></script>
<script>
// Global variables for college data
const deanCollege = '<?php echo e($deanCollege ?? ""); ?>';
let collegeData = null;
let collegeOrganizations = [];
let collegeEvents = [];

document.addEventListener('DOMContentLoaded', function() {
    // Load initial data
    loadDashboardStatistics();
    
    // Update timestamp
    updateTimestamp();
    setInterval(updateTimestamp, 60000);
    
    // Handle URL parameters for section
    const urlParams = new URLSearchParams(window.location.search);
    const section = urlParams.get('section');
    
    if (section) {
        showSection(section);
        loadSectionData(section);
    }
    
    // Attach section click handlers
    document.querySelectorAll('[data-section]').forEach(link => {
        link.addEventListener('click', function(e) {
            const section = this.getAttribute('data-section');
            loadSectionData(section);
        });
    });
});

// Load dashboard statistics from API
function loadDashboardStatistics() {
    fetch('<?php echo e(route("dean.api.statistics")); ?>')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                collegeData = data.college;
                
                // Update college name in header
                document.getElementById('collegeName').textContent = data.college.name + ' Dashboard';
                document.getElementById('collegeWelcome').textContent = 
                    'Managing organizations under ' + data.college.name + ' (' + data.college.code + ')';
                
                // Update quick access counts
                document.getElementById('quickOrgCount').textContent = data.statistics.organizations.total;
                document.getElementById('quickEventCount').textContent = data.statistics.events.total;
                document.getElementById('quickPendingCount').textContent = data.statistics.pending_documents;
                document.getElementById('quickRequestCount').textContent = data.statistics.events.pending;
            } else {
                showError('Unable to load college data: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error loading statistics:', error);
            showError('Failed to connect to server');
        });
}

// Load college organizations
function loadCollegeOrganizations() {
    const tbody = document.querySelector('#collegeOrgsTable tbody');
    tbody.innerHTML = '<tr><td colspan="6" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>';
    
    fetch('<?php echo e(route("dean.api.organizations")); ?>')
        .then(response => response.json())
        .then(data => {
            console.log('Organizations API Response:', data);
            
            if (data.success) {
                collegeOrganizations = data.organizations;
                
                // Update stats
                document.getElementById('totalOrgsCount').textContent = data.total;
                document.getElementById('activeOrgsCount').textContent = data.active;
                document.getElementById('pendingOrgsCount').textContent = data.pending;
                
                // Render table
                renderOrganizationsTable(data.organizations);
            } else {
                console.error('API returned error:', data.message);
                tbody.innerHTML = '<tr><td colspan="6" class="text-center"><div class="empty-state"><i class="fas fa-exclamation-triangle"></i><p>' + data.message + '</p><p><small>Dean: ' + (data.dean ? data.dean.name : 'Unknown') + '</small></p><p><small>College: ' + (data.college ? data.college.code : 'Unknown') + '</small></p></div></td></tr>';
            }
        })
        .catch(error => {
            console.error('Error loading organizations:', error);
            tbody.innerHTML = '<tr><td colspan="6" class="text-center"><div class="empty-state"><i class="fas fa-exclamation-triangle"></i><p>Failed to load organizations</p><p><small>' + error.message + '</small></p></div></td></tr>';
        });
}

// Render organizations table
function renderOrganizationsTable(organizations, filter = 'all') {
    const tbody = document.querySelector('#collegeOrgsTable tbody');
    
    if (!organizations || organizations.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center"><div class="empty-state"><i class="fas fa-building"></i><p>No organizations found in your college</p></div></td></tr>';
        return;
    }
    
    // Filter based on status - handle both boolean and string values
    let filtered = organizations;
    if (filter !== 'all') {
        filtered = organizations.filter(org => {
            const status = org.orgs_status;
            if (filter === 'active') {
                return status === true || status === 1 || status === 'active';
            } else if (filter === 'pending') {
                return status === 'pending';
            } else if (filter === 'inactive') {
                return status === false || status === 0 || status === 'inactive';
            }
            return true;
        });
    }
    
    if (filtered.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center"><div class="empty-state"><i class="fas fa-filter"></i><p>No ' + filter + ' organizations found</p></div></td></tr>';
        return;
    }
    
    tbody.innerHTML = filtered.map(org => `
        <tr data-status="${org.orgs_status}">
            <td>
                <div class="org-cell">
                    <strong>${org.orgs_displayed_name || org.orgs_name}</strong>
                    <small>${org.orgs_acronym || ''}</small>
                </div>
            </td>
            <td>${org.orgs_type || '-'}</td>
            <td>${org.adviser_name || 'Not Assigned'}</td>
            <td>${org.members_count || 0}</td>
            <td>
                <span class="status-badge ${getStatusBadgeClass(org.orgs_status)}">
                    ${capitalizeFirst(org.orgs_status)}
                </span>
            </td>
            <td>
                <div class="action-buttons">
                    <button class="btn-icon btn-primary" onclick="viewOrganization('${org.orgs_id}')" title="View Details">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

// Filter organizations
function filterOrganizations(filter) {
    // Update active button
    document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelector(`.filter-btn[data-filter="${filter}"]`).classList.add('active');
    
    // Re-render table
    renderOrganizationsTable(collegeOrganizations, filter);
}

// Load college events
function loadCollegeEvents() {
    const tbody = document.querySelector('#collegeEventsTable tbody');
    tbody.innerHTML = '<tr><td colspan="6" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>';
    
    fetch('<?php echo e(route("dean.api.events")); ?>')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                collegeEvents = data.events;
                
                // Update stats
                document.getElementById('totalEventsCount').textContent = data.total;
                document.getElementById('approvedEventsCount').textContent = data.approved;
                document.getElementById('pendingEventsCount').textContent = data.pending;
                
                // Render table
                renderEventsTable(data.events);
            } else {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center"><div class="empty-state"><i class="fas fa-exclamation-triangle"></i><p>' + data.message + '</p></div></td></tr>';
            }
        })
        .catch(error => {
            console.error('Error loading events:', error);
            tbody.innerHTML = '<tr><td colspan="6" class="text-center"><div class="empty-state"><i class="fas fa-exclamation-triangle"></i><p>Failed to load events</p></div></td></tr>';
        });
}

// Render events table
function renderEventsTable(events) {
    const tbody = document.querySelector('#collegeEventsTable tbody');
    
    if (!events || events.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center"><div class="empty-state"><i class="fas fa-calendar"></i><p>No events found for your college organizations</p></div></td></tr>';
        return;
    }
    
    tbody.innerHTML = events.map(event => `
        <tr>
            <td><strong>${event.ev_name || 'Unnamed Event'}</strong></td>
            <td>${event.orgs_displayed_name || event.orgs_name || '-'}</td>
            <td>${formatDate(event.ev_start_date)}</td>
            <td>${event.ev_loc || '-'}</td>
            <td>
                <span class="status-badge ${getStatusBadgeClass(event.ev_status)}">
                    ${capitalizeFirst(event.ev_status || 'unknown')}
                </span>
            </td>
            <td>
                <div class="action-buttons">
                    <button class="btn-icon btn-primary" onclick="viewEvent('${event.event_id}')" title="View Details">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

// Load pending documents
function loadDeanPendingDocuments() {
    const tbody = document.querySelector('#deanPendingDocumentsTable tbody');
    tbody.innerHTML = '<tr><td colspan="6" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>';
    
    fetch('<?php echo e(route("dean.api.pending-documents")); ?>')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderPendingDocumentsTable(data.documents);
            } else {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center"><div class="empty-state"><i class="fas fa-check-circle"></i><p>No pending documents</p></div></td></tr>';
            }
        })
        .catch(error => {
            console.error('Error loading pending documents:', error);
            tbody.innerHTML = '<tr><td colspan="6" class="text-center"><div class="empty-state"><i class="fas fa-exclamation-triangle"></i><p>Failed to load pending documents</p></div></td></tr>';
        });
}

// Load pending signatures for Dean (uses shared /signatures API)
function loadDeanPendingSignatures() {
    // Delegates rendering to the shared helper
    loadPendingDocumentsForRole('deanPendingSignaturesTable', 'deanSignatureBadge');
}

// Render pending documents table
function renderPendingDocumentsTable(documents) {
    const tbody = document.querySelector('#deanPendingDocumentsTable tbody');
    
    if (!documents || documents.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center"><div class="empty-state"><i class="fas fa-check-circle"></i><p>No pending documents requiring your approval</p></div></td></tr>';
        return;
    }
    
    tbody.innerHTML = documents.map(doc => {
        // Determine the type: event_request (from org_requests), event (from event table), or routing
        const isEventRequest = doc.type === 'event_request';
        const isEvent = doc.type === 'event';
        const isEventType = isEventRequest || isEvent;
        
        // Get the appropriate ID for API calls
        const requestId = isEventRequest ? doc.request_id : (isEvent ? doc.event_id : null);
        const routingId = doc.routing_id;
        
        // For events, extract the actual event_id (e.g., 'EV0002') from doc
        const actualEventId = doc.event_id || requestId;
        
        // Determine action button onclick handlers
        let viewAction, signatureAction, approveAction, rejectAction;
        
        if (isEventRequest || isEvent) {
            // Event type documents - use signature routing workflow
            viewAction = isEventRequest ? `viewEventRequest('${doc.request_id}')` : `viewEvent('${requestId}')`;
            signatureAction = `openSignaturePage('${actualEventId}')`;
            approveAction = `approveEventAsDean('${routingId}')`;
            rejectAction = `rejectEventAsDean('${routingId}')`;
        } else {
            // Regular document routing
            viewAction = `viewDocument('${routingId}')`;
            signatureAction = null;
            approveAction = `approveDocument('${routingId}')`;
            rejectAction = `rejectDocument('${routingId}')`;
        }
        
        // Add event date info if available
        const dateInfo = doc.event_date ? `<br><small class="text-muted">Event: ${formatDate(doc.event_date)}</small>` : '';
        
        // Badge color based on type
        let badgeClass = 'bg-secondary';
        if (isEventRequest) badgeClass = 'bg-info';
        else if (isEvent) badgeClass = 'bg-primary';
        
        // Action buttons - show Review & Sign button for events, or approve/reject for documents
        const actionButtons = signatureAction ? `
            <button class="btn-icon btn-primary" onclick="${viewAction}" title="View Details">
                <i class="fas fa-eye"></i>
            </button>
            <button class="btn btn-sm btn-warning text-dark" onclick="${signatureAction}" title="Review & Sign Document">
                <i class="fas fa-pen-fancy"></i> Review & Sign
            </button>
        ` : `
            <button class="btn-icon btn-primary" onclick="${viewAction}" title="View Details">
                <i class="fas fa-eye"></i>
            </button>
            <button class="btn-icon btn-success" onclick="${approveAction}" title="Approve">
                <i class="fas fa-check"></i>
            </button>
            <button class="btn-icon btn-danger" onclick="${rejectAction}" title="Reject">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        return `
        <tr>
            <td><span class="badge ${badgeClass}">${doc.document_type || 'Document'}</span></td>
            <td>${doc.document_name || '-'}${dateInfo}</td>
            <td>${doc.organization_name || '-'}</td>
            <td><span class="status-badge warning">Pending Dean Approval</span></td>
            <td>${formatDate(doc.created_at)}</td>
            <td>
                <div class="action-buttons">
                    ${actionButtons}
                </div>
            </td>
        </tr>
    `}).join('');
}

// View event request details (from org_requests)
function viewEventRequest(requestId) {
    // For now, show an alert - we can create a proper view later
    alert('Event Request ID: ' + requestId + '\n\nView functionality will be implemented. You can approve or reject from this screen.');
}

// View event details (from event table)
function viewEvent(eventId) {
    const modal = document.getElementById('deanEventDetailsModal');
    const content = document.getElementById('deanEventDetailsContent');
    const footer = document.getElementById('deanEventDetailsFooter');
    
    if (!modal || !content) {
        console.error('Event details modal not found');
        return;
    }
    
    // Show loading
    content.innerHTML = `
        <div style="text-align: center; padding: 40px;">
            <i class="fas fa-spinner fa-spin" style="font-size: 32px; color: #1177bb;"></i>
            <p style="margin-top: 15px; color: #64748b;">Loading event details...</p>
        </div>
    `;
    footer.innerHTML = '<button type="button" class="btn btn-secondary" onclick="closeDeanEventModal()"><i class="fas fa-times"></i> Close</button>';
    modal.style.display = 'flex';
    
    fetch(`/dean/api/events/${eventId}/details`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.event) {
            const event = data.event;
            
            // Build status badge
            let statusBadge = '';
            const status = event.ev_status || event.status || 'pending';
            switch(status.toLowerCase()) {
                case 'approved':
                    statusBadge = '<span style="background: #dcfce7; color: #22c55e; padding: 6px 14px; border-radius: 20px; font-size: 14px; font-weight: 500;">Approved</span>';
                    break;
                case 'pending':
                    statusBadge = '<span style="background: #fef3c7; color: #d97706; padding: 6px 14px; border-radius: 20px; font-size: 14px; font-weight: 500;">Pending</span>';
                    break;
                case 'rejected':
                    statusBadge = '<span style="background: #fee2e2; color: #ef4444; padding: 6px 14px; border-radius: 20px; font-size: 14px; font-weight: 500;">Rejected</span>';
                    break;
                default:
                    statusBadge = '<span style="background: #e2e8f0; color: #64748b; padding: 6px 14px; border-radius: 20px; font-size: 14px; font-weight: 500;">' + capitalizeFirst(status) + '</span>';
            }
            
            content.innerHTML = `
                <div style="display: grid; gap: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 15px;">
                        <div>
                            <h4 style="margin: 0 0 5px 0; color: #1e293b;">${event.ev_name || 'Unnamed Event'}</h4>
                            <p style="margin: 0; color: #64748b; font-size: 14px;">${event.orgs_displayed_name || event.orgs_name || 'Unknown Organization'}</p>
                        </div>
                        ${statusBadge}
                    </div>
                    
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                        <div style="background: #f8fafc; padding: 15px; border-radius: 8px;">
                            <p style="margin: 0 0 5px 0; color: #64748b; font-size: 12px; text-transform: uppercase;"><i class="fas fa-calendar"></i> Start Date</p>
                            <p style="margin: 0; color: #1e293b; font-weight: 500;">${formatDate(event.ev_start_date)}</p>
                        </div>
                        <div style="background: #f8fafc; padding: 15px; border-radius: 8px;">
                            <p style="margin: 0 0 5px 0; color: #64748b; font-size: 12px; text-transform: uppercase;"><i class="fas fa-calendar-check"></i> End Date</p>
                            <p style="margin: 0; color: #1e293b; font-weight: 500;">${formatDate(event.ev_end_date) || 'N/A'}</p>
                        </div>
                        <div style="background: #f8fafc; padding: 15px; border-radius: 8px;">
                            <p style="margin: 0 0 5px 0; color: #64748b; font-size: 12px; text-transform: uppercase;"><i class="fas fa-map-marker-alt"></i> Location</p>
                            <p style="margin: 0; color: #1e293b; font-weight: 500;">${event.ev_loc || 'N/A'}</p>
                        </div>
                        <div style="background: #f8fafc; padding: 15px; border-radius: 8px;">
                            <p style="margin: 0 0 5px 0; color: #64748b; font-size: 12px; text-transform: uppercase;"><i class="fas fa-users"></i> Participants</p>
                            <p style="margin: 0; color: #1e293b; font-weight: 500;">${event.ev_participants || 'N/A'}</p>
                        </div>
                    </div>
                    
                    ${event.ev_description ? `
                    <div style="background: #f8fafc; padding: 15px; border-radius: 8px;">
                        <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase;"><i class="fas fa-align-left"></i> Description</p>
                        <p style="margin: 0; color: #1e293b;">${event.ev_description}</p>
                    </div>
                    ` : ''}
                    
                    ${event.is_sdg_aligned ? `
                    <div style="background: #dcfce7; padding: 15px; border-radius: 8px;">
                        <p style="margin: 0; color: #166534;"><i class="fas fa-leaf"></i> <strong>SDG-Aligned Event</strong></p>
                    </div>
                    ` : ''}
                </div>
            `;
            
            // Add View in Hub button
            footer.innerHTML = `
                <button type="button" class="btn btn-primary" onclick="window.open('/events-hub/${eventId}', '_blank')">
                    <i class="fas fa-external-link-alt"></i> View in Events Hub
                </button>
                <button type="button" class="btn btn-secondary" onclick="closeDeanEventModal()">
                    <i class="fas fa-times"></i> Close
                </button>
            `;
        } else {
            content.innerHTML = `
                <div style="text-align: center; padding: 40px; color: #dc3545;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 48px; margin-bottom: 15px;"></i>
                    <h4>Error Loading Event</h4>
                    <p>${data.message || 'Failed to load event details'}</p>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error fetching event details:', error);
        content.innerHTML = `
            <div style="text-align: center; padding: 40px; color: #dc3545;">
                <i class="fas fa-exclamation-triangle" style="font-size: 48px; margin-bottom: 15px;"></i>
                <h4>Error Loading Event</h4>
                <p>Failed to load event details. Please try again.</p>
            </div>
        `;
    });
}

function closeDeanEventModal() {
    const modal = document.getElementById('deanEventDetailsModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

// Open the proper signature page for the dean to review and sign the document
function openSignaturePage(eventId) {
    // Show the dean signature modal with PDF viewing and signature placement
    showDeanSignatureModal(eventId);
}

// Approve event as Dean
function approveEventAsDean(eventId) {
    showDeanModal({
        type: 'approve',
        title: 'Approve Event',
        message: 'Are you sure you want to approve this event? This action will update the event status.',
        confirmText: 'Approve Event',
        showRemarks: false,
        onConfirm: function() {
            const btn = document.getElementById('deanModalConfirmBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            
            fetch(`/dean/api/events/${eventId}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ remarks: 'Approved by College Dean' })
            })
            .then(response => response.json())
            .then(data => {
                closeDeanModal();
                if (data.success) {
                    showDeanToast('Event approved successfully!', 'success');
                    loadDeanPendingDocuments();
                    loadDashboardStatistics();
                } else {
                    showDeanToast('Failed to approve event: ' + (data.message || 'Unknown error'), 'error');
                }
            })
            .catch(error => {
                closeDeanModal();
                console.error('Error:', error);
                showDeanToast('Failed to approve event. Please try again.', 'error');
            });
        }
    });
}

// Reject event as Dean
function rejectEventAsDean(eventId) {
    showDeanModal({
        type: 'reject',
        title: 'Reject Event',
        message: 'Please provide a reason for rejecting this event.',
        confirmText: 'Reject Event',
        showRemarks: true,
        onConfirm: function() {
            const remarks = document.getElementById('deanModalRemarks').value.trim();
            if (remarks.length < 10) {
                showDeanToast('Please provide a valid rejection reason (at least 10 characters)', 'warning');
                return;
            }
            
            const btn = document.getElementById('deanModalConfirmBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            
            fetch(`/dean/api/events/${eventId}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ remarks: remarks })
            })
            .then(response => response.json())
            .then(data => {
                closeDeanModal();
                if (data.success) {
                    showDeanToast('Event has been rejected.', 'success');
                    loadDeanPendingDocuments();
                    loadDashboardStatistics();
                } else {
                    showDeanToast('Failed to reject event: ' + (data.message || 'Unknown error'), 'error');
                }
            })
            .catch(error => {
                closeDeanModal();
                console.error('Error:', error);
                showDeanToast('Failed to reject event. Please try again.', 'error');
            });
        }
    });
}

// === Organization Applications (Dean Endorsements) ===
// Load Dean Pending Organization Applications
function loadDeanPendingApplications() {
    const tbody = document.querySelector('#deanPendingApplicationsTable tbody');
    tbody.innerHTML = '<tr><td colspan="7" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>';

    fetch('/admin/applications/dean/pending?college=' + encodeURIComponent(deanCollege))
        .then(response => response.json())
        .then(data => {
            if (data.success && data.applications && data.applications.length > 0) {
                renderDeanPendingApplicationsTable(data.applications);
            } else {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fas fa-check-circle"></i><p>No applications awaiting your endorsement</p></div></td></tr>';
            }
        })
        .catch(error => {
            console.error('Error loading pending applications:', error);
            tbody.innerHTML = '<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fas fa-exclamation-triangle"></i><p>Failed to load applications</p></div></td></tr>';
        });
}

function renderDeanPendingApplicationsTable(apps) {
    const tbody = document.querySelector('#deanPendingApplicationsTable tbody');
    tbody.innerHTML = apps.map(app => {
        const escapedName = (app.organization_name || '').replace(/'/g, "\\'").replace(/"/g, '&quot;');
        return `
        <tr>
            <td>${app.tracking_number}</td>
            <td>${app.organization_name}</td>
            <td>${app.abbreviation || '-'}</td>
            <td>${app.president_name || app.organization_email || '-'}</td>
            <td>${app.submitted_at}</td>
            <td>${app.days_pending}</td>
            <td>
                <div class="action-buttons">
                    <button class="btn btn-sm btn-success" onclick="openDeanApproveModal('${app.id}', '${escapedName}')"><i class="fas fa-check"></i> Endorse</button>
                    <button class="btn btn-sm btn-danger" onclick="openDeanRejectModal('${app.id}', '${escapedName}')"><i class="fas fa-times"></i> Reject</button>
                </div>
            </td>
        </tr>
    `}).join('');
}

function openDeanApproveModal(appId, orgName) {
    showDeanModal({
        title: 'Endorse Application',
        message: `Endorse "${orgName}" and forward to Campus Director for final approval?`,
        showRemarks: true,
        confirmText: 'Endorse & Forward',
        onConfirm: function() {
            const remarks = document.getElementById('deanModalRemarks').value.trim();
            const btn = document.getElementById('deanModalConfirmBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

            fetch(`/admin/applications/${appId}/dean-approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ notes: remarks })
            })
            .then(res => res.json())
            .then(data => {
                closeDeanModal();
                if (data.success) {
                    showDeanToast('Application endorsed. Forwarded to Campus Director.', 'success');
                    loadDeanPendingApplications();
                    loadDeanPendingDocuments();
                    loadCollegeOrganizations();
                } else {
                    showDeanToast('Error: ' + (data.message || 'Failed to endorse application'), 'error');
                }
            })
            .catch(err => {
                console.error('Endorse error:', err);
                showDeanToast('Network error occurred. Please try again.', 'error');
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check"></i> ' + (document.getElementById('deanModalConfirmText') ? document.getElementById('deanModalConfirmText').textContent : 'Confirm');
            });
        }
    });
}

function openDeanRejectModal(appId, orgName) {
    showDeanModal({
        type: 'reject',
        title: 'Reject Application',
        message: `Reject "${orgName}"? This will archive the application. Please provide a reason in remarks.`,
        showRemarks: true,
        confirmText: 'Reject',
        onConfirm: function() {
            const remarks = document.getElementById('deanModalRemarks').value.trim();
            if (!remarks) {
                showDeanToast('Please provide a reason for rejection', 'warning');
                return;
            }

            const btn = document.getElementById('deanModalConfirmBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

            fetch(`/admin/applications/${appId}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ stage: 'dean', rejection_reason: remarks, rejected_by: 'College Dean' })
            })
            .then(res => res.json())
            .then(data => {
                closeDeanModal();
                if (data.success) {
                    showDeanToast('Application rejected and archived.', 'success');
                    loadDeanPendingApplications();
                } else {
                    showDeanToast('Error: ' + (data.message || 'Failed to reject application'), 'error');
                }
            })
            .catch(err => {
                console.error('Reject error:', err);
                showDeanToast('Network error occurred. Please try again.', 'error');
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check"></i> ' + (document.getElementById('deanModalConfirmText') ? document.getElementById('deanModalConfirmText').textContent : 'Confirm');
            });
        }
    });
}

// Approve document
function approveDocument(routingId) {
    showDeanModal({
        type: 'approve',
        title: 'Approve Document',
        message: 'Are you sure you want to approve this document? This will complete your signatory approval.',
        confirmText: 'Approve Document',
        showRemarks: false,
        onConfirm: function() {
            const btn = document.getElementById('deanModalConfirmBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            
            fetch(`/dean/api/documents/${routingId}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ remarks: 'Approved by College Dean' })
            })
            .then(response => response.json())
            .then(data => {
                closeDeanModal();
                if (data.success) {
                    showDeanToast('Document approved successfully!', 'success');
                    loadDeanPendingDocuments();
                    loadDashboardStatistics();
                } else {
                    showDeanToast('Failed to approve: ' + data.message, 'error');
                }
            })
            .catch(error => {
                closeDeanModal();
                console.error('Error:', error);
                showDeanToast('Failed to approve document. Please try again.', 'error');
            });
        }
    });
}

// Reject document
function rejectDocument(routingId) {
    showDeanModal({
        type: 'reject',
        title: 'Reject Document',
        message: 'Please provide a reason for rejecting this document.',
        confirmText: 'Reject Document',
        showRemarks: true,
        onConfirm: function() {
            const remarks = document.getElementById('deanModalRemarks').value.trim();
            if (remarks.length < 10) {
                showDeanToast('Please provide a valid rejection reason (at least 10 characters)', 'warning');
                return;
            }
            
            const btn = document.getElementById('deanModalConfirmBtn');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            
            fetch(`/dean/api/documents/${routingId}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ remarks: remarks })
            })
            .then(response => response.json())
            .then(data => {
                closeDeanModal();
                if (data.success) {
                    showDeanToast('Document has been rejected.', 'success');
                    loadDeanPendingDocuments();
                    loadDashboardStatistics();
                } else {
                    showDeanToast('Failed to reject: ' + data.message, 'error');
                }
            })
            .catch(error => {
                closeDeanModal();
                console.error('Error:', error);
                showDeanToast('Failed to reject document. Please try again.', 'error');
            });
        }
    });
}

// Load section data based on section name
function loadSectionData(section) {
    switch(section) {
        case 'organizations':
            loadCollegeOrganizations();
            break;
        case 'events':
            loadCollegeEvents();
            break;
        case 'approvals':
            loadDeanPendingDocuments();
            loadDeanPendingApplications();
            break;
        case 'finance':
            loadFinance();
            break;
        case 'calendar':
            loadCalendar();
            break;
        case 'leaderboard':
            loadStandaloneLeaderboard();
            break;
        case 'announcement':
            loadAnnouncements();
            break;
        case 'dean-organizations':
            loadDeanOrganizations();
            break;
        case 'requests':
            loadDeanRequests();
            break;
        case 'reports':
            loadAnalytics();
            break;
    }
}

// Helper functions
function getStatusBadgeClass(status) {
    // Handle boolean values (orgs_status is cast as boolean in model)
    if (typeof status === 'boolean' || status === 0 || status === 1) {
        return status ? 'success' : 'secondary';
    }
    
    // Handle string values
    const statusStr = String(status || '').toLowerCase();
    const statusMap = {
        'active': 'success',
        'approved': 'success',
        'pending': 'warning',
        'inactive': 'secondary',
        'rejected': 'danger',
        'completed': 'success',
        'true': 'success',
        'false': 'secondary',
        '1': 'success',
        '0': 'secondary'
    };
    return statusMap[statusStr] || 'secondary';
}

function capitalizeFirst(str) {
    // Handle boolean values
    if (typeof str === 'boolean') {
        return str ? 'Active' : 'Inactive';
    }
    if (str === 1 || str === '1') return 'Active';
    if (str === 0 || str === '0') return 'Inactive';
    
    if (!str) return '';
    return String(str).charAt(0).toUpperCase() + String(str).slice(1).toLowerCase();
}

function formatDate(dateStr) {
    if (!dateStr) return '-';
    const date = new Date(dateStr);
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

function updateTimestamp() {
    const now = new Date();
    const formatted = now.toLocaleString('en-US', { 
        month: 'short', day: 'numeric', year: 'numeric',
        hour: '2-digit', minute: '2-digit'
    });
    document.querySelectorAll('.data-timestamp').forEach(el => {
        el.textContent = `Last updated: ${formatted}`;
    });
}

function showError(message) {
    document.getElementById('collegeWelcome').textContent = message;
    document.getElementById('collegeWelcome').style.color = '#ffcccc';
}

function viewOrganization(orgId) {
    // Navigate to events-hub to view organization's events or use a modal
    window.location.href = `/sas/events-hub?org=${orgId}`;
}

// viewEvent is defined above - removed duplicate

function viewDocument(routingId) {
    alert('Document viewer to be implemented');
}

// Load Leaderboard Content
let leaderboardLoaded = false;
function loadStandaloneLeaderboard() {
    if (leaderboardLoaded) return;
    const container = document.getElementById('standalone-leaderboard-container');
    if (!container) return;
    
    // Pass college filter to leaderboard
    fetch('<?php echo e(route("analytics.leaderboard")); ?>?college=' + encodeURIComponent(deanCollege))
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
            leaderboardLoaded = true;
        })
        .catch(error => {
            container.innerHTML = '<div class="alert alert-danger">Error loading leaderboard.</div>';
        });
}

// Load Analytics Content
let analyticsLoaded = false;
function loadAnalytics() {
    if (analyticsLoaded) return;
    const container = document.getElementById('analytics-container');
    if (!container) return;
    
    // Pass college filter to analytics to show only dean's college orgs
    fetch('<?php echo e(route("analytics.dashboard")); ?>?section=reports&college=' + encodeURIComponent(deanCollege))
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const content = doc.querySelector('.container-fluid') || doc.body;
            container.innerHTML = content.innerHTML;
            analyticsLoaded = true;
        })
        .catch(error => {
            container.innerHTML = '<div class="alert alert-danger">Error loading analytics.</div>';
        });
}

// Load Finance Content
let financeLoaded = false;
function loadFinance() {
    if (financeLoaded) return;
    const container = document.getElementById('finance-container');
    if (!container) return;
    
    // Pass college filter to finance reports to show only dean's college orgs
    fetch('<?php echo e(route("finance.reports.partial")); ?>?college=' + encodeURIComponent(deanCollege))
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
            financeLoaded = true;
        })
        .catch(error => {
            container.innerHTML = '<div class="alert alert-danger">Error loading finance data.</div>';
        });
}

// Load Calendar Content
let calendarLoaded = false;
function loadCalendar() {
    if (calendarLoaded) return;
    const container = document.getElementById('calendar-container');
    if (!container) return;
    
    // Pass college filter to calendar to show only dean's college events
    fetch('<?php echo e(route("calendar.partial")); ?>?college=' + encodeURIComponent(deanCollege))
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
            calendarLoaded = true;
        })
        .catch(error => {
            container.innerHTML = '<div class="alert alert-danger">Error loading calendar.</div>';
        });
}

// Load Announcements Content
let announcementsLoaded = false;
function loadAnnouncements() {
    if (announcementsLoaded) return;
    const container = document.getElementById('announcements-container');
    if (!container) return;
    
    fetch('<?php echo e(route("announcements.partial")); ?>')
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
            announcementsLoaded = true;
        })
        .catch(error => {
            container.innerHTML = '<div class="alert alert-danger">Error loading announcements.</div>';
        });
}

// Load Dean Organizations Content
function loadDeanOrganizations() {
    const container = document.getElementById('dean-organizations-container');
    if (!container) return;
    
    container.innerHTML = '<p class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</p>';
    
    // Pass dean's college to the organizations partial so it can filter results
    const url = '<?php echo e(route("sas.organizations.partial")); ?>' + '?college=' + encodeURIComponent(deanCollege);
    fetch(url)
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = '<div class="alert alert-danger">Error loading organizations.</div>';
        });
}

// Load Dean Requests Content
function loadDeanRequests() {
    const container = document.getElementById('dean-requests-container');
    if (!container) return;
    
    container.innerHTML = '<p class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</p>';
    
    fetch('<?php echo e(route("sas.events-hub.index")); ?>?partial=1')
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const content = doc.querySelector('.container-fluid') || doc.querySelector('main') || doc.body;
            container.innerHTML = content.innerHTML;
        })
        .catch(error => {
            container.innerHTML = '<div class="alert alert-danger">Error loading requests.</div>';
        });
}

// Open Finance Reports Modal
function openFinanceReportsModal() {
    const iframe = document.getElementById('financeReportsIframe');
    iframe.src = '<?php echo e(route("finance.reports.index")); ?>';
    $('#financeReportsModal').modal('show');
}

$('#financeReportsModal').on('hidden.bs.modal', function () {
    document.getElementById('financeReportsIframe').src = '';
});

// ========================================
// Dean Approval Modal & Toast Functions
// ========================================

let currentDeanAction = null;

function showDeanModal(options) {
    const modal = document.getElementById('deanApprovalModal');
    const header = document.getElementById('deanModalHeader');
    const icon = document.getElementById('deanModalIcon');
    const title = document.getElementById('deanModalTitle');
    const message = document.getElementById('deanModalMessage');
    const remarksSection = document.getElementById('deanModalRemarksSection');
    const remarksInput = document.getElementById('deanModalRemarks');
    const confirmBtn = document.getElementById('deanModalConfirmBtn');
    const confirmText = document.getElementById('deanModalConfirmText');
    
    // Reset state
    confirmBtn.disabled = false;
    remarksInput.value = '';
    
    // Set content based on type
    if (options.type === 'reject') {
        header.classList.add('reject');
        confirmBtn.classList.add('reject');
        icon.innerHTML = '<i class="fas fa-times-circle"></i>';
    } else {
        header.classList.remove('reject');
        confirmBtn.classList.remove('reject');
        icon.innerHTML = '<i class="fas fa-check-circle"></i>';
    }
    
    title.textContent = options.title || 'Confirm Action';
    message.textContent = options.message || 'Are you sure you want to proceed?';
    confirmText.textContent = options.confirmText || 'Confirm';
    confirmBtn.innerHTML = '<i class="fas fa-check"></i> <span id="deanModalConfirmText">' + (options.confirmText || 'Confirm') + '</span>';
    
    // Show/hide remarks
    remarksSection.style.display = options.showRemarks ? 'block' : 'none';
    
    // Store callback
    currentDeanAction = options.onConfirm;
    
    // Show modal
    modal.style.display = 'flex';
    
    // Focus remarks if shown
    if (options.showRemarks) {
        setTimeout(() => remarksInput.focus(), 100);
    }
}

function closeDeanModal() {
    const modal = document.getElementById('deanApprovalModal');
    modal.style.display = 'none';
    currentDeanAction = null;
}

function executeDeanAction() {
    if (typeof currentDeanAction === 'function') {
        currentDeanAction();
    }
}

function showDeanToast(message, type = 'success') {
    const toast = document.getElementById('deanNotificationToast');
    const toastIcon = document.getElementById('deanToastIcon');
    const toastMessage = document.getElementById('deanToastMessage');
    
    // Set type
    toast.classList.remove('error', 'warning');
    if (type === 'error') {
        toast.classList.add('error');
        toastIcon.innerHTML = '<i class="fas fa-exclamation-circle"></i>';
    } else if (type === 'warning') {
        toast.classList.add('warning');
        toastIcon.innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
    } else {
        toastIcon.innerHTML = '<i class="fas fa-check-circle"></i>';
    }
    
    toastMessage.textContent = message;
    toast.style.display = 'flex';
    
    // Auto hide after 5 seconds
    setTimeout(() => {
        hideDeanToast();
    }, 5000);
}

function hideDeanToast() {
    const toast = document.getElementById('deanNotificationToast');
    toast.style.display = 'none';
}

// Close modal on backdrop click
document.addEventListener('click', function(e) {
    const modal = document.getElementById('deanApprovalModal');
    if (e.target === modal) {
        closeDeanModal();
    }
    
    // Also handle signature modal
    const sigModal = document.getElementById('deanSignatureModal');
    if (e.target === sigModal) {
        closeDeanSignatureModal();
    }
});

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeDeanModal();
        closeDeanSignatureModal();
    }
});

// ========================================
// Dean Signature Modal Functions
// ========================================

let deanSignatureCanvas = null;
let deanSignatureCtx = null;
let deanIsDrawing = false;
let deanCurrentEventId = null;
let deanSignatureData = null;

// Switch signature tabs
function switchDeanSignatureTab(tabName, event) {
    if (event) event.preventDefault();
    
    // Update tab buttons
    document.querySelectorAll('#deanSignatureTabs .nav-link').forEach(function(tab) {
        tab.classList.remove('active');
    });
    
    // Update tab panes
    document.querySelectorAll('#deanSignatureTabContent .tab-pane').forEach(function(pane) {
        pane.classList.remove('show', 'active');
    });
    
    if (tabName === 'draw') {
        document.querySelector('#deanSignatureTabs .nav-link[href="#deanDrawSignature"]').classList.add('active');
        document.getElementById('deanDrawSignature').classList.add('show', 'active');
        // Re-initialize signature pad when switching to draw tab
        setTimeout(function() {
            initDeanSignaturePad();
        }, 50);
    } else if (tabName === 'upload') {
        document.querySelector('#deanSignatureTabs .nav-link[href="#deanUploadSignature"]').classList.add('active');
        document.getElementById('deanUploadSignature').classList.add('show', 'active');
    }
}

// Initialize signature pad
function initDeanSignaturePad() {
    deanSignatureCanvas = document.getElementById('deanSignaturePad');
    if (!deanSignatureCanvas) {
        console.error('Dean signature canvas not found');
        return;
    }
    
    deanSignatureCtx = deanSignatureCanvas.getContext('2d');
    
    // Set canvas size - use fixed dimensions for reliability
    const container = deanSignatureCanvas.parentElement;
    const width = container ? container.offsetWidth - 4 : 500;
    deanSignatureCanvas.width = Math.max(width, 300);
    deanSignatureCanvas.height = 150;
    
    // Set drawing styles
    deanSignatureCtx.strokeStyle = '#000';
    deanSignatureCtx.lineWidth = 2;
    deanSignatureCtx.lineCap = 'round';
    deanSignatureCtx.lineJoin = 'round';
    
    // Clear and set background
    clearDeanSignature();
    
    // Remove old event listeners first (prevent duplicates)
    deanSignatureCanvas.removeEventListener('mousedown', startDeanDrawing);
    deanSignatureCanvas.removeEventListener('mousemove', deanDraw);
    deanSignatureCanvas.removeEventListener('mouseup', stopDeanDrawing);
    deanSignatureCanvas.removeEventListener('mouseout', stopDeanDrawing);
    
    // Mouse events
    deanSignatureCanvas.addEventListener('mousedown', startDeanDrawing);
    deanSignatureCanvas.addEventListener('mousemove', deanDraw);
    deanSignatureCanvas.addEventListener('mouseup', stopDeanDrawing);
    deanSignatureCanvas.addEventListener('mouseout', stopDeanDrawing);
    
    // Touch events with proper handlers
    deanSignatureCanvas.addEventListener('touchstart', handleDeanTouchStart, { passive: false });
    deanSignatureCanvas.addEventListener('touchmove', handleDeanTouchMove, { passive: false });
    deanSignatureCanvas.addEventListener('touchend', handleDeanTouchEnd, { passive: false });
    
    console.log('Dean signature pad initialized:', deanSignatureCanvas.width, 'x', deanSignatureCanvas.height);
}

function handleDeanTouchStart(e) {
    e.preventDefault();
    const touch = e.touches[0];
    const rect = deanSignatureCanvas.getBoundingClientRect();
    deanIsDrawing = true;
    deanSignatureCtx.beginPath();
    deanSignatureCtx.moveTo(touch.clientX - rect.left, touch.clientY - rect.top);
}

function handleDeanTouchMove(e) {
    if (!deanIsDrawing) return;
    e.preventDefault();
    const touch = e.touches[0];
    const rect = deanSignatureCanvas.getBoundingClientRect();
    deanSignatureCtx.lineTo(touch.clientX - rect.left, touch.clientY - rect.top);
    deanSignatureCtx.stroke();
}

function handleDeanTouchEnd(e) {
    e.preventDefault();
    deanIsDrawing = false;
}

function startDeanDrawing(e) {
    e.preventDefault();
    deanIsDrawing = true;
    const rect = deanSignatureCanvas.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    deanSignatureCtx.beginPath();
    deanSignatureCtx.moveTo(x, y);
}

function deanDraw(e) {
    if (!deanIsDrawing) return;
    e.preventDefault();
    const rect = deanSignatureCanvas.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    deanSignatureCtx.lineTo(x, y);
    deanSignatureCtx.stroke();
}

function stopDeanDrawing(e) {
    if (e) e.preventDefault();
    deanIsDrawing = false;
}

function clearDeanSignature() {
    if (!deanSignatureCtx) return;
    deanSignatureCtx.fillStyle = '#fff';
    deanSignatureCtx.fillRect(0, 0, deanSignatureCanvas.width, deanSignatureCanvas.height);
    deanSignatureData = null;
}

function clearDeanUpload() {
    const input = document.getElementById('deanSignatureUpload');
    const preview = document.getElementById('deanUploadPreview');
    if (input) input.value = '';
    if (preview) preview.style.display = 'none';
    const placeholder = document.getElementById('deanUploadPlaceholder');
    if (placeholder) placeholder.style.display = 'block';
    deanSignatureData = null;
}

// Handle signature upload preview
function handleDeanSignatureUpload(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('deanUploadPreview');
            const placeholder = document.getElementById('deanUploadPlaceholder');
            const uploadedImg = document.getElementById('deanUploadedSignature');
            
            if (uploadedImg) uploadedImg.src = e.target.result;
            if (preview) preview.style.display = 'block';
            if (placeholder) placeholder.style.display = 'none';
            
            deanSignatureData = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Show dean signature modal with event data
function showDeanSignatureModal(eventId) {
    deanCurrentEventId = eventId;
    
    // Show loading state
    const modal = document.getElementById('deanSignatureModal');
    const eventInfo = document.getElementById('deanEventInfo');
    const documentsList = document.getElementById('deanDocumentsList');
    
    eventInfo.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading event details...</div>';
    documentsList.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading documents...</div>';
    
    modal.style.display = 'flex';
    
    // Initialize signature pad after modal is visible
    setTimeout(() => {
        initDeanSignaturePad();
    }, 100);
    
    // Fetch event details
    fetch(`/dean/api/events/${eventId}/details`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const event = data.event;
                eventInfo.innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Event Name:</strong> ${event.ev_name || 'N/A'}
                        </div>
                        <div class="col-md-6">
                            <strong>Organization:</strong> ${event.org_name || 'N/A'}
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <strong>Date:</strong> ${event.ev_date_start || 'N/A'}
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong> <span class="badge bg-warning">Pending Dean Approval</span>
                        </div>
                    </div>
                `;
                
                // Display documents
                if (data.documents && data.documents.length > 0) {
                    let docsHtml = '<div class="list-group">';
                    data.documents.forEach(doc => {
                        docsHtml += `
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-file-pdf text-danger me-2"></i>${doc.document_name || 'Document'}</span>
                                <a href="${doc.document_path}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </div>
                        `;
                    });
                    docsHtml += '</div>';
                    documentsList.innerHTML = docsHtml;
                } else {
                    documentsList.innerHTML = '<p class="text-muted">No documents attached to this event.</p>';
                }
            } else {
                eventInfo.innerHTML = '<div class="alert alert-warning">Failed to load event details</div>';
            }
        })
        .catch(error => {
            console.error('Error loading event details:', error);
            eventInfo.innerHTML = '<div class="alert alert-danger">Error loading event details</div>';
        });
}

function closeDeanSignatureModal() {
    const modal = document.getElementById('deanSignatureModal');
    if (modal) {
        modal.style.display = 'none';
    }
    deanCurrentEventId = null;
    deanSignatureData = null;
    clearDeanSignature();
    clearDeanUpload();
    
    // Clear remarks
    const remarks = document.getElementById('deanSignatureRemarks');
    if (remarks) remarks.value = '';
}

// Check if signature canvas has content
function isDeanCanvasEmpty() {
    if (!deanSignatureCanvas || !deanSignatureCtx) return true;
    
    const pixels = deanSignatureCtx.getImageData(0, 0, deanSignatureCanvas.width, deanSignatureCanvas.height).data;
    for (let i = 0; i < pixels.length; i += 4) {
        // Check if pixel is not white (R=255, G=255, B=255)
        if (pixels[i] !== 255 || pixels[i+1] !== 255 || pixels[i+2] !== 255) {
            return false;
        }
    }
    return true;
}

// Approve event with signature
function approveEventWithSignature() {
    if (!deanCurrentEventId) {
        showDeanToast('No event selected', 'error');
        return;
    }
    
    // Get signature data
    let signatureDataToSend = null;
    
    // Check active tab
    const activeTab = document.querySelector('#deanSignatureTabs .nav-link.active');
    const isDrawTab = activeTab && activeTab.getAttribute('href') === '#deanDrawSignature';
    
    if (isDrawTab) {
        // Check if canvas has signature
        if (isDeanCanvasEmpty()) {
            showDeanToast('Please draw your signature before approving', 'warning');
            return;
        }
        signatureDataToSend = deanSignatureCanvas.toDataURL('image/png');
    } else {
        // Check if upload has signature
        if (!deanSignatureData) {
            showDeanToast('Please upload your signature before approving', 'warning');
            return;
        }
        signatureDataToSend = deanSignatureData;
    }
    
    const remarks = document.getElementById('deanSignatureRemarks').value.trim() || 'Approved and signed by College Dean';
    
    // Show loading
    const btn = document.querySelector('#deanSignatureModal .btn-success');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    
    // Send approval request with signature using universal signature API
    (async () => {
        try {
            const formData = new FormData();
            formData.append('event_id', deanCurrentEventId);
            formData.append('signatory_role', 'college_dean');
            formData.append('remarks', remarks);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

            // if draw signature
            if (isDrawTab) {
                formData.append('signature_data', signatureDataToSend);
            } else {
                // upload - convert data URL to Blob
                const blob = (function(dataURL) {
                    const arr = dataURL.split(','), mime = arr[0].match(/:(.*?);/)[1];
                    const bstr = atob(arr[1]);
                    let n = bstr.length; const u8arr = new Uint8Array(n);
                    while(n--) { u8arr[n] = bstr.charCodeAt(n); }
                    return new Blob([u8arr], { type: mime });
                })(signatureDataToSend);
                formData.append('signature_file', blob, 'signature.png');
            }

            const resp = await fetch('/events/approve', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            const data = await resp.json();
            btn.disabled = false;
            btn.innerHTML = originalText;

            if (data.success) {
                closeDeanSignatureModal();
                showDeanToast('Event approved and signed successfully!', 'success');
                loadDeanPendingDocuments();
                loadDashboardStatistics();
            } else {
                showDeanToast('Failed to approve event: ' + (data.message || 'Unknown error'), 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            btn.disabled = false;
            btn.innerHTML = originalText;
            showDeanToast('Failed to approve event. Please try again.', 'error');
        }
    })();
}

// Reject event from signature modal
function rejectEventWithSignature() {
    if (!deanCurrentEventId) {
        showDeanToast('No event selected', 'error');
        return;
    }
    
    const remarks = document.getElementById('deanSignatureRemarks').value.trim();
    if (remarks.length < 10) {
        showDeanToast('Please provide a rejection reason (at least 10 characters) in the remarks field', 'warning');
        return;
    }
    
    // Show loading
    const btn = document.querySelector('#deanSignatureModal .btn-danger');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Rejecting...';
    
    (async () => {
        try {
            const response = await fetch('/events/reject', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ event_id: deanCurrentEventId, signatory_role: 'college_dean', reason: remarks })
            });

            const data = await response.json();
            btn.disabled = false;
            btn.innerHTML = originalText;

            if (data.success) {
                closeDeanSignatureModal();
                showDeanToast('Event rejected successfully', 'success');
                loadDeanPendingDocuments();
                loadDashboardStatistics();
            } else {
                showDeanToast('Failed to reject event: ' + (data.message || 'Unknown error'), 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            btn.disabled = false;
            btn.innerHTML = originalText;
            showDeanToast('Failed to reject event. Please try again.', 'error');
        }
    })();
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\orgsync_system\resources\views/dashboards/dean.blade.php ENDPATH**/ ?>
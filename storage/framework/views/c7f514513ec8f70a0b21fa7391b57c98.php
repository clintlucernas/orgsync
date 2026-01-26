

<?php $__env->startSection('title', 'SAS Dashboard | OrgSync+'); ?>
<?php $__env->startSection('dashboard-title', 'SAS Dashboard'); ?>

<?php $__env->startSection('sidebar'); ?>
<?php echo $__env->make('partials.sas-admin-sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('main-content'); ?>

<!-- Dashboard Section -->

<!-- Approvals Section -->
<div id="approvals" class="dashboard-content" style="display: none;">
    <div id="approvalsSection" class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-check-circle"></i> Approval Management Center</h3>
            <div class="live-data-indicator">
                <span class="live-indicator"></span>
                <small>Real-time Data</small>
                <div class="data-timestamp" id="lastUpdated">Loading...</div>
            </div>
            <div class="header-actions">
                <button id="refreshApprovalsBtn" class="btn btn-secondary">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
                <select id="approvalStatusFilter" class="filter-select">
                    <option value="">All Pending</option>
                    <option value="approved">Approval</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
        </div>



        <!-- Approval Tabs -->
        <div class="approval-tabs">
            <nav class="tab-nav">
                <button class="tab-button active" data-tab="all-pending">
                    <i class="fas fa-clock"></i>
                    All Pending
                    <span class="badge" id="allPendingCount">0</span>
                </button>
                <button class="tab-button" data-tab="approved-requests">
                    <i class="fas fa-check-circle"></i>
                    Approval
                    <span class="badge" id="approvedRequestsCount">0</span>
                </button>
                <button class="tab-button" data-tab="rejected-requests">
                    <i class="fas fa-times-circle"></i>
                    Rejected
                    <span class="badge" id="rejectedRequestsCount">0</span>
                </button>
            </nav>
        </div>

        <!-- All Pending Approvals Tab -->
        <div class="tab-content active" id="all-pending">
            <div class="tab-header">
                <h4>All Pending Approvals</h4>
                <div class="approval-filters">
                    <select id="priorityFilter" class="filter-select">
                        <option value="">All Priority</option>
                        <option value="high">High Priority</option>
                        <option value="medium">Medium Priority</option>
                        <option value="low">Low Priority</option>
                    </select>
                    <input type="text" id="approvalSearch" placeholder="Search approvals..." class="search-input">
                </div>
            </div>
            <div class="table-container">
                <table class="data-table" id="allPendingTable">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="selectAllPendingApprovals">
                            </th>
                            <th>Request Type</th>
                            <th>Requester</th>
                            <th>Details</th>
                            <th>Priority</th>
                            <th>Submitted</th>
                            <th>Days Pending</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="8" class="text-center">
                                <i class="fas fa-spinner fa-spin"></i> Loading approvals...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="bulk-actions" style="display:none;" id="pendingBulkActions">
                <button class="btn btn-success" onclick="bulkApproveSelected()">
                    <i class="fas fa-check"></i> Approve Selected
                </button>
                <button class="btn btn-danger" onclick="bulkRejectSelected()">
                    <i class="fas fa-times"></i> Reject Selected
                </button>
                <button class="btn btn-info" onclick="bulkExportSelected()">
                    <i class="fas fa-download"></i> Export Selected
                </button>
            </div>
        </div>

        <!-- Approved Requests Tab -->
        <div class="tab-content" id="approved-requests">
            <div class="tab-header">
                <h4>Approved Requests</h4>
                <p class="tab-description">All requests that have been approved by SAS</p>
            </div>
            <div class="table-container">
                <table class="data-table" id="approvedRequestsTable">
                    <thead>
                        <tr>
                            <th>Request Type</th>
                            <th>Requester</th>
                            <th>Details</th>
                            <th>Approved Date</th>
                            <th>Approved By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="6" class="text-center">
                                <i class="fas fa-spinner fa-spin"></i> Loading approved requests...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Rejected Requests Tab -->
        <div class="tab-content" id="rejected-requests">
            <div class="tab-header">
                <h4>Rejected Requests</h4>
                <p class="tab-description">All requests that have been rejected by SAS</p>
            </div>
            <div class="table-container">
                <table class="data-table" id="rejectedRequestsTable">
                    <thead>
                        <tr>
                            <th>Request Type</th>
                            <th>Requester</th>
                            <th>Details</th>
                            <th>Rejected Date</th>
                            <th>Rejected By</th>
                            <th>Reason</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="7" class="text-center">
                                <i class="fas fa-spinner fa-spin"></i> Loading rejected requests...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Accreditation Portal Management Section -->
<div id="accreditation-portal" class="dashboard-content" style="display: none;">
    <div id="accreditationPortalSection" class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-door-open"></i> Accreditation Portal Management</h3>
            <div class="header-actions">
                <button id="refreshAccreditationBtn" class="btn btn-secondary" onclick="loadAccreditationSchedules()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>

        <!-- Portal Status Card -->
        <div class="portal-status-card" style="background: linear-gradient(135deg, #1a2d6e 0%, #2d4da8 100%); border-radius: 16px; padding: 30px; margin-bottom: 25px; color: white; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
                <div>
                    <h4 style="margin: 0 0 10px 0; font-size: 1.1rem; opacity: 0.9;">Accreditation Portal Status</h4>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <span id="portalStatusIndicator" style="display: inline-flex; align-items: center; gap: 8px; font-size: 1.8rem; font-weight: 700;">
                            <span class="status-dot" style="width: 16px; height: 16px; border-radius: 50%; background: #ef4444;"></span>
                            <span id="portalStatusText">Loading...</span>
                        </span>
                    </div>
                    <p id="portalTermInfo" style="margin: 10px 0 0 0; opacity: 0.8; font-size: 0.95rem;">Loading term information...</p>
                </div>
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <button id="openPortalBtn" class="btn btn-success" onclick="toggleAccreditationPortal(true)" style="padding: 12px 24px; border-radius: 10px; font-weight: 600; font-size: 1rem;">
                        <i class="fas fa-door-open"></i> Open Portal
                    </button>
                    <button id="closePortalBtn" class="btn btn-danger" onclick="toggleAccreditationPortal(false)" style="padding: 12px 24px; border-radius: 10px; font-weight: 600; font-size: 1rem;">
                        <i class="fas fa-door-closed"></i> Close Portal
                    </button>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 25px;">
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 50px; height: 50px; border-radius: 12px; background: linear-gradient(135deg, #10b981, #059669); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-calendar-check" style="color: white; font-size: 1.3rem;"></i>
                    </div>
                    <div>
                        <p style="margin: 0; font-size: 0.85rem; color: #6b7280;">Current Term</p>
                        <h4 id="currentTermName" style="margin: 0; font-size: 1.1rem; font-weight: 600; color: #1f2937;">--</h4>
                    </div>
                </div>
            </div>
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 50px; height: 50px; border-radius: 12px; background: linear-gradient(135deg, #f59e0b, #d97706); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-clock" style="color: white; font-size: 1.3rem;"></i>
                    </div>
                    <div>
                        <p style="margin: 0; font-size: 0.85rem; color: #6b7280;">Days Remaining</p>
                        <h4 id="remainingDays" style="margin: 0; font-size: 1.1rem; font-weight: 600; color: #1f2937;">--</h4>
                    </div>
                </div>
            </div>
            <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 50px; height: 50px; border-radius: 12px; background: linear-gradient(135deg, #8b5cf6, #7c3aed); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-history" style="color: white; font-size: 1.3rem;"></i>
                    </div>
                    <div>
                        <p style="margin: 0; font-size: 0.85rem; color: #6b7280;">Total Schedules</p>
                        <h4 id="totalSchedules" style="margin: 0; font-size: 1.1rem; font-weight: 600; color: #1f2937;">--</h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create New Schedule Button -->
        <div style="margin-bottom: 20px;">
            <button class="btn btn-primary" onclick="showCreateScheduleModal()" style="padding: 10px 20px; border-radius: 8px; font-weight: 500;">
                <i class="fas fa-plus"></i> Create New Schedule
            </button>
        </div>

        <!-- Schedules Table -->
        <div class="table-container" style="background: white; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); overflow: hidden;">
            <table class="data-table" id="accreditationSchedulesTable" style="width: 100%;">
                <thead style="background: #f8fafc;">
                    <tr>
                        <th style="padding: 15px; text-align: left; font-weight: 600; color: #374151;">Term Name</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600; color: #374151;">Academic Year</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600; color: #374151;">Start Date</th>
                        <th style="padding: 15px; text-align: left; font-weight: 600; color: #374151;">End Date</th>
                        <th style="padding: 15px; text-align: center; font-weight: 600; color: #374151;">Status</th>
                        <th style="padding: 15px; text-align: center; font-weight: 600; color: #374151;">New Apps</th>
                        <th style="padding: 15px; text-align: center; font-weight: 600; color: #374151;">Resubmissions</th>
                        <th style="padding: 15px; text-align: center; font-weight: 600; color: #374151;">Actions</th>
                    </tr>
                </thead>
                <tbody id="schedulesTableBody">
                    <tr>
                        <td colspan="8" class="text-center" style="padding: 40px; color: #6b7280;">
                            <i class="fas fa-spinner fa-spin"></i> Loading schedules...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create/Edit Schedule Modal -->
<div id="scheduleModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center;">
    <div style="background: white; border-radius: 16px; max-width: 600px; width: 95%; max-height: 90vh; overflow-y: auto; position: relative; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="position: sticky; top: 0; background: linear-gradient(135deg, #ff7a00, #ff9800); color: white; padding: 20px 25px; border-radius: 16px 16px 0 0;">
            <button onclick="closeScheduleModal()" style="position: absolute; top: 15px; right: 20px; background: none; border: none; color: white; font-size: 24px; cursor: pointer;">&times;</button>
            <h3 id="scheduleModalTitle" style="margin: 0; font-size: 1.3rem; font-weight: 600;">Create Accreditation Schedule</h3>
        </div>
        <form id="scheduleForm" style="padding: 25px;">
            <input type="hidden" id="scheduleId" name="schedule_id">
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #374151;">Term Name *</label>
                <input type="text" id="termName" name="term_name" required style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 1rem;" placeholder="e.g., 1st Semester AY 2025-2026">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #374151;">Academic Year *</label>
                    <input type="text" id="academicYear" name="academic_year" required style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 1rem;" placeholder="e.g., 2025-2026">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #374151;">Semester *</label>
                    <select id="semester" name="semester" required style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 1rem;">
                        <option value="">Select Semester</option>
                        <option value="1st Semester">1st Semester</option>
                        <option value="2nd Semester">2nd Semester</option>
                        <option value="Summer">Summer</option>
                    </select>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #374151;">Start Date *</label>
                    <input type="date" id="startDate" name="start_date" required style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 1rem;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #374151;">End Date *</label>
                    <input type="date" id="endDate" name="end_date" required style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 1rem;">
                </div>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #374151;">Description</label>
                <textarea id="scheduleDescription" name="description" rows="3" style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 1rem; resize: vertical;" placeholder="Optional description for this accreditation period"></textarea>
            </div>
            
            <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" id="isActive" name="is_active" style="width: 18px; height: 18px; cursor: pointer;">
                    <span style="color: #374151;">Activate Immediately</span>
                </label>
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" id="allowNewApps" name="allow_new_applications" checked style="width: 18px; height: 18px; cursor: pointer;">
                    <span style="color: #374151;">Allow New Applications</span>
                </label>
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" id="allowResubmissions" name="allow_resubmissions" checked style="width: 18px; height: 18px; cursor: pointer;">
                    <span style="color: #374151;">Allow Resubmissions</span>
                </label>
            </div>
            
            <div style="display: flex; justify-content: flex-end; gap: 12px; padding-top: 15px; border-top: 1px solid #e5e7eb;">
                <button type="button" onclick="closeScheduleModal()" style="padding: 12px 24px; border: 1px solid #d1d5db; background: white; border-radius: 8px; cursor: pointer; font-weight: 500;">Cancel</button>
                <button type="submit" style="padding: 12px 24px; background: linear-gradient(135deg, #ff7a00, #ff9800); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    <i class="fas fa-save"></i> Save Schedule
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Enhanced User Management Section -->
<div id="users" class="dashboard-content" style="display: none;">
    <div id="usersSection" class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-users-cog"></i> Advanced User Management</h3>
        </div>

        <!-- User Management Tabs -->
        <div class="user-tabs">
            <nav class="tab-nav">
                <button class="tab-button active" data-tab="co-sas">
                    <i class="fas fa-user-tie"></i>
                    Co-SAS Staff
                    <span class="badge" id="coSASCount">0</span>
                </button>
                <button class="tab-button" data-tab="all-users">
                    <i class="fas fa-users"></i>
                    Advisers List
                </button>
                <button class="tab-button" data-tab="password-requests">
                    <i class="fas fa-key"></i>
                    Password Reset Requests
                    <span class="badge" id="passwordRequestsCount">0</span>
                </button>
                <button class="tab-button" data-tab="college-deans">
                    <i class="fas fa-user-graduate"></i>
                    College Deans
                    <span class="badge" id="collegeDeanCount">0</span>
                </button>
            </nav>
        </div>

        <!-- Co-SAS Staff Tab -->
        <div class="tab-content active" id="co-sas">
            <div class="tab-header">
                <h4>Co-SAS Staff Management</h4>
                <?php
                    $isSasAdmin = false;
                    if (auth()->check()) {
                        $u = auth()->user();
                        $uname = strtolower($u->username ?? '');
                        $urole = strtolower($u->user_role ?? $u->role ?? '');
                        $isSasAdmin = in_array($uname, ['sas_admin'])
                            || in_array($urole, ['sas_admin', 'sas'])
                            || (strpos($uname, 'sas') !== false && strpos($uname, 'admin') !== false);
                    } else {
                        // Fallback to session values for SAS Admins authenticated via secure credentials
                        $s_uname = strtolower(session('username', ''));
                        $s_role = strtolower(session('user_role', ''));
                        $isSasAdmin = in_array($s_uname, ['sas_admin'])
                            || in_array($s_role, ['sas_admin', 'sas'])
                            || (strpos($s_uname, 'sas') !== false && strpos($s_uname, 'admin') !== false);
                    }
                ?>

                <?php if($isSasAdmin): ?>
                <button id="btnNewCoSAS" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Add Co-SAS Staff
                </button>
                <?php endif; ?>
                <script>window.isSasAdmin = <?php echo e($isSasAdmin ? 'true' : 'false'); ?>;</script>
            </div>
            <div class="table-container">
                <table class="data-table" id="coSASTable">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="selectAllCoSAS">
                            </th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- populated by JS -->
                    </tbody>
                </table>
            </div>
            <div class="bulk-actions" style="display:none;" id="coSASBulkActions">
                <button class="btn btn-secondary" onclick="bulkActivateUsers('co-sas')">
                    <i class="fas fa-check-circle"></i> Activate Selected
                </button>
                <button class="btn btn-warning" onclick="bulkDeactivateUsers('co-sas')">
                    <i class="fas fa-times-circle"></i> Deactivate Selected
                </button>
            </div>
        </div>

        <!-- Pending Approvals Tab -->
        <div class="tab-content" id="pending-approval">
            <div class="tab-header">
                <h4>Organization Adviser & College Dean Approvals</h4>
                <div class="approval-filters">
                    <select id="roleFilter" class="filter-select">
                        <option value="">All Roles</option>
                        <option value="adviser">Organization Adviser</option>
                        <option value="dean">College Dean</option>
                    </select>
                    <select id="departmentFilter" class="filter-select">
                        <option value="">All Departments</option>
                    </select>
                </div>
            </div>
            <div class="table-container">
                <table class="data-table" id="pendingTable">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="selectAllPending">
                            </th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role Requested</th>
                            <th>Department/Organization</th>
                            <th>Submitted Date</th>
                            <th>Supporting Documents</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- populated by JS -->
                    </tbody>
                </table>
            </div>
            <div class="bulk-actions" style="display:none;" id="pendingBulkActions">
                <button class="btn btn-success" onclick="bulkApproveUsers()">
                    <i class="fas fa-check"></i> Approve Selected
                </button>
                <button class="btn btn-danger" onclick="bulkRejectUsers()">
                    <i class="fas fa-times"></i> Reject Selected
                </button>
            </div>
        </div>

        <!-- All Users Tab (Advisers List) -->
        <div class="tab-content" id="all-users">
            <div class="tab-header">
                <h4>Advisers List</h4>
                <div class="user-filters">
                    <input type="text" id="adviserSearch" placeholder="Search staff..." class="search-input">
                    <select id="staffSourceFilter" class="filter-select" style="margin-left: 10px;">
                        <option value="all">All Sources</option>
                        <option value="existing">Existing Accounts</option>
                        <option value="applications">From Applications</option>
                    </select>
                </div>
            </div>
            <div class="table-container">
                <table class="data-table" id="allUsersTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email Address</th>
                            <th>Organization</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- populated by JS -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Password Reset Requests Tab -->
        <div class="tab-content" id="password-requests">
            <div class="tab-header">
                <h4>Password Reset Requests</h4>
                <div class="request-filters">
                    <select id="requestStatusFilter" class="filter-select">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                    <select id="requestTypeFilter" class="filter-select">
                        <option value="">All Types</option>
                        <option value="self">Self Request</option>
                        <option value="admin">Admin Initiated</option>
                    </select>
                </div>
            </div>
            <div class="table-container">
                <table class="data-table" id="passwordRequestsTable">
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="selectAllPasswordRequests">
                            </th>
                            <th>Requester</th>
                            <th>Organization/User</th>
                            <th>Request Type</th>
                            <th>Reason</th>
                            <th>Submitted Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- populated by JS -->
                    </tbody>
                </table>
            </div>
            <div class="bulk-actions" style="display:none;" id="passwordRequestsBulkActions">
                <button class="btn btn-success" onclick="bulkApprovePasswordRequests()">
                    <i class="fas fa-check"></i> Approve Selected
                </button>
                <button class="btn btn-danger" onclick="bulkRejectPasswordRequests()">
                    <i class="fas fa-times"></i> Reject Selected
                </button>
            </div>
        </div>

        <!-- College Deans Tab -->
        <div class="tab-content" id="college-deans">
            <div class="tab-header">
                <h4>College Dean Management</h4>
                <button id="btnInviteCollegeDean" class="btn btn-primary">
                    <i class="fas fa-envelope"></i> Send Invitation
                </button>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px;">
                <!-- College Cards -->
                <div class="college-card" data-college="College of Education">
                    <div class="college-header">
                        <i class="fas fa-graduation-cap"></i>
                        <h5>College of Education</h5>
                    </div>
                    <div class="college-body">
                        <div class="dean-status" id="dean-coed">
                            <i class="fas fa-user-slash"></i>
                            <span>No Dean Assigned</span>
                        </div>
                    </div>
                </div>

                <div class="college-card" data-college="College of Management and Entrepreneurship">
                    <div class="college-header">
                        <i class="fas fa-briefcase"></i>
                        <h5>College of Management and Entrepreneurship</h5>
                    </div>
                    <div class="college-body">
                        <div class="dean-status" id="dean-cme">
                            <i class="fas fa-user-slash"></i>
                            <span>No Dean Assigned</span>
                        </div>
                    </div>
                </div>

                <div class="college-card" data-college="College of Arts and Sciences">
                    <div class="college-header">
                        <i class="fas fa-palette"></i>
                        <h5>College of Arts and Sciences</h5>
                    </div>
                    <div class="college-body">
                        <div class="dean-status" id="dean-cas">
                            <i class="fas fa-user-slash"></i>
                            <span>No Dean Assigned</span>
                        </div>
                    </div>
                </div>

                <div class="college-card" data-college="College of Technology">
                    <div class="college-header">
                        <i class="fas fa-cogs"></i>
                        <h5>College of Technology</h5>
                    </div>
                    <div class="college-body">
                        <div class="dean-status" id="dean-ct">
                            <i class="fas fa-user-slash"></i>
                            <span>No Dean Assigned</span>
                        </div>
                    </div>
                </div>

                <div class="college-card" data-college="College of Computer, Information and Communications Technology">
                    <div class="college-header">
                        <i class="fas fa-laptop-code"></i>
                        <h5>College of Computer, Information and Communications Technology</h5>
                    </div>
                    <div class="college-body">
                        <div class="dean-status" id="dean-ccict">
                            <i class="fas fa-user-slash"></i>
                            <span>No Dean Assigned</span>
                        </div>
                    </div>
                </div>

                <div class="college-card" data-college="College of Engineering">
                    <div class="college-header">
                        <i class="fas fa-hard-hat"></i>
                        <h5>College of Engineering</h5>
                    </div>
                    <div class="college-body">
                        <div class="dean-status" id="dean-coe">
                            <i class="fas fa-user-slash"></i>
                            <span>No Dean Assigned</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-header">
                <h4>Invitation History</h4>
            </div>
            <div class="table-container">
                <table class="data-table" id="collegeDeanInvitationsTable">
                    <thead>
                        <tr>
                            <th>College</th>
                            <th>Invitation Token</th>
                            <th>Status</th>
                            <th>Sent By</th>
                            <th>Created Date</th>
                            <th>Expires At</th>
                            <th>Accepted By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- populated by JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Organizations Section (Legacy - Deprecated) -->
<div id="legacyOrganizations" class="dashboard-content" style="display: none;">
    <div id="legacyOrganizationsSection" class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-building"></i> Organization Management</h3>
            <div class="header-actions">
                <input type="text" id="orgSearch" placeholder="Search organizations..." class="search-input">
                <select id="orgStatusFilter" class="filter-select">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="pending">Pending</option>
                    <option value="suspended">Suspended</option>
                    <option value="inactive">Inactive</option>
                </select>
                <select id="orgTypeFilter" class="filter-select">
                    <option value="">All Types</option>
                    <option value="Academic">Academic</option>
                    <option value="Cultural">Cultural</option>
                    <option value="Religious">Religious</option>
                    <option value="Sports">Sports</option>
                    <option value="Service">Service</option>
                    <option value="Special Interest">Special Interest</option>
                </select>
                <!-- Add Organization removed per request (deprecated functionality) -->
            </div>
        </div>

        <!-- Organization Stats -->
        <div class="org-stats">
            <div class="stat-item">
                <div class="stat-icon" style="background: linear-gradient(135deg, #28a745, #20c997);">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-number" id="activeOrgsCount">0</span>
                    <span class="stat-label">Active Organizations</span>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon" style="background: linear-gradient(135deg, #ffc107, #fd7e14);">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-number" id="pendingOrgsCount">0</span>
                    <span class="stat-label">Pending Applications</span>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon" style="background: linear-gradient(135deg, #007bff, #0056b3);">
                    <i class="fas fa-certificate"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-number" id="accreditedOrgsCount">0</span>
                    <span class="stat-label">Fully Accredited</span>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon" style="background: linear-gradient(135deg, #dc3545, #e83e8c);">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-number" id="suspendedOrgsCount">0</span>
                    <span class="stat-label">Suspended Organizations</span>
                </div>
            </div>
        </div>

        <!-- Organizations Table -->
        <div class="table-container">
            <table class="data-table" id="legacyOrganizationsTable">
                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" id="legacySelectAllOrgs">
                        </th>
                        <th>Organization</th>
                        <th>Type</th>
                        <th>President</th>
                        <th>Adviser</th>
                        <th>Members</th>
                        <th>Status</th>
                        <th>Founded</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Organizations data will be populated here -->
                </tbody>
            </table>
        </div>

        <!-- Bulk Actions for Organizations -->
        <div class="bulk-actions" style="display:none;" id="orgsBulkActions">
            <button class="btn btn-success" onclick="bulkApproveOrganizations()">
                <i class="fas fa-check"></i> Approve Selected
            </button>
            <button class="btn btn-warning" onclick="bulkSuspendOrganizations()">
                <i class="fas fa-pause"></i> Suspend Selected
            </button>
            <button class="btn btn-secondary" onclick="bulkActivateOrganizations()">
                <i class="fas fa-play"></i> Activate Selected
            </button>
            <button class="btn btn-info" onclick="exportOrganizations()">
                <i class="fas fa-download"></i> Export Selected
            </button>
        </div>
    </div>
</div>

<!-- Organization Details Modal -->
<div id="organizationModal" class="modal" style="display:none;">
    <div class="modal-content enhanced-modal">
        <div class="modal-header">
            <h3 id="orgModalTitle">
                <i class="fas fa-building"></i> Organization Details
            </h3>
            <span class="close" id="orgModalClose">&times;</span>
        </div>
        <div class="org-details">
            <div class="org-header">
                <div class="org-logo">
                    <img id="orgLogoImg" src="" alt="Organization Logo" style="display:none;">
                    <div id="orgLogoPlaceholder" class="logo-placeholder">
                        <i class="fas fa-building"></i>
                    </div>
                </div>
                <div class="org-basic-info">
                    <h3 id="orgName">Organization Name</h3>
                    <p id="orgAcronym">Acronym</p>
                    <span id="orgStatusBadge" class="status-badge">Status</span>
                </div>
            </div>
            
            <div class="org-info-grid">
                <div class="info-section">
                    <h4>Basic Information</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Organization Type:</label>
                            <span id="orgType">-</span>
                        </div>
                        <div class="info-item">
                            <label>Founded Date:</label>
                            <span id="orgFounded">-</span>
                        </div>
                        <div class="info-item">
                            <label>Contact Email:</label>
                            <span id="orgEmail">-</span>
                        </div>
                        <div class="info-item">
                            <label>Contact Number:</label>
                            <span id="orgPhone">-</span>
                        </div>
                    </div>
                </div>
                
                <div class="info-section">
                    <h4>Leadership</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>President:</label>
                            <span id="orgPresident">-</span>
                        </div>
                        <div class="info-item">
                            <label>Vice President:</label>
                            <span id="orgVicePresident">-</span>
                        </div>
                        <div class="info-item">
                            <label>Secretary:</label>
                            <span id="orgSecretary">-</span>
                        </div>
                        <div class="info-item">
                            <label>Treasurer:</label>
                            <span id="orgTreasurer">-</span>
                        </div>
                    </div>
                </div>
                
                <div class="info-section">
                    <h4>Academic Information</h4>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Organization Adviser:</label>
                            <span id="orgAdviser">-</span>
                        </div>
                        <div class="info-item">
                            <label>College/Department:</label>
                            <span id="orgDepartment">-</span>
                        </div>
                        <div class="info-item">
                            <label>Total Members:</label>
                            <span id="orgMemberCount">-</span>
                        </div>
                        <div class="info-item">
                            <label>Active Members:</label>
                            <span id="orgActiveMemberCount">-</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="info-section">
                <h4>Description & Mission</h4>
                <p id="orgDescription" class="org-description">-</p>
            </div>
        </div>
        
        <div class="modal-footer">
            <button type="button" class="btn btn-success" onclick="approveOrganization()" id="approveOrgBtn" style="display:none;">
                <i class="fas fa-check"></i> Approve
            </button>
            <button type="button" class="btn btn-warning" onclick="suspendOrganization()" id="suspendOrgBtn">
                <i class="fas fa-pause"></i> Suspend
            </button>
            <button type="button" class="btn btn-info" onclick="editOrganization()" id="editOrgBtn">
                <i class="fas fa-edit"></i> Edit
            </button>
            <button type="button" class="btn btn-secondary" onclick="closeOrganizationModal()">Close</button>
        </div>
    </div>
</div>

<!-- Co-SAS Staff Modal - DEPRECATED to prevent conflicts -->
<!--
<div id="coSASModal" class="modal" style="display:none;">
    <div class="modal-content enhanced-modal">
        <div class="modal-header">
            <h3 id="coSASModalTitle">
                <i class="fas fa-user-tie"></i> New Co-SAS Staff Member (DEPRECATED)
            </h3>
            <span class="close" id="coSASModalClose">&times;</span>
        </div>
        <form id="coSASForm">
            <?php echo csrf_field(); ?>
            <input type="hidden" id="cosas_user_id" name="user_id">
            
            <div class="form-sections">
                <div class="form-section">
                    <h4>Personal Information</h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cosas_complete_name">Full Name <span class="required">*</span></label>
                            <input id="cosas_complete_name" name="complete_name" required>
                        </div>
                        <div class="form-group">
                            <label for="cosas_username">Username <span class="required">*</span></label>
                            <input id="cosas_username" name="username" required>
                            <small class="form-hint">Will be used for system login</small>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="cosas_email">Email Address <span class="required">*</span></label>
                            <input id="cosas_email" name="user_email" type="email" required>
                        </div>
                        <div class="form-group">
                            <label for="cosas_department">Department</label>
                            <select id="cosas_department" name="department">
                                <option value="">Select Department</option>
                                <option value="Student Affairs">Student Affairs</option>
                                <option value="Academic Affairs">Academic Affairs</option>
                                <option value="Administration">Administration</option>
                                <option value="IT Services">IT Services</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h4>Access Permissions</h4>
                    <div class="permissions-grid">
                        <label class="permission-item">
                            <input type="checkbox" name="permissions[]" value="approve_applications">
                            <span class="checkmark"></span>
                            <div class="permission-info">
                                <strong>Approve Applications</strong>
                                <small>Can approve/reject organization applications</small>
                            </div>
                        </label>
                        <label class="permission-item">
                            <input type="checkbox" name="permissions[]" value="manage_events">
                            <span class="checkmark"></span>
                            <div class="permission-info">
                                <strong>Manage Events</strong>
                                <small>Can create and manage system events</small>
                            </div>
                        </label>
                        <label class="permission-item">
                            <input type="checkbox" name="permissions[]" value="view_reports">
                            <span class="checkmark"></span>
                            <div class="permission-info">
                                <strong>View Reports</strong>
                                <small>Can access system reports and analytics</small>
                            </div>
                        </label>
                        <label class="permission-item">
                            <input type="checkbox" name="permissions[]" value="manage_organizations">
                            <span class="checkmark"></span>
                            <div class="permission-info">
                                <strong>Manage Organizations</strong>
                                <small>Can view and manage organization data</small>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="form-section">
                    <h4>Account Settings</h4>
                    <div class="form-row">
                        <div class="form-group" id="cosasPasswordGroup">
                            <label for="cosas_password">Password</label>
                            <input id="cosas_password" name="password" type="password">
                            <small class="form-hint">Leave empty to auto-generate</small>
                        </div>
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" id="cosas_must_change_password" name="must_change_password" checked>
                                Must change password on first login
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeCoSASModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Create Co-SAS Staff
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Approval Details Modal -->
<div id="approvalModal" class="modal" style="display:none;">
    <div class="modal-content enhanced-modal">
        <div class="modal-header">
            <h3><i class="fas fa-user-check"></i> Account Approval Review</h3>
            <span class="close" id="approvalModalClose">&times;</span>
        </div>
        <div class="approval-content">
            <div class="applicant-info">
                <h4>Applicant Information</h4>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Full Name:</label>
                        <span id="approval_name"></span>
                    </div>
                    <div class="info-item">
                        <label>Email:</label>
                        <span id="approval_email"></span>
                    </div>
                    <div class="info-item">
                        <label>Role Requested:</label>
                        <span id="approval_role"></span>
                    </div>
                    <div class="info-item">
                        <label>Department/Organization:</label>
                        <span id="approval_department"></span>
                    </div>
                </div>
            </div>
            
            <div class="supporting-docs">
                <h4>Supporting Documents</h4>
                <div id="approval_documents">
                    <!-- Documents will be loaded here -->
                </div>
            </div>

            <div class="approval-actions">
                <div class="action-notes">
                    <label for="approval_notes">Decision Notes:</label>
                    <textarea id="approval_notes" placeholder="Add notes for approval/rejection..."></textarea>
                </div>
                <div class="action-buttons">
                    <button class="btn btn-success" onclick="approveUser()">
                        <i class="fas fa-check"></i> Approve
                    </button>
                    <button class="btn btn-danger" onclick="rejectUser()">
                        <i class="fas fa-times"></i> Reject
                    </button>
                    <button class="btn btn-secondary" onclick="closeApprovalModal()">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- User Account Management Modal -->
<div id="userAccountModal" class="modal" style="display:none;">
    <div class="modal-content large-modal">
        <div class="modal-header">
            <h3 id="userAccountModalTitle">
                <i class="fas fa-user-edit"></i> User Account Details
            </h3>
            <span class="close" onclick="closeUserAccountModal()">&times;</span>
        </div>
        <form id="userAccountForm">
            <?php echo csrf_field(); ?>
            <input type="hidden" id="edit_user_id" name="user_id">
            
            <div class="form-sections">
                <div class="form-section">
                    <h4>Personal Information</h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="edit_complete_name">Full Name <span class="required">*</span></label>
                            <input type="text" id="edit_complete_name" name="complete_name" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_username">Username <span class="required">*</span></label>
                            <input type="text" id="edit_username" name="username" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="edit_email">Email Address <span class="required">*</span></label>
                            <input type="email" id="edit_email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_department">Department</label>
                            <input type="text" id="edit_department" name="department">
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h4>Account Settings</h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="edit_role">Role <span class="required">*</span></label>
                            <select id="edit_role" name="role" required>
                                <option value="co-sas">Co-SAS Staff</option>
                                <option value="sas">SAS Admin</option>
                                <option value="adviser">Adviser</option>
                                <option value="college_dean">College Dean</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="edit_account_status">Account Status</label>
                            <select id="edit_account_status" name="account_status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="closeUserAccountModal()">Close</button>
                <button type="button" id="resetPasswordBtn" class="btn btn-warning">
                    <i class="fas fa-key"></i> Reset Password
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Account
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Add Co-SAS Staff Modal -->
<div id="addCoSASModal" class="modal-overlay" style="display: none;">
    <div class="modal-container">
        <div class="modal-header">
            <h3><i class="fas fa-user-plus"></i> Add Co-SAS Staff</h3>
            <button class="modal-close" onclick="closeCoSASModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form id="addCoSASForm" class="modal-form">
            <div class="form-group">
                <label for="cosasName">Full Name *</label>
                <input type="text" id="cosasName" name="name" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="cosasUsername">Username *</label>
                    <input type="text" id="cosasUsername" name="username" required placeholder="e.g., SAS_John">
                    <small style="color: #666; font-size: 12px;">Format: SAS_ + your name (e.g., SAS_John, SAS_Maria)</small>
                </div>
                <div class="form-group">
                    <label for="cosasEmail">Email Address *</label>
                    <input type="email" id="cosasEmail" name="email" required>
                </div>
            </div>
            
            <div class="form-group">
                <label>Role</label>
                <div class="role-display">Co-SAS Staff</div>
                <input type="hidden" name="role" value="co-sas">
            </div>
            
            <div class="form-group">
                <label for="cosasPassword">Temporary Password *</label>
                <div class="password-input-group">
                    <input type="password" id="cosasPassword" name="password" required>
                    <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('cosasPassword')">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button type="button" class="generate-password-btn" onclick="generateRandomPassword()">
                        <i class="fas fa-random"></i> Generate
                    </button>
                </div>
                <small class="form-hint">Staff member will be required to change this password on first login</small>
            </div>
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" id="cosasForcePasswordChange" name="force_password_change" checked>
                    <span class="checkmark"></span>
                    Force password change on first login
                </label>
            </div>
            
            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="closeCoSASModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Add Staff Member
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Create Adviser Account Modal -->
<div id="createAdviserAccountModal" class="modal-overlay" style="display: none;">
    <div class="modal-container">
        <div class="modal-header">
            <h3><i class="fas fa-user-tie"></i> Create Adviser Account</h3>
            <button class="modal-close" onclick="closeCreateAdviserModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form id="createAdviserForm" class="modal-form">
            <input type="hidden" id="adviser_application_id" name="application_id">
            
            <div class="form-group">
                <label for="adviserNameDisplay">Adviser Name (Read-only)</label>
                <input type="text" id="adviserNameDisplay" readonly style="background-color: #f5f5f5;">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="adviserEmailDisplay">Email Address (Read-only)</label>
                    <input type="email" id="adviserEmailDisplay" readonly style="background-color: #f5f5f5;">
                </div>
                <div class="form-group">
                    <label for="adviserDepartmentDisplay">Department (Read-only)</label>
                    <input type="text" id="adviserDepartmentDisplay" readonly style="background-color: #f5f5f5;">
                </div>
            </div>
            
            <div class="form-group">
                <label for="adviserOrgAbbreviation">Organization Abbreviation *</label>
                <input type="text" id="adviserOrgAbbreviation" name="organization_abbreviation" required placeholder="e.g., CMFC">
                <small class="form-hint">Will be used to generate username format: firstname.lastname@abbreviation</small>
            </div>
            
            <div class="form-group">
                <label for="adviserUsername">Generated Username (Read-only)</label>
                <input type="text" id="adviserUsername" readonly style="background-color: #f5f5f5;">
                <small class="form-hint">Format: firstname.lastname@@abbreviation (e.g. juan.delacruz@@cmfc)</small>
            </div>
            
            <div class="form-group">
                <label for="adviserPassword">Temporary Password *</label>
                <div class="password-input-group">
                    <input type="password" id="adviserPassword" name="password" required>
                    <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('adviserPassword')">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button type="button" class="generate-password-btn" onclick="generateAdviserPassword()">
                        <i class="fas fa-random"></i> Generate
                    </button>
                </div>
                <small class="form-hint">Adviser will be required to change this password on first login</small>
            </div>
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" id="adviserForcePasswordChange" name="force_password_change" checked>
                    <span class="checkmark"></span>
                    Send credentials via email to adviser
                </label>
            </div>
            
            <div class="alert alert-info" style="margin: 15px 0; padding: 10px; background-color: #e7f3ff; border-left: 4px solid #2196F3; border-radius: 4px;">
                <i class="fas fa-info-circle"></i> 
                <strong>Note:</strong> The username and temporary password will be sent to the adviser's email address: <span id="adviserEmailSummary" style="font-weight: bold;"></span>
            </div>
            
            <div class="form-actions">
                <button type="button" class="btn btn-secondary" onclick="closeCreateAdviserModal()">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Create Account & Send Email
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Bulk Create Accounts Modal -->
<div id="bulkCreateAccountsModal" class="modal" style="display:none;">
    <div class="modal-content large-modal" style="max-width: 900px; margin: auto;">
        <div class="modal-header">
            <h3>
                <i class="fas fa-users"></i> Create Accounts from Applications
            </h3>
            <span class="close" onclick="closeBulkCreateAccountsModal()">&times;</span>
        </div>
        
        <div class="modal-body" style="padding: 20px;">
            <div class="alert alert-info" style="margin-bottom: 20px; padding: 15px; background-color: #e7f3ff; border-left: 4px solid #2196F3; border-radius: 4px;">
                <i class="fas fa-info-circle"></i> 
                <strong>Instructions:</strong> Select advisers from organization applications to create their accounts. Login credentials will be automatically generated and sent via email.
            </div>
            
            <div style="margin-bottom: 15px;">
                <input type="text" id="bulkCreateSearch" placeholder="Search advisers..." class="search-input" style="width: 100%; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);">
            </div>
            
            <div id="bulkCreateLoadingIndicator" style="text-align: center; padding: 60px 40px; transition: opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);">
                <i class="fas fa-spinner fa-spin fa-3x" style="color: #002b5c;"></i>
                <p style="margin-top: 20px; color: #666; font-size: 16px;">Loading advisers from applications...</p>
            </div>
            
            <div id="bulkCreateContent" style="display:none; opacity: 0; transition: opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1), transform 0.4s cubic-bezier(0.4, 0, 0.2, 1); transform: translateY(10px);">
                <div style="margin-bottom: 15px; padding: 10px; background-color: #f8f9fa; border-radius: 5px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" id="selectAllBulkCreate" style="margin-right: 10px; transform: scale(1.2); cursor: pointer; transition: all 0.2s ease;">
                        <strong>Select All (<span id="totalAdviserCount">0</span> advisers)</strong>
                    </label>
                </div>
                
                <div id="advisersList" style="max-height: 400px; overflow-y: auto; border: 1px solid #ddd; border-radius: 5px;">
                    <!-- Populated by JavaScript -->
                </div>
                
                <div style="margin-top: 20px; padding: 15px; background-color: #fff3cd; border-left: 4px solid #ffc107; border-radius: 4px;">
                    <strong>Selected: <span id="selectedAdviserCount">0</span> advisers</strong>
                    <p style="margin: 5px 0 0 0; font-size: 14px; color: #666;">
                        Credentials will follow the format: <code>firstname.lastname</code> / <code>lastname.orgsync2025</code>
                    </p>
                </div>
            </div>
            
            <div id="bulkCreateError" style="display:none; opacity: 0; padding: 15px; background-color: #f8d7da; border-left: 4px solid #dc3545; border-radius: 4px; margin-top: 15px; transition: opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1);">
                <i class="fas fa-exclamation-triangle"></i> 
                <span id="bulkCreateErrorMessage">Error loading advisers</span>
            </div>
        </div>
        
        <div class="form-actions" style="padding: 15px 20px; border-top: 1px solid #ddd; background-color: #f8f9fa;">
            <button type="button" class="btn btn-secondary" onclick="closeBulkCreateAccountsModal()" style="transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);">Cancel</button>
            <button type="button" class="btn btn-success" onclick="processBulkCreateAccounts()" id="bulkCreateBtn" disabled style="transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);">
                <i class="fas fa-user-plus"></i> Create Selected Accounts
            </button>
        </div>
    </div>
</div>

<!-- Adviser Details Modal (Read-Only) -->
<div id="adviserDetailsModal" class="modal-overlay" style="display: none;">
    <div class="modal-container" style="max-width: 600px;">
        <div class="modal-header">
            <h3><i class="fas fa-user-circle"></i> Adviser Details</h3>
            <button class="modal-close" onclick="closeAdviserDetailsModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="modal-body" style="padding: 25px;">
            <div class="details-grid" style="display: grid; gap: 20px;">
                <div class="detail-item">
                    <label style="font-weight: 600; color: #666; font-size: 13px; display: block; margin-bottom: 5px;">Full Name</label>
                    <div id="adviserDetailName" style="font-size: 16px; color: #333;">—</div>
                </div>
                
                <div class="detail-item">
                    <label style="font-weight: 600; color: #666; font-size: 13px; display: block; margin-bottom: 5px;">Username</label>
                    <div id="adviserDetailUsername" style="font-size: 16px; color: #333; font-family: 'Courier New', monospace;">—</div>
                </div>
                
                <div class="detail-item">
                    <label style="font-weight: 600; color: #666; font-size: 13px; display: block; margin-bottom: 5px;">Email Address</label>
                    <div id="adviserDetailEmail" style="font-size: 16px; color: #333;">—</div>
                </div>
                
                <div class="detail-item">
                    <label style="font-weight: 600; color: #666; font-size: 13px; display: block; margin-bottom: 5px;">Organization</label>
                    <div id="adviserDetailOrganization" style="font-size: 16px; color: #333;">—</div>
                </div>
                
                <div class="detail-item">
                    <label style="font-weight: 600; color: #666; font-size: 13px; display: block; margin-bottom: 5px;">Department</label>
                    <div id="adviserDetailDepartment" style="font-size: 16px; color: #333;">—</div>
                </div>
                
                <div class="detail-item">
                    <label style="font-weight: 600; color: #666; font-size: 13px; display: block; margin-bottom: 5px;">Role</label>
                    <div id="adviserDetailRole" style="font-size: 16px; color: #333;">—</div>
                </div>
                
                <div class="detail-item">
                    <label style="font-weight: 600; color: #666; font-size: 13px; display: block; margin-bottom: 5px;">Account Status</label>
                    <div id="adviserDetailStatus">—</div>
                </div>
                
                <div class="detail-item">
                    <label style="font-weight: 600; color: #666; font-size: 13px; display: block; margin-bottom: 5px;">Last Login</label>
                    <div id="adviserDetailLastLogin" style="font-size: 16px; color: #333;">—</div>
                </div>
                
                <div class="detail-item">
                    <label style="font-weight: 600; color: #666; font-size: 13px; display: block; margin-bottom: 5px;">Account Created</label>
                    <div id="adviserDetailCreated" style="font-size: 16px; color: #333;">—</div>
                </div>
            </div>
            
            <div style="margin-top: 25px; padding: 15px; background-color: #f8f9fa; border-radius: 8px; border-left: 4px solid #17a2b8;">
                <i class="fas fa-info-circle" style="color: #17a2b8;"></i>
                <small style="color: #666; margin-left: 5px;">This is a read-only view. SAS Admin and Co-SAS Staff cannot modify adviser details.</small>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="button" class="btn btn-secondary" onclick="closeAdviserDetailsModal()">Close</button>
        </div>
    </div>
</div>

<!-- Organizations Section -->
<div id="organizations" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-building"></i> Student Organization Accounts</h3>
            <div class="header-actions">
                <button id="refreshOrgsBtn" class="btn btn-secondary">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>

        <!-- Organization Statistics -->
        <div class="stats-grid" id="orgStats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users text-primary"></i>
                </div>
                <div class="stat-content">
                    <h4 id="totalOrgsCount">0</h4>
                    <p>Total Organizations</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-check-circle text-success"></i>
                </div>
                <div class="stat-content">
                    <h4 id="activeOrgsCount">0</h4>
                    <p>Active Organizations</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock text-warning"></i>
                </div>
                <div class="stat-content">
                    <h4 id="pendingOrgsCount">0</h4>
                    <p>Pending Approval</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-ban text-danger"></i>
                </div>
                <div class="stat-content">
                    <h4 id="suspendedOrgsCount">0</h4>
                    <p>Suspended</p>
                </div>
            </div>
        </div>

        <!-- Search, Filter, and Sort Controls -->
        <div class="org-controls">
            <div class="search-group">
                <i class="fas fa-search search-icon"></i>
                <input type="text" id="orgSearch" placeholder="Search organizations..." class="search-input">
            </div>
            <div class="filter-group">
                <select id="orgStatusFilter" class="filter-select">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="pending">Pending</option>
                    <option value="suspended">Suspended</option>
                    <option value="inactive">Inactive</option>
                </select>
                <select id="orgTypeFilter" class="filter-select">
                    <option value="">All Types</option>
                    <option value="academic">Academic</option>
                    <option value="sports">Sports</option>
                    <option value="cultural">Cultural</option>
                    <option value="religious">Religious</option>
                </select>
                <select id="orgSortBy" class="filter-select">
                    <option value="">Sort By</option>
                    <option value="name-asc">Name (A-Z)</option>
                    <option value="name-desc">Name (Z-A)</option>
                    <option value="status-asc">Status (A-Z)</option>
                    <option value="status-desc">Status (Z-A)</option>
                    <option value="type-asc">Type (A-Z)</option>
                    <option value="type-desc">Type (Z-A)</option>
                    <option value="founded-asc">Founded (Oldest)</option>
                    <option value="founded-desc">Founded (Newest)</option>
                    <option value="members-asc">Members (Low-High)</option>
                    <option value="members-desc">Members (High-Low)</option>
                </select>
            </div>
        </div>

        <!-- Organizations Table -->
        <div class="table-container">
            <div class="table-header">
                <h4>Student Organizations</h4>
                <div class="bulk-actions" id="orgsBulkActions" style="display: none;">
                    <button class="btn btn-success" onclick="bulkApproveOrganizations()">
                        <i class="fas fa-check"></i> Approve Selected
                    </button>
                    <button class="btn btn-warning" onclick="bulkSuspendOrganizations()">
                        <i class="fas fa-ban"></i> Suspend Selected
                    </button>
                    <button class="btn btn-primary" onclick="bulkActivateOrganizations()">
                        <i class="fas fa-play"></i> Activate Selected
                    </button>
                    <button class="btn btn-secondary" onclick="exportOrganizations()">
                        <i class="fas fa-download"></i> Export Selected
                    </button>
                </div>
            </div>
            
            <div class="loading-spinner" id="orgsLoadingSpinner" style="display: none;">
                <i class="fas fa-spinner fa-spin"></i> Loading organizations...
            </div>

            <table class="data-table" id="organizationsTable">
                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" id="selectAllOrgs">
                        </th>
                        <th>Organization Name</th>
                        <th>Type</th>
                        <th>Abbreviation</th>
                        <th>President</th>
                        <th>Adviser</th>
                        <th>Department</th>
                        <th>Status</th>
                        <th>Members</th>
                        <th>Founded</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="organizationsTableBody">
                    <!-- Data will be populated by JavaScript -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Submitted Events Section (View Only for SAS Staff) -->
<div id="submitted-events" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-file-contract"></i> Submitted Events (View Only)</h3>
            <p style="color: #666; font-size: 13px; margin-top: 5px;">
                <i class="fas fa-info-circle"></i> Review all events submitted by student organizations. SAS Staff can view but does not approve events.
            </p>
        </div>
        
        <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
            <div class="filter-row" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #495057;">Organization</label>
                    <input type="text" id="submittedEventsOrgFilter" placeholder="Search by organization..." class="search-input" style="width: 100%;">
                </div>
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #495057;">Status</label>
                    <select id="submittedEventsStatusFilter" class="filter-select" style="width: 100%;">
                        <option value="">All Status</option>
                        <option value="pending">Pending Review</option>
                        <option value="adviser_approved">Adviser Approved</option>
                        <option value="approved">Fully Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 5px; color: #495057;">Event Date Range</label>
                    <input type="date" id="submittedEventsDateFrom" style="width: 100%;">
                </div>
                <div style="align-self: flex-end;">
                    <button onclick="filterSubmittedEvents()" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="data-table" id="submittedEventsTable">
                <thead>
                    <tr>
                        <th>Organization</th>
                        <th>Event Name</th>
                        <th>Event Type</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Current Stage</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="8" class="text-center">
                            <i class="fas fa-spinner fa-spin"></i> Loading submitted events...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Events Section -->
<div id="events" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 25px;">
            <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-calendar"></i> Event Management</h3>
        </div>
        
        <!-- Events Hub Embedded -->
        <div id="events-container">
            <div class="events-hub-embedded">
                <h2 style="font-size: 1.5rem; font-weight: 600; color: #333; margin-bottom: 20px;">
                    <i class="fas fa-calendar-alt" style="color: #667eea;"></i> Events Hub
                </h2>

                <!-- Filters Bar -->
                <div class="events-filters-bar" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); padding: 20px; border-radius: 12px; margin-bottom: 25px; border: 1px solid #dee2e6; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                    <div style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <label style="font-size: 13px; color: #495057; font-weight: 500;">College:</label>
                            <select id="eventsCollegeFilter" style="padding: 8px 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 14px; background: white; min-width: 150px;">
                                <option value="">All Colleges</option>
                            </select>
                        </div>

                        <div style="display: flex; align-items: center; gap: 8px;">
                            <label style="font-size: 13px; color: #495057; font-weight: 500;">Status:</label>
                            <select id="eventsStatusFilter" style="padding: 8px 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 14px; background: white; min-width: 130px;">
                                <option value="">All Status</option>
                                <option value="PENDING">Pending</option>
                                <option value="ONGOING">Ongoing</option>
                                <option value="COMPLETED">Completed</option>
                                <option value="CANCELLED">Cancelled</option>
                            </select>
                        </div>

                        <div style="display: flex; align-items: center; gap: 8px;">
                            <label style="font-size: 13px; color: #495057; font-weight: 500;">From:</label>
                            <input type="date" id="eventsDateFrom" style="padding: 8px 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 14px; background: white;">
                        </div>

                        <div style="display: flex; align-items: center; gap: 8px;">
                            <label style="font-size: 13px; color: #495057; font-weight: 500;">To:</label>
                            <input type="date" id="eventsDateTo" style="padding: 8px 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 14px; background: white;">
                        </div>

                        <div style="display: flex; align-items: center; gap: 6px;">
                            <input type="checkbox" id="eventsIgpOnly" style="width: 16px; height: 16px; cursor: pointer;">
                            <label for="eventsIgpOnly" style="font-size: 13px; color: #495057; cursor: pointer; margin: 0;">IGP Only</label>
                        </div>

                        <div style="display: flex; align-items: center; gap: 6px;">
                            <input type="checkbox" id="eventsSdgOnly" style="width: 16px; height: 16px; cursor: pointer;">
                            <label for="eventsSdgOnly" style="font-size: 13px; color: #495057; cursor: pointer; margin: 0;">SDG Only</label>
                        </div>

                        <div style="flex: 1; min-width: 200px;">
                            <input type="text" id="eventsSearchInput" placeholder="Search events..." style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 14px; background: white;">
                        </div>

                        <button onclick="refreshEventsHub()" class="btn btn-secondary btn-sm" style="padding: 8px 16px; border-radius: 6px;">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                    </div>
                </div>

                <!-- Events List Container -->
                <div id="eventsListContainer" style="background: white; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); overflow: hidden;">
                    <div style="text-align: center; padding: 60px 20px; color: #666;">
                        <i class="fas fa-spinner fa-spin fa-2x" style="color: #667eea;"></i>
                        <p style="margin-top: 15px;">Loading events...</p>
                    </div>
                </div>

                <!-- Event Details Modal -->
                <div id="eventDetailsModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center;">
                    <div style="background: white; border-radius: 12px; max-width: 700px; width: 90%; max-height: 90vh; overflow-y: auto; position: relative; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
                        <div style="position: sticky; top: 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px 25px; border-radius: 12px 12px 0 0;">
                            <button onclick="closeEventModal()" style="position: absolute; top: 15px; right: 20px; background: none; border: none; color: white; font-size: 24px; cursor: pointer; opacity: 0.8; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'">&times;</button>
                            <h3 id="eventModalTitle" style="margin: 0; font-size: 1.4rem; font-weight: 600;">Event Details</h3>
                        </div>
                        <div id="eventModalContent" style="padding: 25px;">
                            <div style="text-align: center; padding: 40px;">
                                <i class="fas fa-spinner fa-spin fa-2x" style="color: #667eea;"></i>
                                <p style="margin-top: 15px; color: #666;">Loading event details...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reports Section -->
<div id="reports" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 25px;">
            <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-chart-line"></i> Reports & Analytics</h3>
        </div>
        
        <!-- Analytics Content -->
        <div id="analytics-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading analytics...</p>
        </div>
    </div>
</div>

<!-- Requests Section -->
<div id="requests" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 25px;">
            <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-inbox"></i> Request Management</h3>
            <button onclick="loadSasRequests()" class="btn btn-primary">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
        
        <!-- Request Type Tabs -->
        <div class="request-tabs" style="display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap;">
            <button class="request-tab-btn active" data-type="events" onclick="switchRequestTab('events')" style="padding: 10px 20px; border: none; background: #1a365d; color: white; border-radius: 8px; cursor: pointer; font-weight: 600;">
                <i class="fas fa-calendar-alt"></i> Event Requests
            </button>
            <button class="request-tab-btn" data-type="documents" onclick="switchRequestTab('documents')" style="padding: 10px 20px; border: none; background: #e2e8f0; color: #4a5568; border-radius: 8px; cursor: pointer; font-weight: 600;">
                <i class="fas fa-file-alt"></i> Document Requests
            </button>
            <button class="request-tab-btn" data-type="other" onclick="switchRequestTab('other')" style="padding: 10px 20px; border: none; background: #e2e8f0; color: #4a5568; border-radius: 8px; cursor: pointer; font-weight: 600;">
                <i class="fas fa-question-circle"></i> Other Requests
            </button>
        </div>
        
        <!-- Request Statistics -->
        <div class="request-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 25px;">
            <div class="stat-card" style="background: linear-gradient(135deg, #fbbf24, #f59e0b); padding: 20px; border-radius: 12px; color: white;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="font-size: 28px; font-weight: 700;" id="pending-requests-count">0</div>
                        <div style="font-size: 14px; opacity: 0.9;">Pending Requests</div>
                    </div>
                    <i class="fas fa-clock" style="font-size: 32px; opacity: 0.5;"></i>
                </div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #059669); padding: 20px; border-radius: 12px; color: white;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="font-size: 28px; font-weight: 700;" id="approved-requests-count">0</div>
                        <div style="font-size: 14px; opacity: 0.9;">Approved Today</div>
                    </div>
                    <i class="fas fa-check-circle" style="font-size: 32px; opacity: 0.5;"></i>
                </div>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #ef4444, #dc2626); padding: 20px; border-radius: 12px; color: white;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="font-size: 28px; font-weight: 700;" id="rejected-requests-count">0</div>
                        <div style="font-size: 14px; opacity: 0.9;">Rejected</div>
                    </div>
                    <i class="fas fa-times-circle" style="font-size: 32px; opacity: 0.5;"></i>
                </div>
            </div>
        </div>
        
        <!-- Event Requests Tab Content -->
        <div id="events-requests-tab" class="request-tab-content">
            <div class="table-responsive" style="background: white; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden;">
                <table class="table table-hover" style="margin: 0;">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568;">Event Name</th>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568;">Organization</th>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568;">Type</th>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568;">Date</th>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568;">Status</th>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568; text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="sas-event-requests-table">
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px;">
                                <i class="fas fa-spinner fa-spin fa-2x" style="color: #667eea;"></i>
                                <p style="margin-top: 15px; color: #666;">Loading event requests...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Document Requests Tab Content -->
        <div id="documents-requests-tab" class="request-tab-content" style="display: none;">
            <div class="table-responsive" style="background: white; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden;">
                <table class="table table-hover" style="margin: 0;">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568;">Document Type</th>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568;">Organization</th>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568;">Requested By</th>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568;">Date</th>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568;">Status</th>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568; text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="sas-document-requests-table">
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #666;">
                                <i class="fas fa-file-alt fa-3x" style="color: #cbd5e0; margin-bottom: 15px;"></i>
                                <p>No document requests at this time</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Other Requests Tab Content -->
        <div id="other-requests-tab" class="request-tab-content" style="display: none;">
            <div class="table-responsive" style="background: white; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden;">
                <table class="table table-hover" style="margin: 0;">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568;">Request Type</th>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568;">Organization</th>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568;">Submitted By</th>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568;">Date</th>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568;">Status</th>
                            <th style="padding: 15px; font-weight: 600; color: #4a5568; text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="sas-other-requests-table">
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #666;">
                                <i class="fas fa-inbox fa-3x" style="color: #cbd5e0; margin-bottom: 15px;"></i>
                                <p>No other requests at this time</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- SAS Event Request Approval Modal -->
<div id="sasEventApprovalModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center;">
    <div style="background: white; border-radius: 12px; max-width: 700px; width: 95%; max-height: 90vh; overflow-y: auto; position: relative; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
        <div style="position: sticky; top: 0; background: linear-gradient(135deg, #1a365d 0%, #2d4a7c 100%); color: white; padding: 20px 25px; border-radius: 12px 12px 0 0;">
            <button onclick="closeSasEventModal()" style="position: absolute; top: 15px; right: 20px; background: none; border: none; color: white; font-size: 24px; cursor: pointer; opacity: 0.8;">&times;</button>
            <h3 id="sasEventModalTitle" style="margin: 0; font-size: 1.4rem; font-weight: 600;">Review Event Request</h3>
        </div>
        <div id="sasEventModalContent" style="padding: 25px;">
            <!-- Content loaded dynamically -->
        </div>
        <div style="padding: 20px 25px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px;">
            <button onclick="closeSasEventModal()" class="btn btn-secondary">
                <i class="fas fa-times"></i> Close
            </button>
            <button id="sasRejectBtn" onclick="rejectSasEventRequest()" class="btn btn-danger" style="display: none;">
                <i class="fas fa-times-circle"></i> Reject
            </button>
            <button id="sasApproveBtn" onclick="approveSasEventRequest()" class="btn btn-success" style="display: none;">
                <i class="fas fa-check-circle"></i> Approve
            </button>
        </div>
    </div>
</div>

<!-- Finance Section -->
<div id="finance" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 25px;">
            <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-dollar-sign"></i> Financial Management</h3>
        </div>
        <div id="finance-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading finance data...</p>
        </div>
    </div>
    
    <!-- Finance Report Details Modal -->
    <div id="financeReportModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center;">
        <div style="background: white; border-radius: 12px; max-width: 800px; width: 90%; max-height: 90vh; overflow-y: auto; position: relative; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
            <div style="position: sticky; top: 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px 25px; border-radius: 12px 12px 0 0;">
                <button onclick="closeFinanceModal()" style="position: absolute; top: 15px; right: 20px; background: none; border: none; color: white; font-size: 24px; cursor: pointer; opacity: 0.8; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'">&times;</button>
                <h3 id="financeModalTitle" style="margin: 0; font-size: 1.4rem; font-weight: 600;">Finance Report Details</h3>
            </div>
            <div id="financeModalContent" style="padding: 25px;">
                <div style="text-align: center; padding: 40px;">
                    <i class="fas fa-spinner fa-spin fa-2x" style="color: #667eea;"></i>
                    <p style="margin-top: 15px; color: #666;">Loading report details...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leaderboard Section -->
<div id="leaderboard" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div id="standalone-leaderboard-container">
            <p class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading leaderboard...</p>
        </div>
    </div>
</div>

<!-- Announcements Section -->
<div id="announcement" class="dashboard-content" style="display: none;">
    <div id="announcementSection" class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-bullhorn"></i> Announcement Management</h3>
            <div class="header-actions">
                <button id="createAnnouncementBtn" class="btn btn-success">
                    <i class="fas fa-plus"></i> Create Announcement
                </button>
                <button id="refreshAnnouncementsBtn" class="btn btn-secondary">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>

        <!-- Announcement Statistics -->
        <div class="announcement-stats" style="display: flex; gap: 20px; margin-bottom: 20px; flex-wrap: wrap;">
            <div class="stat-item" style="background: white; padding: 15px 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 15px; min-width: 200px;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #6c757d, #5a6268); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-number" id="draftAnnouncementsCount" style="font-size: 24px; font-weight: bold; color: #333; display: block;">0</span>
                    <span class="stat-label" style="font-size: 12px; color: #666;">Drafts & Scheduled</span>
                </div>
            </div>
            <div class="stat-item" style="background: white; padding: 15px 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 15px; min-width: 200px;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #007bff, #0056b3); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-number" id="totalAnnouncementsCount" style="font-size: 24px; font-weight: bold; color: #333; display: block;">0</span>
                    <span class="stat-label" style="font-size: 12px; color: #666;">Total Announcements</span>
                </div>
            </div>
            <div class="stat-item" style="background: white; padding: 15px 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 15px; min-width: 200px;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #dc3545, #c82333); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-number" id="emergencyAnnouncementsCount" style="font-size: 24px; font-weight: bold; color: #333; display: block;">0</span>
                    <span class="stat-label" style="font-size: 12px; color: #666;">Emergency</span>
                </div>
            </div>
            <div class="stat-item" id="archivedStatItem" onclick="switchAnnouncementTab('archived')" style="background: white; padding: 15px 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 15px; min-width: 200px; cursor: pointer; transition: all 0.3s ease;">
                <div class="stat-icon" style="background: linear-gradient(135deg, #6c757d, #495057); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 20px;">
                    <i class="fas fa-archive"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-number" id="archivedAnnouncementsCount" style="font-size: 24px; font-weight: bold; color: #333; display: block;">0</span>
                    <span class="stat-label" style="font-size: 12px; color: #666;">Archived</span>
                </div>
            </div>
        </div>

        <!-- Announcement Tabs -->
        <div class="announcement-tabs" style="display: flex; gap: 0; margin-bottom: 20px; border-bottom: 2px solid #dee2e6;">
            <button id="activeAnnouncementsTab" class="announcement-tab active" onclick="switchAnnouncementTab('active')" style="padding: 12px 25px; border: none; background: #007bff; color: white; font-weight: 500; cursor: pointer; border-radius: 8px 8px 0 0; transition: all 0.3s ease;">
                <i class="fas fa-bullhorn"></i> Active Announcements
            </button>
            <button id="archivedAnnouncementsTab" class="announcement-tab" onclick="switchAnnouncementTab('archived')" style="padding: 12px 25px; border: none; background: #e9ecef; color: #495057; font-weight: 500; cursor: pointer; border-radius: 8px 8px 0 0; transition: all 0.3s ease;">
                <i class="fas fa-archive"></i> Archived Announcements
            </button>
        </div>

        <!-- Announcement Filters -->
        <div class="announcement-filters" style="display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap; align-items: center; background: #f8f9fa; padding: 15px; border-radius: 8px;">
            <div class="filter-group" style="display: flex; align-items: center; gap: 8px;">
                <label for="announcementStatusFilter" style="font-weight: 500; color: #555;">Status:</label>
                <select id="announcementStatusFilter" class="filter-select" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; min-width: 120px;">
                    <option value="">All</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
            <div class="filter-group" style="display: flex; align-items: center; gap: 8px;">
                <label for="announcementTypeFilter" style="font-weight: 500; color: #555;">Type:</label>
                <select id="announcementTypeFilter" class="filter-select" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; min-width: 120px;">
                    <option value="">All</option>
                    <option value="1">Emergency</option>
                    <option value="0">Normal</option>
                </select>
            </div>
            <div class="filter-group" style="display: flex; align-items: center; gap: 8px;">
                <label for="announcementAudienceFilter" style="font-weight: 500; color: #555;">Audience:</label>
                <select id="announcementAudienceFilter" class="filter-select" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; min-width: 140px;">
                    <option value="">All</option>
                    <option value="all">All Users</option>
                    <option value="students">Students</option>
                    <option value="organizations">Organizations</option>
                    <option value="sas_staff">SAS Staff</option>
                </select>
            </div>
            <button id="resetAnnouncementFilters" class="btn btn-secondary" style="padding: 8px 15px;">
                <i class="fas fa-undo"></i> Reset
            </button>
        </div>

        <!-- Active Announcements Table -->
        <div id="activeAnnouncementsContainer">
            <div class="table-container">
                <table class="data-table" id="announcementsTable" style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="width: 250px;">Title</th>
                            <th style="width: 450px;">Message</th>
                            <th style="width: 200px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="3" class="text-center">
                                <i class="fas fa-spinner fa-spin"></i> Loading announcements...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Archived Announcements Container -->
        <div id="archivedAnnouncementsContainer" style="display: none;">
            <div class="table-container">
                <table class="data-table" id="archivedAnnouncementsTable" style="width: 100%;">
                    <thead>
                        <tr>
                            <th style="width: 250px;">Title</th>
                            <th style="width: 450px;">Message</th>
                            <th style="width: 200px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="3" class="text-center">
                                <i class="fas fa-spinner fa-spin"></i> Loading archived announcements...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Create Announcement Modal -->
<div id="createAnnouncementModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center;">
    <div class="modal-content" style="background: white; border-radius: 12px; max-width: 700px; width: 90%; max-height: 90vh; overflow-y: auto; position: relative; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
        <div class="modal-header" style="position: sticky; top: 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px 25px; border-radius: 12px 12px 0 0;">
            <h3 style="margin: 0; font-size: 1.4rem; font-weight: 600;"><i class="fas fa-bullhorn"></i> Create New Announcement</h3>
            <button onclick="closeAnnouncementModal()" style="position: absolute; top: 15px; right: 20px; background: none; border: none; color: white; font-size: 24px; cursor: pointer;">&times;</button>
        </div>
        <div class="modal-body" style="padding: 25px;">
            <form id="createAnnouncementForm" enctype="multipart/form-data">
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="announcementTitle" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Title *</label>
                    <input type="text" id="announcementTitle" name="title" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;" placeholder="Enter announcement title">
                </div>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="announcementMessage" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Message *</label>
                    <textarea id="announcementMessage" name="message" rows="6" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; resize: vertical;" placeholder="Enter announcement message"></textarea>
                </div>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="announcementAttachment" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">
                        <i class="fas fa-paperclip"></i> Publication Materials (Optional)
                    </label>
                    <div style="border: 2px dashed #ddd; border-radius: 8px; padding: 20px; text-align: center; background: #fafafa;">
                        <input type="file" id="announcementAttachment" name="attachment" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif" style="display: none;">
                        <label for="announcementAttachment" style="cursor: pointer; display: block;">
                            <i class="fas fa-cloud-upload-alt" style="font-size: 32px; color: #667eea; margin-bottom: 10px;"></i>
                            <p style="margin: 0; color: #666;">Click to upload or drag and drop</p>
                            <small style="color: #999;">PDF, DOC, DOCX, JPG, PNG, GIF (Max: 20MB)</small>
                        </label>
                        <div id="attachmentPreview" style="margin-top: 10px; display: none;">
                            <span id="attachmentFileName" style="color: #333; font-weight: 500;"></span>
                            <button type="button" onclick="removeAttachment()" style="background: #dc3545; color: white; border: none; border-radius: 4px; padding: 2px 8px; margin-left: 10px; cursor: pointer;">
                                <i class="fas fa-times"></i> Remove
                            </button>
                        </div>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Emergency Status</label>
                    <div style="display: flex; gap: 20px; padding: 12px; background: #f8f9fa; border-radius: 8px;">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="radio" name="is_emergency" value="0" checked style="width: 18px; height: 18px;">
                            <span style="color: #28a745; font-weight: 500;"><i class="fas fa-info-circle"></i> Normal Announcement</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="radio" name="is_emergency" value="1" style="width: 18px; height: 18px;">
                            <span style="color: #dc3545; font-weight: 500;"><i class="fas fa-exclamation-triangle"></i> Emergency</span>
                        </label>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="announcementExpiry" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Expiry Date (Optional)</label>
                    <input type="datetime-local" id="announcementExpiry" name="expiry_date" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;">
                </div>
                <div class="form-actions" style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 15px; border-top: 1px solid #eee;">
                    <button type="button" onclick="closeAnnouncementModal()" class="btn btn-secondary" style="padding: 12px 25px;">Cancel</button>
                    <button type="submit" class="btn btn-success" style="padding: 12px 25px;"><i class="fas fa-paper-plane"></i> Publish Announcement</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// File attachment preview
document.getElementById('announcementAttachment').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Check file size (20MB limit)
        if (file.size > 20 * 1024 * 1024) {
            alert('File size exceeds 20MB limit. Please choose a smaller file.');
            this.value = '';
            return;
        }
        document.getElementById('attachmentFileName').textContent = file.name;
        document.getElementById('attachmentPreview').style.display = 'block';
    }
});

function removeAttachment() {
    document.getElementById('announcementAttachment').value = '';
    document.getElementById('attachmentPreview').style.display = 'none';
    document.getElementById('attachmentFileName').textContent = '';
}
</script>

<!-- View Announcement Modal -->
<div id="viewAnnouncementModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center;">
    <div class="modal-content" style="background: white; border-radius: 12px; max-width: 700px; width: 90%; max-height: 90vh; overflow-y: auto; position: relative; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
        <div class="modal-header" style="position: sticky; top: 0; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px 25px; border-radius: 12px 12px 0 0;">
            <h3 id="viewAnnouncementTitle" style="margin: 0; font-size: 1.4rem; font-weight: 600;">Announcement Details</h3>
            <button onclick="closeViewAnnouncementModal()" style="position: absolute; top: 15px; right: 20px; background: none; border: none; color: white; font-size: 24px; cursor: pointer;">&times;</button>
        </div>
        <div id="viewAnnouncementContent" class="modal-body" style="padding: 25px;">
            <p class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</p>
        </div>
    </div>
</div>

<!-- Edit Announcement Modal -->
<div id="editAnnouncementModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center;">
    <div class="modal-content" style="background: white; border-radius: 12px; max-width: 700px; width: 90%; max-height: 90vh; overflow-y: auto; position: relative; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
        <div class="modal-header" style="position: sticky; top: 0; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 20px 25px; border-radius: 12px 12px 0 0;">
            <h3 style="margin: 0; font-size: 1.4rem; font-weight: 600;"><i class="fas fa-edit"></i> Edit Announcement</h3>
            <button onclick="closeEditAnnouncementModal()" style="position: absolute; top: 15px; right: 20px; background: none; border: none; color: white; font-size: 24px; cursor: pointer;">&times;</button>
        </div>
        <div class="modal-body" style="padding: 25px;">
            <form id="editAnnouncementForm">
                <input type="hidden" id="editAnnouncementId">
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="editAnnouncementTitle" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Title *</label>
                    <input type="text" id="editAnnouncementTitle" name="title" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;">
                </div>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="editAnnouncementMessage" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Message *</label>
                    <textarea id="editAnnouncementMessage" name="message" rows="6" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; resize: vertical;"></textarea>
                </div>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Emergency Status</label>
                    <div style="display: flex; gap: 20px; padding: 12px; background: #f8f9fa; border-radius: 8px;">
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="radio" name="edit_is_emergency" value="0" checked style="width: 18px; height: 18px;">
                            <span style="color: #28a745; font-weight: 500;"><i class="fas fa-info-circle"></i> Normal Announcement</span>
                        </label>
                        <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="radio" name="edit_is_emergency" value="1" style="width: 18px; height: 18px;">
                            <span style="color: #dc3545; font-weight: 500;"><i class="fas fa-exclamation-triangle"></i> Emergency</span>
                        </label>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="editAnnouncementExpiry" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333;">Expiry Date (Auto-archive after this date)</label>
                    <input type="datetime-local" id="editAnnouncementExpiry" name="expires_at" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;">
                    <small style="color: #666; display: block; margin-top: 5px;"><i class="fas fa-info-circle"></i> Announcement will automatically be archived after the expiry date.</small>
                </div>
                <div class="form-actions" style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 15px; border-top: 1px solid #eee;">
                    <button type="button" onclick="closeEditAnnouncementModal()" class="btn btn-secondary" style="padding: 12px 25px;">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="padding: 12px 25px;"><i class="fas fa-save"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Calendar Section -->
<div id="calendar" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e0e0e0; padding-bottom: 15px; margin-bottom: 20px;">
            <h3 style="margin: 0; font-size: 24px; font-weight: 600;"><i class="fas fa-calendar-alt"></i> Calendar</h3>
            <button onclick="openSasMeetingModal()" class="btn btn-primary" style="display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-plus"></i> Create Meeting
            </button>
        </div>
        <div id="calendar-container">
            <p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading calendar...</p>
        </div>
    </div>
</div>

<!-- Create/Edit SAS Meeting Modal -->
<div id="sasMeetingModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; justify-content: center; align-items: center;" onclick="if(event.target === this) closeSasMeetingModal()">
    <div onclick="event.stopPropagation()" style="background: white; border-radius: 16px; max-width: 550px; width: 95%; max-height: 90vh; overflow-y: auto; position: relative; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="position: sticky; top: 0; background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white; padding: 20px 25px; border-radius: 16px 16px 0 0; z-index: 1;">
            <button onclick="event.stopPropagation(); closeSasMeetingModal()" style="position: absolute; top: 15px; right: 20px; background: none; border: none; color: white; font-size: 24px; cursor: pointer; opacity: 0.8;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'">&times;</button>
            <h3 id="sasMeetingModalTitle" style="margin: 0; font-size: 1.3rem; font-weight: 600;"><i class="fas fa-calendar-plus"></i> Create New Meeting</h3>
        </div>
        <form id="sasMeetingForm" onsubmit="saveSasMeeting(event)" style="padding: 25px;">
            <input type="hidden" id="sasMeetingId" value="">
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">
                    <i class="fas fa-heading" style="color: #dc3545;"></i> Meeting Title <span style="color: #dc3545;">*</span>
                </label>
                <input type="text" id="sasMeetingTitle" required placeholder="Enter meeting title..." 
                    style="width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: border-color 0.2s;"
                    onfocus="this.style.borderColor='#dc3545'" onblur="this.style.borderColor='#e0e0e0'">
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">
                        <i class="fas fa-calendar" style="color: #dc3545;"></i> Date <span style="color: #dc3545;">*</span>
                    </label>
                    <input type="date" id="sasMeetingDate" required
                        style="width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">
                        <i class="fas fa-clock" style="color: #dc3545;"></i> Start Time <span style="color: #dc3545;">*</span>
                    </label>
                    <input type="time" id="sasMeetingStartTime" required
                        style="width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px;">
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">
                        <i class="fas fa-clock" style="color: #dc3545;"></i> End Time <span style="color: #dc3545;">*</span>
                    </label>
                    <input type="time" id="sasMeetingEndTime" required
                        style="width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">
                        <i class="fas fa-map-marker-alt" style="color: #dc3545;"></i> Location
                    </label>
                    <input type="text" id="sasMeetingLocation" placeholder="e.g., SAS Office, Room 101"
                        style="width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px;">
                </div>
            </div>
            
            <div style="margin-bottom: 25px;">
                <label style="display: block; font-weight: 600; color: #333; margin-bottom: 8px;">
                    <i class="fas fa-sticky-note" style="color: #dc3545;"></i> Notes / Description
                </label>
                <textarea id="sasMeetingDescription" rows="4" placeholder="Add any additional notes or agenda items..."
                    style="width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; resize: vertical;"></textarea>
            </div>
            
            <div style="display: flex; gap: 12px; justify-content: flex-end; padding-top: 15px; border-top: 1px solid #e0e0e0;">
                <button type="button" onclick="closeSasMeetingModal()" class="btn btn-secondary" style="padding: 12px 25px;">
                    Cancel
                </button>
                <button type="submit" class="btn btn-danger" style="padding: 12px 25px; background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);">
                    <i class="fas fa-save"></i> <span id="sasMeetingSaveBtn">Save Meeting</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Co-SAS Management Section -->
<div id="co-sas-management" class="dashboard-content" style="display: none;">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-users-cog"></i> Co-SAS Staff Management</h3>
            <div class="header-actions">
                <button onclick="loadCoSASStaff()" class="btn btn-secondary">
                    <i class="fas fa-sync-alt"></i> Load Data
                </button>
                <?php
                    $isSasAdmin = false;
                    if (auth()->check()) {
                        $u = auth()->user();
                        $uname = strtolower($u->username ?? '');
                        $urole = strtolower($u->user_role ?? $u->role ?? '');
                        $isSasAdmin = in_array($uname, ['sas_admin'])
                            || in_array($urole, ['sas_admin', 'sas'])
                            || (strpos($uname, 'sas') !== false && strpos($uname, 'admin') !== false);
                    } else {
                        // Fallback to session values for SAS Admins authenticated via secure credentials
                        $s_uname = strtolower(session('username', ''));
                        $s_role = strtolower(session('user_role', ''));
                        $isSasAdmin = in_array($s_uname, ['sas_admin'])
                            || in_array($s_role, ['sas_admin', 'sas'])
                            || (strpos($s_uname, 'sas') !== false && strpos($s_uname, 'admin') !== false);
                    }
                ?>
                <?php if($isSasAdmin): ?>
                <button onclick="openCoSASModal()" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Co-SAS Staff
                </button>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="organizations-container">
            <div class="table-container">
                <table class="organizations-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="5" class="text-center">Loading Co-SAS staff...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- College Dean Invitation Modal -->
<div id="collegeDeanInvitationModal" class="modal" style="display:none;">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h3><i class="fas fa-envelope"></i> Send College Dean Invitation</h3>
            <span class="close" onclick="closeInvitationModal()">&times;</span>
        </div>
        <div class="modal-body">
            <form id="collegeDeanInvitationForm">
                <div class="form-group">
                    <label for="invite_college">Select College <span class="required">*</span></label>
                    <select id="invite_college" name="college" required style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6e9ef;" onchange="handleCollegeSelection()">
                        <option value="">-- Select College --</option>
                        <option value="College of Education">College of Education</option>
                        <option value="College of Management and Entrepreneurship">College of Management and Entrepreneurship</option>
                        <option value="College of Arts and Sciences">College of Arts and Sciences</option>
                        <option value="College of Technology">College of Technology</option>
                        <option value="College of Computer, Information and Communications Technology">College of Computer, Information and Communications Technology</option>
                        <option value="College of Engineering">College of Engineering</option>
                    </select>
                </div>

                <!-- Email field - shown after college selection -->
                <div id="emailSection" class="form-group" style="margin-top:20px;display:none;">
                    <label for="dean_email">College Dean Email Address <span class="required">*</span></label>
                    <input type="email" id="dean_email" name="dean_email" 
                           style="width:100%;padding:10px;border-radius:8px;border:1px solid #e6e9ef;"
                           placeholder="Enter college dean's email address">
                    <small style="color:#6c757d;font-size:12px;">The invitation link will be sent to this email address</small>
                </div>

                <!-- Invitation Link Preview - shown after college selection -->
                <div id="linkPreviewSection" class="form-group" style="margin-top:20px;display:none;">
                    <div style="background:#f8f9fa;padding:15px;border-radius:8px;border:1px solid #e9ecef;">
                        <p style="margin:0 0 10px;font-weight:600;color:#002b5c;">Invitation Link Preview:</p>
                        <div style="background:white;padding:12px;border-radius:6px;font-family:monospace;font-size:12px;word-break:break-all;" id="invitationLinkPreview">
                            Link will be generated after you select a college...
                        </div>
                    </div>
                </div>

                <div class="modal-actions" style="margin-top:25px;display:flex;gap:10px;justify-content:flex-end;">
                    <button type="button" class="btn btn-secondary" onclick="closeInvitationModal()">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="button" id="copyLinkBtn" class="btn btn-primary" onclick="copyInvitationLink()" style="display:none;">
                        <i class="fas fa-copy"></i> Copy Link
                    </button>
                    <button type="submit" id="sendInvitationBtn" class="btn btn-success" style="display:none;">
                        <i class="fas fa-paper-plane"></i> Send Invitation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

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

/* Custom Scrollbar */
::-webkit-scrollbar {
    width: 10px;
    height: 10px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #007bff, #0056b3);
    border-radius: 10px;
    transition: all 0.3s ease;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #0056b3, #004085);
    box-shadow: 0 0 10px rgba(0, 123, 255, 0.5);
}

/* Smooth scroll behavior */
* {
    scroll-behavior: smooth;
}

/* Content placeholder styling */
.content-placeholder {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 40px;
    margin: 20px 0;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.content-placeholder p {
    color: #555;
    font-size: 16px;
    margin: 20px 0;
}

.content-placeholder ul {
    text-align: left;
    max-width: 500px;
    margin: 20px auto;
    color: #666;
}

.content-placeholder ul li {
    margin: 8px 0;
    padding-left: 5px;
}

/* Organization Management Styling */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.stat-card:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
}

.stat-icon {
    font-size: 2.5rem;
}

.stat-content h4 {
    font-size: 2rem;
    font-weight: bold;
    margin: 0;
    color: #333;
}

.stat-content p {
    margin: 0;
    color: #666;
    font-size: 0.9rem;
}

.org-controls {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    flex-wrap: wrap;
}

.search-group {
    display: flex;
    align-items: center;
    position: relative;
    flex: 1;
    max-width: 400px;
}

.search-group .search-icon {
    position: absolute;
    left: 12px;
    color: #999;
    pointer-events: none;
    z-index: 1;
}

.search-input {
    flex: 1;
    padding: 10px 15px 10px 38px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.search-input:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}

.search-input:focus + .search-icon,
.search-group:focus-within .search-icon {
    color: #007bff;
}

.filter-group {
    display: flex;
    gap: 10px;
}

.filter-select {
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    background: white;
    min-width: 120px;
    transition: all 0.3s ease;
    cursor: pointer;
}

.filter-select:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}

.table-container {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    overflow-x: auto;
    animation: slideInUp 0.5s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 15px;
}

.table-header h4 {
    margin: 0;
    color: #333;
    font-size: 1.2rem;
}

.bulk-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

.data-table th,
.data-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

.data-table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #333;
    position: sticky;
    top: 0;
    z-index: 1;
}

.data-table tbody tr {
    transition: all 0.2s ease;
}

.data-table tbody tr:hover {
    background-color: #f0f8ff;
    transform: scale(1.01);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.org-info strong {
    color: #333;
    font-size: 0.95rem;
}

.org-info small {
    color: #666;
    font-size: 0.8rem;
}

.status-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.status-active {
    background: #d4edda;
    color: #155724;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-suspended {
    background: #f8d7da;
    color: #721c24;
}

.status-inactive {
    background: #e2e3e5;
    color: #495057;
}

.badge {
    padding: 4px 8px;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 500;
    transition: all 0.3s ease;
    display: inline-block;
}

.badge-secondary {
    background: #6c757d;
    color: white;
}

.actions {
    white-space: nowrap;
}

.btn {
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.85rem;
    margin-right: 5px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-flex;
    align-items: center;
    gap: 5px;
    position: relative;
    overflow: hidden;
}

.btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.btn:hover::before {
    width: 300px;
    height: 300px;
}

.btn:active {
    transform: scale(0.95);
}

.btn-sm {
    padding: 4px 8px;
    font-size: 0.8rem;
}

.btn-primary {
    background: #007bff;
    color: white;
}

.btn-primary:hover {
    background: #0056b3;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 86, 179, 0.4);
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-success:hover {
    background: #1e7e34;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.4);
}

.btn-warning {
    background: #ffc107;
    color: #212529;
}

.btn-warning:hover {
    background: #e0a800;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(255, 193, 7, 0.4);
}

.btn-danger {
    background: #dc3545;
    color: white;
}

.btn-danger:hover {
    background: #c82333;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
}

.btn-info {
    background: #17a2b8;
    color: white;
}

.btn-info:hover {
    background: #138496;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(23, 162, 184, 0.4);
}

.btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #545b62;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.4);
}

.loading-spinner {
    text-align: center;
    padding: 40px;
    color: #666;
    font-size: 1.1rem;
    animation: fadeIn 0.3s ease-in-out;
}

.loading-spinner i {
    margin-right: 10px;
    font-size: 1.5rem;
    color: #007bff;
    animation: pulse 1.5s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.6;
        transform: scale(1.1);
    }
}

.text-center {
    text-align: center;
}

.text-primary {
    color: #007bff !important;
}

.text-success {
    color: #28a745 !important;
}

.text-warning {
    color: #ffc107 !important;
}

.text-danger {
    color: #dc3545 !important;
}

/* Modal Styling */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(4px);
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    animation: fadeIn 0.3s ease-in-out;
}

.modal-container {
    background: white;
    border-radius: 15px;
    width: 100%;
    max-width: 600px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    animation: modalSlideIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-50px) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.modal-header {
    padding: 25px 30px 20px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    color: #333;
    font-size: 1.4rem;
    font-weight: 600;
}

.modal-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    color: #666;
    cursor: pointer;
    padding: 5px;
    border-radius: 50%;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.modal-close:hover {
    background: #f5f5f5;
    color: #333;
    transform: rotate(90deg) scale(1.1);
}

.modal-form {
    padding: 30px;
}

.form-group {
    margin-bottom: 25px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    font-size: 0.95rem;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e1e5e9;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.2s, box-shadow 0.2s;
    background: white;
    box-sizing: border-box;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}

.role-display {
    padding: 12px 15px;
    border: 2px solid #e1e5e9;
    border-radius: 8px;
    background: #f8f9fa;
    color: #495057;
    font-size: 1rem;
    font-weight: 500;
    display: flex;
    align-items: center;
}

.password-input-group {
    display: flex;
    gap: 8px;
}

.password-input-group input {
    flex: 1;
}

.password-toggle-btn,
.generate-password-btn {
    padding: 12px 15px;
    border: 2px solid #e1e5e9;
    border-radius: 8px;
    background: white;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.9rem;
    white-space: nowrap;
}

.password-toggle-btn:hover,
.generate-password-btn:hover {
    border-color: #007bff;
    color: #007bff;
}

.form-hint {
    display: block;
    color: #666;
    font-size: 0.85rem;
    margin-top: 5px;
    font-style: italic;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    font-weight: 500;
}

.checkbox-label input[type="checkbox"] {
    width: auto;
    margin: 0;
    cursor: pointer;
    transition: all 0.2s ease;
}

.checkbox-label input[type="checkbox"]:hover {
    transform: scale(1.15);
}

.form-actions {
    padding-top: 20px;
    border-top: 1px solid #eee;
    display: flex;
    gap: 15px;
    justify-content: flex-end;
}

.form-actions .btn {
    padding: 12px 25px;
    font-size: 1rem;
}

@media (max-width: 768px) {
    .modal-container {
        margin: 10px;
        max-height: 95vh;
    }
    
    .modal-form {
        padding: 20px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .password-input-group {
        flex-direction: column;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .org-controls {
        flex-direction: column;
        align-items: stretch;
    }
    
    .search-group {
        max-width: none;
    }
    
    .filter-group {
        justify-content: stretch;
    }
    
    .filter-select {
        flex: 1;
    }
    
    .table-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .bulk-actions {
        justify-content: center;
    }
}

body {
    background: url("<?php echo e(asset('images/CTU_BG.jpg')); ?>") no-repeat center center fixed;
    background-size: cover;
    background-color: var(--bg);
    color: #333;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    margin: 0;
    padding: 0;
}

/* Header */
.main-header {
    background: linear-gradient(90deg, #002b5c, #1177bb);
    color: #fff;
    padding: 15px 20px;
    margin: -20px -20px 20px -20px;
    border-radius: 0 0 10px 10px;
}

.topbar {
    position: sticky;
    top: 0;
    background: rgba(0, 43, 92, 0.98);
    backdrop-filter: blur(10px);
    padding: 10px;
    z-index: 1001;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.header-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.header-logo {
    height: 44px;
    width: auto;
}

.header-text h1 {
    font-size: 18px;
    font-weight: 700;
    margin: 0;
}

.header-text p {
    font-size: 13px;
    opacity: 0.9;
    margin: 0;
}

.header-clock {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    color: rgba(255,255,255,0.95);
}

#admin-clock {
    font-weight: 700;
    font-size: 16px;
}

#admin-date {
    font-size: 12px;
    opacity: 0.95;
}

.logout-btn {
    background: transparent;
    color: #fff;
    border: none;
    padding: 8px;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.15s, transform 0.12s;
}

.logout-btn:hover {
    background: rgba(255,255,255,0.08);
    transform: scale(1.03);
}

/* Sidebar - Fixed/Sticky with Toggle - Force Visibility */
.sidebar {
    position: fixed !important;
    top: 80px !important;
    left: 0 !important;
    height: calc(100vh - 80px) !important;
    width: 250px !important;
    background: rgba(0, 43, 92, 0.95) !important;
    backdrop-filter: blur(10px) !important;
    box-shadow: 2px 0 10px rgba(0,0,0,0.2) !important;
    z-index: 1000 !important;
    transition: transform 0.3s ease !important;
    overflow-y: auto !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
}

.sidebar.collapsed {
    width: 60px !important;
    transform: translateX(0) !important;
}

/* Ensure sidebar is visible by default */
.sidebar:not(.collapsed) {
    transform: translateX(0) !important;
}

.sidebar .topbar {
    position: sticky !important;
    top: 0 !important;
    background: #002b5c !important;
    padding: 15px 20px !important;
    z-index: 1001 !important;
    border-bottom: 1px solid rgba(255,255,255,0.1) !important;
    display: block !important;
}

.menu-toggle {
    background: none;
    border: none;
    color: #fff;
    cursor: pointer;
    padding: 8px;
    border-radius: 4px;
    transition: background 0.2s;
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    justify-content: flex-start;
}

.menu-toggle:hover {
    background: rgba(255,255,255,0.1);
}

.menu-label {
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 1px;
    transition: opacity 0.3s ease;
}

.menu-icon {
    font-size: 16px;
}

.sidebar.collapsed .menu-label {
    display: none !important;
}

.sidebar.collapsed .menu-toggle {
    justify-content: center !important;
    padding: 15px 8px !important;
}

.sidebar .menu {
    list-style: none !important;
    padding: 20px 0 !important;
    margin: 0 !important;
    display: block !important;
}

.sidebar .menu li {
    margin: 0 !important;
    display: block !important;
}

.sidebar .menu li a {
    display: flex !important;
    align-items: center !important;
    padding: 15px 20px !important;
    color: rgba(255,255,255,0.8) !important;
    text-decoration: none !important;
    transition: all 0.2s !important;
    border-left: 3px solid transparent !important;
    white-space: nowrap !important;
}

.sidebar .menu li a:hover,
.sidebar .menu li a.active {
    background: rgba(255,255,255,0.1);
    color: #fff;
    border-left-color: #1177bb;
}

.sidebar .menu li a i {
    width: 20px;
    margin-right: 15px;
    font-size: 16px;
    text-align: center;
    flex-shrink: 0;
}

.sidebar .menu li a span {
    font-weight: 500;
    font-size: 14px;
    opacity: 1;
    transition: opacity 0.3s ease;
}

.sidebar.collapsed .menu li a span {
    display: none !important;
}

.sidebar.collapsed .menu li a {
    justify-content: center !important;
    padding: 15px 8px !important;
    border-left: none !important;
}

.sidebar.collapsed .menu li a i {
    margin-right: 0 !important;
}

/* Dashboard Stats */
.dashboard-stats {
    display: grid;
    margin: 100px 20px 20px 270px;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.stat-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 20px;
    width: 300px;
    border-radius: 10px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.15);
    border: 1px solid rgba(255, 255, 255, 0.2);
    display: flex;
    margin-left: auto;
    margin-right: auto;
    align-items: center;
    gap: 50px;
    transition: transform 0.2s, box-shadow 0.2s;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}

.stat-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--accent), #1488cc);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-icon i {
    font-size: 20px;
    color: #fff;
}

.stat-content h3 {
    font-size: 1.8rem;
    color: #002b5c;
    margin: 0;
    font-weight: 700;
}

.stat-content p {
    color: #666;
    margin: 5px 0 0 0;
    font-weight: 500;
    font-size: 13px;
}

/* SAS Actions */
.sas-actions {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 30px;
    border-radius: 12px;
    margin: 20px 20px 20px 270px;
    box-shadow: 0 4px 20px rgba(3,10,24,0.15);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.sas-actions h3 {
    margin: 0 0 20px 0;
    color: #002b5c;
    font-size: 18px;
}

.action-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.action-btn {
    background: #fff;
    border: 2px solid #e9ecef;
    padding: 20px;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    text-align: center;
}

.action-btn:hover {
    border-color: var(--accent);
    background: #f8f9fa;
    transform: translateY(-1px);
}

.action-btn i {
    font-size: 24px;
    color: var(--accent);
}

.action-btn span {
    font-weight: 500;
    color: #333;
}

/* Empty Dashboard State */
.empty-dashboard {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 60vh;
    margin: 20px 20px 20px 270px;
}

.empty-state {
    text-align: center;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 60px 40px;
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    max-width: 500px;
    width: 100%;
}

.empty-icon {
    font-size: 4rem;
    color: #1e40af;
    margin-bottom: 20px;
    opacity: 0.8;
}

.empty-state h3 {
    color: #1e40af;
    font-size: 2rem;
    font-weight: 600;
    margin: 0 0 15px 0;
}

.empty-state p {
    color: #666;
    font-size: 1.1rem;
    margin: 0;
    line-height: 1.5;
}

/* Dashboard Widgets (kept for compatibility) */
.dashboard-widgets {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 20px;
    margin: 20px 20px 20px 270px;
}

.widget {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.widget .section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f8f9fa;
}

.widget .section-header h3 {
    margin: 0;
    color: #002b5c;
    font-size: 16px;
    font-weight: 600;
}

/* Activity List Styles */
.activity-list {
    max-height: 300px;
    overflow-y: auto;
}

.activity-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid #f1f3f5;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
    flex-shrink: 0;
}

.activity-content p {
    margin: 0 0 5px 0;
    color: #333;
    font-size: 14px;
}

.activity-content small {
    color: #666;
    font-size: 12px;
}

/* Overview Stats */
.overview-stats {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.overview-item {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #007bff;
}

.overview-label {
    font-size: 13px;
    color: #666;
    margin-bottom: 5px;
}

.overview-value {
    font-size: 24px;
    font-weight: 700;
    color: #002b5c;
    margin-bottom: 3px;
}

.overview-change {
    font-size: 12px;
    font-weight: 500;
}

.overview-change.positive {
    color: #28a745;
}

.overview-change.negative {
    color: #dc3545;
}

.overview-change.neutral {
    color: #6c757d;
}

/* Quick Stats */
.quick-stats {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.stat-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #f1f3f5;
}

.stat-row:last-child {
    border-bottom: none;
}

.stat-label {
    font-size: 14px;
    color: #666;
}

.stat-value {
    font-weight: 600;
    color: #002b5c;
    font-size: 14px;
}

.stat-value.status-good {
    color: #28a745;
}

.stat-value.status-warning {
    color: #ffc107;
}

.stat-value.status-error {
    color: #dc3545;
}

/* Widget Footer */
.widget-footer {
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #f1f3f5;
    text-align: center;
}

.btn-link {
    color: #007bff;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.btn-link:hover {
    color: #0056b3;
    text-decoration: none;
}

/* Approval Section Styles */
.approval-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-item {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.stat-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}

.stat-item .stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.stat-item .stat-icon i {
    font-size: 20px;
    color: white;
}

.stat-info .stat-number {
    display: block;
    font-size: 2rem;
    font-weight: 700;
    color: #002b5c;
    margin: 0;
}

.stat-info .stat-label {
    display: block;
    font-size: 0.9rem;
    color: #666;
    margin: 5px 0 0 0;
}

/* Approval Tabs */
.approval-tabs {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.tab-nav {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.tab-button {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    color: #495057;
    padding: 10px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.tab-button::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 3px;
    background: #007bff;
    transform: translateX(-50%);
    transition: width 0.3s ease;
}

.tab-button:hover {
    background: #e9ecef;
    border-color: #adb5bd;
    transform: translateY(-2px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.tab-button:hover::after {
    width: 80%;
}

.tab-button.active {
    background: #007bff;
    border-color: #007bff;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
}

.tab-button.active::after {
    width: 100%;
    background: white;
}

.tab-button .badge {
    background: rgba(0, 0, 0, 0.2);
    color: white;
    padding: 2px 6px;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 600;
    transition: all 0.3s ease;
    animation: badgePulse 2s infinite;
}

@keyframes badgePulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
}

.tab-button:not(.active) .badge {
    background: #6c757d;
    color: white;
}

.tab-content {
    display: none;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    animation: fadeIn 0.4s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.tab-content.active {
    display: block;
}

.tab-header {
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f8f9fa;
}

.tab-header h4 {
    margin: 0 0 5px 0;
    color: #002b5c;
    font-size: 1.3rem;
}

.tab-description {
    margin: 0;
    color: #666;
    font-size: 0.95rem;
}

.approval-filters {
    display: flex;
    gap: 15px;
    align-items: center;
    flex-wrap: wrap;
    margin-top: 15px;
}

/* Type and Priority Badges */
.type-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.type-organization {
    background: #e3f2fd;
    color: #1565c0;
}

.type-user {
    background: #f3e5f5;
    color: #7b1fa2;
}

.type-event {
    background: #e8f5e8;
    color: #2e7d32;
}

.priority-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.priority-high {
    background: #ffebee;
    color: #c62828;
}

.priority-medium {
    background: #fff3e0;
    color: #ef6c00;
}

.priority-low {
    background: #e8f5e8;
    color: #2e7d32;
}

/* Notification Styles */
@keyframes slideIn {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

@keyframes slideOut {
    from { transform: translateX(0); opacity: 1; }
    to { transform: translateX(100%); opacity: 0; }
}

.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 10000;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    animation: slideIn 0.3s ease;
}

.notification-content {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px 20px;
}

.notification-content i {
    font-size: 18px;
}

/* Real-time data indicators */
.data-timestamp {
    font-size: 11px;
    color: #666;
    margin-top: 5px;
}

.live-indicator {
    display: inline-block;
    width: 8px;
    height: 8px;
    background: #28a745;
    border-radius: 50%;
    margin-right: 5px;
    animation: livePulse 2s ease-in-out infinite;
    box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7);
}

@keyframes livePulse {
    0% {
        opacity: 1;
        box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7);
    }
    50% {
        opacity: 0.6;
        box-shadow: 0 0 0 6px rgba(40, 167, 69, 0);
    }
    100% {
        opacity: 1;
        box-shadow: 0 0 0 0 rgba(40, 167, 69, 0);
    }
}

/* Enhanced table styling */
.data-table .actions {
    white-space: nowrap;
    min-width: 200px;
}

.data-table .actions .btn {
    margin: 0 2px;
}

/* Loading states */
.loading-row {
    background: #f8f9fa;
}

.loading-row td {
    padding: 40px 12px;
    text-align: center;
    color: #666;
    font-style: italic;
}

/* Bulk actions styling */
.bulk-actions {
    margin-top: 15px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #dee2e6;
}

.bulk-actions .btn {
    margin-right: 10px;
}

/* Content Sections */
.dashboard-content {
    display: block;
    margin: 20px 20px 20px 270px;
    width: calc(100% - 290px);
}

.content-section {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(3,10,24,0.15);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.content-section.large {
    grid-row: span 2;
}

.content-section.full-width {
    grid-column: 1 / -1;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 20px;
    margin: 0;
    width: 100%;
    min-height: calc(100vh - 200px);
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(3,10,24,0.15);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f8f9fa;
    animation: slideInDown 0.4s ease-out;
}

@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.section-header h3 {
    margin: 0;
    color: #002b5c;
    font-size: 18px;
    transition: color 0.3s ease;
}

.section-header h3:hover {
    color: #007bff;
}

.header-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.search-input, .filter-select {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.search-input:focus, .filter-select:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
    transform: scale(1.02);
}

/* Tables */
.table-container {
    overflow-x: auto;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
}

.data-table th, .data-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #e9ecef;
}

.data-table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #495057;
    font-size: 14px;
}

.data-table tbody tr:hover {
    background: #f8f9fa;
}

.org-name strong {
    display: block;
    color: #002b5c;
    font-weight: 600;
}

.org-name small {
    color: #6c757d;
    font-size: 12px;
}

/* Badges */
.status-badge, .action-badge, .type-badge, .role-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
    text-transform: uppercase;
    transition: all 0.3s ease;
    display: inline-block;
}

.status-badge:hover, .action-badge:hover, .type-badge:hover, .role-badge:hover {
    transform: scale(1.05);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.status-badge.active {
    background: #d4edda;
    color: #155724;
}

.status-badge.inactive {
    background: #f8d7da;
    color: #721c24;
}

.status-badge.pending {
    background: #fff3cd;
    color: #856404;
}

.status-badge.approved {
    background: #d4edda;
    color: #155724;
}

.status-badge.rejected {
    background: #f8d7da;
    color: #721c24;
}

.type-badge.self {
    background: #cce5ff;
    color: #004085;
}

.type-badge.admin {
    background: #e2e3e5;
    color: #383d41;
}

.type-badge.password-reset {
    background: #fff3cd;
    color: #856404;
}

.type-badge.reactivation {
    background: #d4edda;
    color: #155724;
}

.role-badge.organization {
    background: #d1ecf1;
    color: #0c5460;
}

.role-badge.adviser {
    background: #ffeaa7;
    color: #6c5ce7;
}

.role-badge.dean {
    background: #fab1a0;
    color: #e17055;
}

.role-badge.sas, .role-badge.co-sas {
    background: #a29bfe;
    color: #6c5ce7;
}

.action-badge.login, .action-badge.logout {
    background: #d1ecf1;
    color: #0c5460;
}

.action-badge.create, .action-badge.update {
    background: #d4edda;
    color: #155724;
}

.action-badge.delete {
    background: #f8d7da;
    color: #721c24;
}

/* Quick Stats */
.quick-stats {
    display: flex;
    gap: 20px;
    margin: 15px 0;
    justify-content: space-around;
}

.quick-stat {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 24px;
    font-weight: 700;
    color: var(--accent);
}

.stat-label {
    font-size: 12px;
    color: #666;
    text-transform: uppercase;
}

/* Buttons */
.btn {
    padding: 10px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.2s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-xs { 
    padding: 6px 10px; 
    font-size: 12px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-sm { 
    padding: 8px 12px; 
    font-size: 14px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.btn-primary { background: var(--primary); color: white; }
.btn-secondary { background: var(--secondary); color: white; }
.btn-success { background: var(--success); color: white; }
.btn-info { background: var(--info); color: white; }
.btn-warning { background: var(--warning); color: #212529; }
.btn-danger { background: var(--danger); color: white; }

.btn:hover {
    opacity: 0.9;
    transform: translateY(-2px) scale(1.05);
}

.action-buttons {
    display: flex;
    gap: 6px;
    align-items: center;
}

.action-buttons .btn {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.action-buttons .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #6c757d;
}

.empty-state i {
    font-size: 48px;
    opacity: 0.5;
    margin-bottom: 15px;
}

/* Enhanced User Management Styles */
.system-controls {
    display: flex;
    align-items: center;
    gap: 15px;
    background: linear-gradient(135deg, #e3f2fd, #f3e5f5);
    padding: 15px 20px;
    border-radius: 10px;
    border: 1px solid #e1bee7;
}

.system-toggle {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    user-select: none;
}

.toggle-slider {
    position: relative;
    width: 60px;
    height: 30px;
    background: #ccc;
    border-radius: 15px;
    transition: background 0.3s;
}

.toggle-slider:before {
    content: '';
    position: absolute;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: white;
    top: 2px;
    left: 2px;
    transition: transform 0.3s;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

input[type="checkbox"]:checked + .toggle-slider {
    background: var(--success);
}

input[type="checkbox"]:checked + .toggle-slider:before {
    transform: translateX(30px);
}

.toggle-label {
    font-weight: 600;
    color: #002b5c;
}

.system-status {
    font-size: 12px;
    color: #666;
    font-style: italic;
}

/* Tab Navigation */
.user-tabs {
    margin: 20px 0;
    border-bottom: 2px solid #e9ecef;
}

.tab-nav {
    display: flex;
    gap: 0;
}

.tab-button {
    background: transparent;
    border: none;
    padding: 15px 25px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
    color: #666;
    border-bottom: 3px solid transparent;
    transition: all 0.3s;
    position: relative;
}

.tab-button:hover {
    background: #f8f9fa;
    color: #002b5c;
}

.tab-button.active {
    color: var(--primary);
    border-bottom-color: var(--primary);
    background: #f8f9fa;
}

.tab-button .badge {
    background: var(--danger);
    color: white;
    border-radius: 10px;
    padding: 2px 8px;
    font-size: 11px;
    font-weight: 600;
}

/* Tab Content */
.tab-content {
    display: none;
}

.tab-content.active {
    display: block;
}

.tab-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 20px 0;
    padding-bottom: 15px;
    border-bottom: 1px solid #e9ecef;
}

.tab-header h4 {
    margin: 0;
    color: #002b5c;
    font-size: 16px;
    font-weight: 600;
}

/* Enhanced Modal Styles */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    z-index: 2000;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(5px);
    animation: fadeIn 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

.enhanced-modal {
    width: 90%;
    max-width: 800px;
    max-height: 90vh;
    overflow-y: auto;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.large-modal {
    width: 95%;
    max-width: 900px;
    max-height: 90vh;
    overflow-y: auto;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    animation: scaleIn 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes scaleIn {
    from {
        transform: scale(0.9);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 30px;
    border-bottom: 1px solid #e9ecef;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
}

.modal-header h3 {
    margin: 0;
    color: #002b5c;
    display: flex;
    align-items: center;
    gap: 10px;
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 20px 30px;
    border-top: 1px solid #e9ecef;
    background: #f8f9fa;
}

/* Account Details Modal */
.account-details-modal {
    background: white;
    border-radius: 15px;
    width: 100%;
    max-width: 900px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    animation: modalSlideIn 0.3s ease-out;
}

.account-details-modal .modal-header {
    padding: 25px 30px;
    border-bottom: 2px solid #e9ecef;
    background: linear-gradient(135deg, #002b5c, #1a4d8f);
    color: white;
    border-radius: 15px 15px 0 0;
}

.account-details-modal .modal-header h3 {
    color: white;
    margin: 0;
    font-size: 1.5rem;
}

.account-details-modal .close-modal {
    color: white;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    background: none;
    border: none;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: background 0.2s;
}

.account-details-modal .close-modal:hover {
    background: rgba(255, 255, 255, 0.2);
}

.account-details-modal .modal-body {
    padding: 30px;
}

.account-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}

.info-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    border-left: 4px solid #002b5c;
}

.info-section h4 {
    margin: 0 0 15px 0;
    color: #002b5c;
    font-size: 1.1rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.info-section h4 i {
    font-size: 1rem;
}

.info-row {
    display: grid;
    grid-template-columns: 140px 1fr;
    gap: 10px;
    padding: 10px 0;
    border-bottom: 1px solid #e1e5e9;
}

.info-row:last-child {
    border-bottom: none;
}

.info-row label {
    font-weight: 600;
    color: #555;
    font-size: 0.9rem;
}

.info-row span {
    color: #333;
}

.permissions-list {
    list-style: none;
    padding: 0;
    margin: 10px 0 0 0;
}

.permissions-list li {
    padding: 8px 12px;
    background: white;
    margin-bottom: 8px;
    border-radius: 5px;
    border-left: 3px solid #28a745;
    font-size: 0.9rem;
    text-transform: capitalize;
}

.role-badge {
    display: inline-block;
    padding: 4px 12px;
    background: linear-gradient(135deg, #002b5c, #1a4d8f);
    color: white;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
}

.badge-warning {
    display: inline-block;
    padding: 2px 8px;
    background: #ffc107;
    color: #000;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.text-warning {
    color: #ffc107;
    font-weight: 600;
}

.account-details-modal .modal-footer {
    padding: 20px 30px;
    background: #f8f9fa;
    border-top: 2px solid #e9ecef;
    border-radius: 0 0 15px 15px;
}

/* Form Sections */
.form-sections {
    padding: 30px;
}

.form-section {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e9ecef;
}

.form-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.form-section h4 {
    margin: 0 0 20px 0;
    color: #002b5c;
    font-size: 16px;
    font-weight: 600;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    margin-bottom: 5px;
    font-weight: 500;
    color: #333;
}

.required {
    color: var(--danger);
}

.form-group input, .form-group select, .form-group textarea {
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    transition: border-color 0.3s;
}

.form-group input:focus, .form-group select:focus, .form-group textarea:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(17, 119, 187, 0.1);
}

.form-hint {
    margin-top: 5px;
    font-size: 12px;
    color: #666;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

/* Permissions Grid */
.permissions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
}

.permission-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 15px;
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
}

.permission-item:hover {
    background: #e3f2fd;
    border-color: var(--primary);
}

.permission-item input[type="checkbox"] {
    margin: 0;
}

.checkmark {
    width: 20px;
    height: 20px;
    border: 2px solid #ddd;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}

.permission-item input[type="checkbox"]:checked + .checkmark {
    background: var(--primary);
    border-color: var(--primary);
}

.permission-item input[type="checkbox"]:checked + .checkmark:after {
    content: '✓';
    color: white;
    font-weight: bold;
}

.permission-info strong {
    display: block;
    color: #002b5c;
    font-weight: 600;
    margin-bottom: 5px;
}

.permission-info small {
    color: #666;
    font-size: 12px;
    line-height: 1.4;
}

/* Filters */
.approval-filters, .user-filters {
    display: flex;
    gap: 15px;
    align-items: center;
}

/* Bulk Actions */
.bulk-actions {
    display: flex;
    gap: 10px;
    padding: 15px 0;
    border-top: 1px solid #e9ecef;
    margin-top: 15px;
}

/* Table Enhancements */
.data-table th input[type="checkbox"],
.data-table td input[type="checkbox"] {
    transform: scale(1.2);
    cursor: pointer;
    transition: all 0.2s ease;
}

.data-table th input[type="checkbox"]:hover,
.data-table td input[type="checkbox"]:hover {
    transform: scale(1.4);
}

.data-table th input[type="checkbox"]:checked,
.data-table td input[type="checkbox"]:checked {
    transform: scale(1.2);
    filter: hue-rotate(10deg) brightness(1.1);
}

.data-table tr.selected {
    background-color: #e3f2fd !important;
    animation: rowSelect 0.3s ease;
}

/* College Dean Management Styles */
.college-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    border: 2px solid #e9ecef;
    transition: all 0.3s;
    cursor: pointer;
}

.college-card:hover {
    border-color: var(--primary);
    box-shadow: 0 4px 12px rgba(0,43,92,0.1);
    transform: translateY(-2px);
}

.college-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 15px;
    padding-bottom: 12px;
    border-bottom: 1px solid #e9ecef;
}

.college-header i {
    font-size: 24px;
    color: var(--primary);
}

.college-header h5 {
    margin: 0;
    font-size: 14px;
    font-weight: 600;
    color: #002b5c;
    line-height: 1.4;
}

.college-body {
    padding: 10px 0;
}

.dean-status {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 8px;
}

.dean-status i {
    font-size: 20px;
    color: #999;
}

.dean-status.has-dean {
    background: #e8f5e9;
}

.dean-status.has-dean i {
    color: var(--success);
}

.dean-status span {
    font-size: 13px;
    color: #666;
}

.dean-info {
    flex: 1;
}

.dean-name {
    font-weight: 600;
    color: #002b5c;
    font-size: 14px;
}

.dean-email {
    font-size: 12px;
    color: #666;
    margin-top: 2px;
}

@keyframes rowSelect {
    0% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.01);
    }
    100% {
        transform: scale(1);
    }
}

/* Info Grid for Approval Modal */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.info-item label {
    font-weight: 600;
    color: #002b5c;
    font-size: 14px;
}

.info-item span {
    color: #333;
    font-size: 14px;
}

.supporting-docs {
    margin: 20px 0;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
}

.approval-actions {
    margin-top: 20px;
}

.action-notes textarea {
    width: 100%;
    min-height: 80px;
    margin-bottom: 15px;
    resize: vertical;
}

.action-buttons {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}

/* Organization Stats */
.org-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin: 20px 0;
}

.stat-item {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 20px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: transform 0.2s, box-shadow 0.2s;
}

.stat-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.stat-icon i {
    font-size: 20px;
    color: #fff;
}

.stat-info {
    display: flex;
    flex-direction: column;
}

.stat-number {
    font-size: 24px;
    font-weight: 700;
    color: #002b5c;
    line-height: 1;
}

.stat-label {
    font-size: 12px;
    color: #666;
    text-transform: uppercase;
    font-weight: 500;
    margin-top: 5px;
}

/* Organization Modal Styles */
.org-details {
    padding: 30px;
}

.org-header {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid #e9ecef;
}

.org-logo {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    overflow: hidden;
    border: 2px solid #e9ecef;
}

.org-logo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.logo-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #e9ecef, #f8f9fa);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6c757d;
}

.logo-placeholder i {
    font-size: 28px;
}

.org-basic-info h3 {
    margin: 0 0 5px 0;
    color: #002b5c;
    font-size: 20px;
    font-weight: 600;
}

.org-basic-info p {
    margin: 0 0 10px 0;
    color: #6c757d;
    font-size: 14px;
    font-style: italic;
}

.org-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.info-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.info-section h4 {
    margin: 0 0 15px 0;
    color: #002b5c;
    font-size: 16px;
    font-weight: 600;
    padding-bottom: 10px;
    border-bottom: 1px solid #e9ecef;
}

.org-description {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    color: #495057;
    line-height: 1.6;
    margin: 10px 0 0 0;
}

/* Responsive layout adjustments for collapsed sidebar */
.sidebar.collapsed ~ .main-content .dashboard-stats,
.sidebar.collapsed ~ .main-content .sas-actions,
.sidebar.collapsed ~ .main-content .dashboard-content,
.sidebar.collapsed ~ .main-content .content-section.full-width {
    margin-left: 80px !important;
    transition: margin-left 0.3s ease;
}

/* Adjust main content when sidebar is collapsed */
body:has(.sidebar.collapsed) .dashboard-stats,
body:has(.sidebar.collapsed) .sas-actions,
body:has(.sidebar.collapsed) .dashboard-content,
body:has(.sidebar.collapsed) .content-section.full-width {
    margin-left: 80px !important;
    transition: margin-left 0.3s ease;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Organization Hub API Base for Admin
    var ORG_HUB_API_BASE = '/sas';
</script>
<script src="<?php echo e(asset('js/organization-hub.js')); ?>"></script>
<script>
    // Update clock and date
    function updateDateTime() {
        const now = new Date();
        const timeElement = document.getElementById('admin-clock');
        const dateElement = document.getElementById('admin-date');
        
        if (timeElement && dateElement) {
            const timeOptions = { 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit',
                hour12: true 
            };
            const dateOptions = { 
                weekday: 'long',
                year: 'numeric',
                month: 'long', 
                day: 'numeric' 
            };
            
            timeElement.textContent = now.toLocaleTimeString('en-US', timeOptions);
            dateElement.textContent = now.toLocaleDateString('en-US', dateOptions);
        }
    }

    // Initialize clock update and menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        updateDateTime();
        setInterval(updateDateTime, 1000);
        
        // Menu toggle functionality with dynamic content adjustment
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.querySelector('.sidebar');
        
        if (menuToggle && sidebar) {
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                const isCollapsed = sidebar.classList.contains('collapsed');
                menuToggle.setAttribute('aria-expanded', !isCollapsed);
                
                // Adjust main content margins dynamically
                const elements = document.querySelectorAll('.dashboard-stats, .sas-actions, .dashboard-content, .content-section.full-width');
                elements.forEach(element => {
                    if (isCollapsed) {
                        element.style.marginLeft = '80px';
                    } else {
                        element.style.marginLeft = '270px';
                    }
                });
            });
        }
    });

    // Search, filter, and action functionality removed as UI elements were cleared
    // SAS Admin action functions removed as action buttons were cleared



    function logout() {
        if (typeof confirmLogout === 'function') {
            confirmLogout();
        } else {
            console.error('confirmLogout function not available');
        }
    }

    // ==========================
    // Enhanced User Management JS
    // ==========================
    let currentApprovalUserId = null;
    let selectedUsers = new Set();

    // System-wide activation toggle
    function initSystemToggle() {
        const toggle = document.getElementById('systemActivationToggle');
        const status = document.getElementById('systemStatus');
        
        if (!toggle || !status) {
            console.debug('System toggle elements not found');
            return;
        }
        
        toggle.addEventListener('change', async function() {
            const isActivated = this.checked;
            const action = isActivated ? 'activate' : 'deactivate';
            
            if (confirm(`${isActivated ? 'Activate' : 'Deactivate'} all system accounts? This will affect all users in the OrgSync+ system.`)) {
                try {
                    const response = await fetch('/admin/system/toggle-activation', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ activate: isActivated })
                    });

                    const result = await response.json();
                    if (result.success) {
                        status.textContent = isActivated 
                            ? 'All accounts activated for accreditation process' 
                            : 'All accounts deactivated - system closed';
                        showNotification('success', `System ${action}d successfully`);
                        refreshAllTables();
                    } else {
                        throw new Error(result.message);
                    }
                } catch (error) {
                    this.checked = !isActivated;
                    showNotification('error', `Failed to ${action} system: ${error.message}`);
                }
            } else {
                this.checked = !isActivated;
            }
        });
    }

    // Tab management
    function initTabs() {
        const tabButtons = document.querySelectorAll('.tab-button');
        const tabContents = document.querySelectorAll('.tab-content');

        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetTab = this.dataset.tab;
                
                // Remove active class from all buttons and contents
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabContents.forEach(content => content.classList.remove('active'));
                
                // Add active class to clicked button and corresponding content
                this.classList.add('active');
                document.getElementById(targetTab).classList.add('active');
                
                // Load tab data
                loadTabData(targetTab);
            });
        });
    }

    // Load data for specific tab
    async function loadTabData(tabName) {
        switch(tabName) {
            case 'co-sas':
                await fetchCoSASStaff();
                break;
            case 'pending-approval':
                await fetchPendingApprovals();
                break;
            case 'all-users':
                await loadAdvisersList();
                break;
            case 'password-requests':
                await fetchPasswordRequests();
                break;
        }
    }

    // Fetch Co-SAS Staff
    async function fetchCoSASStaff() {
        try {
            console.log('Fetching Co-SAS staff...');
            const response = await fetch('/admin/co-sas-staff');
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                console.warn('Expected JSON but received:', contentType);
                throw new Error('Invalid response format');
            }
            
            const data = await response.json();
            
            console.log('Co-SAS staff response:', data);
            
            const tbody = document.querySelector('#coSASTable tbody');
            if (!tbody) {
                console.error('Table body not found - selector: #coSASTable tbody');
                return;
            }
            
            tbody.innerHTML = '';
            
            // Update Co-SAS count badge
            const coSASCount = document.getElementById('coSASCount');
            if (coSASCount) {
                coSASCount.textContent = data.count || (data.data ? data.data.length : 0);
            }
            
            if (data.success && data.data && data.data.length > 0) {
                console.log('Found Co-SAS staff members:', data.data.length);
                data.data.forEach(staff => {
                    console.log('Creating row for staff:', staff);
                    const row = createCoSASRow(staff);
                    tbody.appendChild(row);
                });
            } else {
                console.log('No Co-SAS staff found');
                tbody.innerHTML = '<tr><td colspan="8" class="text-center">No Co-SAS staff members found</td></tr>';
            }
        } catch (error) {
            console.error('Error fetching Co-SAS staff:', error);
            const tbody = document.querySelector('#coSASTable tbody');
            if (tbody) {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">Co-SAS staff feature is currently unavailable</td></tr>';
            }
        }
    }

    // Create Co-SAS staff table row
    function createCoSASRow(staff) {
        const tr = document.createElement('tr');
        const createdDate = staff.user_created_at ? new Date(staff.user_created_at).toLocaleDateString() : 'N/A';
        
        // Parse permissions if available
        let permissionsDisplay = 'None';
        if (staff.permissions_array && staff.permissions_array.length > 0) {
            permissionsDisplay = staff.permissions_array.join(', ');
        }
        
        // Tooltip for additional information
        const tooltipInfo = `
            Last Login: ${staff.last_login_formatted || 'Never'}
            Permissions: ${permissionsDisplay}
            ${staff.must_change_password ? 'Must change password on next login' : ''}
        `.trim();
        
        tr.innerHTML = `
            <td><input type="checkbox" class="user-select" data-user-id="${staff.user_id}"></td>
            <td title="${tooltipInfo}">
                <strong>${staff.complete_name || 'N/A'}</strong>
                ${staff.must_change_password ? '<span class="badge-warning" style="font-size:10px; margin-left:5px;">Password Reset Required</span>' : ''}
            </td>
            <td>${staff.username}</td>
            <td>${staff.user_email}</td>
            <td>${staff.department || 'Not specified'}</td>
            <td><span class="status-badge ${staff.account_status}">${staff.account_status}</span></td>
            <td>${formatDate(staff.user_created_at)}</td>
            <td class="action-buttons">
                <button class="btn btn-xs btn-primary" onclick="viewCoSASAccount('${staff.user_id}')" title="View detailed account information">
                    <i class="fas fa-eye"></i> View
                </button>
                ${(() => {
                    // Determine role for this staff row. If it's a Co-SAS account, do not show Edit/Reset.
                    const roleVal = (staff.user_role || staff.role || '').toString().toLowerCase();
                    const isCoSasRow = roleVal === 'co-sas' || roleVal === 'co_sas' || roleVal === 'cosas' || roleVal.includes('co-sas') || roleVal.includes('co_sas');
                    if (isCoSasRow) {
                        return '';
                    }
                    return `
                        <button class="btn btn-xs btn-warning" onclick="updateUserAccount('${staff.user_id}')" title="Update account details">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn btn-xs btn-info" onclick="resetPassword('${staff.user_id}')" title="Reset password">
                            <i class="fas fa-key"></i> Reset
                        </button>
                    `;
                })()}
            </td>
        `;
        return tr;
    }

    // Fetch pending approvals
    async function fetchPendingApprovals() {
        try {
            const response = await fetch('/admin/pending-approvals/list');
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                console.warn('Expected JSON but received:', contentType);
                throw new Error('Invalid response format');
            }
            
            const data = await response.json();
            
            const tbody = document.querySelector('#pendingTable tbody');
            tbody.innerHTML = '';
            
            // Update pending count badge
            const pendingCount = document.getElementById('pendingCount');
            pendingCount.textContent = data.data ? data.data.length : 0;
            
            if (data.success && data.data.length > 0) {
                data.data.forEach(user => {
                    const row = createPendingRow(user);
                    tbody.appendChild(row);
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center">No pending approvals</td></tr>';
            }
        } catch (error) {
            console.error('Error fetching pending approvals:', error);
            const tbody = document.querySelector('#pendingTable tbody');
            tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">Pending approvals feature is currently unavailable</td></tr>';
        }
    }

    // Create pending approval table row
    function createPendingRow(user) {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="checkbox" class="user-select" data-user-id="${user.user_id}"></td>
            <td>${user.complete_name}</td>
            <td>${user.user_email}</td>
            <td><span class="role-badge ${user.user_role}">${user.user_role}</span></td>
            <td>${user.department || user.organization || 'Not specified'}</td>
            <td>${formatDate(user.submitted_date)}</td>
            <td>
                ${user.documents ? `<button class="btn btn-xs btn-info" onclick="viewDocuments('${user.user_id}')">
                    <i class="fas fa-file-alt"></i> ${user.documents.length} files
                </button>` : 'No documents'}
            </td>
            <td class="action-buttons">
                <button class="btn btn-xs btn-info" onclick="reviewApproval('${user.user_id}')" title="View approval details">
                    <i class="fas fa-eye"></i> View
                </button>
            </td>
        `;
        return tr;
    }

    // Fetch all users
    async function fetchAllUsers() {
        try {
            const response = await fetch('/admin/users/list');
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                console.warn('Expected JSON but received:', contentType);
                throw new Error('Invalid response format');
            }
            
            const data = await response.json();
            
            const tbody = document.querySelector('#allUsersTable tbody');
            tbody.innerHTML = '';
            
            if (data.success && data.data.length > 0) {
                data.data.forEach(user => {
                    const row = createUserRow(user);
                    tbody.appendChild(row);
                });
                
                console.log(`Loaded ${data.total_count} users: ${data.roles_included.join(', ')}`);
            } else {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center">No Co-SAS Staff, Adviser, or College Dean accounts found</td></tr>';
            }
        } catch (error) {
            console.error('Error fetching users:', error);
            
            const tbody = document.querySelector('#allUsersTable tbody');
            tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">User list feature is currently unavailable</td></tr>';
        }
    }

    // Create user table row
    function createUserRow(user) {
        const tr = document.createElement('tr');
        const roleDisplay = user.formatted_role || user.user_role.replace(/[-_]/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        const lastLogin = user.last_login_at || user.last_login;
        
        tr.innerHTML = `
            <td><input type="checkbox" class="user-select" data-user-id="${user.user_id}"></td>
            <td>${user.complete_name}</td>
            <td>${user.username}</td>
            <td>${user.user_email}</td>
            <td><span class="role-badge ${user.user_role}">${roleDisplay}</span></td>
            <td><span class="status-badge ${user.account_status || 'active'}">${user.account_status || 'active'}</span></td>
            <td>${lastLogin ? formatDate(lastLogin) : 'Never'}</td>
            <td class="action-buttons">
                <button class="btn btn-xs btn-primary" onclick="viewUserAccount('${user.user_id}')">
                    View Account
                </button>
                <button class="btn btn-xs btn-warning" onclick="updateUserAccount('${user.user_id}')">
                    Update Account
                </button>
            </td>
        `;
        return tr;
    }

    // Co-SAS Staff Modal Functions
    function openCoSASModal() {
        document.getElementById('coSASModalTitle').innerHTML = '<i class="fas fa-user-tie"></i> New Co-SAS Staff Member';
        document.getElementById('coSASForm').reset();
        document.getElementById('cosas_user_id').value = '';
        document.getElementById('cosasPasswordGroup').style.display = 'block';
        document.getElementById('coSASModal').style.display = 'flex';
    }

    function closeCoSASModal() {
        document.getElementById('coSASModal').style.display = 'none';
    }

    async function editCoSASStaff(userId) {
        // Implement edit functionality
        showNotification('info', 'Edit Co-SAS staff functionality coming soon');
    }

    // Adviser Details Modal Functions
    function viewAdviserDetails(userId) {
        console.log('Opening adviser details for userId:', userId);
        console.log('Available data:', window.adviserDetailsData);
        
        const adviser = window.adviserDetailsData ? window.adviserDetailsData[userId] : null;
        
        if (!adviser) {
            console.error('Adviser not found for userId:', userId);
            showNotification('error', 'Adviser details not found');
            return;
        }
        
        console.log('Adviser data:', adviser);
        
        // Populate modal with adviser data - with null checks
        const name = adviser.complete_name || adviser.name || 'N/A';
        const username = adviser.username || 'N/A';
        const email = adviser.user_email || adviser.email || 'N/A';
        const organization = adviser.organization || adviser.organization_name || '—';
        const department = adviser.department || 'Not specified';
        const role = adviser.formatted_role || adviser.user_role || adviser.role || 'N/A';
        const status = adviser.account_status || adviser.status || 'active';
        
        document.getElementById('adviserDetailName').textContent = name;
        document.getElementById('adviserDetailUsername').textContent = username;
        document.getElementById('adviserDetailEmail').textContent = email;
        document.getElementById('adviserDetailOrganization').textContent = organization;
        document.getElementById('adviserDetailDepartment').textContent = department;
        document.getElementById('adviserDetailRole').textContent = role;
        
        // Status badge
        document.getElementById('adviserDetailStatus').innerHTML = `<span class="status-badge ${status}">${status}</span>`;
        
        // Format dates
        const lastLogin = adviser.last_login_at ? formatDate(adviser.last_login_at) : 'Never';
        const created = adviser.created_at || adviser.user_created_at ? formatDate(adviser.created_at || adviser.user_created_at) : 'N/A';
        
        document.getElementById('adviserDetailLastLogin').textContent = lastLogin;
        document.getElementById('adviserDetailCreated').textContent = created;
        
        // Show modal
        document.getElementById('adviserDetailsModal').style.display = 'flex';
    }

    function closeAdviserDetailsModal() {
        document.getElementById('adviserDetailsModal').style.display = 'none';
    }

    // Approval Modal Functions
    async function reviewApproval(userId) {
        currentApprovalUserId = userId;
        
        try {
            const response = await fetch(`/admin/pending-approvals/${userId}`);
            const data = await response.json();
            
            if (data.success) {
                const user = data.data;
                document.getElementById('approval_name').textContent = user.complete_name;
                document.getElementById('approval_email').textContent = user.user_email;
                document.getElementById('approval_role').textContent = user.user_role;
                document.getElementById('approval_department').textContent = user.department || user.organization || 'Not specified';
                
                // Load supporting documents
                const docsContainer = document.getElementById('approval_documents');
                if (user.documents && user.documents.length > 0) {
                    docsContainer.innerHTML = user.documents.map(doc => 
                        `<div class="document-item">
                            <i class="fas fa-file"></i>
                            <span>${doc.name}</span>
                            <button class="btn btn-xs btn-info" onclick="viewDocument('${doc.path}')">View</button>
                        </div>`
                    ).join('');
                } else {
                    docsContainer.innerHTML = '<p class="text-muted">No supporting documents provided</p>';
                }
                
                document.getElementById('approvalModal').style.display = 'flex';
            }
        } catch (error) {
            console.error('Error loading approval details:', error);
            showNotification('error', 'Failed to load approval details');
        }
    }

    function closeApprovalModal() {
        document.getElementById('approvalModal').style.display = 'none';
        currentApprovalUserId = null;
    }

    async function approveUser() {
        if (!currentApprovalUserId) return;
        
        const notes = document.getElementById('approval_notes').value;
        
        try {
            const response = await fetch(`/admin/pending-approvals/${currentApprovalUserId}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ notes })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', 'User approved successfully');
                closeApprovalModal();
                await fetchPendingApprovals();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            showNotification('error', `Failed to approve user: ${error.message}`);
        }
    }

    async function rejectUser() {
        if (!currentApprovalUserId) return;
        
        const notes = document.getElementById('approval_notes').value;
        if (!notes.trim()) {
            showNotification('warning', 'Please provide rejection reason in notes');
            return;
        }
        
        try {
            const response = await fetch(`/admin/pending-approvals/${currentApprovalUserId}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ notes })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', 'User rejected successfully');
                closeApprovalModal();
                await fetchPendingApprovals();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            showNotification('error', `Failed to reject user: ${error.message}`);
        }
    }

    // Quick approve/reject functions
    async function quickApprove(userId) {
        if (!confirm('Approve this user account?')) return;
        
        try {
            const response = await fetch(`/admin/pending-approvals/${userId}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ notes: 'Quick approval via admin interface' })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', 'User approved successfully');
                await fetchPendingApprovals();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            showNotification('error', `Failed to approve user: ${error.message}`);
        }
    }

    async function quickReject(userId) {
        const reason = prompt('Enter rejection reason:');
        if (!reason) return;
        
        try {
            const response = await fetch(`/admin/pending-approvals/${userId}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ notes: reason })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', 'User rejected successfully');
                await fetchPendingApprovals();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            showNotification('error', `Failed to reject user: ${error.message}`);
        }
    }

    // Bulk operations
    function initBulkOperations() {
        // Select all checkboxes
        const selectAllCoSAS = document.getElementById('selectAllCoSAS');
        const selectAllPending = document.getElementById('selectAllPending');
        const selectAllUsers = document.getElementById('selectAllUsers');
        const selectAllPasswordRequests = document.getElementById('selectAllPasswordRequests');
        
        if (selectAllCoSAS) {
            selectAllCoSAS.addEventListener('change', function() {
                toggleAllCheckboxes('coSASTable', this.checked);
            });
        }
        
        if (selectAllPending) {
            selectAllPending.addEventListener('change', function() {
                toggleAllCheckboxes('pendingTable', this.checked);
            });
        }
        
        if (selectAllUsers) {
            selectAllUsers.addEventListener('change', function() {
                toggleAllCheckboxes('allUsersTable', this.checked);
            });
        }
        
        if (selectAllPasswordRequests) {
            selectAllPasswordRequests.addEventListener('change', function() {
                toggleAllCheckboxes('passwordRequestsTable', this.checked);
            });
        }
        
        // Individual checkboxes
        document.addEventListener('change', function(e) {
            if (e.target && e.target.classList.contains('user-select')) {
                updateBulkActions();
            }
        });
    }

    // Bulk activate users
    async function bulkActivateUsers(tabType) {
        const selectedUsers = getSelectedUsers(tabType);
        if (selectedUsers.length === 0) {
            showNotification('warning', 'Please select users to activate');
            return;
        }

        if (!confirm(`Activate ${selectedUsers.length} selected user(s)? This will enable their accounts and allow them to log in.`)) {
            return;
        }

        try {
            const response = await fetch('/admin/users/bulk-activate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    user_ids: selectedUsers,
                    tab_type: tabType
                })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', `Successfully activated ${selectedUsers.length} user(s)`);
                clearAllSelections();
                await refreshCurrentTab();
            } else {
                throw new Error(result.message || 'Activation failed');
            }
        } catch (error) {
            console.error('Bulk activation error:', error);
            showNotification('error', `Failed to activate users: ${error.message}`);
        }
    }

    // Bulk deactivate users
    async function bulkDeactivateUsers(tabType) {
        const selectedUsers = getSelectedUsers(tabType);
        if (selectedUsers.length === 0) {
            showNotification('warning', 'Please select users to deactivate');
            return;
        }

        if (!confirm(`Deactivate ${selectedUsers.length} selected user(s)? This will disable their accounts and prevent them from logging in.`)) {
            return;
        }

        try {
            const response = await fetch('/admin/users/bulk-deactivate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    user_ids: selectedUsers,
                    tab_type: tabType
                })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', `Successfully deactivated ${selectedUsers.length} user(s)`);
                clearAllSelections();
                await refreshCurrentTab();
            } else {
                throw new Error(result.message || 'Deactivation failed');
            }
        } catch (error) {
            console.error('Bulk deactivation error:', error);
            showNotification('error', `Failed to deactivate users: ${error.message}`);
        }
    }

    // Bulk reset passwords
    async function bulkResetPasswords() {
        const selectedUsers = getSelectedUsers('all');
        if (selectedUsers.length === 0) {
            showNotification('warning', 'Please select users to reset passwords');
            return;
        }

        // Create custom confirmation dialog for password reset
        const resetType = await showPasswordResetDialog(selectedUsers.length);
        if (!resetType) return;

        try {
            const response = await fetch('/admin/users/bulk-reset-passwords', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    user_ids: selectedUsers,
                    reset_type: resetType
                })
            });

            const result = await response.json();
            if (result.success) {
                if (resetType === 'immediate') {
                    showNotification('success', `Successfully reset passwords for ${selectedUsers.length} user(s). New passwords have been sent via email.`);
                } else {
                    showNotification('success', `Password reset requests created for ${selectedUsers.length} user(s). Users will be notified to request reset through proper channels.`);
                }
                clearAllSelections();
                await refreshCurrentTab();
            } else {
                throw new Error(result.message || 'Password reset failed');
            }
        } catch (error) {
            console.error('Bulk password reset error:', error);
            showNotification('error', `Failed to reset passwords: ${error.message}`);
        }
    }

    function toggleAllCheckboxes(tableId, checked) {
        const checkboxes = document.querySelectorAll(`#${tableId} .user-select`);
        checkboxes.forEach(cb => cb.checked = checked);
        updateBulkActions();
    }

    function updateBulkActions() {
        const coSASSelected = document.querySelectorAll('#coSASTable .user-select:checked').length;
        const pendingSelected = document.querySelectorAll('#pendingTable .user-select:checked').length;
        const allUsersSelected = document.querySelectorAll('#allUsersTable .user-select:checked').length;
        const passwordRequestsSelected = document.querySelectorAll('#passwordRequestsTable .user-select:checked').length;
        
        document.getElementById('coSASBulkActions').style.display = coSASSelected > 0 ? 'flex' : 'none';
        document.getElementById('pendingBulkActions').style.display = pendingSelected > 0 ? 'flex' : 'none';
        document.getElementById('allUsersBulkActions').style.display = allUsersSelected > 0 ? 'flex' : 'none';
        document.getElementById('passwordRequestsBulkActions').style.display = passwordRequestsSelected > 0 ? 'flex' : 'none';
    }

    // Fetch password reset requests
    async function fetchPasswordRequests() {
        try {
            const response = await fetch('/admin/password-requests/list');
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                console.warn('Expected JSON but received:', contentType);
                throw new Error('Invalid response format');
            }
            
            const data = await response.json();
            
            const tbody = document.querySelector('#passwordRequestsTable tbody');
            tbody.innerHTML = '';
            
            // Update requests count badge
            const requestsCount = document.getElementById('passwordRequestsCount');
            const pendingCount = data.data ? data.data.filter(req => req.status === 'pending').length : 0;
            requestsCount.textContent = pendingCount;
            
            if (data.success && data.data.length > 0) {
                data.data.forEach(request => {
                    const row = createPasswordRequestRow(request);
                    tbody.appendChild(row);
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center">No password reset requests found</td></tr>';
            }
        } catch (error) {
            console.error('Error fetching password requests:', error);
            const tbody = document.querySelector('#passwordRequestsTable tbody');
            if (tbody) {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">Password requests feature is currently unavailable</td></tr>';
            }
        }
    }

    // Create password request table row
    function createPasswordRequestRow(request) {
        const tr = document.createElement('tr');
        const requestType = request.request_type || 'password_reset';
        const typeLabel = requestType === 'account_reactivation' ? 'Reactivation' : 'Password Reset';
        const typeClass = requestType === 'account_reactivation' ? 'reactivation' : 'password-reset';
        
        tr.innerHTML = `
            <td><input type="checkbox" class="user-select" data-user-id="${request.id}"></td>
            <td>${request.username || 'N/A'}</td>
            <td>${request.organization_name || request.email || 'N/A'}</td>
            <td><span class="type-badge ${typeClass}">${typeLabel}</span></td>
            <td>${request.reason || 'No reason provided'}</td>
            <td>${formatDate(request.created_at)}</td>
            <td><span class="status-badge ${request.status}">${request.status}</span></td>
            <td class="action-buttons">
                ${request.status === 'pending' ? `
                    <button class="btn btn-xs btn-success" onclick="approvePasswordRequest('${request.id}')">
                        <i class="fas fa-check"></i> Approve
                    </button>
                    <button class="btn btn-xs btn-danger" onclick="rejectPasswordRequest('${request.id}')">
                        <i class="fas fa-times"></i> Reject
                    </button>
                ` : `
                    <button class="btn btn-xs btn-info" onclick="viewRequestDetails('${request.id}')">
                        <i class="fas fa-eye"></i> View
                    </button>
                `}
            </td>
        `;
        return tr;
    }

    // Individual password request actions
    async function approvePasswordRequest(requestId) {
        if (!confirm('Approve this password reset request? This will generate a new password and send it to the user.')) {
            return;
        }
        
        try {
            const response = await fetch(`/admin/password-requests/${requestId}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', 'Password reset request approved successfully');
                await fetchPasswordRequests();
            } else {
                throw new Error(result.message || 'Approval failed');
            }
        } catch (error) {
            console.error('Approve password request error:', error);
            showNotification('error', `Failed to approve request: ${error.message}`);
        }
    }

    async function rejectPasswordRequest(requestId) {
        const reason = prompt('Enter rejection reason:');
        if (!reason) return;
        
        try {
            const response = await fetch(`/admin/password-requests/${requestId}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ reason })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', 'Password reset request rejected');
                await fetchPasswordRequests();
            } else {
                throw new Error(result.message || 'Rejection failed');
            }
        } catch (error) {
            console.error('Reject password request error:', error);
            showNotification('error', `Failed to reject request: ${error.message}`);
        }
    }

    // Bulk password request actions
    async function bulkApprovePasswordRequests() {
        const selectedRequests = getSelectedUsers('password-requests');
        if (selectedRequests.length === 0) {
            showNotification('warning', 'Please select requests to approve');
            return;
        }

        if (!confirm(`Approve ${selectedRequests.length} password reset request(s)?`)) {
            return;
        }

        try {
            const response = await fetch('/admin/password-requests/bulk-approve', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    request_ids: selectedRequests
                })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', `Successfully approved ${selectedRequests.length} request(s)`);
                clearAllSelections();
                await fetchPasswordRequests();
            } else {
                throw new Error(result.message || 'Bulk approval failed');
            }
        } catch (error) {
            console.error('Bulk approve error:', error);
            showNotification('error', `Failed to approve requests: ${error.message}`);
        }
    }

    async function bulkRejectPasswordRequests() {
        const selectedRequests = getSelectedUsers('password-requests');
        if (selectedRequests.length === 0) {
            showNotification('warning', 'Please select requests to reject');
            return;
        }

        const reason = prompt('Enter rejection reason for selected requests:');
        if (!reason) return;

        try {
            const response = await fetch('/admin/password-requests/bulk-reject', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    request_ids: selectedRequests,
                    reason: reason
                })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', `Successfully rejected ${selectedRequests.length} request(s)`);
                clearAllSelections();
                await fetchPasswordRequests();
            } else {
                throw new Error(result.message || 'Bulk rejection failed');
            }
        } catch (error) {
            console.error('Bulk reject error:', error);
            showNotification('error', `Failed to reject requests: ${error.message}`);
        }
    }

    // Helper function to get selected users
    function getSelectedUsers(tabType) {
        let selector;
        switch(tabType) {
            case 'co-sas':
                selector = '#coSASTable .user-select:checked';
                break;
            case 'pending':
                selector = '#pendingTable .user-select:checked';
                break;
            case 'password-requests':
                selector = '#passwordRequestsTable .user-select:checked';
                break;
            case 'all':
            default:
                selector = '#allUsersTable .user-select:checked';
                break;
        }
        
        const checkboxes = document.querySelectorAll(selector);
        return Array.from(checkboxes).map(cb => cb.dataset.userId);
    }

    // Clear all selections
    function clearAllSelections() {
        const allCheckboxes = document.querySelectorAll('.user-select, #selectAllCoSAS, #selectAllPending, #selectAllUsers');
        allCheckboxes.forEach(cb => cb.checked = false);
        updateBulkActions();
    }

    // Refresh current active tab
    async function refreshCurrentTab() {
        const activeTab = document.querySelector('.tab-button.active');
        if (activeTab) {
            const tabName = activeTab.dataset.tab;
            await loadTabData(tabName);
        }
    }

    // Custom password reset dialog
    function showPasswordResetDialog(userCount) {
        return new Promise((resolve) => {
            const modalHtml = `
                <div id="passwordResetModal" class="modal" style="display: flex;">
                    <div class="modal-content enhanced-modal" style="max-width: 500px;">
                        <div class="modal-header">
                            <h3><i class="fas fa-key"></i> Password Reset Options</h3>
                        </div>
                        <div style="padding: 30px;">
                            <p style="margin-bottom: 20px; color: #666;">
                                You are about to reset passwords for <strong>${userCount}</strong> user(s). 
                                Please select the reset method:
                            </p>
                            
                            <div style="margin: 20px 0;">
                                <label style="display: flex; align-items: center; padding: 15px; border: 2px solid #e9ecef; border-radius: 8px; cursor: pointer; margin-bottom: 10px;" class="reset-option">
                                    <input type="radio" name="resetType" value="immediate" style="margin-right: 12px;">
                                    <div>
                                        <strong style="display: block; color: #002b5c;">Immediate Reset (Admin/Staff Only)</strong>
                                        <small style="color: #666;">Generate new passwords and send via email immediately</small>
                                    </div>
                                </label>
                                
                                <label style="display: flex; align-items: center; padding: 15px; border: 2px solid #e9ecef; border-radius: 8px; cursor: pointer;" class="reset-option">
                                    <input type="radio" name="resetType" value="request" style="margin-right: 12px;">
                                    <div>
                                        <strong style="display: block; color: #002b5c;">Create Reset Request (Organizations)</strong>
                                        <small style="color: #666;">For student organizations - they must request reset through proper channels</small>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" onclick="closePasswordResetModal(false)">Cancel</button>
                            <button type="button" class="btn btn-primary" onclick="confirmPasswordReset()">Proceed</button>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            
            // Add event listeners
            window.closePasswordResetModal = function(result) {
                document.getElementById('passwordResetModal').remove();
                resolve(result);
            };
            
            window.confirmPasswordReset = function() {
                const selectedType = document.querySelector('input[name="resetType"]:checked');
                if (!selectedType) {
                    showNotification('warning', 'Please select a reset method');
                    return;
                }
                closePasswordResetModal(selectedType.value);
            };
            
            // Style the radio options
            document.querySelectorAll('.reset-option').forEach(label => {
                label.addEventListener('click', function() {
                    document.querySelectorAll('.reset-option').forEach(l => l.style.borderColor = '#e9ecef');
                    this.style.borderColor = '#007bff';
                });
            });
        });
    }

    // Utility functions
    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        return new Date(dateString).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }

    function showNotification(type, message) {
        // Remove any existing notification
        const existingNotification = document.getElementById('notification');
        if (existingNotification) {
            existingNotification.remove();
        }
        
        // Create notification container
        const notification = document.createElement('div');
        notification.id = 'notification';
        
        // Define styles and icons based on type
        const config = {
            success: {
                bg: 'linear-gradient(135deg, #28a745 0%, #20c997 100%)',
                border: '#1e7e34',
                icon: '✓',
                title: 'Success'
            },
            error: {
                bg: 'linear-gradient(135deg, #dc3545 0%, #c82333 100%)',
                border: '#bd2130',
                icon: '✕',
                title: 'Error'
            },
            warning: {
                bg: 'linear-gradient(135deg, #ffc107 0%, #e0a800 100%)',
                border: '#d39e00',
                icon: '⚠',
                title: 'Warning',
                textColor: '#856404'
            },
            info: {
                bg: 'linear-gradient(135deg, #17a2b8 0%, #138496 100%)',
                border: '#117a8b',
                icon: 'ℹ',
                title: 'Info'
            }
        };
        
        const settings = config[type] || config.info;
        const textColor = settings.textColor || '#ffffff';
        
        notification.style.cssText = `
            position: fixed;
            top: 24px;
            right: 24px;
            min-width: 320px;
            max-width: 420px;
            background: ${settings.bg};
            border-left: 4px solid ${settings.border};
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15), 0 4px 8px rgba(0, 0, 0, 0.1);
            z-index: 9999;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        `;
        
        notification.innerHTML = `
            <div style="display: flex; align-items: flex-start; padding: 16px 18px; gap: 14px;">
                <div style="
                    width: 32px;
                    height: 32px;
                    border-radius: 50%;
                    background: rgba(255,255,255,0.25);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 16px;
                    font-weight: bold;
                    color: ${textColor};
                    flex-shrink: 0;
                ">${settings.icon}</div>
                <div style="flex: 1; min-width: 0;">
                    <div style="
                        font-weight: 600;
                        font-size: 14px;
                        color: ${textColor};
                        margin-bottom: 4px;
                        letter-spacing: 0.3px;
                    ">${settings.title}</div>
                    <div style="
                        font-size: 13px;
                        color: ${textColor};
                        opacity: 0.95;
                        line-height: 1.5;
                        word-wrap: break-word;
                    ">${escapeHtml(message)}</div>
                </div>
                <button onclick="this.closest('#notification').remove()" style="
                    background: rgba(255,255,255,0.2);
                    border: none;
                    color: ${textColor};
                    font-size: 18px;
                    cursor: pointer;
                    padding: 4px 8px;
                    border-radius: 4px;
                    line-height: 1;
                    transition: background 0.2s;
                    flex-shrink: 0;
                " onmouseover="this.style.background='rgba(255,255,255,0.35)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">&times;</button>
            </div>
            <div id="notification-progress" style="
                height: 3px;
                background: rgba(255,255,255,0.4);
                width: 100%;
                transition: width linear;
            "></div>
        `;
        
        document.body.appendChild(notification);
        
        // Animate in
        requestAnimationFrame(() => {
            notification.style.opacity = '1';
            notification.style.transform = 'translateX(0)';
        });
        
        // Start progress bar countdown
        const progressBar = document.getElementById('notification-progress');
        const duration = type === 'error' ? 8000 : 5000; // Errors stay longer
        
        if (progressBar) {
            progressBar.style.transitionDuration = duration + 'ms';
            requestAnimationFrame(() => {
                progressBar.style.width = '0%';
            });
        }
        
        // Auto hide
        setTimeout(() => {
            if (notification && notification.parentNode) {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (notification && notification.parentNode) {
                        notification.remove();
                    }
                }, 400);
            }
        }, duration);
    }

    // Helper function to clear persistent error banners
    function clearErrorBanners() {
        try {
            const errorBanners = document.querySelectorAll('.alert-error, .alert-danger');
            if (errorBanners) {
                errorBanners.forEach(banner => {
                    if (banner) {
                        banner.style.display = 'none';
                    }
                });
            }
        } catch (error) {
            console.debug('clearErrorBanners:', error);
        }
    }

    // Individual user actions
    async function toggleUserStatus(userId, currentStatus) {
        const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
        const action = newStatus === 'active' ? 'activate' : 'deactivate';
        
        if (!confirm(`${action.charAt(0).toUpperCase() + action.slice(1)} this user account?`)) {
            return;
        }
        
        try {
            const response = await fetch(`/admin/users/${userId}/toggle-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    status: newStatus
                })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', `User successfully ${action}d`);
                await refreshCurrentTab();
            } else {
                throw new Error(result.message || `Failed to ${action} user`);
            }
        } catch (error) {
            console.error(`Toggle status error:`, error);
            showNotification('error', `Failed to ${action} user: ${error.message}`);
        }
    }

    async function resetUserPassword(userId) {
        // Get user info first to determine reset method
        try {
            const userResponse = await fetch(`/admin/users/${userId}/info`);
            const userData = await userResponse.json();
            
            if (!userData.success) {
                throw new Error('Failed to get user information');
            }
            
            const user = userData.data;
            const isOrganization = user.user_role === 'organization';
            
            let resetMethod;
            if (isOrganization) {
                resetMethod = await showPasswordResetDialog(1);
                if (!resetMethod) return;
            } else {
                // For admin/staff, ask for confirmation
                if (!confirm(`Reset password for ${user.complete_name}? A new password will be generated and sent via email.`)) {
                    return;
                }
                resetMethod = 'immediate';
            }
            
            const response = await fetch(`/admin/users/${userId}/reset-password`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    reset_type: resetMethod
                })
            });

            const result = await response.json();
            if (result.success) {
                if (resetMethod === 'immediate') {
                    showNotification('success', 'Password reset successfully. New password sent via email.');
                } else {
                    showNotification('success', 'Password reset request created. User will be notified to request reset through proper channels.');
                }
                await refreshCurrentTab();
            } else {
                throw new Error(result.message || 'Password reset failed');
            }
        } catch (error) {
            console.error('Password reset error:', error);
            showNotification('error', `Failed to reset password: ${error.message}`);
        }
    }

    async function refreshAllTables() {
        await Promise.all([
            fetchCoSASStaff(),
            fetchPendingApprovals(),
            fetchAllUsers(),
            fetchPasswordRequests()
        ]);
    }

    // Handle section visibility based on active menu
    function handleSectionVisibility() {
        // Get section from URL parameter directly
        const urlParams = new URLSearchParams(window.location.search);
        const urlSection = urlParams.get('section');
        const currentSection = urlSection || (typeof getCurrentSasSection === 'function' ? getCurrentSasSection() : 'dashboard');
        
        console.log('handleSectionVisibility - currentSection:', currentSection, 'from URL:', urlSection);
        
        // Hide all dashboard sections
        const allSections = document.querySelectorAll('.dashboard-content');
        allSections.forEach(section => {
            section.style.display = 'none';
        });
        
        // Show the active section
        const activeSection = document.getElementById(currentSection);
        console.log('Looking for element with id:', currentSection, 'Found:', activeSection ? 'YES' : 'NO');
        
        if (activeSection) {
            activeSection.style.display = 'block';
            
            // Initialize section-specific functionality
            switch(currentSection) {
                case 'organizations':
                    if (typeof fetchOrganizations === 'function') {
                        fetchOrganizations();
                    }
                    if (typeof initOrganizationManagement === 'function') {
                        initOrganizationManagement();
                    }
                    break;
                case 'approvals':
                    // Initialize approvals section
                    console.log('Initializing approvals management...');
                    if (typeof initApprovalsManagement === 'function') {
                        initApprovalsManagement();
                    }
                    break;
                case 'users':
                    // Data loading is now manual - use refresh buttons
                    console.log('Users section initialized - use refresh button to load data');
                    break;
            }
        } else {
            console.warn('Section element not found for:', currentSection);
        }
        
        console.log('Section visibility updated:', currentSection, 'Active section:', activeSection ? 'found' : 'not found');
    }

    // Initialize everything when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        try {
            initSystemToggle();
            initTabs();
            initBulkOperations();
            
            // Load initial data for the active tab (Co-SAS Staff)
            fetchCoSASStaff();
            
            // Setup modal event listeners
            const btnNewCoSAS = document.getElementById('btnNewCoSAS');
            const coSASModalClose = document.getElementById('coSASModalClose');
            const approvalModalClose = document.getElementById('approvalModalClose');
            const coSASForm = document.getElementById('coSASForm');
            const btnNewOrg = document.getElementById('btnNewOrg');
            const orgModalClose = document.getElementById('orgModalClose');
            
            if (btnNewCoSAS) {
                btnNewCoSAS.addEventListener('click', openCoSASModal);
            }
            
            if (coSASModalClose) {
                coSASModalClose.addEventListener('click', closeCoSASModal);
            }
            
            if (approvalModalClose) {
                approvalModalClose.addEventListener('click', closeApprovalModal);
            }
            
            // Co-SAS form submission
            if (coSASForm) {
                coSASForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const payload = Object.fromEntries(formData);
            
            // Handle permissions array
            const permissions = Array.from(document.querySelectorAll('input[name="permissions[]"]:checked'))
                .map(cb => cb.value);
            payload.permissions = permissions;
            
            try {
                const response = await fetch('/admin/co-sas/create', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();
                if (result.success) {
                    showNotification('success', 'Co-SAS staff member created successfully');
                    closeCoSASModal();
                    await fetchCoSASStaff();
                } else {
                    throw new Error(result.message);
                }
            } catch (error) {
                    showNotification('error', `Failed to create Co-SAS staff: ${error.message}`);
                }
            });
            }
            
            // Data loading is now manual to prevent errors on page load
            console.log('Dashboard initialized - use refresh buttons to load data manually');
            
            // Initialize organization management
            initOrganizationManagement();
            
            // Check for force dashboard flag from login
            <?php if(session('force_dashboard')): ?>
            // Clear any stored section and force dashboard
            localStorage.setItem('activeSasSection', 'dashboard');
            // Update URL to remove any section parameter
            const url = new URL(window.location);
            url.searchParams.delete('section');
            window.history.replaceState({}, '', url);
            <?php endif; ?>
            
            // Handle section visibility on page load
            handleSectionVisibility();
            
            // Call again after a short delay to ensure all elements are ready
            setTimeout(handleSectionVisibility, 100);
            
            // Listen for menu changes
            window.addEventListener('sasMenuChanged', function(event) {
                handleSectionVisibility();
            });
            
            // Setup organization modal event listeners
            if (btnNewOrg) {
                btnNewOrg.addEventListener('click', openNewOrganizationModal);
            }
            
            if (orgModalClose) {
                orgModalClose.addEventListener('click', closeOrganizationModal);
            }
        } catch (error) {
            console.debug('DOMContentLoaded initialization error:', error);
        }
        
        // Handle hash navigation for backward compatibility
        if (window.location.hash === '#users') {
            // Update URL to use section parameter instead
            const url = new URL(window.location);
            url.searchParams.set('section', 'users');
            url.hash = '';
            window.history.replaceState({}, '', url);
            
            const el = document.getElementById('usersSection');
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                el.style.transition = 'box-shadow 0.3s';
                el.style.boxShadow = '0 0 0 4px rgba(102,126,234,0.12)';
                setTimeout(() => el.style.boxShadow = '', 2000);
            }
        }
    });

    // ==========================
    // Organizations Management JS
    // ==========================
    let currentOrganizationId = null;

    // Fetch and display organizations from database
    async function fetchOrganizationsBasic() {
        try {
            const response = await fetch('/admin/organizations/list');
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            
            const tbody = document.querySelector('#organizationsTable tbody');
            tbody.innerHTML = '';
            
            // Update organization stats
            updateOrganizationStats(data.stats || {});
            
            if (data.success && data.data && data.data.length > 0) {
                data.data.forEach(org => {
                    const row = createOrganizationRow(org);
                    tbody.appendChild(row);
                });
                
                showNotification('success', `Loaded ${data.data.length} organizations from database`);
            } else {
                tbody.innerHTML = '<tr><td colspan="9" class="text-center">No organizations found in database</td></tr>';
                showNotification('info', 'No organizations found in the database');
            }
        } catch (error) {
            console.error('Error fetching organizations from database:', error);
            showNotification('error', 'Failed to load organizations from database. Using sample data.');
            
            // Show sample data if API fails
            loadSampleOrganizations();
        }
    }

    // Update organization statistics
    function updateOrganizationStats(stats) {
        document.getElementById('activeOrgsCount').textContent = stats.active || 0;
        document.getElementById('pendingOrgsCount').textContent = stats.pending || 0;
        document.getElementById('totalMembersCount').textContent = stats.totalMembers || 0;
        document.getElementById('suspendedOrgsCount').textContent = stats.suspended || 0;
        const accreditedEl = document.getElementById('accreditedOrgsCount');
        if (accreditedEl) accreditedEl.textContent = stats.accredited || 0;
    }

    // Create organization table row
    function createOrganizationRow(org) {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="checkbox" class="org-select" data-org-id="${org.id || org.orgs_id}"></td>
            <td>
                <div class="org-name">
                    <strong>${org.name || org.orgs_name}</strong>
                    <small>${org.acronym || org.orgs_acronym || 'N/A'}</small>
                </div>
            </td>
            <td><span class="type-badge ${(org.type || org.orgs_type || 'general').toLowerCase()}">${org.type || org.orgs_type || 'General'}</span></td>
            <td>${org.president || org.president_name || 'N/A'}</td>
            <td>${org.adviser || org.adviser_name || 'N/A'}</td>
            <td>${org.member_count || org.members || '0'}</td>
            <td><span class="status-badge ${org.status || org.orgs_status || 'active'}">${org.status || org.orgs_status || 'active'}</span></td>
            <td>${formatDate(org.founded_date || org.orgs_created_at || org.created_at)}</td>
            <td class="action-buttons">
                <button class="btn btn-xs btn-primary" onclick="viewOrganizationAccount('${org.id || org.orgs_id}')">
                    View Account
                </button>
                <button class="btn btn-xs btn-warning" onclick="updateOrganizationAccount('${org.id || org.orgs_id}')">
                    Update Account
                </button>
            </td>
        `;
        return tr;
    }

    // Load sample organizations data (fallback)
    function loadSampleOrganizations() {
        const sampleOrgs = [
            {
                orgs_id: 1,
                orgs_name: 'Student Council',
                orgs_acronym: 'SC',
                orgs_type: 'Academic',
                orgs_status: 'active',
                president_name: 'John Doe',
                adviser_name: 'Dr. Jane Smith',
                members: 25,
                orgs_created_at: '2024-01-15'
            },
            {
                orgs_id: 2,
                orgs_name: 'Computer Science Society',
                orgs_acronym: 'CSS',
                orgs_type: 'Academic',
                orgs_status: 'active',
                president_name: 'Alice Johnson',
                adviser_name: 'Prof. Bob Wilson',
                members: 18,
                orgs_created_at: '2024-02-01'
            },
            {
                orgs_id: 3,
                orgs_name: 'Cultural Arts Society',
                orgs_acronym: 'CAS',
                orgs_type: 'Cultural',
                orgs_status: 'pending',
                president_name: 'Maria Garcia',
                adviser_name: 'Ms. Sarah Lee',
                members: 12,
                orgs_created_at: '2024-10-15'
            },
            {
                orgs_id: 4,
                orgs_name: 'Environmental Club',
                orgs_acronym: 'EC',
                orgs_type: 'Service',
                orgs_status: 'active',
                president_name: 'David Chen',
                adviser_name: 'Dr. Emily Brown',
                members: 22,
                orgs_created_at: '2024-03-10'
            },
            {
                orgs_id: 5,
                orgs_name: 'Basketball Team',
                orgs_acronym: 'BBT',
                orgs_type: 'Sports',
                orgs_status: 'suspended',
                president_name: 'Mike Thompson',
                adviser_name: 'Coach Anderson',
                members: 15,
                orgs_created_at: '2023-12-05'
            }
        ];

        const tbody = document.querySelector('#organizationsTable tbody');
        tbody.innerHTML = '';
        
        // Update stats
        const stats = {
            active: sampleOrgs.filter(o => o.orgs_status === 'active').length,
            pending: sampleOrgs.filter(o => o.orgs_status === 'pending').length,
            suspended: sampleOrgs.filter(o => o.orgs_status === 'suspended').length,
            totalMembers: sampleOrgs.reduce((sum, o) => sum + (o.members || 0), 0)
        };
        updateOrganizationStats(stats);
        
        sampleOrgs.forEach(org => {
            const row = createOrganizationRow(org);
            tbody.appendChild(row);
        });
    }

    // View organization details from database
    async function viewOrganization(orgId) {
        currentOrganizationId = orgId;
        
        try {
            const response = await fetch(`/admin/organizations/${orgId}`);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            
            if (data.success && data.data) {
                populateOrganizationModal(data.data);
                document.getElementById('organizationModal').style.display = 'flex';
                showNotification('success', 'Organization details loaded successfully');
            } else {
                throw new Error(data.message || 'Failed to fetch organization details');
            }
        } catch (error) {
            console.error('Error loading organization details:', error);
            showNotification('error', 'Failed to load organization details');
        }
    }

    // Populate organization modal with data
    function populateOrganizationModal(org) {
        document.getElementById('orgName').textContent = org.name || org.orgs_name || 'Unknown Organization';
        document.getElementById('orgAcronym').textContent = org.acronym || org.orgs_acronym || 'N/A';
        document.getElementById('orgType').textContent = org.type || org.orgs_type || 'General';
        document.getElementById('orgFounded').textContent = formatDate(org.founded_date || org.orgs_created_at) || 'Unknown';
        document.getElementById('orgEmail').textContent = org.email || org.contact_email || 'N/A';
        document.getElementById('orgPhone').textContent = org.phone || org.contact_number || 'N/A';
        document.getElementById('orgPresident').textContent = org.president || org.president_name || 'N/A';
        document.getElementById('orgVicePresident').textContent = org.vice_president || 'N/A';
        document.getElementById('orgSecretary').textContent = org.secretary || 'N/A';
        document.getElementById('orgTreasurer').textContent = org.treasurer || 'N/A';
        document.getElementById('orgAdviser').textContent = org.adviser || org.adviser_name || 'N/A';
        document.getElementById('orgDepartment').textContent = org.department || org.college || 'N/A';
        document.getElementById('orgMemberCount').textContent = org.member_count || org.members || '0';
        document.getElementById('orgActiveMemberCount').textContent = org.active_members || org.members || '0';
        document.getElementById('orgDescription').textContent = org.description || org.mission || 'No description available.';
        
        // Update status badge
        const statusBadge = document.getElementById('orgStatusBadge');
        const status = org.status || org.orgs_status || 'active';
        statusBadge.textContent = status;
        statusBadge.className = `status-badge ${status}`;
        
        // Handle logo
        const logoImg = document.getElementById('orgLogoImg');
        const logoPlaceholder = document.getElementById('orgLogoPlaceholder');
        
        if (org.logo_path || org.logo) {
            logoImg.src = org.logo_path || org.logo;
            logoImg.style.display = 'block';
            logoPlaceholder.style.display = 'none';
        } else {
            logoImg.style.display = 'none';
            logoPlaceholder.style.display = 'flex';
        }
        
        // Show/hide buttons based on status
        const approveBtn = document.getElementById('approveOrgBtn');
        if (status === 'pending') {
            approveBtn.style.display = 'inline-flex';
        } else {
            approveBtn.style.display = 'none';
        }
    }

    // View Organization Account function
    function viewOrganizationAccount(orgId) {
        // Show organization account details in a modal
        showOrganizationDetailsModal(orgId);
    }

    // Update Organization Account function  
    function updateOrganizationAccount(orgId) {
        // Open edit modal for organization account updates
        editOrganization(orgId);
    }

    // Show organization details in a modal
    async function showOrganizationDetailsModal(orgId) {
        try {
            const response = await fetch(`/admin/organizations/${orgId}`);
            const data = await response.json();
            
            if (data.success) {
                const org = data.data;
                const modalContent = `
                    <div class="organization-details">
                        <h4>Organization Account Details</h4>
                        <div class="detail-row"><strong>Name:</strong> ${org.name || org.orgs_name || 'N/A'}</div>
                        <div class="detail-row"><strong>Acronym:</strong> ${org.acronym || org.orgs_acronym || 'N/A'}</div>
                        <div class="detail-row"><strong>Type:</strong> ${org.type || org.orgs_type || 'N/A'}</div>
                        <div class="detail-row"><strong>Email:</strong> ${org.email || org.contact_email || 'N/A'}</div>
                        <div class="detail-row"><strong>Phone:</strong> ${org.phone || org.contact_number || 'N/A'}</div>
                        <div class="detail-row"><strong>President:</strong> ${org.president || org.president_name || 'N/A'}</div>
                        <div class="detail-row"><strong>Adviser:</strong> ${org.adviser || org.adviser_name || 'N/A'}</div>
                        <div class="detail-row"><strong>Department:</strong> ${org.department || org.college || 'N/A'}</div>
                        <div class="detail-row"><strong>Members:</strong> ${org.member_count || org.members || '0'}</div>
                        <div class="detail-row"><strong>Status:</strong> ${org.status || org.orgs_status || 'active'}</div>
                        <div class="detail-row"><strong>Founded:</strong> ${org.founded_date ? new Date(org.founded_date).toLocaleDateString() : (org.orgs_created_at ? new Date(org.orgs_created_at).toLocaleDateString() : 'N/A')}</div>
                        <div class="detail-row"><strong>Description:</strong> ${org.description || org.mission || 'No description available'}</div>
                    </div>
                `;
                
                // Create and show modal
                const modal = document.createElement('div');
                modal.className = 'modal-overlay';
                modal.innerHTML = `
                    <div class="modal-content">
                        ${modalContent}
                        <div class="modal-buttons">
                            <button class="btn btn-secondary" onclick="this.closest('.modal-overlay').remove()">Close</button>
                        </div>
                    </div>
                `;
                document.body.appendChild(modal);
            } else {
                showNotification('error', 'Failed to load organization details');
            }
        } catch (error) {
            console.error('Error loading organization details:', error);
            showNotification('error', 'Error loading organization details');
        }
    }

    // Edit Organization function (if not already exists)
    function editOrganization(orgId) {
        // For now, show notification - can be enhanced later
        showNotification('info', 'Organization account update functionality will be available soon');
    }

    // Get sample organization data (fallback)
    function getSampleOrganizationData(orgId) {
        const sampleData = {
            1: {
                orgs_name: 'Student Council',
                orgs_acronym: 'SC',
                orgs_type: 'Academic',
                orgs_status: 'active',
                president_name: 'John Doe',
                adviser_name: 'Dr. Jane Smith',
                members: 25,
                contact_email: 'sc@university.edu',
                contact_number: '(555) 123-4567',
                description: 'The Student Council serves as the voice of the student body, representing student interests and organizing campus-wide events.',
                orgs_created_at: '2024-01-15',
                department: 'Student Affairs'
            },
            2: {
                orgs_name: 'Computer Science Society',
                orgs_acronym: 'CSS',
                orgs_type: 'Academic',
                orgs_status: 'active',
                president_name: 'Alice Johnson',
                adviser_name: 'Prof. Bob Wilson',
                members: 18,
                contact_email: 'css@university.edu',
                contact_number: '(555) 234-5678',
                description: 'A community for computer science students to learn, collaborate, and advance their technical skills through workshops and projects.',
                orgs_created_at: '2024-02-01',
                department: 'College of Engineering'
            }
        };
        
        return sampleData[orgId] || sampleData[1];
    }

    // Open new organization modal
    function openNewOrganizationModal() {
        showNotification('info', 'New organization registration functionality coming soon');
    }

    // Close organization modal
    function closeOrganizationModal() {
        document.getElementById('organizationModal').style.display = 'none';
        currentOrganizationId = null;
    }

    // Approve organization
    async function approveOrganization(orgId = null) {
        const targetOrgId = orgId || currentOrganizationId;
        if (!targetOrgId) return;
        
        if (!confirm('Approve this organization? This will activate their account and grant full access.')) {
            return;
        }
        
        try {
            const response = await fetch(`/admin/organizations/${targetOrgId}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', 'Organization approved successfully');
                if (currentOrganizationId) closeOrganizationModal();
                await fetchOrganizations();
            } else {
                throw new Error(result.message || 'Approval failed');
            }
        } catch (error) {
            console.error('Approve organization error:', error);
            showNotification('error', `Failed to approve organization: ${error.message}`);
        }
    }

    // Suspend organization
    async function suspendOrganization(orgId = null) {
        const targetOrgId = orgId || currentOrganizationId;
        if (!targetOrgId) return;
        
        const reason = prompt('Enter reason for suspension:');
        if (!reason) return;
        
        try {
            const response = await fetch(`/admin/organizations/${targetOrgId}/suspend`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ reason })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', 'Organization suspended successfully');
                if (currentOrganizationId) closeOrganizationModal();
                await fetchOrganizations();
            } else {
                throw new Error(result.message || 'Suspension failed');
            }
        } catch (error) {
            console.error('Suspend organization error:', error);
            showNotification('error', `Failed to suspend organization: ${error.message}`);
        }
    }

    // Toggle organization status
    async function toggleOrganizationStatus(orgId, currentStatus) {
        const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
        const action = newStatus === 'active' ? 'activate' : 'deactivate';
        
        if (!confirm(`${action.charAt(0).toUpperCase() + action.slice(1)} this organization?`)) {
            return;
        }
        
        try {
            const response = await fetch(`/admin/organizations/${orgId}/toggle-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ status: newStatus })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', `Organization ${action}d successfully`);
                await fetchOrganizations();
            } else {
                throw new Error(result.message || `Failed to ${action} organization`);
            }
        } catch (error) {
            console.error(`Toggle organization status error:`, error);
            showNotification('error', `Failed to ${action} organization: ${error.message}`);
        }
    }

    // Edit organization
    function editOrganization(orgId = null) {
        const targetOrgId = orgId || currentOrganizationId;
        showNotification('info', 'Edit organization functionality coming soon');
    }

    // Bulk operations for organizations
    async function bulkApproveOrganizations() {
        const selectedOrgs = getSelectedOrganizations();
        if (selectedOrgs.length === 0) {
            showNotification('warning', 'Please select organizations to approve');
            return;
        }

        if (!confirm(`Approve ${selectedOrgs.length} selected organization(s)?`)) {
            return;
        }

        try {
            const response = await fetch('/admin/organizations/bulk-approve', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    organization_ids: selectedOrgs
                })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', result.message || `${selectedOrgs.length} organization(s) approved successfully`);
                clearOrganizationSelections();
                await fetchOrganizations();
            } else {
                throw new Error(result.message || 'Bulk approval failed');
            }
        } catch (error) {
            console.error('Bulk approve error:', error);
            showNotification('error', `Failed to approve organizations: ${error.message}`);
        }
    }

    async function bulkSuspendOrganizations() {
        const selectedOrgs = getSelectedOrganizations();
        if (selectedOrgs.length === 0) {
            showNotification('warning', 'Please select organizations to suspend');
            return;
        }

        const reason = prompt('Enter reason for suspending selected organizations:');
        if (!reason || reason.trim() === '') {
            showNotification('warning', 'Suspension reason is required');
            return;
        }

        if (!confirm(`Suspend ${selectedOrgs.length} selected organization(s)?`)) {
            return;
        }

        try {
            const response = await fetch('/admin/organizations/bulk-suspend', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    organization_ids: selectedOrgs,
                    reason: reason
                })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', result.message || `${selectedOrgs.length} organization(s) suspended successfully`);
                clearOrganizationSelections();
                await fetchOrganizations();
            } else {
                throw new Error(result.message || 'Bulk suspension failed');
            }
        } catch (error) {
            console.error('Bulk suspend error:', error);
            showNotification('error', `Failed to suspend organizations: ${error.message}`);
        }
    }

    async function bulkActivateOrganizations() {
        const selectedOrgs = getSelectedOrganizations();
        if (selectedOrgs.length === 0) {
            showNotification('warning', 'Please select organizations to activate');
            return;
        }

        if (!confirm(`Activate ${selectedOrgs.length} selected organization(s)?`)) {
            return;
        }

        try {
            const response = await fetch('/admin/organizations/bulk-activate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    organization_ids: selectedOrgs
                })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', result.message || `${selectedOrgs.length} organization(s) activated successfully`);
                clearOrganizationSelections();
                await fetchOrganizations();
            } else {
                throw new Error(result.message || 'Bulk activation failed');
            }
        } catch (error) {
            console.error('Bulk activate error:', error);
            showNotification('error', `Failed to activate organizations: ${error.message}`);
        }
    }

    function exportOrganizations() {
        const selectedOrgs = getSelectedOrganizations();
        if (selectedOrgs.length === 0) {
            showNotification('warning', 'Please select organizations to export');
            return;
        }

        showNotification('info', 'Export functionality coming soon');
    }

    // Helper functions for organizations
    function getSelectedOrganizations() {
        const checkboxes = document.querySelectorAll('#organizationsTable .org-select:checked');
        return Array.from(checkboxes).map(cb => cb.dataset.orgId);
    }

    function clearOrganizationSelections() {
        const allCheckboxes = document.querySelectorAll('.org-select, #selectAllOrgs');
        allCheckboxes.forEach(cb => cb.checked = false);
        updateOrganizationBulkActions();
    }

    function updateOrganizationBulkActions() {
        const orgsSelected = document.querySelectorAll('#organizationsTable .org-select:checked').length;
        document.getElementById('orgsBulkActions').style.display = orgsSelected > 0 ? 'flex' : 'none';
    }

    // Initialize user management
    function initUserManagement() {
        console.log('Initializing user management...');
        
        // Initialize tab switching for user management
        const userTabButtons = document.querySelectorAll('#users .tab-button');
        const userTabContents = document.querySelectorAll('#users .tab-content');
        
        userTabButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetTab = this.getAttribute('data-tab');
                
                // Remove active class from all tab buttons
                userTabButtons.forEach(btn => btn.classList.remove('active'));
                // Add active class to clicked button
                this.classList.add('active');
                
                // Hide all tab contents
                userTabContents.forEach(content => content.classList.remove('active'));
                // Show target tab content
                const targetContent = document.getElementById(targetTab);
                if (targetContent) {
                    targetContent.classList.add('active');
                }
                
                // Load advisers when Advisers List tab is clicked
                if (targetTab === 'all-users') {
                    loadAdvisersList();
                }
                
                // Load approved organizations when Organizations tab is clicked
                if (targetTab === 'organization-requests') {
                    loadApprovedOrganizations();
                }
            });
        });
        
        // Initialize Add Co-SAS Staff button
        const addCoSASBtn = document.getElementById('btnNewCoSAS');
        if (addCoSASBtn) {
            addCoSASBtn.addEventListener('click', function() {
                openCoSASModal();
            });
        }
        
        // Initialize adviser search
        const adviserSearch = document.getElementById('adviserSearch');
        if (adviserSearch) {
            adviserSearch.addEventListener('input', function() {
                filterAdvisersList(this.value.toLowerCase());
            });
        }
        
        // Initialize user account form submission
        const userAccountForm = document.getElementById('userAccountForm');
        if (userAccountForm) {
            userAccountForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                const userId = formData.get('user_id');
                
                if (!userId) {
                    showNotification('error', 'User ID is required');
                    return;
                }
                
                try {
                    const response = await fetch(`/admin/users/${userId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            complete_name: formData.get('complete_name'),
                            username: formData.get('username'),
                            user_email: formData.get('email'),
                            user_role: formData.get('role'),
                            department: formData.get('department'),
                            account_status: formData.get('account_status')
                        })
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        showNotification('success', 'User account updated successfully');
                        closeUserAccountModal();
                        
                        // Refresh the appropriate data table
                        await fetchAllUsers();
                        await fetchCoSASStaff();
                    } else {
                        showNotification('error', result.message || 'Failed to update user account');
                    }
                } catch (error) {
                    console.error('Error updating user account:', error);
                    showNotification('error', 'Failed to update user account');
                }
            });
        }

        // Initialize Co-SAS form submission
        const addCoSASForm = document.getElementById('addCoSASForm');
        if (addCoSASForm) {
            let isSubmitting = false;
            addCoSASForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Prevent multiple rapid submissions
                if (isSubmitting) {
                    console.log('Form submission already in progress, ignoring...');
                    return;
                }
                
                isSubmitting = true;
                submitCoSASForm().finally(() => {
                    // Reset submission flag after completion
                    setTimeout(() => {
                        isSubmitting = false;
                    }, 1000); // 1 second cooldown
                });
            });
        }
        
        // Initialize user data loading (you can expand this)
        // loadUserData();
    }

    // Co-SAS Staff Management Functions
    function openCoSASModal() {
        const modal = document.getElementById('addCoSASModal');
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
            
            // Focus on first input
            setTimeout(() => {
                const nameInput = document.getElementById('cosasName');
                if (nameInput) nameInput.focus();
            }, 100);
        }
    }

    // Load and display advisers list
    async function loadAdvisersList() {
        try {
            // Fetch advisers from the database
            const response = await fetch('/admin/users/list', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            if (!response.ok) {
                throw new Error('Failed to fetch staff data');
            }

            const data = await response.json();

            if (data.success && data.data.length > 0) {
                displayAdvisersList(data.data);
            } else {
                const tbody = document.querySelector('#allUsersTable tbody');
                tbody.innerHTML = '<tr><td colspan="8" class="text-center">No advisers found</td></tr>';
            }
        } catch (error) {
            console.error('Error loading advisers:', error);
            const tbody = document.querySelector('#allUsersTable tbody');
            tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger">Error loading staff list</td></tr>';
            showNotification('error', 'Failed to load staff: ' + error.message);
        }
    }

    // Display advisers in the table
    function displayAdvisersList(advisers) {
        const tbody = document.querySelector('#allUsersTable tbody');
        if (!tbody) {
            console.error('Advisers table not found');
            return;
        }

        tbody.innerHTML = '';

        if (!advisers || advisers.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center">No advisers found</td></tr>';
            return;
        }

        advisers.forEach((adviser, index) => {
            const row = document.createElement('tr');
            
            // Get user data
            const userId = adviser.user_id || '';
            const name = adviser.complete_name || 'N/A';
            const username = adviser.username || 'N/A';
            const email = adviser.user_email || 'N/A';
            const organization = adviser.organization || '—';
            const status = adviser.account_status || 'active';
            
            // Status badge
            const statusBadge = `<span class="status-badge ${status}">${status}</span>`;
            
            // Store adviser data for viewing
            window.adviserDetailsData = window.adviserDetailsData || {};
            window.adviserDetailsData[userId] = adviser;
            
            row.innerHTML = `
                <td>
                    <div><strong>${escapeHtml(name)}</strong></div>
                    <div class="text-muted small">@${escapeHtml(username)}</div>
                </td>
                <td>${escapeHtml(email)}</td>
                <td>${escapeHtml(organization)}</td>
                <td>${statusBadge}</td>
                <td class="action-buttons">
                    <button class="btn btn-xs btn-info" onclick="viewAdviserDetails('${userId}')" title="View Details">
                        <i class="fas fa-eye"></i> View
                    </button>
                </td>
            `;
            tbody.appendChild(row);
        });

        // Store advisers data for export and reference
        window.advisersData = advisers;
        
        console.log(`Loaded ${advisers.length} advisers`);
    }

    // View staff details from application
    async function viewStaffDetails(applicationId, staffType) {
        try {
            const response = await fetch(`/admin/organizations/applications/${applicationId}`);
            if (!response.ok) throw new Error('Failed to fetch application details');
            
            const application = await response.json();
            
            // Only advisers are fetched from applications
            const staffData = {
                name: application.adviser_name,
                email: application.adviser_email,
                department: application.adviser_department,
                organization: application.organization_name
            };
            
            const message = `
                <div style="text-align: left; padding: 20px;">
                    <h3 style="margin-top: 0; color: #2c3e50;">Adviser Information</h3>
                    <hr style="margin: 15px 0; border: none; border-top: 2px solid #3498db;">
                    <p><strong>Name:</strong> ${staffData.name}</p>
                    <p><strong>Email:</strong> ${staffData.email}</p>
                    <p><strong>Department:</strong> ${staffData.department}</p>
                    <p><strong>Organization:</strong> ${staffData.organization}</p>
                    <p style="margin-top: 20px; padding: 10px; background-color: #f8f9fa; border-left: 4px solid #3498db;">
                        <small><em>Note: Staff members can edit their own details after account creation.</em></small>
                    </p>
                </div>
            `;
            
            showNotification('info', message, {
                position: 'center',
                duration: 0,
                allowHtml: true,
                buttons: [{ text: 'Close', action: 'close' }]
            });
        } catch (error) {
            console.error('Error viewing staff details:', error);
            showNotification('error', 'Failed to load staff details. Please try again.');
        }
    }

    // Create staff account
    async function createStaffAccount(applicationId, staffType) {
        try {
            // First, fetch the application details to show credential preview
            const response = await fetch(`/admin/organizations/applications/${applicationId}`);
            if (!response.ok) throw new Error('Failed to fetch application details');
            
            const application = await response.json();
            
            // Only advisers are created from applications
            const staffName = application.adviser_name;
            const staffEmail = application.adviser_email;
            
            // Generate credentials preview
            const nameParts = staffName.toLowerCase().split(' ');
            const firstName = nameParts[0];
            const lastName = nameParts[nameParts.length - 1];
            const username = `${firstName}.${lastName}`;
            const password = `${lastName}.orgsync2025`;
            
            const message = `
                <div style="text-align: left; padding: 20px;">
                    <h3 style="margin-top: 0; color: #2c3e50;">Create Account for ${staffName}</h3>
                    <hr style="margin: 15px 0; border: none; border-top: 2px solid #3498db;">
                    <p><strong>Role:</strong> Adviser</p>
                    <p><strong>Email:</strong> ${staffEmail}</p>
                    <div style="margin: 20px 0; padding: 15px; background-color: #e8f5e9; border-radius: 5px;">
                        <p style="margin: 5px 0;"><strong>Generated Username:</strong> <code style="background-color: #c8e6c9; padding: 2px 6px; border-radius: 3px;">${username}</code></p>
                        <p style="margin: 5px 0;"><strong>Default Password:</strong> <code style="background-color: #c8e6c9; padding: 2px 6px; border-radius: 3px;">${password}</code></p>
                    </div>
                    <p style="padding: 10px; background-color: #fff3cd; border-left: 4px solid #ffc107; margin: 15px 0;">
                        <small><strong>Note:</strong> The user can change their password upon first login.</small>
                    </p>
                    <p style="color: #666;"><small>An email with login credentials will be sent to ${staffEmail}</small></p>
                </div>
            `;
            
            showNotification('info', message, {
                position: 'center',
                duration: 0,
                allowHtml: true,
                buttons: [
                    { 
                        text: 'Cancel', 
                        action: 'close',
                        className: 'btn-secondary'
                    },
                    { 
                        text: 'Create Account', 
                        action: async () => {
                            await performAccountCreation(applicationId, staffType);
                        },
                        className: 'btn-primary'
                    }
                ]
            });
        } catch (error) {
            console.error('Error preparing account creation:', error);
            showNotification('error', 'Failed to prepare account creation. Please try again.');
        }
    }

    // Perform the actual account creation
    async function performAccountCreation(applicationId, staffType) {
        try {
            const response = await fetch('/admin/staff-faculty/create-account', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    application_id: applicationId,
                    staff_type: staffType
                })
            });

            const result = await response.json();

            if (result.success) {
                showNotification('success', result.message || 'Adviser account created successfully!');
                // Reload the advisers list
                loadAdvisersList();
            } else {
                showNotification('error', result.message || 'Failed to create account. Please try again.');
            }
        } catch (error) {
            console.error('Error creating account:', error);
            showNotification('error', 'An error occurred while creating the account. Please try again.');
        }
    }

    // Send email to adviser
    function sendAdviserEmail(email) {
        const subject = prompt('Enter email subject:');
        if (!subject) return;
        
        window.location.href = `mailto:${email}?subject=${encodeURIComponent(subject)}`;
    }

    // Export advisers list
    function exportAdvisersList() {
        if (!window.advisersData || window.advisersData.length === 0) {
            showNotification('warning', 'No advisers to export');
            return;
        }

        // Get selected advisers
        const selectedIndexes = Array.from(document.querySelectorAll('#allUsersTable .adviser-select:checked'))
            .map(checkbox => parseInt(checkbox.dataset.adviserIndex));

        const dataToExport = selectedIndexes.length > 0 
            ? selectedIndexes.map(i => window.advisersData[i])
            : window.advisersData;

        // Create CSV content
        const headers = ['Name', 'Email', 'Department', 'Organization'];
        const csvContent = [
            headers.join(','),
            ...dataToExport.map(adviser => 
                `"${adviser.name}","${adviser.email}","${adviser.department}","${adviser.organization || ''}"`
            )
        ].join('\n');

        // Download CSV
        const blob = new Blob([csvContent], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `advisers-list-${new Date().toISOString().split('T')[0]}.csv`;
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);

        showNotification('success', `Exported ${dataToExport.length} adviser(s)`);
    }

    // Filter advisers list by search term
    function filterAdvisersList(searchTerm) {
        const tbody = document.querySelector('#allUsersTable tbody');
        const rows = tbody.querySelectorAll('tr');

        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length > 1) {
                const name = cells[1].textContent.toLowerCase();
                const department = cells[2].textContent.toLowerCase();

                if (name.includes(searchTerm) || department.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    }

    // ===================================
    // Bulk Create Accounts Functionality
    // ===================================
    
    let bulkCreateAdvisers = [];
    let filteredBulkAdvisers = [];

    // Open bulk create accounts modal
    async function openBulkCreateAccountsModal() {
        const modal = document.getElementById('bulkCreateAccountsModal');
        const loadingIndicator = document.getElementById('bulkCreateLoadingIndicator');
        const content = document.getElementById('bulkCreateContent');
        const errorDiv = document.getElementById('bulkCreateError');
        
        modal.style.display = 'block';
        loadingIndicator.style.display = 'block';
        loadingIndicator.style.opacity = '1';
        content.style.display = 'none';
        content.style.opacity = '0';
        errorDiv.style.display = 'none';
        errorDiv.style.opacity = '0';
        
        try {
            // Fetch advisers from applications without accounts
            const response = await fetch('/admin/staff-faculty/from-applications', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            if (!response.ok) throw new Error('Failed to fetch advisers');
            
            const data = await response.json();
            
            if (data.success && data.data) {
                // Filter only advisers without accounts
                bulkCreateAdvisers = data.data.filter(adviser => !adviser.account_created);
                filteredBulkAdvisers = [...bulkCreateAdvisers];
                
                if (bulkCreateAdvisers.length === 0) {
                    // Fade out loading, fade in error
                    loadingIndicator.style.opacity = '0';
                    setTimeout(() => {
                        loadingIndicator.style.display = 'none';
                        errorDiv.style.display = 'block';
                        setTimeout(() => errorDiv.style.opacity = '1', 10);
                    }, 300);
                    document.getElementById('bulkCreateErrorMessage').textContent = 
                        'No advisers from applications found that need accounts created.';
                } else {
                    displayBulkCreateAdvisers(filteredBulkAdvisers);
                    // Fade out loading, fade in content
                    loadingIndicator.style.opacity = '0';
                    setTimeout(() => {
                        loadingIndicator.style.display = 'none';
                        content.style.display = 'block';
                        setTimeout(() => {
                            content.style.opacity = '1';
                            content.style.transform = 'translateY(0)';
                        }, 10);
                    }, 300);
                }
            } else {
                throw new Error(data.message || 'Failed to load advisers');
            }
        } catch (error) {
            console.error('Error loading advisers:', error);
            // Fade out loading, fade in error
            loadingIndicator.style.opacity = '0';
            setTimeout(() => {
                loadingIndicator.style.display = 'none';
                errorDiv.style.display = 'block';
                setTimeout(() => errorDiv.style.opacity = '1', 10);
            }, 300);
            document.getElementById('bulkCreateErrorMessage').textContent = 
                'Error loading advisers: ' + error.message;
        }
    }

    // Display advisers in bulk create modal
    function displayBulkCreateAdvisers(advisers) {
        const list = document.getElementById('advisersList');
        const totalCount = document.getElementById('totalAdviserCount');
        
        list.innerHTML = '';
        totalCount.textContent = advisers.length;
        
        if (advisers.length === 0) {
            list.innerHTML = '<div style="padding: 40px; text-align: center; color: #666;">No advisers found matching your search.</div>';
            return;
        }
        
        advisers.forEach((adviser, index) => {
            const item = document.createElement('div');
            item.className = 'bulk-create-item';
            item.style.cssText = `
                padding: 15px;
                border-bottom: 1px solid #e9ecef;
                display: flex;
                align-items: center;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                cursor: pointer;
            `;
            
            item.innerHTML = `
                <input type="checkbox" 
                       class="bulk-adviser-checkbox" 
                       data-index="${index}"
                       data-application-id="${adviser.application_id}"
                       style="margin-right: 15px; transform: scale(1.3); cursor: pointer; transition: all 0.2s ease;"
                       onchange="updateBulkCreateCount()">
                <div style="flex: 1;">
                    <div style="font-weight: 600; color: #002b5c; margin-bottom: 5px; transition: color 0.2s ease;">
                        ${escapeHtml(adviser.name)}
                    </div>
                    <div style="font-size: 13px; color: #666;">
                        <i class="fas fa-envelope" style="margin-right: 5px;"></i>
                        ${escapeHtml(adviser.email)}
                    </div>
                    <div style="font-size: 13px; color: #666; margin-top: 3px;">
                        <i class="fas fa-building" style="margin-right: 5px;"></i>
                        ${escapeHtml(adviser.department || 'N/A')} • 
                        ${escapeHtml(adviser.organization_name || 'N/A')}
                    </div>
                </div>
                <div style="text-align: right; margin-left: 15px;">
                    <div style="font-size: 12px; color: #666; margin-bottom: 3px;">Username</div>
                    <code style="background-color: #e8f5e9; padding: 3px 8px; border-radius: 3px; font-size: 13px; transition: all 0.2s ease;">
                        ${generateUsername(adviser.name)}
                    </code>
                </div>
            `;
            
            item.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#f8f9fa';
                this.style.transform = 'translateX(5px)';
                this.style.boxShadow = '0 2px 8px rgba(0,0,0,0.08)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.backgroundColor = 'transparent';
                this.style.transform = 'translateX(0)';
                this.style.boxShadow = 'none';
            });
            
            list.appendChild(item);
        });
        
        updateBulkCreateCount();
    }

    // Generate username from name
    function generateUsername(name) {
        const nameParts = name.toLowerCase().trim().split(' ');
        const firstName = nameParts[0];
        const lastName = nameParts[nameParts.length - 1];
        return `${firstName}.${lastName}`;
    }

    // Update selected count
    function updateBulkCreateCount() {
        const selectedCount = document.querySelectorAll('.bulk-adviser-checkbox:checked').length;
        document.getElementById('selectedAdviserCount').textContent = selectedCount;
        document.getElementById('bulkCreateBtn').disabled = selectedCount === 0;
    }

    // Select/deselect all advisers
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllCheckbox = document.getElementById('selectAllBulkCreate');
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                const checkboxes = document.querySelectorAll('.bulk-adviser-checkbox');
                checkboxes.forEach(cb => cb.checked = this.checked);
                updateBulkCreateCount();
            });
        }
        
        // Search functionality
        const searchInput = document.getElementById('bulkCreateSearch');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                filteredBulkAdvisers = bulkCreateAdvisers.filter(adviser => 
                    adviser.name.toLowerCase().includes(searchTerm) ||
                    adviser.email.toLowerCase().includes(searchTerm) ||
                    (adviser.department && adviser.department.toLowerCase().includes(searchTerm)) ||
                    (adviser.organization_name && adviser.organization_name.toLowerCase().includes(searchTerm))
                );
                displayBulkCreateAdvisers(filteredBulkAdvisers);
            });
        }
    });

    // Process bulk account creation
    async function processBulkCreateAccounts() {
        const selectedCheckboxes = Array.from(document.querySelectorAll('.bulk-adviser-checkbox:checked'));
        
        if (selectedCheckboxes.length === 0) {
            showNotification('warning', 'Please select at least one adviser to create an account for.');
            return;
        }
        
        const selectedAdvisers = selectedCheckboxes.map(cb => ({
            application_id: cb.dataset.applicationId,
            name: filteredBulkAdvisers[parseInt(cb.dataset.index)].name,
            email: filteredBulkAdvisers[parseInt(cb.dataset.index)].email
        }));
        
        // Confirm action
        const confirmMessage = `
            <div style="text-align: left; padding: 20px;">
                <h3 style="margin-top: 0; color: #002b5c;">Confirm Bulk Account Creation</h3>
                <p>You are about to create <strong>${selectedAdvisers.length}</strong> adviser account(s).</p>
                <p style="margin: 15px 0; padding: 10px; background-color: #fff3cd; border-left: 4px solid #ffc107;">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Important:</strong> This action will:
                </p>
                <ul style="margin: 10px 0; padding-left: 25px;">
                    <li>Generate unique usernames and passwords</li>
                    <li>Create user accounts in the system</li>
                    <li>Send email notifications with login credentials</li>
                </ul>
                <p>Do you want to continue?</p>
            </div>
        `;
        
        showNotification('info', confirmMessage, {
            position: 'center',
            duration: 0,
            allowHtml: true,
            buttons: [
                { text: 'Cancel', action: 'close', className: 'btn-secondary' },
                { 
                    text: `Create ${selectedAdvisers.length} Account(s)`, 
                    action: async () => {
                        await executeBulkAccountCreation(selectedAdvisers);
                    },
                    className: 'btn-success'
                }
            ]
        });
    }

    // Execute bulk account creation with progress tracking
    async function executeBulkAccountCreation(advisers) {
        const totalCount = advisers.length;
        let successCount = 0;
        let failCount = 0;
        const errors = [];
        
        // Show progress notification
        showNotification('info', `Creating ${totalCount} account(s)... Please wait.`, {
            duration: 0
        });
        
        // Disable the button to prevent double submission
        const bulkCreateBtn = document.getElementById('bulkCreateBtn');
        bulkCreateBtn.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
        bulkCreateBtn.disabled = true;
        bulkCreateBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Accounts...';
        bulkCreateBtn.style.opacity = '0.7';
        
        // Process accounts one by one to avoid overwhelming the server
        for (let i = 0; i < advisers.length; i++) {
            const adviser = advisers[i];
            
            try {
                const response = await fetch('/admin/staff-faculty/create-account', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        application_id: adviser.application_id,
                        staff_type: 'adviser'
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    successCount++;
                } else {
                    failCount++;
                    errors.push(`${adviser.name}: ${result.message || 'Unknown error'}`);
                }
            } catch (error) {
                failCount++;
                errors.push(`${adviser.name}: ${error.message}`);
                console.error(`Error creating account for ${adviser.name}:`, error);
            }
            
            // Small delay between requests to prevent server overload
            if (i < advisers.length - 1) {
                await new Promise(resolve => setTimeout(resolve, 500));
            }
        }
        
        // Reset button
        bulkCreateBtn.disabled = false;
        bulkCreateBtn.innerHTML = '<i class="fas fa-user-plus"></i> Create Selected Accounts';
        bulkCreateBtn.style.opacity = '1';
        
        // Show results
        let resultMessage = `
            <div style="text-align: left; padding: 20px;">
                <h3 style="margin-top: 0; color: #002b5c;">Bulk Account Creation Complete</h3>
                <div style="margin: 15px 0;">
                    <p><i class="fas fa-check-circle" style="color: #28a745;"></i> <strong>Success:</strong> ${successCount} account(s) created</p>
                    ${failCount > 0 ? `<p><i class="fas fa-times-circle" style="color: #dc3545;"></i> <strong>Failed:</strong> ${failCount} account(s)</p>` : ''}
                </div>
        `;
        
        if (errors.length > 0) {
            resultMessage += `
                <div style="margin-top: 15px; padding: 10px; background-color: #f8d7da; border-left: 4px solid #dc3545; border-radius: 4px; max-height: 200px; overflow-y: auto;">
                    <strong>Errors:</strong>
                    <ul style="margin: 10px 0; padding-left: 20px; font-size: 13px;">
                        ${errors.map(err => `<li>${escapeHtml(err)}</li>`).join('')}
                    </ul>
                </div>
            `;
        }
        
        resultMessage += '</div>';
        
        showNotification(successCount > 0 ? 'success' : 'error', resultMessage, {
            position: 'center',
            duration: 0,
            allowHtml: true,
            buttons: [{ text: 'Close', action: 'close' }]
        });
        
        // Close modal and reload list if any succeeded
        if (successCount > 0) {
            closeBulkCreateAccountsModal();
            loadAdvisersList();
        }
    }

    // Close bulk create modal
    function closeBulkCreateAccountsModal() {
        document.getElementById('bulkCreateAccountsModal').style.display = 'none';
        document.getElementById('bulkCreateSearch').value = '';
        document.getElementById('selectAllBulkCreate').checked = false;
        bulkCreateAdvisers = [];
        filteredBulkAdvisers = [];
    }

    // Filter advisers list by search term
    function filterAdvisersList(searchTerm) {
        const tbody = document.querySelector('#allUsersTable tbody');
        const rows = tbody.querySelectorAll('tr');

        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length > 1) {
                const name = cells[1].textContent.toLowerCase();
                const department = cells[2].textContent.toLowerCase();

                if (name.includes(searchTerm) || department.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    }

    // Load and display approved organizations
    async function loadApprovedOrganizations() {
        try {
            const response = await fetch('/sas/approvals/data?status=approved', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.success && data.data && data.data.length > 0) {
                displayApprovedOrganizations(data.data);
            } else {
                const tbody = document.querySelector('#approvedOrganizationsTable tbody');
                tbody.innerHTML = '<tr><td colspan="7" class="text-center">No approved organizations found</td></tr>';
            }
        } catch (error) {
            console.error('Error loading approved organizations:', error);
            const tbody = document.querySelector('#approvedOrganizationsTable tbody');
            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-danger">Error loading organizations: ' + error.message + '</td></tr>';
            showNotification('error', 'Failed to load organizations: ' + error.message);
        }
    }

    // Display approved organizations in the table
    function displayApprovedOrganizations(organizations) {
        const tbody = document.querySelector('#approvedOrganizationsTable tbody');
        if (!tbody) {
            console.error('Approved organizations table not found');
            return;
        }

        tbody.innerHTML = '';

        if (!organizations || organizations.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center">No approved organizations found</td></tr>';
            return;
        }

        organizations.forEach((org) => {
            const row = document.createElement('tr');
            const orgName = org.organization_name || 'N/A';
            const abbreviation = org.organization_abbreviation || 'N/A';
            const president = org.president_name || 'N/A';
            const submittedDate = org.submitted_at ? new Date(org.submitted_at).toLocaleDateString() : 'N/A';
            const sasStatus = org.sas_approval_status || 'pending';
            const cdStatus = org.cd_approval_status || 'pending';
            
            // Status badge classes
            const sasStatusClass = sasStatus === 'approved' ? 'badge-success' : 
                                  sasStatus === 'rejected' ? 'badge-danger' : 'badge-warning';
            const cdStatusClass = cdStatus === 'approved' ? 'badge-success' : 
                                 cdStatus === 'rejected' ? 'badge-danger' : 'badge-warning';
            
            row.innerHTML = `
                <td><strong>${escapeHtml(orgName)}</strong></td>
                <td>${escapeHtml(abbreviation)}</td>
                <td>${escapeHtml(president)}</td>
                <td><span class="badge ${sasStatusClass}">${sasStatus.toUpperCase()}</span></td>
                <td>${submittedDate}</td>
                <td><span class="badge ${cdStatusClass}">${cdStatus.toUpperCase()}</span></td>
                <td class="action-buttons">
                    <button class="btn btn-xs btn-info" onclick="viewOrganizationDetails(${org.id})" title="View Details">
                        <i class="fas fa-eye"></i> View
                    </button>
                </td>
            `;
            tbody.appendChild(row);
        });

        console.log(`Loaded ${organizations.length} approved organizations`);
    }

    // View organization details (placeholder function)
    function viewOrganizationDetails(orgId) {
        showNotification('info', `Viewing details for organization ID: ${orgId}`);
        // You can expand this to show a modal with full organization details
    }

    function loadCoSASStaff() {
        // Call the existing fetchCoSASStaff function
        fetchCoSASStaff();
    }

    function displayCoSASStaff(staffList) {
        const tbody = document.querySelector('#coSASTable tbody');
        if (!tbody) {
            console.error('Co-SAS staff table not found');
            return;
        }

        tbody.innerHTML = '';

        if (staffList.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center">No Co-SAS staff members found</td></tr>';
            return;
        }

        staffList.forEach(staff => {
            const row = document.createElement('tr');
            const canManage = !!window.isSasAdmin;
            const roleValue = (staff.role || staff.user_role || '').toString().toLowerCase();
            const isCoSas = roleValue === 'co-sas' || roleValue === 'co_sas' || roleValue === 'cosas' || roleValue.includes('co-sas') || roleValue.includes('co_sas');

            // Build action buttons: Co-SAS staff may only have the View button.
            let actionButtons = '';
            if (canManage) {
                // If the row is a Co-SAS account, only show View.
                if (isCoSas) {
                    actionButtons = `<button class="btn-small btn-info" onclick="viewCoSASDetails('${staff.user_id}')">View</button>`;
                } else {
                    actionButtons = `
                        <button class="btn-small btn-info" onclick="viewCoSASDetails('${staff.user_id}')">View</button>
                        <button class="btn-small btn-warning" onclick="editCoSASStaff('${staff.user_id}')">Edit</button>
                        <button class="btn-small btn-danger" onclick="deactivateCoSASStaff('${staff.user_id}')">Deactivate</button>
                    `;
                }
            }

            row.innerHTML = `
                <td>${staff.name}</td>
                <td>${staff.username}</td>
                <td>${staff.email}</td>
                <td>
                    <span class="status-badge ${staff.status}">${staff.status}</span>
                </td>
                <td>
                    ${actionButtons}
                </td>
            `;
            tbody.appendChild(row);
        });
    }

    function closeCoSASModal() {
        const modal = document.getElementById('addCoSASModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto'; // Restore scrolling
            
            // Reset form
            const form = document.getElementById('addCoSASForm');
            if (form) form.reset();
        }
    }

    function togglePasswordVisibility(inputId) {
        const input = document.getElementById(inputId);
        const toggleBtn = input.nextElementSibling;
        const icon = toggleBtn.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'fas fa-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'fas fa-eye';
        }
    }

    function generateRandomPassword() {
        const length = 12;
        const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
        let password = "";
        
        for (let i = 0; i < length; i++) {
            password += charset.charAt(Math.floor(Math.random() * charset.length));
        }
        
        const passwordInput = document.getElementById('cosasPassword');
        if (passwordInput) {
            passwordInput.value = password;
            showNotification('info', 'Random password generated');
        }
    }

    async function submitCoSASForm() {
        const form = document.getElementById('addCoSASForm');
        const submitButton = form.querySelector('button[type="submit"]');
        
        // Prevent multiple submissions
        if (submitButton.disabled) {
            console.log('Form submission already in progress...');
            return Promise.resolve();
        }
        
        const formData = new FormData(form);
        
        // Validate required fields
        const name = formData.get('name')?.trim();
        const username = formData.get('username')?.trim();
        const email = formData.get('email')?.trim();
        const password = formData.get('password');
        
        if (!name || !username || !email || !password) {
            showNotification('error', 'Please fill in all required fields');
            return;
        }
        
        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            showNotification('error', 'Please enter a valid email address');
            return;
        }
        
        // Username validation (alphanumeric and underscore only)
        const usernameRegex = /^[a-zA-Z0-9_]+$/;
        if (!usernameRegex.test(username)) {
            showNotification('error', 'Username can only contain letters, numbers, and underscores');
            return;
        }
        
        // Disable submit button and show loading state
        submitButton.disabled = true;
        const originalText = submitButton.textContent;
        submitButton.textContent = 'Creating...';
        
        // Also disable the form inputs to prevent changes during submission
        const formInputs = form.querySelectorAll('input, select, textarea');
        formInputs.forEach(input => input.disabled = true);
        
        try {
            const response = await fetch('/admin/co-sas-staff', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    name: name,
                    username: username,
                    email: email,
                    role: formData.get('role') || 'co-sas',
                    password: password,
                    force_password_change: formData.get('force_password_change') === 'on'
                })
            });
            
            // Parse response regardless of status code to get detailed error info
            const result = await response.json();
            console.log('Server response:', result);
            
            // Check if response indicates failure
            if (!response.ok || !result.success) {
                // Log detailed error information for debugging
                console.error('Co-SAS creation failed:', {
                    status: response.status,
                    statusText: response.statusText,
                    result: result
                });
                
                // Don't throw error if user was actually created (common with 422 false positives)
                if (result.message && result.message.includes('successfully')) {
                    console.warn('User may have been created despite error response');
                } else {
                    throw new Error(result.message || `Server error: ${response.status} - ${response.statusText}`);
                }
            }
            
            if (result.success) {
                showNotification('success', result.message || 'Co-SAS staff member added successfully');
                closeCoSASModal();
                form.reset();
                
                // Refresh the Co-SAS table
                try {
                    await fetchCoSASStaff();
                } catch (refreshError) {
                    console.warn('Could not refresh Co-SAS table:', refreshError);
                }
            } else {
                console.error('Server returned error:', result);
                let errorMessage = result.message || 'Failed to add Co-SAS staff member';
                
                // Handle validation errors more specifically
                if (result.errors) {
                    const errorList = [];
                    Object.keys(result.errors).forEach(field => {
                        const fieldErrors = result.errors[field];
                        fieldErrors.forEach(error => {
                            if (field === 'username' && error.includes('already been taken')) {
                                errorList.push(`Username '${username}' is already taken. Try a different name like 'SAS_YourName' (e.g., SAS_John, SAS_Maria, SAS_Admin2025)`);
                            } else if (field === 'email' && error.includes('already been taken')) {
                                errorList.push(`Email '${email}' is already taken. Please use a different email address.`);
                            } else {
                                errorList.push(`${field}: ${error}`);
                            }
                        });
                    });
                    errorMessage = 'Validation failed:\n• ' + errorList.join('\n• ');
                }
                
                throw new Error(errorMessage);
            }
            
        } catch (error) {
            console.error('Error adding Co-SAS staff:', error);
            console.error('Full error details:', error);
            
            // Try to get more detailed error information
            if (error instanceof Response) {
                error.text().then(text => {
                    console.error('Response text:', text);
                });
            }
            
            let errorMessage = error.message || 'Unknown error occurred';
            if (error.response) {
                errorMessage = `Server error: ${error.response.status}`;
            }
            
            showNotification('error', `Failed to add Co-SAS staff: ${errorMessage}`);
        } finally {
            // Always re-enable the form elements regardless of success or failure
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = originalText;
            }
            
            // Re-enable all form inputs
            const formInputs = form.querySelectorAll('input, select, textarea');
            formInputs.forEach(input => input.disabled = false);
        }
    }

    // User Account Management Functions
    async function viewUserAccount(userId) {
        try {
            const response = await fetch(`/admin/users/${userId}`);
            const data = await response.json();
            
            if (data.success) {
                showUserAccountModal(data.data, 'view');
            } else {
                showNotification('error', data.message || 'Failed to load user account');
            }
        } catch (error) {
            console.error('Error loading user account:', error);
            showNotification('error', 'Failed to load user account');
        }
    }

    async function viewCoSASAccount(userId) {
        try {
            const response = await fetch(`/admin/users/${userId}`);
            const data = await response.json();
            
            if (data.success) {
                showCoSASAccountDetails(data.data);
            } else {
                showNotification('error', data.message || 'Failed to load Co-SAS account');
            }
        } catch (error) {
            console.error('Error loading Co-SAS account:', error);
            showNotification('error', 'Failed to load Co-SAS account details');
        }
    }

    function showCoSASAccountDetails(userData) {
        // Parse permissions
        let permissions = [];
        try {
            permissions = userData.permissions ? JSON.parse(userData.permissions) : [];
        } catch (e) {
            permissions = [];
        }
        
        // Format dates
        const createdDate = userData.user_created_at ? new Date(userData.user_created_at).toLocaleString() : 'N/A';
        const lastLogin = userData.last_login ? new Date(userData.last_login).toLocaleString() : 'Never logged in';
        
        // Build permissions list
        const permissionsList = permissions.length > 0 
            ? permissions.map(p => `<li>${p.replace(/_/g, ' ').toUpperCase()}</li>`).join('')
            : '<li>No specific permissions assigned</li>';
        
        // Create modal content
        const modalContent = `
            <div class="account-details-modal">
                <div class="modal-header">
                    <h3><i class="fas fa-user-tie"></i> Co-SAS Staff Account Details</h3>
                    <span class="close-modal" onclick="closeAccountDetailsModal()">&times;</span>
                </div>
                <div class="modal-body">
                    <div class="account-info-grid">
                        <div class="info-section">
                            <h4><i class="fas fa-user"></i> Personal Information</h4>
                            <div class="info-row">
                                <label>Full Name:</label>
                                <span>${userData.complete_name || 'N/A'}</span>
                            </div>
                            <div class="info-row">
                                <label>Username:</label>
                                <span>${userData.username || 'N/A'}</span>
                            </div>
                            <div class="info-row">
                                <label>Email:</label>
                                <span>${userData.user_email || 'N/A'}</span>
                            </div>
                            <div class="info-row">
                                <label>Department:</label>
                                <span>${userData.department || 'Not specified'}</span>
                            </div>
                        </div>
                        
                        <div class="info-section">
                            <h4><i class="fas fa-shield-alt"></i> Account Status</h4>
                            <div class="info-row">
                                <label>Status:</label>
                                <span class="status-badge ${userData.account_status}">${userData.account_status}</span>
                            </div>
                            <div class="info-row">
                                <label>Role:</label>
                                <span class="role-badge">Co-SAS Staff</span>
                            </div>
                            <div class="info-row">
                                <label>Password Reset:</label>
                                <span>${userData.must_change_password ? '<span class="text-warning">Required on next login</span>' : 'Not required'}</span>
                            </div>
                        </div>
                        
                        <div class="info-section">
                            <h4><i class="fas fa-key"></i> Permissions</h4>
                            <ul class="permissions-list">
                                ${permissionsList}
                            </ul>
                        </div>
                        
                        <div class="info-section">
                            <h4><i class="fas fa-clock"></i> Activity Information</h4>
                            <div class="info-row">
                                <label>Account Created:</label>
                                <span>${createdDate}</span>
                            </div>
                            <div class="info-row">
                                <label>Last Login:</label>
                                <span>${lastLogin}</span>
                            </div>
                            <div class="info-row">
                                <label>Academic Year:</label>
                                <span>${userData.academic_year || 'N/A'}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-warning" onclick="confirmPasswordThenEdit('${userData.user_id}')">
                        <i class="fas fa-edit"></i> Edit Account
                    </button>
                    <button class="btn btn-secondary" onclick="closeAccountDetailsModal()">
                        <i class="fas fa-times"></i> Close
                    </button>
                </div>
            </div>
        `;
        
        // Create or update modal
        let modal = document.getElementById('accountDetailsModal');
        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'accountDetailsModal';
            modal.className = 'modal-overlay';
            document.body.appendChild(modal);
        }
        
        modal.innerHTML = modalContent;
        modal.style.display = 'flex';
    }

    function closeAccountDetailsModal() {
        const modal = document.getElementById('accountDetailsModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }

    async function resetPassword(userId) {
        if (!confirm('Are you sure you want to reset this user\'s password? A new temporary password will be generated and sent to their email.')) {
            return;
        }
        
        try {
            const response = await fetch(`/admin/users/${userId}/reset-password`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                showNotification('success', 'Password reset successfully. New temporary password sent to user email.');
                closeAccountDetailsModal();
            } else {
                showNotification('error', data.message || 'Failed to reset password');
            }
        } catch (error) {
            console.error('Error resetting password:', error);
            showNotification('error', 'Failed to reset password');
        }
    }

    async function updateUserAccount(userId) {
        try {
            const response = await fetch(`/admin/users/${userId}`);
            const data = await response.json();
            
            if (data.success) {
                showUserAccountModal(data.data, 'edit');
            } else {
                showNotification('error', data.message || 'Failed to load user account');
            }
        } catch (error) {
            console.error('Error loading user account:', error);
            showNotification('error', 'Failed to load user account');
        }
    }

    // Ask the current logged-in user to confirm their password before allowing edit action
    function confirmPasswordThenEdit(userId) {
        // Create modal HTML
        const modalHtml = `
            <div class="modal-overlay" id="passwordConfirmModal" style="display:flex;align-items:center;justify-content:center;">
                <div class="confirm-modal" style="background:#fff;padding:20px;border-radius:8px;max-width:420px;width:100%;box-shadow:0 8px 24px rgba(0,0,0,0.12);">
                    <h4 style="margin-top:0;margin-bottom:12px;">Confirm your password</h4>
                    <p style="margin:0 0 12px;color:#4b5563;">To proceed with editing this account, please enter your current password for confirmation.</p>
                    <div style="margin-bottom:12px;">
                        <input id="passwordConfirmInput" type="password" placeholder="Current password" style="width:100%;padding:10px;border-radius:6px;border:1px solid #e6e9ef;">
                        <div id="passwordConfirmError" style="color:#dc2626;margin-top:8px;display:none;font-size:0.9rem;"></div>
                    </div>
                    <div style="display:flex;gap:8px;justify-content:flex-end;">
                        <button class="btn btn-secondary" onclick="closePasswordConfirmModal()">Cancel</button>
                        <button class="btn btn-primary" id="passwordConfirmSubmit">Confirm</button>
                    </div>
                </div>
            </div>
        `;

        // Create or replace modal
        let existing = document.getElementById('passwordConfirmModal');
        if (existing) existing.remove();
        const container = document.createElement('div');
        container.innerHTML = modalHtml;
        document.body.appendChild(container.firstElementChild);

        const submitBtn = document.getElementById('passwordConfirmSubmit');
        const input = document.getElementById('passwordConfirmInput');
        const err = document.getElementById('passwordConfirmError');

        function setLoading(on) {
            submitBtn.disabled = on;
            submitBtn.textContent = on ? 'Checking...' : 'Confirm';
        }

        submitBtn.addEventListener('click', async () => {
            const pw = input.value.trim();
            if (!pw) {
                err.textContent = 'Please enter your current password.';
                err.style.display = 'block';
                return;
            }
            err.style.display = 'none';
            setLoading(true);
            try {
                const resp = await fetch('/user/verify-password', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ password: pw })
                });
                const json = await resp.json();
                if (resp.ok && json.success) {
                    // Close confirm modal and proceed to edit
                    closePasswordConfirmModal();
                    updateUserAccount(userId);
                } else {
                    err.textContent = json.message || 'Password verification failed.';
                    err.style.display = 'block';
                }
            } catch (e) {
                console.error('Error verifying password:', e);
                err.textContent = 'Server error while verifying password.';
                err.style.display = 'block';
            } finally {
                setLoading(false);
            }
        });
    }

    function closePasswordConfirmModal() {
        const modal = document.getElementById('passwordConfirmModal');
        if (modal) modal.remove();
    }

    function showUserAccountModal(userData, mode) {
        const modal = document.getElementById('userAccountModal');
        const form = document.getElementById('userAccountForm');
        const title = document.getElementById('userAccountModalTitle');
        
        // Set modal title
        title.textContent = mode === 'view' ? 'View User Account' : 'Update User Account';
        
        // Populate form fields
        document.getElementById('edit_user_id').value = userData.user_id;
        document.getElementById('edit_complete_name').value = userData.complete_name || '';
        document.getElementById('edit_username').value = userData.username || '';
        document.getElementById('edit_email').value = userData.user_email || '';
        document.getElementById('edit_role').value = userData.user_role || '';
        document.getElementById('edit_department').value = userData.department || '';
        document.getElementById('edit_account_status').value = userData.account_status || 'active';
        
        // Set form as read-only for view mode
        const formInputs = form.querySelectorAll('input, select, textarea');
        formInputs.forEach(input => {
            if (input.id !== 'edit_user_id') {
                input.disabled = mode === 'view';
            }
        });
        
        // Hide/show action buttons based on mode
        const saveButton = form.querySelector('button[type="submit"]');
        const resetPasswordButton = document.getElementById('resetPasswordBtn');
        
        if (saveButton) {
            saveButton.style.display = mode === 'view' ? 'none' : 'inline-block';
            saveButton.textContent = 'Update Account';
        }
        
        if (resetPasswordButton) {
            resetPasswordButton.style.display = 'inline-block';
            resetPasswordButton.onclick = () => resetUserPassword(userData.user_id);
        }
        
        modal.style.display = 'block';
    }

    function closeUserAccountModal() {
        document.getElementById('userAccountModal').style.display = 'none';
    }

    async function resetUserPassword(userId) {
        if (!confirm('Are you sure you want to reset this user\'s password? They will need to use the new temporary password.')) {
            return;
        }
        
        try {
            const response = await fetch(`/admin/users/${userId}/reset-password`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                showNotification('success', `Password reset successful! Temporary password: ${result.temporary_password}`);
                closeUserAccountModal();
            } else {
                showNotification('error', result.message || 'Failed to reset password');
            }
        } catch (error) {
            console.error('Error resetting password:', error);
            showNotification('error', 'Failed to reset password');
        }
    }

    // Fetch and display organizations
    async function fetchOrganizations() {
        const loadingSpinner = document.getElementById('orgsLoadingSpinner');
        const tableBody = document.getElementById('organizationsTableBody');
        
        try {
            if (loadingSpinner) loadingSpinner.style.display = 'block';
            
            // Fetch from organizations list
            const response = await fetch('/admin/organizations/list', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();
            console.log('Organizations API response:', result);
            
            if (result.success) {
                const organizations = result.data || [];
                // Calculate stats from actual data since API stats might not match
                const calculatedStats = calculateOrgStats(organizations);
                updateOrganizationStats(calculatedStats);
                populateOrganizationsTable(organizations);
            } else {
                throw new Error(result.message || 'Failed to fetch organizations');
            }

        } catch (error) {
            console.error('Error fetching organizations:', error);
            if (typeof showNotification === 'function') {
                showNotification('error', `Failed to fetch organizations: ${error.message}`);
            }
            if (tableBody) {
                tableBody.innerHTML = '<tr><td colspan="11" class="text-center text-danger">Error loading organizations. Please try refreshing.</td></tr>';
            }
        } finally {
            if (loadingSpinner) loadingSpinner.style.display = 'none';
        }
    }

    // Calculate organization statistics from data
    function calculateOrgStats(organizations) {
        let active = 0, pending = 0, suspended = 0, inactive = 0;
        
        organizations.forEach(org => {
            const status = (org.status || org.orgs_status || '').toLowerCase();
            if (status === 'active' || org.orgs_status === 1 || org.orgs_status === '1') {
                active++;
            } else if (status === 'pending' || status === 'inactive' || org.orgs_status === 0 || org.orgs_status === '0') {
                pending++;
            } else if (status === 'suspended') {
                suspended++;
            } else {
                inactive++;
            }
        });
        
        return { active, pending, suspended, inactive, total: organizations.length };
    }

    // Update organization statistics
    function updateOrganizationStats(stats) {
        const totalEl = document.getElementById('totalOrgsCount');
        const activeEl = document.getElementById('activeOrgsCount');
        const pendingEl = document.getElementById('pendingOrgsCount');
        const suspendedEl = document.getElementById('suspendedOrgsCount');
        const accreditedEl = document.getElementById('accreditedOrgsCount');
        
        if (totalEl) totalEl.textContent = stats.total || ((stats.active || 0) + (stats.pending || 0) + (stats.suspended || 0) + (stats.inactive || 0));
        if (activeEl) activeEl.textContent = stats.active || 0;
        if (pendingEl) pendingEl.textContent = stats.pending || 0;
        if (suspendedEl) suspendedEl.textContent = stats.suspended || 0;
        if (accreditedEl) accreditedEl.textContent = stats.accredited || 0;
    }

    // Populate organizations table
    function populateOrganizationsTable(organizations) {
        const tableBody = document.getElementById('organizationsTableBody');
        
        if (!tableBody) {
            console.error('Organizations table body not found');
            return;
        }
        
        if (!organizations || organizations.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="11" class="text-center">No organizations found</td></tr>';
            return;
        }

        let tableHTML = '';
        organizations.forEach(org => {
            // Determine status and badge - check for numeric or string status
            const rawStatus = org.status || org.orgs_status;
            let status = 'pending';
            
            if (rawStatus === 1 || rawStatus === '1' || rawStatus === 'active') {
                status = 'active';
            } else if (rawStatus === 0 || rawStatus === '0' || rawStatus === 'inactive' || rawStatus === 'pending') {
                status = 'pending';
            } else if (rawStatus === 'suspended') {
                status = 'suspended';
            }
            
            let statusBadge = '';
            if (status === 'active') {
                statusBadge = '<span class="status-badge" style="background: #28a745; color: white; padding: 4px 10px; border-radius: 12px; font-size: 11px;">ACTIVE</span>';
            } else if (status === 'pending') {
                statusBadge = '<span class="status-badge" style="background: #ffc107; color: #333; padding: 4px 10px; border-radius: 12px; font-size: 11px;">PENDING</span>';
            } else if (status === 'suspended') {
                statusBadge = '<span class="status-badge" style="background: #dc3545; color: white; padding: 4px 10px; border-radius: 12px; font-size: 11px;">SUSPENDED</span>';
            } else {
                statusBadge = `<span class="status-badge" style="background: #6c757d; color: white; padding: 4px 10px; border-radius: 12px; font-size: 11px;">${String(rawStatus || 'N/A').toUpperCase()}</span>`;
            }
            
            // Get founded date/year - extract just the year from timestamp
            let foundedYear = 'N/A';
            const rawDate = org.orgs_founded_year || org.founded_date || org.orgs_created_at || org.created_at;
            if (rawDate) {
                if (typeof rawDate === 'number') {
                    foundedYear = rawDate;
                } else if (typeof rawDate === 'string') {
                    // Extract year from ISO date string like "2025-12-15T16:00:00.000000Z"
                    const yearMatch = rawDate.match(/^(\d{4})/);
                    if (yearMatch) {
                        foundedYear = yearMatch[1];
                    }
                }
            }
            
            tableHTML += `
                <tr data-org-id="${org.orgs_id || org.id}">
                    <td>
                        <input type="checkbox" class="org-select" data-org-id="${org.orgs_id || org.id}">
                    </td>
                    <td>
                        <div class="org-info">
                            <strong>${escapeHtml(org.orgs_name || org.name || 'N/A')}</strong>
                            ${org.contact_email || org.email ? `<br><small style="color: #666;">${escapeHtml(org.contact_email || org.email)}</small>` : ''}
                        </div>
                    </td>
                    <td>${escapeHtml(org.orgs_type || org.type || 'N/A')}</td>
                    <td><span class="badge badge-secondary" style="background: #6c757d; color: white; padding: 3px 8px; border-radius: 4px;">${escapeHtml(org.orgs_acronym || org.acronym || 'N/A')}</span></td>
                    <td>${escapeHtml(org.president_name || org.president || 'N/A')}</td>
                    <td>${escapeHtml(org.adviser_name || org.adviser || 'N/A')}</td>
                    <td>${escapeHtml(org.college || org.department || 'N/A')}</td>
                    <td>${statusBadge}</td>
                    <td class="text-center">${org.member_count || org.members || 0}</td>
                    <td class="text-center">${foundedYear}</td>
                    <td class="action-buttons">
                        <button class="btn btn-sm btn-info" onclick="viewOrganizationModal(${JSON.stringify(org).replace(/"/g, '&quot;')})" title="View Details" style="padding: 5px 10px;">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        tableBody.innerHTML = tableHTML;
        console.log('Populated', organizations.length, 'organizations');
    }

    // View organization details in modal (using already loaded data)
    function viewOrganizationModal(org) {
        // Build officers section HTML
        let officersHTML = '';
        if (org.officers && org.officers.length > 0) {
            officersHTML = `
                <div style="margin-top: 20px; border-top: 1px solid #eee; padding-top: 15px;">
                    <h5 style="margin: 0 0 15px 0; color: #1e3a8a;"><i class="fas fa-users"></i> Officers (${org.officers.length})</h5>
                    <div style="max-height: 200px; overflow-y: auto;">
                        <table style="width: 100%; font-size: 13px; border-collapse: collapse;">
                            <thead>
                                <tr style="background: #f8f9fa;">
                                    <th style="padding: 8px; text-align: left; border-bottom: 1px solid #ddd;">Name</th>
                                    <th style="padding: 8px; text-align: left; border-bottom: 1px solid #ddd;">Position</th>
                                    <th style="padding: 8px; text-align: left; border-bottom: 1px solid #ddd;">Program</th>
                                    <th style="padding: 8px; text-align: left; border-bottom: 1px solid #ddd;">Contact</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${org.officers.map(officer => `
                                    <tr style="border-bottom: 1px solid #eee;">
                                        <td style="padding: 8px;">${escapeHtml(officer.stud_full_name || officer.name || 'N/A')}</td>
                                        <td style="padding: 8px;"><span style="background: #e3f2fd; color: #1565c0; padding: 2px 8px; border-radius: 10px; font-size: 11px;">${escapeHtml(officer.position || 'Member')}</span></td>
                                        <td style="padding: 8px;">${escapeHtml(officer.program || officer.degree_program || 'N/A')}</td>
                                        <td style="padding: 8px;">${escapeHtml(officer.email || officer.contact || 'N/A')}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
        } else {
            officersHTML = `
                <div style="margin-top: 20px; border-top: 1px solid #eee; padding-top: 15px;">
                    <h5 style="margin: 0 0 10px 0; color: #1e3a8a;"><i class="fas fa-users"></i> Officers</h5>
                    <p style="color: #666; font-style: italic;">No officers data available</p>
                </div>
            `;
        }
        
        // Build documents section HTML
        let documentsHTML = '';
        if (org.constitution_path || org.officers_list_path || org.members_list_path || org.action_plans_path) {
            documentsHTML = `
                <div style="margin-top: 15px; border-top: 1px solid #eee; padding-top: 15px;">
                    <h5 style="margin: 0 0 10px 0; color: #1e3a8a;"><i class="fas fa-file-pdf"></i> Documents</h5>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        ${org.constitution_path ? `<a href="${org.constitution_path}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-book"></i> Constitution</a>` : ''}
                        ${org.officers_list_path ? `<a href="${org.officers_list_path}" target="_blank" class="btn btn-sm btn-outline-info"><i class="fas fa-users"></i> Officers List</a>` : ''}
                        ${org.members_list_path ? `<a href="${org.members_list_path}" target="_blank" class="btn btn-sm btn-outline-success"><i class="fas fa-user-friends"></i> Members List</a>` : ''}
                        ${org.action_plans_path ? `<a href="${org.action_plans_path}" target="_blank" class="btn btn-sm btn-outline-warning"><i class="fas fa-clipboard-list"></i> Action Plans</a>` : ''}
                    </div>
                </div>
            `;
        }
        
        const modalHTML = `
            <div id="orgDetailsModal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 10000; display: flex; justify-content: center; align-items: center;">
                <div style="background: white; border-radius: 12px; max-width: 800px; width: 95%; max-height: 90vh; overflow-y: auto; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
                    <div style="background: linear-gradient(135deg, #1e3a8a, #1e40af); color: white; padding: 20px; border-radius: 12px 12px 0 0; position: relative;">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            ${org.logo_path ? `<img src="${org.logo_path}" alt="Logo" style="width: 50px; height: 50px; border-radius: 50%; background: white; object-fit: cover;">` : '<div style="width: 50px; height: 50px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center;"><i class="fas fa-building" style="font-size: 24px;"></i></div>'}
                            <div>
                                <h3 style="margin: 0; font-size: 1.3rem;">${escapeHtml(org.orgs_displayed_name || org.orgs_name || org.name || 'Organization Details')}</h3>
                                <small style="opacity: 0.9;">${escapeHtml(org.abbreviation || org.orgs_acronym || org.acronym || '')}</small>
                            </div>
                        </div>
                        <button onclick="document.getElementById('orgDetailsModal').remove()" style="position: absolute; top: 15px; right: 20px; background: none; border: none; color: white; font-size: 24px; cursor: pointer;">&times;</button>
                    </div>
                    <div style="padding: 25px;">
                        <!-- Basic Info Grid -->
                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 15px;">
                            <div style="background: #f8f9fa; padding: 12px; border-radius: 8px;">
                                <small style="color: #666; text-transform: uppercase; font-size: 10px;">Type</small>
                                <div style="font-weight: 600;">${escapeHtml(org.orgs_type || org.type || 'N/A')}</div>
                            </div>
                            <div style="background: #f8f9fa; padding: 12px; border-radius: 8px;">
                                <small style="color: #666; text-transform: uppercase; font-size: 10px;">College/Department</small>
                                <div style="font-weight: 600;">${escapeHtml(org.college || org.department || 'N/A')}</div>
                            </div>
                            <div style="background: #f8f9fa; padding: 12px; border-radius: 8px;">
                                <small style="color: #666; text-transform: uppercase; font-size: 10px;">Status</small>
                                <div><span style="background: ${org.orgs_status === 'active' || org.status === 'active' ? '#28a745' : '#ffc107'}; color: ${org.orgs_status === 'active' || org.status === 'active' ? 'white' : '#333'}; padding: 3px 10px; border-radius: 12px; font-size: 11px;">${String(org.status || org.orgs_status || 'N/A').toUpperCase()}</span></div>
                            </div>
                        </div>
                        
                        <!-- President & Adviser -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                            <div style="background: #e8f5e9; padding: 15px; border-radius: 8px; border-left: 4px solid #4caf50;">
                                <div style="font-weight: 600; color: #2e7d32; margin-bottom: 5px;"><i class="fas fa-user-tie"></i> President</div>
                                <div style="font-size: 15px;">${escapeHtml(org.president_name || org.president || 'N/A')}</div>
                                ${org.president_email ? `<small style="color: #666;">${escapeHtml(org.president_email)}</small>` : ''}
                                ${org.degree_program ? `<br><small style="color: #666;">${escapeHtml(org.degree_program)} ${org.year_level ? '- ' + org.year_level : ''}</small>` : ''}
                            </div>
                            <div style="background: #e3f2fd; padding: 15px; border-radius: 8px; border-left: 4px solid #2196f3;">
                                <div style="font-weight: 600; color: #1565c0; margin-bottom: 5px;"><i class="fas fa-chalkboard-teacher"></i> Adviser</div>
                                <div style="font-size: 15px;">${escapeHtml(org.adviser_name || org.adviser || 'N/A')}</div>
                                ${org.adviser_email ? `<small style="color: #666;">${escapeHtml(org.adviser_email)}</small>` : ''}
                                ${org.adviser_department ? `<br><small style="color: #666;">${escapeHtml(org.adviser_department)}</small>` : ''}
                            </div>
                        </div>
                        
                        <!-- Contact Info -->
                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 15px;">
                            <div>
                                <small style="color: #666; text-transform: uppercase; font-size: 10px;">Email</small>
                                <div>${escapeHtml(org.contact_email || org.email || 'N/A')}</div>
                            </div>
                            <div>
                                <small style="color: #666; text-transform: uppercase; font-size: 10px;">Contact Number</small>
                                <div>${escapeHtml(org.contact_number || org.phone || 'N/A')}</div>
                            </div>
                            <div>
                                <small style="color: #666; text-transform: uppercase; font-size: 10px;">Members</small>
                                <div><strong>${org.member_count || org.members || 0}</strong></div>
                            </div>
                        </div>
                        
                        <!-- Founded & Facebook -->
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 15px;">
                            <div>
                                <small style="color: #666; text-transform: uppercase; font-size: 10px;">Founded</small>
                                <div>${org.orgs_founded_year || (org.founded_date ? new Date(org.founded_date).getFullYear() : 'N/A')}</div>
                            </div>
                            <div>
                                <small style="color: #666; text-transform: uppercase; font-size: 10px;">Facebook</small>
                                <div>${org.facebook_account ? `<a href="${org.facebook_account.startsWith('http') ? org.facebook_account : 'https://facebook.com/' + org.facebook_account}" target="_blank">${escapeHtml(org.facebook_account)}</a>` : 'N/A'}</div>
                            </div>
                        </div>
                        
                        <!-- Description -->
                        ${org.description || org.mission ? `
                            <div style="margin-top: 15px; border-top: 1px solid #eee; padding-top: 15px;">
                                <h5 style="margin: 0 0 10px 0; color: #1e3a8a;"><i class="fas fa-info-circle"></i> Description</h5>
                                <p style="color: #444; line-height: 1.6; margin: 0;">${escapeHtml(org.description || org.mission)}</p>
                            </div>
                        ` : ''}
                        
                        ${officersHTML}
                        ${documentsHTML}
                        
                        <div style="margin-top: 20px; text-align: right; border-top: 1px solid #eee; padding-top: 15px;">
                            <button onclick="document.getElementById('orgDetailsModal').remove()" class="btn btn-secondary">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Remove existing modal if any
        const existingModal = document.getElementById('orgDetailsModal');
        if (existingModal) existingModal.remove();
        
        document.body.insertAdjacentHTML('beforeend', modalHTML);
    }
    // Get status class for styling
    function getStatusClass(status) {
        switch(status?.toLowerCase()) {
            case 'active': return 'success';
            case 'pending': return 'warning';
            case 'suspended': return 'danger';
            case 'inactive': return 'secondary';
            default: return 'secondary';
        }
    }

    // Organization management functions
    async function viewOrganizationDetails(orgId) {
        try {
            const response = await fetch(`/admin/organizations/${orgId}`);
            const result = await response.json();
            
            if (result.success) {
                showOrganizationModal(result.data);
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error('Error fetching organization details:', error);
            showNotification('error', `Failed to fetch organization details: ${error.message}`);
        }
    }

    async function approveOrganization(orgId) {
        if (!confirm('Are you sure you want to approve this organization?')) {
            return;
        }

        try {
            const response = await fetch(`/admin/organizations/${orgId}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', result.message);
                await fetchOrganizations();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error('Error approving organization:', error);
            showNotification('error', `Failed to approve organization: ${error.message}`);
        }
    }

    async function suspendOrganization(orgId) {
        const reason = prompt('Please enter the reason for suspension:');
        if (!reason) return;

        try {
            const response = await fetch(`/admin/organizations/${orgId}/suspend`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ reason })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', result.message);
                await fetchOrganizations();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error('Error suspending organization:', error);
            showNotification('error', `Failed to suspend organization: ${error.message}`);
        }
    }

    async function activateOrganization(orgId) {
        if (!confirm('Are you sure you want to activate this organization?')) {
            return;
        }

        try {
            const response = await fetch(`/admin/organizations/${orgId}/toggle-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ status: 'active' })
            });

            const result = await response.json();
            if (result.success) {
                showNotification('success', result.message);
                await fetchOrganizations();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error('Error activating organization:', error);
            showNotification('error', `Failed to activate organization: ${error.message}`);
        }
    }

    // Initialize organization management
    function initOrganizationManagement() {
        console.log('Initializing organization management...');
        
        try {
            // Refresh button
            const refreshOrgsBtn = document.getElementById('refreshOrgsBtn');
            if (refreshOrgsBtn) {
                refreshOrgsBtn.addEventListener('click', function() {
                    fetchOrganizations();
                });
            }
            
            // Select all organizations checkbox
            const selectAllOrgs = document.getElementById('selectAllOrgs');
            if (selectAllOrgs) {
                selectAllOrgs.addEventListener('change', function() {
                    const checkboxes = document.querySelectorAll('#organizationsTable .org-select');
                    checkboxes.forEach(cb => cb.checked = this.checked);
                    updateOrganizationBulkActions();
                });
            }
            
            // Individual organization checkboxes
            document.addEventListener('change', function(e) {
                if (e.target && e.target.classList.contains('org-select')) {
                    updateOrganizationBulkActions();
                }
            });
            
            // Search, filter, and sort functionality - all automatic
            const orgSearch = document.getElementById('orgSearch');
            const orgStatusFilter = document.getElementById('orgStatusFilter');
            const orgTypeFilter = document.getElementById('orgTypeFilter');
            const orgSortBy = document.getElementById('orgSortBy');
            
            // Auto-filter on search input (with debounce for performance)
            let searchDebounce;
            if (orgSearch) {
                orgSearch.addEventListener('input', function() {
                    clearTimeout(searchDebounce);
                    searchDebounce = setTimeout(() => {
                        filterAndSortOrganizations();
                    }, 150); // 150ms debounce
                });
            }
            
            // Auto-filter on status change
            if (orgStatusFilter) {
                orgStatusFilter.addEventListener('change', function() {
                    filterAndSortOrganizations();
                });
            }
            
            // Auto-filter on type change
            if (orgTypeFilter) {
                orgTypeFilter.addEventListener('change', function() {
                    filterAndSortOrganizations();
                });
            }
            
            // Auto-sort on sort selection change
            if (orgSortBy) {
                orgSortBy.addEventListener('change', function() {
                    filterAndSortOrganizations();
                });
            }
            
            // Load organizations on initialization
            fetchOrganizations();
        } catch (error) {
            console.debug('initOrganizationManagement error:', error);
        }
    }

    function filterOrganizations() {
        // Legacy function - now calls the combined function
        filterAndSortOrganizations();
    }

    function filterAndSortOrganizations() {
        const search = (document.getElementById('orgSearch')?.value || '').toLowerCase();
        const statusFilter = document.getElementById('orgStatusFilter')?.value || '';
        const typeFilter = document.getElementById('orgTypeFilter')?.value || '';
        const sortBy = document.getElementById('orgSortBy')?.value || '';
        
        const tbody = document.querySelector('#organizationsTable tbody');
        if (!tbody) return;
        
        const rows = Array.from(tbody.querySelectorAll('tr'));
        
        // Filter rows
        rows.forEach(row => {
            if (row.cells.length < 2) return; // Skip empty rows
            
            const orgName = (row.cells[1]?.textContent || '').toLowerCase();
            const orgType = (row.cells[2]?.textContent || '').toLowerCase();
            const orgStatus = (row.cells[7]?.textContent || '').toLowerCase();
            
            const matchesSearch = orgName.includes(search);
            const matchesStatus = !statusFilter || orgStatus.includes(statusFilter.toLowerCase());
            const matchesType = !typeFilter || orgType.includes(typeFilter.toLowerCase());
            
            row.style.display = matchesSearch && matchesStatus && matchesType ? '' : 'none';
        });
        
        // Sort visible rows if sort option selected
        if (sortBy) {
            const [field, direction] = sortBy.split('-');
            const visibleRows = rows.filter(row => row.style.display !== 'none' && row.cells.length >= 2);
            
            visibleRows.sort((a, b) => {
                let valueA, valueB;
                
                switch(field) {
                    case 'name':
                        valueA = (a.cells[1]?.textContent || '').toLowerCase();
                        valueB = (b.cells[1]?.textContent || '').toLowerCase();
                        break;
                    case 'type':
                        valueA = (a.cells[2]?.textContent || '').toLowerCase();
                        valueB = (b.cells[2]?.textContent || '').toLowerCase();
                        break;
                    case 'status':
                        valueA = (a.cells[7]?.textContent || '').toLowerCase();
                        valueB = (b.cells[7]?.textContent || '').toLowerCase();
                        break;
                    case 'founded':
                        valueA = parseInt(a.cells[9]?.textContent || '0') || 0;
                        valueB = parseInt(b.cells[9]?.textContent || '0') || 0;
                        return direction === 'asc' ? valueA - valueB : valueB - valueA;
                    case 'members':
                        valueA = parseInt(a.cells[8]?.textContent || '0') || 0;
                        valueB = parseInt(b.cells[8]?.textContent || '0') || 0;
                        return direction === 'asc' ? valueA - valueB : valueB - valueA;
                    default:
                        return 0;
                }
                
                // String comparison for text fields
                if (direction === 'asc') {
                    return valueA.localeCompare(valueB);
                } else {
                    return valueB.localeCompare(valueA);
                }
            });
            
            // Re-append rows in sorted order
            visibleRows.forEach(row => tbody.appendChild(row));
            // Append hidden rows at the end
            rows.filter(row => row.style.display === 'none').forEach(row => tbody.appendChild(row));
        }
        
        // Update visible count
        updateVisibleCount();
    }
    
    function updateVisibleCount() {
        const tbody = document.querySelector('#organizationsTable tbody');
        if (!tbody) return;
        
        const visibleRows = tbody.querySelectorAll('tr:not([style*="display: none"])');
        const totalRows = tbody.querySelectorAll('tr');
        
        // Update count display if exists
        const countDisplay = document.getElementById('orgVisibleCount');
        if (countDisplay) {
            countDisplay.textContent = `Showing ${visibleRows.length} of ${totalRows.length} organizations`;
        }
    }

    // Function to show/hide dashboard sections based on sidebar navigation
    let isShowingSectionInProgress = false;
    
    function showSection(sectionName) {
        // Prevent infinite loops
        if (isShowingSectionInProgress) {
            console.warn('showSection already in progress, skipping:', sectionName);
            return;
        }
        
        console.log('Showing section:', sectionName);
        isShowingSectionInProgress = true;
        
        try {
            // Ensure sidebar is visible and expanded
            const sidebar = document.querySelector('.sas-sidebar');
            if (sidebar) {
                sidebar.classList.remove('collapsed');
                const menuToggle = document.getElementById('menuToggle');
                if (menuToggle) {
                    menuToggle.setAttribute('aria-expanded', 'true');
                    const menuLabel = menuToggle.querySelector('.menu-label');
                    if (menuLabel) {
                        menuLabel.textContent = 'MENU';
                    }
                }
                console.log('Sidebar expanded for section:', sectionName);
            }
            
            // Hide all dashboard content sections
            const allSections = document.querySelectorAll('.dashboard-content');
            if (allSections) {
                allSections.forEach(section => {
                    if (section) {
                        section.style.display = 'none';
                    }
                });
            }
        
            // Show the requested section
            const targetSection = document.getElementById(sectionName);
            if (targetSection) {
                targetSection.style.display = 'block';
                console.log('Section found and displayed:', sectionName);
                
                // Trigger user icon visibility update after section change
                if (typeof handleUserIconVisibility === 'function') {
                    handleUserIconVisibility();
                }
                
                // Initialize section-specific functionality (only once)
                if (sectionName === 'dashboard') {
                    if (typeof initDashboard === 'function') initDashboard();
                } else if (sectionName === 'users') {
                    if (typeof initUserManagement === 'function') initUserManagement();
                } else if (sectionName === 'organizations') {
                    if (typeof initOrganizationManagement === 'function') initOrganizationManagement();
                    if (typeof fetchOrganizations === 'function') fetchOrganizations();
                } else if (sectionName === 'approvals') {
                    if (typeof initApprovalsManagement === 'function') initApprovalsManagement();
                } else if (sectionName === 'accreditation-portal') {
                    loadAccreditationSchedules();
                } else if (sectionName === 'events') {
                    loadEvents();
                } else if (sectionName === 'reports') {
                    loadAnalytics();
                } else if (sectionName === 'leaderboard') {
                    loadStandaloneLeaderboard();
                } else if (sectionName === 'calendar') {
                    loadCalendar();
                } else if (sectionName === 'finance') {
                    loadFinance();
                } else if (sectionName === 'announcement') {
                    if (typeof initAnnouncementManagement === 'function') initAnnouncementManagement();
                } else if (sectionName === 'requests') {
                    if (typeof loadSasRequests === 'function') loadSasRequests();
                }
            } else {
                console.warn('Section not found:', sectionName);
            }
        } catch (error) {
            console.error('showSection error:', error);
        } finally {
            isShowingSectionInProgress = false;
        }
    }

    // Dashboard initialization (simplified)
    function initDashboard() {
        console.log('Initializing empty dashboard...');
        // Dashboard is now empty - no data loading needed
    }

    // Load Analytics Content
    let analyticsLoaded = false;
    function loadAnalytics() {
        if (analyticsLoaded) return; // Only load once
        
        const container = document.getElementById('analytics-container');
        if (!container) {
            console.log('Analytics container not found, skipping analytics load');
            return;
        }
        
        fetch('<?php echo e(route("analytics.dashboard")); ?>?section=reports')
            .then(response => response.text())
            .then(html => {
                // Extract the main content from the response
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const content = doc.querySelector('.container-fluid') || doc.body;
                
                container.innerHTML = content.innerHTML;
                analyticsLoaded = true;
                
                // Initialize charts after content is loaded
                setTimeout(() => {
                    if (typeof initializeCharts === 'function') {
                        initializeCharts();
                    }
                }, 100);
            })
            .catch(error => {
                console.error('Error loading analytics:', error);
                container.innerHTML = '<div class="alert alert-danger">Error loading analytics. Please try again.</div>';
            });
    }
    
    // Load Standalone Leaderboard Content (for separate Leaderboard menu item)
    let standaloneLeaderboardLoaded = false;
    function loadStandaloneLeaderboard() {
        if (standaloneLeaderboardLoaded) return; // Only load once
        
        const container = document.getElementById('standalone-leaderboard-container');
        if (!container) return;
        
        fetch('<?php echo e(route("analytics.leaderboard")); ?>')
            .then(response => response.text())
            .then(html => {
                container.innerHTML = html;
                standaloneLeaderboardLoaded = true;
                
                // Attach filter form handler
                attachLeaderboardFilterHandler();
            })
            .catch(error => {
                console.error('Error loading leaderboard:', error);
                container.innerHTML = '<div class="alert alert-danger">Error loading leaderboard. Please try again.</div>';
            });
    }
    
    // Attach filter form handler for leaderboard
    function attachLeaderboardFilterHandler() {
        const filterForm = document.getElementById('leaderboard-filter-form');
        if (filterForm) {
            filterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const params = new URLSearchParams(formData).toString();
                
                const container = document.getElementById('standalone-leaderboard-container');
                if (container) {
                    container.innerHTML = '<p class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading leaderboard...</p>';
                    
                    fetch('<?php echo e(route("analytics.leaderboard")); ?>?' + params)
                        .then(response => response.text())
                        .then(html => {
                            container.innerHTML = html;
                            attachLeaderboardFilterHandler();
                        })
                        .catch(error => {
                            console.error('Error filtering leaderboard:', error);
                            container.innerHTML = '<div class="alert alert-danger">Error loading leaderboard. Please try again.</div>';
                        });
                }
            });
        }
    }
    
    // =====================================================
    // SAS MEETING MANAGEMENT FUNCTIONS
    // =====================================================
    
    function openSasMeetingModal(meetingData = null) {
        const modal = document.getElementById('sasMeetingModal');
        const form = document.getElementById('sasMeetingForm');
        const title = document.getElementById('sasMeetingModalTitle');
        const saveBtn = document.getElementById('sasMeetingSaveBtn');
        
        // Reset form
        form.reset();
        document.getElementById('sasMeetingId').value = '';
        
        // Set default date to today and prevent selecting past dates
        const today = new Date().toISOString().split('T')[0];
        const sasDateEl = document.getElementById('sasMeetingDate');
        sasDateEl.value = today;
        sasDateEl.min = today;

        // If editing, ensure the minimum remains today so user cannot set a past date
        if (meetingData) {
            sasDateEl.min = today;
        }
        
        if (meetingData) {
            // Edit mode
            title.innerHTML = '<i class="fas fa-edit"></i> Edit Meeting';
            saveBtn.textContent = 'Update Meeting';
            document.getElementById('sasMeetingId').value = meetingData.id;
            document.getElementById('sasMeetingTitle').value = meetingData.title || '';
            document.getElementById('sasMeetingDate').value = meetingData.date || '';
            document.getElementById('sasMeetingStartTime').value = meetingData.startTime || '';
            document.getElementById('sasMeetingEndTime').value = meetingData.endTime || '';
            document.getElementById('sasMeetingLocation').value = meetingData.location || '';
            document.getElementById('sasMeetingDescription').value = meetingData.description || '';
        } else {
            // Create mode
            title.innerHTML = '<i class="fas fa-calendar-plus"></i> Create New Meeting';
            saveBtn.textContent = 'Save Meeting';
        }
        
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Focus on title field
        setTimeout(() => document.getElementById('sasMeetingTitle').focus(), 100);
    }
    
    function closeSasMeetingModal() {
        const modal = document.getElementById('sasMeetingModal');
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
    
    async function saveSasMeeting(event) {
        event.preventDefault();
        
        const meetingId = document.getElementById('sasMeetingId').value;
        const date = document.getElementById('sasMeetingDate').value;
        const startTime = document.getElementById('sasMeetingStartTime').value;
        const endTime = document.getElementById('sasMeetingEndTime').value;
        
        // Validate end time is after start time
        if (endTime <= startTime) {
            showNotification('error', 'End time must be after start time');
            return;
        }
        
        // Combine date and time
        const start = `${date}T${startTime}:00`;
        const end = `${date}T${endTime}:00`;

        // Prevent scheduling in the past (client-side guard)
        const now = new Date();
        if (new Date(start) < now) {
            showNotification('error', 'Meeting start date/time cannot be in the past');
            return;
        }        
        const data = {
            title: document.getElementById('sasMeetingTitle').value,
            start: start,
            end: end,
            location: document.getElementById('sasMeetingLocation').value,
            description: document.getElementById('sasMeetingDescription').value
        };
        
        try {
            let url = '/calendar/meetings';
            let method = 'POST';
            
            if (meetingId) {
                url = `/calendar/meetings/${meetingId}`;
                method = 'PUT';
            }
            
            const response = await fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            
            if (response.ok && result.success) {
                closeSasMeetingModal();
                showNotification('success', meetingId ? 'Meeting updated successfully!' : 'Meeting created successfully!');
                
                // Reload calendar to show new meeting
                calendarLoaded = false;
                loadCalendar();
            } else if (result.errors) {
                // Handle Laravel validation errors
                const errorMessages = Object.values(result.errors).flat().join(', ');
                showNotification('error', errorMessages);
            } else {
                showNotification('error', result.error || result.message || 'Failed to save meeting');
            }
        } catch (error) {
            console.error('Error saving meeting:', error);
            showNotification('error', 'Error saving meeting. Please try again.');
        }
    }
    
    async function deleteSasMeeting(meetingId) {
        if (!confirm('Are you sure you want to delete this meeting?')) return;
        
        try {
            const response = await fetch(`/calendar/meetings/${meetingId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json'
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                showNotification('success', 'Meeting deleted successfully!');
                calendarLoaded = false;
                loadCalendar();
            } else {
                showNotification('error', result.error || 'Failed to delete meeting');
            }
        } catch (error) {
            console.error('Error deleting meeting:', error);
            showNotification('error', 'Error deleting meeting. Please try again.');
        }
    }
    
    // Load Calendar Content
    let calendarLoaded = false;
    function loadCalendar() {
        if (calendarLoaded) return;
        
        const container = document.getElementById('calendar-container');
        if (!container) {
            console.log('Calendar container not found, skipping calendar load');
            return;
        }
        
        container.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading calendar...</p></div>';
        
        fetch('/calendar/partial')
            .then(response => response.text())
            .then(html => {
                container.innerHTML = html;
                calendarLoaded = true;
                
                // Execute scripts that were loaded via AJAX
                const scripts = container.querySelectorAll('script');
                scripts.forEach(oldScript => {
                    const newScript = document.createElement('script');
                    if (oldScript.src) {
                        newScript.src = oldScript.src;
                    } else {
                        newScript.textContent = oldScript.textContent;
                    }
                    oldScript.parentNode.replaceChild(newScript, oldScript);
                });
            })
            .catch(error => {
                console.error('Error loading calendar:', error);
                container.innerHTML = '<div class="alert alert-danger" style="margin: 20px;"><i class="fas fa-exclamation-triangle"></i> Error loading calendar. Please try again.</div>';
            });
    }

    // Load Leaderboard Content for Reports Tab
    let leaderboardLoaded = false;
    function loadLeaderboard() {
        if (leaderboardLoaded) return; // Only load once
        
        const container = document.getElementById('leaderboard-container');
        if (!container) return;
        
        fetch('<?php echo e(route("analytics.leaderboard")); ?>')
            .then(response => response.text())
            .then(html => {
                container.innerHTML = html;
                leaderboardLoaded = true;
                
                // Attach filter form handler
                attachLeaderboardFilterHandler();
            })
            .catch(error => {
                console.error('Error loading leaderboard:', error);
                container.innerHTML = '<div class="alert alert-danger">Error loading leaderboard. Please try again.</div>';
            });
    }
    
    // Initialize Reports Tabs
    function initReportsTabs() {
        const tabButtons = document.querySelectorAll('.reports-tabs .tab-button');
        const tabContents = document.querySelectorAll('.reports-tab-content');
        
        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetTab = this.dataset.reportsTab;
                
                // Update button styles
                tabButtons.forEach(btn => {
                    btn.style.borderBottomColor = 'transparent';
                    btn.style.color = '#666';
                    btn.classList.remove('active');
                });
                this.style.borderBottomColor = '#0066cc';
                this.style.color = '#0066cc';
                this.classList.add('active');
                
                // Hide all tab contents
                tabContents.forEach(content => {
                    content.style.display = 'none';
                    content.classList.remove('active');
                });
                
                // Show target tab content
                const targetContent = document.getElementById(targetTab + '-tab');
                if (targetContent) {
                    targetContent.style.display = 'block';
                    targetContent.classList.add('active');
                }
                
                // Load content if needed
                if (targetTab === 'analytics') {
                    loadAnalytics();
                } else if (targetTab === 'leaderboard') {
                    loadLeaderboard();
                }
            });
        });
    }
    
    // =====================================================
    // ACCREDITATION PORTAL MANAGEMENT FUNCTIONS
    // =====================================================
    
    let accreditationSchedulesLoaded = false;
    let accreditationData = null;
    
    function loadAccreditationSchedules() {
        console.log('Loading accreditation schedules...');
        
        const tableBody = document.getElementById('schedulesTableBody');
        if (tableBody) {
            tableBody.innerHTML = '<tr><td colspan="8" class="text-center" style="padding: 40px; color: #6b7280;"><i class="fas fa-spinner fa-spin"></i> Loading schedules...</td></tr>';
        }
        
        fetch('/sas/accreditation-schedule', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                accreditationData = result.data;
                updateAccreditationPortalUI(result.data);
                accreditationSchedulesLoaded = true;
            } else {
                console.error('Failed to load accreditation schedules:', result.message);
                showAccreditationError('Failed to load schedules: ' + (result.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error loading accreditation schedules:', error);
            showAccreditationError('Error loading schedules. Please try again.');
        });
    }
    
    function updateAccreditationPortalUI(data) {
        // Update portal status
        const statusIndicator = document.getElementById('portalStatusIndicator');
        const statusText = document.getElementById('portalStatusText');
        const portalTermInfo = document.getElementById('portalTermInfo');
        const openBtn = document.getElementById('openPortalBtn');
        const closeBtn = document.getElementById('closePortalBtn');
        
        if (data.is_portal_open) {
            statusText.textContent = 'OPEN';
            statusIndicator.querySelector('.status-dot').style.background = '#10b981';
            portalTermInfo.textContent = `Current: ${data.current_term} | ${data.remaining_days} days remaining`;
            if (openBtn) openBtn.style.display = 'none';
            if (closeBtn) closeBtn.style.display = 'inline-flex';
        } else {
            statusText.textContent = 'CLOSED';
            statusIndicator.querySelector('.status-dot').style.background = '#ef4444';
            portalTermInfo.textContent = 'No active accreditation period';
            if (openBtn) openBtn.style.display = 'inline-flex';
            if (closeBtn) closeBtn.style.display = 'none';
        }
        
        // Update quick stats
        document.getElementById('currentTermName').textContent = data.current_term || 'No Active Term';
        document.getElementById('remainingDays').textContent = data.is_portal_open ? (data.remaining_days + ' days') : '--';
        document.getElementById('totalSchedules').textContent = data.schedules?.length || 0;
        
        // Update schedules table
        updateSchedulesTable(data.schedules);
    }
    
    function updateSchedulesTable(schedules) {
        const tableBody = document.getElementById('schedulesTableBody');
        if (!tableBody) return;
        
        if (!schedules || schedules.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="8" class="text-center" style="padding: 40px; color: #6b7280;"><i class="fas fa-calendar-times"></i> No accreditation schedules found. Create one to get started.</td></tr>';
            return;
        }
        
        tableBody.innerHTML = schedules.map(schedule => {
            const isActive = schedule.is_active && new Date(schedule.start_date) <= new Date() && new Date(schedule.end_date) >= new Date();
            const statusBadge = isActive 
                ? '<span style="background: #dcfce7; color: #166534; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 500;">Active</span>'
                : schedule.is_active 
                    ? '<span style="background: #fef3c7; color: #92400e; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 500;">Scheduled</span>'
                    : '<span style="background: #f3f4f6; color: #6b7280; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 500;">Inactive</span>';
            
            return `
                <tr style="border-bottom: 1px solid #f3f4f6;">
                    <td style="padding: 15px; font-weight: 500;">${schedule.term_name}</td>
                    <td style="padding: 15px;">${schedule.academic_year}</td>
                    <td style="padding: 15px;">${formatDate(schedule.start_date)}</td>
                    <td style="padding: 15px;">${formatDate(schedule.end_date)}</td>
                    <td style="padding: 15px; text-align: center;">${statusBadge}</td>
                    <td style="padding: 15px; text-align: center;">
                        ${schedule.allow_new_applications 
                            ? '<i class="fas fa-check-circle" style="color: #10b981;"></i>' 
                            : '<i class="fas fa-times-circle" style="color: #ef4444;"></i>'}
                    </td>
                    <td style="padding: 15px; text-align: center;">
                        ${schedule.allow_resubmissions 
                            ? '<i class="fas fa-check-circle" style="color: #10b981;"></i>' 
                            : '<i class="fas fa-times-circle" style="color: #ef4444;"></i>'}
                    </td>
                    <td style="padding: 15px; text-align: center;">
                        <div style="display: flex; gap: 8px; justify-content: center;">
                            ${!isActive ? `
                                <button onclick="activateSchedule(${schedule.id})" class="btn btn-sm btn-success" style="padding: 6px 12px; font-size: 0.8rem;" title="Activate">
                                    <i class="fas fa-play"></i>
                                </button>
                            ` : `
                                <button onclick="deactivateSchedule(${schedule.id})" class="btn btn-sm btn-warning" style="padding: 6px 12px; font-size: 0.8rem;" title="Deactivate">
                                    <i class="fas fa-pause"></i>
                                </button>
                            `}
                            <button onclick="editSchedule(${schedule.id})" class="btn btn-sm btn-primary" style="padding: 6px 12px; font-size: 0.8rem;" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteSchedule(${schedule.id})" class="btn btn-sm btn-danger" style="padding: 6px 12px; font-size: 0.8rem;" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }
    
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }
    
    function showAccreditationError(message) {
        const tableBody = document.getElementById('schedulesTableBody');
        if (tableBody) {
            tableBody.innerHTML = `<tr><td colspan="8" class="text-center" style="padding: 40px; color: #ef4444;"><i class="fas fa-exclamation-triangle"></i> ${message}</td></tr>`;
        }
    }
    
    function toggleAccreditationPortal(open) {
        const action = open ? 'open' : 'close';
        
        if (!confirm(`Are you sure you want to ${action} the accreditation portal?`)) {
            return;
        }
        
        fetch('/sas/accreditation-schedule/toggle', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({ open: open })
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert(result.message);
                loadAccreditationSchedules();
            } else {
                alert('Error: ' + (result.message || 'Failed to toggle portal status'));
            }
        })
        .catch(error => {
            console.error('Error toggling portal:', error);
            alert('Error toggling portal status. Please try again.');
        });
    }
    
    function showCreateScheduleModal() {
        document.getElementById('scheduleModalTitle').textContent = 'Create Accreditation Schedule';
        document.getElementById('scheduleForm').reset();
        document.getElementById('scheduleId').value = '';
        document.getElementById('allowNewApps').checked = true;
        document.getElementById('allowResubmissions').checked = true;
        document.getElementById('scheduleModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    function closeScheduleModal() {
        document.getElementById('scheduleModal').style.display = 'none';
        document.body.style.overflow = 'auto';
    }
    
    function editSchedule(scheduleId) {
        const schedule = accreditationData?.schedules?.find(s => s.id == scheduleId);
        if (!schedule) {
            alert('Schedule not found');
            return;
        }
        
        document.getElementById('scheduleModalTitle').textContent = 'Edit Accreditation Schedule';
        document.getElementById('scheduleId').value = schedule.id;
        document.getElementById('termName').value = schedule.term_name;
        document.getElementById('academicYear').value = schedule.academic_year;
        document.getElementById('semester').value = schedule.semester;
        document.getElementById('startDate').value = schedule.start_date.split('T')[0];
        document.getElementById('endDate').value = schedule.end_date.split('T')[0];
        document.getElementById('scheduleDescription').value = schedule.description || '';
        document.getElementById('isActive').checked = schedule.is_active;
        document.getElementById('allowNewApps').checked = schedule.allow_new_applications;
        document.getElementById('allowResubmissions').checked = schedule.allow_resubmissions;
        
        document.getElementById('scheduleModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    
    function activateSchedule(scheduleId) {
        if (!confirm('Activate this schedule? This will deactivate any other active schedule.')) {
            return;
        }
        
        fetch(`/sas/accreditation-schedule/${scheduleId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({ is_active: true })
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert('Schedule activated successfully');
                loadAccreditationSchedules();
            } else {
                alert('Error: ' + (result.message || 'Failed to activate schedule'));
            }
        })
        .catch(error => {
            console.error('Error activating schedule:', error);
            alert('Error activating schedule. Please try again.');
        });
    }
    
    function deactivateSchedule(scheduleId) {
        if (!confirm('Deactivate this schedule? The accreditation portal will be closed.')) {
            return;
        }
        
        fetch(`/sas/accreditation-schedule/${scheduleId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({ is_active: false })
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert('Schedule deactivated successfully');
                loadAccreditationSchedules();
            } else {
                alert('Error: ' + (result.message || 'Failed to deactivate schedule'));
            }
        })
        .catch(error => {
            console.error('Error deactivating schedule:', error);
            alert('Error deactivating schedule. Please try again.');
        });
    }
    
    function deleteSchedule(scheduleId) {
        if (!confirm('Are you sure you want to delete this schedule? This action cannot be undone.')) {
            return;
        }
        
        fetch(`/sas/accreditation-schedule/${scheduleId}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert('Schedule deleted successfully');
                loadAccreditationSchedules();
            } else {
                alert('Error: ' + (result.message || 'Failed to delete schedule'));
            }
        })
        .catch(error => {
            console.error('Error deleting schedule:', error);
            alert('Error deleting schedule. Please try again.');
        });
    }
    
    // Handle schedule form submission
    document.addEventListener('DOMContentLoaded', function() {
        const scheduleForm = document.getElementById('scheduleForm');
        if (scheduleForm) {
            scheduleForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const scheduleId = document.getElementById('scheduleId').value;
                const isEditing = !!scheduleId;
                
                const formData = {
                    term_name: document.getElementById('termName').value,
                    academic_year: document.getElementById('academicYear').value,
                    semester: document.getElementById('semester').value,
                    start_date: document.getElementById('startDate').value,
                    end_date: document.getElementById('endDate').value,
                    description: document.getElementById('scheduleDescription').value,
                    is_active: document.getElementById('isActive').checked,
                    allow_new_applications: document.getElementById('allowNewApps').checked,
                    allow_resubmissions: document.getElementById('allowResubmissions').checked
                };
                
                const url = isEditing 
                    ? `/sas/accreditation-schedule/${scheduleId}` 
                    : '/sas/accreditation-schedule';
                
                const method = isEditing ? 'PUT' : 'POST';
                
                fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify(formData)
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        alert(isEditing ? 'Schedule updated successfully' : 'Schedule created successfully');
                        closeScheduleModal();
                        loadAccreditationSchedules();
                    } else {
                        if (result.errors) {
                            const errorMessages = Object.values(result.errors).flat().join('\n');
                            alert('Validation errors:\n' + errorMessages);
                        } else {
                            alert('Error: ' + (result.message || 'Failed to save schedule'));
                        }
                    }
                })
                .catch(error => {
                    console.error('Error saving schedule:', error);
                    alert('Error saving schedule. Please try again.');
                });
            });
        }
    });

    // Load Finance Content
    let financeLoaded = false;
    function loadFinance() {
        if (financeLoaded) return;
        
        const container = document.getElementById('finance-container');
        if (!container) {
            console.log('Finance container not found, skipping finance load');
            return;
        }
        
        container.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading finance data...</p></div>';
        
        fetch('<?php echo e(route("finance.reports.partial")); ?>')
            .then(response => response.text())
            .then(html => {
                container.innerHTML = html;
                financeLoaded = true;
            })
            .catch(error => {
                console.error('Error loading finance:', error);
                container.innerHTML = '<div class="alert alert-danger" style="margin: 20px; text-align: center;"><p style="margin-bottom: 15px;">Error loading finance data.</p><button onclick="retryLoadFinance()" class="btn btn-danger"><i class="fas fa-sync-alt"></i> Retry</button></div>';
            });
    }

    function retryLoadFinance() {
        financeLoaded = false;
        loadFinance();
    }

    function applyFinanceFilters() {
        const container = document.getElementById('finance-container');
        if (!container) return;
        
        // Build query params from filters
        const params = new URLSearchParams();
        
        const status = document.getElementById('financeStatusFilter')?.value;
        const college = document.getElementById('financeCollegeFilter')?.value;
        const dateFrom = document.getElementById('financeDateFrom')?.value;
        const dateTo = document.getElementById('financeDateTo')?.value;
        const sort = document.getElementById('financeSortFilter')?.value;
        
        if (status) params.append('status', status);
        if (college) params.append('college', college);
        if (dateFrom) params.append('date_from', dateFrom);
        if (dateTo) params.append('date_to', dateTo);
        if (sort) params.append('sort', sort);
        
        const url = `<?php echo e(route("finance.reports.partial")); ?>?${params.toString()}`;
        
        container.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading finance data...</p></div>';
        
        fetch(url)
            .then(response => response.text())
            .then(html => {
                container.innerHTML = html;
            })
            .catch(error => {
                console.error('Error loading finance:', error);
                container.innerHTML = '<div class="alert alert-danger" style="margin: 20px; text-align: center;"><p style="margin-bottom: 15px;">Error loading finance data.</p><button onclick="applyFinanceFilters()" class="btn btn-danger"><i class="fas fa-sync-alt"></i> Retry</button></div>';
            });
    }

    async function viewFinanceReport(reportId) {
        const modal = document.getElementById('financeReportModal');
        const modalContent = document.getElementById('financeModalContent');
        const modalTitle = document.getElementById('financeModalTitle');
        
        if (!modal || !modalContent) return;
        
        // Show modal with loading state
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        modalContent.innerHTML = `
            <div style="text-align: center; padding: 40px;">
                <i class="fas fa-spinner fa-spin fa-2x" style="color: #667eea;"></i>
                <p style="margin-top: 15px; color: #666;">Loading report details...</p>
            </div>
        `;
        
        try {
            const response = await fetch(`<?php echo e(url('/finance/reports')); ?>/${reportId}?format=json`);
            const data = await response.json();
            
            if (data.success && data.report) {
                const report = data.report;
                modalTitle.textContent = `Finance Report #${report.finance_id}`;
                
                const statusColors = {
                    'DRAFT': 'background: #6c757d; color: white;',
                    'SUBMITTED': 'background: #28a745; color: white;',
                    'ARCHIVED': 'background: #17a2b8; color: white;'
                };
                const statusStyle = statusColors[report.status?.toUpperCase()] || 'background: #6c757d; color: white;';
                
                const netClass = report.net_amount >= 0 ? 'color: #28a745;' : 'color: #dc3545;';
                
                let expensesHtml = '';
                if (report.expenses && report.expenses.length > 0) {
                    expensesHtml = report.expenses.map(exp => `
                        <tr>
                            <td style="padding: 8px 10px; border-bottom: 1px solid #eee;">${exp.description || 'N/A'}</td>
                            <td style="padding: 8px 10px; border-bottom: 1px solid #eee; text-align: right;">₱${parseFloat(exp.amount || 0).toLocaleString('en-PH', {minimumFractionDigits: 2})}</td>
                        </tr>
                    `).join('');
                } else {
                    expensesHtml = '<tr><td colspan="2" style="padding: 15px; text-align: center; color: #6c757d;">No expenses recorded</td></tr>';
                }
                
                let incomeHtml = '';
                if (report.income && report.income.length > 0) {
                    incomeHtml = report.income.map(inc => `
                        <tr>
                            <td style="padding: 8px 10px; border-bottom: 1px solid #eee;">${inc.description || 'N/A'}</td>
                            <td style="padding: 8px 10px; border-bottom: 1px solid #eee; text-align: right;">₱${parseFloat(inc.amount || 0).toLocaleString('en-PH', {minimumFractionDigits: 2})}</td>
                        </tr>
                    `).join('');
                } else {
                    incomeHtml = '<tr><td colspan="2" style="padding: 15px; text-align: center; color: #6c757d;">No income recorded</td></tr>';
                }
                
                modalContent.innerHTML = `
                    <div style="margin-bottom: 20px;">
                        <span style="padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; text-transform: uppercase; ${statusStyle}">
                            ${report.status || 'DRAFT'}
                        </span>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 25px;">
                        <div style="background: #f8f9fa; border-radius: 8px; padding: 15px;">
                            <div style="font-size: 13px; color: #6c757d; margin-bottom: 5px;"><i class="fas fa-calendar-alt" style="width: 20px;"></i> Event</div>
                            <div style="font-weight: 600; color: #333;">${report.event_name || 'N/A'}</div>
                        </div>
                        <div style="background: #f8f9fa; border-radius: 8px; padding: 15px;">
                            <div style="font-size: 13px; color: #6c757d; margin-bottom: 5px;"><i class="fas fa-building" style="width: 20px;"></i> Organization</div>
                            <div style="font-weight: 600; color: #333;">${report.organization_name || 'N/A'}</div>
                        </div>
                        <div style="background: #f8f9fa; border-radius: 8px; padding: 15px;">
                            <div style="font-size: 13px; color: #6c757d; margin-bottom: 5px;"><i class="fas fa-calendar" style="width: 20px;"></i> Event Date</div>
                            <div style="font-weight: 600; color: #333;">${report.event_date || 'N/A'}</div>
                        </div>
                        <div style="background: #f8f9fa; border-radius: 8px; padding: 15px;">
                            <div style="font-size: 13px; color: #6c757d; margin-bottom: 5px;"><i class="fas fa-graduation-cap" style="width: 20px;"></i> College</div>
                            <div style="font-weight: 600; color: #333;">${report.college || 'N/A'}</div>
                        </div>
                    </div>
                    
                    <!-- Financial Summary -->
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 25px;">
                        <div style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; border-radius: 8px; padding: 15px; text-align: center;">
                            <div style="font-size: 12px; opacity: 0.9; margin-bottom: 5px;">Total Income</div>
                            <div style="font-size: 20px; font-weight: 700;">₱${parseFloat(report.total_income || 0).toLocaleString('en-PH', {minimumFractionDigits: 2})}</div>
                        </div>
                        <div style="background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%); color: white; border-radius: 8px; padding: 15px; text-align: center;">
                            <div style="font-size: 12px; opacity: 0.9; margin-bottom: 5px;">Total Expenses</div>
                            <div style="font-size: 20px; font-weight: 700;">₱${parseFloat(report.total_expenses || 0).toLocaleString('en-PH', {minimumFractionDigits: 2})}</div>
                        </div>
                        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 8px; padding: 15px; text-align: center;">
                            <div style="font-size: 12px; opacity: 0.9; margin-bottom: 5px;">Net Profit</div>
                            <div style="font-size: 20px; font-weight: 700;">₱${parseFloat(report.net_amount || 0).toLocaleString('en-PH', {minimumFractionDigits: 2})}</div>
                        </div>
                    </div>
                    
                    <!-- Income Details -->
                    <div style="margin-bottom: 20px;">
                        <h5 style="font-size: 14px; font-weight: 600; color: #28a745; margin-bottom: 10px;"><i class="fas fa-arrow-down"></i> Income</h5>
                        <table style="width: 100%; border-collapse: collapse; font-size: 13px; background: #f8f9fa; border-radius: 8px; overflow: hidden;">
                            <thead>
                                <tr style="background: #e9ecef;">
                                    <th style="padding: 10px; text-align: left;">Description</th>
                                    <th style="padding: 10px; text-align: right;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${incomeHtml}
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Expense Details -->
                    <div style="margin-bottom: 20px;">
                        <h5 style="font-size: 14px; font-weight: 600; color: #dc3545; margin-bottom: 10px;"><i class="fas fa-arrow-up"></i> Expenses</h5>
                        <table style="width: 100%; border-collapse: collapse; font-size: 13px; background: #f8f9fa; border-radius: 8px; overflow: hidden;">
                            <thead>
                                <tr style="background: #e9ecef;">
                                    <th style="padding: 10px; text-align: left;">Description</th>
                                    <th style="padding: 10px; text-align: right;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${expensesHtml}
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Supporting Documents -->
                    ${(report.supporting_document || (report.receipt_documents && report.receipt_documents.length > 0)) ? `
                    <div style="margin-bottom: 20px; padding: 15px; background: #e7f3ff; border-radius: 8px; border: 1px solid #b6d4fe;">
                        <h5 style="font-size: 14px; font-weight: 600; color: #0d6efd; margin-bottom: 12px;"><i class="fas fa-file-alt"></i> Supporting Documents & Receipts</h5>
                        <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                            ${report.supporting_document ? `
                            <div style="display: flex; align-items: center; gap: 10px; background: white; padding: 10px 15px; border-radius: 6px; border: 1px solid #dee2e6; flex: 1; min-width: 280px;">
                                <i class="fas ${report.supporting_document.toLowerCase().endsWith('.pdf') ? 'fa-file-pdf' : 'fa-file-image'}" style="font-size: 24px; color: ${report.supporting_document.toLowerCase().endsWith('.pdf') ? '#dc3545' : '#3b82f6'};"></i>
                                <div style="flex: 1; min-width: 0;">
                                    <div style="font-weight: 600; color: #333; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${report.supporting_document.split('/').pop()}</div>
                                    <div style="font-size: 12px; color: #6c757d;">Main Supporting Document</div>
                                </div>
                                <a href="/finance/reports/${report.finance_id}/download/supporting" target="_blank" style="background: #0d6efd; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="/finance/reports/${report.finance_id}/download/supporting?download=1" style="background: #28a745; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                            ` : ''}
                            ${report.receipt_documents && report.receipt_documents.length > 0 ? report.receipt_documents.map((doc, index) => {
                                const fileName = doc.split('/').pop();
                                const fileExt = fileName.split('.').pop().toLowerCase();
                                const isPdf = fileExt === 'pdf';
                                return `
                                <div style="display: flex; align-items: center; gap: 10px; background: white; padding: 10px 15px; border-radius: 6px; border: 1px solid #dee2e6; flex: 1; min-width: 280px;">
                                    <i class="fas ${isPdf ? 'fa-file-pdf' : 'fa-file-image'}" style="font-size: 24px; color: ${isPdf ? '#dc3545' : '#3b82f6'};"></i>
                                    <div style="flex: 1; min-width: 0;">
                                        <div style="font-weight: 600; color: #333; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${fileName}</div>
                                        <div style="font-size: 12px; color: #6c757d;">Receipt Document ${index + 1}</div>
                                    </div>
                                    <a href="/finance/reports/${report.finance_id}/download/receipt/${index}" target="_blank" style="background: #0d6efd; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <a href="/finance/reports/${report.finance_id}/download/receipt/${index}?download=1" style="background: #28a745; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                                `;
                            }).join('') : ''}
                        </div>
                    </div>
                    ` : ''}
                    
                    <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                        <button onclick="closeFinanceModal()" class="btn btn-secondary">Close</button>
                    </div>
                `;
            } else {
                modalContent.innerHTML = `
                    <div style="text-align: center; padding: 40px; color: #dc3545;">
                        <i class="fas fa-exclamation-triangle fa-2x" style="margin-bottom: 15px;"></i>
                        <p>Unable to load report details.</p>
                        <button onclick="closeFinanceModal()" class="btn btn-secondary mt-3">Close</button>
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error fetching finance report:', error);
            modalContent.innerHTML = `
                <div style="text-align: center; padding: 40px; color: #dc3545;">
                    <i class="fas fa-exclamation-triangle fa-2x" style="margin-bottom: 15px;"></i>
                    <p>Error loading report details. Please try again.</p>
                    <button onclick="closeFinanceModal()" class="btn btn-secondary mt-3">Close</button>
                </div>
            `;
        }
    }
    
    function closeFinanceModal() {
        const modal = document.getElementById('financeReportModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    }
    
    // Close finance modal when clicking outside
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('financeReportModal');
        if (e.target === modal) {
            closeFinanceModal();
        }
    });

    // Load Events Content
    let eventsLoaded = false;
    function loadEvents() {
        if (eventsLoaded) return;
        
        const container = document.getElementById('eventsListContainer');
        if (!container) {
            console.log('Events list container not found, skipping events load');
            return;
        }
        
        fetchEventsData();
        eventsLoaded = true;
        
        // Set up filter listeners
        setupEventsFilters();
    }
    
    function setupEventsFilters() {
        // Filter change handlers
        const filters = ['eventsCollegeFilter', 'eventsStatusFilter', 'eventsDateFrom', 'eventsDateTo', 'eventsIgpOnly', 'eventsSdgOnly'];
        filters.forEach(filterId => {
            const element = document.getElementById(filterId);
            if (element) {
                element.addEventListener('change', () => fetchEventsData());
            }
        });
        
        // Search with debounce
        const searchInput = document.getElementById('eventsSearchInput');
        let searchTimeout;
        if (searchInput) {
            searchInput.addEventListener('input', () => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => fetchEventsData(), 500);
            });
        }
    }
    
    function refreshEventsHub() {
        eventsLoaded = false;
        fetchEventsData();
    }
    
    function clearEventsFilters() {
        // Reset all filter inputs
        const collegeFilter = document.getElementById('eventsCollegeFilter');
        const statusFilter = document.getElementById('eventsStatusFilter');
        const dateFrom = document.getElementById('eventsDateFrom');
        const dateTo = document.getElementById('eventsDateTo');
        const igpOnly = document.getElementById('eventsIgpOnly');
        const sdgOnly = document.getElementById('eventsSdgOnly');
        const searchInput = document.getElementById('eventsSearchInput');
        
        if (collegeFilter) collegeFilter.value = '';
        if (statusFilter) statusFilter.value = '';
        if (dateFrom) dateFrom.value = '';
        if (dateTo) dateTo.value = '';
        if (igpOnly) igpOnly.checked = false;
        if (sdgOnly) sdgOnly.checked = false;
        if (searchInput) searchInput.value = '';
        
        // Refresh the events list
        refreshEventsHub();
    }
    
    async function viewEventDetails(eventId) {
        const modal = document.getElementById('eventDetailsModal');
        const modalContent = document.getElementById('eventModalContent');
        const modalTitle = document.getElementById('eventModalTitle');
        
        if (!modal || !modalContent) return;
        
        // Show modal with loading state
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        modalContent.innerHTML = `
            <div style="text-align: center; padding: 40px;">
                <i class="fas fa-spinner fa-spin fa-2x" style="color: #667eea;"></i>
                <p style="margin-top: 15px; color: #666;">Loading event details...</p>
            </div>
        `;
        
        try {
            const response = await fetch(`<?php echo e(url('/sas/events-hub')); ?>/${eventId}?format=json`);
            const data = await response.json();
            
            if (data.success && data.event) {
                const event = data.event;
                modalTitle.textContent = event.event_name || 'Event Details';
                
                // Status colors based on ev_status values
                const statusColors = {
                    'COMPLETED': 'background: #28a745; color: white;',
                    'ONGOING': 'background: #ffc107; color: #333;',
                    'PENDING': 'background: #6c757d; color: white;',
                    'CANCELLED': 'background: #dc3545; color: white;',
                    'APPROVED': 'background: #17a2b8; color: white;'
                };
                const statusStyle = statusColors[event.event_status?.toUpperCase()] || 'background: #6c757d; color: white;';
                
                modalContent.innerHTML = `
                    <div style="margin-bottom: 20px;">
                        <span style="padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; text-transform: uppercase; ${statusStyle}">
                            ${event.event_status || 'PENDING'}
                        </span>
                        ${event.is_igp_event ? '<span class="badge" style="background: #28a745; color: white; padding: 6px 12px; border-radius: 6px; font-size: 12px; margin-left: 10px;">IGP Event</span>' : ''}
                        ${event.is_sdg_aligned ? '<span class="badge" style="background: #17a2b8; color: white; padding: 6px 12px; border-radius: 6px; font-size: 12px; margin-left: 10px;">SDG-Aligned</span>' : ''}
                    </div>
                    
                    <div style="background: #f8f9fa; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                        <h5 style="margin: 0 0 10px 0; color: #495057; font-size: 14px; text-transform: uppercase; letter-spacing: 0.5px;">Description</h5>
                        <p style="margin: 0; color: #333; line-height: 1.6;">${event.description || 'No description provided'}</p>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 20px;">
                        <div style="background: #f8f9fa; border-radius: 8px; padding: 15px;">
                            <div style="font-size: 13px; color: #6c757d; margin-bottom: 5px;"><i class="fas fa-building" style="width: 20px;"></i> Organization</div>
                            <div style="font-weight: 600; color: #333;">${event.organization_name || 'N/A'}</div>
                        </div>
                        <div style="background: #f8f9fa; border-radius: 8px; padding: 15px;">
                            <div style="font-size: 13px; color: #6c757d; margin-bottom: 5px;"><i class="fas fa-graduation-cap" style="width: 20px;"></i> College</div>
                            <div style="font-weight: 600; color: #333;">${event.organization_college || 'N/A'}</div>
                        </div>
                        <div style="background: #f8f9fa; border-radius: 8px; padding: 15px;">
                            <div style="font-size: 13px; color: #6c757d; margin-bottom: 5px;"><i class="fas fa-map-marker-alt" style="width: 20px;"></i> Location</div>
                            <div style="font-weight: 600; color: #333;">${event.location || 'TBD'}</div>
                        </div>
                        <div style="background: #f8f9fa; border-radius: 8px; padding: 15px;">
                            <div style="font-size: 13px; color: #6c757d; margin-bottom: 5px;"><i class="fas fa-calendar" style="width: 20px;"></i> Date</div>
                            <div style="font-weight: 600; color: #333;">${event.start_date || 'TBD'} ${event.end_date ? ' - ' + event.end_date : ''}</div>
                        </div>
                    </div>
                    
                    ${event.selected_sdgs && event.selected_sdgs.length > 0 ? `
                        <div style="background: #e8f5e9; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                            <h5 style="margin: 0 0 10px 0; color: #2e7d32; font-size: 14px;"><i class="fas fa-leaf"></i> SDG Goals</h5>
                            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                ${event.selected_sdgs.map(sdg => `<span style="background: #28a745; color: white; padding: 4px 10px; border-radius: 4px; font-size: 12px;">${sdg}</span>`).join('')}
                            </div>
                        </div>
                    ` : ''}
                    
                    <!-- Attendance & Ratings Section -->
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 20px;">
                        <!-- Attendance Stats -->
                        <div style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); border-radius: 12px; padding: 20px; color: white;">
                            <h5 style="margin: 0 0 15px 0; font-size: 14px; opacity: 0.9;"><i class="fas fa-users"></i> Event Attendance</h5>
                            <div style="font-size: 32px; font-weight: 700; margin-bottom: 10px;">${event.attendance?.total || 0}</div>
                            <div style="display: flex; gap: 15px; font-size: 13px; opacity: 0.9;">
                                <span><i class="fas fa-user-check"></i> Members: ${event.attendance?.members || 0}</span>
                                <span><i class="fas fa-user"></i> Non-Members: ${event.attendance?.non_members || 0}</span>
                            </div>
                        </div>
                        
                        <!-- Rating Stats -->
                        <div style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 12px; padding: 20px; color: white;">
                            <h5 style="margin: 0 0 15px 0; font-size: 14px; opacity: 0.9;"><i class="fas fa-star"></i> Event Rating</h5>
                            <div style="font-size: 32px; font-weight: 700; margin-bottom: 10px;">
                                ${event.feedback?.average_rating ? event.feedback.average_rating.toFixed(1) : '0.0'}
                                <span style="font-size: 16px; opacity: 0.8;">/ 5</span>
                            </div>
                            <div style="font-size: 13px; opacity: 0.9;">
                                <i class="fas fa-comment-dots"></i> ${event.feedback?.total_responses || 0} responses
                            </div>
                        </div>
                    </div>
                    
                    <!-- Attendees List -->
                    ${event.attendance?.details && event.attendance.details.length > 0 ? `
                    <div style="background: #f8f9fa; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                        <h5 style="margin: 0 0 15px 0; color: #495057; font-size: 14px;"><i class="fas fa-list"></i> Attendees List (${event.attendance.total})</h5>
                        <div style="max-height: 200px; overflow-y: auto;">
                            <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                                <thead>
                                    <tr style="background: #e9ecef;">
                                        <th style="padding: 8px 10px; text-align: left; border-bottom: 1px solid #dee2e6;">Name</th>
                                        <th style="padding: 8px 10px; text-align: left; border-bottom: 1px solid #dee2e6;">Email</th>
                                        <th style="padding: 8px 10px; text-align: center; border-bottom: 1px solid #dee2e6;">Type</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${event.attendance.details.map(a => `
                                        <tr style="background: white;">
                                            <td style="padding: 8px 10px; border-bottom: 1px solid #eee;">${a.name}</td>
                                            <td style="padding: 8px 10px; border-bottom: 1px solid #eee;">${a.email}</td>
                                            <td style="padding: 8px 10px; text-align: center; border-bottom: 1px solid #eee;">
                                                <span style="padding: 3px 8px; border-radius: 4px; font-size: 11px; background: ${a.type === 'member' ? '#28a745' : '#6c757d'}; color: white;">${a.type}</span>
                                            </td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>
                    ` : ''}
                    
                    <!-- Feedback/Reviews List -->
                    ${event.feedback?.feedbacks && event.feedback.feedbacks.length > 0 ? `
                    <div style="background: #fff3cd; border-radius: 8px; padding: 15px; margin-bottom: 20px; border: 1px solid #ffc107;">
                        <h5 style="margin: 0 0 15px 0; color: #856404; font-size: 14px;"><i class="fas fa-comments"></i> Feedback & Reviews (${event.feedback.total_responses})</h5>
                        <div style="max-height: 200px; overflow-y: auto;">
                            ${event.feedback.feedbacks.map(f => `
                                <div style="background: white; border-radius: 6px; padding: 12px; margin-bottom: 10px; border: 1px solid #e9ecef;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                                        <div style="color: #f59e0b;">
                                            ${[1,2,3,4,5].map(i => `<i class="fas fa-star" style="color: ${i <= f.rating ? '#f59e0b' : '#dee2e6'};"></i>`).join('')}
                                            <span style="color: #333; font-weight: 600; margin-left: 8px;">${f.rating}/5</span>
                                        </div>
                                    </div>
                                    ${f.comment ? `<p style="margin: 0; color: #555; font-size: 13px; line-height: 1.5;">${f.comment}</p>` : '<p style="margin: 0; color: #999; font-size: 13px; font-style: italic;">No comment provided</p>'}
                                </div>
                            `).join('')}
                        </div>
                    </div>
                    ` : ''}
                    
                    <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                        <button onclick="closeEventModal()" class="btn btn-secondary">Close</button>
                    </div>
                `;
            } else {
                modalContent.innerHTML = `
                    <div style="text-align: center; padding: 40px; color: #dc3545;">
                        <i class="fas fa-exclamation-triangle fa-2x" style="margin-bottom: 15px;"></i>
                        <p>Unable to load event details.</p>
                        <button onclick="closeEventModal()" class="btn btn-secondary mt-3">Close</button>
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error fetching event details:', error);
            modalContent.innerHTML = `
                <div style="text-align: center; padding: 40px; color: #dc3545;">
                    <i class="fas fa-exclamation-triangle fa-2x" style="margin-bottom: 15px;"></i>
                    <p>Error loading event details. Please try again.</p>
                    <button onclick="closeEventModal()" class="btn btn-secondary mt-3">Close</button>
                </div>
            `;
        }
    }
    
    function closeEventModal() {
        const modal = document.getElementById('eventDetailsModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }
    }
    
    // Close modal when clicking outside
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('eventDetailsModal');
        if (e.target === modal) {
            closeEventModal();
        }
    });
    
    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEventModal();
        }
    });
    
    async function fetchEventsData() {
        const container = document.getElementById('eventsListContainer');
        if (!container) return;
        
        container.innerHTML = `
            <div style="text-align: center; padding: 60px 20px; color: #666;">
                <i class="fas fa-spinner fa-spin fa-2x" style="color: #667eea;"></i>
                <p style="margin-top: 15px;">Loading events...</p>
            </div>
        `;
        
        // Build query params from filters
        const params = new URLSearchParams();
        
        const college = document.getElementById('eventsCollegeFilter')?.value;
        const status = document.getElementById('eventsStatusFilter')?.value;
        const dateFrom = document.getElementById('eventsDateFrom')?.value;
        const dateTo = document.getElementById('eventsDateTo')?.value;
        const igpOnly = document.getElementById('eventsIgpOnly')?.checked;
        const sdgOnly = document.getElementById('eventsSdgOnly')?.checked;
        const search = document.getElementById('eventsSearchInput')?.value;
        
        if (college) params.append('college', college);
        if (status) params.append('status', status);
        if (dateFrom) params.append('date_from', dateFrom);
        if (dateTo) params.append('date_to', dateTo);
        if (igpOnly) params.append('igp_only', '1');
        if (sdgOnly) params.append('sdg_only', '1');
        if (search) params.append('search', search);
        params.append('format', 'json');
        
        try {
            const response = await fetch('/api/sas/events?' + params.toString());
            const data = await response.json();
            
            if (data.success && data.events && data.events.length > 0) {
                renderEventsList(data.events);
                
                // Populate college filter if not already done (using college_id and college_name)
                if (data.colleges) {
                    const collegeSelect = document.getElementById('eventsCollegeFilter');
                    if (collegeSelect && collegeSelect.options.length <= 1) {
                        data.colleges.forEach(college => {
                            const option = document.createElement('option');
                            option.value = college.college_id;
                            option.textContent = college.college_name;
                            collegeSelect.appendChild(option);
                        });
                    }
                }
            } else {
                container.innerHTML = `
                    <div style="text-align: center; padding: 60px 20px; color: #6c757d;">
                        <i class="fas fa-calendar-times" style="font-size: 4rem; color: #dee2e6; margin-bottom: 20px;"></i>
                        <h3 style="margin-bottom: 10px; color: #495057;">No Events Found</h3>
                        <p>No events match your current filters.</p>
                        <button onclick="clearEventsFilters()" class="btn btn-outline-secondary mt-3">
                            <i class="fas fa-times"></i> Clear Filters
                        </button>
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error fetching events:', error);
            container.innerHTML = `
                <div style="text-align: center; padding: 60px 20px; color: #dc3545;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 3rem; margin-bottom: 20px;"></i>
                    <h3 style="margin-bottom: 10px;">Error Loading Events</h3>
                    <p>Unable to load events data. Please try again.</p>
                    <button onclick="refreshEventsHub()" class="btn btn-primary mt-3">
                        <i class="fas fa-sync-alt"></i> Retry
                    </button>
                </div>
            `;
        }
    }
    
    function renderEventsList(events) {
        const container = document.getElementById('eventsListContainer');
        if (!container) return;
        
        let html = '';
        
        events.forEach(event => {
            // Status colors based on ev_status values
            const statusColors = {
                'COMPLETED': 'background: #28a745; color: white;',
                'ONGOING': 'background: #ffc107; color: #333;',
                'PENDING': 'background: #6c757d; color: white;',
                'CANCELLED': 'background: #dc3545; color: white;',
                'APPROVED': 'background: #17a2b8; color: white;'
            };
            const statusStyle = statusColors[event.event_status?.toUpperCase()] || 'background: #6c757d; color: white;';
            
            html += `
                <div class="event-item" style="padding: 20px 25px; border-bottom: 1px solid #eee; display: flex; gap: 20px; align-items: flex-start; transition: background 0.2s;">
                    <div style="flex: 1;">
                        <h4 style="font-size: 1.1rem; font-weight: 600; color: #333; margin: 0 0 8px 0;">
                            <i class="fas fa-calendar-check" style="color: #667eea; margin-right: 8px;"></i>
                            ${event.event_name || 'Untitled Event'}
                        </h4>
                        <p style="font-size: 14px; color: #6c757d; margin: 0 0 10px 0; line-height: 1.5;">
                            ${event.description ? (event.description.length > 150 ? event.description.substring(0, 150) + '...' : event.description) : 'No description provided'}
                        </p>
                        <div style="font-size: 13px; color: #6c757d; display: flex; flex-wrap: wrap; gap: 15px;">
                            <span><i class="fas fa-users" style="color: #667eea;"></i> ${event.organization_name || 'N/A'}</span>
                            <span><i class="fas fa-map-marker-alt" style="color: #dc3545;"></i> ${event.location || 'TBD'}</span>
                            <span><i class="fas fa-calendar" style="color: #28a745;"></i> ${event.start_date || 'TBD'} ${event.end_date ? '- ' + event.end_date : ''}</span>
                            ${event.is_sdg_aligned ? '<span style="color: #28a745;"><i class="fas fa-leaf"></i> SDG-Aligned</span>' : ''}
                            ${event.is_igp_event ? '<span class="badge" style="background: #28a745; color: white; padding: 2px 8px; border-radius: 4px; font-size: 11px;">IGP</span>' : ''}
                        </div>
                    </div>
                    <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 10px; min-width: 120px;">
                        <span style="padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; text-transform: uppercase; ${statusStyle}">
                            ${event.event_status || 'PENDING'}
                        </span>
                        <button onclick="viewEventDetails(${event.event_id})" class="btn btn-sm btn-outline-primary" style="padding: 6px 12px; font-size: 12px; border-radius: 6px;">
                            <i class="fas fa-eye"></i> View
                        </button>
                    </div>
                </div>
            `;
        });
        
        container.innerHTML = html;
        
        // Add hover effect
        container.querySelectorAll('.event-item').forEach(item => {
            item.addEventListener('mouseenter', () => item.style.background = '#f8f9fa');
            item.addEventListener('mouseleave', () => item.style.background = 'white');
        });
    }

    // Approvals Management Functions
    function initApprovalsManagement() {
        console.log('Initializing approvals management...');
        
        // Load initial data
        loadApprovalsStats();
        initApprovalTabs();
        loadPendingApprovals();
        
        // Start auto-refresh
        startAutoRefresh();
        
        // Set up refresh button handler
        const refreshBtn = document.getElementById('refreshApprovalsBtn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', refreshAllApprovalData);
        }
        
        // Set up bulk action handlers
        const selectAllCheckbox = document.getElementById('selectAllPendingApprovals');
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                const checkboxes = document.querySelectorAll('.approval-select');
                checkboxes.forEach(cb => cb.checked = this.checked);
                updateBulkActionsVisibility();
            });
        }
        
        // Set up individual checkbox handlers (using event delegation)
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('approval-select')) {
                updateBulkActionsVisibility();
            }
        });
    }
    
    function updateBulkActionsVisibility() {
        const checkedBoxes = document.querySelectorAll('.approval-select:checked');
        const bulkActions = document.getElementById('pendingBulkActions');
        
        if (bulkActions) {
            if (checkedBoxes.length > 0) {
                bulkActions.style.display = 'block';
            } else {
                bulkActions.style.display = 'none';
            }
        }
    }

    async function loadApprovalsStats() {
        try {
            // Fetch real-time approval statistics from the API
            const response = await fetch('/sas/approvals/statistics', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const stats = await response.json();
            
            // Update tab badges
            document.getElementById('allPendingCount').textContent = (stats.pending_sas_review + stats.under_sas_review) || 0;
            const approvedCountEl = document.getElementById('approvedRequestsCount');
            if (approvedCountEl) approvedCountEl.textContent = stats.approved || 0;
            const rejectedCountEl = document.getElementById('rejectedRequestsCount');
            if (rejectedCountEl) rejectedCountEl.textContent = stats.rejected || 0;
            
            // Update dashboard stats if elements exist
            const dashboardPendingElement = document.getElementById('pendingApprovalsCount');
            if (dashboardPendingElement) {
                dashboardPendingElement.textContent = stats.pending_sas_review || 0;
            }
            
            // Update timestamp
            updateDataTimestamp();
            
            console.log('Approval statistics loaded:', stats);
            
        } catch (error) {
            console.error('Error loading approval statistics:', error);
            showNotification('error', 'Failed to load approval statistics: ' + error.message);
        }
    }

    function initApprovalTabs() {
        const tabButtons = document.querySelectorAll('.approval-tabs .tab-button');
        const tabContents = document.querySelectorAll('.tab-content');
        
        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetTab = this.dataset.tab;
                
                // Remove active class from all tabs
                tabButtons.forEach(btn => btn.classList.remove('active'));
                tabContents.forEach(content => content.classList.remove('active'));
                
                // Add active class to clicked tab
                this.classList.add('active');
                document.getElementById(targetTab).classList.add('active');
            });
        });
    }

    async function loadPendingApprovals() {
        try {
            console.log('Loading pending approvals from API...');
            
            // Show loading spinner
            const tableBody = document.querySelector('#allPendingTable tbody');
            if (tableBody) {
                tableBody.innerHTML = '<tr><td colspan="8" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading approvals...</td></tr>';
            }
            
            // Fetch real-time applications data
            const response = await fetch('/sas/approvals/data', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const result = await response.json();
            
            // Clear table and populate with real data
            if (tableBody && result.data && Array.isArray(result.data)) {
                if (result.data.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">No pending approvals found</td></tr>';
                } else {
                    tableBody.innerHTML = result.data.map(app => `
                        <tr>
                            <td><input type="checkbox" class="approval-select" data-id="${app.id}"></td>
                            <td><span class="type-badge type-organization">Organization</span></td>
                            <td>
                                <strong>${app.organization_name}</strong>
                                <br><small class="text-muted">${app.president_name || 'N/A'}</small>
                                ${app.adviser_name ? `<br><small class="text-info"><i class="fas fa-user-tie"></i> Adviser: ${app.adviser_name}</small>` : ''}
                            </td>
                            <td>
                                Organization registration application
                                ${app.adviser_name ? `<br><small class="text-muted">Adviser: ${app.adviser_email || 'N/A'}</small>` : ''}
                            </td>
                            <td>${app.priority}</td>
                            <td>${app.submitted_at || 'N/A'}</td>
                            <td>${calculateDaysPending(app.submitted_at)}</td>
                            <td>
                                ${app.sas_approval_status === 'approved' ? 
                                    `<div style="display: flex; align-items: center; gap: 8px; justify-content: flex-start; flex-wrap: wrap;">
                                        <span class="badge badge-success" style="font-size: 11px; font-weight: 600; padding: 6px 12px; border-radius: 4px;">
                                            <i class="fas fa-check-circle"></i> APPROVED
                                        </span>
                                        ${app.adviser_name && !app.adviser_account_created ? 
                                            `<button class="btn btn-sm btn-info" onclick="openCreateAdviserModal('${app.id}', '${app.adviser_name}', '${app.adviser_email}', '${app.adviser_department}', '${app.abbreviation}')" title="Create Adviser Account">
                                                <i class="fas fa-user-plus"></i> Create Adviser
                                            </button>` : 
                                            app.adviser_account_created ? 
                                            `<span class="badge badge-info" style="font-size: 11px; font-weight: 600; padding: 6px 12px; border-radius: 4px;">
                                                <i class="fas fa-check"></i> Account Created
                                            </span>` : 
                                            ''
                                        }
                                        <button class="btn btn-sm btn-outline-info" onclick="viewApplicationDetails('${app.id}')" title="View Details" style="padding: 4px 8px;">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>` :
                                    app.sas_approval_status === 'rejected' ?
                                    `<div style="display: flex; align-items: center; gap: 8px; justify-content: flex-start;">
                                        <span class="badge badge-danger" style="font-size: 11px; font-weight: 600; padding: 6px 12px; border-radius: 4px;">
                                            <i class="fas fa-times-circle"></i> REJECTED
                                        </span>
                                        <button class="btn btn-sm btn-outline-info" onclick="viewApplicationDetails('${app.id}')" title="View Details" style="padding: 4px 8px;">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>` :
                                    `<div>
                                        <button class="btn btn-sm btn-info" onclick="viewApplicationDetails('${app.id}')" title="View Details">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                    </div>`
                                }
                            </td>
                        </tr>
                    `).join('');
                }
            }
            
            // Update timestamp
            updateDataTimestamp();
            
            console.log(`Loaded ${result.data.length} pending approvals`);
            
        } catch (error) {
            console.error('Error loading pending approvals:', error);
            
            // Provide a more user-friendly error message
            let userMessage = 'Unable to load pending approvals.';
            if (error.message.includes('500')) {
                userMessage = 'Server error while loading approvals. Please try refreshing the page.';
            } else if (error.message.includes('401') || error.message.includes('403')) {
                userMessage = 'Session expired. Please log in again.';
            } else if (error.message.includes('Failed to fetch') || error.message.includes('NetworkError')) {
                userMessage = 'Network error. Please check your internet connection.';
            }
            
            showNotification('error', userMessage);
            
            // Show a friendly error message in table with retry option
            const tableBody = document.querySelector('#allPendingTable tbody');
            if (tableBody) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <div style="color: #6c757d;">
                                <i class="fas fa-exclamation-circle" style="font-size: 2rem; color: #dc3545; margin-bottom: 10px;"></i>
                                <p class="mb-2" style="color: #495057; font-weight: 500;">Unable to load approvals</p>
                                <small class="text-muted d-block mb-3">${escapeHtml(error.message)}</small>
                                <button onclick="loadPendingApprovals()" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-sync-alt me-1"></i> Try Again
                                </button>
                            </div>
                        </td>
                    </tr>`;
            }
        }
    }
    
    // Helper function to calculate days pending
    function calculateDaysPending(submittedAt) {
        if (!submittedAt) return 'N/A';
        
        try {
            const submitted = new Date(submittedAt);
            const now = new Date();
            const diffTime = Math.abs(now - submitted);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            return diffDays === 1 ? '1 day' : `${diffDays} days`;
        } catch (error) {
            return 'N/A';
        }
    }

    async function quickApproveApplication(applicationId) {
        if (!applicationId || applicationId === 'undefined' || applicationId === 'null') {
            showNotification('error', 'Invalid application ID. Please refresh the page and try again.');
            return;
        }
        
        if (!confirm('Are you sure you want to approve this organization application?\n\nThis will grant the organization limited OrgSync+ access and forward to College Dean for endorsement (departmental) or Campus Director for final approval (non-departmental).')) {
            return;
        }
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                throw new Error('CSRF token not found. Please refresh the page.');
            }
            
            const response = await fetch(`/sas/approvals/${applicationId}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    comments: 'Quick approval from dashboard'
                })
            });
            
            if (!response.ok) {
                const errorText = await response.text();
                console.error('HTTP error:', response.status, errorText);
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const result = await response.json();
            
            if (result.success) {
                showNotification('success', result.message || 'Application approved successfully!');
                // Refresh the approvals data
                await loadPendingApprovals();
                await loadApprovalsStats();
            } else {
                throw new Error(result.message || result.error || 'Approval failed');
            }
            
        } catch (error) {
            console.error('Error approving application:', error);
            showNotification('error', 'Failed to approve application: ' + error.message);
        }
    }
    
    async function quickRejectApplication(applicationId) {
        if (!applicationId || applicationId === 'undefined' || applicationId === 'null') {
            showNotification('error', 'Invalid application ID. Please refresh the page and try again.');
            return;
        }
        
        const reason = prompt('Please provide a reason for rejection:');
        if (!reason || reason.trim() === '') {
            showNotification('warning', 'Rejection reason is required.');
            return;
        }
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                throw new Error('CSRF token not found. Please refresh the page.');
            }
            
            const response = await fetch(`/sas/approvals/${applicationId}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    comments: reason
                })
            });
            
            if (!response.ok) {
                const errorText = await response.text();
                console.error('HTTP error:', response.status, errorText);
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const result = await response.json();
            
            if (result.success) {
                showNotification('success', result.message || 'Application rejected successfully!');
                // Refresh the approvals data
                await loadPendingApprovals();
                await loadApprovalsStats();
            } else {
                throw new Error(result.message || result.error || 'Rejection failed');
            }
            
        } catch (error) {
            console.error('Error rejecting application:', error);
            showNotification('error', 'Failed to reject application: ' + error.message);
        }
    }

    function viewApplicationDetails(applicationId) {
        if (!applicationId || applicationId === 'undefined' || applicationId === 'null') {
            showNotification('error', 'Invalid application ID. Please refresh the page and try again.');
            return;
        }
        
        // Open slide panel instead of redirecting
        openApplicationSlidePanel(applicationId);
    }
    
    // Slide Panel Functions for Application Details
    function openApplicationSlidePanel(applicationId) {
        let panel = document.getElementById('applicationSlidePanel');
        
        // Create the slide panel if it doesn't exist
        if (!panel) {
            createApplicationSlidePanel();
            panel = document.getElementById('applicationSlidePanel');
        }
        
        const body = document.getElementById('slidePanelBody');
        const footer = document.getElementById('slidePanelFooter');
        
        // Show loading state
        body.innerHTML = `
            <div class="loading-spinner" style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 200px; color: #667eea;">
                <i class="fas fa-spinner fa-spin fa-3x"></i>
                <p style="margin-top: 15px; color: #6c757d;">Loading application details...</p>
            </div>
        `;
        footer.innerHTML = '';
        
        // Show panel
        panel.classList.add('active');
        document.body.style.overflow = 'hidden';
        
        // Fetch application details
        fetch(`/sas/approvals/${applicationId}/details`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderApplicationPanelContent(data.application);
                } else {
                    body.innerHTML = `
                        <div class="text-center text-danger p-4">
                            <i class="fas fa-exclamation-circle fa-3x mb-3"></i>
                            <p>Failed to load application details</p>
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                body.innerHTML = `
                    <div class="text-center text-danger p-4">
                        <i class="fas fa-exclamation-circle fa-3x mb-3"></i>
                        <p>Network error occurred</p>
                    </div>
                `;
            });
    }
    
    function createApplicationSlidePanel() {
        const panelHtml = `
            <div id="applicationSlidePanel" class="application-slide-panel">
                <div class="slide-panel-overlay" onclick="closeApplicationSlidePanel()"></div>
                <div class="slide-panel-content">
                    <div class="slide-panel-header">
                        <h3><i class="fas fa-file-alt"></i> Application Details</h3>
                        <button class="slide-panel-close" onclick="closeApplicationSlidePanel()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="slide-panel-body" id="slidePanelBody">
                        <div class="loading-spinner">
                            <i class="fas fa-spinner fa-spin fa-3x"></i>
                            <p>Loading application details...</p>
                        </div>
                    </div>
                    <div class="slide-panel-footer" id="slidePanelFooter">
                    </div>
                </div>
            </div>
            <style>
                .application-slide-panel {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    z-index: 99999;
                    visibility: hidden;
                    opacity: 0;
                    transition: visibility 0s linear 0.3s, opacity 0.3s ease;
                }
                .application-slide-panel.active {
                    visibility: visible;
                    opacity: 1;
                    transition: visibility 0s linear 0s, opacity 0.3s ease;
                }
                .application-slide-panel .slide-panel-overlay {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0, 0, 0, 0.5);
                    backdrop-filter: blur(4px);
                }
                .application-slide-panel .slide-panel-content {
                    position: absolute;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%) scale(0.9);
                    width: 95vw;
                    max-width: 1400px;
                    height: 90vh;
                    background: white;
                    box-shadow: 0 25px 80px rgba(0, 0, 0, 0.3);
                    display: flex;
                    flex-direction: column;
                    border-radius: 16px;
                    opacity: 0;
                    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                }
                .application-slide-panel.active .slide-panel-content {
                    transform: translate(-50%, -50%) scale(1);
                    opacity: 1;
                }
                .application-slide-panel .slide-panel-header {
                    border-radius: 16px 16px 0 0;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 20px 25px;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    flex-shrink: 0;
                }
                .application-slide-panel .slide-panel-header h3 {
                    margin: 0;
                    font-size: 18px;
                    font-weight: 600;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                }
                .application-slide-panel .slide-panel-close {
                    background: rgba(255, 255, 255, 0.2);
                    border: none;
                    color: white;
                    width: 36px;
                    height: 36px;
                    border-radius: 50%;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transition: all 0.2s ease;
                }
                .application-slide-panel .slide-panel-close:hover {
                    background: rgba(255, 255, 255, 0.3);
                    transform: rotate(90deg);
                }
                .application-slide-panel .slide-panel-body {
                    flex: 1;
                    overflow-y: auto;
                    padding: 30px 40px;
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
                    gap: 25px;
                    align-content: start;
                }
                .application-slide-panel .slide-panel-footer {
                    padding: 20px 25px;
                    background: #f8f9fa;
                    border-top: 1px solid #e9ecef;
                    display: flex;
                    justify-content: center;
                    gap: 10px;
                    flex-wrap: wrap;
                    flex-shrink: 0;
                    border-radius: 0 0 16px 16px;
                }
                .application-slide-panel .detail-section {
                    background: #fff;
                    border-radius: 12px;
                    padding: 20px 25px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
                    border: 1px solid #e9ecef;
                    margin-bottom: 0;
                }
                .application-slide-panel .detail-section:last-child {
                    border-bottom: none;
                    margin-bottom: 0;
                }
                .application-slide-panel .detail-section-title {
                    font-size: 14px;
                    font-weight: 600;
                    color: #667eea;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                    margin-bottom: 15px;
                    display: flex;
                    align-items: center;
                    gap: 8px;
                }
                .application-slide-panel .detail-row {
                    display: flex;
                    margin-bottom: 12px;
                }
                .application-slide-panel .detail-label {
                    font-weight: 500;
                    color: #6c757d;
                    width: 160px;
                    flex-shrink: 0;
                    font-size: 13px;
                }
                .application-slide-panel .detail-value {
                    color: #212529;
                    flex: 1;
                    font-size: 14px;
                }
                .application-slide-panel .org-logo-preview {
                    max-width: 120px;
                    max-height: 120px;
                    border-radius: 8px;
                    border: 1px solid #e9ecef;
                    padding: 5px;
                    background: white;
                }
                .application-slide-panel .status-badge-large {
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                    padding: 6px 14px;
                    border-radius: 20px;
                    font-size: 13px;
                    font-weight: 500;
                }
                .application-slide-panel .status-badge-large.pending {
                    background: #fff3cd;
                    color: #856404;
                }
                .application-slide-panel .status-badge-large.approved {
                    background: #d4edda;
                    color: #155724;
                }
                .application-slide-panel .status-badge-large.rejected {
                    background: #f8d7da;
                    color: #721c24;
                }
                .application-slide-panel .brief-description-box {
                    background: #f8f9fa;
                    padding: 15px;
                    border-radius: 8px;
                    border-left: 4px solid #667eea;
                    font-size: 14px;
                    line-height: 1.6;
                    color: #495057;
                }
                .application-slide-panel .slide-panel-footer .btn {
                    padding: 10px 20px;
                    font-size: 14px;
                    border-radius: 6px;
                    font-weight: 500;
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                    transition: all 0.2s ease;
                    cursor: pointer;
                    border: none;
                }
                .application-slide-panel .btn-view-full {
                    background: #6c757d;
                    color: white;
                }
                .application-slide-panel .btn-view-full:hover {
                    background: #5a6268;
                }
                .application-slide-panel .btn-approve {
                    background: #28a745;
                    color: white;
                }
                .application-slide-panel .btn-approve:hover {
                    background: #218838;
                }
                .application-slide-panel .btn-reject {
                    background: #dc3545;
                    color: white;
                }
                .application-slide-panel .btn-reject:hover {
                    background: #c82333;
                }
            </style>
        `;
        document.body.insertAdjacentHTML('beforeend', panelHtml);
    }
    
    function renderApplicationPanelContent(app) {
        const body = document.getElementById('slidePanelBody');
        const footer = document.getElementById('slidePanelFooter');
        
        // Format status badge
        const statusClass = app.sas_status === 'approved' ? 'approved' : 
                           app.sas_status === 'rejected' ? 'rejected' : 'pending';
        
        // Format date
        const submittedDate = app.submitted_at ? new Date(app.submitted_at).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        }) : 'N/A';
        
        // Build image HTML if available
        let imageHtml = '';
        if (app.organization_image_path) {
            imageHtml = `
                <div class="detail-row">
                    <span class="detail-label">Organization Logo:</span>
                    <span class="detail-value">
                        <img src="${app.organization_image_path}" alt="Organization Logo" class="org-logo-preview">
                    </span>
                </div>
            `;
        }
        
        body.innerHTML = `
            <div class="detail-section">
                <div class="detail-section-title">
                    <i class="fas fa-building"></i> Organization Information
                </div>
                <div class="detail-row">
                    <span class="detail-label">Organization Name:</span>
                    <span class="detail-value"><strong>${app.org_name || 'N/A'}</strong></span>
                </div>
                ${app.displayed_organization_name ? `
                <div class="detail-row">
                    <span class="detail-label">Display Name:</span>
                    <span class="detail-value">${app.displayed_organization_name}</span>
                </div>
                ` : ''}
                <div class="detail-row">
                    <span class="detail-label">Organization Type:</span>
                    <span class="detail-value">${app.org_type || 'N/A'}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">College:</span>
                    <span class="detail-value">${app.college || 'N/A'}</span>
                </div>
                ${imageHtml}
            </div>
            
            ${app.brief_description ? `
            <div class="detail-section">
                <div class="detail-section-title">
                    <i class="fas fa-info-circle"></i> Brief Description
                </div>
                <div class="brief-description-box">
                    ${app.brief_description}
                </div>
            </div>
            ` : ''}
            
            <div class="detail-section">
                <div class="detail-section-title">
                    <i class="fas fa-user"></i> Contact Information
                </div>
                <div class="detail-row">
                    <span class="detail-label">Contact Person:</span>
                    <span class="detail-value">${app.contact_info || 'N/A'}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Email:</span>
                    <span class="detail-value">${app.email || 'N/A'}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Phone:</span>
                    <span class="detail-value">${app.phone || 'N/A'}</span>
                </div>
            </div>
            
            <div class="detail-section">
                <div class="detail-section-title">
                    <i class="fas fa-clipboard-check"></i> Application Status
                </div>
                <div class="detail-row">
                    <span class="detail-label">SAS Status:</span>
                    <span class="detail-value">
                        <span class="status-badge-large ${statusClass}">
                            <i class="fas ${app.sas_status === 'approved' ? 'fa-check' : app.sas_status === 'rejected' ? 'fa-times' : 'fa-clock'}"></i>
                            ${(app.sas_status || 'pending').replace(/_/g, ' ').toUpperCase()}
                        </span>
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">CD Status:</span>
                    <span class="detail-value">${(app.cd_status || 'Pending').replace(/_/g, ' ')}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Documents:</span>
                    <span class="detail-value">${app.documents_verified || 'Pending'}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Priority:</span>
                    <span class="detail-value">${app.priority || 'Normal'}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Submitted:</span>
                    <span class="detail-value">${submittedDate}</span>
                </div>
            </div>
            
            ${app.comments ? `
            <div class="detail-section">
                <div class="detail-section-title">
                    <i class="fas fa-comments"></i> Comments
                </div>
                <div class="brief-description-box">
                    ${app.comments}
                </div>
            </div>
            ` : ''}
        `;
        
        // Render footer actions - View Full Details only
        let footerHtml = `
            <a href="/sas/approvals/${app.id}" target="_blank" class="btn btn-view-full">
                <i class="fas fa-external-link-alt"></i> View Full Details
            </a>
        `;
        
        footer.innerHTML = footerHtml;
    }
    
    function closeApplicationSlidePanel() {
        const panel = document.getElementById('applicationSlidePanel');
        if (panel) {
            panel.classList.remove('active');
            document.body.style.overflow = '';
        }
    }
    
    // Close slide panel on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeApplicationSlidePanel();
        }
    });

    async function bulkApproveSelected() {
        const selected = document.querySelectorAll('.approval-select:checked');
        if (selected.length === 0) {
            showNotification('warning', 'Please select requests to approve.');
            return;
        }
        
        const applicationIds = Array.from(selected).map(checkbox => checkbox.dataset.id);
        
        if (!confirm(`Approve ${selected.length} selected request(s)?\n\nThis will grant these organizations limited OrgSync+ access and forward them to Campus Director for final approval.`)) {
            return;
        }
        
        try {
            showNotification('info', `Processing ${selected.length} approval requests...`);
            
            // Process each approval individually
            let successCount = 0;
            let errorCount = 0;
            
            for (const applicationId of applicationIds) {
                try {
                    const response = await fetch(`/sas/approvals/${applicationId}/approve`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            notes: 'Bulk approval via SAS Dashboard',
                            bulk_operation: true
                        })
                    });
                    
                    const result = await response.json();
                    if (result.success) {
                        successCount++;
                    } else {
                        console.error(`Failed to approve application ${applicationId}:`, result.message);
                        errorCount++;
                    }
                } catch (error) {
                    console.error(`Error approving application ${applicationId}:`, error);
                    errorCount++;
                }
            }
            
            // Show final result
            if (errorCount === 0) {
                showNotification('success', `Successfully approved ${successCount} organization applications!`);
            } else if (successCount > 0) {
                showNotification('warning', `Approved ${successCount} applications, but ${errorCount} failed. Please check the console for details.`);
            } else {
                showNotification('error', `Failed to approve any applications. Please try again.`);
            }
            
            // Refresh the data
            await loadPendingApprovals();
            await loadApprovalsStats();
            
            // Clear selections
            document.getElementById('selectAllPendingApprovals').checked = false;
            selected.forEach(checkbox => checkbox.checked = false);
            
        } catch (error) {
            console.error('Bulk approval error:', error);
            showNotification('error', `Failed to process bulk approval: ${error.message}`);
        }
    }

    async function bulkRejectSelected() {
        const selected = document.querySelectorAll('.approval-select:checked');
        if (selected.length === 0) {
            showNotification('warning', 'Please select requests to reject.');
            return;
        }
        
        const applicationIds = Array.from(selected).map(checkbox => checkbox.dataset.id);
        
        const rejectionReason = prompt(`Please provide a reason for rejecting ${selected.length} selected request(s):`);
        if (!rejectionReason || !rejectionReason.trim()) {
            showNotification('warning', 'Rejection reason is required.');
            return;
        }
        
        if (!confirm(`Reject ${selected.length} selected request(s) with reason: "${rejectionReason}"?`)) {
            return;
        }
        
        try {
            showNotification('info', `Processing ${selected.length} rejection requests...`);
            
            // Process each rejection individually  
            let successCount = 0;
            let errorCount = 0;
            
            for (const applicationId of applicationIds) {
                try {
                    const response = await fetch(`/sas/approvals/${applicationId}/reject`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            rejection_reason: rejectionReason,
                            notes: `Bulk rejection via SAS Dashboard: ${rejectionReason}`,
                            bulk_operation: true
                        })
                    });
                    
                    const result = await response.json();
                    if (result.success) {
                        successCount++;
                    } else {
                        console.error(`Failed to reject application ${applicationId}:`, result.message);
                        errorCount++;
                    }
                } catch (error) {
                    console.error(`Error rejecting application ${applicationId}:`, error);
                    errorCount++;
                }
            }
            
            // Show final result
            if (errorCount === 0) {
                showNotification('success', `Successfully rejected ${successCount} organization applications.`);
            } else if (successCount > 0) {
                showNotification('warning', `Rejected ${successCount} applications, but ${errorCount} failed. Please check the console for details.`);
            } else {
                showNotification('error', `Failed to reject any applications. Please try again.`);
            }
            
            // Refresh the data
            await loadPendingApprovals();
            await loadApprovalsStats();
            
            // Clear selections
            document.getElementById('selectAllPendingApprovals').checked = false;
            selected.forEach(checkbox => checkbox.checked = false);
            
        } catch (error) {
            console.error('Bulk rejection error:', error);
            showNotification('error', `Failed to process bulk rejection: ${error.message}`);
        }
    }

    async function bulkExportSelected() {
        const selected = document.querySelectorAll('.approval-select:checked');
        if (selected.length === 0) {
            showNotification('warning', 'Please select requests to export.');
            return;
        }
        
        const applicationIds = Array.from(selected).map(checkbox => checkbox.dataset.id);
        
        try {
            showNotification('info', `Preparing export for ${selected.length} requests...`);
            
            // Create export request
            const response = await fetch('/sas/approvals/export', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    application_ids: applicationIds,
                    export_type: 'selected'
                })
            });
            
            if (response.ok) {
                // If the response is a file, download it
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/')) {
                    const blob = await response.blob();
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `organization_applications_${new Date().toISOString().split('T')[0]}.xlsx`;
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                    document.body.removeChild(a);
                    
                    showNotification('success', `Successfully exported ${selected.length} requests!`);
                } else {
                    // If it's a JSON response, handle accordingly
                    const result = await response.json();
                    if (result.success) {
                        showNotification('success', result.message || `Export completed for ${selected.length} requests!`);
                        
                        // If there's a download URL, trigger download
                        if (result.download_url) {
                            window.open(result.download_url, '_blank');
                        }
                    } else {
                        throw new Error(result.message || 'Export failed');
                    }
                }
            } else {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
        } catch (error) {
            console.error('Export error:', error);
            showNotification('error', `Failed to export requests: ${error.message}`);
        }
    }

    // Refresh all approval data
    async function refreshAllApprovalData() {
        console.log('Refreshing all approval data...');
        showNotification('info', 'Refreshing approval data...');
        
        try {
            await Promise.all([
                loadApprovalsStats(),
                loadPendingApprovals()
            ]);
            
            showNotification('success', 'Approval data refreshed successfully!');
        } catch (error) {
            console.error('Error refreshing approval data:', error);
            showNotification('error', 'Failed to refresh some approval data');
        }
    }
    
    // Add auto-refresh functionality
    function startAutoRefresh() {
        // Auto-refresh every 5 minutes
        setInterval(async () => {
            try {
                await loadApprovalsStats();
                console.log('Auto-refreshed approval statistics');
            } catch (error) {
                console.error('Auto-refresh error:', error);
            }
        }, 5 * 60 * 1000); // 5 minutes
    }
    
    // Update timestamp function
    function updateDataTimestamp() {
        const timestampElement = document.getElementById('lastUpdated');
        if (timestampElement) {
            const now = new Date();
            timestampElement.textContent = `Last updated: ${now.toLocaleTimeString()}`;
        }
    }

    // Notification system is already defined earlier in the file, removing duplicate

    // Make getCurrentSasSection available globally for the layout
    window.getCurrentSasSection = function() {
        // Check which section is currently visible
        const sections = ['dashboard', 'users', 'approvals', 'organizations', 'events', 'reports', 'announcement', 'calendar'];
        for (let section of sections) {
            const element = document.getElementById(section);
            if (element && element.style.display !== 'none') {
                return section;
            }
        }
        return 'dashboard'; // Default to dashboard
    };

    // Listen for sidebar menu changes (with debounce to prevent multiple calls)
    let menuChangeTimeout = null;
    window.addEventListener('sasMenuChanged', function(event) {
        const section = event.detail.section;
        console.log('SAS menu changed to:', section);
        
        // Clear any pending menu change
        if (menuChangeTimeout) {
            clearTimeout(menuChangeTimeout);
        }
        
        const validSections = ['dashboard', 'users', 'approvals', 'accreditation-portal', 'organizations', 'requests', 'events', 'finance', 'reports', 'leaderboard', 'announcement', 'calendar'];
        if (validSections.includes(section)) {
            menuChangeTimeout = setTimeout(() => {
                showSection(section);
                menuChangeTimeout = null;
            }, 50);
        }
    });
    



    // Note: Main DOMContentLoaded initialization is handled earlier in the script
    // This ensures sections are shown after all other initialization is complete
    setTimeout(function() {
        try {
            // Clear any persistent error banners
            if (typeof clearErrorBanners === 'function') {
                clearErrorBanners();
            }
        
            // Check URL parameters and show appropriate section
            const urlParams = new URLSearchParams(window.location.search);
            const section = urlParams.get('section');
            
            const validSections = ['dashboard', 'users', 'approvals', 'accreditation-portal', 'organizations', 'requests', 'events', 'finance', 'reports', 'leaderboard', 'announcement', 'calendar'];
            
            if (section && validSections.includes(section)) {
                showSection(section);
            } else {
                // Default to dashboard if no valid section specified
                showSection('dashboard');
            }
        } catch (error) {
            console.error('Section initialization error:', error);
        }
    }, 200);

    // ============================================================================
    // Adviser Account Creation Functions
    // ============================================================================

    function openCreateAdviserModal(applicationId, adviserName, adviserEmail, adviserDepartment, orgAbbreviation) {
        // Set hidden application ID
        document.getElementById('adviser_application_id').value = applicationId;
        
        // Set read-only fields
        document.getElementById('adviserNameDisplay').value = adviserName;
        document.getElementById('adviserEmailDisplay').value = adviserEmail;
        document.getElementById('adviserDepartmentDisplay').value = adviserDepartment || 'N/A';
        document.getElementById('adviserOrgAbbreviation').value = orgAbbreviation || '';
        document.getElementById('adviserEmailSummary').textContent = adviserEmail;
        
        // Generate username
        updateAdviserUsername();
        
        // Generate initial password
        generateAdviserPassword();
        
        // Show modal
        const modal = document.getElementById('createAdviserAccountModal');
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }

    function closeCreateAdviserModal() {
        const modal = document.getElementById('createAdviserAccountModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    function updateAdviserUsername() {
        const nameDisplay = document.getElementById('adviserNameDisplay').value;
        const abbreviation = document.getElementById('adviserOrgAbbreviation').value;
        
        if (nameDisplay && abbreviation) {
            const nameParts = nameDisplay.trim().split(/\s+/);
            const firstName = nameParts[0].toLowerCase();
            const lastName = nameParts[nameParts.length - 1].toLowerCase();
            const username = `${firstName}.${lastName}@${abbreviation.toLowerCase()}`;
            
            document.getElementById('adviserUsername').value = username;
        }
    }

    // Update username when abbreviation changes
    document.getElementById('adviserOrgAbbreviation')?.addEventListener('input', function() {
        updateAdviserUsername();
    });

    function generateAdviserPassword() {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';
        let password = '';
        for (let i = 0; i < 12; i++) {
            password += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('adviserPassword').value = password;
    }

    function togglePasswordVisibility(fieldId) {
        const field = document.getElementById(fieldId);
        if (field) {
            field.type = field.type === 'password' ? 'text' : 'password';
        }
    }

    document.getElementById('createAdviserForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const applicationId = document.getElementById('adviser_application_id').value;
        const adviserName = document.getElementById('adviserNameDisplay').value;
        const adviserEmail = document.getElementById('adviserEmailDisplay').value;
        const adviserDepartment = document.getElementById('adviserDepartmentDisplay').value;
        const organizationAbbreviation = document.getElementById('adviserOrgAbbreviation').value;
        const password = document.getElementById('adviserPassword').value;
        const sendEmail = document.getElementById('adviserForcePasswordChange').checked;

        if (!applicationId || !organizationAbbreviation) {
            showNotification('error', 'Please fill in all required fields');
            return;
        }

        try {
            // Disable submit button
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating account...';

            const response = await fetch('/admin/advisers/create-account', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    application_id: applicationId,
                    adviser_name: adviserName,
                    adviser_email: adviserEmail,
                    adviser_department: adviserDepartment,
                    organization_abbreviation: organizationAbbreviation
                })
            });

            const result = await response.json();

            if (response.ok && result.success) {
                showNotification('success', result.message || 'Adviser account created successfully!');
                closeCreateAdviserModal();
                
                // Reload pending approvals to show updated status
                await loadPendingApprovals();
            } else {
                showNotification('error', result.message || 'Failed to create adviser account');
            }

            // Re-enable submit button
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;

        } catch (error) {
            console.error('Error creating adviser account:', error);
            showNotification('error', 'Error creating adviser account: ' + error.message);
            
            // Re-enable submit button
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-user-plus"></i> Create Account & Send Email';
        }
    });

    // Close modal when clicking outside of it
    window.addEventListener('click', function(event) {
        const modal = document.getElementById('createAdviserAccountModal');
        if (event.target === modal) {
            closeCreateAdviserModal();
        }
    });

    // Load pending documents for signature
    async function loadPendingDocuments() {
        try {
            const response = await fetch('/signatures/pending');
            const data = await response.json();

            const tbody = document.querySelector('#pendingDocumentsTable tbody');
            
            if (data.success && data.documents.length > 0) {
                tbody.innerHTML = data.documents.map(doc => `
                    <tr>
                        <td>${doc.document_type}</td>
                        <td>${doc.event_name}</td>
                        <td>${doc.organization_name}</td>
                        <td>${doc.created_at}</td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="viewDocument('${doc.routing_id}', '${doc.document_id}')">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button class="btn btn-sm btn-success" onclick="signDocument('${doc.routing_id}')">
                                <i class="fas fa-signature"></i> Sign
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="rejectDocument('${doc.routing_id}')">
                                <i class="fas fa-times"></i> Reject
                            </button>
                        </td>
                    </tr>
                `).join('');
                
                // Update badge count
                document.getElementById('eventRequestsCount').textContent = data.documents.length;
            } else {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No pending documents</td></tr>';
                document.getElementById('eventRequestsCount').textContent = '0';
            }
        } catch (error) {
            console.error('Error loading pending documents:', error);
        }
    }

    async function viewDocument(routingId, documentId) {
        window.open(`/signatures/download/${documentId}`, '_blank');
    }

    // Open signature modal to draw or upload a transparent PNG and sign
    let currentRoutingToSign = null;
    function signDocument(routingId) {
        currentRoutingToSign = routingId;
        const modal = document.getElementById('signatureUploadModal');
        if (modal) modal.style.display = 'flex';
        // initialize canvas
        setTimeout(initSignatureModalPad, 100);
    }

    // Signature modal HTML (inserted into the page)
    const signatureModalHtml = `
    <div id="signatureUploadModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:20000; align-items:center; justify-content:center;">
        <div style="background:#fff; width:600px; max-width:95%; border-radius:8px; overflow:hidden;">
            <div style="padding:16px; background:linear-gradient(90deg,#0d6efd,#6610f2); color:white; display:flex; justify-content:space-between; align-items:center;">
                <strong>Provide Signature</strong>
                <button style="background:transparent; border:none; color:white; font-size:20px;" onclick="closeSignatureModal()">&times;</button>
            </div>
            <div style="padding:16px;">
                <div style="margin-bottom:8px;">
                    <ul class="nav nav-tabs mb-3" id="sigTabs">
                        <li class="nav-item"><a class="nav-link active" href="#" onclick="switchSigTab('draw', event)">Draw</a></li>
                        <li class="nav-item"><a class="nav-link" href="#" onclick="switchSigTab('upload', event)">Upload</a></li>
                    </ul>
                </div>
                <div id="sigDraw" style="display:block;">
                    <canvas id="sigCanvas" width="520" height="120" style="border:1px solid #e5e7eb; background:#fff; display:block; margin:auto;"></canvas>
                    <div class="mt-2 text-center">
                        <button class="btn btn-sm btn-outline-secondary" onclick="clearSigCanvas()">Clear</button>
                    </div>
                </div>
                <div id="sigUpload" style="display:none; text-align:center;">
                    <input type="file" id="sigFileInput" accept="image/png,image/jpeg" class="d-none" onchange="handleSigFile(this)">
                    <div id="sigUploadPlaceholder">
                        <i class="fas fa-cloud-upload-alt fa-2x text-muted"></i>
                        <p class="text-muted">Upload a transparent PNG (recommended) or JPG</p>
                        <button class="btn btn-outline-primary" onclick="document.getElementById('sigFileInput').click()">Choose File</button>
                    </div>
                    <div id="sigUploadPreview" style="display:none;">
                        <img id="sigPreviewImg" src="" style="max-width:260px; max-height:120px; object-fit:contain;" />
                        <div class="mt-2"><button class="btn btn-sm btn-outline-danger" onclick="clearSigUpload()">Remove</button></div>
                    </div>
                    <div id="sigUploadInfo" class="small text-muted mt-2" style="display:none;"></div>
                </div>"},{ 
                <div class="mt-3 text-end">
                    <button class="btn btn-secondary" onclick="closeSignatureModal()">Cancel</button>
                    <button class="btn btn-success" onclick="submitSignatureForRouting()">Sign & Submit</button>
                </div>
            </div>
        </div>
    </div>`;

    // Append modal HTML to document body (only once)
    if (!document.getElementById('signatureUploadModal')) {
        const div = document.createElement('div');
        div.innerHTML = signatureModalHtml;
        document.body.appendChild(div.firstElementChild);
    }

    // Modal helpers
    function closeSignatureModal() {
        const modal = document.getElementById('signatureUploadModal');
        if (modal) modal.style.display = 'none';
        closeSigUpload();
        clearSigCanvas();
        currentRoutingToSign = null;
    }

    function switchSigTab(tab, e) {
        e.preventDefault();
        document.querySelectorAll('#sigTabs .nav-link').forEach(a => a.classList.remove('active'));
        if (tab === 'draw') {
            document.querySelector('#sigTabs .nav-link').classList.add('active');
            document.getElementById('sigDraw').style.display = 'block';
            document.getElementById('sigUpload').style.display = 'none';
        } else {
            document.querySelectorAll('#sigTabs .nav-link')[1].classList.add('active');
            document.getElementById('sigDraw').style.display = 'none';
            document.getElementById('sigUpload').style.display = 'block';
        }
    }

    let sigCanvas, sigCtx, sigDrawing = false;
    function initSignatureModalPad() {
        sigCanvas = document.getElementById('sigCanvas');
        if (!sigCanvas) return;
        sigCtx = sigCanvas.getContext('2d');
        sigCtx.fillStyle = '#fff';
        sigCtx.fillRect(0,0,sigCanvas.width,sigCanvas.height);
        sigCtx.strokeStyle = '#000';
        sigCtx.lineWidth = 2;

        sigCanvas.onpointerdown = function(e) { sigDrawing = true; sigCtx.beginPath(); sigCtx.moveTo(e.offsetX, e.offsetY); };
        sigCanvas.onpointermove = function(e) { if (!sigDrawing) return; sigCtx.lineTo(e.offsetX, e.offsetY); sigCtx.stroke(); };
        sigCanvas.onpointerup = function() { sigDrawing = false; };
        sigCanvas.onpointerleave = function() { sigDrawing = false; };
    }

    function clearSigCanvas() {
        if (!sigCtx || !sigCanvas) return;
        sigCtx.fillStyle = '#fff';
        sigCtx.fillRect(0,0,sigCanvas.width,sigCanvas.height);
    }

    function clearSigUpload() {
        const input = document.getElementById('sigFileInput');
        const img = document.getElementById('sigPreviewImg');
        const info = document.getElementById('sigUploadInfo');
        if (input) input.value = '';
        if (img) img.src = '';
        if (info) { info.style.display = 'none'; info.textContent = ''; }
        document.getElementById('sigUploadPreview').style.display = 'none';
        document.getElementById('sigUploadPlaceholder').style.display = 'block';
    }

    function handleSigFile(input) {
        if (!input || !input.files || !input.files[0]) {
            console.warn('No file selected for signature upload');
            return;
        }

        const file = input.files[0];
        console.log('Selected signature file:', file.name, file.type, file.size);

        // Basic validation (size and type)
        const allowed = ['image/png', 'image/jpeg'];
        const maxBytes = 2 * 1024 * 1024; // 2MB
        if (!allowed.includes(file.type)) {
            Swal.fire('Invalid file type', 'Please upload a PNG or JPG image for your signature', 'error');
            clearSigUpload();
            return;
        }
        if (file.size > maxBytes) {
            Swal.fire('File too large', 'Signature image must be 2MB or smaller', 'error');
            clearSigUpload();
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            try {
                const img = document.getElementById('sigPreviewImg');
                img.src = e.target.result;
                img.style.objectFit = 'contain';
                img.style.maxWidth = '260px';
                img.style.maxHeight = '120px';

                document.getElementById('sigUploadPreview').style.display = 'block';
                document.getElementById('sigUploadPlaceholder').style.display = 'none';

                const info = document.getElementById('sigUploadInfo');
                if (info) {
                    info.style.display = 'block';
                    info.textContent = `${file.name} — ${(file.size/1024).toFixed(0)} KB`;
                }

            } catch (err) {
                console.error('Error displaying uploaded signature:', err);
                Swal.fire('Error', 'Could not display uploaded image. Please try another file.', 'error');
                clearSigUpload();
            }
        };
        reader.onerror = function(err) {
            console.error('FileReader error', err);
            Swal.fire('Error', 'Failed to read the file. Please try again.', 'error');
            clearSigUpload();
        };
        reader.readAsDataURL(file);
    }

    async function submitSignatureForRouting() {
        if (!currentRoutingToSign) {
            Swal.fire('Error', 'No routing selected', 'error');
            return;
        }

        // Decide which signature source to send
        const drawTabVisible = document.getElementById('sigDraw').style.display === 'block';
        const formData = new FormData();
        formData.append('routing_id', currentRoutingToSign);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

        if (drawTabVisible) {
            // Ensure canvas has content
            const blank = document.createElement('canvas');
            blank.width = sigCanvas.width; blank.height = sigCanvas.height;
            if (sigCanvas.toDataURL() === blank.toDataURL()) {
                Swal.fire('Error', 'Please draw your signature or upload a PNG', 'warning');
                return;
            }
            formData.append('signature_image', sigCanvas.toDataURL('image/png'));
        } else {
            const input = document.getElementById('sigFileInput');
            if (!input || !input.files || !input.files[0]) {
                Swal.fire('Error', 'Please upload your signature image', 'warning');
                return;
            }
            formData.append('signature_file', input.files[0]);
        }

        // Optional: include position (x/y) if you want to allow manual positioning
        try {
            const resp = await fetch('/signatures/sign', {
                method: 'POST',
                body: formData
            });
            const data = await resp.json();
            if (data.success) {
                Swal.fire('Signed!', data.message || 'Document signed', 'success');
                closeSignatureModal();
                loadPendingDocuments();
            } else {
                Swal.fire('Error', data.message || 'Failed to sign', 'error');
            }
        } catch (err) {
            console.error(err);
            Swal.fire('Error', 'Failed to sign document', 'error');
        }
    }

    async function rejectDocument(routingId) {
        const { value: reason } = await Swal.fire({
            title: 'Reject Document',
            input: 'textarea',
            inputLabel: 'Rejection Reason',
            inputPlaceholder: 'Enter reason for rejection...',
            showCancelButton: true,
            confirmButtonText: 'Reject',
            confirmButtonColor: '#dc3545',
            inputValidator: (value) => {
                if (!value) {
                    return 'You must provide a reason for rejection';
                }
            }
        });

        if (reason) {
            try {
                const response = await fetch('/signatures/reject', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ 
                        routing_id: routingId,
                        rejection_reason: reason
                    })
                });

                const data = await response.json();

                if (data.success) {
                    Swal.fire('Rejected!', data.message, 'success');
                    loadPendingDocuments(); // Refresh the list
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            } catch (error) {
                console.error('Error rejecting document:', error);
                Swal.fire('Error', 'Failed to reject document', 'error');
            }
        }
    }

    // Load pending documents when event-requests tab is clicked
    document.querySelectorAll('.tab-button[data-tab="event-requests"]').forEach(btn => {
        btn.addEventListener('click', loadPendingDocuments);
    });

    // Load on page load if event-requests tab is active
    if (document.querySelector('.tab-button[data-tab="event-requests"].active')) {
        loadPendingDocuments();
    }

    // ==========================
    // College Dean Invitation Management
    // ==========================
    let currentInvitationToken = null;

    // Open invitation modal
    document.getElementById('btnInviteCollegeDean')?.addEventListener('click', function() {
        document.getElementById('collegeDeanInvitationModal').style.display = 'flex';
    });

    // Close invitation modal
    function closeInvitationModal() {
        document.getElementById('collegeDeanInvitationModal').style.display = 'none';
        document.getElementById('collegeDeanInvitationForm').reset();
        document.getElementById('invitationLinkPreview').textContent = 'Link will be generated after you select a college...';
        
        // Hide all sections
        document.getElementById('emailSection').style.display = 'none';
        document.getElementById('linkPreviewSection').style.display = 'none';
        document.getElementById('copyLinkBtn').style.display = 'none';
        document.getElementById('sendInvitationBtn').style.display = 'none';
        
        currentInvitationToken = null;
    }

    // Handle college selection
    function handleCollegeSelection() {
        const college = document.getElementById('invite_college').value;
        
        if (college) {
            // Generate token
            const token = generateToken();
            currentInvitationToken = token;
            const baseUrl = window.location.origin;
            const invitationLink = `${baseUrl}/college-dean/invitation/${token}`;
            
            // Update link preview
            document.getElementById('invitationLinkPreview').textContent = invitationLink;
            
            // Show email section, link preview, and buttons
            document.getElementById('emailSection').style.display = 'block';
            document.getElementById('linkPreviewSection').style.display = 'block';
            document.getElementById('copyLinkBtn').style.display = 'inline-block';
            document.getElementById('sendInvitationBtn').style.display = 'inline-block';
            
            // Focus on email field
            setTimeout(() => {
                document.getElementById('dean_email').focus();
            }, 100);
        } else {
            // Hide sections if college is deselected
            document.getElementById('emailSection').style.display = 'none';
            document.getElementById('linkPreviewSection').style.display = 'none';
            document.getElementById('copyLinkBtn').style.display = 'none';
            document.getElementById('sendInvitationBtn').style.display = 'none';
            document.getElementById('invitationLinkPreview').textContent = 'Link will be generated after you select a college...';
            currentInvitationToken = null;
        }
    }

    // Generate random token
    function generateToken() {
        return Array.from(crypto.getRandomValues(new Uint8Array(32)))
            .map(b => b.toString(16).padStart(2, '0'))
            .join('');
    }

    // Copy invitation link
    function copyInvitationLink(element) {
        let link;
        if (element) {
            // Copy from the clicked element (in success dialog)
            link = element.textContent;
        } else {
            // Copy from the preview (in modal)
            link = document.getElementById('invitationLinkPreview')?.textContent;
        }
        
        if (link && link !== 'Link will be generated after you select a college...') {
            navigator.clipboard.writeText(link).then(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Copied!',
                    text: 'Invitation link copied to clipboard',
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'No Link',
                text: 'Please select a college first',
                timer: 2000,
                showConfirmButton: false
            });
        }
    }

    // Submit invitation form
    document.getElementById('collegeDeanInvitationForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const college = document.getElementById('invite_college').value;
        const deanEmail = document.getElementById('dean_email').value;
        const submitBtn = document.getElementById('sendInvitationBtn');
        
        if (!college || !currentInvitationToken) {
            Swal.fire('Error', 'Please select a college', 'error');
            return;
        }
        
        if (!deanEmail) {
            Swal.fire('Error', 'Please enter the college dean\'s email address', 'error');
            return;
        }
        
        // Validate email format
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(deanEmail)) {
            Swal.fire('Error', 'Please enter a valid email address', 'error');
            return;
        }

        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';

        try {
            const response = await fetch('/sas/college-dean/generate-invitation', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    college: college,
                    token: currentInvitationToken,
                    dean_email: deanEmail
                })
            });

            const data = await response.json();

            if (data.success) {
                let emailInfo = '';
                if (data.email_sent) {
                    emailInfo = `
                        <div style="margin-top:15px;padding:10px;background:#d3f9d8;border-radius:6px;border:1px solid #40c057;">
                            <p style="margin:0 0 8px;font-weight:600;color:#2b8a3e;">✅ Email sent successfully to:</p>
                            <div style="font-size:14px;color:#2b8a3e;font-weight:500;">${deanEmail}</div>
                        </div>
                    `;
                } else {
                    emailInfo = `
                        <div style="margin-top:15px;padding:10px;background:#fff3bf;border-radius:6px;border:1px solid #fab005;">
                            <p style="margin:0 0 8px;font-weight:600;color:#e67700;">⚠️ Email could not be sent</p>
                            <div style="font-size:13px;color:#e67700;">Please share the invitation link manually with the college dean.</div>
                        </div>
                    `;
                }
                
                Swal.fire({
                    icon: 'success',
                    title: 'Invitation Generated!',
                    html: `
                        <p>${data.message}</p>
                        ${emailInfo}
                        <div style="margin-top:15px;padding:10px;background:#f8f9fa;border-radius:6px;">
                            <p style="margin:0 0 8px;font-weight:600;">📋 Invitation Link (click to copy):</p>
                            <div id="invitationLinkToCopy" style="font-size:12px;word-break:break-all;font-family:monospace;cursor:pointer;padding:8px;background:#e9ecef;border-radius:4px;" onclick="copyInvitationLink(this)">${data.invitation_link}</div>
                            <small style="color:#868e96;margin-top:5px;display:block;">Click the link above to copy to clipboard</small>
                        </div>
                    `,
                    confirmButtonText: 'OK'
                }).then(() => {
                    closeInvitationModal();
                    loadCollegeDeanData();
                });
            } else {
                Swal.fire('Error', data.message || 'Failed to send invitation', 'error');
                // Reset button
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Invitation';
            }
        } catch (error) {
            console.error('Error generating invitation:', error);
            Swal.fire('Error', 'Failed to send invitation. Please check your connection and try again.', 'error');
            // Reset button
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send Invitation';
        }
    });

    // Load College Dean data
    async function loadCollegeDeanData() {
        try {
            const response = await fetch('/sas/college-dean/list');
            const data = await response.json();

            if (data.success) {
                // Update college cards
                updateCollegeCards(data.deans);
                
                // Update invitations table
                updateInvitationsTable(data.invitations);
                
                // Update count
                document.getElementById('collegeDeanCount').textContent = data.deans.length;
            }
        } catch (error) {
            console.error('Error loading college dean data:', error);
        }
    }

    // Update college cards with dean info
    function updateCollegeCards(deans) {
        const collegeMap = {
            'College of Education': 'coed',
            'College of Management and Entrepreneurship': 'cme',
            'College of Arts and Sciences': 'cas',
            'College of Technology': 'ct',
            'College of Computer, Information and Communications Technology': 'ccict',
            'College of Engineering': 'coe'
        };

        // Reset all cards
        Object.values(collegeMap).forEach(abbr => {
            const statusDiv = document.getElementById(`dean-${abbr}`);
            if (statusDiv) {
                statusDiv.innerHTML = '<i class="fas fa-user-slash"></i><span>No Dean Assigned</span>';
                statusDiv.classList.remove('has-dean');
            }
        });

        // Update cards with dean info
        deans.forEach(dean => {
            const abbr = collegeMap[dean.department];
            if (abbr) {
                const statusDiv = document.getElementById(`dean-${abbr}`);
                if (statusDiv) {
                    statusDiv.innerHTML = `
                        <i class="fas fa-user-check"></i>
                        <div class="dean-info">
                            <div class="dean-name">${dean.complete_name}</div>
                            <div class="dean-email">${dean.user_email}</div>
                        </div>
                    `;
                    statusDiv.classList.add('has-dean');
                }
            }
        });
    }

    // Update invitations table
    function updateInvitationsTable(invitations) {
        const tbody = document.querySelector('#collegeDeanInvitationsTable tbody');
        if (!tbody) return;

        if (!invitations || invitations.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center">No invitations sent yet</td></tr>';
            return;
        }

        tbody.innerHTML = invitations.map(inv => {
            const statusBadge = inv.status === 'accepted' ? 
                '<span class="badge badge-success"><i class="fas fa-check"></i> Accepted</span>' :
                inv.status === 'expired' ?
                '<span class="badge badge-secondary"><i class="fas fa-clock"></i> Expired</span>' :
                inv.status === 'revoked' ?
                '<span class="badge badge-danger"><i class="fas fa-ban"></i> Revoked</span>' :
                '<span class="badge badge-warning"><i class="fas fa-hourglass-half"></i> Pending</span>';

            const actionButton = inv.status === 'pending' ?
                `<button class="btn btn-sm btn-danger" onclick="revokeInvitation('${inv.token}')" title="Revoke this invitation">
                    <i class="fas fa-times"></i> Revoke
                </button>` :
                '<span class="text-muted">-</span>';

            return `
                <tr>
                    <td>${inv.college}</td>
                    <td><code>${inv.token.substring(0, 16)}...</code></td>
                    <td>${statusBadge}</td>
                    <td>${inv.invited_by || '-'}</td>
                    <td>${new Date(inv.created_at).toLocaleDateString()}</td>
                    <td>${new Date(inv.expires_at).toLocaleDateString()}</td>
                    <td>${inv.accepted_by_email || '-'}</td>
                    <td>${actionButton}</td>
                </tr>
            `;
        }).join('');
    }

    // Revoke invitation
    async function revokeInvitation(token) {
        const result = await Swal.fire({
            title: 'Revoke Invitation?',
            text: 'This will permanently invalidate the invitation link. The College Dean will no longer be able to use this invitation.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, revoke it',
            cancelButtonText: 'Cancel'
        });

        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Revoking...',
                text: 'Please wait',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            try {
                const response = await fetch(`/sas/college-dean/revoke-invitation/${token}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Revoked!',
                        text: data.message || 'Invitation has been revoked successfully',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    // Reload the invitation data
                    setTimeout(() => loadCollegeDeanData(), 500);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Failed to revoke invitation'
                    });
                }
            } catch (error) {
                console.error('Error revoking invitation:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: 'Failed to revoke invitation. Please check your connection and try again.'
                });
            }
        }
    }

    // Load college dean data when tab is clicked
    document.querySelectorAll('.tab-button[data-tab="college-deans"]').forEach(btn => {
        btn.addEventListener('click', loadCollegeDeanData);
    });

    // Load on page load if college-deans tab is active
    if (document.querySelector('.tab-button[data-tab="college-deans"].active')) {
        loadCollegeDeanData();
    }

    // =============================================
    // ANNOUNCEMENT MANAGEMENT FUNCTIONS
    // =============================================
    
    let announcementTableInitialized = false;
    let announcementsDataTable = null;
    
    function initAnnouncementManagement() {
        console.log('Initializing announcement management...');
        
        if (!announcementTableInitialized) {
            initAnnouncementsDataTable();
            loadAnnouncementStatistics();
            setupAnnouncementEventHandlers();
            announcementTableInitialized = true;
        } else {
            // Just refresh data
            if (announcementsDataTable) {
                announcementsDataTable.ajax.reload();
            }
            loadAnnouncementStatistics();
        }
    }
    
    function initAnnouncementsDataTable() {
        const table = document.getElementById('announcementsTable');
        if (!table) {
            console.log('Announcements table not found');
            return;
        }
        
        // Check if DataTables is available
        if (typeof $.fn.DataTable === 'undefined') {
            console.log('DataTables not available, loading announcements manually');
            loadAnnouncementsManually();
            return;
        }
        
        try {
            if ($.fn.DataTable.isDataTable('#announcementsTable')) {
                $('#announcementsTable').DataTable().destroy();
            }
            
            announcementsDataTable = $('#announcementsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '<?php echo e(route("sas.announcements.data")); ?>',
                    data: function(d) {
                        const statusFilter = $('#announcementStatusFilter').val();
                        const typeFilter = $('#announcementTypeFilter').val();
                        const audienceFilter = $('#announcementAudienceFilter').val();
                        
                        if (statusFilter) d.status_filter = statusFilter;
                        if (typeFilter) d.emergency_filter = typeFilter;
                        if (audienceFilter) d.audience_filter = audienceFilter;
                    },
                    error: function(xhr, error, thrown) {
                        console.error('DataTable AJAX Error:', error, thrown);
                    }
                },
                columns: [
                    { 
                        data: 'title', 
                        name: 'title', 
                        width: '250px',
                        render: function(data, type, row) {
                            let badge = '';
                            if (row.is_emergency == 1) {
                                badge = '<span class="badge bg-danger" style="margin-left: 5px;"><i class="fas fa-exclamation-triangle"></i> Emergency</span>';
                            }
                            return `<div class="title-cell" title="${data}">${data}${badge}</div>`;
                        }
                    },
                    { 
                        data: 'message', 
                        name: 'message', 
                        width: '450px',
                        render: function(data, type, row) {
                            const fullMessage = row.full_message || data;
                            const truncated = fullMessage.length > 150 ? fullMessage.substring(0, 150) + '...' : fullMessage;
                            return `<div class="message-preview">${truncated}</div>`;
                        }
                    },
                    { 
                        data: 'actions', 
                        name: 'actions', 
                        orderable: false, 
                        searchable: false, 
                        defaultContent: '', 
                        width: '200px',
                        render: function(data, type, row) {
                            return `
                                <div class="action-buttons" style="display: flex; gap: 5px;">
                                    <button onclick="viewAnnouncement(${row.id})" class="btn btn-sm btn-info" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button onclick="editAnnouncement(${row.id})" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="toggleAnnouncementStatus(${row.id})" class="btn btn-sm ${row.is_active == 1 ? 'btn-secondary' : 'btn-success'}" title="${row.is_active == 1 ? 'Deactivate' : 'Activate'}">
                                        <i class="fas ${row.is_active == 1 ? 'fa-eye-slash' : 'fa-eye'}"></i>
                                    </button>
                                    <button onclick="deleteAnnouncement(${row.id})" class="btn btn-sm btn-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            `;
                        }
                    }
                ],
                order: [[0, 'desc']],
                pageLength: 25,
                responsive: true,
                language: {
                    processing: '<i class="fas fa-spinner fa-spin"></i> Loading...',
                    emptyTable: 'No announcements found'
                }
            });
            
            console.log('Announcements DataTable initialized');
        } catch (error) {
            console.error('Error initializing DataTable:', error);
            loadAnnouncementsManually();
        }
    }
    
    async function loadAnnouncementsManually() {
        const tbody = document.querySelector('#announcementsTable tbody');
        if (!tbody) return;
        
        tbody.innerHTML = '<tr><td colspan="3" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</td></tr>';
        
        try {
            const response = await fetch('<?php echo e(route("sas.announcements.data")); ?>?length=50');
            const data = await response.json();
            
            if (data.data && data.data.length > 0) {
                tbody.innerHTML = data.data.map(ann => `
                    <tr>
                        <td>
                            ${ann.title || ann.ANN_TITLE || ''}
                            ${ann.is_emergency == 1 ? '<span class="badge bg-danger" style="margin-left: 5px;"><i class="fas fa-exclamation-triangle"></i></span>' : ''}
                        </td>
                        <td>${((ann.message || ann.ANN_MESSAGE || '')).substring(0, 150)}${((ann.message || ann.ANN_MESSAGE || '')).length > 150 ? '...' : ''}</td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <button onclick="viewAnnouncement(${ann.id || ann.ANN_ID})" class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></button>
                                <button onclick="openEditAnnouncementModal(${ann.id || ann.ANN_ID})" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></button>
                                <button onclick="archiveAnnouncement(${ann.id || ann.ANN_ID})" class="btn btn-sm btn-danger" title="Archive"><i class="fas fa-archive"></i></button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center">No announcements found</td></tr>';
            }
        } catch (error) {
            console.error('Error loading announcements:', error);
            tbody.innerHTML = '<tr><td colspan="3" class="text-center text-danger">Error loading announcements</td></tr>';
        }
    }

    // Track current announcement tab
    let currentAnnouncementTab = 'active';

    function switchAnnouncementTab(tab) {
        currentAnnouncementTab = tab;
        
        // Update tab styles
        const activeTab = document.getElementById('activeAnnouncementsTab');
        const archivedTab = document.getElementById('archivedAnnouncementsTab');
        const activeContainer = document.getElementById('activeAnnouncementsContainer');
        const archivedContainer = document.getElementById('archivedAnnouncementsContainer');
        const filtersContainer = document.querySelector('.announcement-filters');
        
        if (tab === 'active') {
            activeTab.style.background = '#007bff';
            activeTab.style.color = 'white';
            archivedTab.style.background = '#e9ecef';
            archivedTab.style.color = '#495057';
            activeContainer.style.display = 'block';
            archivedContainer.style.display = 'none';
            if (filtersContainer) filtersContainer.style.display = 'flex';
            loadAnnouncementsManually();
        } else {
            activeTab.style.background = '#e9ecef';
            activeTab.style.color = '#495057';
            archivedTab.style.background = '#6c757d';
            archivedTab.style.color = 'white';
            activeContainer.style.display = 'none';
            archivedContainer.style.display = 'block';
            if (filtersContainer) filtersContainer.style.display = 'none';
            loadArchivedAnnouncements();
        }
    }

    async function loadArchivedAnnouncements() {
        const tbody = document.querySelector('#archivedAnnouncementsTable tbody');
        if (!tbody) return;
        
        tbody.innerHTML = '<tr><td colspan="3" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading archived announcements...</td></tr>';
        
        try {
            const response = await fetch('/sas/announcements/data?archived=1&length=50');
            const data = await response.json();
            
            if (data.data && data.data.length > 0) {
                tbody.innerHTML = data.data.map(ann => `
                    <tr>
                        <td>
                            ${ann.title || ann.ANN_TITLE || ''}
                            ${ann.is_emergency == 1 ? '<span class="badge bg-danger" style="margin-left: 5px;"><i class="fas fa-exclamation-triangle"></i></span>' : ''}
                            <span class="badge bg-secondary" style="margin-left: 5px;"><i class="fas fa-archive"></i> Archived</span>
                        </td>
                        <td>${((ann.message || ann.ANN_MESSAGE || '')).substring(0, 150)}${((ann.message || ann.ANN_MESSAGE || '')).length > 150 ? '...' : ''}</td>
                        <td>
                            <div style="display: flex; gap: 5px;">
                                <button onclick="viewAnnouncement(${ann.id || ann.ANN_ID})" class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></button>
                                <button onclick="restoreAnnouncement(${ann.id || ann.ANN_ID})" class="btn btn-sm btn-success" title="Restore"><i class="fas fa-undo"></i></button>
                                <button onclick="deleteAnnouncementPermanently(${ann.id || ann.ANN_ID})" class="btn btn-sm btn-danger" title="Delete Permanently"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center">No archived announcements found</td></tr>';
            }
        } catch (error) {
            console.error('Error loading archived announcements:', error);
            tbody.innerHTML = '<tr><td colspan="3" class="text-center text-danger">Error loading archived announcements</td></tr>';
        }
    }

    async function restoreAnnouncement(id) {
        const result = await Swal.fire({
            title: 'Restore Announcement?',
            text: 'This will restore the announcement and make it active again.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, restore it!'
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch(`/sas/announcements/${id}/restore`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const data = await response.json();
                if (data.success) {
                    Swal.fire('Restored!', 'Announcement has been restored.', 'success');
                    loadArchivedAnnouncements();
                    loadAnnouncementStatistics();
                } else {
                    Swal.fire('Error', data.message || 'Failed to restore announcement', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Error restoring announcement: ' + error.message, 'error');
            }
        }
    }

    async function deleteAnnouncementPermanently(id) {
        const result = await Swal.fire({
            title: 'Delete Permanently?',
            text: 'This action cannot be undone. The announcement will be permanently deleted.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete permanently!'
        });

        if (result.isConfirmed) {
            try {
                const response = await fetch(`/sas/announcements/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const data = await response.json();
                if (data.success) {
                    Swal.fire('Deleted!', 'Announcement has been permanently deleted.', 'success');
                    loadArchivedAnnouncements();
                    loadAnnouncementStatistics();
                } else {
                    Swal.fire('Error', data.message || 'Failed to delete announcement', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Error deleting announcement: ' + error.message, 'error');
            }
        }
    }
    
    async function loadAnnouncementStatistics() {
        try {
            const response = await fetch('<?php echo e(route("sas.announcements.statistics")); ?>');
            const data = await response.json();
            
            if (data.success) {
                document.getElementById('draftAnnouncementsCount').textContent = data.drafts || 0;
                document.getElementById('totalAnnouncementsCount').textContent = data.total || 0;
                document.getElementById('emergencyAnnouncementsCount').textContent = data.emergency || 0;
                document.getElementById('archivedAnnouncementsCount').textContent = data.archived || 0;
            }
        } catch (error) {
            console.error('Error loading announcement statistics:', error);
        }
    }
    
    function setupAnnouncementEventHandlers() {
        // Create button
        const createBtn = document.getElementById('createAnnouncementBtn');
        if (createBtn) {
            createBtn.addEventListener('click', () => openAnnouncementModal());
        }
        
        // Refresh button
        const refreshBtn = document.getElementById('refreshAnnouncementsBtn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => {
                if (announcementsDataTable) {
                    announcementsDataTable.ajax.reload();
                } else {
                    loadAnnouncementsManually();
                }
                loadAnnouncementStatistics();
            });
        }
        
        // Filter change handlers
        ['announcementStatusFilter', 'announcementTypeFilter', 'announcementAudienceFilter'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('change', () => {
                    if (announcementsDataTable) {
                        announcementsDataTable.ajax.reload();
                    }
                });
            }
        });
        
        // Reset filters button
        const resetBtn = document.getElementById('resetAnnouncementFilters');
        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                document.getElementById('announcementStatusFilter').value = '';
                document.getElementById('announcementTypeFilter').value = '';
                document.getElementById('announcementAudienceFilter').value = '';
                if (announcementsDataTable) {
                    announcementsDataTable.ajax.reload();
                }
            });
        }
        
        // Form submission
        const form = document.getElementById('createAnnouncementForm');
        if (form) {
            form.addEventListener('submit', handleAnnouncementSubmit);
        }
    }
    
    function openAnnouncementModal() {
        const modal = document.getElementById('createAnnouncementModal');
        if (modal) {
            modal.style.display = 'flex';
            document.getElementById('createAnnouncementForm').reset();
            // Set default: Normal announcement (not emergency)
            const normalRadio = document.querySelector('input[name="is_emergency"][value="0"]');
            if (normalRadio) normalRadio.checked = true;
        }
    }
    
    function closeAnnouncementModal() {
        const modal = document.getElementById('createAnnouncementModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }
    
    async function handleAnnouncementSubmit(e) {
        e.preventDefault();
        
        // Get is_emergency from radio buttons
        const emergencyRadio = document.querySelector('input[name="is_emergency"]:checked');
        const isEmergency = emergencyRadio ? emergencyRadio.value : '0';
        
        const formData = {
            title: document.getElementById('announcementTitle').value,
            message: document.getElementById('announcementMessage').value,
            target_audience: 'all', // Always announce to everyone
            is_emergency: isEmergency,
            expires_at: document.getElementById('announcementExpiry').value || null
        };
        
        try {
            const response = await fetch('<?php echo e(route("sas.announcements.store")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            });
            
            const data = await response.json();
            
            if (data.success) {
                closeAnnouncementModal();
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Success', 'Announcement created successfully', 'success');
                } else {
                    alert('Announcement created successfully');
                }
                if (announcementsDataTable) {
                    announcementsDataTable.ajax.reload();
                } else {
                    loadAnnouncementsManually();
                }
                loadAnnouncementStatistics();
            } else {
                throw new Error(data.message || 'Failed to create announcement');
            }
        } catch (error) {
            console.error('Error creating announcement:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error', error.message, 'error');
            } else {
                alert('Error: ' + error.message);
            }
        }
    }
    
    async function viewAnnouncement(id) {
        const modal = document.getElementById('viewAnnouncementModal');
        const content = document.getElementById('viewAnnouncementContent');
        const title = document.getElementById('viewAnnouncementTitle');
        
        if (!modal || !content) return;
        
        modal.style.display = 'flex';
        content.innerHTML = '<p class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</p>';
        
        try {
            const response = await fetch(`/sas/announcements/${id}`);
            const data = await response.json();
            
            if (data) {
                const ann = data.announcement || data;
                const annTitle = ann.title || ann.ANN_TITLE || 'Untitled';
                const annMessage = ann.message || ann.ANN_MESSAGE || 'No message';
                const annAudience = ann.target_audience || 'all';
                const annViews = ann.views_count || ann.view_count || 0;
                const annExpiry = ann.expires_at || ann.expiry_date;
                
                title.innerHTML = `<i class="fas fa-bullhorn"></i> ${annTitle}`;
                content.innerHTML = `
                    <div style="margin-bottom: 20px;">
                        ${ann.is_emergency == 1 ? '<span class="badge bg-danger" style="margin-bottom: 10px; display: inline-block;"><i class="fas fa-exclamation-triangle"></i> Emergency</span>' : ''}
                        ${ann.is_active == 1 ? '<span class="badge bg-success" style="margin-bottom: 10px; display: inline-block; margin-left: 5px;"><i class="fas fa-check"></i> Active</span>' : '<span class="badge bg-secondary" style="margin-bottom: 10px; display: inline-block; margin-left: 5px;">Inactive</span>'}
                        ${ann.is_archived == 1 ? '<span class="badge bg-warning" style="margin-bottom: 10px; display: inline-block; margin-left: 5px;"><i class="fas fa-archive"></i> Archived</span>' : ''}
                    </div>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                        <strong>Message:</strong>
                        <div style="margin-top: 10px; white-space: pre-wrap;">${annMessage}</div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; font-size: 14px; color: #666;">
                        <div><strong>Audience:</strong> ${annAudience.charAt(0).toUpperCase() + annAudience.slice(1)}</div>
                        <div><strong>Created:</strong> ${ann.created_at ? new Date(ann.created_at).toLocaleString() : 'N/A'}</div>
                        <div><strong>Views:</strong> ${annViews}</div>
                        <div><strong>Expires:</strong> ${annExpiry ? new Date(annExpiry).toLocaleString() : 'Never'}</div>
                        <div><strong>Created By:</strong> ${ann.created_by || 'SAS Admin'}</div>
                        <div><strong>Published:</strong> ${ann.published_at ? new Date(ann.published_at).toLocaleString() : 'N/A'}</div>
                    </div>
                `;
            } else {
                content.innerHTML = '<p class="text-center text-danger">Failed to load announcement</p>';
            }
        } catch (error) {
            console.error('Error loading announcement:', error);
            content.innerHTML = '<p class="text-center text-danger">Error loading announcement</p>';
        }
    }
    
    function closeViewAnnouncementModal() {
        const modal = document.getElementById('viewAnnouncementModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }
    
    async function openEditAnnouncementModal(id) {
        const modal = document.getElementById('editAnnouncementModal');
        if (!modal) return;
        
        modal.style.display = 'flex';
        
        try {
            const response = await fetch(`/sas/announcements/${id}`);
            const data = await response.json();
            
            if (data) {
                const ann = data.announcement || data;
                document.getElementById('editAnnouncementId').value = ann.id || ann.ANN_ID;
                document.getElementById('editAnnouncementTitle').value = ann.title || ann.ANN_TITLE || '';
                document.getElementById('editAnnouncementMessage').value = ann.message || ann.ANN_MESSAGE || '';
                
                // Set emergency radio button
                const isEmergency = ann.is_emergency == 1;
                const emergencyRadio = document.querySelector(`input[name="edit_is_emergency"][value="${isEmergency ? '1' : '0'}"]`);
                if (emergencyRadio) emergencyRadio.checked = true;
                
                // Handle expiry date
                const expiryDate = ann.expires_at || ann.expiry_date;
                if (expiryDate) {
                    const date = new Date(expiryDate);
                    document.getElementById('editAnnouncementExpiry').value = date.toISOString().slice(0, 16);
                } else {
                    document.getElementById('editAnnouncementExpiry').value = '';
                }
            }
        } catch (error) {
            console.error('Error loading announcement for edit:', error);
            alert('Error loading announcement data');
            closeEditAnnouncementModal();
        }
    }
    
    function closeEditAnnouncementModal() {
        const modal = document.getElementById('editAnnouncementModal');
        if (modal) {
            modal.style.display = 'none';
        }
    }
    
    // Handle edit form submission
    document.getElementById('editAnnouncementForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const id = document.getElementById('editAnnouncementId').value;
        
        // Get is_emergency from radio buttons
        const emergencyRadio = document.querySelector('input[name="edit_is_emergency"]:checked');
        const isEmergency = emergencyRadio ? emergencyRadio.value : '0';
        
        const formData = {
            title: document.getElementById('editAnnouncementTitle').value,
            message: document.getElementById('editAnnouncementMessage').value,
            target_audience: 'all', // Always announce to everyone
            is_emergency: isEmergency,
            expires_at: document.getElementById('editAnnouncementExpiry').value || null
        };
        
        try {
            const response = await fetch(`/sas/announcements/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            });
            
            const data = await response.json();
            
            if (data.success) {
                closeEditAnnouncementModal();
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Success', 'Announcement updated successfully', 'success');
                } else {
                    alert('Announcement updated successfully');
                }
                loadAnnouncementsManually();
                loadAnnouncementStatistics();
            } else {
                throw new Error(data.message || 'Failed to update announcement');
            }
        } catch (error) {
            console.error('Error updating announcement:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error', error.message, 'error');
            } else {
                alert('Error: ' + error.message);
            }
        }
    });
    
    async function archiveAnnouncement(id) {
        const confirmed = typeof Swal !== 'undefined' 
            ? (await Swal.fire({
                title: 'Archive Announcement?',
                text: 'This announcement will be moved to archives.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f0ad4e',
                confirmButtonText: 'Yes, archive it'
            })).isConfirmed
            : confirm('Are you sure you want to archive this announcement?');
        
        if (!confirmed) return;
        
        try {
            const response = await fetch(`/sas/announcements/${id}/archive`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Archived', 'Announcement has been archived', 'success');
                }
                loadAnnouncementsManually();
                loadAnnouncementStatistics();
            } else {
                throw new Error(data.message || 'Failed to archive');
            }
        } catch (error) {
            console.error('Error archiving announcement:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error', error.message, 'error');
            } else {
                alert('Error: ' + error.message);
            }
        }
    }
    
    // Auto-archive expired announcements on page load
    async function checkAndArchiveExpiredAnnouncements() {
        try {
            await fetch('/sas/announcements/archive-expired', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
        } catch (error) {
            console.log('Auto-archive check completed');
        }
    }
    
    // Run auto-archive check on page load
    checkAndArchiveExpiredAnnouncements();
    
    // Close modals on background click
    document.getElementById('createAnnouncementModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeAnnouncementModal();
    });
    document.getElementById('viewAnnouncementModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeViewAnnouncementModal();
    });
    
    // ==========================================
    // SAS REQUESTS MANAGEMENT
    // ==========================================
    
    let sasCurrentEventRequest = null;
    
    function switchRequestTab(type) {
        // Update tab buttons
        document.querySelectorAll('.request-tab-btn').forEach(btn => {
            if (btn.dataset.type === type) {
                btn.style.background = '#1a365d';
                btn.style.color = 'white';
                btn.classList.add('active');
            } else {
                btn.style.background = '#e2e8f0';
                btn.style.color = '#4a5568';
                btn.classList.remove('active');
            }
        });
        
        // Show/hide tab content
        document.querySelectorAll('.request-tab-content').forEach(content => {
            content.style.display = 'none';
        });
        document.getElementById(`${type}-requests-tab`).style.display = 'block';
        
        // Load data for the selected tab
        if (type === 'events') {
            loadSasEventRequests();
        }
    }
    
    function loadSasRequests() {
        loadSasEventRequests();
    }
    
    async function loadSasEventRequests() {
        const tbody = document.getElementById('sas-event-requests-table');
        if (!tbody) return;
        
        tbody.innerHTML = `
            <tr>
                <td colspan="6" style="text-align: center; padding: 40px;">
                    <i class="fas fa-spinner fa-spin fa-2x" style="color: #667eea;"></i>
                    <p style="margin-top: 15px; color: #666;">Loading event requests...</p>
                </td>
            </tr>
        `;
        
        try {
            const response = await fetch('/sas/api/event-requests');
            const data = await response.json();
            
            let pendingCount = 0;
            let approvedCount = 0;
            let rejectedCount = 0;
            
            if (data.success && data.events && data.events.length > 0) {
                let html = '';
                data.events.forEach(event => {
                    const statusBadge = getStatusBadge(event.sas_status || event.overall_status || 'pending');
                    const dateStr = event.start_date ? new Date(event.start_date).toLocaleDateString() : 'N/A';
                    
                    if ((event.sas_status || event.overall_status) === 'pending') pendingCount++;
                    else if ((event.sas_status || event.overall_status) === 'approved') approvedCount++;
                    else if ((event.sas_status || event.overall_status) === 'rejected') rejectedCount++;
                    
                    html += `
                        <tr>
                            <td style="padding: 15px; font-weight: 500;">${escapeHtml(event.event_name)}</td>
                            <td style="padding: 15px;">${escapeHtml(event.organization_name || 'Unknown')}</td>
                            <td style="padding: 15px;">${escapeHtml(event.org_type || 'N/A')}</td>
                            <td style="padding: 15px;">${dateStr}</td>
                            <td style="padding: 15px;">${statusBadge}</td>
                            <td style="padding: 15px; text-align: center;">
                                <button onclick="viewSasEventRequest(${event.id})" class="btn btn-sm btn-primary" style="margin-right: 5px;">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                ${(event.sas_status || event.overall_status) === 'pending' ? `
                                    <button onclick="quickApproveSasEvent(${event.id})" class="btn btn-sm btn-success" style="margin-right: 5px;">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button onclick="quickRejectSasEvent(${event.id})" class="btn btn-sm btn-danger">
                                        <i class="fas fa-times"></i>
                                    </button>
                                ` : ''}
                            </td>
                        </tr>
                    `;
                });
                tbody.innerHTML = html;
            } else {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #666;">
                            <i class="fas fa-calendar-check fa-3x" style="color: #10b981; margin-bottom: 15px;"></i>
                            <p>No event requests at this time</p>
                        </td>
                    </tr>
                `;
            }
            
            // Update stats
            document.getElementById('pending-requests-count').textContent = pendingCount;
            document.getElementById('approved-requests-count').textContent = approvedCount;
            document.getElementById('rejected-requests-count').textContent = rejectedCount;
            
        } catch (error) {
            console.error('Error loading event requests:', error);
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px; color: #dc2626;">
                        <i class="fas fa-exclamation-triangle fa-3x" style="margin-bottom: 15px;"></i>
                        <p>Failed to load event requests</p>
                    </td>
                </tr>
            `;
        }
    }
    
    function getStatusBadge(status) {
        const badges = {
            'pending': '<span style="background: #fbbf24; color: #78350f; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">Pending</span>',
            'approved': '<span style="background: #10b981; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">Approved</span>',
            'rejected': '<span style="background: #ef4444; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600;">Rejected</span>'
        };
        return badges[status] || badges['pending'];
    }
    
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    async function viewSasEventRequest(eventId) {
        const modal = document.getElementById('sasEventApprovalModal');
        const content = document.getElementById('sasEventModalContent');
        
        if (!modal || !content) return;
        
        modal.style.display = 'flex';
        content.innerHTML = `
            <div style="text-align: center; padding: 40px;">
                <i class="fas fa-spinner fa-spin fa-2x" style="color: #667eea;"></i>
                <p style="margin-top: 15px; color: #666;">Loading event details...</p>
            </div>
        `;
        
        try {
            const response = await fetch(`/sas/api/events/${eventId}`);
            const data = await response.json();
            
            if (data.success && data.event) {
                sasCurrentEventRequest = data.event;
                const event = data.event;
                
                content.innerHTML = `
                    <div style="margin-bottom: 20px;">
                        <h4 style="color: #1a365d; margin-bottom: 15px;">${escapeHtml(event.event_name)}</h4>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div>
                                <label style="font-weight: 600; color: #4a5568; display: block; margin-bottom: 5px;">Organization</label>
                                <p style="margin: 0;">${escapeHtml(event.organization_name || 'Unknown')}</p>
                            </div>
                            <div>
                                <label style="font-weight: 600; color: #4a5568; display: block; margin-bottom: 5px;">Type</label>
                                <p style="margin: 0;">${escapeHtml(event.org_type || 'N/A')}</p>
                            </div>
                            <div>
                                <label style="font-weight: 600; color: #4a5568; display: block; margin-bottom: 5px;">Start Date</label>
                                <p style="margin: 0;">${event.start_date ? new Date(event.start_date).toLocaleDateString() : 'N/A'}</p>
                            </div>
                            <div>
                                <label style="font-weight: 600; color: #4a5568; display: block; margin-bottom: 5px;">End Date</label>
                                <p style="margin: 0;">${event.end_date ? new Date(event.end_date).toLocaleDateString() : 'N/A'}</p>
                            </div>
                            <div style="grid-column: 1 / -1;">
                                <label style="font-weight: 600; color: #4a5568; display: block; margin-bottom: 5px;">Location</label>
                                <p style="margin: 0;">${escapeHtml(event.location || 'N/A')}</p>
                            </div>
                            <div style="grid-column: 1 / -1;">
                                <label style="font-weight: 600; color: #4a5568; display: block; margin-bottom: 5px;">Description</label>
                                <p style="margin: 0; white-space: pre-wrap;">${escapeHtml(event.description || 'No description provided')}</p>
                            </div>
                        </div>
                    </div>
                    <div style="margin-top: 20px;">
                        <label style="font-weight: 600; color: #4a5568; display: block; margin-bottom: 5px;">Remarks (optional)</label>
                        <textarea id="sasEventRemarks" class="form-control" rows="3" placeholder="Add any remarks for this decision..." style="width: 100%;"></textarea>
                    </div>
                `;
                
                // Show/hide approve and reject buttons based on status
                const isPending = (event.sas_status || event.overall_status) === 'pending';
                document.getElementById('sasApproveBtn').style.display = isPending ? 'inline-block' : 'none';
                document.getElementById('sasRejectBtn').style.display = isPending ? 'inline-block' : 'none';
                
                // Also hide remarks textarea if not pending
                if (!isPending) {
                    const remarksDiv = content.querySelector('div[style*="margin-top: 20px"]');
                    if (remarksDiv) remarksDiv.style.display = 'none';
                }
                
            } else {
                content.innerHTML = '<p class="text-center text-danger">Failed to load event details</p>';
            }
        } catch (error) {
            console.error('Error loading event details:', error);
            content.innerHTML = '<p class="text-center text-danger">Error loading event details</p>';
        }
    }
    
    function closeSasEventModal() {
        const modal = document.getElementById('sasEventApprovalModal');
        if (modal) {
            modal.style.display = 'none';
        }
        sasCurrentEventRequest = null;
    }
    
    async function approveSasEventRequest() {
        if (!sasCurrentEventRequest) return;
        
        const remarks = document.getElementById('sasEventRemarks')?.value || 'Approved by SAS';
        
        try {
            const response = await fetch(`/sas/api/events/${sasCurrentEventRequest.id}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ remarks })
            });
            
            const data = await response.json();
            
            if (data.success) {
                closeSasEventModal();
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Success', 'Event request approved successfully!', 'success');
                } else {
                    alert('Event request approved successfully!');
                }
                loadSasEventRequests();
            } else {
                throw new Error(data.message || 'Failed to approve');
            }
        } catch (error) {
            console.error('Error approving event:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error', error.message, 'error');
            } else {
                alert('Error: ' + error.message);
            }
        }
    }
    
    async function rejectSasEventRequest() {
        if (!sasCurrentEventRequest) return;
        
        const remarks = document.getElementById('sasEventRemarks')?.value;
        if (!remarks || remarks.trim().length < 5) {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Warning', 'Please provide a reason for rejection', 'warning');
            } else {
                alert('Please provide a reason for rejection');
            }
            return;
        }
        
        try {
            const response = await fetch(`/sas/api/events/${sasCurrentEventRequest.id}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ remarks })
            });
            
            const data = await response.json();
            
            if (data.success) {
                closeSasEventModal();
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Success', 'Event request rejected', 'success');
                } else {
                    alert('Event request rejected');
                }
                loadSasEventRequests();
            } else {
                throw new Error(data.message || 'Failed to reject');
            }
        } catch (error) {
            console.error('Error rejecting event:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error', error.message, 'error');
            } else {
                alert('Error: ' + error.message);
            }
        }
    }
    
    async function quickApproveSasEvent(eventId) {
        if (typeof Swal !== 'undefined') {
            const result = await Swal.fire({
                title: 'Approve Event?',
                text: 'Are you sure you want to approve this event request?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                confirmButtonText: 'Yes, Approve'
            });
            
            if (!result.isConfirmed) return;
        }
        
        try {
            const response = await fetch(`/sas/api/events/${eventId}/approve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ remarks: 'Approved by SAS' })
            });
            
            const data = await response.json();
            
            if (data.success) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Success', 'Event approved!', 'success');
                }
                loadSasEventRequests();
            } else {
                throw new Error(data.message || 'Failed to approve');
            }
        } catch (error) {
            console.error('Error:', error);
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error', error.message, 'error');
            }
        }
    }
    
    async function quickRejectSasEvent(eventId) {
        if (typeof Swal !== 'undefined') {
            const { value: reason } = await Swal.fire({
                title: 'Reject Event?',
                input: 'textarea',
                inputLabel: 'Reason for rejection',
                inputPlaceholder: 'Enter the reason for rejecting this event...',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Reject',
                inputValidator: (value) => {
                    if (!value || value.trim().length < 5) {
                        return 'Please provide a reason (at least 5 characters)';
                    }
                }
            });
            
            if (!reason) return;
            
            try {
                const response = await fetch(`/sas/api/events/${eventId}/reject`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ remarks: reason })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire('Rejected', 'Event request has been rejected', 'success');
                    loadSasEventRequests();
                } else {
                    throw new Error(data.message || 'Failed to reject');
                }
            } catch (error) {
                Swal.fire('Error', error.message, 'error');
            }
        }
    }
    
    // Load requests when section is shown
    document.addEventListener('sectionChanged', function(e) {
        if (e.detail && e.detail.section === 'requests') {
            loadSasRequests();
        }
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\orgsync_system\resources\views/dashboards/admin.blade.php ENDPATH**/ ?>
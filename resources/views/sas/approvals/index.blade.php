@extends('layouts.dashboard')

@section('title', 'SAS Approvals | OrgSync+')
@section('dashboard-title', 'Application Approvals - SAS Admin')

@section('sidebar')
@include('partials.sas-admin-sidebar')
@endsection

@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('main-content')
<div class="approval-header">
    <div class="approval-stats">
        <div class="stat-card pending">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <h3 id="pendingCount">{{ $pendingCount }}</h3>
                <p>Pending Review</p>
            </div>
        </div>
        
        <div class="stat-card reviewing">
            <div class="stat-icon">
                <i class="fas fa-search"></i>
            </div>
            <div class="stat-content">
                <h3 id="reviewingCount">{{ $underReviewCount }}</h3>
                <p>Under Review</p>
            </div>
        </div>
        
        <div class="stat-card approved">
            <div class="stat-icon">
                <i class="fas fa-check"></i>
            </div>
            <div class="stat-content">
                <h3 id="approvedCount">{{ $approvedCount }}</h3>
                <p>SAS Approved</p>
            </div>
        </div>
        
        <div class="stat-card rejected">
            <div class="stat-icon">
                <i class="fas fa-times"></i>
            </div>
            <div class="stat-content">
                <h3 id="rejectedCount">{{ $rejectedCount }}</h3>
                <p>Rejected</p>
            </div>
        </div>
    </div>
</div>

<div class="approvals-content">
    <div class="content-header">
        <h2><i class="fas fa-clipboard-list"></i> Organization Applications</h2>
        <div class="header-actions">
            <select id="statusFilter" class="filter-select">
                <option value="all">All Status</option>
                <option value="pending">Pending Review</option>
                <option value="under_review">Under Review</option>
                <option value="approved">SAS Approved</option>
                <option value="rejected">Rejected</option>
            </select>
            
            <select id="priorityFilter" class="filter-select">
                <option value="all">All Priorities</option>
                <option value="urgent">Urgent</option>
                <option value="high">High</option>
                <option value="normal">Normal</option>
                <option value="low">Low</option>
            </select>
            
            <input type="text" id="searchInput" class="search-input" placeholder="Search applications...">
            
            <button onclick="refreshTable()" class="btn btn-primary">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
    </div>

    <div class="table-container">
        <table id="applicationsTable" class="data-table">
            <thead>
                <tr>
                    <th>Organization</th>
                    <th>President</th>
                    <th>Contact Info</th>
                    <th>Application Status</th>
                    <th>SAS Status</th>
                    <th>CD Status</th>
                    <th>Priority</th>
                    <th>Documents</th>
                    <th>Submitted</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="10" class="text-center">
                        <div class="loading-state">
                            <i class="fas fa-spinner fa-spin"></i> Loading applications...
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Quick Action Modals -->
<div id="approveModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Approve Application</h3>
            <span class="close" onclick="closeModal('approveModal')">&times;</span>
        </div>
        <form id="approveForm">
            <div class="modal-body">
                <p>Are you sure you want to approve this application?</p>
                <div class="form-group">
                    <label>Comments (Optional)</label>
                    <textarea name="comments" rows="3" placeholder="Add any comments..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeModal('approveModal')" class="btn btn-secondary">Cancel</button>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check"></i> Approve & Forward to CD
                </button>
            </div>
        </form>
    </div>
</div>

<div id="rejectModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Reject Application</h3>
            <span class="close" onclick="closeModal('rejectModal')">&times;</span>
        </div>
        <form id="rejectForm">
            <div class="modal-body">
                <p>Are you sure you want to reject this application?</p>
                <div class="form-group">
                    <label>Reason for Rejection *</label>
                    <textarea name="comments" rows="4" placeholder="Please provide a detailed reason for rejection..." required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeModal('rejectModal')" class="btn btn-secondary">Cancel</button>
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-times"></i> Reject Application
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Application Details Slide Panel -->
<div id="applicationSlidePanel" class="slide-panel">
    <div class="slide-panel-overlay" onclick="closeSlidePanel()"></div>
    <div class="slide-panel-content">
        <div class="slide-panel-header">
            <h3><i class="fas fa-file-alt"></i> Application Details</h3>
            <button class="slide-panel-close" onclick="closeSlidePanel()">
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
            <!-- Actions will be loaded dynamically -->
        </div>
    </div>
</div>

@push('styles')
<style>
/* Approval Header */
.approval-header {
    margin: 20px 20px 20px 270px;
    padding: 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    color: white;
    transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* When sidebar is collapsed */
.sas-sidebar.collapsed ~ .main-content .approval-header,
body.sidebar-collapsed .approval-header {
    margin-left: 80px;
}

.approval-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.stat-card {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    padding: 20px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 15px;
    transition: transform 0.2s;
}

.stat-card:hover {
    transform: translateY(-2px);
    background: rgba(255,255,255,0.15);
}

.stat-card .stat-icon {
    width: 50px;
    height: 50px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-card .stat-icon i {
    font-size: 20px;
    color: white;
}

.stat-card .stat-content h3 {
    font-size: 2rem;
    margin: 0;
    font-weight: 700;
}

.stat-card .stat-content p {
    margin: 5px 0 0 0;
    opacity: 0.9;
    font-size: 14px;
}

/* Content */
.approvals-content {
    margin: 20px 20px 20px 270px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
    transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* When sidebar is collapsed */
.sas-sidebar.collapsed ~ .main-content .approvals-content,
body.sidebar-collapsed .approvals-content {
    margin-left: 80px;
}

.content-header {
    background: #f8f9fa;
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.content-header h2 {
    margin: 0;
    color: #002b5c;
    font-size: 18px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.header-actions {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

.filter-select, .search-input {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    min-width: 150px;
}

.search-input {
    min-width: 200px;
}

/* Table */
.table-container {
    overflow-x: auto;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th {
    background: #f8f9fa;
    padding: 12px;
    text-align: left;
    font-weight: 600;
    color: #495057;
    font-size: 14px;
    border-bottom: 2px solid #e9ecef;
    white-space: nowrap;
}

.data-table td {
    padding: 12px;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.data-table tbody tr:hover {
    background: #f8f9fa;
}

/* Badges */
.badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
    text-transform: uppercase;
    white-space: nowrap;
}

.badge-warning { background: #fff3cd; color: #856404; }
.badge-primary { background: #cce5ff; color: #004085; }
.badge-success { background: #d4edda; color: #155724; }
.badge-danger { background: #f8d7da; color: #721c24; }
.badge-info { background: #d1ecf1; color: #0c5460; }
.badge-secondary { background: #e2e3e5; color: #383d41; }
.badge-light { background: #f8f9fa; color: #6c757d; }

/* Buttons */
.btn {
    padding: 8px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s;
}

.btn-sm { padding: 6px 10px; font-size: 12px; }

.btn-primary { background: #007bff; color: white; }
.btn-success { background: #28a745; color: white; }
.btn-danger { background: #dc3545; color: white; }
.btn-secondary { background: #6c757d; color: white; }

.btn:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}

/* Loading State */
.loading-state {
    padding: 40px 20px;
    text-align: center;
    color: #6c757d;
}

.loading-state i {
    font-size: 24px;
    margin-bottom: 10px;
}

/* Modals */
.modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    animation: fadeIn 0.3s ease;
}

.modal-content {
    background-color: white;
    margin: 5% auto;
    border-radius: 8px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    animation: slideIn 0.3s ease;
}

.modal-header {
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    color: #002b5c;
}

.close {
    font-size: 24px;
    cursor: pointer;
    color: #999;
}

.close:hover {
    color: #333;
}

.modal-body {
    padding: 20px;
}

.modal-footer {
    padding: 20px;
    border-top: 1px solid #e9ecef;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #333;
}

.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    resize: vertical;
    font-family: inherit;
}

/* Responsive */
@media (max-width: 768px) {
    .approval-header,
    .approvals-content {
        margin-left: 80px;
    }
    
    .approval-stats {
        grid-template-columns: 1fr;
    }
    
    .content-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .header-actions {
        justify-content: flex-start;
    }
}

/* Sidebar collapsed adjustments handled by uniform sidebar */

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideIn {
    from { transform: translateY(-50px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

/* Slide Panel Styles */
.slide-panel {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 9999;
    visibility: hidden;
    opacity: 0;
    transition: visibility 0s linear 0.3s, opacity 0.3s ease;
}

.slide-panel.active {
    visibility: visible;
    opacity: 1;
    transition: visibility 0s linear 0s, opacity 0.3s ease;
}

.slide-panel-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
}

.slide-panel-content {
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

.slide-panel.active .slide-panel-content {
    transform: translate(-50%, -50%) scale(1);
    opacity: 1;
}

.slide-panel-header {
    border-radius: 16px 16px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 25px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    flex-shrink: 0;
}

.slide-panel-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.slide-panel-close {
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

.slide-panel-close:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(90deg);
}

.slide-panel-body {
    flex: 1;
    overflow-y: auto;
    padding: 0;
    display: block;
}

.slide-panel-body.grid-layout {
    padding: 30px 40px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 25px;
    align-content: start;
}

.slide-panel-footer {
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

.loading-spinner {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 200px;
    color: #667eea;
}

.loading-spinner p {
    margin-top: 15px;
    color: #6c757d;
}

/* Application Detail Card Styles */
.detail-section {
    background: #fff;
    border-radius: 12px;
    padding: 20px 25px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    border: 1px solid #e9ecef;
    margin-bottom: 0;
}

.detail-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.detail-section-title {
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

.detail-row {
    display: flex;
    margin-bottom: 12px;
}

.detail-label {
    font-weight: 500;
    color: #6c757d;
    width: 160px;
    flex-shrink: 0;
    font-size: 13px;
}

.detail-value {
    color: #212529;
    flex: 1;
    font-size: 14px;
}

.org-logo-preview {
    max-width: 120px;
    max-height: 120px;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    padding: 5px;
    background: white;
}

.status-badge-large {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 500;
}

.status-badge-large.pending {
    background: #fff3cd;
    color: #856404;
}

.status-badge-large.approved {
    background: #d4edda;
    color: #155724;
}

.status-badge-large.rejected {
    background: #f8d7da;
    color: #721c24;
}

.status-badge-large.pending_dean,
.status-badge-large.pending_adviser {
    background: #e2e3f3;
    color: #495057;
}

.brief-description-box {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 4px solid #667eea;
    font-size: 14px;
    line-height: 1.6;
    color: #495057;
}

/* Panel Tabs */
.panel-tabs {
    display: flex;
    border-bottom: 2px solid #e9ecef;
    margin-bottom: 20px;
    background: #f8f9fa;
    border-radius: 8px 8px 0 0;
    padding: 5px 5px 0 5px;
}

.panel-tab-btn {
    padding: 12px 24px;
    background: transparent;
    border: none;
    color: #6c757d;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    border-radius: 8px 8px 0 0;
    position: relative;
}

.panel-tab-btn:hover {
    color: #667eea;
    background: rgba(102, 126, 234, 0.1);
}

.panel-tab-btn.active {
    color: #667eea;
    background: white;
    border-bottom: 2px solid #667eea;
    margin-bottom: -2px;
}

.panel-tab-content {
    display: none;
}

.panel-tab-content.active {
    display: block;
}

/* Documents Grid in Panel */
.panel-documents-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 15px;
}

.panel-document-card {
    background: white;
    border: 1px solid #e9ecef;
    border-radius: 10px;
    padding: 15px;
    transition: all 0.2s ease;
}

.panel-document-card:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.panel-document-card h5 {
    margin: 0 0 8px 0;
    font-size: 14px;
    color: #333;
    display: flex;
    align-items: center;
    gap: 8px;
}

.panel-document-card .doc-status {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 500;
}

.panel-document-card .doc-status.uploaded {
    background: #d4edda;
    color: #155724;
}

.panel-document-card .doc-status.missing {
    background: #f8d7da;
    color: #721c24;
}

.panel-document-card .doc-actions {
    margin-top: 10px;
    display: flex;
    gap: 8px;
}

.panel-document-card .doc-actions .btn {
    padding: 6px 12px;
    font-size: 12px;
}

/* President Info Grid */
.president-info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
}

@media (max-width: 768px) {
    .president-info-grid {
        grid-template-columns: 1fr;
    }
}

.slide-panel-footer .btn {
    padding: 10px 20px;
    font-size: 14px;
    border-radius: 6px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
}

.slide-panel-footer .btn-view-full {
    background: #6c757d;
    color: white;
    border: none;
}

.slide-panel-footer .btn-view-full:hover {
    background: #5a6268;
}

.slide-panel-footer .btn-approve {
    background: #28a745;
    color: white;
    border: none;
}

.slide-panel-footer .btn-approve:hover {
    background: #218838;
}

.slide-panel-footer .btn-reject {
    background: #dc3545;
    color: white;
    border: none;
}

.slide-panel-footer .btn-reject:hover {
    background: #c82333;
}
</style>
@endpush

@push('scripts')
<script>
let applicationsTable = null;
let currentApplicationId = null;

document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing...');
    
    // First load data, then initialize table
    loadApplicationsData();
    initializeFilters();
    updateStats();
});

// Load applications data and populate table
function loadApplicationsData() {
    console.log('Loading applications data...');
    
    // Setup CSRF token
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    
    $.ajax({
        url: '{{ route("sas.approvals.data") }}',
        type: 'GET',
        data: {
            status: $('#statusFilter').val() || 'all',
            priority: $('#priorityFilter').val() || 'all',
            search: $('#searchInput').val() || ''
        },
        success: function(response) {
            console.log('Data loaded successfully:', response);
            populateTable(response.data || []);
        },
        error: function(xhr, status, error) {
            console.error('Error loading data:', { xhr, status, error });
            $('#applicationsTable tbody').html('<tr><td colspan="10" class="text-center text-danger">Error loading applications: ' + error + '</td></tr>');
        }
    });
}

function populateTable(data) {
    console.log('Populating table with', data.length, 'items');
    
    const tbody = $('#applicationsTable tbody');
    tbody.empty();
    
    if (data.length === 0) {
        tbody.html('<tr><td colspan="10" class="text-center">No applications found</td></tr>');
        return;
    }
    
    data.forEach(function(app) {
        const row = `
            <tr>
                <td>${app.organization_name || 'N/A'}</td>
                <td>${app.president_name || 'N/A'}</td>
                <td>${app.contact_info || 'N/A'}</td>
                <td>${app.application_status || 'N/A'}</td>
                <td>${app.sas_status || 'N/A'}</td>
                <td>${app.cd_status || 'N/A'}</td>
                <td>${app.priority || 'Normal'}</td>
                <td>${app.documents_verified || 'Pending'}</td>
                <td>${app.submitted_at || 'N/A'}</td>
                <td>${app.actions || ''}</td>
            </tr>
        `;
        tbody.append(row);
    });
    
    // Initialize simple DataTable after data is loaded
    initializeSimpleTable();
}

function initializeSimpleTable() {
    console.log('Initializing simple DataTable...');
    
    // Clear existing table if it exists
    if ($.fn.DataTable.isDataTable('#applicationsTable')) {
        $('#applicationsTable').DataTable().destroy();
    }

    // Initialize basic DataTable with existing data
    applicationsTable = $('#applicationsTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        responsive: true,
        pageLength: 25,
        order: [[8, 'desc']], // Sort by submitted date
        language: {
            emptyTable: "No applications found",
            zeroRecords: "No matching applications found"
        }
    });
    
    console.log('Simple DataTable initialized successfully');
}

function initializeFilters() {
    $('#statusFilter, #priorityFilter').on('change', function() {
        refreshTable();
    });
    
    let searchTimer;
    $('#searchInput').on('keyup', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function() {
            refreshTable();
        }, 500);
    });
}

function refreshTable() {
    console.log('Refreshing table...');
    loadApplicationsData();
    updateStats();
}

function updateStats() {
    fetch('{{ route("sas.approvals.statistics") }}')
        .then(response => response.json())
        .then(data => {
            document.getElementById('pendingCount').textContent = data.pending_sas_review || 0;
            document.getElementById('reviewingCount').textContent = data.under_sas_review || 0;
            document.getElementById('approvedCount').textContent = data.sas_approved || 0;
            document.getElementById('rejectedCount').textContent = data.sas_rejected || 0;
        })
        .catch(error => console.error('Error updating stats:', error));
}

function quickApprove(applicationId) {
    currentApplicationId = applicationId;
    document.getElementById('approveModal').style.display = 'block';
}

function quickReject(applicationId) {
    currentApplicationId = applicationId;
    document.getElementById('rejectModal').style.display = 'block';
}

// Slide Panel Functions
function openSlidePanel(applicationId) {
    currentApplicationId = applicationId;
    const panel = document.getElementById('applicationSlidePanel');
    const body = document.getElementById('slidePanelBody');
    const footer = document.getElementById('slidePanelFooter');
    
    // Reset body styling and show loading state
    body.className = 'slide-panel-body';
    body.style.display = 'flex';
    body.style.alignItems = 'center';
    body.style.justifyContent = 'center';
    body.innerHTML = `
        <div class="loading-spinner">
            <i class="fas fa-spinner fa-spin fa-3x"></i>
            <p>Loading application details...</p>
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
                renderPanelContent(data.application);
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

function renderPanelContent(app) {
    const body = document.getElementById('slidePanelBody');
    const footer = document.getElementById('slidePanelFooter');
    
    // Format status badge
    const statusClass = app.sas_status === 'approved' ? 'approved' : 
                       app.sas_status === 'rejected' ? 'rejected' : 
                       app.sas_status === 'under_review' ? 'pending_adviser' : 'pending';
    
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

    // Reset body styling for tabbed layout
    body.className = 'slide-panel-body';
    body.style.display = 'block';
    body.style.alignItems = '';
    body.style.justifyContent = '';
    body.style.padding = '0';
    
    body.innerHTML = `
        <!-- Tab Navigation -->
        <div class="panel-tabs">
            <button class="panel-tab-btn active" onclick="switchPanelTab('quick-view', this)">
                <i class="fas fa-eye"></i> Quick View
            </button>
            <button class="panel-tab-btn" onclick="switchPanelTab('full-details', this)">
                <i class="fas fa-file-alt"></i> Full Details
            </button>
            <button class="panel-tab-btn" onclick="switchPanelTab('documents', this)">
                <i class="fas fa-folder-open"></i> Documents
            </button>
        </div>

        <!-- Quick View Tab -->
        <div id="panel-quick-view" class="panel-tab-content active" style="padding: 25px; display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 25px; align-content: start;">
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
                    <span class="detail-label">${app.org_type && app.org_type.toLowerCase() === 'departmental' ? 'Department:' : 'College Affiliation:'}</span>
                    <span class="detail-value">${app.college || 'Not specified'}</span>
                </div>
                ${imageHtml}
            </div>
            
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
        </div>

        <!-- Full Details Tab -->
        <div id="panel-full-details" class="panel-tab-content" style="padding: 25px; display: none;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 25px;">
                <div class="detail-section">
                    <div class="detail-section-title">
                        <i class="fas fa-building"></i> Organization Details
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
                        <span class="detail-label">Abbreviation:</span>
                        <span class="detail-value">${app.abbreviation || 'Not specified'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Organization Type:</span>
                        <span class="detail-value">${app.org_type || 'N/A'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">${app.org_type && app.org_type.toLowerCase() === 'departmental' ? 'Department:' : 'College Affiliation:'}</span>
                        <span class="detail-value">${app.college || 'Not specified'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Organization Email:</span>
                        <span class="detail-value">${app.organization_email || app.email || 'Not provided'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Facebook Account:</span>
                        <span class="detail-value">${app.facebook_account || 'Not provided'}</span>
                    </div>
                    ${imageHtml}
                </div>

                <div class="detail-section">
                    <div class="detail-section-title">
                        <i class="fas fa-user-tie"></i> President Information
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Full Name:</span>
                        <span class="detail-value">${app.president_name || app.contact_info || 'N/A'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Contact Number:</span>
                        <span class="detail-value">${app.president_phone || app.phone || 'N/A'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Email Address:</span>
                        <span class="detail-value">${app.president_email || app.email || 'N/A'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Student ID:</span>
                        <span class="detail-value">${app.student_id || 'N/A'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Degree Program:</span>
                        <span class="detail-value">${app.degree_program || 'N/A'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Year Level:</span>
                        <span class="detail-value">${app.year_level || 'N/A'}</span>
                    </div>
                </div>

                <div class="detail-section">
                    <div class="detail-section-title">
                        <i class="fas fa-chalkboard-teacher"></i> Adviser Information
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Adviser Name:</span>
                        <span class="detail-value">${app.adviser_name || 'Not assigned'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Adviser Email:</span>
                        <span class="detail-value">${app.adviser_email || 'N/A'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Department:</span>
                        <span class="detail-value">${app.adviser_department || 'N/A'}</span>
                    </div>
                </div>

                <div class="detail-section">
                    <div class="detail-section-title">
                        <i class="fas fa-tasks"></i> Application Status Details
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">SAS Status:</span>
                        <span class="detail-value">
                            <span class="status-badge-large ${statusClass}">
                                ${(app.sas_status || 'pending').replace(/_/g, ' ').toUpperCase()}
                            </span>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">CD Status:</span>
                        <span class="detail-value">${(app.cd_status || 'Pending').replace(/_/g, ' ')}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Documents Status:</span>
                        <span class="detail-value">${app.documents_verified || 'Pending Review'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Priority Level:</span>
                        <span class="detail-value">${app.priority || 'Normal'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Submitted Date:</span>
                        <span class="detail-value">${submittedDate}</span>
                    </div>
                </div>

                ${app.brief_description ? `
                <div class="detail-section" style="grid-column: 1 / -1;">
                    <div class="detail-section-title">
                        <i class="fas fa-align-left"></i> Organization Description
                    </div>
                    <div class="brief-description-box">
                        ${app.brief_description}
                    </div>
                </div>
                ` : ''}

                ${app.comments ? `
                <div class="detail-section" style="grid-column: 1 / -1;">
                    <div class="detail-section-title">
                        <i class="fas fa-comments"></i> SAS Comments/Notes
                    </div>
                    <div class="brief-description-box">
                        ${app.comments}
                    </div>
                </div>
                ` : ''}
            </div>
        </div>

        <!-- Documents Tab -->
        <div id="panel-documents" class="panel-tab-content" style="padding: 25px; display: none;">
            <div class="panel-documents-grid">
                <div class="panel-document-card">
                    <h5><i class="fas fa-file-pdf text-danger"></i> Certificate of Registration</h5>
                    <p class="text-muted small">Official COR document</p>
                    <span class="doc-status ${app.cor_file ? 'uploaded' : 'missing'}">
                        <i class="fas ${app.cor_file ? 'fa-check' : 'fa-times'}"></i>
                        ${app.cor_file ? 'Uploaded' : 'Not Submitted'}
                    </span>
                    ${app.cor_file ? `
                    <div class="doc-actions">
                        <a href="/sas/approvals/${app.id}/download/cor_file" class="btn btn-sm btn-primary" target="_blank">
                            <i class="fas fa-download"></i> Download
                        </a>
                    </div>
                    ` : ''}
                </div>

                <div class="panel-document-card">
                    <h5><i class="fas fa-file-pdf text-danger"></i> Constitution & By-laws</h5>
                    <p class="text-muted small">Official constitution document</p>
                    <span class="doc-status ${app.constitution_bylaws ? 'uploaded' : 'missing'}">
                        <i class="fas ${app.constitution_bylaws ? 'fa-check' : 'fa-times'}"></i>
                        ${app.constitution_bylaws ? 'Uploaded' : 'Not Submitted'}
                    </span>
                    ${app.constitution_bylaws ? `
                    <div class="doc-actions">
                        <a href="/sas/approvals/${app.id}/download/constitution_bylaws" class="btn btn-sm btn-primary" target="_blank">
                            <i class="fas fa-download"></i> Download
                        </a>
                    </div>
                    ` : ''}
                </div>

                <div class="panel-document-card">
                    <h5><i class="fas fa-file-pdf text-danger"></i> List of Officers</h5>
                    <p class="text-muted small">Officers with signatures</p>
                    <span class="doc-status ${app.officers_list ? 'uploaded' : 'missing'}">
                        <i class="fas ${app.officers_list ? 'fa-check' : 'fa-times'}"></i>
                        ${app.officers_list ? 'Uploaded' : 'Not Submitted'}
                    </span>
                    ${app.officers_list ? `
                    <div class="doc-actions">
                        <a href="/sas/approvals/${app.id}/download/officers_list" class="btn btn-sm btn-primary" target="_blank">
                            <i class="fas fa-download"></i> Download
                        </a>
                    </div>
                    ` : ''}
                </div>

                <div class="panel-document-card">
                    <h5><i class="fas fa-file-pdf text-danger"></i> List of Members</h5>
                    <p class="text-muted small">Membership roster</p>
                    <span class="doc-status ${app.members_list ? 'uploaded' : 'missing'}">
                        <i class="fas ${app.members_list ? 'fa-check' : 'fa-times'}"></i>
                        ${app.members_list ? 'Uploaded' : 'Not Submitted'}
                    </span>
                    ${app.members_list ? `
                    <div class="doc-actions">
                        <a href="/sas/approvals/${app.id}/download/members_list" class="btn btn-sm btn-primary" target="_blank">
                            <i class="fas fa-download"></i> Download
                        </a>
                    </div>
                    ` : ''}
                </div>

                <div class="panel-document-card">
                    <h5><i class="fas fa-file-pdf text-danger"></i> Activity Plan</h5>
                    <p class="text-muted small">Annual activity calendar</p>
                    <span class="doc-status ${app.activity_plan ? 'uploaded' : 'missing'}">
                        <i class="fas ${app.activity_plan ? 'fa-check' : 'fa-times'}"></i>
                        ${app.activity_plan ? 'Uploaded' : 'Not Submitted'}
                    </span>
                    ${app.activity_plan ? `
                    <div class="doc-actions">
                        <a href="/sas/approvals/${app.id}/download/activity_plan" class="btn btn-sm btn-primary" target="_blank">
                            <i class="fas fa-download"></i> Download
                        </a>
                    </div>
                    ` : ''}
                </div>

                <div class="panel-document-card">
                    <h5><i class="fas fa-file-pdf text-danger"></i> Endorsement Letter</h5>
                    <p class="text-muted small">Adviser's endorsement</p>
                    <span class="doc-status ${app.endorsement_letter ? 'uploaded' : 'missing'}">
                        <i class="fas ${app.endorsement_letter ? 'fa-check' : 'fa-times'}"></i>
                        ${app.endorsement_letter ? 'Uploaded' : 'Not Submitted'}
                    </span>
                    ${app.endorsement_letter ? `
                    <div class="doc-actions">
                        <a href="/sas/approvals/${app.id}/download/endorsement_letter" class="btn btn-sm btn-primary" target="_blank">
                            <i class="fas fa-download"></i> Download
                        </a>
                    </div>
                    ` : ''}
                </div>
            </div>
        </div>
    `;
    
    // Render footer actions - Close button only
    let footerHtml = `
        <button onclick="closeSlidePanel()" class="btn btn-secondary">
            <i class="fas fa-times"></i> Close
        </button>
    `;
    
    footer.innerHTML = footerHtml;
}

// Tab switching function
function switchPanelTab(tabId, btn) {
    // Hide all tab contents
    document.querySelectorAll('.panel-tab-content').forEach(content => {
        content.style.display = 'none';
        content.classList.remove('active');
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('.panel-tab-btn').forEach(b => {
        b.classList.remove('active');
    });
    
    // Show selected tab content
    const tabContent = document.getElementById('panel-' + tabId);
    if (tabContent) {
        tabContent.style.display = tabId === 'quick-view' ? 'grid' : 'block';
        tabContent.classList.add('active');
    }
    
    // Add active class to clicked button
    btn.classList.add('active');
}

function closeSlidePanel() {
    const panel = document.getElementById('applicationSlidePanel');
    panel.classList.remove('active');
    document.body.style.overflow = '';
    currentApplicationId = null;
}

// Close slide panel on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const panel = document.getElementById('applicationSlidePanel');
        if (panel && panel.classList.contains('active')) {
            closeSlidePanel();
        }
    }
});

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
    currentApplicationId = null;
}

// Handle approve form submission
document.getElementById('approveForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!currentApplicationId) return;
    
    const formData = new FormData(this);
    const comments = formData.get('comments');
    
    fetch(`/sas/approvals/${currentApplicationId}/approve`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ comments: comments })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success === true) {
            showSasNotification('Application approved successfully!', 'success');
            closeModal('approveModal');
            refreshTable();
        } else {
            showSasNotification(data.message || 'Failed to approve application', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showSasNotification('Network error occurred', 'error');
    });
});

// Handle reject form submission
document.getElementById('rejectForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!currentApplicationId) return;
    
    const formData = new FormData(this);
    const comments = formData.get('comments');
    
    fetch(`/sas/approvals/${currentApplicationId}/reject`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ comments: comments })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success === true) {
            showSasNotification('Application rejected successfully!', 'success');
            closeModal('rejectModal');
            refreshTable();
        } else {
            showSasNotification(data.message || 'Failed to reject application', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showSasNotification('Network error occurred', 'error');
    });
});

function showSasNotification(message, type) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 10000;
        padding: 15px 20px;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        background: ${type === 'success' ? '#28a745' : '#dc3545'};
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        animation: slideInRight 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 4 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 4000);
}

// Close modals when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
        currentApplicationId = null;
    }
}

// Menu toggle functionality handled by uniform sidebar

// Slide Panel Functions
function openSlidePanel(applicationId) {
    console.log('Opening slide panel for application:', applicationId);
    currentApplicationId = applicationId;
    
    const panel = document.getElementById('applicationSlidePanel');
    const body = document.getElementById('slidePanelBody');
    const footer = document.getElementById('slidePanelFooter');
    
    // Show loading state
    body.innerHTML = `
        <div class="loading-spinner">
            <i class="fas fa-spinner fa-spin fa-3x"></i>
            <p>Loading application details...</p>
        </div>
    `;
    footer.innerHTML = '';
    
    // Show panel
    panel.classList.add('active');
    document.body.style.overflow = 'hidden';
    
    // Fetch application details
    fetch(`/sas/approvals/${applicationId}/details`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Failed to fetch application details');
            }
            return response.json();
        })
        .then(data => {
            renderApplicationDetails(data.application);
        })
        .catch(error => {
            console.error('Error loading application details:', error);
            body.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> 
                    Failed to load application details. Please try again.
                </div>
            `;
            footer.innerHTML = `
                <button class="btn btn-secondary" onclick="closeSlidePanel()">
                    <i class="fas fa-times"></i> Close
                </button>
            `;
        });
}

function closeSlidePanel() {
    const panel = document.getElementById('applicationSlidePanel');
    panel.classList.remove('active');
    document.body.style.overflow = '';
    currentApplicationId = null;
}

function renderApplicationDetails(app) {
    const body = document.getElementById('slidePanelBody');
    const footer = document.getElementById('slidePanelFooter');
    
    // Format date
    const submittedDate = app.submitted_at ? new Date(app.submitted_at).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    }) : 'N/A';
    
    // Determine status class
    let statusClass = 'pending';
    if (app.sas_status === 'approved') statusClass = 'approved';
    else if (app.sas_status === 'rejected') statusClass = 'rejected';
    else if (app.sas_status === 'pending_dean') statusClass = 'pending_dean';
    else if (app.sas_status === 'pending_adviser') statusClass = 'pending_adviser';
    
    // Organization logo HTML
    const logoHtml = app.organization_image_path 
        ? `<img src="/storage/${app.organization_image_path}" alt="Organization Logo" class="org-logo-preview">`
        : `<span class="text-muted"><i class="fas fa-image"></i> No logo uploaded</span>`;
    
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
                <span class="detail-label">Displayed Name:</span>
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
            <div class="detail-row">
                <span class="detail-label">Organization Logo:</span>
                <span class="detail-value">${logoHtml}</span>
            </div>
        </div>
        
        <div class="detail-section">
            <div class="detail-section-title">
                <i class="fas fa-align-left"></i> Brief Description
            </div>
            <div class="brief-description-box">
                ${app.brief_description || '<em class="text-muted">No description provided</em>'}
            </div>
        </div>
        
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
                <i class="fas fa-info-circle"></i> Application Status
            </div>
            <div class="detail-row">
                <span class="detail-label">Submitted On:</span>
                <span class="detail-value">${submittedDate}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">SAS Status:</span>
                <span class="detail-value">
                    <span class="status-badge-large ${statusClass}">
                        <i class="fas fa-${statusClass === 'approved' ? 'check-circle' : statusClass === 'rejected' ? 'times-circle' : 'clock'}"></i>
                        ${formatStatus(app.sas_status)}
                    </span>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">CD Status:</span>
                <span class="detail-value">${formatStatus(app.cd_status) || 'N/A'}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Application Status:</span>
                <span class="detail-value">${formatStatus(app.application_status) || 'N/A'}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Documents:</span>
                <span class="detail-value">${app.documents_verified || 'Pending'}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Priority:</span>
                <span class="detail-value">${app.priority || 'Normal'}</span>
            </div>
        </div>
        
        ${app.comments ? `
        <div class="detail-section">
            <div class="detail-section-title">
                <i class="fas fa-comments"></i> Comments/Notes
            </div>
            <div class="brief-description-box">
                ${app.comments}
            </div>
        </div>
        ` : ''}
    `;
    
    // Render footer actions based on status
    let footerHtml = `
        <a href="/sas/approvals/${app.id}" class="btn btn-view-full">
            <i class="fas fa-external-link-alt"></i> View Full Details
        </a>
    `;
    
    // Add approve/reject buttons if pending
    if (app.sas_status === 'pending' || app.sas_status === 'under_review') {
        footerHtml += `
            <button class="btn btn-approve" onclick="closeSlidePanel(); openModal('approveModal', ${app.id})">
                <i class="fas fa-check"></i> Approve
            </button>
            <button class="btn btn-reject" onclick="closeSlidePanel(); openModal('rejectModal', ${app.id})">
                <i class="fas fa-times"></i> Reject
            </button>
        `;
    }
    
    footer.innerHTML = footerHtml;
}

function formatStatus(status) {
    if (!status) return 'N/A';
    return status.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
}

// Close slide panel with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const panel = document.getElementById('applicationSlidePanel');
        if (panel && panel.classList.contains('active')) {
            closeSlidePanel();
        }
    }
});

// Add CSS animations for notifications
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);
</script>

<!-- Include Required Dependencies -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
@endpush
@endsection
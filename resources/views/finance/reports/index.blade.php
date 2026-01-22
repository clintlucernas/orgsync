@extends('layouts.dashboard')

@section('title', 'Finance Reports | OrgSync+')

@section('dashboard-title')
    @php
        $roleLabel = match(strtolower($userRole)) {
            'sas', 'admin' => 'SAS Admin',
            'director', 'campus_director' => 'Campus Director',
            'dean', 'college_dean' => 'College Dean',
            'adviser' => 'Adviser',
            default => 'Student Organization'
        };
    @endphp
    {{ $roleLabel }} - Finance Reports
@endsection

@section('sidebar')
    @php
        $sidebarView = match(strtolower($userRole)) {
            'sas', 'admin' => 'partials.sas-admin-sidebar',
            'director', 'campus_director' => 'partials.director-sidebar',
            'dean', 'college_dean' => 'partials.dean-sidebar',
            'adviser' => 'partials.adviser-sidebar',
            default => 'partials.student-organization-sidebar'
        };
    @endphp
    @include($sidebarView)
@endsection

@push('styles')
<style>
    .finance-reports-wrapper {
        background: white !important;
        padding: 30px !important;
        margin: 20px 20px 20px 220px !important;
        border-radius: 8px !important;
        box-shadow: 0 4px 20px rgba(3,10,24,0.08) !important;
        grid-column: 1 / -1 !important;
        position: relative !important;
        z-index: 1 !important;
    }

    .page-title {
        color: #002b5c !important;
        font-size: 24px !important;
        font-weight: 600 !important;
        margin-bottom: 20px !important;
    }

    .profit-summary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 25px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .profit-summary h3 {
        font-size: 16px;
        margin-bottom: 10px;
        opacity: 0.9;
    }

    .profit-summary .amount {
        font-size: 36px;
        font-weight: 700;
        margin: 0;
    }

    .filters-bar {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .filters-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        align-items: end;
    }

    .filter-item label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: #495057;
        margin-bottom: 5px;
    }

    .filter-item select,
    .filter-item input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 14px;
        background: white;
    }

    .btn-filter {
        padding: 10px 20px;
        background: #002b5c;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-filter:hover {
        background: #001a3a;
        transform: translateY(-1px);
    }

    .btn-create-report {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        background: #28a745;
        color: white;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-create-report:hover {
        background: #218838;
        color: white;
        transform: translateY(-1px);
    }

    .reports-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .reports-table thead {
        background: #f8f9fa;
    }

    .reports-table th,
    .reports-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #dee2e6;
    }

    .reports-table th {
        font-weight: 600;
        color: #495057;
        font-size: 13px;
        text-transform: uppercase;
    }

    .reports-table tbody tr:hover {
        background: #f8f9fa;
    }

    .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }

    .badge-success {
        background: #d4edda;
        color: #155724;
    }

    .badge-warning {
        background: #fff3cd;
        color: #856404;
    }

    .badge-secondary {
        background: #e9ecef;
        color: #495057;
    }

    .badge-info {
        background: #d1ecf1;
        color: #0c5460;
    }

    .profit-positive {
        color: #28a745;
        font-weight: 600;
    }

    .profit-negative {
        color: #dc3545;
        font-weight: 600;
    }

    .profit-neutral {
        color: #6c757d;
        font-weight: 600;
    }

    .btn-action {
        padding: 6px 12px;
        border: none;
        border-radius: 4px;
        font-size: 12px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
    }

    .btn-view {
        background: #007bff;
        color: white;
    }

    .btn-view:hover {
        background: #0056b3;
        color: white;
    }

    .btn-edit {
        background: #ffc107;
        color: #000;
    }

    .btn-edit:hover {
        background: #e0a800;
        color: #000;
    }

    .no-reports {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }

    .no-reports i {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.3;
    }

    .pagination-wrapper {
        margin-top: 30px;
        display: flex;
        justify-content: center;
    }

    .alert {
        padding: 12px 20px;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    @media (max-width: 768px) {
        .finance-reports-wrapper {
            margin: 20px !important;
            padding: 20px !important;
        }

        .filters-row {
            grid-template-columns: 1fr;
        }

        .reports-table {
            font-size: 12px;
        }

        .reports-table th,
        .reports-table td {
            padding: 8px;
        }
    }
    
    /* Create Report Modal Styles */
    .create-report-modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        animation: fadeIn 0.2s ease;
    }
    
    .create-report-modal-overlay.active {
        display: flex;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .create-report-modal {
        background: white;
        border-radius: 16px;
        width: 90%;
        max-width: 700px;
        max-height: 85vh;
        overflow: hidden;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        animation: slideUp 0.3s ease;
    }
    
    .create-report-modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .create-report-modal-header h3 {
        margin: 0;
        font-size: 1.3rem;
        font-weight: 600;
    }
    
    .create-report-modal-close {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }
    
    .create-report-modal-close:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: rotate(90deg);
    }
    
    .create-report-modal-body {
        padding: 25px;
        max-height: 60vh;
        overflow-y: auto;
    }
    
    .events-list-container h4 {
        font-size: 14px;
        font-weight: 600;
        color: #495057;
        margin-bottom: 12px;
    }
    
    .event-radio-list {
        max-height: 250px;
        overflow-y: auto;
        border: 1px solid #e9ecef;
        border-radius: 8px;
    }
    
    .event-radio-item {
        display: flex;
        align-items: center;
        padding: 12px 15px;
        border-bottom: 1px solid #e9ecef;
        cursor: pointer;
        transition: background 0.2s;
    }
    
    .event-radio-item:last-child {
        border-bottom: none;
    }
    
    .event-radio-item:hover {
        background: #f8f9fa;
    }
    
    .event-radio-item.selected {
        background: #e8f0fe;
        border-left: 3px solid #667eea;
    }
    
    .event-radio-item input[type="radio"] {
        margin-right: 12px;
        width: 18px;
        height: 18px;
        cursor: pointer;
    }
    
    .event-radio-info {
        flex: 1;
    }
    
    .event-radio-name {
        font-weight: 600;
        color: #212529;
        margin-bottom: 3px;
    }
    
    .event-radio-date {
        font-size: 12px;
        color: #6c757d;
    }
    
    .event-radio-status {
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 600;
        background: #28a745;
        color: white;
    }
    
    .no-events-available {
        text-align: center;
        padding: 40px 20px;
        color: #6c757d;
    }
    
    .no-events-available i {
        font-size: 40px;
        margin-bottom: 10px;
        opacity: 0.3;
    }
    
    .remarks-group {
        margin-top: 20px;
    }
    
    .remarks-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #495057;
        margin-bottom: 8px;
    }
    
    .remarks-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ced4da;
        border-radius: 8px;
        font-size: 14px;
        resize: vertical;
        min-height: 80px;
        transition: border-color 0.2s;
    }
    
    .remarks-group textarea:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .create-report-modal-footer {
        padding: 15px 25px;
        background: #f8f9fa;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        border-top: 1px solid #e9ecef;
    }
    
    .btn-modal-cancel {
        padding: 10px 20px;
        background: #6c757d;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        transition: background 0.2s;
    }
    
    .btn-modal-cancel:hover {
        background: #545b62;
    }
    
    .btn-modal-create {
        padding: 10px 25px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s;
    }
    
    .btn-modal-create:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }
    
    .btn-modal-create:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    
    .loading-events {
        text-align: center;
        padding: 40px;
        color: #6c757d;
    }
    
    .loading-events i {
        font-size: 32px;
        margin-bottom: 10px;
    }
</style>
@endpush

@section('main-content')
<div class="content-section full-width finance-reports-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="page-title">Finance Reports</h1>
        @if(in_array(strtolower($userRole), ['organization', 'organization_full']))
        <button type="button" onclick="openCreateReportModal()" class="btn-create-report">
            <i class="fas fa-plus"></i>
            Create Report
        </button>
        @endif
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    <!-- Total Profit Summary -->
    <div class="profit-summary">
        <h3>Total Profit/Gain</h3>
        <p class="amount">₱{{ number_format($totalProfit, 2) }}</p>
    </div>

    <!-- Filters Bar -->
    <div class="filters-bar">
        <form id="filterForm" method="GET" action="{{ route('finance.reports.index') }}">
            <div class="filters-row">
                <div class="filter-item">
                    <label>Status</label>
                    <select name="status" id="status">
                        <option value="">All Status</option>
                        <option value="DRAFT" {{ request('status') == 'DRAFT' ? 'selected' : '' }}>Draft</option>
                        <option value="SUBMITTED" {{ request('status') == 'SUBMITTED' ? 'selected' : '' }}>Submitted</option>
                        <option value="ARCHIVED" {{ request('status') == 'ARCHIVED' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>

                @if(!in_array(strtolower($userRole), ['organization', 'organization_full', 'organization_limited', 'dean', 'college_dean']))
                <div class="filter-item">
                    <label>College</label>
                    <select name="college" id="college">
                        <option value="">All Colleges</option>
                        @foreach($colleges as $college)
                            <option value="{{ $college }}" {{ request('college') == $college ? 'selected' : '' }}>
                                {{ $college }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-item">
                    <label>Organization Type</label>
                    <select name="org_type" id="org_type">
                        <option value="">All Types</option>
                        @foreach($orgTypes as $type)
                            <option value="{{ $type }}" {{ request('org_type') == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="filter-item">
                    <label>Date From</label>
                    <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}">
                </div>

                <div class="filter-item">
                    <label>Date To</label>
                    <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}">
                </div>

                <div class="filter-item">
                    <label>Sort By</label>
                    <select name="sort" id="sort">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                        <option value="highest_profit" {{ request('sort') == 'highest_profit' ? 'selected' : '' }}>Highest Profit</option>
                        <option value="lowest_profit" {{ request('sort') == 'lowest_profit' ? 'selected' : '' }}>Lowest Profit</option>
                    </select>
                </div>

                <div class="filter-item">
                    <label>Search</label>
                    <input type="text" name="search" id="search" placeholder="Search..." value="{{ request('search') }}">
                </div>

                <div class="filter-item">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-filter"></i> Apply Filters
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Reports Table -->
    @if($reports->count() > 0)
    <table class="reports-table">
        <thead>
            <tr>
                <th>Finance ID</th>
                <th>Event Name</th>
                @if(!in_array(strtolower($userRole), ['organization', 'organization_full', 'organization_limited']))
                <th>Organization</th>
                <th>College</th>
                @endif
                <th>Event Date</th>
                <th>Total Income</th>
                <th>Total Expenses</th>
                <th>Net Profit</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $report)
            <tr>
                <td><strong>{{ $report->finance_id }}</strong></td>
                <td>{{ $report->event_name }}</td>
                @if(!in_array(strtolower($userRole), ['organization', 'organization_full', 'organization_limited']))
                <td>{{ $report->orgs_name }}</td>
                <td>{{ $report->orgs_college }}</td>
                @endif
                <td>{{ \Carbon\Carbon::parse($report->ev_end_date)->format('M d, Y') }}</td>
                <td>₱{{ number_format($report->total_income, 2) }}</td>
                <td>₱{{ number_format($report->total_expenses, 2) }}</td>
                <td>
                    @php
                        $netAmount = $report->net_amount;
                        $class = $netAmount > 0 ? 'profit-positive' : ($netAmount < 0 ? 'profit-negative' : 'profit-neutral');
                    @endphp
                    <span class="{{ $class }}">₱{{ number_format($netAmount, 2) }}</span>
                </td>
                <td>
                    @php
                        $badgeClass = match($report->fin_status) {
                            'DRAFT' => 'badge-secondary',
                            'SUBMITTED' => 'badge-success',
                            'ARCHIVED' => 'badge-info',
                            default => 'badge-secondary'
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ ucfirst(strtolower($report->fin_status)) }}</span>
                </td>
                <td>{{ \Carbon\Carbon::parse($report->fin_created_at)->format('M d, Y') }}</td>
                <td>
                    <a href="{{ route('finance.reports.show', $report->finance_id) }}" class="btn-action btn-view">
                        <i class="fas fa-eye"></i> View
                    </a>
                    @if(in_array(strtolower($userRole), ['organization', 'organization_full']) && $report->fin_status === 'DRAFT')
                    <a href="{{ route('finance.reports.edit', $report->finance_id) }}" class="btn-action btn-edit">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pagination -->
    @if($reports->hasPages())
    <div class="pagination-wrapper">
        {{ $reports->links() }}
    </div>
    @endif
    @else
    <div class="no-reports">
        <i class="fas fa-file-invoice-dollar"></i>
        <h3>No Finance Reports Found</h3>
        <p>There are no finance reports matching your filters.</p>
        @if(in_array(strtolower($userRole), ['organization', 'organization_full']))
        <button type="button" onclick="openCreateReportModal()" class="btn-create-report mt-3">
            <i class="fas fa-plus"></i>
            Create Your First Report
        </button>
        @endif
    </div>
    @endif
</div>

<!-- Create Finance Report Modal -->
<div id="createReportModalOverlay" class="create-report-modal-overlay">
    <div class="create-report-modal">
        <div class="create-report-modal-header">
            <h3><i class="fas fa-file-invoice-dollar"></i> Create Finance Report</h3>
            <button type="button" class="create-report-modal-close" onclick="closeCreateReportModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="create-report-modal-body">
            <div id="eventsLoadingSpinner" class="loading-events">
                <i class="fas fa-spinner fa-spin"></i>
                <p>Loading completed events...</p>
            </div>
            
            <div id="eventsListContent" style="display: none;">
                <div class="events-list-container">
                    <h4><i class="fas fa-calendar-check"></i> Select a Completed Event</h4>
                    <div id="eventRadioList" class="event-radio-list">
                        <!-- Events will be populated here -->
                    </div>
                </div>
                
                <div class="remarks-group">
                    <label for="reportRemarks"><i class="fas fa-comment-alt"></i> Remarks (Optional)</label>
                    <textarea id="reportRemarks" placeholder="Add any notes or remarks about this finance report..."></textarea>
                </div>
            </div>
            
            <div id="noEventsMessage" class="no-events-available" style="display: none;">
                <i class="fas fa-calendar-times"></i>
                <h4>No Events Available</h4>
                <p>You don't have any completed events without finance reports yet.</p>
                <p style="font-size: 12px; color: #999;">Complete an event first to create its finance report.</p>
            </div>
        </div>
        <div class="create-report-modal-footer">
            <button type="button" class="btn-modal-cancel" onclick="closeCreateReportModal()">
                <i class="fas fa-times"></i> Cancel
            </button>
            <button type="button" id="btnCreateReport" class="btn-modal-create" onclick="submitCreateReport()" disabled>
                <i class="fas fa-plus"></i> Create Report
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-submit form on filter change
document.querySelectorAll('#filterForm select').forEach(element => {
    element.addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });
});

// Submit on date change
document.getElementById('date_from')?.addEventListener('change', function() {
    document.getElementById('filterForm').submit();
});

document.getElementById('date_to')?.addEventListener('change', function() {
    document.getElementById('filterForm').submit();
});

// Search with debounce
let searchTimeout;
document.getElementById('search')?.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        document.getElementById('filterForm').submit();
    }, 500);
});

// ========== CREATE REPORT MODAL FUNCTIONS ==========
let selectedEventId = null;

function openCreateReportModal() {
    const modal = document.getElementById('createReportModalOverlay');
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
    loadCompletedEvents();
}

function closeCreateReportModal() {
    const modal = document.getElementById('createReportModalOverlay');
    modal.classList.remove('active');
    document.body.style.overflow = '';
    selectedEventId = null;
    document.getElementById('reportRemarks').value = '';
    document.getElementById('btnCreateReport').disabled = true;
}

async function loadCompletedEvents() {
    const spinner = document.getElementById('eventsLoadingSpinner');
    const content = document.getElementById('eventsListContent');
    const noEvents = document.getElementById('noEventsMessage');
    const eventList = document.getElementById('eventRadioList');
    
    spinner.style.display = 'block';
    content.style.display = 'none';
    noEvents.style.display = 'none';
    
    try {
        const response = await fetch('/finance/reports/available-events');
        const data = await response.json();
        
        spinner.style.display = 'none';
        
        if (data.success && data.events && data.events.length > 0) {
            content.style.display = 'block';
            eventList.innerHTML = data.events.map(event => `
                <label class="event-radio-item" onclick="selectEvent(${event.event_id}, this)">
                    <input type="radio" name="selected_event" value="${event.event_id}">
                    <div class="event-radio-info">
                        <div class="event-radio-name">${escapeHtml(event.event_name)}</div>
                        <div class="event-radio-date">
                            <i class="fas fa-calendar-alt"></i> ${event.event_date}
                        </div>
                    </div>
                    <span class="event-radio-status">Completed</span>
                </label>
            `).join('');
        } else {
            noEvents.style.display = 'block';
            document.getElementById('btnCreateReport').disabled = true;
        }
    } catch (error) {
        console.error('Error loading events:', error);
        spinner.style.display = 'none';
        noEvents.innerHTML = `
            <i class="fas fa-exclamation-triangle"></i>
            <h4>Error Loading Events</h4>
            <p>Unable to load events. Please try again.</p>
        `;
        noEvents.style.display = 'block';
    }
}

function selectEvent(eventId, element) {
    document.querySelectorAll('.event-radio-item').forEach(item => {
        item.classList.remove('selected');
    });
    element.classList.add('selected');
    selectedEventId = eventId;
    document.getElementById('btnCreateReport').disabled = false;
}

async function submitCreateReport() {
    if (!selectedEventId) {
        Swal.fire({
            icon: 'warning',
            title: 'No Event Selected',
            text: 'Please select an event to create a finance report.',
            confirmButtonColor: '#667eea'
        });
        return;
    }
    
    const remarks = document.getElementById('reportRemarks').value;
    const btn = document.getElementById('btnCreateReport');
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating...';
    
    try {
        const response = await fetch('/finance/reports', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                event_id: selectedEventId,
                remarks: remarks
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            closeCreateReportModal();
            Swal.fire({
                icon: 'success',
                title: 'Report Created!',
                text: 'Finance report created successfully. You can now add income and expenses.',
                confirmButtonColor: '#667eea',
                confirmButtonText: 'Go to Report'
            }).then((result) => {
                if (result.isConfirmed && data.redirect_url) {
                    window.location.href = data.redirect_url;
                } else {
                    window.location.reload();
                }
            });
        } else {
            throw new Error(data.message || 'Failed to create report');
        }
    } catch (error) {
        console.error('Error creating report:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: error.message || 'Failed to create finance report. Please try again.',
            confirmButtonColor: '#667eea'
        });
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-plus"></i> Create Report';
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Close modal on overlay click
document.getElementById('createReportModalOverlay')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeCreateReportModal();
    }
});

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('createReportModalOverlay')?.classList.contains('active')) {
        closeCreateReportModal();
    }
});
</script>
@endpush

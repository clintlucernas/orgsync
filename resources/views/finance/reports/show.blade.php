@extends('layouts.dashboard')

@section('title', 'Finance Report Details | OrgSync+')

@section('dashboard-title', 'Finance Report Details')

@section('sidebar')
    @php
        $userRole = session('user_role', 'organization');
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
    .show-report-wrapper {
        background: white !important;
        padding: 30px !important;
        margin: 20px 20px 20px 220px !important;
        border-radius: 8px !important;
        box-shadow: 0 4px 20px rgba(3,10,24,0.08) !important;
    }

    .page-title {
        color: #002b5c;
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .report-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 30px;
    }

    .report-header h2 {
        margin: 0 0 15px 0;
        font-size: 28px;
    }

    .report-header-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .report-header-item h4 {
        font-size: 13px;
        opacity: 0.9;
        margin: 0 0 5px 0;
    }

    .report-header-item p {
        font-size: 20px;
        font-weight: 600;
        margin: 0;
    }

    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: #002b5c;
        margin: 30px 0 15px 0;
        padding-bottom: 10px;
        border-bottom: 2px solid #002b5c;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .info-card {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
    }

    .info-card h4 {
        font-size: 13px;
        color: #6c757d;
        margin: 0 0 8px 0;
        text-transform: uppercase;
    }

    .info-card p {
        font-size: 16px;
        color: #002b5c;
        font-weight: 600;
        margin: 0;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .items-table th,
    .items-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #dee2e6;
    }

    .items-table th {
        background: #f8f9fa;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
    }

    .items-table tbody tr:hover {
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

    .badge-danger {
        background: #f8d7da;
        color: #721c24;
    }

    .badge-warning {
        background: #fff3cd;
        color: #856404;
    }

    .badge-dark {
        background: #d6d8db;
        color: #1b1e21;
    }

    .badge-info {
        background: #d1ecf1;
        color: #0c5460;
    }

    .badge-secondary {
        background: #e9ecef;
        color: #495057;
    }

    .totals-summary {
        background: #f8f9fa;
        padding: 25px;
        border-radius: 8px;
        margin-top: 30px;
    }

    .totals-summary h3 {
        font-size: 18px;
        margin-bottom: 20px;
        color: #002b5c;
    }

    .totals-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #dee2e6;
        font-size: 16px;
    }

    .totals-row:last-child {
        border-bottom: none;
        font-weight: 700;
        font-size: 22px;
        color: #002b5c;
        padding-top: 15px;
        margin-top: 10px;
        border-top: 2px solid #002b5c;
    }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
        margin-right: 10px;
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background: #545b62;
        color: white;
    }

    .btn-primary {
        background: #007bff;
        color: white;
    }

    .btn-primary:hover {
        background: #0056b3;
        color: white;
    }

    .no-items {
        text-align: center;
        padding: 40px;
        color: #6c757d;
        background: #f8f9fa;
        border-radius: 8px;
    }

    .remarks-section {
        background: #fff3cd;
        padding: 20px;
        border-radius: 8px;
        border-left: 4px solid #ffc107;
        margin-top: 20px;
    }

    .remarks-section h4 {
        margin: 0 0 10px 0;
        color: #856404;
    }

    .remarks-section p {
        margin: 0;
        color: #856404;
    }
</style>
@endpush

@section('main-content')
<div class="show-report-wrapper">
    <h1 class="page-title">Finance Report</h1>

    <!-- Report Header -->
    <div class="report-header">
        <h2>{{ $report->finance_id }}</h2>
        <div class="report-header-grid">
            <div class="report-header-item">
                <h4>Event Name</h4>
                <p>{{ $report->event_name }}</p>
            </div>
            <div class="report-header-item">
                <h4>Organization</h4>
                <p>{{ $report->orgs_name }}</p>
            </div>
            <div class="report-header-item">
                <h4>College</h4>
                <p>{{ $report->orgs_college }}</p>
            </div>
            <div class="report-header-item">
                <h4>Event Date</h4>
                <p>{{ \Carbon\Carbon::parse($report->ev_start_date)->format('M d') }} - {{ \Carbon\Carbon::parse($report->ev_end_date)->format('M d, Y') }}</p>
            </div>
            <div class="report-header-item">
                <h4>Status</h4>
                <p>
                    @php
                        $badgeClass = match($report->fin_status) {
                            'DRAFT' => 'badge-secondary',
                            'SUBMITTED' => 'badge-success',
                            'ARCHIVED' => 'badge-info',
                            default => 'badge-secondary'
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ ucfirst(strtolower($report->fin_status)) }}</span>
                </p>
            </div>
        </div>
    </div>

    <!-- Income Section -->
    <h2 class="section-title">Income Details</h2>
    @if($income->count() > 0)
    <table class="items-table">
        <thead>
            <tr>
                <th>Particulars</th>
                <th>Amount</th>
                <th>OR Number</th>
                <th>OR Date</th>
                <th>Status</th>
                @if($income->where('receipt_path', '!=', null)->count() > 0)
                <th>Receipt</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($income as $item)
            <tr>
                <td>{{ $item->particulars }}</td>
                <td style="font-weight: 600; color: #28a745;">₱{{ number_format($item->amount, 2) }}</td>
                <td>{{ $item->or_number ?? 'N/A' }}</td>
                <td>{{ $item->or_date ? \Carbon\Carbon::parse($item->or_date)->format('M d, Y') : 'N/A' }}</td>
                <td>
                    @php
                        $statusBadge = match($item->finance_status) {
                            'PENDING' => 'badge-warning',
                            'SUBMITTED' => 'badge-success',
                            'LATE_SUBMITTED' => 'badge-danger',
                            'OVERDUE' => 'badge-dark',
                            default => 'badge-secondary'
                        };
                        $statusLabel = match($item->finance_status) {
                            'PENDING' => 'Pending',
                            'SUBMITTED' => 'Submitted',
                            'LATE_SUBMITTED' => 'Late Submission',
                            'OVERDUE' => 'Overdue',
                            default => $item->finance_status
                        };
                    @endphp
                    <span class="badge {{ $statusBadge }}">{{ $statusLabel }}</span>
                </td>
                @if($income->where('receipt_path', '!=', null)->count() > 0)
                <td>
                    @if($item->receipt_path)
                        <a href="{{ route('finance.reports.download.byPath', [$report->id]) }}?path={{ urlencode($item->receipt_path) }}" target="_blank" class="btn-primary" style="padding: 4px 8px; font-size: 12px;">
                            <i class="fas fa-file"></i> View
                        </a>
                        <a href="{{ route('finance.reports.download.byPath', [$report->id]) }}?path={{ urlencode($item->receipt_path) }}&download=1" class="btn-primary" style="padding: 4px 8px; font-size: 12px; margin-left:6px; background:#28a745;">
                            <i class="fas fa-download"></i>
                        </a>
                    @else
                        N/A
                    @endif
                </td>
                @endif
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background: #e8f5e9; font-weight: 600;">
                <td>Total Income</td>
                <td style="color: #28a745; font-size: 16px;">₱{{ number_format($report->total_income, 2) }}</td>
                <td colspan="{{ $income->where('receipt_path', '!=', null)->count() > 0 ? 4 : 3 }}"></td>
            </tr>
        </tfoot>
    </table>
    @else
    <div class="no-items">
        <i class="fas fa-inbox" style="font-size: 48px; opacity: 0.3; margin-bottom: 10px;"></i>
        <p>No income items recorded.</p>
    </div>
    @endif

    <!-- Expenses Section -->
    <h2 class="section-title">Expense Details</h2>
    @if($expenses->count() > 0)
    <table class="items-table">
        <thead>
            <tr>
                <th>Particulars</th>
                <th>Amount</th>
                <th>OR Number</th>
                <th>OR Date</th>
                <th>Status</th>
                @if($expenses->where('receipt_path', '!=', null)->count() > 0)
                <th>Receipt</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $item)
            <tr>
                <td>{{ $item->particulars }}</td>
                <td style="font-weight: 600; color: #dc3545;">₱{{ number_format($item->amount, 2) }}</td>
                <td>{{ $item->or_number ?? 'N/A' }}</td>
                <td>{{ $item->or_date ? \Carbon\Carbon::parse($item->or_date)->format('M d, Y') : 'N/A' }}</td>
                <td>
                    @php
                        $statusBadge = match($item->finance_status) {
                            'PENDING' => 'badge-warning',
                            'SUBMITTED' => 'badge-success',
                            'LATE_SUBMITTED' => 'badge-danger',
                            'OVERDUE' => 'badge-dark',
                            default => 'badge-secondary'
                        };
                        $statusLabel = match($item->finance_status) {
                            'PENDING' => 'Pending',
                            'SUBMITTED' => 'Submitted',
                            'LATE_SUBMITTED' => 'Late Submission',
                            'OVERDUE' => 'Overdue',
                            default => $item->finance_status
                        };
                    @endphp
                    <span class="badge {{ $statusBadge }}">{{ $statusLabel }}</span>
                </td>
                @if($expenses->where('receipt_path', '!=', null)->count() > 0)
                <td>
                    @if($item->receipt_path)
                        <a href="{{ asset('storage/' . $item->receipt_path) }}" target="_blank" class="btn-primary" style="padding: 4px 8px; font-size: 12px;">
                            <i class="fas fa-file"></i> View
                        </a>
                    @else
                        N/A
                    @endif
                </td>
                @endif
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background: #f8d7da; font-weight: 600;">
                <td>Total Expenses</td>
                <td style="color: #dc3545; font-size: 16px;">₱{{ number_format($report->total_expenses, 2) }}</td>
                <td colspan="{{ $expenses->where('receipt_path', '!=', null)->count() > 0 ? 4 : 3 }}"></td>
            </tr>
        </tfoot>
    </table>
    @else
    <div class="no-items">
        <i class="fas fa-inbox" style="font-size: 48px; opacity: 0.3; margin-bottom: 10px;"></i>
        <p>No expense items recorded.</p>
    </div>
    @endif

    <!-- Totals Summary -->
    <div class="totals-summary">
        <h3>Financial Summary</h3>
        <div class="totals-row">
            <span>Total Income:</span>
            <span style="color: #28a745;">₱{{ number_format($report->total_income, 2) }}</span>
        </div>
        <div class="totals-row">
            <span>Total Expenses:</span>
            <span style="color: #dc3545;">₱{{ number_format($report->total_expenses, 2) }}</span>
        </div>
        <div class="totals-row">
            <span>Net Profit/Loss:</span>
            <span style="color: {{ $report->net_amount >= 0 ? '#28a745' : '#dc3545' }}">
                ₱{{ number_format($report->net_amount, 2) }}
            </span>
        </div>
    </div>

    <!-- Remarks -->
    @if($report->fin_remarks)
    <div class="remarks-section">
        <h4><i class="fas fa-comment-alt"></i> Remarks</h4>
        <p>{{ $report->fin_remarks }}</p>
    </div>
    @endif

    <!-- Action Buttons -->
    <div style="margin-top: 30px;">
        @if(in_array(strtolower(session('user_role')), ['organization', 'organization_full']) && $report->fin_status === 'DRAFT')
        <a href="{{ route('finance.reports.edit', $report->finance_id) }}" class="btn btn-primary">
            <i class="fas fa-edit"></i> Edit Report
        </a>
        @endif
        <a href="{{ route('finance.reports.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Reports
        </a>
    </div>
</div>
@endsection

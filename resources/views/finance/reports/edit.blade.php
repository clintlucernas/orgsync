@extends('layouts.dashboard')

@section('title', 'Edit Finance Report | OrgSync+')

@section('dashboard-title', 'Edit Finance Report')

@section('sidebar')
    @include('partials.student-organization-sidebar')
@endsection

@push('styles')
<style>
    .edit-report-wrapper {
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
        margin-bottom: 10px;
    }

    .report-info {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 30px;
    }

    .report-info p {
        margin: 5px 0;
        font-size: 14px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: #002b5c;
        margin: 30px 0 15px 0;
        padding-bottom: 10px;
        border-bottom: 2px solid #002b5c;
    }

    .add-item-form {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 15px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: #495057;
        margin-bottom: 5px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 14px;
    }

    .btn {
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
    }

    .btn-primary {
        background: #002b5c;
        color: white;
    }

    .btn-primary:hover {
        background: #001a3a;
    }

    .btn-success {
        background: #28a745;
        color: white;
    }

    .btn-success:hover {
        background: #218838;
    }

    .btn-danger {
        background: #dc3545;
        color: white;
    }

    .btn-danger:hover {
        background: #c82333;
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background: #545b62;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .items-table th,
    .items-table td {
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #dee2e6;
    }

    .items-table th {
        background: #f8f9fa;
        font-weight: 600;
        font-size: 13px;
    }

    .items-table tbody tr:hover {
        background: #f8f9fa;
    }

    .badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 11px;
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

    .totals-summary {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-top: 30px;
    }

    .totals-summary h3 {
        font-size: 16px;
        margin-bottom: 15px;
        color: #002b5c;
    }

    .totals-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid #dee2e6;
    }

    .totals-row:last-child {
        border-bottom: none;
        font-weight: 700;
        font-size: 18px;
        color: #002b5c;
        padding-top: 15px;
        margin-top: 10px;
        border-top: 2px solid #002b5c;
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

    .no-items {
        text-align: center;
        padding: 40px;
        color: #6c757d;
    }
</style>
@endpush

@section('main-content')
<div class="edit-report-wrapper">
    <h1 class="page-title">Edit Finance Report: {{ $report->finance_id }}</h1>

    @if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    <div class="report-info">
        <p><strong>Finance ID:</strong> {{ $report->finance_id }}</p>
        <p><strong>Status:</strong> 
            @php
                $badgeClass = match($report->fin_status) {
                    'DRAFT' => 'badge-secondary',
                    'SUBMITTED' => 'badge-success',
                    'ARCHIVED' => 'badge-info',
                    default => 'badge-secondary'
                };
            @endphp
            <span class="badge {{ $badgeClass }}">{{ $report->getStatusLabel() }}</span>
        </p>
        <p><strong>Created:</strong> {{ $report->fin_created_at->format('F d, Y') }}</p>
    </div>

    <!-- Income Section -->
    <h2 class="section-title">Income</h2>
    <div class="add-item-form">
        <h4 style="margin-bottom: 15px;">Add Income</h4>
        <form method="POST" action="{{ route('finance.reports.addDetail', $report->finance_id) }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="line_type" value="INCOME">
            
            <div class="form-row">
                <div class="form-group">
                    <label>Particulars *</label>
                    <input type="text" name="particulars" required placeholder="e.g., Ticket Sales">
                </div>
                <div class="form-group">
                    <label>Amount *</label>
                    <input type="number" name="amount" step="0.01" min="0" required placeholder="0.00">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>OR Number</label>
                    <input type="text" name="or_number" placeholder="Optional">
                </div>
                <div class="form-group">
                    <label>OR Date</label>
                    <input type="date" name="or_date">
                </div>
            </div>
            
            <div class="form-group">
                <label>Receipt (Optional)</label>
                <input type="file" name="receipt" accept=".pdf,.jpg,.jpeg,.png">
            </div>
            
            <button type="submit" class="btn btn-success">
                <i class="fas fa-plus"></i> Add Income
            </button>
        </form>
    </div>

    @if($income->count() > 0)
    <table class="items-table">
        <thead>
            <tr>
                <th>Particulars</th>
                <th>Amount</th>
                <th>OR Number</th>
                <th>OR Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($income as $item)
            <tr>
                <td>{{ $item->particulars }}</td>
                <td>₱{{ number_format($item->amount, 2) }}</td>
                <td>{{ $item->or_number ?? 'N/A' }}</td>
                <td>{{ $item->or_date ? \Carbon\Carbon::parse($item->or_date)->format('M d, Y') : 'N/A' }}</td>
                <td>
                    <form method="POST" action="{{ route('finance.reports.deleteDetail', [$report->finance_id, $item->fin_det_id]) }}" style="display: inline;" onsubmit="return confirm('Delete this item?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="no-items">
        <p>No income items added yet.</p>
    </div>
    @endif

    <!-- Expenses Section -->
    <h2 class="section-title">Expenses</h2>
    <div class="add-item-form">
        <h4 style="margin-bottom: 15px;">Add Expense</h4>
        <form method="POST" action="{{ route('finance.reports.addDetail', $report->finance_id) }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="line_type" value="EXPENSE">
            
            <div class="form-row">
                <div class="form-group">
                    <label>Particulars *</label>
                    <input type="text" name="particulars" required placeholder="e.g., Venue Rental">
                </div>
                <div class="form-group">
                    <label>Amount *</label>
                    <input type="number" name="amount" step="0.01" min="0" required placeholder="0.00">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>OR Number</label>
                    <input type="text" name="or_number" placeholder="Optional">
                </div>
                <div class="form-group">
                    <label>OR Date</label>
                    <input type="date" name="or_date">
                </div>
            </div>
            
            <div class="form-group">
                <label>Receipt (Optional)</label>
                <input type="file" name="receipt" accept=".pdf,.jpg,.jpeg,.png">
            </div>
            
            <button type="submit" class="btn btn-success">
                <i class="fas fa-plus"></i> Add Expense
            </button>
        </form>
    </div>

    @if($expenses->count() > 0)
    <table class="items-table">
        <thead>
            <tr>
                <th>Particulars</th>
                <th>Amount</th>
                <th>OR Number</th>
                <th>OR Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $item)
            <tr>
                <td>{{ $item->particulars }}</td>
                <td>₱{{ number_format($item->amount, 2) }}</td>
                <td>{{ $item->or_number ?? 'N/A' }}</td>
                <td>{{ $item->or_date ? \Carbon\Carbon::parse($item->or_date)->format('M d, Y') : 'N/A' }}</td>
                <td>
                    <form method="POST" action="{{ route('finance.reports.deleteDetail', [$report->finance_id, $item->fin_det_id]) }}" style="display: inline;" onsubmit="return confirm('Delete this item?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="no-items">
        <p>No expense items added yet.</p>
    </div>
    @endif

    <!-- Totals Summary -->
    <div class="totals-summary">
        <h3>Summary</h3>
        <div class="totals-row">
            <span>Total Income:</span>
            <span>₱{{ number_format($report->total_income, 2) }}</span>
        </div>
        <div class="totals-row">
            <span>Total Expenses:</span>
            <span>₱{{ number_format($report->total_expenses, 2) }}</span>
        </div>
        <div class="totals-row">
            <span>Net Profit/Loss:</span>
            <span style="color: {{ $report->net_amount >= 0 ? '#28a745' : '#dc3545' }}">
                ₱{{ number_format($report->net_amount, 2) }}
            </span>
        </div>
    </div>

    <!-- Action Buttons -->
    <div style="margin-top: 30px; display: flex; gap: 10px;">
        @if($report->fin_status === 'DRAFT')
        <form method="POST" action="{{ route('finance.reports.submit', $report->finance_id) }}" style="display: inline;">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-primary" onclick="return confirm('Submit this finance report? You cannot edit it after submission.');">
                <i class="fas fa-paper-plane"></i> Submit Report
            </button>
        </form>
        @endif

        @if(in_array($report->fin_status, ['SUBMITTED']))
        <form method="POST" action="{{ route('finance.reports.archive', $report->finance_id) }}" style="display: inline;">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-secondary" onclick="return confirm('Archive this finance report?');">
                <i class="fas fa-archive"></i> Archive Report
            </button>
        </form>
        @endif

        <a href="{{ route('finance.reports.show', $report->finance_id) }}" class="btn btn-secondary">
            <i class="fas fa-eye"></i> View Report
        </a>

        <a href="{{ route('finance.reports.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Reports
        </a>
    </div>
</div>
@endsection

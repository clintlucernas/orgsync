@extends('layouts.dashboard')

@section('title', 'Data Reflection - Organization Applications | OrgSync+')
@section('dashboard-title', 'Organization Applications Data Reflection')

@section('sidebar')
@include('partials.sas-admin-sidebar')
@endsection

@section('main-content')

<!-- Header Section -->
<div class="data-reflection-header">
    <div class="header-content">
        <div class="header-info">
            <h1><i class="fas fa-chart-line"></i> Data Reflection Dashboard</h1>
            <p>Comprehensive analytics and insights for organization applications through the accreditation process</p>
        </div>
        <div class="header-actions">
            <button class="btn btn-primary" onclick="refreshAllData()">
                <i class="fas fa-sync-alt"></i> Refresh Data
            </button>
            <button class="btn btn-success" onclick="showExportModal()">
                <i class="fas fa-download"></i> Export Report
            </button>
        </div>
    </div>
</div>

<!-- Statistics Overview Cards -->
<div class="stats-overview">
    <div class="stats-grid">
        <!-- Total Applications -->
        <div class="stat-card total">
            <div class="stat-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-content">
                <h3 id="totalApplications">-</h3>
                <p>Total Applications</p>
                <div class="stat-trend">
                    <span id="totalTrend" class="trend-indicator">-</span>
                </div>
            </div>
        </div>

        <!-- SAS Approved -->
        <div class="stat-card sas">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <h3 id="sasApproved">-</h3>
                <p>SAS Approved</p>
                <div class="stat-trend">
                    <span id="sasRate" class="approval-rate">-%</span>
                </div>
            </div>
        </div>

        <!-- CD Approved -->
        <div class="stat-card cd">
            <div class="stat-icon">
                <i class="fas fa-award"></i>
            </div>
            <div class="stat-content">
                <h3 id="cdApproved">-</h3>
                <p>CD Approved</p>
                <div class="stat-trend">
                    <span id="cdRate" class="approval-rate">-%</span>
                </div>
            </div>
        </div>

        <!-- Finally Approved -->
        <div class="stat-card final">
            <div class="stat-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <div class="stat-content">
                <h3 id="finalApproved">-</h3>
                <p>Finally Approved</p>
                <div class="stat-trend">
                    <span id="finalRate" class="approval-rate">-%</span>
                </div>
            </div>
        </div>

        <!-- Pending Applications -->
        <div class="stat-card pending">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <h3 id="pendingApplications">-</h3>
                <p>Pending Review</p>
                <div class="stat-trend">
                    <span id="pendingRate" class="approval-rate">-%</span>
                </div>
            </div>
        </div>

        <!-- Processing Time -->
        <div class="stat-card processing">
            <div class="stat-icon">
                <i class="fas fa-stopwatch"></i>
            </div>
            <div class="stat-content">
                <h3 id="avgProcessingTime">-</h3>
                <p>Avg Processing Time</p>
                <div class="stat-trend">
                    <span id="processingTrend" class="trend-indicator">-</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts and Analytics Section -->
<div class="analytics-section">
    <div class="analytics-grid">
        <!-- Application Trends Chart -->
        <div class="chart-card full-width">
            <div class="card-header">
                <h3><i class="fas fa-line-chart"></i> Application Trends Over Time</h3>
                <div class="chart-controls">
                    <select id="trendsTimeframe" class="form-control">
                        <option value="12">Last 12 Months</option>
                        <option value="6">Last 6 Months</option>
                        <option value="3">Last 3 Months</option>
                    </select>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="trendsChart" height="80"></canvas>
            </div>
        </div>

        <!-- Status Distribution -->
        <div class="chart-card">
            <div class="card-header">
                <h3><i class="fas fa-pie-chart"></i> Status Distribution</h3>
            </div>
            <div class="chart-container">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Priority Distribution -->
        <div class="chart-card">
            <div class="card-header">
                <h3><i class="fas fa-exclamation-triangle"></i> Priority Levels</h3>
            </div>
            <div class="chart-container">
                <canvas id="priorityChart"></canvas>
            </div>
        </div>

        <!-- Processing Time Distribution -->
        <div class="chart-card">
            <div class="card-header">
                <h3><i class="fas fa-hourglass-half"></i> Processing Time Distribution</h3>
            </div>
            <div class="chart-container">
                <canvas id="processingChart"></canvas>
            </div>
        </div>

        <!-- Approval Funnel -->
        <div class="chart-card">
            <div class="card-header">
                <h3><i class="fas fa-filter"></i> Approval Funnel</h3>
            </div>
            <div class="funnel-container">
                <div id="approvalFunnel">
                    <div class="funnel-stage" data-stage="submitted">
                        <div class="stage-bar">
                            <div class="stage-fill" id="submittedBar"></div>
                        </div>
                        <div class="stage-info">
                            <span class="stage-label">Applications Submitted</span>
                            <span class="stage-count" id="submittedCount">-</span>
                        </div>
                    </div>
                    
                    <div class="funnel-stage" data-stage="sas">
                        <div class="stage-bar">
                            <div class="stage-fill" id="sasBar"></div>
                        </div>
                        <div class="stage-info">
                            <span class="stage-label">SAS Approved</span>
                            <span class="stage-count" id="sasCount">-</span>
                        </div>
                    </div>
                    
                    <div class="funnel-stage" data-stage="cd">
                        <div class="stage-bar">
                            <div class="stage-fill" id="cdBar"></div>
                        </div>
                        <div class="stage-info">
                            <span class="stage-label">CD Approved</span>
                            <span class="stage-count" id="cdCount">-</span>
                        </div>
                    </div>
                    
                    <div class="funnel-stage" data-stage="final">
                        <div class="stage-bar">
                            <div class="stage-fill" id="finalBar"></div>
                        </div>
                        <div class="stage-info">
                            <span class="stage-label">Finally Approved</span>
                            <span class="stage-count" id="finalCount">-</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Data Table Section -->
<div class="data-table-section">
    <div class="section-header">
        <h3><i class="fas fa-table"></i> Detailed Applications Data</h3>
        <div class="table-filters">
            <select id="statusFilter" class="filter-select">
                <option value="">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
                <option value="under_review">Under Review</option>
            </select>
            
            <select id="sasStatusFilter" class="filter-select">
                <option value="">All SAS Status</option>
                <option value="pending">SAS Pending</option>
                <option value="approved">SAS Approved</option>
                <option value="rejected">SAS Rejected</option>
            </select>
            
            <select id="priorityFilter" class="filter-select">
                <option value="">All Priorities</option>
                <option value="urgent">Urgent</option>
                <option value="high">High</option>
                <option value="normal">Normal</option>
                <option value="low">Low</option>
            </select>
            
            <input type="date" id="dateFromFilter" class="filter-input" placeholder="From Date">
            <input type="date" id="dateToFilter" class="filter-input" placeholder="To Date">
            
            <button class="btn btn-primary" onclick="applyFilters()">
                <i class="fas fa-filter"></i> Apply Filters
            </button>
            
            <button class="btn btn-secondary" onclick="clearFilters()">
                <i class="fas fa-times"></i> Clear
            </button>
        </div>
    </div>

    <div class="table-container">
        <table id="applicationsTable" class="data-table">
            <thead>
                <tr>
                    <th>Organization</th>
                    <th>President</th>
                    <th>Status</th>
                    <th>SAS Status</th>
                    <th>CD Status</th>
                    <th>Priority</th>
                    <th>Submitted</th>
                    <th>Processing Time</th>
                    <th>Documents</th>
                </tr>
            </thead>
            <tbody id="applicationsTableBody">
                <!-- Data loaded via AJAX -->
            </tbody>
        </table>
    </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-download"></i> Export Data Reflection Report
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="exportForm">
                    <div class="form-group">
                        <label for="exportFormat">Export Format</label>
                        <select class="form-control" id="exportFormat" name="format">
                            <option value="json">JSON (Complete Data)</option>
                            <option value="csv">CSV (Table Data)</option>
                            <option value="excel">Excel (Formatted Report)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Include Sections</label>
                        <div class="checkbox-group">
                            <label class="checkbox-item">
                                <input type="checkbox" name="include[]" value="statistics" checked>
                                <span>Statistics Overview</span>
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" name="include[]" value="trends" checked>
                                <span>Trends Data</span>
                            </label>
                            <label class="checkbox-item">
                                <input type="checkbox" name="include[]" value="applications" checked>
                                <span>Applications Details</span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" onclick="exportReport()" class="btn btn-success">
                    <i class="fas fa-download"></i> Export
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.css">
<style>
:root {
    --primary: #0a567f;
    --success: #28a745;
    --warning: #ffc107;
    --danger: #dc3545;
    --info: #17a2b8;
    --secondary: #6c757d;
    --bg: #f8f9fa;
}

body {
    background: var(--bg);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Header Styles */
.data-reflection-header {
    background: linear-gradient(135deg, #002b5c 0%, #1177bb 100%);
    color: white;
    padding: 30px;
    margin: -20px -20px 30px -20px;
    border-radius: 0 0 15px 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1400px;
    margin: 0 auto;
}

.header-info h1 {
    margin: 0 0 10px 0;
    font-size: 32px;
    font-weight: 700;
}

.header-info p {
    margin: 0;
    font-size: 16px;
    opacity: 0.9;
}

.header-actions {
    display: flex;
    gap: 15px;
}

/* Statistics Overview */
.stats-overview {
    margin: 0 20px 30px 270px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 20px;
    transition: transform 0.2s, box-shadow 0.2s;
    border-left: 4px solid transparent;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.stat-card.total { border-left-color: var(--primary); }
.stat-card.sas { border-left-color: var(--info); }
.stat-card.cd { border-left-color: var(--success); }
.stat-card.final { border-left-color: #28a745; }
.stat-card.pending { border-left-color: var(--warning); }
.stat-card.processing { border-left-color: var(--secondary); }

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: white;
}

.stat-card.total .stat-icon { background: linear-gradient(135deg, var(--primary), #0d5aa7); }
.stat-card.sas .stat-icon { background: linear-gradient(135deg, var(--info), #138496); }
.stat-card.cd .stat-icon { background: linear-gradient(135deg, var(--success), #1e7e34); }
.stat-card.final .stat-icon { background: linear-gradient(135deg, #28a745, #1e7e34); }
.stat-card.pending .stat-icon { background: linear-gradient(135deg, var(--warning), #e0a800); }
.stat-card.processing .stat-icon { background: linear-gradient(135deg, var(--secondary), #545b62); }

.stat-content h3 {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0;
    color: #002b5c;
}

.stat-content p {
    font-size: 14px;
    color: #666;
    margin: 5px 0;
    font-weight: 500;
}

.stat-trend {
    margin-top: 8px;
}

.approval-rate {
    color: var(--success);
    font-weight: 600;
    font-size: 13px;
}

.trend-indicator {
    color: var(--info);
    font-weight: 600;
    font-size: 13px;
}

/* Analytics Section */
.analytics-section {
    margin: 0 20px 30px 270px;
}

.analytics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 25px;
}

.chart-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    overflow: hidden;
}

.chart-card.full-width {
    grid-column: 1 / -1;
}

.card-header {
    background: #f8f9fa;
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h3 {
    margin: 0;
    color: var(--primary);
    font-size: 18px;
    font-weight: 600;
}

.chart-container {
    padding: 20px;
    position: relative;
    height: 300px;
}

.chart-container canvas {
    max-height: 260px !important;
}

/* Funnel Chart */
.funnel-container {
    padding: 20px;
}

.funnel-stage {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
    gap: 15px;
}

.stage-bar {
    flex: 1;
    height: 40px;
    background: #e9ecef;
    border-radius: 20px;
    overflow: hidden;
    position: relative;
}

.stage-fill {
    height: 100%;
    border-radius: 20px;
    transition: width 0.8s ease-in-out;
    background: linear-gradient(90deg, var(--primary), var(--info));
}

.funnel-stage[data-stage="sas"] .stage-fill {
    background: linear-gradient(90deg, var(--info), #20c997);
}

.funnel-stage[data-stage="cd"] .stage-fill {
    background: linear-gradient(90deg, var(--success), #20c997);
}

.funnel-stage[data-stage="final"] .stage-fill {
    background: linear-gradient(90deg, #28a745, #20c997);
}

.stage-info {
    display: flex;
    flex-direction: column;
    min-width: 120px;
    text-align: right;
}

.stage-label {
    font-size: 12px;
    color: #666;
    font-weight: 500;
}

.stage-count {
    font-size: 18px;
    font-weight: 700;
    color: var(--primary);
}

/* Data Table Section */
.data-table-section {
    background: white;
    border-radius: 12px;
    margin: 0 20px 30px 270px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    overflow: hidden;
}

.section-header {
    background: #f8f9fa;
    padding: 20px;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.section-header h3 {
    margin: 0;
    color: var(--primary);
    font-size: 20px;
    font-weight: 600;
}

.table-filters {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

.filter-select, .filter-input {
    padding: 8px 12px;
    border: 2px solid #e9ecef;
    border-radius: 6px;
    font-size: 14px;
    min-width: 120px;
}

.filter-input[type="date"] {
    min-width: 140px;
}

.table-container {
    padding: 20px;
    overflow-x: auto;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th {
    background: #f8f9fa;
    padding: 12px;
    font-weight: 600;
    color: #495057;
    font-size: 14px;
    border-bottom: 2px solid #dee2e6;
    text-align: left;
    white-space: nowrap;
}

.data-table td {
    padding: 12px;
    border-bottom: 1px solid #e9ecef;
    font-size: 14px;
    vertical-align: middle;
}

.data-table tbody tr:hover {
    background: #f8f9fa;
}

/* Status badges */
.status-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-pending { background: #fff3cd; color: #856404; }
.status-approved { background: #d4edda; color: #155724; }
.status-rejected { background: #f8d7da; color: #721c24; }
.status-under-review { background: #d1ecf1; color: #0c5460; }

.priority-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.priority-urgent { background: #f8d7da; color: #721c24; }
.priority-high { background: #fff3cd; color: #856404; }
.priority-normal { background: #e2e3e5; color: #383d41; }
.priority-low { background: #d4edda; color: #155724; }

/* Modal Styles */
.checkbox-group {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.checkbox-item {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

.checkbox-item input[type="checkbox"] {
    width: 18px;
    height: 18px;
}

/* Responsive Design */
@media (max-width: 1200px) {
    .stats-overview,
    .analytics-section,
    .data-table-section {
        margin-left: 20px;
        margin-right: 20px;
    }
}

@media (max-width: 768px) {
    .header-content {
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .analytics-grid {
        grid-template-columns: 1fr;
    }
    
    .section-header {
        flex-direction: column;
        align-items: stretch;
    }
    
    .table-filters {
        justify-content: stretch;
    }
    
    .filter-select,
    .filter-input {
        min-width: unset;
        flex: 1;
    }
}

/* Loading States */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 20px;
    height: 20px;
    margin: -10px 0 0 -10px;
    border: 2px solid #f3f3f3;
    border-top: 2px solid var(--primary);
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns/dist/chartjs-adapter-date-fns.bundle.min.js"></script>

<script>
let trendsChart, statusChart, priorityChart, processingChart;
let applicationData = [];

document.addEventListener('DOMContentLoaded', function() {
    initializeCharts();
    loadAllData();
    
    // Auto-refresh every 5 minutes
    setInterval(loadAllData, 300000);
});

function initializeCharts() {
    // Trends Chart
    const trendsCtx = document.getElementById('trendsChart').getContext('2d');
    trendsChart = new Chart(trendsCtx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'Applications Submitted',
                data: [],
                borderColor: 'rgb(10, 86, 127)',
                backgroundColor: 'rgba(10, 86, 127, 0.1)',
                tension: 0.4
            }, {
                label: 'SAS Approved',
                data: [],
                borderColor: 'rgb(23, 162, 184)',
                backgroundColor: 'rgba(23, 162, 184, 0.1)',
                tension: 0.4
            }, {
                label: 'Finally Approved',
                data: [],
                borderColor: 'rgb(40, 167, 69)',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Status Distribution Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    statusChart = new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: [
                    '#ffc107',
                    '#28a745',
                    '#dc3545',
                    '#17a2b8'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Priority Distribution Chart
    const priorityCtx = document.getElementById('priorityChart').getContext('2d');
    priorityChart = new Chart(priorityCtx, {
        type: 'bar',
        data: {
            labels: ['Low', 'Normal', 'High', 'Urgent'],
            datasets: [{
                label: 'Applications',
                data: [],
                backgroundColor: [
                    '#28a745',
                    '#6c757d',
                    '#ffc107',
                    '#dc3545'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Processing Time Chart
    const processingCtx = document.getElementById('processingChart').getContext('2d');
    processingChart = new Chart(processingCtx, {
        type: 'bar',
        data: {
            labels: ['0-3 days', '4-7 days', '8-14 days', '15-30 days', '30+ days'],
            datasets: [{
                label: 'Applications',
                data: [],
                backgroundColor: '#17a2b8'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
}

function loadAllData() {
    Promise.all([
        loadStatistics(),
        loadTrends(),
        loadStatusDistribution(),
        loadProcessingTimeAnalytics(),
        loadApplicationsData()
    ]).then(() => {
        console.log('All data loaded successfully');
    }).catch(error => {
        console.error('Error loading data:', error);
        showToast('Failed to load some data', 'error');
    });
}

function loadStatistics() {
    return fetch('{{ route("data.reflection.statistics") }}')
        .then(response => response.json())
        .then(data => {
            updateStatisticsCards(data);
            updateApprovalFunnel(data);
        });
}

function loadTrends() {
    return fetch('{{ route("data.reflection.trends") }}')
        .then(response => response.json())
        .then(data => {
            updateTrendsChart(data);
        });
}

function loadStatusDistribution() {
    return fetch('{{ route("data.reflection.status-distribution") }}')
        .then(response => response.json())
        .then(data => {
            updateStatusChart(data.sas_approval_status);
            updatePriorityChart(data.priority_distribution);
        });
}

function loadProcessingTimeAnalytics() {
    return fetch('{{ route("data.reflection.processing-time") }}')
        .then(response => response.json())
        .then(data => {
            updateProcessingTimeChart(data.distribution);
            updateProcessingTimeStats(data.analytics);
        });
}

function loadApplicationsData() {
    const filters = getAppliedFilters();
    const queryString = new URLSearchParams(filters).toString();
    
    return fetch(`{{ route("data.reflection.applications") }}?${queryString}`)
        .then(response => response.json())
        .then(data => {
            applicationData = data.data;
            updateApplicationsTable(data.data);
        });
}

function updateStatisticsCards(data) {
    document.getElementById('totalApplications').textContent = data.total_applications;
    document.getElementById('sasApproved').textContent = data.sas_approved;
    document.getElementById('cdApproved').textContent = data.cd_approved;
    document.getElementById('finalApproved').textContent = data.finally_approved;
    document.getElementById('pendingApplications').textContent = data.sas_pending + data.cd_pending;
    
    // Calculate rates
    const sasRate = data.total_applications > 0 ? ((data.sas_approved / data.total_applications) * 100).toFixed(1) : 0;
    const cdRate = data.sas_approved > 0 ? ((data.cd_approved / data.sas_approved) * 100).toFixed(1) : 0;
    const finalRate = data.total_applications > 0 ? ((data.finally_approved / data.total_applications) * 100).toFixed(1) : 0;
    
    document.getElementById('sasRate').textContent = sasRate + '%';
    document.getElementById('cdRate').textContent = cdRate + '%';
    document.getElementById('finalRate').textContent = finalRate + '%';
    
    const pendingRate = data.total_applications > 0 ? (((data.sas_pending + data.cd_pending) / data.total_applications) * 100).toFixed(1) : 0;
    document.getElementById('pendingRate').textContent = pendingRate + '%';
}

function updateApprovalFunnel(data) {
    const total = data.total_applications;
    
    document.getElementById('submittedCount').textContent = total;
    document.getElementById('sasCount').textContent = data.sas_approved;
    document.getElementById('cdCount').textContent = data.cd_approved;
    document.getElementById('finalCount').textContent = data.finally_approved;
    
    // Update bar widths
    document.getElementById('submittedBar').style.width = '100%';
    document.getElementById('sasBar').style.width = total > 0 ? ((data.sas_approved / total) * 100) + '%' : '0%';
    document.getElementById('cdBar').style.width = total > 0 ? ((data.cd_approved / total) * 100) + '%' : '0%';
    document.getElementById('finalBar').style.width = total > 0 ? ((data.finally_approved / total) * 100) + '%' : '0%';
}

function updateTrendsChart(data) {
    trendsChart.data.labels = data.map(item => item.period);
    trendsChart.data.datasets[0].data = data.map(item => item.applications);
    trendsChart.data.datasets[1].data = data.map(item => item.sas_approved);
    trendsChart.data.datasets[2].data = data.map(item => item.finally_approved);
    trendsChart.update();
}

function updateStatusChart(data) {
    statusChart.data.labels = Object.keys(data).map(key => key.replace('_', ' ').toUpperCase());
    statusChart.data.datasets[0].data = Object.values(data);
    statusChart.update();
}

function updatePriorityChart(data) {
    priorityChart.data.datasets[0].data = [
        data.low, data.normal, data.high, data.urgent
    ];
    priorityChart.update();
}

function updateProcessingTimeChart(data) {
    processingChart.data.datasets[0].data = [
        data['0-3_days'],
        data['4-7_days'],
        data['8-14_days'],
        data['15-30_days'],
        data['over_30_days']
    ];
    processingChart.update();
}

function updateProcessingTimeStats(analytics) {
    const avgTime = analytics.average_processing_time ? Math.round(analytics.average_processing_time) + ' days' : 'N/A';
    document.getElementById('avgProcessingTime').textContent = avgTime;
}

function updateApplicationsTable(data) {
    const tbody = document.getElementById('applicationsTableBody');
    
    if (data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" class="text-center">No applications found matching the selected filters.</td></tr>';
        return;
    }
    
    tbody.innerHTML = data.map(app => `
        <tr>
            <td>
                <div class="org-info">
                    <strong>${app.organization_name}</strong>
                </div>
            </td>
            <td>
                <div>
                    <strong>${app.president_name}</strong>
                    <small class="d-block text-muted">${app.president_email}</small>
                </div>
            </td>
            <td>
                <span class="status-badge status-${app.status.application.replace('_', '-')}">${app.status.application}</span>
            </td>
            <td>
                <span class="status-badge status-${app.status.sas.replace('_', '-')}">${app.status.sas}</span>
            </td>
            <td>
                <span class="status-badge status-${app.status.cd.replace('_', '-')}">${app.status.cd}</span>
            </td>
            <td>
                <span class="priority-badge priority-${app.priority}">${app.priority}</span>
            </td>
            <td>${app.dates.submitted}</td>
            <td>${app.processing_time}</td>
            <td>
                <span class="badge ${app.documents_verified ? 'badge-success' : 'badge-warning'}">
                    ${app.documents_verified ? 'Verified' : 'Pending'}
                </span>
            </td>
        </tr>
    `).join('');
}

function getAppliedFilters() {
    return {
        status_filter: document.getElementById('statusFilter').value,
        sas_status_filter: document.getElementById('sasStatusFilter').value,
        priority_filter: document.getElementById('priorityFilter').value,
        date_from: document.getElementById('dateFromFilter').value,
        date_to: document.getElementById('dateToFilter').value
    };
}

function applyFilters() {
    loadApplicationsData();
}

function clearFilters() {
    document.getElementById('statusFilter').value = '';
    document.getElementById('sasStatusFilter').value = '';
    document.getElementById('priorityFilter').value = '';
    document.getElementById('dateFromFilter').value = '';
    document.getElementById('dateToFilter').value = '';
    loadApplicationsData();
}

function refreshAllData() {
    const refreshBtn = document.querySelector('[onclick="refreshAllData()"]');
    refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Refreshing...';
    refreshBtn.disabled = true;
    
    loadAllData().then(() => {
        refreshBtn.innerHTML = '<i class="fas fa-sync-alt"></i> Refresh Data';
        refreshBtn.disabled = false;
        showToast('Data refreshed successfully', 'success');
    });
}

function showExportModal() {
    $('#exportModal').modal('show');
}

function exportReport() {
    const format = document.getElementById('exportFormat').value;
    const includeSections = Array.from(document.querySelectorAll('input[name="include[]"]:checked'))
                                .map(cb => cb.value);
    
    const params = new URLSearchParams({
        format: format,
        include: includeSections.join(','),
        ...getAppliedFilters()
    });
    
    window.open(`{{ route("data.reflection.export") }}?${params}`, '_blank');
    $('#exportModal').modal('hide');
}

function showToast(message, type = 'success') {
    const toast = $(`
        <div class="toast-notification toast-${type}" style="
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? '#28a745' : '#dc3545'};
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            z-index: 9999;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.3s ease;
        ">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i>
            <span>${message}</span>
        </div>
    `);
    
    $('body').append(toast);
    
    setTimeout(() => {
        toast.css({
            opacity: 1,
            transform: 'translateX(0)'
        });
    }, 100);
    
    setTimeout(() => {
        toast.css({
            opacity: 0,
            transform: 'translateX(100%)'
        });
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}
</script>
@endpush

@endsection
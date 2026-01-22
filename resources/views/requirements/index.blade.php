@extends('layouts.dashboard')

@section('title', 'Requirements Management | OrgSync+')
@section('dashboard-title', 'Requirements Management')

@section('sidebar')
@include('partials.dean-sidebar')
@endsection

@section('main-content')

<!-- Requirements Management Content -->
<div class="dashboard-content">
    <div class="content-section full-width">
        <div class="section-header">
            <h3><i class="fas fa-clipboard-list"></i> Requirements Management</h3>
            <div class="header-actions">
                <button class="btn btn-primary" onclick="showCreateRequirementModal()">
                    <i class="fas fa-plus"></i> Add Requirement
                </button>
            </div>
        </div>

        <!-- Status Overview -->
        <div class="stats-grid">
            <div class="stat-card primary">
                <div class="stat-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div class="stat-content">
                    <h4>{{ $totalRequirements ?? 15 }}</h4>
                    <p>Total Requirements</p>
                </div>
            </div>
            <div class="stat-card success">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <h4>{{ $compliantOrgs ?? 32 }}</h4>
                    <p>Compliant Organizations</p>
                </div>
            </div>
            <div class="stat-card warning">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <h4>{{ $pendingSubmissions ?? 8 }}</h4>
                    <p>Pending Submissions</p>
                </div>
            </div>
            <div class="stat-card danger">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="stat-content">
                    <h4>{{ $overdueSubmissions ?? 3 }}</h4>
                    <p>Overdue Submissions</p>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="requirements-grid">
            <div class="requirements-main">
                <!-- Filter Tabs -->
                <div class="filter-tabs">
                    <button class="filter-btn active" data-filter="all">
                        <i class="fas fa-th"></i> All Requirements
                    </button>
                    <button class="filter-btn" data-filter="mandatory">
                        <i class="fas fa-exclamation-circle"></i> Mandatory
                    </button>
                    <button class="filter-btn" data-filter="optional">
                        <i class="fas fa-info-circle"></i> Optional
                    </button>
                    <button class="filter-btn" data-filter="seasonal">
                        <i class="fas fa-calendar"></i> Seasonal
                    </button>
                </div>

                <!-- Requirements List -->
                <div class="table-container">
                    <div class="table-header">
                        <h4>Organization Requirements</h4>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Requirement</th>
                                <th>Type</th>
                                <th>Due Date</th>
                                <th>Compliance Rate</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                                <tr data-type="mandatory">
                                    <td>
                                        <div class="org-cell">
                                            <strong>Organization Charter</strong>
                                            <small>Official organization constitution and bylaws</small>
                                        </div>
                                    </td>
                                    <td><span class="status-badge warning">Mandatory</span></td>
                                    <td>Upon Registration</td>
                                    <td>
                                        <div class="compliance-bar">
                                            <div class="compliance-fill success" style="width: 95%">95%</div>
                                        </div>
                                    </td>
                                    <td><span class="status-badge success">Active</span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-icon btn-primary" onclick="viewRequirement(1)" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn-icon btn-secondary" onclick="editRequirement(1)" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn-icon btn-info" onclick="viewSubmissions(1)" title="View Submissions">
                                                <i class="fas fa-file-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr data-type="mandatory">
                                    <td>
                                        <div class="org-cell">
                                            <strong>Monthly Activity Report</strong>
                                            <small>Monthly summary of organization activities</small>
                                        </div>
                                    </td>
                                    <td><span class="status-badge warning">Mandatory</span></td>
                                    <td>Monthly (5th)</td>
                                    <td>
                                        <div class="compliance-bar">
                                            <div class="compliance-fill warning" style="width: 78%">78%</div>
                                        </div>
                                    </td>
                                    <td><span class="status-badge success">Active</span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-icon btn-primary" onclick="viewRequirement(2)" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn-icon btn-secondary" onclick="editRequirement(2)" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn-icon btn-info" onclick="viewSubmissions(2)" title="View Submissions">
                                                <i class="fas fa-file-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr data-type="seasonal">
                                    <td>
                                        <div class="org-cell">
                                            <strong>Semester Planning Document</strong>
                                            <small>Detailed plan for upcoming semester activities</small>
                                        </div>
                                    </td>
                                    <td><span class="status-badge success">Seasonal</span></td>
                                    <td>Start of Semester</td>
                                    <td>
                                        <div class="compliance-bar">
                                            <div class="compliance-fill success" style="width: 92%">92%</div>
                                        </div>
                                    </td>
                                    <td><span class="status-badge success">Active</span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-icon btn-primary" onclick="viewRequirement(3)" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn-icon btn-secondary" onclick="editRequirement(3)" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn-icon btn-info" onclick="viewSubmissions(3)" title="View Submissions">
                                                <i class="fas fa-file-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr data-type="mandatory">
                                    <td>
                                        <div class="org-cell">
                                            <strong>Financial Report</strong>
                                            <small>Quarterly financial statement and budget report</small>
                                        </div>
                                    </td>
                                    <td><span class="status-badge warning">Mandatory</span></td>
                                    <td>Quarterly</td>
                                    <td>
                                        <div class="compliance-bar">
                                            <div class="compliance-fill danger" style="width: 65%">65%</div>
                                        </div>
                                    </td>
                                    <td><span class="status-badge success">Active</span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-icon btn-primary" onclick="viewRequirement(4)" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn-icon btn-secondary" onclick="editRequirement(4)" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn-icon btn-info" onclick="viewSubmissions(4)" title="View Submissions">
                                                <i class="fas fa-file-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr data-type="optional">
                                    <td>
                                        <div class="org-cell">
                                            <strong>Community Service Report</strong>
                                            <small>Documentation of community engagement activities</small>
                                        </div>
                                    </td>
                                    <td><span class="status-badge primary">Optional</span></td>
                                    <td>Semester End</td>
                                    <td>
                                        <div class="compliance-bar">
                                            <div class="compliance-fill primary" style="width: 45%">45%</div>
                                        </div>
                                    </td>
                                    <td><span class="status-badge success">Active</span></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-icon btn-primary" onclick="viewRequirement(5)" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn-icon btn-secondary" onclick="editRequirement(5)" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn-icon btn-info" onclick="viewSubmissions(5)" title="View Submissions">
                                                <i class="fas fa-file-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Sidebar Widgets -->
            <div class="requirements-sidebar">
                <!-- Quick Actions -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <h5><i class="fas fa-bolt"></i> Quick Actions</h5>
                    </div>
                    <div class="sidebar-card-body">
                        <button class="sidebar-btn primary" onclick="bulkNotification()">
                            <i class="fas fa-bell"></i> Send Bulk Reminder
                        </button>
                        <button class="sidebar-btn success" onclick="generateComplianceReport()">
                            <i class="fas fa-chart-bar"></i> Compliance Report
                        </button>
                        <button class="sidebar-btn info" onclick="exportRequirements()">
                            <i class="fas fa-download"></i> Export Requirements
                        </button>
                        <button class="sidebar-btn warning" onclick="checkDeadlines()">
                            <i class="fas fa-clock"></i> Check Deadlines
                        </button>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <h5><i class="fas fa-history"></i> Recent Activity</h5>
                    </div>
                    <div class="sidebar-card-body">
                        <div class="activity-item">
                            <div class="activity-icon success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">Engineering Society submitted monthly report</p>
                                <small class="activity-time">2 hours ago</small>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon warning">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">Computer Club missed financial report deadline</p>
                                <small class="activity-time">1 day ago</small>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon info">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">New requirement template created</p>
                                <small class="activity-time">2 days ago</small>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-icon primary">
                                <i class="fas fa-bell"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-text">Reminder sent to 5 organizations</p>
                                <small class="activity-time">3 days ago</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Deadlines -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <h5><i class="fas fa-calendar-alt"></i> Upcoming Deadlines</h5>
                    </div>
                    <div class="sidebar-card-body">
                        <div class="deadline-item">
                            <div class="deadline-info">
                                <strong>Monthly Reports</strong>
                                <small>Due in 3 days</small>
                            </div>
                            <span class="status-badge warning">8 pending</span>
                        </div>
                        <div class="deadline-item">
                            <div class="deadline-info">
                                <strong>Financial Reports</strong>
                                <small>Due in 1 week</small>
                            </div>
                            <span class="status-badge primary">12 pending</span>
                        </div>
                        <div class="deadline-item">
                            <div class="deadline-info">
                                <strong>Semester Plans</strong>
                                <small>Due in 2 weeks</small>
                            </div>
                            <span class="status-badge secondary">15 pending</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Compliance Chart -->
        <div class="chart-card">
            <div class="chart-header">
                <h4>Compliance Tracking Over Time</h4>
            </div>
            <div class="chart-body">
                <canvas id="complianceChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Create Requirement Modal -->
<div class="modal fade" id="createRequirementModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Requirement</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="createRequirementForm">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="reqTitle">Requirement Title</label>
                                <input type="text" class="form-control" id="reqTitle" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="reqType">Type</label>
                                <select class="form-control" id="reqType" required>
                                    <option value="">Select Type</option>
                                    <option value="mandatory">Mandatory</option>
                                    <option value="optional">Optional</option>
                                    <option value="seasonal">Seasonal</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="reqDescription">Description</label>
                        <textarea class="form-control" id="reqDescription" rows="3" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="reqDueDate">Due Date</label>
                                <input type="date" class="form-control" id="reqDueDate">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="reqFrequency">Frequency</label>
                                <select class="form-control" id="reqFrequency">
                                    <option value="once">One-time</option>
                                    <option value="monthly">Monthly</option>
                                    <option value="quarterly">Quarterly</option>
                                    <option value="semester">Per Semester</option>
                                    <option value="annual">Annual</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="reqInstructions">Instructions</label>
                        <textarea class="form-control" id="reqInstructions" rows="4" placeholder="Detailed instructions for completing this requirement..."></textarea>
                    </div>
                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="reqEmailReminder">
                            <label class="form-check-label" for="reqEmailReminder">
                                Send email reminders before due date
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="createRequirement()">Create Requirement</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Requirements Page Specific Styles */
.requirements-grid {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 20px;
}

.requirements-main {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.requirements-sidebar {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

/* Sidebar Cards */
.sidebar-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    overflow: hidden;
}

.sidebar-card-header {
    padding: 15px 20px;
    border-bottom: 2px solid #f1f3f5;
    background: #f8f9fa;
}

.sidebar-card-header h5 {
    margin: 0;
    color: #333;
    font-size: 1rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.sidebar-card-body {
    padding: 15px 20px;
}

/* Sidebar Buttons */
.sidebar-btn {
    width: 100%;
    padding: 12px 15px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.9rem;
    font-weight: 500;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
}

.sidebar-btn:last-child {
    margin-bottom: 0;
}

.sidebar-btn.primary {
    background: #007bff;
    color: white;
}

.sidebar-btn.primary:hover {
    background: #0056b3;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
}

.sidebar-btn.success {
    background: #28a745;
    color: white;
}

.sidebar-btn.success:hover {
    background: #1e7e34;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
}

.sidebar-btn.info {
    background: #17a2b8;
    color: white;
}

.sidebar-btn.info:hover {
    background: #138496;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(23, 162, 184, 0.3);
}

.sidebar-btn.warning {
    background: #ffc107;
    color: #212529;
}

.sidebar-btn.warning:hover {
    background: #e0a800;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(255, 193, 7, 0.3);
}

/* Activity Feed */
.activity-feed {
    display: flex;
    flex-direction: column;
    gap: 12px;
    max-height: 300px;
    overflow-y: auto;
}

/* Deadline Items */
.deadline-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #f1f3f5;
}

.deadline-item:last-child {
    border-bottom: none;
}

.deadline-info strong {
    display: block;
    color: #333;
    font-size: 0.95rem;
    margin-bottom: 2px;
}

.deadline-info small {
    color: #666;
    font-size: 0.85rem;
}

/* Compliance Bar */
.compliance-bar {
    width: 100%;
    height: 24px;
    background: #f1f3f5;
    border-radius: 12px;
    overflow: hidden;
    position: relative;
}

.compliance-fill {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.75rem;
    font-weight: 600;
    transition: width 0.3s ease;
}

.compliance-fill.success {
    background: linear-gradient(90deg, #28a745, #20c997);
}

.compliance-fill.warning {
    background: linear-gradient(90deg, #ffc107, #fd7e14);
}

.compliance-fill.danger {
    background: linear-gradient(90deg, #dc3545, #c82333);
}

.compliance-fill.primary {
    background: linear-gradient(90deg, #007bff, #0056b3);
}

/* Chart Card */
.chart-card {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.chart-body {
    height: 300px;
    position: relative;
}

/* Responsive */
@media (max-width: 1024px) {
    .requirements-grid {
        grid-template-columns: 1fr;
    }
    
    .requirements-sidebar {
        order: -1;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Compliance tracking chart
    const complianceCtx = document.getElementById('complianceChart').getContext('2d');
    const complianceChart = new Chart(complianceCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Overall Compliance Rate',
                data: [85, 87, 83, 91, 88, 92, 89, 94, 87, 90, 85, 88],
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                tension: 0.1
            }, {
                label: 'Mandatory Requirements',
                data: [92, 94, 89, 96, 93, 97, 94, 98, 92, 95, 91, 93],
                borderColor: '#ffc107',
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                tension: 0.1
            }, {
                label: 'Optional Requirements',
                data: [65, 68, 62, 72, 69, 75, 71, 78, 70, 73, 67, 71],
                borderColor: '#17a2b8',
                backgroundColor: 'rgba(23, 162, 184, 0.1)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            }
        }
    });

    // Filter functionality
    document.querySelectorAll('[data-filter]').forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            const rows = document.querySelectorAll('tbody tr[data-type]');
            
            // Update active button
            document.querySelectorAll('[data-filter]').forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Filter rows
            rows.forEach(row => {
                if (filter === 'all' || row.getAttribute('data-type') === filter) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });

    // Modal and action functions
    function showCreateRequirementModal() {
        $('#createRequirementModal').modal('show');
    }

    function createRequirement() {
        console.log('Creating new requirement...');
        $('#createRequirementModal').modal('hide');
        location.reload();
    }

    function viewRequirement(id) {
        console.log('Viewing requirement:', id);
        // Implementation for viewing requirement details
    }

    function editRequirement(id) {
        console.log('Editing requirement:', id);
        // Implementation for editing requirement
    }

    function viewSubmissions(id) {
        console.log('Viewing submissions for requirement:', id);
        // Implementation for viewing submissions
    }

    function bulkNotification() {
        console.log('Sending bulk notification...');
        alert('Bulk notification sent to all organizations with pending requirements.');
    }

    function generateComplianceReport() {
        console.log('Generating compliance report...');
        alert('Compliance report generated successfully.');
    }

    function exportRequirements() {
        console.log('Exporting requirements...');
        alert('Requirements exported to Excel file.');
    }

    function checkDeadlines() {
        console.log('Checking upcoming deadlines...');
        alert('Deadline check completed. 8 organizations have upcoming deadlines.');
    }
</script>
@endpush
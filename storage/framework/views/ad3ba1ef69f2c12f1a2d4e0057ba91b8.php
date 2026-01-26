<?php
    use Illuminate\Support\Str;
?>
<!-- Finance Reports Partial View - for AJAX loading in dashboards -->
<style>
    .finance-partial-wrapper {
        background: white;
        padding: 0;
    }

    .finance-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px 25px;
        border-radius: 12px 12px 0 0;
        margin-bottom: 20px;
    }

    .finance-header h2 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
    }

    .profit-summary-card {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 20px 25px;
        border-radius: 10px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    }

    .profit-summary-card h4 {
        font-size: 14px;
        margin-bottom: 8px;
        opacity: 0.9;
    }

    .profit-summary-card .amount {
        font-size: 32px;
        font-weight: 700;
        margin: 0;
    }

    .filters-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .filters-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
        align-items: end;
    }

    .filter-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #495057;
        margin-bottom: 5px;
    }

    .filter-group select,
    .filter-group input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 13px;
        background: white;
    }

    .btn-apply-filters {
        padding: 8px 16px;
        background: #667eea;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 500;
    }

    .btn-apply-filters:hover {
        background: #5a6fd6;
    }

    .finance-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .finance-table thead {
        background: #f8f9fa;
    }

    .finance-table th,
    .finance-table td {
        padding: 12px 10px;
        text-align: left;
        border-bottom: 1px solid #dee2e6;
    }

    .finance-table th {
        font-weight: 600;
        color: #495057;
        font-size: 12px;
        text-transform: uppercase;
    }

    .finance-table tbody tr:hover {
        background: #f8f9fa;
    }

    .profit-positive {
        color: #28a745;
        font-weight: 600;
    }

    .profit-negative {
        color: #dc3545;
        font-weight: 600;
    }

    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-draft {
        background: #6c757d;
        color: white;
    }

    .badge-submitted {
        background: #28a745;
        color: white;
    }

    .badge-archived {
        background: #17a2b8;
        color: white;
    }

    .btn-view-report {
        padding: 5px 12px;
        background: #667eea;
        color: white;
        border: none;
        border-radius: 4px;
        font-size: 12px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-view-report:hover {
        background: #5a6fd6;
        color: white;
    }

    .no-reports-msg {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }

    .no-reports-msg i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.3;
    }

    .pagination-area {
        margin-top: 20px;
        display: flex;
        justify-content: center;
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
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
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
    
    .events-list-container {
        margin-bottom: 20px;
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

<div class="finance-partial-wrapper">
    <!-- Create Report Button -->
    <?php if(in_array(strtolower($userRole ?? 'guest'), ['organization', 'organization_full'])): ?>
    <div style="display: flex; justify-content: flex-end; margin-bottom: 20px;">
        <button type="button" onclick="openCreateReportModal()" class="btn btn-success" style="border-radius: 8px; padding: 10px 20px;">
            <i class="fas fa-plus"></i> Create Report
        </button>
    </div>
    <?php endif; ?>

    <!-- Total Profit Summary - Hidden for Director -->
    <?php if(!in_array(strtolower($userRole ?? 'guest'), ['director', 'campus_director'])): ?>
    <div class="profit-summary-card">
        <h4><i class="fas fa-chart-line"></i> Total Profit/Gain</h4>
        <p class="amount">₱<?php echo e(number_format($totalProfit ?? 0, 2)); ?></p>
    </div>
    <?php endif; ?>

    <!-- Filters -->
    <div class="filters-section">
        <div class="filters-grid">
            <div class="filter-group">
                <label>Status</label>
                <select name="status" id="financeStatusFilter" onchange="applyFinanceFilters()">
                    <option value="">All Status</option>
                    <option value="DRAFT" <?php echo e(request('status') == 'DRAFT' ? 'selected' : ''); ?>>Draft</option>
                    <option value="SUBMITTED" <?php echo e(request('status') == 'SUBMITTED' ? 'selected' : ''); ?>>Submitted</option>
                    <option value="ARCHIVED" <?php echo e(request('status') == 'ARCHIVED' ? 'selected' : ''); ?>>Archived</option>
                </select>
            </div>

            <?php if(in_array(strtolower($userRole ?? 'guest'), ['director', 'campus_director', 'sas', 'sas_admin', 'admin'])): ?>
            <div class="filter-group">
                <label>College</label>
                <select name="college" id="financeCollegeFilter" onchange="applyFinanceFilters()">
                    <option value="">All Colleges</option>
                    <?php $__currentLoopData = $colleges ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $college): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($college); ?>" <?php echo e(request('college') == $college ? 'selected' : ''); ?>>
                            <?php echo e($college); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <?php endif; ?>

            <div class="filter-group">
                <label>Date From</label>
                <input type="date" name="date_from" id="financeDateFrom" value="<?php echo e(request('date_from')); ?>" onchange="applyFinanceFilters()">
            </div>

            <div class="filter-group">
                <label>Date To</label>
                <input type="date" name="date_to" id="financeDateTo" value="<?php echo e(request('date_to')); ?>" onchange="applyFinanceFilters()">
            </div>

            <div class="filter-group">
                <label>Sort By</label>
                <select name="sort" id="financeSortFilter" onchange="applyFinanceFilters()">
                    <option value="newest" <?php echo e(request('sort') == 'newest' ? 'selected' : ''); ?>>Newest First</option>
                    <option value="oldest" <?php echo e(request('sort') == 'oldest' ? 'selected' : ''); ?>>Oldest First</option>
                    <option value="highest_profit" <?php echo e(request('sort') == 'highest_profit' ? 'selected' : ''); ?>>Highest Profit</option>
                    <option value="lowest_profit" <?php echo e(request('sort') == 'lowest_profit' ? 'selected' : ''); ?>>Lowest Profit</option>
                </select>
            </div>

            <div class="filter-group">
                <label>&nbsp;</label>
                <button type="button" onclick="applyFinanceFilters()" class="btn-apply-filters">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Reports Table -->
    <?php if(isset($reports) && $reports->count() > 0): ?>
    <div style="overflow-x: auto;">
        <table class="finance-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Event</th>
                    <?php if(!in_array(strtolower($userRole ?? 'guest'), ['organization', 'organization_full', 'organization_limited'])): ?>
                    <th>Organization</th>
                    <?php endif; ?>
                    <?php if(in_array(strtolower($userRole ?? 'guest'), ['director', 'campus_director'])): ?>
                    <th>College</th>
                    <?php endif; ?>
                    <th>Event Date</th>
                    <th>Income</th>
                    <th>Expenses</th>
                    <th>Net Profit</th>
                    <th>Status</th>
                    <?php if(in_array(strtolower($userRole ?? 'guest'), ['director', 'campus_director', 'sas', 'sas_admin', 'admin'])): ?>
                    <th>Submitted</th>
                    <th>Document</th>
                    <?php endif; ?>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><strong><?php echo e($report->finance_id); ?></strong></td>
                    <td title="<?php echo e($report->event_name); ?>"><?php echo e(Str::limit($report->event_name, 30)); ?></td>
                    <?php if(!in_array(strtolower($userRole ?? 'guest'), ['organization', 'organization_full', 'organization_limited'])): ?>
                    <td title="<?php echo e($report->orgs_name); ?>"><?php echo e(Str::limit($report->orgs_name, 25)); ?></td>
                    <?php endif; ?>
                    <?php if(in_array(strtolower($userRole ?? 'guest'), ['director', 'campus_director'])): ?>
                    <td><?php echo e($report->orgs_college ?? 'N/A'); ?></td>
                    <?php endif; ?>
                    <td><?php echo e(\Carbon\Carbon::parse($report->ev_end_date)->format('M d, Y')); ?></td>
                    <td>₱<?php echo e(number_format($report->total_income, 2)); ?></td>
                    <td>₱<?php echo e(number_format($report->total_expenses, 2)); ?></td>
                    <td>
                        <?php
                            $netAmount = $report->net_amount;
                            $class = $netAmount > 0 ? 'profit-positive' : ($netAmount < 0 ? 'profit-negative' : '');
                        ?>
                        <span class="<?php echo e($class); ?>">₱<?php echo e(number_format($netAmount, 2)); ?></span>
                    </td>
                    <td>
                        <?php
                            $badgeClass = match($report->fin_status) {
                                'DRAFT' => 'badge-draft',
                                'SUBMITTED' => 'badge-submitted',
                                'ARCHIVED' => 'badge-archived',
                                default => 'badge-draft'
                            };
                        ?>
                        <span class="badge <?php echo e($badgeClass); ?>"><?php echo e(ucfirst(strtolower($report->fin_status))); ?></span>
                    </td>
                    <?php if(in_array(strtolower($userRole ?? 'guest'), ['director', 'campus_director', 'sas', 'sas_admin', 'admin'])): ?>
                    <td>
                        <?php if($report->submitted_at): ?>
                            <?php echo e(\Carbon\Carbon::parse($report->submitted_at)->format('M d, Y')); ?>

                        <?php else: ?>
                            <span style="color: #6c757d;">Not submitted</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($report->supporting_document): ?>
                            <a href="<?php echo e(route('finance.reports.download', [$report->finance_id, 'supporting'])); ?>" target="_blank" class="btn-view-report" style="background: #0d6efd; font-size: 11px; padding: 4px 8px;">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <a href="<?php echo e(route('finance.reports.download', [$report->finance_id, 'supporting'])); ?>?download=1" class="btn-view-report" style="background: #28a745; font-size: 11px; padding: 4px 8px; margin-left: 6px;">
                                <i class="fas fa-download"></i> Download
                            </a>
                        <?php else: ?>
                            <span style="color: #6c757d; font-size: 11px;">No file</span>
                        <?php endif; ?>
                    </td>
                    <?php endif; ?>
                    <td>
                        <button onclick="viewFinanceReport(<?php echo e($report->finance_id); ?>)" class="btn-view-report">
                            <i class="fas fa-eye"></i> View
                        </button>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <?php if($reports->hasPages()): ?>
    <div class="pagination-area">
        <?php echo e($reports->links()); ?>

    </div>
    <?php endif; ?>
    <?php else: ?>
    <div class="no-reports-msg">
        <i class="fas fa-file-invoice-dollar"></i>
        <h4>No Finance Reports Found</h4>
        <p>There are no finance reports to display.</p>
        <?php if(in_array(strtolower($userRole ?? 'guest'), ['organization', 'organization_full'])): ?>
        <button type="button" onclick="openCreateReportModal()" class="btn btn-primary mt-3">
            <i class="fas fa-plus"></i> Create Your First Report
        </button>
        <?php endif; ?>
    </div>
    <?php endif; ?>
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

<script>
    let selectedEventId = null;
    
    function openCreateReportModal() {
        const modal = document.getElementById('createReportModalOverlay');
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
        
        // Load events
        loadCompletedEvents();
    }
    
    function closeCreateReportModal() {
        const modal = document.getElementById('createReportModalOverlay');
        modal.classList.remove('active');
        document.body.style.overflow = '';
        
        // Reset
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
                
                // Populate events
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
        // Remove selected class from all items
        document.querySelectorAll('.event-radio-item').forEach(item => {
            item.classList.remove('selected');
        });
        
        // Add selected class to clicked item
        element.classList.add('selected');
        
        // Set selected event
        selectedEventId = eventId;
        
        // Enable create button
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
                        // Reload the finance reports section
                        if (typeof loadFinanceReports === 'function') {
                            loadFinanceReports();
                        } else {
                            window.location.reload();
                        }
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
    
    // Apply finance filters with AJAX
    function applyFinanceFilters() {
        const container = document.querySelector('.finance-partial-wrapper').parentElement;
        if (!container) {
            console.error('Finance container not found');
            return;
        }
        
        // Get filter values
        const status = document.getElementById('financeStatusFilter')?.value || '';
        const college = document.getElementById('financeCollegeFilter')?.value || '';
        const dateFrom = document.getElementById('financeDateFrom')?.value || '';
        const dateTo = document.getElementById('financeDateTo')?.value || '';
        const sort = document.getElementById('financeSortFilter')?.value || 'newest';
        
        // Build query string
        const params = new URLSearchParams();
        if (status) params.append('status', status);
        if (college) params.append('college', college);
        if (dateFrom) params.append('date_from', dateFrom);
        if (dateTo) params.append('date_to', dateTo);
        if (sort) params.append('sort', sort);
        
        // Show loading
        container.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Loading finance reports...</p></div>';
        
        // Fetch filtered data
        fetch('/finance/reports/partial?' + params.toString())
            .then(response => response.text())
            .then(html => {
                container.innerHTML = html;
            })
            .catch(error => {
                console.error('Error loading finance reports:', error);
                container.innerHTML = '<div class="alert alert-danger" style="margin: 20px;">Error loading finance reports. Please try again.</div>';
            });
    }
    
    // View finance report details in modal
    function viewFinanceReport(reportId) {
        // Try to use existing modal if available
        if (typeof openViewFinanceReportModal === 'function') {
            openViewFinanceReportModal(reportId);
            return;
        }
        
        // Fetch report details
        fetch(`/finance/reports/${reportId}?format=json`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const report = data.report;
                    
                    // Build modal content
                    let modalContent = `
                        <div style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); z-index: 10000; display: flex; align-items: center; justify-content: center;" onclick="if(event.target === this) this.remove();">
                            <div style="background: white; border-radius: 12px; width: 90%; max-width: 700px; max-height: 85vh; overflow: hidden; box-shadow: 0 25px 50px rgba(0,0,0,0.3);">
                                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px 25px; display: flex; justify-content: space-between; align-items: center;">
                                    <h3 style="margin: 0; font-size: 1.3rem;"><i class="fas fa-file-invoice-dollar"></i> Finance Report #${report.finance_id}</h3>
                                    <button onclick="this.closest('div[style*=\"position: fixed\"]').remove()" style="background: rgba(255,255,255,0.2); border: none; color: white; width: 36px; height: 36px; border-radius: 50%; cursor: pointer; font-size: 18px;">×</button>
                                </div>
                                <div style="padding: 25px; max-height: 60vh; overflow-y: auto;">
                                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 20px;">
                                        <div>
                                            <label style="font-size: 12px; color: #6c757d;">Event Name</label>
                                            <p style="margin: 0; font-weight: 600;">${report.event_name}</p>
                                        </div>
                                        <div>
                                            <label style="font-size: 12px; color: #6c757d;">Organization</label>
                                            <p style="margin: 0; font-weight: 600;">${report.organization_name}</p>
                                        </div>
                                        <div>
                                            <label style="font-size: 12px; color: #6c757d;">Event Date</label>
                                            <p style="margin: 0;">${report.event_date}</p>
                                        </div>
                                        <div>
                                            <label style="font-size: 12px; color: #6c757d;">Status</label>
                                            <p style="margin: 0;"><span class="badge badge-${report.status.toLowerCase()}">${report.status}</span></p>
                                        </div>
                                    </div>
                                    
                                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; text-align: center;">
                                            <div>
                                                <label style="font-size: 12px; color: #6c757d;">Total Income</label>
                                                <p style="margin: 0; font-size: 1.2rem; font-weight: 700; color: #28a745;">₱${parseFloat(report.total_income).toLocaleString('en-US', {minimumFractionDigits: 2})}</p>
                                            </div>
                                            <div>
                                                <label style="font-size: 12px; color: #6c757d;">Total Expenses</label>
                                                <p style="margin: 0; font-size: 1.2rem; font-weight: 700; color: #dc3545;">₱${parseFloat(report.total_expenses).toLocaleString('en-US', {minimumFractionDigits: 2})}</p>
                                            </div>
                                            <div>
                                                <label style="font-size: 12px; color: #6c757d;">Net Amount</label>
                                                <p style="margin: 0; font-size: 1.2rem; font-weight: 700; color: ${parseFloat(report.net_amount) >= 0 ? '#28a745' : '#dc3545'};">₱${parseFloat(report.net_amount).toLocaleString('en-US', {minimumFractionDigits: 2})}</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    ${report.remarks ? `
                                    <div style="margin-bottom: 20px;">
                                        <label style="font-size: 12px; color: #6c757d;">Remarks/Notes</label>
                                        <p style="margin: 0; background: #fff3cd; padding: 10px; border-radius: 6px;">${report.remarks}</p>
                                    </div>
                                    ` : ''}
                                    
                                    ${report.expenses && report.expenses.length > 0 ? `
                                    <div style="margin-bottom: 20px;">
                                        <h5 style="margin: 0 0 10px 0; color: #dc3545;"><i class="fas fa-minus-circle"></i> Expenses</h5>
                                        <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                                            <thead style="background: #f8f9fa;">
                                                <tr>
                                                    <th style="padding: 8px; text-align: left; border-bottom: 1px solid #dee2e6;">Description</th>
                                                    <th style="padding: 8px; text-align: right; border-bottom: 1px solid #dee2e6;">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                ${report.expenses.map(exp => `
                                                    <tr>
                                                        <td style="padding: 8px; border-bottom: 1px solid #eee;">${exp.description}</td>
                                                        <td style="padding: 8px; text-align: right; border-bottom: 1px solid #eee;">₱${parseFloat(exp.amount).toLocaleString('en-US', {minimumFractionDigits: 2})}</td>
                                                    </tr>
                                                `).join('')}
                                            </tbody>
                                        </table>
                                    </div>
                                    ` : ''}
                                    
                                    ${report.income && report.income.length > 0 ? `
                                    <div>
                                        <h5 style="margin: 0 0 10px 0; color: #28a745;"><i class="fas fa-plus-circle"></i> Income</h5>
                                        <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                                            <thead style="background: #f8f9fa;">
                                                <tr>
                                                    <th style="padding: 8px; text-align: left; border-bottom: 1px solid #dee2e6;">Description</th>
                                                    <th style="padding: 8px; text-align: right; border-bottom: 1px solid #dee2e6;">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                ${report.income.map(inc => `
                                                    <tr>
                                                        <td style="padding: 8px; border-bottom: 1px solid #eee;">${inc.description}</td>
                                                        <td style="padding: 8px; text-align: right; border-bottom: 1px solid #eee;">₱${parseFloat(inc.amount).toLocaleString('en-US', {minimumFractionDigits: 2})}</td>
                                                    </tr>
                                                `).join('')}
                                            </tbody>
                                        </table>
                                    </div>
                                    ` : ''}
                                </div>
                                <div style="padding: 15px 25px; background: #f8f9fa; border-top: 1px solid #e9ecef; text-align: right;">
                                    <button onclick="this.closest('div[style*=\"position: fixed\"]').remove()" style="padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 8px; cursor: pointer;">Close</button>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    // Add modal to body
                    document.body.insertAdjacentHTML('beforeend', modalContent);
                } else {
                    throw new Error(data.message || 'Report not found');
                }
            })
            .catch(error => {
                console.error('Error loading report:', error);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load finance report details.',
                        confirmButtonColor: '#667eea'
                    });
                } else {
                    alert('Failed to load finance report details.');
                }
            });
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
<?php /**PATH C:\xampp\htdocs\orgsync_system\resources\views/finance/reports/partial.blade.php ENDPATH**/ ?>
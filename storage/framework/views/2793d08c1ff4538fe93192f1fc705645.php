<style>
    .event-detail-section {
        margin-bottom: 25px;
    }
    
    .event-detail-section h4 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #007bff;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #e9ecef;
    }
    
    .event-info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .event-info-item {
        display: flex;
        flex-direction: column;
    }
    
    .event-info-label {
        font-size: 12px;
        font-weight: 600;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }
    
    .event-info-value {
        font-size: 14px;
        color: #212529;
        font-weight: 500;
    }
    
    .event-description {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 6px;
        border-left: 4px solid #007bff;
        margin-bottom: 20px;
    }
    
    .qr-code-section {
        text-align: center;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 8px;
        margin-bottom: 25px;
    }
    
    .qr-code-section svg {
        width: 100% !important;
        height: 100% !important;
        max-width: 250px;
        max-height: 250px;
        margin: 0 auto;
        display: block;
    }
    
    .qr-code-wrapper svg {
        width: 100% !important;
        height: 100% !important;
    }
    
    .qr-link {
        font-size: 12px;
        color: #007bff;
        word-break: break-all;
        margin-top: 10px;
        display: block;
    }
    
    .attendance-feedback-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }
    
    .stat-box {
        background: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 15px;
        text-align: center;
    }
    
    .stat-box h5 {
        font-size: 14px;
        color: #6c757d;
        margin-bottom: 10px;
        font-weight: 600;
    }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #007bff;
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 12px;
        color: #6c757d;
    }
    
    .finance-section {
        background: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 20px;
        margin-top: 20px;
    }
    
    .finance-status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        margin-left: 10px;
    }
    
    .finance-status-badge.draft {
        background: #ffc107;
        color: #856404;
    }
    
    .finance-status-badge.submitted {
        background: #17a2b8;
        color: #fff;
    }
    
    .finance-status-badge.archived {
        background: #6c757d;
        color: #fff;
    }
    
    .finance-table {
        width: 100%;
        margin-top: 15px;
        border-collapse: collapse;
    }
    
    .finance-table th {
        background: #f8f9fa;
        padding: 12px;
        text-align: left;
        font-size: 13px;
        font-weight: 600;
        color: #495057;
        border-bottom: 2px solid #dee2e6;
    }
    
    .finance-table td {
        padding: 12px;
        border-bottom: 1px solid #dee2e6;
        font-size: 14px;
        color: #212529;
    }
    
    .finance-table tr:last-child td {
        border-bottom: none;
    }
    
    .finance-table .text-right {
        text-align: right;
    }
    
    .receipt-link {
        color: #007bff;
        text-decoration: none;
        font-size: 12px;
    }
    
    .receipt-link:hover {
        text-decoration: underline;
    }
    
    .finance-totals {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 2px solid #dee2e6;
    }
    
    .finance-total-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        font-size: 16px;
    }
    
    .finance-total-row.grand-total {
        font-weight: 700;
        font-size: 18px;
        color: #007bff;
        padding-top: 15px;
        border-top: 2px solid #007bff;
    }
    
    .no-finance-message {
        text-align: center;
        padding: 40px 20px;
        color: #6c757d;
    }
    
    .no-finance-message i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.5;
    }
    
    @media (max-width: 768px) {
        .event-info-grid,
        .attendance-feedback-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="event-detail-container">
    <?php if(isset($event)): ?>
    <!-- Event Details Section -->
    <div class="event-detail-section">
        <h4><i class="fas fa-info-circle"></i> Event Information</h4>
        
        <div class="event-info-grid">
            <div class="event-info-item">
                <span class="event-info-label">Event Name</span>
                <span class="event-info-value"><?php echo e($event->event_name); ?></span>
            </div>
            
            <div class="event-info-item">
                <span class="event-info-label">Status</span>
                <span class="event-info-value">
                    <span class="status-badge <?php echo e(strtolower($event->event_status)); ?>">
                        <?php echo e($event->event_status); ?>

                    </span>
                </span>
            </div>
            
            <div class="event-info-item">
                <span class="event-info-label">Organization</span>
                <span class="event-info-value"><?php echo e($event->organization_name); ?></span>
            </div>
            
            <div class="event-info-item">
                <span class="event-info-label">College</span>
                <span class="event-info-value"><?php echo e($event->organization_college); ?></span>
            </div>
            
            <div class="event-info-item">
                <span class="event-info-label">Start Date</span>
                <span class="event-info-value"><?php echo e($event->start_date->format('F d, Y h:i A')); ?></span>
            </div>
            
            <div class="event-info-item">
                <span class="event-info-label">End Date</span>
                <span class="event-info-value"><?php echo e($event->end_date->format('F d, Y h:i A')); ?></span>
            </div>
            
            <div class="event-info-item">
                <span class="event-info-label">Location</span>
                <span class="event-info-value"><?php echo e($event->location); ?></span>
            </div>
            
            <div class="event-info-item">
                <span class="event-info-label">IGP Event</span>
                <span class="event-info-value"><?php echo e($event->is_igp_event ? 'Yes' : 'No'); ?></span>
            </div>
        </div>
        
        <?php if($event->selected_sdgs && count($event->selected_sdgs) > 0): ?>
        <div class="event-info-item" style="margin-top: 10px;">
            <span class="event-info-label">Sustainable Development Goals</span>
            <span class="event-info-value">
                SDG<?php echo e(implode(', SDG', $event->selected_sdgs)); ?>

            </span>
        </div>
        <?php endif; ?>
        
        <?php if($event->description): ?>
        <div style="margin-top: 15px;">
            <span class="event-info-label">Description</span>
            <div class="event-description">
                <?php echo e($event->description); ?>

            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Documents & Approval Section (for pending events) -->
    <?php if(isset($event->sas_status) && $event->sas_status === 'pending'): ?>
    <div class="event-detail-section">
        <h4><i class="fas fa-file-alt"></i> Documents & Approval</h4>
        
        <div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <strong><i class="fas fa-info-circle"></i> Pending SAS Approval</strong>
            <p style="margin: 5px 0 0 0; font-size: 14px;">This event requires your review and approval. Please review the submitted documents below.</p>
        </div>
        
        <div style="background: #ffffff; border: 1px solid #dee2e6; border-radius: 8px; padding: 20px;">
            <h5 style="margin-bottom: 15px; color: #495057;">Submitted Documents:</h5>
            
            <?php
                $documents = [];
                if (!empty($event->letter_of_intent)) $documents['Letter of Intent'] = $event->letter_of_intent;
                if (!empty($event->letter_for_venue)) $documents['Letter for Venue'] = $event->letter_for_venue;
                if (!empty($event->letter_for_participation)) $documents['Letter for Participation'] = $event->letter_for_participation;
                if (!empty($event->outside_event_form)) $documents['Outside Event Form'] = $event->outside_event_form;
                if (!empty($event->recommending_approval)) $documents['Recommending Approval'] = $event->recommending_approval;
            ?>
            
            <?php if(count($documents) > 0): ?>
                <div style="display: grid; gap: 10px; margin-bottom: 20px;">
                    <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $docName => $docPath): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: #f8f9fa; border-radius: 6px; border: 1px solid #dee2e6;">
                            <span style="font-weight: 500;"><i class="fas fa-file-pdf text-danger"></i> <?php echo e($docName); ?></span>
                            <a href="<?php echo e(asset('storage/' . $docPath)); ?>" target="_blank" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> View Document
                            </a>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                
                <div style="padding-top: 20px; border-top: 2px solid #dee2e6; text-align: center;">
                    <a href="<?php echo e(url('/sas/events-hub/' . $event->event_id . '/approve')); ?>" class="btn btn-success btn-lg">
                        <i class="fas fa-check-circle"></i> Review & Approve Event
                    </a>
                    <button type="button" class="btn btn-danger btn-lg" onclick="if(confirm('Are you sure you want to reject this event?')) { window.location.href='<?php echo e(url('/sas/events-hub/' . $event->event_id . '/reject')); ?>'; }">
                        <i class="fas fa-times-circle"></i> Reject Event
                    </button>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> No documents have been uploaded for this event.
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php elseif(isset($event->sas_status) && $event->sas_status === 'approved'): ?>
    <div class="event-detail-section">
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <strong>Approved by SAS</strong>
            <p style="margin: 5px 0 0 0;">This event has been approved and is now in the approval workflow.</p>
        </div>
    </div>
    <?php elseif(isset($event->sas_status) && $event->sas_status === 'rejected'): ?>
    <div class="event-detail-section">
        <div class="alert alert-danger">
            <i class="fas fa-times-circle"></i> <strong>Rejected by SAS</strong>
            <p style="margin: 5px 0 0 0;">This event has been rejected.</p>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- QR Code Section -->
    <div class="event-detail-section">
        <h4><i class="fas fa-qrcode"></i> QR Code</h4>
        <div class="qr-code-section">
            <p><strong>Scan to access Attendance & Feedback Form</strong></p>
            <div class="qr-code-wrapper" style="width: 250px; height: 250px; margin: 15px auto; display: flex; justify-content: center; align-items: center;">
                <?php if(str_starts_with($qrCode, '<svg') || str_starts_with($qrCode, '<?xml')): ?>
                    <div style="width: 100%; height: 100%;"><?php echo $qrCode; ?></div>
                <?php elseif(str_starts_with($qrCode, 'data:')): ?>
                    <img src="<?php echo e($qrCode); ?>" alt="QR Code" style="width: 100%; height: 100%; object-fit: contain;">
                <?php else: ?>
                    <img src="data:image/svg+xml;base64,<?php echo e(base64_encode($qrCode)); ?>" alt="QR Code" style="width: 100%; height: 100%; object-fit: contain;">
                <?php endif; ?>
            </div>
            <a href="<?php echo e($attendanceUrl); ?>" target="_blank" class="qr-link">
                <?php echo e($attendanceUrl); ?>

            </a>
        </div>
    </div>
    
    <!-- Attendance & Feedback Stats -->
    <div class="event-detail-section">
        <h4><i class="fas fa-chart-bar"></i> Attendance & Feedback</h4>
        <div class="attendance-feedback-grid">
            <div class="stat-box">
                <h5>Members</h5>
                <div class="stat-value"><?php echo e($attendanceData['members']); ?></div>
                <div class="stat-label">Attended</div>
            </div>
            
            <div class="stat-box">
                <h5>Non-Members</h5>
                <div class="stat-value"><?php echo e($attendanceData['non_members']); ?></div>
                <div class="stat-label">Attended</div>
            </div>
            
            <div class="stat-box">
                <h5>Average Review</h5>
                <div class="stat-value"><?php echo e(number_format($feedbackData['average_rating'], 2)); ?></div>
                <div class="stat-label">Out of 5.0</div>
            </div>
            
            <div class="stat-box">
                <h5>Total Responses</h5>
                <div class="stat-value"><?php echo e($feedbackData['total_responses']); ?></div>
                <div class="stat-label">Feedback Received</div>
            </div>
        </div>
    </div>
    
    <!-- Finance Report Section -->
    <div class="event-detail-section">
        <h4>
            <i class="fas fa-file-invoice-dollar"></i> Finance Report
            <?php if($financeReport): ?>
                <span class="finance-status-badge <?php echo e(strtolower($financeReport->fin_status)); ?>">
                    <?php echo e($financeReport->fin_status); ?>

                </span>
            <?php endif; ?>
        </h4>
        
        <?php if($financeReport): ?>
            <div class="finance-section">
                <!-- Expenses Section -->
                <?php if($expenses->count() > 0): ?>
                <div style="margin-bottom: 30px;">
                    <h5 style="color: #dc3545; margin-bottom: 15px;">
                        <i class="fas fa-minus-circle"></i> Expenses
                    </h5>
                    <table class="finance-table">
                        <thead>
                            <tr>
                                <th>Particulars</th>
                                <th>OR Number</th>
                                <th>OR Date</th>
                                <th class="text-right">Amount</th>
                                <th>Receipt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($expense->particulars); ?></td>
                                <td><?php echo e($expense->or_number ?? 'N/A'); ?></td>
                                <td><?php echo e($expense->or_date ? \Carbon\Carbon::parse($expense->or_date)->format('Y-m-d') : 'N/A'); ?></td>
                                <td class="text-right">₱<?php echo e(number_format($expense->amount, 2)); ?></td>
                                <td>
                                    <?php if($expense->receipt_path): ?>
                                        <a href="<?php echo e(asset('storage/' . $expense->receipt_path)); ?>" target="_blank" class="receipt-link">
                                            <i class="fas fa-file-image"></i> View Receipt
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #6c757d;">No receipt</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
                
                <!-- Income Section -->
                <?php if($income->count() > 0): ?>
                <div style="margin-bottom: 30px;">
                    <h5 style="color: #28a745; margin-bottom: 15px;">
                        <i class="fas fa-plus-circle"></i> Income / Funds Raised
                    </h5>
                    <table class="finance-table">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th class="text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $income; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($item->particulars); ?></td>
                                <td class="text-right">₱<?php echo e(number_format($item->amount, 2)); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
                
                <!-- Totals Section -->
                <div class="finance-totals">
                    <div class="finance-total-row">
                        <span>Total Expenses:</span>
                        <span style="color: #dc3545; font-weight: 600;">
                            ₱<?php echo e(number_format($financeReport->total_expenses, 2)); ?>

                        </span>
                    </div>
                    <div class="finance-total-row">
                        <span>Total Income:</span>
                        <span style="color: #28a745; font-weight: 600;">
                            ₱<?php echo e(number_format($financeReport->total_income, 2)); ?>

                        </span>
                    </div>
                    <div class="finance-total-row grand-total">
                        <span>Net Amount:</span>
                        <span>
                            ₱<?php echo e(number_format($financeReport->net_amount, 2)); ?>

                        </span>
                    </div>
                </div>
                
                <?php if($financeReport->fin_remarks): ?>
                <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 6px;">
                    <strong style="color: #6c757d; font-size: 12px; text-transform: uppercase;">Remarks:</strong>
                    <p style="margin: 8px 0 0; color: #212529;"><?php echo e($financeReport->fin_remarks); ?></p>
                </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="no-finance-message">
                <i class="fas fa-file-invoice"></i>
                <h5>No Finance Report Available</h5>
                <p>Finance report has not been created for this event yet.</p>
            </div>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i> Event data not available.
    </div>
    <?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\orgsync_system\resources\views/sas/events-hub/show.blade.php ENDPATH**/ ?>
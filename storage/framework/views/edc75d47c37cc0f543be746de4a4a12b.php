

<?php $__env->startSection('title', 'Organization Performance Analytics'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid" style="padding: 0;">
    <div class="row" style="margin: 0;">
        <div class="col-12" style="padding: 0;">
            <div style="background: white; border-radius: 8px; padding: 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <h2 class="mb-3" style="font-size: 22px; font-weight: 600; color: #333; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px;">
                    <i class="fas fa-chart-line"></i> Organization Performance Analytics
                </h2>
                
                <!-- Role-based Context Message -->
                <?php
                    $roleMessage = '';
                    $roleIcon = '';
                    $roleClass = 'info';
                    $role = strtolower($userRole ?? 'sas');
                    
                    if (in_array($role, ['director', 'campus_director', 'sas', 'sas_admin'])) {
                        $roleMessage = 'Viewing analytics for all organizations';
                        $roleIcon = 'fa-globe';
                        $roleClass = 'primary';
                    } elseif (in_array($role, ['dean', 'college_dean'])) {
                        $roleMessage = 'Viewing analytics for your college organizations';
                        $roleIcon = 'fa-building';
                        $roleClass = 'info';
                    } elseif (in_array($role, ['adviser'])) {
                        $roleMessage = 'Viewing analytics for organizations you advise';
                        $roleIcon = 'fa-user-tie';
                        $roleClass = 'warning';
                    } elseif (in_array($role, ['organization', 'organization_full', 'organization_limited'])) {
                        $roleMessage = 'Viewing analytics for your organization';
                        $roleIcon = 'fa-users';
                        $roleClass = 'success';
                    }
                ?>
                
                <?php if($roleMessage): ?>
                <div class="alert alert-<?php echo e($roleClass); ?> mb-4" style="border-radius: 6px; border-left: 4px solid;">
                    <i class="fas <?php echo e($roleIcon); ?>"></i> <strong><?php echo e($roleMessage); ?></strong>
                    <small class="d-block mt-1">Showing <?php echo e(count($organizations)); ?> organization(s)</small>
                </div>
                <?php endif; ?>
            
                <!-- Filters -->
                <div class="mb-4" style="background: #f8f9fa; border-radius: 6px; padding: 20px;">
                    <form method="GET" action="<?php echo e(route('analytics.dashboard')); ?>" class="row g-3" id="analyticsFilterForm">
                        <div class="col-md-2">
                            <label for="school_year" class="form-label" style="font-weight: 500; font-size: 14px; color: #555;">School Year</label>
                            <select name="school_year" id="school_year" class="form-select">
                                <?php $__currentLoopData = $schoolYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($year); ?>" <?php echo e($schoolYear == $year ? 'selected' : ''); ?>>
                                        <?php echo e($year); ?>-<?php echo e($year + 1); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="semester" class="form-label" style="font-weight: 500; font-size: 14px; color: #555;">Semester</label>
                            <select name="semester" id="semester" class="form-select">
                                <option value="1" <?php echo e($semester == '1' ? 'selected' : ''); ?>>1st Semester (Aug-Dec)</option>
                                <option value="2" <?php echo e($semester == '2' ? 'selected' : ''); ?>>2nd Semester (Jan-May)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="orgFilter" class="form-label" style="font-weight: 500; font-size: 14px; color: #555;">
                                <i class="fas fa-building"></i> Filter by Organization
                            </label>
                            <select id="orgFilter" class="form-select" style="height: 38px;">
                                <option value="">All Organizations</option>
                                <?php $__currentLoopData = $eventPerformance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($perf->orgs_id); ?>"><?php echo e($perf->orgs_name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="orgSearch" class="form-label" style="font-weight: 500; font-size: 14px; color: #555;">
                                <i class="fas fa-search"></i> Search
                            </label>
                            <input type="text" 
                                   id="orgSearch" 
                                   class="form-control" 
                                   placeholder="Type to search..." 
                                   style="height: 38px;">
                        </div>
                        <div class="col-md-3 d-flex align-items-end justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary" style="height: 38px;">
                                <i class="fas fa-filter"></i> Apply
                            </button>
                            <a href="<?php echo e(route('analytics.export', ['format' => 'pdf', 'semester' => $semester, 'school_year' => $schoolYear])); ?>" 
                               class="btn btn-danger" style="height: 38px;" title="Export PDF">
                                <i class="fas fa-file-pdf"></i>
                            </a>
                            <a href="<?php echo e(route('analytics.export', ['format' => 'csv', 'semester' => $semester, 'school_year' => $schoolYear])); ?>" 
                               class="btn btn-success" style="height: 38px;" title="Export CSV">
                                <i class="fas fa-file-csv"></i>
                            </a>
                        </div>
                    </form>
                </div>
                
                <!-- Organization Focus Panel (shown when org is selected) -->
                <div id="orgFocusPanel" class="mb-4" style="display: none; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; padding: 20px; color: white;">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 id="focusOrgName" style="margin: 0 0 5px 0; font-weight: 600;"><i class="fas fa-chart-pie"></i> Organization Focus Mode</h4>
                            <p id="focusOrgDesc" style="margin: 0; opacity: 0.9; font-size: 14px;">Showing detailed metrics for selected organization</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <button id="clearOrgFocus" class="btn btn-light btn-sm">
                                <i class="fas fa-times"></i> Clear Focus
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="row mb-4 g-3">
                    <div class="col-md-3">
                        <div class="card text-white bg-primary" style="border: none; border-radius: 8px;">
                            <div class="card-body" style="padding: 20px;">
                                <h5 class="card-title" style="font-size: 14px; margin-bottom: 10px; opacity: 0.9;">Total Organizations</h5>
                                <h2 style="font-size: 32px; margin: 0; font-weight: 600;"><?php echo e(count($organizations)); ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-success" style="border: none; border-radius: 8px;">
                            <div class="card-body" style="padding: 20px;">
                                <h5 class="card-title" style="font-size: 14px; margin-bottom: 10px; opacity: 0.9;">Total Events</h5>
                                <h2 style="font-size: 32px; margin: 0; font-weight: 600;"><?php echo e($eventPerformance->sum('total_events')); ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-info" style="border: none; border-radius: 8px;">
                            <div class="card-body" style="padding: 20px;">
                                <h5 class="card-title" style="font-size: 14px; margin-bottom: 10px; opacity: 0.9;">Total Attendees</h5>
                                <h2 style="font-size: 32px; margin: 0; font-weight: 600;"><?php echo e(number_format($eventPerformance->sum('total_attendees'))); ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-warning" style="border: none; border-radius: 8px;">
                            <div class="card-body" style="padding: 20px;">
                                <h5 class="card-title" style="font-size: 14px; margin-bottom: 10px; opacity: 0.9;">Avg Event Rating</h5>
                                <h2 style="font-size: 32px; margin: 0; font-weight: 600;"><?php echo e($eventPerformance->count() > 0 ? number_format($eventPerformance->avg('avg_rating'), 2) : '0.00'); ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- SDG Breakdown Table -->
            <?php if(count($sdgData) > 0): ?>
            <div class="card mb-4" style="border: 1px solid #e0e0e0; border-radius: 8px;">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center" style="border-radius: 8px 8px 0 0; padding: 15px 20px;">
                    <h5 class="mb-0" style="font-size: 16px; font-weight: 600;"><i class="fas fa-table"></i> SDG-Aligned Events Breakdown</h5>
                    <div class="table-search-wrapper">
                        <input type="text" class="form-control form-control-sm table-search-input" 
                               data-table="sdgBreakdownTable" 
                               placeholder="Search organization..." 
                               style="width: 200px; background: rgba(255,255,255,0.9); border: none;">
                    </div>
                </div>
                <div class="card-body" style="padding: 20px;">
                    <div class="table-responsive">
                        <table id="sdgBreakdownTable" class="table table-striped table-bordered" style="margin-bottom: 0;">
                            <thead class="table-dark">
                                <tr>
                                    <th style="font-weight: 600;">Organization</th>
                                    <th style="font-weight: 600;">Total SDG Events</th>
                                    <?php for($i = 1; $i <= 17; $i++): ?>
                                        <th class="text-center" style="font-weight: 600;">SDG<?php echo e($i); ?></th>
                                    <?php endfor; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $sdgData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $orgsId => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><strong><?php echo e($data['orgs_name']); ?></strong></td>
                                    <td><span class="badge bg-primary"><?php echo e($data['total_events']); ?></span></td>
                                    <?php for($i = 1; $i <= 17; $i++): ?>
                                        <td class="text-center">
                                            <?php if($data['sdgs'][$i] > 0): ?>
                                                <span class="badge bg-success"><?php echo e($data['sdgs'][$i]); ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endfor; ?>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Event Performance Table -->
            <div class="card mb-4" style="border: 1px solid #e0e0e0; border-radius: 8px;">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center" style="border-radius: 8px 8px 0 0; padding: 15px 20px;">
                    <h5 class="mb-0" style="font-size: 16px; font-weight: 600;"><i class="fas fa-trophy"></i> Event Performance Metrics</h5>
                    <div class="table-search-wrapper">
                        <input type="text" class="form-control form-control-sm table-search-input" 
                               data-table="eventPerformanceTable" 
                               placeholder="Search organization..." 
                               style="width: 200px; background: rgba(255,255,255,0.9); border: none;">
                    </div>
                </div>
                <div class="card-body" style="padding: 20px;">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered" id="eventPerformanceTable" style="margin-bottom: 0;">
                            <thead class="table-dark">
                                <tr>
                                    <th style="font-weight: 600;">Rank</th>
                                    <th style="font-weight: 600;">Organization</th>
                                    <th class="text-center" style="font-weight: 600;">Total Events</th>
                                    <th class="text-center" style="font-weight: 600;">Total Attendees</th>
                                    <th class="text-center" style="font-weight: 600;">Avg Attendees/Event</th>
                                    <th class="text-center" style="font-weight: 600;">Avg Rating</th>
                                    <th class="text-center" style="font-weight: 600;">Performance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $eventPerformance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $perf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <?php if($index == 0): ?>
                                            <i class="fas fa-trophy text-warning"></i> #1
                                        <?php elseif($index == 1): ?>
                                            <i class="fas fa-medal text-secondary"></i> #2
                                        <?php elseif($index == 2): ?>
                                            <i class="fas fa-medal" style="color: #CD7F32"></i> #3
                                        <?php else: ?>
                                            #<?php echo e($index + 1); ?>

                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?php echo e($perf->orgs_name); ?></strong></td>
                                    <td class="text-center"><?php echo e($perf->total_events); ?></td>
                                    <td class="text-center"><?php echo e(number_format($perf->total_attendees)); ?></td>
                                    <td class="text-center">
                                        <?php echo e($perf->total_events > 0 ? number_format($perf->total_attendees / $perf->total_events, 1) : '0'); ?>

                                    </td>
                                    <td class="text-center">
                                        <span class="badge <?php echo e($perf->avg_rating >= 4 ? 'bg-success' : ($perf->avg_rating >= 3 ? 'bg-warning' : 'bg-danger')); ?>">
                                            <?php echo e(number_format($perf->avg_rating, 2)); ?> / 5
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                            $score = ($perf->total_events * 0.3) + ($perf->total_attendees * 0.01) + ($perf->avg_rating * 10);
                                        ?>
                                        <div class="progress">
                                            <div class="progress-bar <?php echo e($score >= 50 ? 'bg-success' : ($score >= 25 ? 'bg-warning' : 'bg-danger')); ?>" 
                                                 role="progressbar" 
                                                 style="width: <?php echo e(min($score, 100)); ?>%">
                                                <?php echo e(number_format($score, 1)); ?>

                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Financial Reporting Efficiency -->
            <div class="card mb-4" style="border: 1px solid #e0e0e0; border-radius: 8px;">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center" style="border-radius: 8px 8px 0 0; padding: 15px 20px;">
                    <h5 class="mb-0" style="font-size: 16px; font-weight: 600;"><i class="fas fa-clock"></i> Financial Reporting Efficiency</h5>
                    <div class="table-search-wrapper">
                        <input type="text" class="form-control form-control-sm table-search-input" 
                               data-table="financialEfficiencyTable" 
                               placeholder="Search organization..." 
                               style="width: 200px; border: 1px solid #e0e0e0;">
                    </div>
                </div>
                <div class="card-body" style="padding: 20px;">
                    <div class="table-responsive">
                        <table id="financialEfficiencyTable" class="table table-hover table-bordered" style="margin-bottom: 0;">
                            <thead class="table-dark">
                                <tr>
                                    <th style="font-weight: 600;">Organization</th>
                                    <th class="text-center" style="font-weight: 600;">Total Reports</th>
                                    <th class="text-center" style="font-weight: 600;">Submitted</th>
                                    <th class="text-center" style="font-weight: 600;">On-Time Submissions</th>
                                    <th class="text-center" style="font-weight: 600;">Efficiency Rate</th>
                                    <th class="text-center" style="font-weight: 600;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $financialEfficiency; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $eff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><strong><?php echo e($eff->orgs_name); ?></strong></td>
                                    <td class="text-center"><?php echo e($eff->total_reports); ?></td>
                                    <td class="text-center"><?php echo e($eff->submitted_reports); ?></td>
                                    <td class="text-center"><?php echo e($eff->on_time_reports); ?></td>
                                    <td class="text-center">
                                        <span class="badge <?php echo e($eff->efficiency_rate >= 80 ? 'bg-success' : ($eff->efficiency_rate >= 60 ? 'bg-warning' : 'bg-danger')); ?>">
                                            <?php echo e($eff->efficiency_rate); ?>%
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php if($eff->efficiency_rate >= 80): ?>
                                            <i class="fas fa-check-circle text-success"></i> Excellent
                                        <?php elseif($eff->efficiency_rate >= 60): ?>
                                            <i class="fas fa-exclamation-triangle text-warning"></i> Good
                                        <?php else: ?>
                                            <i class="fas fa-times-circle text-danger"></i> Needs Improvement
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Event Finance KPIs -->
            <?php if(isset($eventFinanceKPIs) && $eventFinanceKPIs): ?>
            <div class="row mb-4 g-3">
                <div class="col-12">
                    <h5 class="mb-3" style="color: #333; font-weight: 600;"><i class="fas fa-file-invoice-dollar text-success"></i> Event Finance Report KPIs</h5>
                </div>
                <div class="col-md-2">
                    <div class="card" style="border: 1px solid #e0e0e0; border-radius: 8px;">
                        <div class="card-body text-center" style="padding: 15px;">
                            <h3 style="font-size: 28px; font-weight: 700; color: #3b82f6; margin-bottom: 5px;"><?php echo e($eventFinanceKPIs->total_reports ?? 0); ?></h3>
                            <small class="text-muted">Total Reports</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card" style="border: 1px solid #e0e0e0; border-radius: 8px;">
                        <div class="card-body text-center" style="padding: 15px;">
                            <h3 style="font-size: 28px; font-weight: 700; color: #10b981; margin-bottom: 5px;"><?php echo e($eventFinanceKPIs->approved_reports ?? 0); ?></h3>
                            <small class="text-muted">Approved</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card" style="border: 1px solid #e0e0e0; border-radius: 8px;">
                        <div class="card-body text-center" style="padding: 15px;">
                            <h3 style="font-size: 28px; font-weight: 700; color: #f59e0b; margin-bottom: 5px;"><?php echo e(($eventFinanceKPIs->pending_reports ?? 0) + ($eventFinanceKPIs->submitted_reports ?? 0)); ?></h3>
                            <small class="text-muted">Pending Review</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card" style="border: 1px solid #e0e0e0; border-radius: 8px;">
                        <div class="card-body text-center" style="padding: 15px;">
                            <h3 style="font-size: 28px; font-weight: 700; color: #ef4444; margin-bottom: 5px;"><?php echo e(($eventFinanceKPIs->rejected_reports ?? 0) + ($eventFinanceKPIs->delayed_reports ?? 0)); ?></h3>
                            <small class="text-muted">Needs Attention</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card" style="border: 1px solid #e0e0e0; border-radius: 8px;">
                        <div class="card-body text-center" style="padding: 15px;">
                            <h3 style="font-size: 28px; font-weight: 700; color: #10b981; margin-bottom: 5px;">₱<?php echo e(number_format($eventFinanceKPIs->total_income ?? 0, 0)); ?></h3>
                            <small class="text-muted">Total Event Income</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card" style="border: 1px solid #e0e0e0; border-radius: 8px;">
                        <div class="card-body text-center" style="padding: 15px;">
                            <h3 style="font-size: 28px; font-weight: 700; color: #ef4444; margin-bottom: 5px;">₱<?php echo e(number_format($eventFinanceKPIs->total_expenses ?? 0, 0)); ?></h3>
                            <small class="text-muted">Total Event Expenses</small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Finance Overview -->
            <div class="card mb-4" style="border: 1px solid #e0e0e0; border-radius: 8px;">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center" style="border-radius: 8px 8px 0 0; padding: 15px 20px;">
                    <h5 class="mb-0" style="font-size: 16px; font-weight: 600;"><i class="fas fa-money-bill-wave"></i> Financial Overview (Including Event Finance Reports)</h5>
                    <div class="table-search-wrapper">
                        <input type="text" class="form-control form-control-sm table-search-input" 
                               data-table="financeOverviewTable" 
                               placeholder="Search organization..." 
                               style="width: 200px; background: rgba(255,255,255,0.9); border: none;">
                    </div>
                </div>
                <div class="card-body" style="padding: 20px;">
                    <div class="table-responsive">
                        <table id="financeOverviewTable" class="table table-hover table-bordered" style="margin-bottom: 0;">
                            <thead class="table-dark">
                                <tr>
                                    <th style="font-weight: 600;">Organization</th>
                                    <th class="text-end" style="font-weight: 600;">Total Income</th>
                                    <th class="text-end" style="font-weight: 600;">Total Expenses</th>
                                    <th class="text-end" style="font-weight: 600;">Net Profit/Loss</th>
                                    <th class="text-end" style="font-weight: 600;">Event Income</th>
                                    <th class="text-end" style="font-weight: 600;">Event Expenses</th>
                                    <th class="text-center" style="font-weight: 600;">Event Reports</th>
                                    <th class="text-center" style="font-weight: 600;">Financial Health</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $financeOverview; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $combinedNet = ($fin->net_profit ?? 0) + ($fin->event_net ?? 0);
                                ?>
                                <tr>
                                    <td><strong><?php echo e($fin->orgs_name); ?></strong></td>
                                    <td class="text-end">₱<?php echo e(number_format($fin->total_income ?? 0, 2)); ?></td>
                                    <td class="text-end">₱<?php echo e(number_format($fin->total_expenses ?? 0, 2)); ?></td>
                                    <td class="text-end <?php echo e(($fin->net_profit ?? 0) >= 0 ? 'text-success' : 'text-danger'); ?>">
                                        <strong>₱<?php echo e(number_format($fin->net_profit ?? 0, 2)); ?></strong>
                                    </td>
                                    <td class="text-end text-primary">₱<?php echo e(number_format($fin->event_income ?? 0, 2)); ?></td>
                                    <td class="text-end text-danger">₱<?php echo e(number_format($fin->event_expenses ?? 0, 2)); ?></td>
                                    <td class="text-center">
                                        <?php if(isset($fin->event_report_count) && $fin->event_report_count > 0): ?>
                                            <span class="badge bg-primary"><?php echo e($fin->event_report_count); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if($combinedNet >= 1000): ?>
                                            <span class="badge bg-success"><i class="fas fa-arrow-up"></i> Profitable</span>
                                        <?php elseif($combinedNet >= 0): ?>
                                            <span class="badge bg-info"><i class="fas fa-minus"></i> Break-even</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger"><i class="fas fa-arrow-down"></i> Loss</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Inline script for table filtering -->
<script>
(function() {
    // Store all data for filtering
    window.allEventPerformance = <?php echo json_encode($eventPerformance, 15, 512) ?>;
    window.allFinanceOverview = <?php echo json_encode($financeOverview, 15, 512) ?>;
    window.allSdgData = <?php echo json_encode($sdgData, 15, 512) ?>;

    // Organization Search Functionality - Main search bar
    const mainOrgSearch = document.getElementById('orgSearch');
    if (mainOrgSearch) {
        mainOrgSearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            // Filter all tables with organization data
            filterTable('eventPerformanceTable', searchTerm);
            filterTable('financialEfficiencyTable', searchTerm);
            filterTable('financeOverviewTable', searchTerm);
            filterTable('sdgBreakdownTable', searchTerm);
        });
    }
    
    // Table-specific search inputs
    document.querySelectorAll('.table-search-input').forEach(input => {
        input.addEventListener('input', function() {
            const tableId = this.getAttribute('data-table');
            const searchTerm = this.value.toLowerCase();
            filterTable(tableId, searchTerm);
        });
    });
    
    // Organization Dropdown Filter - Filters Tables
    const orgFilterSelect = document.getElementById('orgFilter');
    const orgFocusPanel = document.getElementById('orgFocusPanel');
    const focusOrgName = document.getElementById('focusOrgName');
    const focusOrgDesc = document.getElementById('focusOrgDesc');
    const clearOrgFocusBtn = document.getElementById('clearOrgFocus');
    
    if (orgFilterSelect) {
        orgFilterSelect.addEventListener('change', function() {
            const selectedOrg = this.value;
            const selectedOrgName = this.options[this.selectedIndex].text;
            
            if (selectedOrg) {
                // Show focus panel
                orgFocusPanel.style.display = 'block';
                focusOrgName.innerHTML = '<i class="fas fa-building"></i> Focus: ' + selectedOrgName;
                
                // Find org data
                const orgData = window.allEventPerformance.find(p => p.orgs_id === selectedOrg);
                if (orgData) {
                    focusOrgDesc.textContent = `${orgData.total_events} events • ${orgData.total_attendees} attendees • ${orgData.avg_rating.toFixed(2)} avg rating`;
                }
                
                // Filter tables
                filterTable('eventPerformanceTable', selectedOrgName.toLowerCase());
                filterTable('financialEfficiencyTable', selectedOrgName.toLowerCase());
                filterTable('financeOverviewTable', selectedOrgName.toLowerCase());
                filterTable('sdgBreakdownTable', selectedOrgName.toLowerCase());
            } else {
                // Hide focus panel and reset
                orgFocusPanel.style.display = 'none';
                
                // Reset table filters
                filterTable('eventPerformanceTable', '');
                filterTable('financialEfficiencyTable', '');
                filterTable('financeOverviewTable', '');
                filterTable('sdgBreakdownTable', '');
            }
        });
    }
    
    if (clearOrgFocusBtn) {
        clearOrgFocusBtn.addEventListener('click', function() {
            orgFilterSelect.value = '';
            orgFocusPanel.style.display = 'none';
            
            // Reset table filters
            filterTable('eventPerformanceTable', '');
            filterTable('financialEfficiencyTable', '');
            filterTable('financeOverviewTable', '');
            filterTable('sdgBreakdownTable', '');
        });
    }

    function filterTable(tableId, searchTerm) {
        const table = document.getElementById(tableId);
        if (!table) return;
        
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
        let visibleCount = 0;
        
        for (let i = 0; i < rows.length; i++) {
            const orgNameCell = rows[i].getElementsByTagName('td')[1] || rows[i].getElementsByTagName('td')[0];
            if (orgNameCell) {
                const orgName = orgNameCell.textContent || orgNameCell.innerText;
                if (orgName.toLowerCase().indexOf(searchTerm) > -1) {
                    rows[i].style.display = '';
                    visibleCount++;
                } else {
                    rows[i].style.display = 'none';
                }
            }
        }
        
        // Show/hide "no results" message
        updateNoResultsMessage(table, visibleCount, searchTerm);
    }

    function updateNoResultsMessage(table, visibleCount, searchTerm) {
        const tbody = table.getElementsByTagName('tbody')[0];
        let noResultsRow = table.querySelector('.no-results-row');
        
        if (visibleCount === 0 && searchTerm !== '') {
            if (!noResultsRow) {
                noResultsRow = document.createElement('tr');
                noResultsRow.className = 'no-results-row';
                const colCount = table.getElementsByTagName('thead')[0].getElementsByTagName('th').length;
                noResultsRow.innerHTML = `<td colspan="${colCount}" class="text-center text-muted" style="padding: 30px;">
                    <i class="fas fa-search"></i> No organizations found matching "${searchTerm}"
                </td>`;
                tbody.appendChild(noResultsRow);
            }
        } else if (noResultsRow) {
            noResultsRow.remove();
        }
    }


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\orgsync_system\resources\views/analytics/dashboard.blade.php ENDPATH**/ ?>
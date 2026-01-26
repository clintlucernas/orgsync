<!-- Leaderboard Content (loaded via AJAX) -->
<div class="leaderboard-section">
    <div class="leaderboard-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; border-radius: 15px; margin-bottom: 30px;">
        <h4 style="margin: 0 0 10px 0; font-size: 1.8em;"><i class="fas fa-trophy"></i> Organization Leaderboard</h4>
        <p style="margin: 0; opacity: 0.9;">Ranking of student organizations based on unified points system reflecting performance and contributions.</p>
    </div>
    
    <!-- Leaderboard Info Message -->
    <div class="alert alert-info mb-4" style="border-radius: 10px; border-left: 4px solid #0dcaf0;">
        <i class="fas fa-globe"></i> <strong>Public Leaderboard - All Organizations</strong>
        <small class="d-block mt-1">Showing <?php echo e(count($leaderboard)); ?> organization(s) in the ranking. All users can view the complete leaderboard.</small>
    </div>
    
    <div class="leaderboard-filters" style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 25px;">
        <form id="leaderboardFilterForm" method="GET" style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 150px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #495057;">Semester</label>
                <select name="semester" class="filter-select" style="width: 100%; padding: 10px; border: 1px solid #ced4da; border-radius: 8px;">
                    <?php $__currentLoopData = $semesters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($sem); ?>" <?php echo e($semester == $sem ? 'selected' : ''); ?>>Semester <?php echo e($sem); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #495057;">School Year</label>
                <select name="school_year" class="filter-select" style="width: 100%; padding: 10px; border: 1px solid #ced4da; border-radius: 8px;">
                    <?php $__currentLoopData = $schoolYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($year); ?>" <?php echo e($schoolYear == $year ? 'selected' : ''); ?>><?php echo e($year); ?>-<?php echo e($year+1); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div style="flex: 1; min-width: 150px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600; color: #495057;">Organization Type</label>
                <select name="org_type" class="filter-select" style="width: 100%; padding: 10px; border: 1px solid #ced4da; border-radius: 8px;">
                    <option value="">All Types</option>
                    <?php $__currentLoopData = $orgTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($type); ?>" <?php echo e($orgType == $type ? 'selected' : ''); ?>><?php echo e($type); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div style="align-self: flex-end;">
                <button type="submit" class="btn btn-primary" style="padding: 10px 25px; border-radius: 8px; background: #667eea; border: none; cursor: pointer;">
                    <i class="fas fa-filter"></i> Apply Filters
                </button>
            </div>
        </form>
    </div>
    
    <div class="leaderboard-formula" style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 15px 20px; border-radius: 8px; margin-bottom: 25px;">
        <strong style="color: #856404;"><i class="fas fa-calculator"></i> Scoring Formula:</strong>
        <div style="margin-top: 8px; color: #856404;">
            Total Points = (Awards × 5) + (Events × 3) + (SDG-Aligned × 5) + (Approved Finance Reports × 3) + (On-Time Reports × 2) − (Late Submissions × 2) + (Avg. Rating × 1) + (Profit Bonus)
        </div>
        <small style="color: #856404; opacity: 0.8;">Profit Bonus: +1 point per ₱10,000 net profit from finance reports.</small>
    </div>
    
    <div class="table-responsive">
        <table class="leaderboard-table" style="width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-radius: 10px; overflow: hidden;">
            <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <tr>
                    <th style="padding: 15px; text-align: center; font-weight: 600;">Rank</th>
                    <th style="padding: 15px; text-align: left; font-weight: 600;">Organization</th>
                    <th style="padding: 15px; text-align: center; font-weight: 600;">Total Points</th>
                    <th style="padding: 15px; text-align: center; font-weight: 600;">Awards</th>
                    <th style="padding: 15px; text-align: center; font-weight: 600;">Events</th>
                    <th style="padding: 15px; text-align: center; font-weight: 600;">SDG</th>
                    <th style="padding: 15px; text-align: center; font-weight: 600;">Finance Reports</th>
                    <th style="padding: 15px; text-align: center; font-weight: 600;">Late</th>
                    <th style="padding: 15px; text-align: center; font-weight: 600;">Rating</th>
                    <th style="padding: 15px; text-align: center; font-weight: 600;">Badges</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $leaderboard; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr style="border-bottom: 1px solid #e9ecef; <?php echo e($row['rank'] <= 3 ? 'background: linear-gradient(to right, #fff9e6, #ffffff);' : ''); ?>">
                        <td style="padding: 15px; text-align: center;">
                            <span style="font-size: 1.2em; font-weight: bold; color: <?php echo e($row['rank'] == 1 ? '#FFD700' : ($row['rank'] == 2 ? '#C0C0C0' : ($row['rank'] == 3 ? '#CD7F32' : '#6c757d'))); ?>;">
                                <?php echo e($row['rank_label']); ?>

                            </span>
                        </td>
                        <td style="padding: 15px; font-weight: 500;"><?php echo e($row['orgs_name']); ?></td>
                        <td style="padding: 15px; text-align: center;">
                            <strong style="font-size: 1.1em; color: #667eea;"><?php echo e(number_format($row['total_points'], 2)); ?></strong>
                        </td>
                        <td style="padding: 15px; text-align: center;"><?php echo e($row['awards']); ?></td>
                        <td style="padding: 15px; text-align: center;"><?php echo e($row['events']); ?></td>
                        <td style="padding: 15px; text-align: center;"><?php echo e($row['sdg_aligned_events']); ?></td>
                        <td style="padding: 15px; text-align: center;">
                            <span style="background: #e8f5e9; color: #2e7d32; padding: 2px 8px; border-radius: 10px; font-size: 0.85em;">
                                <?php echo e($row['approved_finance_reports'] ?? 0); ?>/<?php echo e($row['total_finance_reports'] ?? 0); ?>

                            </span>
                        </td>
                        <td style="padding: 15px; text-align: center; color: <?php echo e($row['late_submissions'] > 0 ? '#dc3545' : '#28a745'); ?>;">
                            <?php echo e($row['late_submissions']); ?>

                        </td>
                        <td style="padding: 15px; text-align: center;">
                            <span style="background: #ffc107; color: #856404; padding: 4px 10px; border-radius: 20px; font-weight: 600;">
                                <?php echo e(number_format($row['avg_rating'], 2)); ?>

                            </span>
                        </td>
                        <td style="padding: 15px; text-align: center;">
                            <div style="display: flex; gap: 5px; justify-content: center; align-items: center; flex-wrap: wrap;">
                                <?php if($row['rank'] <= 3): ?>
                                    <span title="Top <?php echo e($row['rank']); ?>" style="font-size: 1.3em;">🏆</span>
                                <?php endif; ?>
                                <?php if($row['most_sdg'] ?? false): ?>
                                    <span title="Most SDG-Aligned Events" style="font-size: 1.3em;">🌱</span>
                                <?php endif; ?>
                                <?php if($row['highest_rating'] ?? false): ?>
                                    <span title="Highest Avg. Rating" style="font-size: 1.3em;">⭐</span>
                                <?php endif; ?>
                                <?php if($row['most_profitable'] ?? false): ?>
                                    <span title="Most Profitable" style="font-size: 1.3em;">💰</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="10" style="padding: 40px; text-align: center; color: #6c757d;">
                            <i class="fas fa-inbox" style="font-size: 3em; opacity: 0.3; display: block; margin-bottom: 15px;"></i>
                            No data available for selected filters.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\orgsync_system\resources\views/analytics/leaderboard.blade.php ENDPATH**/ ?>
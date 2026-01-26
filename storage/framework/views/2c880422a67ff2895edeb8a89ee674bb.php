<!-- Leaderboard Table Content (AJAX) -->
<div class="table-responsive">
    <table class="leaderboard-table" style="width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-radius: 10px; overflow: hidden;">
        <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <tr>
                <th style="padding: 15px; text-align: center; font-weight: 600;">Rank</th>
                <th style="padding: 15px; text-align: left; font-weight: 600;">Organization</th>
                <th style="padding: 15px; text-align: center; font-weight: 600;">Points</th>
                <th style="padding: 15px; text-align: center; font-weight: 600;">Awards</th>
                <th style="padding: 15px; text-align: center; font-weight: 600;">Events</th>
                <th style="padding: 15px; text-align: center; font-weight: 600;">SDG</th>
                <th style="padding: 15px; text-align: center; font-weight: 600;">Finance</th>
                <th style="padding: 15px; text-align: center; font-weight: 600;">Net Amount</th>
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
                    <td style="padding: 15px; text-align: center; color: <?php echo e(($row['net_amount'] ?? 0) >= 0 ? '#28a745' : '#dc3545'); ?>;">
                        ₱<?php echo e(number_format($row['net_amount'] ?? 0, 0)); ?>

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
                    <td colspan="11" style="padding: 40px; text-align: center; color: #6c757d;">
                        <i class="fas fa-inbox" style="font-size: 3em; opacity: 0.3; display: block; margin-bottom: 15px;"></i>
                        No data available for selected filters.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php /**PATH C:\xampp\htdocs\orgsync_system\resources\views/analytics/leaderboard-table.blade.php ENDPATH**/ ?>
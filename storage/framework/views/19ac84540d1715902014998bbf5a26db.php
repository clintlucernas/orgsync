<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'OrgSync+'); ?></title>
    <link rel="shortcut icon" href="<?php echo e(asset('images/favicon_io/favicon.ico')); ?>" type="image/x-icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- QRCode.js Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    
    <!-- Base zoom normalization styles -->
    <style>
        /* Prevent browser auto-zoom and ensure consistent display */
        html {
            zoom: 1 !important;
            -ms-zoom: 1 !important;
            -webkit-text-size-adjust: 100% !important;
            -moz-text-size-adjust: 100% !important;
            -ms-text-size-adjust: 100% !important;
            text-size-adjust: 100% !important;
            touch-action: manipulation;
        }
        
        body {
            zoom: 1 !important;
            transform-origin: top left;
            min-height: 100vh;
            overflow-x: hidden;
            touch-action: manipulation;
        }
        
        /* Disable pinch zoom on touch devices */
        * {
            touch-action: manipulation;
        }
        
        /* Prevent double-tap zoom */
        input, textarea, select, button, a {
            touch-action: manipulation;
        }
        
        /* Prevent content overflow issues */
        *, *::before, *::after {
            box-sizing: border-box;
        }
        
        /* Ensure images and media scale properly */
        img, video, iframe {
            max-width: 100%;
            height: auto;
        }
        
        /* Table responsiveness */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Maintenance Mode Alert Styles */
        .maintenance-alert-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }
        
        .maintenance-alert-box {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-radius: 16px;
            padding: 40px 50px;
            max-width: 600px;
            margin: 20px;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 3px solid #f59e0b;
            animation: maintenanceSlideIn 0.5s ease;
        }
        
        @keyframes maintenanceSlideIn {
            from {
                opacity: 0;
                transform: translateY(-30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        .maintenance-alert-icon {
            font-size: 64px;
            color: #92400e;
            margin-bottom: 20px;
            animation: maintenancePulse 2s ease-in-out infinite;
        }
        
        @keyframes maintenancePulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .maintenance-alert-title {
            font-size: 28px;
            font-weight: 700;
            color: #78350f;
            margin-bottom: 16px;
        }
        
        .maintenance-alert-message {
            font-size: 16px;
            color: #92400e;
            line-height: 1.6;
            margin-bottom: 24px;
        }
        
        .maintenance-alert-dismiss {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            border: none;
            padding: 12px 32px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .maintenance-alert-dismiss:hover {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    
    <?php if(isset($globalMaintenanceMode) && $globalMaintenanceMode && session('user_role') !== 'it_admin'): ?>
        <div class="maintenance-alert-overlay" id="maintenanceAlertOverlay">
            <div class="maintenance-alert-box">
                <div class="maintenance-alert-icon">
                    <i class="fas fa-hard-hat"></i>
                </div>
                <h2 class="maintenance-alert-title">
                    <i class="fas fa-tools"></i> System Under Maintenance
                </h2>
                <p class="maintenance-alert-message">
                    <?php echo e($globalMaintenanceMessage ?? 'OrgSync+ is currently on Maintenance for a better usage and convenience of the students. Thank You.'); ?>

                </p>
                <button class="maintenance-alert-dismiss" onclick="dismissMaintenanceAlert()">
                    <i class="fas fa-check"></i> I Understand
                </button>
            </div>
        </div>
        <script>
            function dismissMaintenanceAlert() {
                const overlay = document.getElementById('maintenanceAlertOverlay');
                overlay.style.animation = 'fadeOut 0.3s ease forwards';
                setTimeout(() => overlay.style.display = 'none', 300);
                sessionStorage.setItem('maintenanceAlertDismissed', 'true');
            }
            
            // Check if already dismissed in this session
            if (sessionStorage.getItem('maintenanceAlertDismissed') === 'true') {
                document.getElementById('maintenanceAlertOverlay').style.display = 'none';
            }
        </script>
        <style>
            @keyframes fadeOut {
                from { opacity: 1; }
                to { opacity: 0; }
            }
        </style>
    <?php endif; ?>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-error">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>

    <!-- jQuery and Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Chart.js for Analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="<?php echo e(asset('js/dashboard_ui.js')); ?>"></script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\orgsync-laravel (ver.3.0.1)\resources\views/layouts/app.blade.php ENDPATH**/ ?>
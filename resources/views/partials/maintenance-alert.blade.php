{{-- Maintenance Mode Alert Partial --}}
{{-- Include this in any view to show maintenance alert when maintenance mode is enabled --}}
@php
    $showMaintenanceAlert = false;
    $maintenanceMessage = 'OrgSync+ is currently on Maintenance for a better usage and convenience of the students. Thank You.';
    
    try {
        $showMaintenanceAlert = \App\Models\SystemSetting::isMaintenanceMode();
        if ($showMaintenanceAlert) {
            $maintenanceMessage = \App\Models\SystemSetting::getMaintenanceMessage();
        }
    } catch (\Exception $e) {
        $showMaintenanceAlert = false;
    }
    
    // Don't show to IT Admins - they control this
    $userRole = strtolower(session('user_role', ''));
    if ($userRole === 'it_admin' || $userRole === 'it admin') {
        $showMaintenanceAlert = false;
    }
@endphp

@if($showMaintenanceAlert)
<style>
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
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    
    .maintenance-alert-message {
        font-size: 16px;
        color: #92400e;
        line-height: 1.6;
        margin-bottom: 24px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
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
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    
    .maintenance-alert-dismiss:hover {
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
    }
    
    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }
</style>

<div class="maintenance-alert-overlay" id="maintenanceAlertOverlay">
    <div class="maintenance-alert-box">
        <div class="maintenance-alert-icon">
            <i class="fas fa-hard-hat"></i>
        </div>
        <h2 class="maintenance-alert-title">
            <i class="fas fa-tools"></i> System Under Maintenance
        </h2>
        <p class="maintenance-alert-message">
            {{ $maintenanceMessage }}
        </p>
        <button class="maintenance-alert-dismiss" onclick="dismissMaintenanceAlert()">
            <i class="fas fa-check"></i> I Understand
        </button>
    </div>
</div>

<script>
    function dismissMaintenanceAlert() {
        const overlay = document.getElementById('maintenanceAlertOverlay');
        if (overlay) {
            overlay.style.animation = 'fadeOut 0.3s ease forwards';
            setTimeout(() => overlay.style.display = 'none', 300);
            sessionStorage.setItem('maintenanceAlertDismissed_{{ date('Y-m-d') }}', 'true');
        }
    }
    
    // Check if already dismissed in this session (resets daily)
    document.addEventListener('DOMContentLoaded', function() {
        if (sessionStorage.getItem('maintenanceAlertDismissed_{{ date('Y-m-d') }}') === 'true') {
            const overlay = document.getElementById('maintenanceAlertOverlay');
            if (overlay) {
                overlay.style.display = 'none';
            }
        }
    });
</script>
@endif



<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/homepageStudent.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<header class="navbar">
    <div class="logo-section">
        <img src="<?php echo e(asset('images/LOGO.png')); ?>" alt="Org Logo" class="logo">
        <h1><?php echo $__env->yieldContent('dashboard-title', 'OrgSync+'); ?></h1>
        
        
        <?php
            $isOrgRoute = request()->route()->getName() == 'organization.accreditation.status' || (request()->route()->getName() == 'dashboard.student-organization' && session('organization_logged_in'));
            $isLimitedRole = strtolower(session('user_role', '')) === 'organization_limited';
        ?>
        <?php if($isOrgRoute && $isLimitedRole): ?>
        <div class="limited-access-btn">
            <button class="btn-limited-access" disabled>
                <i class="fas fa-info-circle"></i>
                Limited Access
            </button>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="header-actions">
        <div class="notification-bell-container" style="position: relative; margin-right: 20px;">
            <div class="notification-bell" onclick="toggleNotificationDropdown()" style="cursor: pointer; position: relative;" title="View Notifications (SAS, Events, Maintenance)">
                <i class="fas fa-bell" style="font-size: 1.5rem; color: #fff;"></i>
                <span id="headerNotificationBadge" class="notification-badge" style="
                    position: absolute;
                    top: -5px;
                    right: -5px;
                    background: #dc3545;
                    color: white;
                    border-radius: 50%;
                    padding: 2px 6px;
                    font-size: 0.7rem;
                    font-weight: bold;
                    display: none;
                ">0</span>
            </div>
            
            <!-- Notification Dropdown -->
            <div id="notificationDropdown" class="notification-dropdown" style="display: none;">
                <div class="notification-dropdown-header">
                    <h4><i class="fas fa-bell"></i> Notifications</h4>
                    <div class="notification-header-actions">
                        <button onclick="markAllAsRead()" title="Mark all as read" class="btn-icon">
                            <i class="fas fa-check-double"></i>
                        </button>
                        <button onclick="refreshNotificationDropdown()" title="Refresh" class="btn-icon">
                            <i class="fas fa-sync-alt" id="refreshIcon"></i>
                        </button>
                    </div>
                </div>
                <div class="notification-dropdown-body" id="notificationDropdownBody">
                    <div class="notification-loading">
                        <i class="fas fa-spinner fa-spin"></i>
                        <span>Loading...</span>
                    </div>
                </div>
                <div class="notification-dropdown-footer">
                    <button onclick="openAllNotificationsModal()" class="btn-see-all">
                        <i class="fas fa-list"></i> See All Notifications
                    </button>
                </div>
            </div>
        </div>
        <div class="datetime-display">
            <div class="date-time" id="currentDateTime"></div>
        </div>
        
        <?php if(request()->route()->getName() == 'dashboard.admin' || 
            request()->route()->getName() == 'dashboard.student' || 
            request()->route()->getName() == 'dashboard.adviser' || 
            request()->route()->getName() == 'dashboard.dean' || 
            request()->route()->getName() == 'director.dashboard' || 
            request()->route()->getName() == 'dashboard.student-organization' ||
            request()->route()->getName() == 'organization.accreditation.status'): ?>
        
        <?php
            $currentSection = request()->get('section', 'dashboard');
            $isSasAdmin = request()->route()->getName() == 'dashboard.admin';
            $isCampusDirector = request()->route()->getName() == 'director.dashboard';
            // Initially hide for SAS Admin and Campus Director (JS will show on dashboard tab)
            $initiallyHidden = ($isSasAdmin || $isCampusDirector) && $currentSection != 'dashboard';
        ?>
        
        <div id="userIconContainer" class="<?php echo e($initiallyHidden ? 'hidden-icon' : ''); ?>" style="<?php echo e($initiallyHidden ? 'display:none;' : ''); ?>">
            <img src="<?php echo e(asset('images/ICONS/USER ICON.png')); ?>" alt="User Profile" class="icon user-menu-toggle" aria-haspopup="true" aria-expanded="false">
            <!-- User menu dropdown -->
            <div class="user-menu hidden" role="menu">
                <div class="user-header">
                    <img src="<?php echo e(asset('images/LOGO.png')); ?>" alt="Logo" class="menu-logo">
                    <div class="org-info">
                        <h3><?php echo e(session('username', 'User')); ?></h3>
                        <p><?php echo e(session('user_email', '') ?: session('user_role', 'Administrator')); ?></p>
                    </div>
                </div>
                <hr>
                <ul class="user-links">
                    <li onclick="handleUserProfile(event)" style="cursor: pointer;"><i class="fas fa-user-circle"></i> User Profile</li>
                    <li onclick="handleSecurity(event)" style="cursor: pointer;"><i class="fas fa-shield-alt"></i> Security & Privacy</li>
                    <li onclick="handleFAQ(event)" style="cursor: pointer;"><i class="fas fa-question-circle"></i> FAQ's</li>
                </ul>
                <form action="<?php echo e(route('logout')); ?>" method="POST" id="logoutForm">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
                    <button class="logout-btn" type="button" onclick="console.log('Logout clicked inline'); if(typeof confirmLogout === 'function') { confirmLogout(); } else { console.error('confirmLogout not available'); }">LOGOUT</button>
                </form>
                <div id="logoutStatus" class="logout-status" style="display: none;">
                    <div class="logout-message">
                        <i class="fas fa-spinner fa-spin"></i>
                        <span>Logging out...</span>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
    </div>
</header>

<?php echo $__env->yieldContent('sidebar'); ?>

<main class="main-content">
    <?php echo $__env->yieldContent('main-content'); ?>
</main>

<!-- Logout Confirmation Modal -->
<div id="logoutModal" class="logout-modal" style="display: none;">
    <div class="modal-overlay"></div>
    <div class="modal-content">
        <p>Are you sure you want to log out? You will be returned to the login page.</p>
        <div class="modal-buttons">
            <button class="cancel-btn" onclick="closeLogoutModal()">Cancel</button>
            <button class="logout-btn-confirm" onclick="proceedLogout()">Logout</button>
        </div>
    </div>
</div>

<!-- User Profile Modal -->
<div id="userProfileModal" class="user-modal" style="display: none;">
    <div class="modal-overlay" onclick="closeUserProfileModal()"></div>
    <div class="modal-content user-profile-modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-user-circle"></i> User Profile</h2>
            <button class="modal-close" onclick="closeUserProfileModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div class="profile-avatar-section">
                <div class="profile-avatar">
                    <img id="profileAvatar" src="<?php echo e(asset('images/LOGO.png')); ?>" alt="Profile Avatar">
                </div>
            </div>
            <div class="profile-info-section">
                <div class="profile-field">
                    <label><i class="fas fa-user"></i> Full Name</label>
                    <p id="profileFullName"><?php echo e(session('complete_name', session('username', 'N/A'))); ?></p>
                </div>
                <div class="profile-field">
                    <label><i class="fas fa-at"></i> Username</label>
                    <p id="profileUsername"><?php echo e(session('username', 'N/A')); ?></p>
                </div>
                <div class="profile-field">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <p id="profileEmail"><?php echo e(session('user_email', 'N/A')); ?></p>
                </div>
                <div class="profile-field">
                    <label><i class="fas fa-user-tag"></i> Role</label>
                    <p id="profileRole"><?php echo e(ucwords(str_replace('_', ' ', session('user_role', 'User')))); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Security & Privacy Modal -->
<div id="securityModal" class="user-modal" style="display: none;">
    <div class="modal-overlay" onclick="closeSecurityModal()"></div>
    <div class="modal-content security-modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-shield-alt"></i> Security & Privacy</h2>
            <button class="modal-close" onclick="closeSecurityModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <!-- Two-Factor Authentication Section -->
            <div class="security-section">
                <div class="security-header">
                    <div class="security-icon"><i class="fas fa-lock"></i></div>
                    <div class="security-info">
                        <h3>Two-Factor Authentication (Email)</h3>
                        <p>Add an extra layer of security to your account by requiring a verification code sent to your email.</p>
                    </div>
                    <div class="security-toggle">
                        <label class="toggle-switch">
                            <input type="checkbox" id="toggle2FA" onchange="handle2FAToggle(this)">
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
                <div id="twoFASetupForm" class="security-form" style="display: none;">
                    <div class="form-group">
                        <label for="twoFAEmail">Email for verification codes:</label>
                        <input type="email" id="twoFAEmail" class="form-control" value="<?php echo e(session('user_email', '')); ?>" placeholder="Enter your email">
                    </div>
                    <button type="button" class="btn btn-primary" onclick="initiate2FASetup()">
                        <i class="fas fa-paper-plane"></i> Send Verification Code
                    </button>
                </div>
                <div id="twoFAVerifyForm" class="security-form" style="display: none;">
                    <div class="form-group">
                        <label for="twoFACode">Enter the 6-digit code sent to your email:</label>
                        <input type="text" id="twoFACode" class="form-control otp-input" maxlength="6" placeholder="000000">
                    </div>
                    <button type="button" class="btn btn-success" onclick="verify2FACode()">
                        <i class="fas fa-check"></i> Verify & Enable 2FA
                    </button>
                </div>
                <div id="twoFADisableForm" class="security-form" style="display: none;">
                    <div class="form-group">
                        <label for="disable2FAPassword">Enter your password to disable 2FA:</label>
                        <input type="password" id="disable2FAPassword" class="form-control" placeholder="Your password">
                    </div>
                    <button type="button" class="btn btn-danger" onclick="disable2FA()">
                        <i class="fas fa-times"></i> Disable 2FA
                    </button>
                </div>
            </div>

            <!-- Approval PIN Section (Campus Director & College Dean Only) -->
            <?php
                $showPinSection = in_array(strtolower(session('user_role', '')), ['campus director', 'director', 'college dean']);
            ?>
            <?php if($showPinSection): ?>
            <div class="security-section">
                <div class="security-header">
                    <div class="security-icon"><i class="fas fa-key"></i></div>
                    <div class="security-info">
                        <h3>Approval PIN</h3>
                        <p>Set up a 6-digit PIN for quick and secure approval actions. This PIN will be required when approving or rejecting requests.</p>
                    </div>
                    <div class="security-toggle">
                        <label class="toggle-switch">
                            <input type="checkbox" id="togglePIN" onchange="handlePINToggle(this)">
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
                <div id="pinSetupForm" class="security-form" style="display: none;">
                    <div class="form-group">
                        <label for="newPin">Create a 6-digit PIN:</label>
                        <input type="password" id="newPin" class="form-control pin-input" maxlength="6" placeholder="••••••" pattern="[0-9]{6}">
                    </div>
                    <div class="form-group">
                        <label for="confirmPin">Confirm PIN:</label>
                        <input type="password" id="confirmPin" class="form-control pin-input" maxlength="6" placeholder="••••••" pattern="[0-9]{6}">
                    </div>
                    <button type="button" class="btn btn-primary" onclick="setupApprovalPin()">
                        <i class="fas fa-save"></i> Set Up PIN
                    </button>
                </div>
                <div id="pinDisableForm" class="security-form" style="display: none;">
                    <div class="form-group">
                        <label for="currentPinDisable">Enter your current PIN to disable:</label>
                        <input type="password" id="currentPinDisable" class="form-control pin-input" maxlength="6" placeholder="••••••">
                    </div>
                    <button type="button" class="btn btn-danger" onclick="disableApprovalPin()">
                        <i class="fas fa-times"></i> Disable PIN
                    </button>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- FAQ Modal -->
<div id="faqModal" class="user-modal" style="display: none;">
    <div class="modal-overlay" onclick="closeFAQModal()"></div>
    <div class="modal-content faq-modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-question-circle"></i> Frequently Asked Questions</h2>
            <button class="modal-close" onclick="closeFAQModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div class="faq-list">
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>How do I change my password?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Click on your user icon and select "Security & Privacy". From there, you can change your password by providing your current password and setting a new one.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>How do I enable two-factor authentication?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Go to Security & Privacy from your user menu and toggle on "Two-Factor Authentication". You'll receive verification codes via email whenever you log in.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>How do I submit an event for approval?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Navigate to Operations > Events and click "Create Event". Fill in all required details including event name, date, venue, and description, then submit for approval.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>Where can I view my organization's accreditation status?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Go to Operations > Accreditation Status to see your current phase and approval progress through the three phases of accreditation.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>How do I submit finance reports?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>After an event is completed, go to Operations > Finance and submit the required financial documentation including receipts and expense reports.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>What is the Approval PIN for?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>The Approval PIN is a 6-digit security code used by Campus Directors and College Deans during the approval process. It adds an extra layer of security to ensure only authorized personnel can approve or reject requests.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFAQ(this)">
                        <span>How do I contact support?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>For technical support or inquiries, please contact the SAS Office or IT Department. You can also send an email to orgsync@ctu.edu.ph.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
/* User Modal Styles */
.user-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.2s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.user-modal .modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(4px);
}

.user-modal .modal-content {
    position: relative;
    background: white;
    border-radius: 16px;
    max-width: 500px;
    width: 90%;
    max-height: 85vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    animation: slideUp 0.3s ease;
}

@keyframes slideUp {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.user-modal .modal-header {
    background: linear-gradient(135deg, #1e3a8a, #3b82f6);
    color: white;
    padding: 20px 25px;
    border-radius: 16px 16px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.user-modal .modal-header h2 {
    margin: 0;
    font-size: 1.3rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.user-modal .modal-close {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: white;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}

.user-modal .modal-close:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: scale(1.1);
}

.user-modal .modal-body {
    padding: 25px;
}

/* Profile Modal Styles */
.profile-avatar-section {
    text-align: center;
    margin-bottom: 25px;
}

.profile-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    overflow: hidden;
    margin: 0 auto;
    border: 4px solid #3b82f6;
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
}

.profile-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile-info-section {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.profile-field {
    background: #f8fafc;
    padding: 15px 20px;
    border-radius: 10px;
    border-left: 4px solid #3b82f6;
}

.profile-field label {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #64748b;
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 5px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.profile-field p {
    margin: 0;
    color: #1e293b;
    font-size: 1.1rem;
    font-weight: 500;
}

/* Security Modal Styles */
.security-modal-content {
    max-width: 550px;
}

.security-section {
    background: #f8fafc;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
    border: 1px solid #e2e8f0;
}

.security-header {
    display: flex;
    align-items: flex-start;
    gap: 15px;
}

.security-icon {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #1e3a8a, #3b82f6);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.security-info {
    flex: 1;
}

.security-info h3 {
    margin: 0 0 5px 0;
    color: #1e293b;
    font-size: 1rem;
    font-weight: 600;
}

.security-info p {
    margin: 0;
    color: #64748b;
    font-size: 0.85rem;
    line-height: 1.5;
}

.security-toggle {
    flex-shrink: 0;
}

/* Toggle Switch */
.toggle-switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 26px;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-switch .slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #cbd5e1;
    transition: 0.3s;
    border-radius: 26px;
}

.toggle-switch .slider:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.3s;
    border-radius: 50%;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.toggle-switch input:checked + .slider {
    background: linear-gradient(135deg, #10b981, #059669);
}

.toggle-switch input:checked + .slider:before {
    transform: translateX(24px);
}

/* Security Forms */
.security-form {
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #e2e8f0;
}

.security-form .form-group {
    margin-bottom: 15px;
}

.security-form label {
    display: block;
    color: #374151;
    font-size: 0.9rem;
    font-weight: 500;
    margin-bottom: 8px;
}

.security-form .form-control {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s;
    box-sizing: border-box;
}

.security-form .form-control:focus {
    border-color: #3b82f6;
    outline: none;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.security-form .otp-input,
.security-form .pin-input {
    letter-spacing: 8px;
    text-align: center;
    font-size: 1.5rem;
    font-weight: 600;
}

.security-form .btn {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
}

.security-form .btn-primary {
    background: linear-gradient(135deg, #3b82f6, #1e40af);
    color: white;
}

.security-form .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
}

.security-form .btn-success {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.security-form .btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
}

.security-form .btn-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.security-form .btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
}

/* FAQ Modal Styles */
.faq-modal-content {
    max-width: 600px;
}

.faq-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.faq-item {
    background: #f8fafc;
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #e2e8f0;
}

.faq-question {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    cursor: pointer;
    transition: all 0.3s;
    font-weight: 500;
    color: #1e293b;
}

.faq-question:hover {
    background: #e2e8f0;
}

.faq-question i {
    transition: transform 0.3s;
    color: #64748b;
}

.faq-item.active .faq-question {
    background: #3b82f6;
    color: white;
}

.faq-item.active .faq-question i {
    transform: rotate(180deg);
    color: white;
}

.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
}

.faq-item.active .faq-answer {
    max-height: 200px;
}

.faq-answer p {
    padding: 15px 20px;
    margin: 0;
    color: #64748b;
    line-height: 1.6;
    font-size: 0.95rem;
}

/* Global Smooth Scrollbar */
::-webkit-scrollbar {
    width: 10px;
    height: 10px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #007bff, #0056b3);
    border-radius: 10px;
    transition: all 0.3s ease;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #0056b3, #004085);
    box-shadow: 0 0 10px rgba(0, 123, 255, 0.5);
}

/* Smooth scroll behavior */
* {
    scroll-behavior: smooth;
}

/* Notification Bell Styling */
.notification-bell {
    display: flex;
    align-items: center;
    transition: all 0.3s ease;
}

.notification-bell:hover i {
    color: #ffc107 !important;
    transform: scale(1.1);
}

.notification-bell i {
    transition: all 0.3s ease;
}

.notification-badge {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
}

/* Notification Dropdown Styles */
.notification-bell-container {
    position: relative;
    z-index: 10000;
}

.notification-dropdown {
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    width: 380px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    z-index: 10001;
    overflow: hidden;
    animation: slideDown 0.3s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.notification-dropdown-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 18px;
    background: linear-gradient(135deg, #002766 0%, #004085 100%);
    color: white;
}

.notification-dropdown-header h4 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.notification-header-actions {
    display: flex;
    gap: 8px;
}

.notification-header-actions .btn-icon {
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.notification-header-actions .btn-icon:hover {
    background: rgba(255,255,255,0.3);
    transform: scale(1.1);
}

.notification-dropdown-body {
    max-height: 350px;
    overflow-y: auto;
}

.notification-loading {
    padding: 40px 20px;
    text-align: center;
    color: #666;
}

.notification-loading i {
    font-size: 24px;
    margin-bottom: 10px;
    display: block;
    color: #007bff;
}

.notification-item {
    padding: 14px 18px;
    border-bottom: 1px solid #f0f0f0;
    cursor: pointer;
    transition: all 0.2s ease;
}

.notification-item:hover {
    background: #f8f9fa;
}

.notification-item.unread {
    background: #f0f8ff;
    border-left: 3px solid #007bff;
}

.notification-item.read {
    background: #fafafa;
    opacity: 0.85;
}

.notification-item.read .notification-item-title {
    color: #666;
    font-weight: 500;
}

.notification-item.read::after {
    content: '✓ Read';
    position: absolute;
    top: 8px;
    right: 12px;
    font-size: 10px;
    color: #28a745;
    background: #e8f5e9;
    padding: 2px 8px;
    border-radius: 10px;
}

.notification-item {
    position: relative;
}

.notification-item.emergency {
    border-left: 3px solid #dc3545;
    background: #fff5f5;
}

.notification-item-header {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 6px;
}

.notification-item-icon {
    font-size: 18px;
    flex-shrink: 0;
}

.notification-item-title {
    flex: 1;
    font-weight: 600;
    color: #002766;
    font-size: 14px;
    line-height: 1.3;
}

.notification-item-time {
    font-size: 11px;
    color: #999;
    white-space: nowrap;
}

.notification-item-preview {
    color: #666;
    font-size: 13px;
    line-height: 1.4;
    margin-left: 28px;
    margin-bottom: 6px;
}

.notification-item-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-left: 28px;
}

.notification-source-badge {
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 10px;
    font-weight: 600;
}

.notification-urgent-badge {
    background: #dc3545;
    color: white;
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 10px;
    font-weight: 600;
}

.notification-dropdown-footer {
    padding: 12px 18px;
    background: #f8f9fa;
    border-top: 1px solid #e0e0e0;
}

.btn-see-all {
    width: 100%;
    padding: 10px 16px;
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-see-all:hover {
    background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,123,255,0.3);
}

.no-notifications {
    padding: 40px 20px;
    text-align: center;
    color: #666;
}

.no-notifications i {
    font-size: 48px;
    color: #ddd;
    margin-bottom: 15px;
}

/* All Notifications Modal */
.notifications-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 100000;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.3s ease;
}

.notifications-modal {
    width: 90%;
    max-width: 700px;
    max-height: 85vh;
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    animation: modalSlideIn 0.3s ease;
    display: flex;
    flex-direction: column;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: scale(0.9) translateY(-20px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.notifications-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    background: linear-gradient(135deg, #002766 0%, #004085 100%);
    color: white;
}

.notifications-modal-header h3 {
    margin: 0;
    font-size: 20px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.notifications-modal-close {
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 18px;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.notifications-modal-close:hover {
    background: rgba(255,255,255,0.3);
    transform: rotate(90deg);
}

.notifications-modal-filters {
    display: flex;
    gap: 8px;
    padding: 16px 24px;
    background: #f8f9fa;
    border-bottom: 1px solid #e0e0e0;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 8px 16px;
    border: none;
    border-radius: 20px;
    background: white;
    color: #666;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 6px;
}

.filter-btn:hover {
    background: #e9ecef;
}

.filter-btn.active {
    background: #007bff;
    color: white;
}

.filter-btn .count {
    background: rgba(0,0,0,0.1);
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 11px;
}

.filter-btn.active .count {
    background: rgba(255,255,255,0.2);
}

.notifications-modal-body {
    flex: 1;
    overflow-y: auto;
    padding: 0;
}

.notifications-modal-body .notification-item {
    padding: 16px 24px;
}

.notifications-modal-stats {
    display: flex;
    gap: 12px;
    padding: 12px 24px;
    background: #f8f9fa;
    border-bottom: 1px solid #e0e0e0;
    flex-wrap: wrap;
}

.stat-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
}

.stat-badge.total { background: #e3f2fd; color: #1976d2; }
.stat-badge.unread { background: #e8f5e9; color: #388e3c; }
.stat-badge.urgent { background: #ffebee; color: #d32f2f; }
.stat-badge.events { background: #fff3e0; color: #f57c00; }

/* Announcement Detail Modal Styles */
.announcement-detail-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    z-index: 100001;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.3s ease;
}

.announcement-detail-modal {
    width: 90%;
    max-width: 600px;
    max-height: 80vh;
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.4);
    animation: modalSlideIn 0.3s ease;
    display: flex;
    flex-direction: column;
}

.announcement-detail-header {
    padding: 20px 24px;
    color: white;
    position: relative;
}

.announcement-header-content {
    display: flex;
    align-items: flex-start;
    gap: 16px;
}

.announcement-icon {
    font-size: 32px;
    flex-shrink: 0;
}

.announcement-header-info {
    flex: 1;
}

.announcement-header-info h3 {
    margin: 0 0 10px 0;
    font-size: 20px;
    font-weight: 600;
    line-height: 1.3;
}

.announcement-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: center;
}

.announcement-meta .source-badge,
.announcement-meta .urgent-badge,
.announcement-meta .time-badge {
    padding: 4px 10px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 4px;
}

.announcement-meta .urgent-badge {
    background: rgba(255,255,255,0.3);
}

.announcement-meta .time-badge {
    background: rgba(255,255,255,0.15);
}

.announcement-close-btn {
    position: absolute;
    top: 16px;
    right: 16px;
    background: rgba(255,255,255,0.2);
    border: none;
    color: white;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 16px;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.announcement-close-btn:hover {
    background: rgba(255,255,255,0.3);
    transform: rotate(90deg);
}

.announcement-detail-body {
    flex: 1;
    overflow-y: auto;
    padding: 24px;
}

.announcement-content {
    color: #333;
    font-size: 15px;
    line-height: 1.7;
    white-space: pre-wrap;
    word-wrap: break-word;
}

.announcement-footer-info {
    margin-top: 24px;
    padding-top: 16px;
    border-top: 1px solid #e0e0e0;
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.announcement-footer-info .info-item {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #666;
    font-size: 13px;
}

.announcement-footer-info .info-item i {
    color: #007bff;
}

.announcement-detail-footer {
    padding: 16px 24px;
    background: #f8f9fa;
    border-top: 1px solid #e0e0e0;
    display: flex;
    justify-content: flex-end;
}

.btn-close-announcement {
    padding: 10px 24px;
    background: linear-gradient(135deg, #28a745 0%, #218838 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-close-announcement:hover {
    background: linear-gradient(135deg, #218838 0%, #1e7e34 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(40,167,69,0.3);
}

/* Like and Comment Engagement Styles */
.announcement-engagement {
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid #e0e0e0;
}

.engagement-actions {
    display: flex;
    gap: 20px;
    margin-bottom: 16px;
}

.like-btn, .comment-toggle-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border: 1px solid #e0e0e0;
    background: #fff;
    border-radius: 25px;
    font-size: 14px;
    color: #666;
    cursor: pointer;
    transition: all 0.2s ease;
}

.like-btn:hover, .comment-toggle-btn:hover {
    background: #f8f9fa;
    border-color: #ccc;
}

.like-btn.liked {
    background: #fff0f0;
    border-color: #ff6b6b;
    color: #e74c3c;
}

.like-btn.liked i {
    color: #e74c3c;
}

.like-btn i {
    font-size: 16px;
    transition: transform 0.2s ease;
}

.like-btn:hover i {
    transform: scale(1.2);
}

.comment-toggle-btn i {
    font-size: 16px;
}

/* Comments Section Styles */
.comments-section {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 16px;
    margin-top: 12px;
}

.comment-input-wrapper {
    display: flex;
    gap: 10px;
    margin-bottom: 16px;
}

.comment-input {
    flex: 1;
    padding: 12px 16px;
    border: 1px solid #e0e0e0;
    border-radius: 25px;
    font-size: 14px;
    resize: none;
    min-height: 44px;
    max-height: 100px;
    transition: border-color 0.2s ease;
    font-family: inherit;
}

.comment-input:focus {
    outline: none;
    border-color: #007bff;
}

.comment-input::placeholder {
    color: #999;
    font-style: italic;
}

.comment-submit-btn {
    padding: 10px 18px;
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
    border: none;
    border-radius: 25px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

.comment-submit-btn:hover {
    background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
    transform: translateY(-1px);
}

.comments-list {
    max-height: 300px;
    overflow-y: auto;
}

.comment-item {
    display: flex;
    gap: 12px;
    padding: 12px;
    background: white;
    border-radius: 10px;
    margin-bottom: 10px;
    transition: background 0.2s ease;
}

.comment-item:last-child {
    margin-bottom: 0;
}

.comment-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
    flex-shrink: 0;
}

.comment-content {
    flex: 1;
    min-width: 0;
}

.comment-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 4px;
}

.comment-author {
    font-weight: 600;
    color: #333;
    font-size: 14px;
}

.comment-time {
    font-size: 12px;
    color: #999;
}

.comment-text {
    color: #444;
    font-size: 14px;
    line-height: 1.5;
    word-wrap: break-word;
}

.no-comments {
    text-align: center;
    padding: 30px 20px;
    color: #999;
}

.no-comments i {
    font-size: 40px;
    margin-bottom: 10px;
    opacity: 0.5;
}

.no-comments p {
    margin: 0;
    font-size: 14px;
}

.loading-comments {
    text-align: center;
    padding: 20px;
    color: #666;
}

.error-loading {
    text-align: center;
    padding: 20px;
    color: #dc3545;
    font-size: 14px;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logout-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 999999;
    display: none;
    align-items: center;
    justify-content: center;
    animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

.logout-modal.show {
    display: flex !important;
}

.modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    transition: all 0.3s ease;
}

.modal-content {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    text-align: center;
    max-width: 400px;
    width: 90%;
    position: relative;
    z-index: 10000;
    animation: modalSlideIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-50px) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.modal-content p {
    margin: 0 0 25px 0;
    font-size: 16px;
    color: #333;
    line-height: 1.5;
}

.modal-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
}

.cancel-btn, .logout-btn-confirm {
    padding: 10px 25px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.cancel-btn::before, .logout-btn-confirm::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.cancel-btn:hover::before, .logout-btn-confirm:hover::before {
    width: 300px;
    height: 300px;
}

.cancel-btn {
    background-color: #6c757d;
    color: white;
}

.cancel-btn:hover {
    background-color: #5a6268;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.4);
}

.cancel-btn:active {
    transform: scale(0.95);
}

.logout-btn-confirm {
    background-color: #007bff;
    color: white;
}

.logout-btn-confirm:hover {
    background-color: #0056b3;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.4);
}

.logout-btn-confirm:active {
    transform: scale(0.95);
}

/* Logout Status Styles */
.logout-status {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(0, 0, 0, 0.9);
    color: white;
    padding: 20px 30px;
    border-radius: 10px;
    z-index: 999999;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    animation: fadeIn 0.3s ease-in-out;
}

.logout-message {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 16px;
    font-weight: 500;
}

.logout-message i {
    font-size: 18px;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }
    to {
        transform: rotate(360deg);
    }
}

/* DateTime Display Styles */
.header-actions {
    display: flex;
    align-items: center;
    gap: 15px;
}

.datetime-display {
    margin-right: 20px;
    display: flex;
    align-items: center;
}

.date-time {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    padding: 8px 15px;
    border-radius: 25px;
    font-size: 14px;
    font-weight: 500;
    border: 1px solid rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    text-align: center;
    min-width: 180px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.date-time:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

#userIconContainer {
    position: relative;
    display: flex;
    align-items: center;
}

/* Hidden state for user icon - no ghost/transition effects */
#userIconContainer.hidden-icon {
    display: none !important;
    pointer-events: none !important;
    opacity: 0 !important;
    visibility: hidden !important;
    transition: none !important;
}

#userIconContainer.hidden-icon * {
    display: none !important;
    opacity: 0 !important;
    visibility: hidden !important;
    transition: none !important;
}

.user-menu-toggle {
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.user-menu-toggle:hover {
    transform: scale(1.1) rotate(5deg);
    filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
}

.user-menu-toggle:active {
    transform: scale(0.95);
}

.date-time .time {
    display: block;
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 2px;
}

.date-time .date {
    display: block;
    font-size: 12px;
    opacity: 0.9;
}

/* Limited Access Button Styles */
.logo-section .limited-access-btn {
    margin-left: 20px;
    display: flex;
    align-items: center;
}

.logo-section .btn-limited-access {
    background: linear-gradient(135deg, #ff9a56, #ff6b6b);
    color: white;
    border: none;
    padding: 6px 14px;
    border-radius: 18px;
    font-size: 12px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 5px;
    cursor: not-allowed;
    box-shadow: 0 2px 6px rgba(255, 107, 107, 0.3);
    backdrop-filter: blur(10px);
    opacity: 0.9;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    white-space: nowrap;
    vertical-align: middle;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
        box-shadow: 0 2px 6px rgba(255, 107, 107, 0.3);
    }
    50% {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(255, 107, 107, 0.5);
    }
}

.logo-section .btn-limited-access:hover {
    opacity: 1;
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 6px 15px rgba(255, 107, 107, 0.5);
}

.logo-section .btn-limited-access i {
    font-size: 12px;
    animation: wiggle 1.5s ease-in-out infinite;
}

@keyframes wiggle {
    0%, 100% {
        transform: rotate(0deg);
    }
    25% {
        transform: rotate(-10deg);
    }
    75% {
        transform: rotate(10deg);
    }
}

@media (max-width: 768px) {
    .datetime-display {
        margin-right: 10px;
    }
    
    .date-time {
        min-width: 140px;
        padding: 6px 12px;
        font-size: 12px;
    }
    
    .date-time .time {
        font-size: 14px;
    }
    
    .date-time .date {
        font-size: 11px;
    }
    
    .logo-section .limited-access-btn {
        margin-left: 10px;
    }
    
    .logo-section .btn-limited-access {
        padding: 4px 10px;
        font-size: 10px;
        gap: 3px;
    }
    
    .logo-section .btn-limited-access i {
        font-size: 10px;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Handle user icon visibility based on active section (SAS Admin, CD, and Student Organization)
function handleUserIconVisibility() {
    const userIconContainer = document.getElementById('userIconContainer');
    if (!userIconContainer) {
        console.warn('User icon container not found');
        return;
    }
    
    // Check if this is SAS Admin dashboard
    const isSasAdmin = window.location.pathname.includes('/dashboard/admin') || 
                      window.location.pathname.includes('/sas/');
    
    // Check if this is Student Organization dashboard
    const isStudentOrg = window.location.pathname.includes('/dashboard/student-organization') || 
                        window.location.pathname.includes('/organization/accreditation');

    // Check if this is Campus Director dashboard
    const isCd = window.location.pathname.includes('/dashboard/director') || window.location.pathname.includes('/director');
    
    // Check if this is Adviser dashboard
    const isAdviser = window.location.pathname.includes('/dashboard/adviser');
    
    console.log('User icon visibility check:', {
        isSasAdmin,
        isStudentOrg,
        isCd,
        isAdviser,
        pathname: window.location.pathname,
        getCurrentSasSection: typeof getCurrentSasSection,
        getCurrentOrgSection: typeof getCurrentOrgSection,
        getCurrentAdviserSection: typeof getCurrentAdviserSection,
        getCurrentCdSection: typeof getCurrentCdSection
    });
    
    // Helper function to show user icon
    function showUserIcon() {
        userIconContainer.classList.remove('hidden-icon');
        userIconContainer.style.display = 'flex';
        userIconContainer.style.pointerEvents = 'auto';
        userIconContainer.style.opacity = '1';
        userIconContainer.style.visibility = 'visible';
    }
    
    // Helper function to hide user icon completely
    function hideUserIcon() {
        userIconContainer.classList.add('hidden-icon');
        userIconContainer.style.display = 'none';
        userIconContainer.style.pointerEvents = 'none';
        userIconContainer.style.opacity = '0';
        userIconContainer.style.visibility = 'hidden';
    }
    
    if (isSasAdmin) {
        // For SAS Admin, check active section
        const currentSection = (typeof getCurrentSasSection === 'function') ? getCurrentSasSection() : 'dashboard';
        
        if (currentSection === 'dashboard') {
            // Show and enable user icon ONLY on dashboard
            showUserIcon();
        } else {
            // Completely hide and disable user icon on ALL other tabs
            hideUserIcon();
        }
        
        console.log('✓ SAS Admin - Section:', currentSection, '| User icon:', currentSection === 'dashboard' ? 'VISIBLE' : 'HIDDEN');
        
    } else if (isStudentOrg) {
        // For Student Organization, show user icon ONLY on home tab
        const currentOrgSection = (typeof getCurrentOrgSection === 'function') ? getCurrentOrgSection() : 'home';
        
        if (currentOrgSection === 'home' || currentOrgSection === 'dashboard') {
            showUserIcon();
        } else {
            hideUserIcon();
        }
        
        console.log('✓ Student Org - Section:', currentOrgSection, '| User icon:', (currentOrgSection === 'home' || currentOrgSection === 'dashboard') ? 'VISIBLE' : 'HIDDEN');
        
    } else if (isCd) {
        // For Campus Director dashboard, use CD-specific helper to decide
        const currentCdSection = (typeof getCurrentCdSection === 'function') ? getCurrentCdSection() : 'dashboard';

        if (currentCdSection === 'dashboard') {
            showUserIcon();
        } else {
            hideUserIcon();
        }

        console.log('✓ Campus Director - Section:', currentCdSection, '| User icon:', currentCdSection === 'dashboard' ? 'VISIBLE' : 'HIDDEN');

    } else if (isAdviser) {
        // For Adviser dashboard, show user icon ONLY on home tab
        const currentAdviserSection = (typeof getCurrentAdviserSection === 'function') ? getCurrentAdviserSection() : 'home';

        if (currentAdviserSection === 'home') {
            showUserIcon();
        } else {
            hideUserIcon();
        }

        console.log('✓ Adviser - Section:', currentAdviserSection, '| User icon:', currentAdviserSection === 'home' ? 'VISIBLE' : 'HIDDEN');

    } else {
        // For other dashboards, always show the user icon
        showUserIcon();
        console.log('✓ Other dashboard - User icon always VISIBLE');
    }
}

// Set up CSRF token for all AJAX requests
document.addEventListener('DOMContentLoaded', function() {
    // Configure CSRF token
    const token = document.querySelector('meta[name="csrf-token"]');
    if (token) {
        window.Laravel = {
            csrfToken: token.getAttribute('content')
        };
    }

    // Modal overlay click handler
    const modal = document.getElementById('logoutModal');
    if (modal) {
        const overlay = modal.querySelector('.modal-overlay');
        if (overlay) {
            overlay.addEventListener('click', function() {
                closeLogoutModal();
            });
        }
    } else {
        console.error('Logout modal not found in DOM');
    }

    // Initialize and update datetime display
    updateDateTime();
    setInterval(updateDateTime, 1000); // Update every second
    
    // Handle user icon visibility on page load
    // Call immediately and also with delays to ensure proper initialization
    handleUserIconVisibility();
    setTimeout(handleUserIconVisibility, 100);
    setTimeout(handleUserIconVisibility, 300);
    
    // Listen for SAS menu changes
    window.addEventListener('sasMenuChanged', function(event) {
        console.log('sasMenuChanged event received, updating user icon visibility');
        handleUserIconVisibility();
    });
    
    // Listen for Student Organization menu changes
    window.addEventListener('orgMenuChanged', function(event) {
        console.log('orgMenuChanged event received, updating user icon visibility');
        handleUserIconVisibility();
    });

    // Listen for Campus Director menu changes
    window.addEventListener('cdMenuChanged', function(event) {
        console.log('cdMenuChanged event received, updating user icon visibility');
        handleUserIconVisibility();
    });

    // Listen for Adviser menu changes
    window.addEventListener('adviserMenuChanged', function(event) {
        console.log('adviserMenuChanged event received, updating user icon visibility');
        handleUserIconVisibility();
    });

    // When organization receives full accreditation, hide 'Limited Access' badge without reload
    window.addEventListener('orgFullyAccredited', function(event) {
        console.log('orgFullyAccredited event received - hiding limited access badge');
        const limitedBtn = document.querySelector('.btn-limited-access');
        if (limitedBtn) {
            limitedBtn.parentElement.style.display = 'none';
        }
        // Also re-run user icon logic in case of role changes
        handleUserIconVisibility();
    });

    // Make logout functions globally available
    window.confirmLogout = confirmLogout;
    window.closeLogoutModal = closeLogoutModal;
    window.proceedLogout = proceedLogout;
    
    console.log('Dashboard layout initialized, logout functions available:', {
        confirmLogout: typeof window.confirmLogout,
        closeLogoutModal: typeof window.closeLogoutModal,
        proceedLogout: typeof window.proceedLogout,
        modal: !!document.getElementById('logoutModal')
    });
});

function updateDateTime() {
    const now = new Date();
    const dateTimeElement = document.getElementById('currentDateTime');
    
    if (dateTimeElement) {
        const options = {
            weekday: 'short',
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        };
        
        const timeOptions = {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        };
        
        const dateOptions = {
            weekday: 'short',
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        };
        
        const timeString = now.toLocaleTimeString('en-US', timeOptions);
        const dateString = now.toLocaleDateString('en-US', dateOptions);
        
        dateTimeElement.innerHTML = `
            <span class="time">${timeString}</span>
            <span class="date">${dateString}</span>
        `;
    }
}

// ==========================================
// NOTIFICATION DROPDOWN & MODAL SYSTEM
// ==========================================

let notificationDropdownOpen = false;
let notificationsData = null;
let currentFilter = 'all';

// Toggle notification dropdown
function toggleNotificationDropdown() {
    const dropdown = document.getElementById('notificationDropdown');
    
    if (notificationDropdownOpen) {
        closeNotificationDropdown();
    } else {
        dropdown.style.display = 'block';
        notificationDropdownOpen = true;
        loadNotificationDropdown();
    }
}

// Close notification dropdown
function closeNotificationDropdown() {
    const dropdown = document.getElementById('notificationDropdown');
    dropdown.style.display = 'none';
    notificationDropdownOpen = false;
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const container = document.querySelector('.notification-bell-container');
    if (container && !container.contains(event.target) && notificationDropdownOpen) {
        closeNotificationDropdown();
    }
});

// Load notifications into dropdown
async function loadNotificationDropdown() {
    const userType = '<?php echo e(session("user_role", "student")); ?>';
    const userId = '<?php echo e(session("user_id", session("STUD_ID_NUMBER", "guest"))); ?>';
    const body = document.getElementById('notificationDropdownBody');
    
    body.innerHTML = `
        <div class="notification-loading">
            <i class="fas fa-spinner fa-spin"></i>
            <span>Loading...</span>
        </div>
    `;
    
    try {
        const response = await fetch(`/notifications?user_type=${userType}&user_id=${userId}&limit=8`);
        const data = await response.json();
        notificationsData = data;
        
        if (data.success && data.notifications && data.notifications.length > 0) {
            renderNotificationDropdown(data.notifications.slice(0, 5));
            updateNotificationBadgeCount(data.unread_count, data.emergency_count);
        } else {
            body.innerHTML = `
                <div class="no-notifications">
                    <i class="fas fa-bell-slash"></i>
                    <p>No notifications</p>
                    <small>You're all caught up!</small>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error loading notifications:', error);
        body.innerHTML = `
            <div class="no-notifications">
                <i class="fas fa-exclamation-triangle" style="color: #dc3545;"></i>
                <p>Error loading notifications</p>
                <small>Please try again</small>
            </div>
        `;
    }
}

// Render notifications in dropdown
function renderNotificationDropdown(notifications) {
    const body = document.getElementById('notificationDropdownBody');
    
    let html = '';
    notifications.forEach((notification, index) => {
        const sourceColor = notification.source_color || '#007bff';
        const sourceLabel = notification.source_label || 'System';
        const icon = notification.icon || '📋';
        const isEmergency = notification.is_emergency;
        const isRead = notification.read;
        
        let itemClass = 'notification-item';
        if (!isRead) itemClass += ' unread';
        if (isRead) itemClass += ' read';
        if (isEmergency) itemClass += ' emergency';
        
        html += `
            <div class="${itemClass}" data-announcement-id="${notification.id}" onclick="openAnnouncementDetailModal(${index})">
                <div class="notification-item-header">
                    <span class="notification-item-icon">${icon}</span>
                    <span class="notification-item-title">${notification.title}</span>
                    <span class="notification-item-time">${notification.time_ago}</span>
                </div>
                <div class="notification-item-preview">${notification.preview || ''}</div>
                <div class="notification-item-meta">
                    <span class="notification-source-badge" style="background: ${sourceColor}20; color: ${sourceColor};">${sourceLabel}</span>
                    ${isEmergency ? '<span class="notification-urgent-badge">URGENT</span>' : ''}
                </div>
            </div>
        `;
    });
    
    body.innerHTML = html;
}

// Open announcement detail modal
function openAnnouncementDetailModal(index) {
    closeNotificationDropdown();
    
    if (!notificationsData || !notificationsData.notifications || !notificationsData.notifications[index]) {
        console.error('Notification data not found');
        return;
    }
    
    const notification = notificationsData.notifications[index];
    showAnnouncementModal(notification);
}

// Show announcement in modal with like and comment functionality
function showAnnouncementModal(notification) {
    const sourceColor = notification.source_color || '#007bff';
    const sourceLabel = notification.source_label || 'System';
    const icon = notification.icon || '📋';
    const isEmergency = notification.is_emergency;
    const announcementId = notification.id || notification.ANN_ID;
    
    // Create modal overlay
    const modalOverlay = document.createElement('div');
    modalOverlay.className = 'announcement-detail-modal-overlay';
    modalOverlay.id = 'announcementDetailModalOverlay';
    modalOverlay.onclick = function(e) {
        if (e.target === modalOverlay) closeAnnouncementDetailModal();
    };
    
    modalOverlay.innerHTML = `
        <div class="announcement-detail-modal">
            <div class="announcement-detail-header" style="background: ${isEmergency ? 'linear-gradient(135deg, #dc3545 0%, #c82333 100%)' : 'linear-gradient(135deg, #002766 0%, #004085 100%)'};">
                <div class="announcement-header-content">
                    <span class="announcement-icon">${icon}</span>
                    <div class="announcement-header-info">
                        <h3>${notification.title || 'Announcement'}</h3>
                        <div class="announcement-meta">
                            <span class="source-badge" style="background: rgba(255,255,255,0.2);">${sourceLabel}</span>
                            ${isEmergency ? '<span class="urgent-badge">🚨 URGENT</span>' : ''}
                            <span class="time-badge"><i class="fas fa-clock"></i> ${notification.time_ago || ''}</span>
                        </div>
                    </div>
                </div>
                <button class="announcement-close-btn" onclick="closeAnnouncementDetailModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="announcement-detail-body">
                <div class="announcement-content">
                    ${notification.message || notification.preview || 'No content available.'}
                </div>
                <div class="announcement-footer-info">
                    <div class="info-item">
                        <i class="fas fa-user"></i>
                        <span>Posted by: ${notification.created_by || sourceLabel}</span>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-calendar"></i>
                        <span>${notification.date || ''}</span>
                    </div>
                </div>
                
                <!-- Like and Comment Section -->
                <div class="announcement-engagement" data-announcement-id="${announcementId}">
                    <div class="engagement-actions">
                        <button class="like-btn" id="likeBtn-${announcementId}" onclick="toggleAnnouncementLike('${announcementId}')">
                            <i class="far fa-heart" id="likeIcon-${announcementId}"></i>
                            <span id="likeCount-${announcementId}">0</span> Likes
                        </button>
                        <button class="comment-toggle-btn" onclick="toggleCommentSection('${announcementId}')">
                            <i class="far fa-comment"></i>
                            <span id="commentCount-${announcementId}">0</span> Comments
                        </button>
                    </div>
                    
                    <!-- Comments Section (hidden by default) -->
                    <div class="comments-section" id="commentsSection-${announcementId}" style="display: none;">
                        <div class="comment-input-wrapper">
                            <textarea 
                                id="commentInput-${announcementId}" 
                                class="comment-input" 
                                placeholder="Write a comment... (will be posted as Anonymous User)"
                                maxlength="1000"
                            ></textarea>
                            <button class="comment-submit-btn" onclick="submitComment('${announcementId}')">
                                <i class="fas fa-paper-plane"></i> Post
                            </button>
                        </div>
                        <div class="comments-list" id="commentsList-${announcementId}">
                            <div class="loading-comments">
                                <i class="fas fa-spinner fa-spin"></i> Loading comments...
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="announcement-detail-footer">
                <button class="btn-close-announcement" onclick="closeAnnouncementDetailModal()">
                    <i class="fas fa-check"></i> Got it
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modalOverlay);
    document.body.style.overflow = 'hidden';
    
    // Mark announcement as read
    markAnnouncementAsRead(announcementId);
    
    // Load likes count
    loadAnnouncementLikes(announcementId);
    loadAnnouncementComments(announcementId);
}

// Toggle like on announcement
async function toggleAnnouncementLike(announcementId) {
    const likeBtn = document.getElementById(`likeBtn-${announcementId}`);
    const likeIcon = document.getElementById(`likeIcon-${announcementId}`);
    const likeCount = document.getElementById(`likeCount-${announcementId}`);
    
    try {
        likeBtn.disabled = true;
        
        const response = await fetch(`/announcements/${announcementId}/like`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            if (data.liked) {
                likeIcon.className = 'fas fa-heart';
                likeBtn.classList.add('liked');
            } else {
                likeIcon.className = 'far fa-heart';
                likeBtn.classList.remove('liked');
            }
            likeCount.textContent = data.likes_count;
        }
    } catch (error) {
        console.error('Error toggling like:', error);
    } finally {
        likeBtn.disabled = false;
    }
}

// Load likes for announcement
async function loadAnnouncementLikes(announcementId) {
    try {
        const response = await fetch(`/announcements/${announcementId}/like`);
        const data = await response.json();
        
        if (data.success) {
            const likeCount = document.getElementById(`likeCount-${announcementId}`);
            const likeIcon = document.getElementById(`likeIcon-${announcementId}`);
            const likeBtn = document.getElementById(`likeBtn-${announcementId}`);
            
            if (likeCount) likeCount.textContent = data.likes_count;
            if (data.liked && likeIcon && likeBtn) {
                likeIcon.className = 'fas fa-heart';
                likeBtn.classList.add('liked');
            }
        }
    } catch (error) {
        console.error('Error loading likes:', error);
    }
}

// Toggle comment section visibility
function toggleCommentSection(announcementId) {
    const section = document.getElementById(`commentsSection-${announcementId}`);
    if (section.style.display === 'none') {
        section.style.display = 'block';
        loadAnnouncementComments(announcementId);
    } else {
        section.style.display = 'none';
    }
}

// Load comments for announcement
async function loadAnnouncementComments(announcementId) {
    const commentsList = document.getElementById(`commentsList-${announcementId}`);
    const commentCount = document.getElementById(`commentCount-${announcementId}`);
    
    try {
        const response = await fetch(`/announcements/${announcementId}/comments`);
        const data = await response.json();
        
        if (data.success) {
            commentCount.textContent = data.total;
            
            if (data.comments.length === 0) {
                commentsList.innerHTML = `
                    <div class="no-comments">
                        <i class="far fa-comment-dots"></i>
                        <p>No comments yet. Be the first to comment!</p>
                    </div>
                `;
            } else {
                commentsList.innerHTML = data.comments.map(comment => `
                    <div class="comment-item">
                        <div class="comment-avatar">
                            <i class="fas fa-user-secret"></i>
                        </div>
                        <div class="comment-content">
                            <div class="comment-header">
                                <span class="comment-author">${comment.user_name}</span>
                                <span class="comment-time" title="${comment.created_at_full}">${comment.created_at}</span>
                            </div>
                            <div class="comment-text">${escapeHtml(comment.comment)}</div>
                        </div>
                    </div>
                `).join('');
            }
        }
    } catch (error) {
        console.error('Error loading comments:', error);
        commentsList.innerHTML = '<div class="error-loading">Failed to load comments</div>';
    }
}

// Submit a comment
async function submitComment(announcementId) {
    const input = document.getElementById(`commentInput-${announcementId}`);
    const comment = input.value.trim();
    
    if (!comment) {
        alert('Please enter a comment');
        return;
    }
    
    try {
        const response = await fetch(`/announcements/${announcementId}/comments`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ comment })
        });
        
        const data = await response.json();
        
        if (data.success) {
            input.value = '';
            // Reload comments
            loadAnnouncementComments(announcementId);
            // Update count
            const commentCount = document.getElementById(`commentCount-${announcementId}`);
            commentCount.textContent = data.comments_count;
        } else {
            alert(data.message || 'Failed to post comment');
        }
    } catch (error) {
        console.error('Error posting comment:', error);
        alert('Failed to post comment. Please try again.');
    }
}

// Helper function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Mark announcement as read
async function markAnnouncementAsRead(announcementId) {
    try {
        const response = await fetch(`/announcements/${announcementId}/read`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Update local notifications data
            if (notificationsData && notificationsData.notifications) {
                const notification = notificationsData.notifications.find(n => 
                    n.id == announcementId || n.announcement_id == announcementId
                );
                if (notification) {
                    notification.read = true;
                    notification.is_read = true;
                }
            }
            
            // Update UI to show as read
            const notificationItems = document.querySelectorAll(`[data-announcement-id="${announcementId}"]`);
            notificationItems.forEach(item => {
                item.classList.add('read');
                item.classList.remove('unread');
            });
            
            // Update notification badge count
            updateUnreadBadge();
        }
    } catch (error) {
        console.error('Error marking as read:', error);
    }
}

// Update unread notification badge
async function updateUnreadBadge() {
    if (!notificationsData || !notificationsData.notifications) return;
    
    try {
        const announcementIds = notificationsData.notifications
            .filter(n => n.id && !n.id.toString().startsWith('event_') && !n.id.toString().startsWith('maint_'))
            .map(n => n.id);
        
        if (announcementIds.length === 0) return;
        
        const response = await fetch('/announcements/read-status', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ ids: announcementIds })
        });
        
        const data = await response.json();
        
        if (data.success) {
            const readIds = data.read_ids || [];
            const unreadCount = announcementIds.filter(id => !readIds.includes(id.toString()) && !readIds.includes(id)).length;
            
            // Update badge
            const badge = document.querySelector('.notification-bell .notification-badge');
            if (badge) {
                badge.textContent = unreadCount;
                badge.style.display = unreadCount > 0 ? 'flex' : 'none';
            }
        }
    } catch (error) {
        console.error('Error updating unread badge:', error);
    }
}

// Close announcement detail modal
function closeAnnouncementDetailModal() {
    const modal = document.getElementById('announcementDetailModalOverlay');
    if (modal) {
        modal.remove();
        document.body.style.overflow = '';
    }
}

// Handle notification click (legacy - now opens modal)
function handleNotificationClick(notificationId, link) {
    closeNotificationDropdown();
    // Find notification by ID and show modal
    if (notificationsData && notificationsData.notifications) {
        const notification = notificationsData.notifications.find(n => n.id == notificationId || n.id == 'event_' + notificationId || n.id == 'maint_' + notificationId);
        if (notification) {
            showAnnouncementModal(notification);
            return;
        }
    }
    // Fallback to link if notification not found
    if (link && !link.includes('/announcements/')) {
        window.location.href = link;
    }
}

// Refresh notification dropdown
function refreshNotificationDropdown() {
    const refreshIcon = document.getElementById('refreshIcon');
    refreshIcon.classList.add('fa-spin');
    
    loadNotificationDropdown().finally(() => {
        setTimeout(() => {
            refreshIcon.classList.remove('fa-spin');
        }, 500);
    });
}

// Mark all as read
async function markAllAsRead() {
    const userType = '<?php echo e(session("user_role", "student")); ?>';
    const userId = '<?php echo e(session("user_id", session("STUD_ID_NUMBER", "guest"))); ?>';
    
    try {
        const response = await fetch('/notifications/mark-all-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify({ user_type: userType, user_id: userId })
        });
        
        if (response.ok) {
            updateNotificationBadgeCount(0, 0);
            loadNotificationDropdown();
        }
    } catch (error) {
        console.error('Error marking all as read:', error);
    }
}

// Open All Notifications Modal
async function openAllNotificationsModal() {
    closeNotificationDropdown();
    
    const userType = '<?php echo e(session("user_role", "student")); ?>';
    const userId = '<?php echo e(session("user_id", session("STUD_ID_NUMBER", "guest"))); ?>';
    
    // Create modal overlay
    const modalOverlay = document.createElement('div');
    modalOverlay.className = 'notifications-modal-overlay';
    modalOverlay.id = 'notificationsModalOverlay';
    modalOverlay.onclick = function(e) {
        if (e.target === modalOverlay) closeAllNotificationsModal();
    };
    
    modalOverlay.innerHTML = `
        <div class="notifications-modal">
            <div class="notifications-modal-header">
                <h3><i class="fas fa-bell"></i> All Notifications</h3>
                <button class="notifications-modal-close" onclick="closeAllNotificationsModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="notifications-modal-stats" id="modalStats">
                <span class="stat-badge total"><i class="fas fa-list"></i> Loading...</span>
            </div>
            <div class="notifications-modal-filters" id="modalFilters">
                <button class="filter-btn active" data-filter="all" onclick="filterModalNotifications('all')">
                    <i class="fas fa-inbox"></i> All
                </button>
                <button class="filter-btn" data-filter="unread" onclick="filterModalNotifications('unread')">
                    <i class="fas fa-envelope"></i> Unread
                </button>
                <button class="filter-btn" data-filter="emergency" onclick="filterModalNotifications('emergency')">
                    <i class="fas fa-exclamation-circle"></i> Urgent
                </button>
                <button class="filter-btn" data-filter="sas" onclick="filterModalNotifications('sas')">
                    <i class="fas fa-bullhorn"></i> SAS
                </button>
                <button class="filter-btn" data-filter="student_org" onclick="filterModalNotifications('student_org')">
                    <i class="fas fa-users"></i> Organizations
                </button>
                <button class="filter-btn" data-filter="it_admin" onclick="filterModalNotifications('it_admin')">
                    <i class="fas fa-cog"></i> IT Admin
                </button>
                <button class="filter-btn" data-filter="events" onclick="filterModalNotifications('events')">
                    <i class="fas fa-calendar"></i> Events
                </button>
            </div>
            <div class="notifications-modal-body" id="modalBody">
                <div class="notification-loading">
                    <i class="fas fa-spinner fa-spin"></i>
                    <span>Loading all notifications...</span>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modalOverlay);
    document.body.style.overflow = 'hidden';
    
    // Fetch all notifications
    try {
        const response = await fetch(`/notifications?user_type=${userType}&user_id=${userId}&limit=50`);
        const data = await response.json();
        notificationsData = data;
        
        // Update stats
        updateModalStats(data);
        
        // Render notifications
        if (data.success && data.notifications && data.notifications.length > 0) {
            renderModalNotifications(data.notifications);
        } else {
            document.getElementById('modalBody').innerHTML = `
                <div class="no-notifications" style="padding: 60px 20px;">
                    <i class="fas fa-bell-slash"></i>
                    <p>No notifications found</p>
                    <small>You're all caught up!</small>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error loading all notifications:', error);
        document.getElementById('modalBody').innerHTML = `
            <div class="no-notifications" style="padding: 60px 20px;">
                <i class="fas fa-exclamation-triangle" style="color: #dc3545;"></i>
                <p>Error loading notifications</p>
                <small>Please try again later</small>
            </div>
        `;
    }
}

// Update modal stats
function updateModalStats(data) {
    const stats = document.getElementById('modalStats');
    if (!stats) return;
    
    const total = data.total_count || 0;
    const unread = data.unread_count || 0;
    const emergency = data.emergency_count || 0;
    const events = data.event_count || 0;
    
    stats.innerHTML = `
        <span class="stat-badge total"><i class="fas fa-list"></i> ${total} Total</span>
        ${unread > 0 ? `<span class="stat-badge unread"><i class="fas fa-envelope"></i> ${unread} Unread</span>` : ''}
        ${emergency > 0 ? `<span class="stat-badge urgent"><i class="fas fa-exclamation-circle"></i> ${emergency} Urgent</span>` : ''}
        ${events > 0 ? `<span class="stat-badge events"><i class="fas fa-calendar"></i> ${events} Events</span>` : ''}
    `;
}

// Render notifications in modal
function renderModalNotifications(notifications) {
    const body = document.getElementById('modalBody');
    if (!body) return;
    
    if (notifications.length === 0) {
        body.innerHTML = `
            <div class="no-notifications" style="padding: 60px 20px;">
                <i class="fas fa-filter"></i>
                <p>No notifications match this filter</p>
            </div>
        `;
        return;
    }
    
    let html = '';
    notifications.forEach((notification, index) => {
        const sourceColor = notification.source_color || '#007bff';
        const sourceLabel = notification.source_label || 'System';
        const icon = notification.icon || '📋';
        const isEmergency = notification.is_emergency;
        const isUnread = !notification.read;
        
        let itemClass = 'notification-item';
        if (isUnread) itemClass += ' unread';
        if (isEmergency) itemClass += ' emergency';
        
        html += `
            <div class="${itemClass}" onclick="openAnnouncementFromModal(${index})">
                <div class="notification-item-header">
                    <span class="notification-item-icon">${icon}</span>
                    <span class="notification-item-title">${notification.title}</span>
                    <span class="notification-item-time">${notification.time_ago}</span>
                </div>
                <div class="notification-item-preview">${notification.preview || ''}</div>
                <div class="notification-item-meta">
                    <span class="notification-source-badge" style="background: ${sourceColor}20; color: ${sourceColor};">${sourceLabel}</span>
                    ${isEmergency ? '<span class="notification-urgent-badge">URGENT</span>' : ''}
                    <span style="font-size: 11px; color: #999; margin-left: auto;">${notification.date_short || ''}</span>
                </div>
            </div>
        `;
    });
    
    body.innerHTML = html;
}

// Open announcement from modal list
function openAnnouncementFromModal(index) {
    let notifications = notificationsData.notifications;
    
    // Apply current filter to get correct index
    if (currentFilter !== 'all' && notificationsData && notificationsData.notifications) {
        switch(currentFilter) {
            case 'unread':
                notifications = notifications.filter(n => !n.read);
                break;
            case 'emergency':
                notifications = notifications.filter(n => n.is_emergency);
                break;
            case 'sas':
                notifications = notifications.filter(n => n.source === 'sas');
                break;
            case 'student_org':
                notifications = notifications.filter(n => n.source === 'student_org' || n.notification_type === 'org_announcement');
                break;
            case 'it_admin':
                notifications = notifications.filter(n => n.source === 'it_admin' || n.notification_type === 'maintenance');
                break;
            case 'events':
                notifications = notifications.filter(n => n.notification_type === 'event' || n.type === 'event');
                break;
        }
    }
    
    if (notifications && notifications[index]) {
        closeAllNotificationsModal();
        showAnnouncementModal(notifications[index]);
    }
}

// Filter modal notifications
function filterModalNotifications(filter) {
    currentFilter = filter;
    
    // Update active button
    document.querySelectorAll('.notifications-modal-filters .filter-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.filter === filter) {
            btn.classList.add('active');
        }
    });
    
    if (!notificationsData || !notificationsData.notifications) return;
    
    let filtered = notificationsData.notifications;
    
    switch(filter) {
        case 'unread':
            filtered = filtered.filter(n => !n.read);
            break;
        case 'emergency':
            filtered = filtered.filter(n => n.is_emergency);
            break;
        case 'sas':
            filtered = filtered.filter(n => n.source === 'sas');
            break;
        case 'student_org':
            filtered = filtered.filter(n => n.source === 'student_org' || n.notification_type === 'org_announcement');
            break;
        case 'it_admin':
            filtered = filtered.filter(n => n.source === 'it_admin' || n.notification_type === 'maintenance');
            break;
        case 'events':
            filtered = filtered.filter(n => n.notification_type === 'event' || n.type === 'event');
            break;
    }
    
    renderModalNotifications(filtered);
}

// Handle modal notification click (legacy - now opens detail modal)
function handleModalNotificationClick(notificationId, link) {
    // Find notification by ID and show detail modal
    if (notificationsData && notificationsData.notifications) {
        const notification = notificationsData.notifications.find(n => n.id == notificationId || n.id == 'event_' + notificationId || n.id == 'maint_' + notificationId);
        if (notification) {
            closeAllNotificationsModal();
            showAnnouncementModal(notification);
            return;
        }
    }
    // Fallback to link if notification not found and it's not an announcement link
    closeAllNotificationsModal();
    if (link && !link.includes('/announcements/')) {
        window.location.href = link;
    }
}

// Close all notifications modal
function closeAllNotificationsModal() {
    const modal = document.getElementById('notificationsModalOverlay');
    if (modal) {
        modal.remove();
        document.body.style.overflow = '';
    }
}

// Function to update notification badge count in header
function updateNotificationBadgeCount(unreadCount, emergencyCount = 0) {
    const badge = document.getElementById('headerNotificationBadge') || 
                  document.querySelector('.notification-bell .notification-badge');
    if (badge) {
        if (unreadCount > 0) {
            badge.style.display = 'block';
            badge.textContent = unreadCount > 99 ? '99+' : unreadCount;
            if (emergencyCount > 0) {
                badge.style.background = '#dc3545';
                badge.style.animation = 'pulse 1s infinite';
            } else {
                badge.style.background = '#dc3545';
                badge.style.animation = 'pulse 2s infinite';
            }
        } else {
            badge.style.display = 'none';
        }
    }
}

// Auto-load notification count on page load
document.addEventListener('DOMContentLoaded', function() {
    loadNotificationCount();
    setInterval(loadNotificationCount, 60000);
});

// Load notification count
async function loadNotificationCount() {
    const userType = '<?php echo e(session("user_role", "student")); ?>';
    const userId = '<?php echo e(session("user_id", session("STUD_ID_NUMBER", "guest"))); ?>';
    
    try {
        const response = await fetch(`/notifications/counts?user_type=${userType}&user_id=${userId}`);
        const data = await response.json();
        
        if (data.success) {
            updateNotificationBadgeCount(data.unread_count, data.emergency_count);
        }
    } catch (error) {
        console.error('Error loading notification count:', error);
    }
}

// ==========================================
// END NOTIFICATION SYSTEM
// ==========================================

function confirmLogout() {
    console.log('confirmLogout called');
    const modal = document.getElementById('logoutModal');
    if (modal) {
        modal.classList.add('show');
        modal.style.display = 'flex';
        console.log('Modal shown');
    } else {
        console.error('Logout modal element not found');
    }
}

function closeLogoutModal() {
    console.log('closeLogoutModal called');
    const modal = document.getElementById('logoutModal');
    if (modal) {
        modal.classList.remove('show');
        modal.style.display = 'none';
        console.log('Modal hidden');
    }
}

function proceedLogout() {
    console.log('Proceeding with logout...');
    
    // Close modal and show loading status
    closeLogoutModal();
    showLogoutStatus();
    
    // Use fetch API for a more reliable logout with enhanced error handling
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    
    if (!csrfToken) {
        console.error('CSRF token not found');
        attemptLogoutWithRefresh();
        return;
    }
    
    fetch('<?php echo e(route("logout")); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: '_token=' + encodeURIComponent(csrfToken.getAttribute('content'))
    })
    .then(response => {
        if (response.ok || response.redirected) {
            console.log('Logout successful, redirecting...');
            // Logout successful, redirect to login
            window.location.href = '<?php echo e(route("login")); ?>';
        } else if (response.status === 419) {
            // CSRF token expired, try to refresh and logout again
            console.log('CSRF token expired, attempting refresh...');
            attemptLogoutWithRefresh();
        } else {
            throw new Error('Logout failed with status: ' + response.status);
        }
    })
    .catch(error => {
        console.error('Logout fetch error:', error);
        attemptLogoutWithRefresh();
    });
}

function showLogoutStatus() {
    const statusDiv = document.getElementById('logoutStatus');
    if (statusDiv) {
        statusDiv.style.display = 'block';
        console.log('Logout status shown');
    }
}

function hideLogoutStatus() {
    const statusDiv = document.getElementById('logoutStatus');
    if (statusDiv) {
        statusDiv.style.display = 'none';
        console.log('Logout status hidden');
    }
}

function attemptLogoutWithRefresh() {
    console.log('Attempting logout with CSRF refresh...');
    
    // Try to refresh CSRF token first
    fetch('/refresh-csrf', {
        method: 'GET',
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        if (data.token) {
            console.log('CSRF token refreshed, retrying logout...');
            // Update meta tag
            const metaTag = document.querySelector('meta[name="csrf-token"]');
            if (metaTag) {
                metaTag.setAttribute('content', data.token);
            }
            
            // Update form token
            const formTokenInput = document.querySelector('#logoutForm input[name="_token"]');
            if (formTokenInput) {
                formTokenInput.value = data.token;
            }
            
            // Retry logout with new token
            retryLogout(data.token);
        } else {
            console.log('Failed to refresh CSRF token, using form fallback');
            fallbackFormLogout();
        }
    })
    .catch(error => {
        console.error('CSRF refresh failed:', error);
        fallbackFormLogout();
    });
}

function retryLogout(token) {
    fetch('<?php echo e(route("logout")); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': token,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: '_token=' + encodeURIComponent(token)
    })
    .then(response => {
        if (response.ok || response.redirected) {
            console.log('Retry logout successful');
            window.location.href = '<?php echo e(route("login")); ?>';
        } else {
            throw new Error('Retry logout failed');
        }
    })
    .catch(error => {
        console.error('Retry logout failed:', error);
        fallbackFormLogout();
    });
}

function fallbackFormLogout() {
    console.log('Using form submission fallback');
    hideLogoutStatus();
    
    // Try direct navigation first
    try {
        window.location.href = '<?php echo e(route("login")); ?>';
    } catch (error) {
        console.error('Direct navigation failed:', error);
        
        // Last resort: form submission
        const form = document.getElementById('logoutForm');
        if (form) {
            form.submit();
        } else {
            console.error('No logout form found, manual redirect required');
            alert('Session expired. Please navigate to the login page manually.');
        }
    }
}

// User menu item handlers
function handleUserProfile(event) {
    console.log('User Profile clicked - function executed');
    if (event) {
        event.stopPropagation();
        event.preventDefault();
    }
    
    // Close the user menu
    const userMenu = document.querySelector('.user-menu');
    if (userMenu) userMenu.classList.add('hidden');
    
    // Show the User Profile modal
    openUserProfileModal();
}

function handleSecurity(event) {
    console.log('Security & Privacy clicked - function executed');
    if (event) {
        event.stopPropagation();
        event.preventDefault();
    }
    
    // Close the user menu
    const userMenu = document.querySelector('.user-menu');
    if (userMenu) userMenu.classList.add('hidden');
    
    // Show the Security modal
    openSecurityModal();
}

function handleFAQ(event) {
    console.log('FAQ clicked - function executed');
    if (event) {
        event.stopPropagation();
        event.preventDefault();
    }
    
    // Close the user menu
    const userMenu = document.querySelector('.user-menu');
    if (userMenu) userMenu.classList.add('hidden');
    
    // Show the FAQ modal
    openFAQModal();
}

// User Profile Modal Functions
function openUserProfileModal() {
    const modal = document.getElementById('userProfileModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Fetch and update profile data
        fetchProfileData();
    }
}

function closeUserProfileModal() {
    const modal = document.getElementById('userProfileModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
}

async function fetchProfileData() {
    try {
        const response = await fetch('<?php echo e(route("profile.index")); ?>', {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const data = await response.json();
        
        if (data.success && data.profile) {
            const profile = data.profile;
            
            // Update profile fields
            if (profile.user) {
                document.getElementById('profileFullName').textContent = profile.user.complete_name || 'N/A';
                document.getElementById('profileUsername').textContent = profile.user.username || 'N/A';
                document.getElementById('profileEmail').textContent = profile.user.email || 'N/A';
            } else if (profile.organization) {
                document.getElementById('profileFullName').textContent = profile.organization.name || 'N/A';
                document.getElementById('profileUsername').textContent = profile.organization.abbreviation || 'N/A';
                document.getElementById('profileEmail').textContent = profile.organization.email || 'N/A';
            }
            
            document.getElementById('profileRole').textContent = profile.role_display || profile.role || 'User';
        }
    } catch (error) {
        console.error('Error fetching profile data:', error);
    }
}

// Security Modal Functions
function openSecurityModal() {
    const modal = document.getElementById('securityModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Load security settings
        loadSecuritySettings();
    }
}

function closeSecurityModal() {
    const modal = document.getElementById('securityModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
        
        // Reset forms
        hideAllSecurityForms();
    }
}

async function loadSecuritySettings() {
    try {
        // Load 2FA status
        const twoFAResponse = await fetch('<?php echo e(route("settings.2fa")); ?>', {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const twoFAData = await twoFAResponse.json();
        
        const toggle2FA = document.getElementById('toggle2FA');
        if (toggle2FA && twoFAData.success) {
            toggle2FA.checked = twoFAData.two_factor_enabled;
            if (twoFAData.two_factor_enabled) {
                document.getElementById('twoFADisableForm').style.display = 'block';
            }
        }
        
        // Load PIN status (if available)
        const togglePIN = document.getElementById('togglePIN');
        if (togglePIN) {
            try {
                const pinResponse = await fetch('<?php echo e(route("settings.pin")); ?>', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const pinData = await pinResponse.json();
                
                if (pinData.success) {
                    togglePIN.checked = pinData.pin_enabled;
                    if (pinData.pin_enabled) {
                        document.getElementById('pinDisableForm').style.display = 'block';
                    }
                }
            } catch (e) {
                console.log('PIN settings not available for this user');
            }
        }
    } catch (error) {
        console.error('Error loading security settings:', error);
    }
}

function hideAllSecurityForms() {
    const forms = ['twoFASetupForm', 'twoFAVerifyForm', 'twoFADisableForm', 'pinSetupForm', 'pinDisableForm'];
    forms.forEach(formId => {
        const form = document.getElementById(formId);
        if (form) form.style.display = 'none';
    });
}

function handle2FAToggle(checkbox) {
    hideAllSecurityForms();
    
    if (checkbox.checked) {
        document.getElementById('twoFASetupForm').style.display = 'block';
    } else {
        document.getElementById('twoFADisableForm').style.display = 'block';
    }
}

async function initiate2FASetup() {
    const email = document.getElementById('twoFAEmail').value;
    
    if (!email) {
        showNotification('error', 'Please enter your email address');
        return;
    }
    
    try {
        const response = await fetch('<?php echo e(route("settings.2fa.enable")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ email: email })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', data.message);
            document.getElementById('twoFASetupForm').style.display = 'none';
            document.getElementById('twoFAVerifyForm').style.display = 'block';
        } else {
            showNotification('error', data.message || 'Failed to send verification code');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('error', 'Failed to send verification code');
    }
}

async function verify2FACode() {
    const code = document.getElementById('twoFACode').value;
    const email = document.getElementById('twoFAEmail').value;
    
    if (!code || code.length !== 6) {
        showNotification('error', 'Please enter a valid 6-digit code');
        return;
    }
    
    try {
        const response = await fetch('<?php echo e(route("settings.2fa.verify")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ otp: code, email: email })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', data.message);
            document.getElementById('twoFAVerifyForm').style.display = 'none';
            document.getElementById('twoFADisableForm').style.display = 'block';
        } else {
            showNotification('error', data.message || 'Invalid verification code');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('error', 'Failed to verify code');
    }
}

async function disable2FA() {
    const password = document.getElementById('disable2FAPassword').value;
    
    if (!password) {
        showNotification('error', 'Please enter your password');
        return;
    }
    
    try {
        const response = await fetch('<?php echo e(route("settings.2fa.disable")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ password: password })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', data.message);
            document.getElementById('toggle2FA').checked = false;
            document.getElementById('twoFADisableForm').style.display = 'none';
            document.getElementById('disable2FAPassword').value = '';
        } else {
            showNotification('error', data.message || 'Failed to disable 2FA');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('error', 'Failed to disable 2FA');
    }
}

function handlePINToggle(checkbox) {
    hideAllSecurityForms();
    
    // Keep 2FA forms in their state
    loadSecuritySettings();
    
    if (checkbox.checked) {
        document.getElementById('pinSetupForm').style.display = 'block';
    } else {
        document.getElementById('pinDisableForm').style.display = 'block';
    }
}

async function setupApprovalPin() {
    const pin = document.getElementById('newPin').value;
    const confirmPin = document.getElementById('confirmPin').value;
    
    if (!pin || pin.length !== 6 || !/^\d+$/.test(pin)) {
        showNotification('error', 'Please enter a valid 6-digit PIN (numbers only)');
        return;
    }
    
    if (pin !== confirmPin) {
        showNotification('error', 'PINs do not match');
        return;
    }
    
    try {
        const response = await fetch('<?php echo e(route("settings.pin.setup")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ pin: pin, confirm_pin: confirmPin })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', data.message);
            document.getElementById('pinSetupForm').style.display = 'none';
            document.getElementById('pinDisableForm').style.display = 'block';
            document.getElementById('newPin').value = '';
            document.getElementById('confirmPin').value = '';
        } else {
            showNotification('error', data.message || 'Failed to set up PIN');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('error', 'Failed to set up PIN');
    }
}

async function disableApprovalPin() {
    const pin = document.getElementById('currentPinDisable').value;
    
    if (!pin || pin.length !== 6) {
        showNotification('error', 'Please enter your current 6-digit PIN');
        return;
    }
    
    try {
        const response = await fetch('<?php echo e(route("settings.pin.disable")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ pin: pin })
        });
        
        const data = await response.json();
        
        if (data.success) {
            showNotification('success', data.message);
            document.getElementById('togglePIN').checked = false;
            document.getElementById('pinDisableForm').style.display = 'none';
            document.getElementById('currentPinDisable').value = '';
        } else {
            showNotification('error', data.message || 'Failed to disable PIN');
        }
    } catch (error) {
        console.error('Error:', error);
        showNotification('error', 'Failed to disable PIN');
    }
}

// FAQ Modal Functions
function openFAQModal() {
    const modal = document.getElementById('faqModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closeFAQModal() {
    const modal = document.getElementById('faqModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
}

function toggleFAQ(element) {
    const faqItem = element.closest('.faq-item');
    const isActive = faqItem.classList.contains('active');
    
    // Close all FAQ items
    document.querySelectorAll('.faq-item').forEach(item => {
        item.classList.remove('active');
    });
    
    // Open clicked item if it wasn't active
    if (!isActive) {
        faqItem.classList.add('active');
    }
}

// Show notification helper
function showNotification(type, message) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: type,
            title: type === 'success' ? 'Success!' : 'Error',
            text: message,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    } else {
        alert(message);
    }
}

// Close modals on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeUserProfileModal();
        closeSecurityModal();
        closeFAQModal();
    }
});

</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\orgsync-laravel (ver.3.0.1)\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>
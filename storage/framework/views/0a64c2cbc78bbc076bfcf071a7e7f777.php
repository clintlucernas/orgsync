

<?php $__env->startSection('title', 'Login - OrgSync+'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=League+Spartan:wght@600;700&display=swap');
    
    body {
        margin: 0;
        font-family: 'League Spartan', Arial, sans-serif;
        overflow: hidden;
    }

    .background {
        position: fixed;
        background-image: url('<?php echo e(asset('images/CTU_BG.jpg')); ?>');
        background-repeat: no-repeat;
        background-position: center center;
        background-attachment: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        filter: blur(4px);
        z-index: -1;
    }

    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        flex-direction: column;
        position: relative;
    }

    .login-logo {
        width: 200px;
        opacity: 0;
        transform: scale(0.5);
        animation: popIn 1s ease forwards;
        position: relative;
        z-index: 2;
        filter: drop-shadow(0 6px 12px rgba(0, 0, 0, 0.4));
        transition: all 0.8s ease-in-out;
    }

    @keyframes popIn {
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .login-box {
        background: #002b5c;
        padding: 30px;
        border-radius: 20px;
        text-align: center;
        width: 380px;
        color: white;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
        opacity: 0;
        transform: translateY(-5px);
        animation: dropDown 0.8s ease forwards;
        animation-delay: 1.2s;
        margin-top: -40px;
        position: relative;
        z-index: 1;
    }

    @keyframes dropDown {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-box h2 {
        margin: 50px 0 20px 0;
        font-size: 20px;
        font-family: 'League Spartan', sans-serif;
        letter-spacing: 1px;
    }

    .highlight {
        color: #f85a00;
    }

    .input-field {
        margin-bottom: 20px;
        text-align: left;
    }

    .input-field label {
        display: block;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .input-field input {
        width: 94%;
        padding: 10px;
        border: none;
        border-radius: 20px;
        background: #d3d3d3;
        outline: none;
        font-size: 16px; /* Prevents auto-zoom on mobile */
    }

    .password-container {
        position: relative;
    }

    .password-toggle {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #666;
        user-select: none;
        transition: color 0.3s ease;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .password-toggle:hover {
        color: #002b5c;
    }

    .password-toggle svg {
        width: 20px;
        height: 20px;
        fill: currentColor;
        transition: fill 0.3s ease;
    }

    .password-field {
        width: 88% !important;
        padding-right: 40px !important;
    }

    .input-field span {
        font-size: 12px;
        color: rgb(162, 255, 0);
        display: block;
        margin-top: 5px;
    }

    .login-btn {
        width: 46%;
        padding: 10px;
        border: 4px solid rgb(255, 255, 255);
        border-radius: 20px;
        background: #002b5c;
        color: white;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s, border-color 0.2s;
    }

    .login-btn:hover {
        background: #1e40af;
        border-color: rgba(255, 255, 255, 0.36);
    }

    /* Organization Login Info Section */
    .org-login-info {
        margin-top: 20px;
        padding-top: 15px;
        border-top: 1px solid rgba(255, 255, 255, 0.2);
    }

    .org-info-divider {
        text-align: center;
        margin-bottom: 12px;
    }

    .org-info-divider span {
        background: #002b5c;
        padding: 0 10px;
        font-size: 11px;
        color: rgba(255, 255, 255, 0.7);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .org-info-text {
        font-size: 12px;
        color: rgba(255, 255, 255, 0.85);
        text-align: center;
        margin-bottom: 12px;
        line-height: 1.5;
    }

    .org-info-text i {
        color: #17a2b8;
        margin-right: 5px;
    }

    .accreditation-portal-link {
        display: block;
        padding: 10px 15px;
        background: linear-gradient(135deg, #f85a00 0%, #ff8a00 100%);
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 3px 10px rgba(248, 90, 0, 0.3);
    }

    .accreditation-portal-link:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(248, 90, 0, 0.4);
    }

    .accreditation-portal-link i {
        margin-right: 8px;
    }

    .home-icon {
        position: absolute;
        top: 20px;
        left: 30px;
        font-size: 50px;
        color: #000000;
        cursor: pointer;
        transition: transform 0.3s ease, color 0.3s ease;
        z-index: 2;
    }

    .home-icon:hover {
        color: #002b5c;
        transform: scale(1.2);
    }

    .footer {
        position: fixed;
        bottom: 10px;
        width: 100%;
        text-align: center;
        font-size: 12px;
        font-weight: 900;
        color: #ffffffff;
        text-shadow: 0 0 1px rgba(0,0,0,0.5);
        z-index: 2;
        pointer-events: none;
        opacity: 0;
        animation: fadeInFooter 1s ease forwards;
        animation-delay: 1.5s;
    }

    @keyframes fadeInFooter {
        to { opacity: 1; }
    }

    .error-popup {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(220, 53, 69, 0.95);
        color: #fff;
        padding: 15px 25px;
        border-radius: 8px;
        font-weight: bold;
        z-index: 9999;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.3);
        animation: fadeInDown 0.5s ease, fadeOut 4s ease 2.5s forwards;
    }

    .success-popup {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(40, 167, 69, 0.95);
        color: #fff;
        padding: 15px 25px;
        border-radius: 8px;
        font-weight: bold;
        z-index: 9999;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.3);
        animation: fadeInDown 0.5s ease, fadeOut 4s ease 2.5s forwards;
    }

    @keyframes fadeInDown {
        from { opacity: 0; transform: translate(-50%, -30px); }
        to { opacity: 1; transform: translate(-50%, 0); }
    }

    @keyframes fadeOut {
        to { opacity: 0; transform: translate(-50%, -30px); }
    }

    .forgot-password-link {
        display: block;
        text-align: right;
        margin-top: -15px;
        margin-bottom: 15px;
        font-size: 13px;
    }

    .forgot-password-link a {
        color: #ffa500;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .forgot-password-link a:hover {
        color: #ff8c00;
        text-decoration: underline;
    }

    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 9998;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .forgot-password-modal {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        z-index: 9999;
        width: 90%;
        max-width: 450px;
        animation: scaleIn 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: translate(-50%, -50%) scale(0.9);
        }
        to {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }
    }

    .forgot-password-modal h3 {
        margin: 0 0 20px 0;
        color: #002b5c;
        font-size: 22px;
    }

    .forgot-password-modal .close-btn {
        position: absolute;
        top: 15px;
        right: 20px;
        font-size: 28px;
        color: #666;
        cursor: pointer;
        transition: color 0.3s ease;
        background: none;
        border: none;
    }

    .forgot-password-modal .close-btn:hover {
        color: #dc3545;
    }

    .forgot-password-modal .input-field {
        margin-bottom: 20px;
        text-align: left;
    }

    .forgot-password-modal .input-field label {
        display: block;
        font-size: 14px;
        margin-bottom: 5px;
        color: #002b5c;
        font-weight: 600;
    }

    .forgot-password-modal .input-field input {
        width: 100%;
        padding: 12px;
        border: 2px solid #ddd;
        border-radius: 8px;
        font-size: 16px; /* Prevents auto-zoom on mobile */
        transition: border-color 0.3s ease;
        box-sizing: border-box;
    }

    .forgot-password-modal .input-field input:focus {
        outline: none;
        border-color: #002b5c;
    }

    .forgot-password-modal .submit-btn {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        background: #002b5c;
        color: white;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .forgot-password-modal .submit-btn:hover {
        background: #1e40af;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 43, 92, 0.3);
    }

    .forgot-password-modal .submit-btn:disabled {
        background: #ccc;
        cursor: not-allowed;
        transform: none;
    }

    .forgot-password-modal .info-text {
        font-size: 13px;
        color: #666;
        margin-bottom: 20px;
        line-height: 1.5;
        background: #f8f9fa;
        padding: 12px;
        border-radius: 8px;
        border-left: 4px solid #002b5c;
    }

    .captcha-container {
        margin: 20px 0;
        display: flex;
        justify-content: center;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="background"></div>


<?php if(isset($maintenance_mode) && $maintenance_mode): ?>
<div class="maintenance-login-banner">
    <div class="maintenance-banner-content">
        <i class="fas fa-tools"></i>
        <div class="banner-text">
            <strong>System Under Maintenance</strong>
            <span>Only IT Admin can access during maintenance. <?php echo e($maintenance_message ?? ''); ?></span>
        </div>
    </div>
</div>
<style>
    .maintenance-login-banner {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        background: linear-gradient(135deg, #ff8a00, #ff5e00);
        color: white;
        padding: 12px 20px;
        z-index: 9999;
        box-shadow: 0 4px 15px rgba(255, 122, 0, 0.4);
    }
    .maintenance-banner-content {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        max-width: 800px;
        margin: 0 auto;
    }
    .maintenance-banner-content i {
        font-size: 24px;
        animation: pulse 2s ease-in-out infinite;
    }
    .banner-text {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    .banner-text strong {
        font-size: 14px;
        letter-spacing: 0.5px;
    }
    .banner-text span {
        font-size: 12px;
        opacity: 0.9;
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }
    .login-container {
        margin-top: 60px !important;
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<?php endif; ?>

<div class="login-container">
    <img src="<?php echo e(asset('images/LOGO.png')); ?>" alt="Logo" class="login-logo">

    <?php if($errors->has('login')): ?>
        <div class="error-popup">
            <?php echo e($errors->first('login')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('success')): ?>
        <div class="success-popup">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <a class="home-icon" href="<?php echo e(route('home')); ?>" aria-label="Home" title="Home">&#8962;</a>

    <div class="login-box">
        <h2>WELCOME TO <span class="highlight">ORG</span>SYNC+</h2>

        <form action="<?php echo e(route('login')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="input-field">
                <label for="username">Email Address</label>
                <input type="text" id="username" name="username" value="<?php echo e(old('username')); ?>" required placeholder="Enter your email address">
                <span>*required</span>
            </div>

            <div class="input-field">
                <label for="password">Password</label>
                <div class="password-container">
                    <input type="password" id="password" name="password" class="password-field" required>
                    <span class="password-toggle" onclick="togglePassword()" id="toggleIcon">
                        <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                        </svg>
                        <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="display: none;">
                            <path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/>
                        </svg>
                    </span>
                </div>
                <span>*required</span>
            </div>
            
            <div class="forgot-password-link">
                <a href="#" onclick="openForgotPasswordModal(); return false;">Forgot Password?</a>
            </div>
            
            <button type="submit" class="login-btn">LOGIN</button>
        </form>
        
        <!-- Organization Login Info -->
        <div class="org-login-info">
            <div class="org-info-divider">
                <span>For Student Organizations</span>
            </div>
            <p class="org-info-text">
                <i class="fas fa-info-circle"></i>
                Organizations can access OrgSync+ <strong>only after Campus Director approval</strong>. 
                Your credentials will be sent via email upon final approval.
            </p>
            <p class="org-info-text" style="margin-top: 10px; font-size: 0.85rem; color: #94a3b8;">
                <i class="fas fa-user-shield"></i>
                <strong>Note:</strong> SAS Staff and Campus Director can login using their <strong>username</strong>.
            </p>
        </div>
    </div>
</div>

<!-- Forgot Password Modal -->
<div class="modal-overlay" id="modalOverlay" onclick="closeForgotPasswordModal()"></div>
<div class="forgot-password-modal" id="forgotPasswordModal">
    <button class="close-btn" onclick="closeForgotPasswordModal()" aria-label="Close">&times;</button>
    <h3>Forgot Password?</h3>
    <div class="info-text">
        <i class="fas fa-info-circle"></i> Enter your email address to request a password reset. SAS staff will send you an email with instructions to reset your password.
    </div>
    <form id="forgotPasswordForm" onsubmit="submitForgotPassword(event)">
        <?php echo csrf_field(); ?>
        <div class="input-field">
            <label for="forgot_username">Email Address <span style="color: red;">*</span></label>
            <input type="email" id="forgot_username" name="username" required placeholder="Enter your email address">
        </div>
        
        <div class="captcha-container">
            <div class="g-recaptcha"
                 data-sitekey="<?php echo e(config('services.recaptcha.key')); ?>"
                 data-callback="onCaptchaSuccess"
                 data-expired-callback="onCaptchaExpired"></div>
        </div>
        
        <button type="submit" class="submit-btn" id="submitForgotPassword" disabled>
            <i class="fas fa-paper-plane"></i> Submit Request
        </button>
    </form>
</div>

<div class="footer">
    Developed by: BSIS 4-A &copy; 2025 OrgSync+. All rights reserved.
</div>

<!-- Google reCAPTCHA v2 Script -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<script>
function togglePassword() {
    const passwordField = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        eyeOpen.style.display = 'none';
        eyeClosed.style.display = 'block';
        toggleIcon.title = 'Hide password';
    } else {
        passwordField.type = 'password';
        eyeOpen.style.display = 'block';
        eyeClosed.style.display = 'none';
        toggleIcon.title = 'Show password';
    }
}

// Add keyboard support for accessibility
document.getElementById('toggleIcon').addEventListener('keydown', function(e) {
    if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        togglePassword();
    }
});

// Set initial state
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('toggleIcon').title = 'Show password';
    document.getElementById('toggleIcon').setAttribute('tabindex', '0');
    document.getElementById('toggleIcon').setAttribute('role', 'button');
    document.getElementById('toggleIcon').setAttribute('aria-label', 'Toggle password visibility');
});

// Forgot Password Modal Functions
function openForgotPasswordModal() {
    document.getElementById('modalOverlay').style.display = 'block';
    document.getElementById('forgotPasswordModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeForgotPasswordModal() {
    document.getElementById('modalOverlay').style.display = 'none';
    document.getElementById('forgotPasswordModal').style.display = 'none';
    document.body.style.overflow = 'auto';
    document.getElementById('forgotPasswordForm').reset();
    document.getElementById('submitForgotPassword').disabled = true;
    
    // Reset reCAPTCHA widget
    if (window.grecaptcha) {
        grecaptcha.reset();
    }
}

// reCAPTCHA callbacks
function onCaptchaSuccess(token) {
    document.getElementById('submitForgotPassword').disabled = false;
}

function onCaptchaExpired() {
    document.getElementById('submitForgotPassword').disabled = true;
}

// Submit forgot password request
async function submitForgotPassword(event) {
    event.preventDefault();
    
    const submitBtn = document.getElementById('submitForgotPassword');
    const username = document.getElementById('forgot_username').value.trim();
    const recaptchaResponse = document.querySelector('[name="g-recaptcha-response"]')?.value;
    
    if (!username) {
        showAlert('Please enter your username.', 'error');
        return;
    }
    
    if (!recaptchaResponse) {
        showAlert('Please complete the captcha verification.', 'error');
        return;
    }
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    
    try {
        const response = await fetch('/forgot-password', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                username: username,
                'g-recaptcha-response': recaptchaResponse
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert(
                'Password reset request submitted successfully! SAS staff will send you an email with instructions to reset your password.',
                'success'
            );
            closeForgotPasswordModal();
        } else {
            showAlert(result.message || 'Failed to submit password reset request. Please try again.', 'error');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Request';
            
            // Reset reCAPTCHA
            if (window.grecaptcha) {
                grecaptcha.reset();
            }
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('An error occurred. Please try again later.', 'error');
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Request';
        
        // Reset reCAPTCHA
        if (window.grecaptcha) {
            grecaptcha.reset();
        }
    }
}

// Show alert notification
function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = type === 'success' ? 'success-popup' : 'error-popup';
    alertDiv.textContent = message;
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeForgotPasswordModal();
    }
});

// Simple form validation - let Laravel handle CSRF
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.querySelector('.login-box form');
    const loginBtn = loginForm ? loginForm.querySelector('.login-btn') : null;
    
    if (loginForm && loginBtn) {
        loginForm.addEventListener('submit', function(e) {
            // Disable button to prevent double submission
            loginBtn.disabled = true;
            loginBtn.textContent = 'LOGGING IN...';
            
            // Let the form submit normally - Laravel will handle CSRF
            // Re-enable after a delay in case of validation errors
            setTimeout(() => {
                loginBtn.disabled = false;
                loginBtn.textContent = 'LOGIN';
            }, 3000);
        });
    }
});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\orgsync-laravel (ver.3.0.1)\resources\views/auth/login.blade.php ENDPATH**/ ?>
@extends('layouts.dashboard')

@section('title', 'Settings | OrgSync+')

@php
    $userRole = session('user_role', 'user');
    $dashboardTitle = 'Settings';
    
    // Determine dashboard title based on role
    if (in_array(strtolower($userRole), ['sas', 'admin'])) {
        $dashboardTitle = 'SAS Dashboard';
        $backRoute = route('dashboard.admin');
    } elseif (in_array(strtolower($userRole), ['organization_full', 'organization_limited', 'organization'])) {
        $dashboardTitle = 'Organization Dashboard';
        $backRoute = route('dashboard.student-organization');
    } elseif (in_array(strtolower($userRole), ['dean', 'college_dean', 'college dean'])) {
        $dashboardTitle = 'College Dean Dashboard';
        $backRoute = route('dashboard.dean');
    } elseif (in_array(strtolower($userRole), ['director', 'campus_director', 'campus director'])) {
        $dashboardTitle = 'Campus Director Dashboard';
        $backRoute = route('director.dashboard');
    } elseif (strtolower($userRole) === 'adviser') {
        $dashboardTitle = 'Adviser Dashboard';
        $backRoute = route('dashboard.adviser');
    } elseif (strtolower($userRole) === 'student') {
        $dashboardTitle = 'Student Dashboard';
        $backRoute = route('dashboard.student');
    } else {
        $backRoute = url('/');
    }
    
    // Check if this is a file-based auth user (no database record)
    $isFileBasedUser = !isset($user->user_id) || !$user->exists;
@endphp

@section('dashboard-title', $dashboardTitle)

@section('sidebar')
    @if(in_array(strtolower($userRole), ['sas', 'admin']))
        @include('partials.sas-admin-sidebar')
    @elseif(in_array(strtolower($userRole), ['organization_full', 'organization_limited', 'organization']))
        @include('partials.student-organization-sidebar')
    @elseif(in_array(strtolower($userRole), ['dean', 'college_dean', 'college dean']))
        @include('partials.dean-sidebar')
    @elseif(in_array(strtolower($userRole), ['director', 'campus_director', 'campus director']))
        @include('partials.cd-sidebar')
    @elseif(strtolower($userRole) === 'adviser')
        @include('partials.adviser-sidebar')
    @else
        @include('partials.sas-admin-sidebar')
    @endif
@endsection

@section('content')
<div class="settings-page">
    <div class="settings-container">
        <!-- Header -->
        <div class="settings-header">
            <div class="header-content">
                <a href="{{ $backRoute }}" class="back-button">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div class="header-info">
                    <h1><i class="fas fa-cog"></i> Settings</h1>
                    <p>Manage your account settings and preferences</p>
                </div>
            </div>
        </div>

        <!-- Settings Content -->
        <div class="settings-body">
            <!-- Tabs -->
            <div class="settings-tabs">
                <button class="settings-tab active" data-tab="account">
                    <i class="fas fa-user"></i> Account
                </button>
                <button class="settings-tab" data-tab="security">
                    <i class="fas fa-shield-alt"></i> Security
                </button>
                <button class="settings-tab" data-tab="notifications">
                    <i class="fas fa-bell"></i> Notifications
                </button>
            </div>

            <!-- Tab Content -->
            <div class="settings-content">
                <!-- Account Tab -->
                <div class="settings-section active" id="account-section">
                    <h3>Account Information</h3>
                    
                    @if($isFileBasedUser)
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        Account settings are managed by the system administrator for this account type.
                    </div>
                    @endif
                    
                    <form id="accountForm" class="settings-form">
                        @csrf
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" value="{{ $user->username ?? session('username') }}" disabled>
                            <small class="form-text text-muted">Username cannot be changed</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="complete_name">Full Name</label>
                            <input type="text" id="complete_name" name="complete_name" 
                                   value="{{ $user->complete_name ?? ucwords(str_replace('_', ' ', session('username'))) }}"
                                   {{ $isFileBasedUser ? 'disabled' : '' }}>
                        </div>
                        
                        <div class="form-group">
                            <label for="user_email">Email Address</label>
                            <input type="email" id="user_email" name="user_email" 
                                   value="{{ $user->user_email ?? session('user_email') }}"
                                   {{ $isFileBasedUser ? 'disabled' : '' }}>
                        </div>
                        
                        <div class="form-group">
                            <label for="user_role">Role</label>
                            <input type="text" id="user_role" value="{{ ucwords(str_replace('_', ' ', $user->user_role ?? session('user_role'))) }}" disabled>
                            <small class="form-text text-muted">Role is assigned by administrators</small>
                        </div>
                        
                        @if(!$isFileBasedUser)
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                        @endif
                    </form>
                </div>

                <!-- Security Tab -->
                <div class="settings-section" id="security-section">
                    <h3>Security Settings</h3>
                    
                    @if($isFileBasedUser)
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        Security settings are managed by the system administrator for this account type.
                    </div>
                    @else
                    
                    <!-- Change Password -->
                    <div class="security-card">
                        <div class="security-header">
                            <i class="fas fa-key"></i>
                            <div>
                                <h4>Change Password</h4>
                                <p>Update your password to keep your account secure</p>
                            </div>
                        </div>
                        <form id="passwordForm" class="settings-form">
                            @csrf
                            <div class="form-group">
                                <label for="current_password">Current Password</label>
                                <input type="password" id="current_password" name="current_password" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="password">New Password</label>
                                <input type="password" id="password" name="password" required minlength="8">
                                <small class="form-text text-muted">Minimum 8 characters</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="password_confirmation">Confirm New Password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-lock"></i> Update Password
                            </button>
                        </form>
                    </div>
                    
                    <!-- Two-Factor Authentication -->
                    <div class="security-card" style="margin-top: 30px;">
                        <div class="security-header">
                            <i class="fas fa-mobile-alt"></i>
                            <div>
                                <h4>Two-Factor Authentication</h4>
                                <p>Add an extra layer of security to your account</p>
                            </div>
                            <span class="status-badge {{ ($user->two_factor_enabled ?? false) ? 'enabled' : 'disabled' }}">
                                {{ ($user->two_factor_enabled ?? false) ? 'Enabled' : 'Disabled' }}
                            </span>
                        </div>
                        
                        @if($user->two_factor_enabled ?? false)
                        <form id="disable2faForm">
                            @csrf
                            <p class="text-muted">Two-factor authentication is currently enabled for your account.</p>
                            <div class="form-group">
                                <label for="disable_password">Enter your password to disable 2FA</label>
                                <input type="password" id="disable_password" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-times"></i> Disable 2FA
                            </button>
                        </form>
                        @else
                        <form id="enable2faForm">
                            @csrf
                            <p class="text-muted">Enable two-factor authentication for enhanced security.</p>
                            <div class="form-group">
                                <label for="twofa_email">Email for verification codes</label>
                                <input type="email" id="twofa_email" name="email" 
                                       value="{{ $user->user_email ?? session('user_email') }}" required>
                            </div>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-shield-alt"></i> Enable 2FA
                            </button>
                        </form>
                        
                        <!-- OTP Verification (hidden initially) -->
                        <div id="otpVerification" style="display: none; margin-top: 20px;">
                            <form id="verify2faForm">
                                @csrf
                                <input type="hidden" id="verify_email" name="email">
                                <div class="form-group">
                                    <label for="otp">Enter verification code sent to your email</label>
                                    <input type="text" id="otp" name="otp" maxlength="6" pattern="[0-9]{6}" required>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-check"></i> Verify & Enable
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>

                <!-- Notifications Tab -->
                <div class="settings-section" id="notifications-section">
                    <h3>Notification Preferences</h3>
                    <p class="text-muted">Configure how you receive notifications.</p>
                    
                    <div class="notification-options">
                        <div class="notification-option">
                            <div class="option-info">
                                <h4>Email Notifications</h4>
                                <p>Receive important updates via email</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="email_notifications" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="notification-option">
                            <div class="option-info">
                                <h4>Push Notifications</h4>
                                <p>Get instant notifications in your browser</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="push_notifications" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="notification-option">
                            <div class="option-info">
                                <h4>Event Reminders</h4>
                                <p>Receive reminders for upcoming events</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="event_reminders" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.settings-page {
    padding: 30px;
    min-height: 100vh;
    background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ec 100%);
}

.settings-container {
    max-width: 900px;
    margin: 0 auto;
}

.settings-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 30px 40px;
    border-radius: 16px 16px 0 0;
    color: white;
}

.header-content {
    display: flex;
    align-items: center;
    gap: 20px;
}

.back-button {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: rgba(255,255,255,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: all 0.3s;
}

.back-button:hover {
    background: rgba(255,255,255,0.3);
    color: white;
}

.header-info h1 {
    margin: 0 0 5px 0;
    font-size: 1.8rem;
    font-weight: 700;
}

.header-info p {
    margin: 0;
    opacity: 0.9;
}

.settings-body {
    background: white;
    border-radius: 0 0 16px 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
}

.settings-tabs {
    display: flex;
    border-bottom: 1px solid #e9ecef;
    background: #f8f9fa;
}

.settings-tab {
    flex: 1;
    padding: 18px 24px;
    text-align: center;
    cursor: pointer;
    border: none;
    background: none;
    color: #6b7280;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    border-bottom: 3px solid transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.settings-tab:hover {
    color: #667eea;
    background: rgba(102, 126, 234, 0.05);
}

.settings-tab.active {
    color: #667eea;
    border-bottom-color: #667eea;
    background: white;
}

.settings-content {
    padding: 30px 40px;
}

.settings-section {
    display: none;
}

.settings-section.active {
    display: block;
}

.settings-section h3 {
    margin: 0 0 25px 0;
    font-size: 1.3rem;
    color: #1f2937;
    font-weight: 600;
}

.settings-form {
    max-width: 500px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
    font-size: 14px;
}

.form-group input {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 15px;
    transition: all 0.3s;
    box-sizing: border-box;
}

.form-group input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-group input:disabled {
    background: #f3f4f6;
    color: #6b7280;
    cursor: not-allowed;
}

.form-text {
    display: block;
    margin-top: 5px;
    font-size: 12px;
    color: #9ca3af;
}

.btn {
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.btn-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
}

.btn-danger {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
}

.btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
}

.alert {
    padding: 16px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.alert-info {
    background: #e0f2fe;
    color: #0369a1;
    border: 1px solid #7dd3fc;
}

.security-card {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #e9ecef;
}

.security-header {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 20px;
}

.security-header > i {
    font-size: 24px;
    color: #667eea;
    margin-top: 3px;
}

.security-header h4 {
    margin: 0 0 5px 0;
    font-size: 1.1rem;
    color: #1f2937;
}

.security-header p {
    margin: 0;
    font-size: 14px;
    color: #6b7280;
}

.status-badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    margin-left: auto;
}

.status-badge.enabled {
    background: #dcfce7;
    color: #15803d;
}

.status-badge.disabled {
    background: #fef3c7;
    color: #d97706;
}

.notification-options {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.notification-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 12px;
    border: 1px solid #e9ecef;
}

.option-info h4 {
    margin: 0 0 5px 0;
    font-size: 1rem;
    color: #1f2937;
}

.option-info p {
    margin: 0;
    font-size: 14px;
    color: #6b7280;
}

.toggle-switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 28px;
}

.toggle-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    transition: 0.3s;
    border-radius: 28px;
}

.toggle-slider:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 4px;
    bottom: 4px;
    background-color: white;
    transition: 0.3s;
    border-radius: 50%;
}

input:checked + .toggle-slider {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

input:checked + .toggle-slider:before {
    transform: translateX(22px);
}

@media (max-width: 768px) {
    .settings-page {
        padding: 15px;
    }
    
    .settings-header {
        padding: 20px;
    }
    
    .header-info h1 {
        font-size: 1.4rem;
    }
    
    .settings-tabs {
        flex-wrap: wrap;
    }
    
    .settings-tab {
        padding: 12px 16px;
        font-size: 13px;
    }
    
    .settings-content {
        padding: 20px;
    }
    
    .security-header {
        flex-wrap: wrap;
    }
    
    .status-badge {
        margin-left: 0;
        margin-top: 10px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching
    const tabs = document.querySelectorAll('.settings-tab');
    const sections = document.querySelectorAll('.settings-section');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const targetTab = this.dataset.tab;
            
            // Update active tab
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            // Show corresponding section
            sections.forEach(s => s.classList.remove('active'));
            document.getElementById(targetTab + '-section').classList.add('active');
        });
    });
    
    // Account form submission
    const accountForm = document.getElementById('accountForm');
    if (accountForm) {
        accountForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('{{ route("settings.account.update") }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        complete_name: formData.get('complete_name'),
                        user_email: formData.get('user_email')
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire('Success', data.message, 'success');
                } else {
                    Swal.fire('Error', data.message || 'Failed to update account', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'An error occurred', 'error');
            }
        });
    }
    
    // Password form submission
    const passwordForm = document.getElementById('passwordForm');
    if (passwordForm) {
        passwordForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            if (formData.get('password') !== formData.get('password_confirmation')) {
                Swal.fire('Error', 'Passwords do not match', 'error');
                return;
            }
            
            try {
                const response = await fetch('{{ route("settings.password.update") }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        current_password: formData.get('current_password'),
                        password: formData.get('password'),
                        password_confirmation: formData.get('password_confirmation')
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire('Success', data.message, 'success');
                    this.reset();
                } else {
                    Swal.fire('Error', data.message || 'Failed to update password', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'An error occurred', 'error');
            }
        });
    }
    
    // Enable 2FA form
    const enable2faForm = document.getElementById('enable2faForm');
    if (enable2faForm) {
        enable2faForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const email = document.getElementById('twofa_email').value;
            
            try {
                const response = await fetch('{{ route("settings.2fa.enable") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ email: email })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Show OTP verification form
                    document.getElementById('verify_email').value = email;
                    document.getElementById('otpVerification').style.display = 'block';
                    enable2faForm.style.display = 'none';
                    Swal.fire('Code Sent', 'A verification code has been sent to your email', 'info');
                } else {
                    Swal.fire('Error', data.message || 'Failed to send verification code', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'An error occurred', 'error');
            }
        });
    }
    
    // Verify 2FA form
    const verify2faForm = document.getElementById('verify2faForm');
    if (verify2faForm) {
        verify2faForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('{{ route("settings.2fa.verify") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        email: formData.get('email'),
                        otp: formData.get('otp')
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire('Success', data.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', data.message || 'Failed to verify code', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'An error occurred', 'error');
            }
        });
    }
    
    // Disable 2FA form
    const disable2faForm = document.getElementById('disable2faForm');
    if (disable2faForm) {
        disable2faForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const result = await Swal.fire({
                title: 'Disable 2FA?',
                text: 'Are you sure you want to disable two-factor authentication?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'Yes, disable it'
            });
            
            if (!result.isConfirmed) return;
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('{{ route("settings.2fa.disable") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        password: formData.get('password')
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire('Success', data.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', data.message || 'Failed to disable 2FA', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'An error occurred', 'error');
            }
        });
    }
});
</script>
@endsection

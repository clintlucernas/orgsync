{{-- User Profile Partial View --}}
<style>
.profile-container {
    max-width: 900px;
    margin: 0 auto;
}

.profile-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 40px;
    border-radius: 16px 16px 0 0;
    color: white;
    position: relative;
    overflow: hidden;
}

.profile-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 100%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
}

.profile-avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 4px solid white;
    object-fit: cover;
    background: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    color: #667eea;
    margin-bottom: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.profile-avatar img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}

.profile-name {
    font-size: 1.8rem;
    font-weight: 700;
    margin: 0 0 8px 0;
}

.profile-role {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 14px;
    margin-bottom: 8px;
}

.profile-email {
    opacity: 0.9;
    font-size: 15px;
}

.profile-body {
    background: white;
    border-radius: 0 0 16px 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
}

.profile-tabs {
    display: flex;
    border-bottom: 1px solid #e9ecef;
    background: #f8f9fa;
}

.profile-tab {
    flex: 1;
    padding: 16px 24px;
    text-align: center;
    cursor: pointer;
    border: none;
    background: none;
    color: #6b7280;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s ease;
    border-bottom: 3px solid transparent;
}

.profile-tab:hover {
    color: #667eea;
    background: rgba(102, 126, 234, 0.05);
}

.profile-tab.active {
    color: #667eea;
    border-bottom-color: #667eea;
    background: white;
}

.profile-content {
    padding: 30px;
}

.profile-section {
    display: none;
}

.profile-section.active {
    display: block;
}

.info-group {
    margin-bottom: 24px;
}

.info-label {
    font-size: 12px;
    text-transform: uppercase;
    color: #9ca3af;
    font-weight: 600;
    letter-spacing: 0.5px;
    margin-bottom: 6px;
}

.info-value {
    font-size: 16px;
    color: #1f2937;
    font-weight: 500;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 24px;
}

.status-badge {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.status-badge.active { background: #dcfce7; color: #15803d; }
.status-badge.pending { background: #fef3c7; color: #d97706; }
.status-badge.inactive { background: #fee2e2; color: #dc2626; }

/* Settings Form */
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
}

.form-group input {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 15px;
    transition: all 0.3s;
}

.form-group input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.btn-secondary {
    background: #f3f4f6;
    color: #374151;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-secondary:hover {
    background: #e5e7eb;
}

/* 2FA Section */
.two-fa-card {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 20px;
}

.two-fa-card.enabled {
    background: #dcfce7;
    border: 2px solid #22c55e;
}

.two-fa-status {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
}

.two-fa-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.two-fa-icon.enabled {
    background: #22c55e;
    color: white;
}

.two-fa-icon.disabled {
    background: #e5e7eb;
    color: #9ca3af;
}

/* Activity Log */
.activity-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.activity-item {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 16px 0;
    border-bottom: 1px solid #e9ecef;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e0e7ff;
    color: #667eea;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.activity-content {
    flex: 1;
}

.activity-action {
    font-weight: 600;
    color: #1f2937;
}

.activity-time {
    font-size: 13px;
    color: #9ca3af;
}
</style>

<div class="profile-container">
    <div class="profile-header">
        <div class="profile-avatar">
            @if(isset($profile['user']['avatar_url']) && $profile['user']['avatar_url'])
                <img src="{{ $profile['user']['avatar_url'] }}" alt="Avatar">
            @elseif(isset($profile['organization']['logo_url']) && $profile['organization']['logo_url'])
                <img src="{{ $profile['organization']['logo_url'] }}" alt="Logo">
            @else
                <i class="fas fa-user"></i>
            @endif
        </div>
        <h1 class="profile-name">
            @if($profile['type'] === 'organization')
                {{ $profile['organization']['name'] ?? 'Organization' }}
            @else
                {{ $profile['user']['complete_name'] ?? $profile['user']['username'] ?? 'User' }}
            @endif
        </h1>
        <span class="profile-role">
            <i class="fas fa-shield-alt"></i>
            {{ $profile['role_display'] ?? 'User' }}
        </span>
        <p class="profile-email">
            <i class="fas fa-envelope"></i>
            @if($profile['type'] === 'organization')
                {{ $profile['organization']['email'] ?? 'No email' }}
            @else
                {{ $profile['user']['email'] ?? 'No email' }}
            @endif
        </p>
    </div>
    
    <div class="profile-body">
        <div class="profile-tabs">
            <button class="profile-tab active" onclick="showProfileSection('info')">
                <i class="fas fa-user"></i> Profile Info
            </button>
            <button class="profile-tab" onclick="showProfileSection('security')">
                <i class="fas fa-shield-alt"></i> Security
            </button>
            <button class="profile-tab" onclick="showProfileSection('activity')">
                <i class="fas fa-history"></i> Activity
            </button>
        </div>
        
        <div class="profile-content">
            <!-- Profile Info Section -->
            <div id="profile-info" class="profile-section active">
                @if($profile['type'] === 'organization')
                    <h3 style="margin: 0 0 24px 0; color: #374151;">Organization Information</h3>
                    <div class="info-grid">
                        <div class="info-group">
                            <div class="info-label">Organization Name</div>
                            <div class="info-value">{{ $profile['organization']['name'] ?? '-' }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Abbreviation</div>
                            <div class="info-value">{{ $profile['organization']['abbreviation'] ?? '-' }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Type</div>
                            <div class="info-value">{{ $profile['organization']['type'] ?? '-' }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Classification</div>
                            <div class="info-value">{{ $profile['organization']['classification'] ?? '-' }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">College</div>
                            <div class="info-value">{{ $profile['organization']['college'] ?? '-' }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Department</div>
                            <div class="info-value">{{ $profile['organization']['department'] ?? '-' }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Adviser</div>
                            <div class="info-value">{{ $profile['organization']['adviser_name'] ?? '-' }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Accreditation Status</div>
                            <div class="info-value">
                                <span class="status-badge {{ strtolower($profile['organization']['status'] ?? '') === 'approved' ? 'active' : 'pending' }}">
                                    {{ ucfirst($profile['organization']['status'] ?? 'Pending') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endif
                
                @if(isset($profile['user']))
                    <h3 style="margin: {{ $profile['type'] === 'organization' ? '30px' : '0' }} 0 24px 0; color: #374151;">Account Information</h3>
                    <div class="info-grid">
                        <div class="info-group">
                            <div class="info-label">Username</div>
                            <div class="info-value">{{ $profile['user']['username'] ?? '-' }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Full Name</div>
                            <div class="info-value">{{ $profile['user']['complete_name'] ?? '-' }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Email</div>
                            <div class="info-value">{{ $profile['user']['email'] ?? '-' }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Department</div>
                            <div class="info-value">{{ $profile['user']['department'] ?? '-' }}</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Account Status</div>
                            <div class="info-value">
                                <span class="status-badge {{ strtolower($profile['user']['account_status'] ?? '') === 'active' ? 'active' : 'inactive' }}">
                                    {{ ucfirst($profile['user']['account_status'] ?? 'Unknown') }}
                                </span>
                            </div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Last Login</div>
                            <div class="info-value">
                                {{ $profile['user']['last_login'] ? \Carbon\Carbon::parse($profile['user']['last_login'])->format('M d, Y h:i A') : 'Never' }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            
            <!-- Security Section -->
            <div id="profile-security" class="profile-section">
                <h3 style="margin: 0 0 24px 0; color: #374151;">Security Settings</h3>
                
                <!-- Change Password -->
                <div style="margin-bottom: 30px;">
                    <h4 style="color: #374151; margin: 0 0 16px 0;"><i class="fas fa-key"></i> Change Password</h4>
                    <form id="passwordForm" class="settings-form" onsubmit="handlePasswordChange(event)">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" id="current_password" required placeholder="Enter current password">
                        </div>
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" id="new_password" required minlength="8" placeholder="Enter new password (min 8 characters)">
                        </div>
                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input type="password" id="confirm_password" required placeholder="Confirm new password">
                        </div>
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i> Update Password
                        </button>
                    </form>
                </div>
                
                <!-- Two-Factor Authentication -->
                <div>
                    <h4 style="color: #374151; margin: 0 0 16px 0;"><i class="fas fa-shield-alt"></i> Two-Factor Authentication</h4>
                    <div class="two-fa-card {{ ($profile['user']['two_factor_enabled'] ?? false) ? 'enabled' : '' }}" id="twoFaCard">
                        <div class="two-fa-status">
                            <div class="two-fa-icon {{ ($profile['user']['two_factor_enabled'] ?? false) ? 'enabled' : 'disabled' }}">
                                <i class="fas {{ ($profile['user']['two_factor_enabled'] ?? false) ? 'fa-check' : 'fa-lock' }}"></i>
                            </div>
                            <div>
                                <strong>{{ ($profile['user']['two_factor_enabled'] ?? false) ? '2FA Enabled' : '2FA Disabled' }}</strong>
                                <p style="margin: 4px 0 0 0; color: #6b7280; font-size: 14px;">
                                    {{ ($profile['user']['two_factor_enabled'] ?? false) ? 'Your account is protected with email verification' : 'Add an extra layer of security to your account' }}
                                </p>
                            </div>
                        </div>
                        
                        @if($profile['user']['two_factor_enabled'] ?? false)
                            <button type="button" class="btn-secondary" onclick="disableTwoFactor()">
                                <i class="fas fa-times"></i> Disable 2FA
                            </button>
                        @else
                            <form id="twoFaForm" onsubmit="enableTwoFactor(event)">
                                <div class="form-group">
                                    <label>Email for verification codes</label>
                                    <input type="email" id="two_fa_email" value="{{ $profile['user']['email'] ?? '' }}" required placeholder="Enter your email">
                                </div>
                                <button type="submit" class="btn-primary">
                                    <i class="fas fa-shield-alt"></i> Enable 2FA
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Activity Section -->
            <div id="profile-activity" class="profile-section">
                <h3 style="margin: 0 0 24px 0; color: #374151;">Recent Activity</h3>
                <ul class="activity-list" id="activityList">
                    <li class="activity-item">
                        <div class="activity-icon"><i class="fas fa-sign-in-alt"></i></div>
                        <div class="activity-content">
                            <div class="activity-action">Logged in to the system</div>
                            <div class="activity-time">Just now</div>
                        </div>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon"><i class="fas fa-user-edit"></i></div>
                        <div class="activity-content">
                            <div class="activity-action">Profile viewed</div>
                            <div class="activity-time">Just now</div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
function showProfileSection(section) {
    // Update tabs
    document.querySelectorAll('.profile-tab').forEach(tab => tab.classList.remove('active'));
    event.target.classList.add('active');
    
    // Update sections
    document.querySelectorAll('.profile-section').forEach(sec => sec.classList.remove('active'));
    document.getElementById('profile-' + section).classList.add('active');
}

function handlePasswordChange(event) {
    event.preventDefault();
    
    const currentPassword = document.getElementById('current_password').value;
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (newPassword !== confirmPassword) {
        alert('New passwords do not match!');
        return;
    }
    
    fetch('{{ route("settings.password.update") }}', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            current_password: currentPassword,
            password: newPassword,
            password_confirmation: confirmPassword
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Password changed successfully!');
            document.getElementById('passwordForm').reset();
        } else {
            alert(data.message || 'Failed to change password');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}

function enableTwoFactor(event) {
    event.preventDefault();
    
    const email = document.getElementById('two_fa_email').value;
    
    fetch('{{ route("settings.2fa.enable") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ email: email })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const otp = prompt('Enter the verification code sent to ' + email);
            if (otp) {
                verifyTwoFactor(email, otp);
            }
        } else {
            alert(data.message || 'Failed to send verification code');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}

function verifyTwoFactor(email, otp) {
    fetch('{{ route("settings.2fa.verify") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ email: email, otp: otp })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Two-factor authentication enabled successfully!');
            location.reload();
        } else {
            alert(data.message || 'Invalid verification code');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}

function disableTwoFactor() {
    const password = prompt('Enter your password to disable 2FA:');
    if (!password) return;
    
    fetch('{{ route("settings.2fa.disable") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ password: password })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Two-factor authentication disabled');
            location.reload();
        } else {
            alert(data.message || 'Failed to disable 2FA');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}
</script>

@extends('layouts.app')

@section('title', 'College Dean Invitation')

@section('content')
<style>
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
<script>
function togglePassword(fieldId, button) {
    const field = document.getElementById(fieldId);
    const eyeIcon = button.querySelector('.eye-icon');
    const eyeOffIcon = button.querySelector('.eye-off-icon');
    
    if (field.type === 'password') {
        field.type = 'text';
        eyeIcon.style.display = 'none';
        eyeOffIcon.style.display = 'block';
    } else {
        field.type = 'password';
        eyeIcon.style.display = 'block';
        eyeOffIcon.style.display = 'none';
    }
}
</script>
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;position:relative;padding:20px;">
    <div style="position:absolute;top:0;left:0;width:100%;height:100%;background:url('{{ asset('images/CTU_BG.jpg') }}') center/cover no-repeat;filter:blur(8px);z-index:1;"></div>
    <div style="position:relative;z-index:2;width:100%;max-width:600px;background:#fff;padding:32px;border-radius:10px;box-shadow:0 8px 26px rgba(11,22,36,0.06);border:1px solid rgba(15,23,42,0.03);animation:fadeInUp 0.6s ease-out;">
        
        <div style="text-align:center;margin-bottom:30px;">
            <img src="{{ asset('images/LOGO.png') }}" alt="CTU Logo" style="width:80px;margin-bottom:15px;">
            <h3 style="margin:0 0 10px;font-size:24px;font-weight:700;color:#002b5c;">Student Affairs and Services Office</h3>
            <p style="margin:0;color:#666;font-size:14px;">Cebu Technological University</p>
        </div>

        <div style="background:#f0f8ff;padding:20px;border-radius:8px;border-left:4px solid #002b5c;margin-bottom:25px;">
            <p style="margin:0 0 15px;font-size:15px;line-height:1.6;color:#333;">
                <strong>Greetings!</strong> We, the <strong>Student Affairs and Services Office (SAS)</strong> of Cebu Technological University, are inviting you to create your account as <strong>College Dean of {{ $invitation->college }}</strong> for OrgSync+.
            </p>
            <p style="margin:0;font-size:14px;line-height:1.6;color:#555;">
                Kindly fill out the form below to proceed with the account creation. Your credentials will be sent to your email address. Thank you.
            </p>
            <p style="margin:15px 0 0;font-size:13px;color:#666;font-style:italic;">
                - SAS Office
            </p>
        </div>

        <form id="acceptInvitationForm">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div style="margin-bottom:16px;">
                <label for="complete_name" style="display:block;color:#333;font-size:0.95rem;margin-bottom:6px;font-weight:600;">Complete Name <span style="color:#dc3545;">*</span></label>
                <input id="complete_name" name="complete_name" type="text" required style="width:100%;padding:12px;border-radius:8px;border:1px solid #e6e9ef;font-size:15px;">
            </div>

            <div style="margin-bottom:16px;">
                <label for="email" style="display:block;color:#333;font-size:0.95rem;margin-bottom:6px;font-weight:600;">CTU Email Address <span style="color:#dc3545;">*</span></label>
                <input id="email" name="email" type="email" required style="width:100%;padding:12px;border-radius:8px;border:1px solid #e6e9ef;font-size:15px;" placeholder="example@ctu.edu.ph">
                <small style="color:#666;font-size:12px;">Use your official CTU email address (e.g., @ctu.edu.ph)</small>
                <div id="emailValidation" style="display:none;margin-top:5px;"></div>
            </div>

            <div style="margin-bottom:16px;">
                <label for="password" style="display:block;color:#333;font-size:0.95rem;margin-bottom:6px;font-weight:600;">Password <span style="color:#dc3545;">*</span></label>
                <div style="position:relative;">
                    <input id="password" name="password" type="password" required style="width:100%;padding:12px 45px 12px 12px;border-radius:8px;border:1px solid #e6e9ef;font-size:15px;">
                    <button type="button" onclick="togglePassword('password', this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#6b7280;padding:5px;display:flex;align-items:center;transition:color 0.2s;" onmouseover="this.style.color='#111'" onmouseout="this.style.color='#6b7280'">
                        <svg class="eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg class="eye-off-icon" style="display:none;" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
                <small style="color:#666;font-size:12px;">Minimum 8 characters</small>
            </div>

            <div style="margin-bottom:20px;">
                <label for="password_confirmation" style="display:block;color:#333;font-size:0.95rem;margin-bottom:6px;font-weight:600;">Confirm Password <span style="color:#dc3545;">*</span></label>
                <div style="position:relative;">
                    <input id="password_confirmation" name="password_confirmation" type="password" required style="width:100%;padding:12px 45px 12px 12px;border-radius:8px;border:1px solid #e6e9ef;font-size:15px;">
                    <button type="button" onclick="togglePassword('password_confirmation', this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#6b7280;padding:5px;display:flex;align-items:center;transition:color 0.2s;" onmouseover="this.style.color='#111'" onmouseout="this.style.color='#6b7280'">
                        <svg class="eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg class="eye-off-icon" style="display:none;" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>
            </div>

            <div style="background:#fff3cd;padding:12px;border-radius:6px;border:1px solid #ffc107;margin-bottom:20px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <i class="fas fa-info-circle" style="color:#856404;font-size:18px;"></i>
                    <small style="color:#856404;font-size:13px;">
                        <strong>College Assigned:</strong> {{ $invitation->college }}
                    </small>
                </div>
            </div>

            <button type="submit" id="submitBtn" style="width:100%;padding:14px;background:#002b5c;color:#fff;border:none;border-radius:8px;font-size:16px;font-weight:600;cursor:pointer;transition:all 0.3s;" onmouseover="this.style.background='#003d7a'" onmouseout="this.style.background='#002b5c'">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>

        <div style="text-align:center;margin-top:20px;padding-top:20px;border-top:1px solid #e9ecef;">
            <small style="color:#666;font-size:13px;">
                Already have an account? <a href="{{ route('login') }}" style="color:#002b5c;text-decoration:none;font-weight:600;">Sign in here</a>
            </small>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// CTU Email validation
const emailInput = document.getElementById('email');
const emailValidation = document.getElementById('emailValidation');

function isCtuEmail(email) {
    const ctuDomains = ['@ctu.edu.ph', '@ctumain.edu.ph', '@ctu.edu'];
    email = email.toLowerCase().trim();
    return ctuDomains.some(domain => email.endsWith(domain));
}

emailInput.addEventListener('blur', function() {
    const email = this.value.trim();
    if (email && !isCtuEmail(email)) {
        emailValidation.style.display = 'block';
        emailValidation.innerHTML = '<span style="color:#dc3545;font-size:12px;"><i class="fas fa-exclamation-circle"></i> Please use a valid CTU email address (@ctu.edu.ph)</span>';
        this.style.borderColor = '#dc3545';
    } else if (email && isCtuEmail(email)) {
        emailValidation.style.display = 'block';
        emailValidation.innerHTML = '<span style="color:#28a745;font-size:12px;"><i class="fas fa-check-circle"></i> Valid CTU email</span>';
        this.style.borderColor = '#28a745';
    } else {
        emailValidation.style.display = 'none';
        this.style.borderColor = '#e6e9ef';
    }
});

document.getElementById('acceptInvitationForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    // Validate CTU email before submission
    const email = emailInput.value.trim();
    if (!isCtuEmail(email)) {
        Swal.fire({
            icon: 'warning',
            title: 'Invalid Email',
            text: 'Please use your official CTU email address (@ctu.edu.ph)',
            confirmButtonColor: '#002b5c'
        });
        return;
    }
    
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    try {
        const response = await fetch('{{ route("college-dean.accept-invitation", $token) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (response.ok && result.success) {
            Swal.fire({
                icon: 'success',
                title: 'Account Created!',
                html: `
                    <p>${result.message}</p>
                    <div style="margin-top:15px;padding:12px;background:#f8f9fa;border-radius:6px;">
                        <p style="margin:0 0 5px;font-weight:600;">Your Username:</p>
                        <p style="margin:0;font-family:monospace;font-size:16px;color:#002b5c;">${result.username}</p>
                    </div>
                `,
                confirmButtonText: 'Go to Login',
                confirmButtonColor: '#002b5c'
            }).then(() => {
                window.location.href = '{{ route("login") }}';
            });
        } else {
            // Handle validation errors (422 response) and other errors
            let errorMessage = 'Failed to create account.';
            let errorTitle = 'Error';
            
            // Check for Laravel validation errors
            if (result.errors) {
                errorTitle = 'Validation Error';
                const errorList = Object.values(result.errors).flat();
                errorMessage = errorList.join('<br>');
            } else if (result.message) {
                errorMessage = result.message;
            }
            
            // Check for specific email uniqueness error
            if (errorMessage.toLowerCase().includes('email') && errorMessage.toLowerCase().includes('taken')) {
                errorTitle = 'Email Already Registered';
                errorMessage = 'This email address is already registered. Please use a different email or contact the SAS administrator if you need assistance.';
            }
            
            Swal.fire({
                icon: 'error',
                title: errorTitle,
                html: errorMessage,
                confirmButtonColor: '#002b5c'
            });
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    } catch (error) {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Connection Error',
            text: 'Failed to connect to the server. Please check your internet connection and try again.',
            confirmButtonColor: '#002b5c'
        });
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
});
</script>
@endsection

@extends('layouts.app')

@section('title', 'Change Password')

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
    <div style="position:relative;z-index:2;width:100%;max-width:520px;background:#fff;padding:26px;border-radius:10px;box-shadow:0 8px 26px rgba(11,22,36,0.06);border:1px solid rgba(15,23,42,0.03);animation:fadeInUp 0.6s ease-out;">
        <div style="display:flex;align-items:center;margin-bottom:12px;">
            <div style="font-size:22px;margin-right:10px;">🔐</div>
            <h3 style="margin:0;font-size:20px;font-weight:600;color:#111;">Change Your Password</h3>
        </div>

        @if(session('error'))
            <div style="background:#ffe6e6;padding:12px;border-radius:6px;margin-bottom:12px;color:#a00;">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('user.password.change') }}">
            @csrf

            {{-- Show user's email for confirmation (read-only) --}}
            @if(session('logged_in') && session('user_id'))
                @php
                    $user = \App\Models\User::find(session('user_id'));
                    $display = $user ? ($user->complete_name ?? $user->username ?? $user->user_email ?? 'User') : session('user_name', 'User');
                    $role = $user ? ($user->user_role ?? $user->role ?? null) : session('user_role');
                    $roleLabel = $role ? ucwords(str_replace(['_', '-'], ' ', $role)) : null;
                @endphp
                <div style="margin-bottom:14px;">
                    <label for="user_display" style="display:block;color:#6b7280;font-size:0.95rem;margin-bottom:6px;">Account</label>
                    <div id="user_display" style="display:flex;align-items:center;gap:10px;width:100%;padding:10px;border-radius:8px;border:1px solid #e6e9ef;background:#f8fafc;">
                        <div style="flex:1;color:#0f172a;font-weight:600;">{{ $display }}</div>
                        @if($roleLabel)
                            <div style="font-size:0.8rem;color:#2563eb;background:rgba(37,99,235,0.08);padding:6px 10px;border-radius:999px;border:1px solid rgba(37,99,235,0.12);">{{ $roleLabel }}</div>
                        @endif
                    </div>
                </div>
            @endif

            <div style="margin-bottom:12px;">
                <label for="password">New Password</label>
                <div style="position:relative;">
                    <input id="password" name="password" type="password" required style="width:100%;padding:10px 40px 10px 10px;border-radius:8px;border:1px solid #e6e9ef;">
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
                @error('password')<div style="color:#a00;font-size:0.9rem;">{{ $message }}</div>@enderror
            </div>

            <div style="margin-bottom:16px;">
                <label for="password_confirmation">Confirm New Password</label>
                <div style="position:relative;">
                    <input id="password_confirmation" name="password_confirmation" type="password" required style="width:100%;padding:10px 40px 10px 10px;border-radius:8px;border:1px solid #e6e9ef;">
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

            <button type="submit" style="background:#0b63e6;color:#fff;padding:10px 18px;border-radius:8px;border:none;box-shadow:0 6px 12px rgba(11,99,230,0.12);">Save New Password</button>
        </form>
    </div>
</div>
@endsection

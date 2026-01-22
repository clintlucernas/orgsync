@extends('layouts.app')

@section('title', 'Invitation Invalid')

@section('content')
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;position:relative;padding:20px;">
    <div style="position:absolute;top:0;left:0;width:100%;height:100%;background:url('{{ asset('images/CTU_BG.jpg') }}') center/cover no-repeat;filter:blur(8px);z-index:1;"></div>
    <div style="position:relative;z-index:2;width:100%;max-width:500px;background:#fff;padding:40px;border-radius:10px;box-shadow:0 8px 26px rgba(11,22,36,0.06);text-align:center;">
        
        @if($reason === 'already_accepted')
            <div style="font-size:64px;color:#ffc107;margin-bottom:20px;">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 style="margin:0 0 15px;color:#002b5c;font-size:24px;font-weight:700;">Invitation Already Used</h2>
            <p style="margin:0 0 25px;color:#666;font-size:15px;line-height:1.6;">
                This invitation has already been accepted and an account has been created.
            </p>
        @elseif($reason === 'dean_exists')
            <div style="font-size:64px;color:#17a2b8;margin-bottom:20px;">
                <i class="fas fa-user-check"></i>
            </div>
            <h2 style="margin:0 0 15px;color:#002b5c;font-size:24px;font-weight:700;">Dean Already Assigned</h2>
            <p style="margin:0 0 25px;color:#666;font-size:15px;line-height:1.6;">
                A College Dean has already been assigned for <strong>{{ $college ?? 'this college' }}</strong>. 
                This invitation is no longer valid.
            </p>
            <p style="margin:0 0 25px;color:#888;font-size:13px;">
                If you believe this is an error, please contact the SAS Office.
            </p>
        @else
            <div style="font-size:64px;color:#dc3545;margin-bottom:20px;">
                <i class="fas fa-times-circle"></i>
            </div>
            <h2 style="margin:0 0 15px;color:#002b5c;font-size:24px;font-weight:700;">Invitation Expired</h2>
            <p style="margin:0 0 25px;color:#666;font-size:15px;line-height:1.6;">
                This invitation link has expired or is no longer valid. Please contact the SAS Office for a new invitation.
            </p>
        @endif

        <a href="{{ route('login') }}" style="display:inline-block;padding:12px 30px;background:#002b5c;color:#fff;text-decoration:none;border-radius:8px;font-weight:600;transition:all 0.3s;" onmouseover="this.style.background='#003d7a'" onmouseout="this.style.background='#002b5c'">
            <i class="fas fa-arrow-left"></i> Back to Login
        </a>
    </div>
</div>
@endsection

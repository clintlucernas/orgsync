@extends('layouts.app')

@section('title', 'Student Organization Account Creation | OrgSync+')

@push('styles')
<style>
.org-form-container {
    max-width: 900px;
    margin: 40px auto;
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    padding: 40px 32px;
    display: flex;
    gap: 40px;
}
.org-form-fields {
    flex: 2;
}
.org-form-fields h2 {
    font-size: 1.3rem;
    margin-bottom: 18px;
    color: #1a2a4f;
    font-weight: 700;
}
.org-form-fields label {
    font-weight: 500;
    color: #1a2a4f;
    margin-bottom: 6px;
    display: block;
}
.org-form-fields input, .org-form-fields textarea {
    width: 100%;
    padding: 10px 14px;
    border-radius: 6px;
    border: 1px solid #1a2a4f33;
    margin-bottom: 18px;
    font-size: 1rem;
    background: #f5f8ff;
}
.org-form-fields input[type="file"] {
    background: none;
    border: none;
    margin-bottom: 18px;
}
.org-form-fields button {
    background: #ff6f1a;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 12px 32px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    margin-top: 10px;
}
.org-form-fields button:hover {
    background: #e65c00;
}
.org-form-side {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 24px;
}
.org-logo-preview {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    background: #0a2a5c;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.2rem;
    margin-bottom: 8px;
}
.org-upload-btn {
    background: #5fd68b;
    color: #fff;
    border: none;
    border-radius: 24px;
    padding: 12px 32px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    margin-bottom: 8px;
}
.org-upload-btn:hover {
    background: #3bbf6c;
}
.org-id-upload {
    margin-top: 16px;
    text-align: center;
}
.org-id-upload label {
    font-size: 0.95rem;
    color: #1a2a4f;
    margin-bottom: 6px;
}
.org-id-upload input[type="file"] {
    margin-top: 8px;
}
.success-message {
    background: #e6ffe6;
    color: #1a2a4f;
    border: 1px solid #5fd68b;
    border-radius: 8px;
    padding: 16px;
    margin-bottom: 20px;
    text-align: center;
    font-weight: 600;
}
</style>
@endpush

@section('content')
<div class="org-form-container">
    <div class="org-form-fields">
        <h2>+ Create New Organization Account</h2>
        <form method="POST" action="{{ route('account-portal.store') }}">
            @csrf
            <label for="organization_name">Organization Name *</label>
            <input type="text" name="organization_name" id="organization_name" required placeholder="Enter your organization name">

            <label for="email">Organization Email Address *</label>
            <input type="email" name="email" id="email" required placeholder="Enter your organization email">

            <label for="password">Password *</label>
            <input type="password" name="password" id="password" required placeholder="Create a secure password">

            <label for="password_confirmation">Confirm Password *</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Confirm your password">

            <button type="submit">Create New Account</button>
        </form>
    </div>
</div>
@endsection

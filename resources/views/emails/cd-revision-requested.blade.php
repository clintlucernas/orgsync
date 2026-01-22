@extends('layouts.emails')

@section('content')
    <h2>Revision Requested for {{ $organization->organization_name ?? 'Your Organization' }}</h2>

    <p>Dear {{ $organization->organization_name ?? 'Organization Representative' }},</p>

    <p>The Campus Director has reviewed your accreditation application and has requested revisions to your submission.</p>

    @if(!empty($cdComments))
    <h4>Campus Director Comments</h4>
    <p>{!! nl2br(e($cdComments)) !!}</p>
    @endif

    @if(!empty($internalNotes))
    <h4>Revision Instructions</h4>
    <p>{!! nl2br(e($internalNotes)) !!}</p>
    @endif

    <p>Please review your application and the notes above, then return to the accreditation portal to submit the updated documents or information.</p>

    <p>If you have questions or require assistance, please contact Student Affairs Services at <strong>sas@ctu.edu.ph</strong>.</p>

    <p>Thank you,<br>
    Student Affairs Services</p>
@endsection

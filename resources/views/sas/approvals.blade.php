@extends('layouts.dashboard')

@section('title', 'Organization Approvals | OrgSync+')
@section('dashboard-title', 'Organization Approvals')

@section('main-content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Organization Approvals</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Coming Soon!</strong> Organization approval functionality is currently under development.
                    </div>
                    <p>This section will allow SAS administrators to:</p>
                    <ul>
                        <li>Review organization registration applications</li>
                        <li>Approve or reject organization requests</li>
                        <li>Manage organization status and accreditation</li>
                        <li>Track approval workflows</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-12 mt-4">
            <div class="card">
                <div class="card-header">
                    <h4>Uploaded Documents</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Document Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($documents as $document)
                                <tr>
                                    <td>{{ $document['name'] }}</td>
                                    <td>
                                        <a href="{{ asset('uploads/' . $document['path']) }}" target="_blank" class="btn btn-primary">View</a>
                                        <!-- Review Button with Modal -->
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#documentModal{{ $document['id'] }}">
                                            Review
                                        </button>

                                        <!-- Modal for Document Viewing -->
                                        <div class="modal fade" id="documentModal{{ $document['id'] }}" tabindex="-1" aria-labelledby="documentModalLabel{{ $document['id'] }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="documentModalLabel{{ $document['id'] }}">Review: {{ $document['name'] }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <iframe src="{{ asset('uploads/' . $document['path']) }}" width="100%" height="500px" style="border: none;"></iframe>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="button" class="btn btn-primary">Save Review</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
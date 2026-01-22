@extends('layouts.app')

@section('title', 'Edit Organization')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>
                        Edit Organization
                    </h4>
                </div>
                <div class="card-body">
                    <form action="#" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Organization Name</label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="{{ $organization->name ?? '' }}" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="type" class="form-label">Organization Type</label>
                                    <input type="text" class="form-control" id="type" name="type" 
                                           value="{{ $organization->type ?? '' }}">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="president" class="form-label">President</label>
                                    <input type="text" class="form-control" id="president" name="president" 
                                           value="{{ $organization->president ?? '' }}">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="adviser" class="form-label">Adviser</label>
                                    <input type="text" class="form-control" id="adviser" name="adviser" 
                                           value="{{ $organization->adviser ?? '' }}">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="3">{{ $organization->description ?? '' }}</textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_archived" name="is_archived" 
                                               {{ $organization->is_archived ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_archived">
                                            Archive this organization
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                            <a href="{{ route('organizations.show', $organization->id) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show alert that this is a placeholder
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Edit functionality is not yet implemented. This is a placeholder view.');
    });
});
</script>
@endsection
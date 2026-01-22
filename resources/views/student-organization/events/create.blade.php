@extends('layouts.app')

@section('title', 'Create New Event')

@section('styles')
<style>
    .sdg-icon {
        width: 80px;
        height: 80px;
        cursor: pointer;
        border: 3px solid transparent;
        transition: all 0.3s ease;
    }
    .sdg-icon:hover {
        transform: scale(1.1);
        border-color: #0d6efd;
    }
    .sdg-icon.selected {
        border-color: #0d6efd;
        box-shadow: 0 0 10px rgba(13, 110, 253, 0.5);
    }
    .document-section {
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4 mb-4">Create New Event</h1>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('organization.events.store') }}" method="POST" enctype="multipart/form-data" id="eventForm">
        @csrf

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Event Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="event_name" class="form-label">Event Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('event_name') is-invalid @enderror" 
                               id="event_name" name="event_name" value="{{ old('event_name') }}" required>
                        @error('event_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="event_type" class="form-label">Event Type <span class="text-danger">*</span></label>
                        <select class="form-select @error('event_type') is-invalid @enderror" 
                                id="event_type" name="event_type" required>
                            <option value="">Select Event Type</option>
                            <option value="inside" {{ old('event_type') === 'inside' ? 'selected' : '' }}>Inside Event</option>
                            <option value="outside" {{ old('event_type') === 'outside' ? 'selected' : '' }}>Outside Event</option>
                        </select>
                        @error('event_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="location" class="form-label">Venue/Location <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('location') is-invalid @enderror" 
                               id="location" name="location" value="{{ old('location') }}" required>
                        @error('location')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                               id="start_date" name="start_date" value="{{ old('start_date') }}" required min="{{ \Carbon\Carbon::today()->toDateString() }}">
                        @error('start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                               id="end_date" name="end_date" value="{{ old('end_date') }}" required min="{{ \Carbon\Carbon::today()->toDateString() }}">
                        @error('end_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Event Description <span class="text-danger">*</span></label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- SDG Alignment Section -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-leaf"></i> Sustainable Development Goals (SDG)</h5>
            </div>
            <div class="card-body">
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="is_sdg_aligned" 
                           name="is_sdg_aligned" value="1" {{ old('is_sdg_aligned') ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_sdg_aligned">
                        This event is aligned with UN Sustainable Development Goals
                    </label>
                </div>

                <div id="sdgSelection" style="display: {{ old('is_sdg_aligned') ? 'block' : 'none' }};">
                    <p class="text-muted mb-3">Select the SDG(s) that align with your event:</p>
                    <div class="row g-3">
                        @php
                            $sdgs = [
                                1 => ['name' => 'No Poverty', 'color' => '#E5243B'],
                                2 => ['name' => 'Zero Hunger', 'color' => '#DDA63A'],
                                3 => ['name' => 'Good Health and Well-being', 'color' => '#4C9F38'],
                                4 => ['name' => 'Quality Education', 'color' => '#C5192D'],
                                5 => ['name' => 'Gender Equality', 'color' => '#FF3A21'],
                                6 => ['name' => 'Clean Water and Sanitation', 'color' => '#26BDE2'],
                                7 => ['name' => 'Affordable and Clean Energy', 'color' => '#FCC30B'],
                                8 => ['name' => 'Decent Work and Economic Growth', 'color' => '#A21942'],
                                9 => ['name' => 'Industry, Innovation and Infrastructure', 'color' => '#FD6925'],
                                10 => ['name' => 'Reduced Inequalities', 'color' => '#DD1367'],
                                11 => ['name' => 'Sustainable Cities and Communities', 'color' => '#FD9D24'],
                                12 => ['name' => 'Responsible Consumption and Production', 'color' => '#BF8B2E'],
                                13 => ['name' => 'Climate Action', 'color' => '#3F7E44'],
                                14 => ['name' => 'Life Below Water', 'color' => '#0A97D9'],
                                15 => ['name' => 'Life on Land', 'color' => '#56C02B'],
                                16 => ['name' => 'Peace, Justice and Strong Institutions', 'color' => '#00689D'],
                                17 => ['name' => 'Partnerships for the Goals', 'color' => '#19486A'],
                            ];
                        @endphp

                        @foreach($sdgs as $number => $sdg)
                            <div class="col-6 col-md-3 col-lg-2 text-center">
                                <div class="sdg-icon-container" data-sdg="{{ $number }}">
                                    <div class="sdg-icon" style="background-color: {{ $sdg['color'] }}; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 24px; border-radius: 8px;">
                                        {{ $number }}
                                    </div>
                                    <p class="small mt-2 mb-0">{{ $sdg['name'] }}</p>
                                    <input type="checkbox" name="selected_sdgs[]" value="{{ $number }}" 
                                           class="sdg-checkbox" style="display: none;" 
                                           {{ in_array($number, old('selected_sdgs', [])) ? 'checked' : '' }}>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Documents Section -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-file-pdf"></i> Required Documents</h5>
            </div>
            <div class="card-body">
                <!-- Inside Event Documents -->
                <div id="insideDocuments" class="document-section" style="display: none;">
                    <h6 class="mb-3">Documents for Inside Events</h6>
                    
                    <div class="mb-3">
                        <label for="letter_of_intent_inside" class="form-label">Letter of Intent <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="letter_of_intent_inside" 
                               name="letter_of_intent" accept=".pdf">
                        <small class="text-muted">PDF only, max 10MB</small>
                    </div>

                    <div class="mb-3">
                        <label for="letter_for_venue_inside" class="form-label">Program Flow / Letter for Venue</label>
                        <input type="file" class="form-control" id="letter_for_venue_inside" 
                               name="letter_for_venue" accept=".pdf">
                        <small class="text-muted">PDF only, max 10MB</small>
                    </div>
                </div>

                <!-- Outside Event Documents -->
                <div id="outsideDocuments" class="document-section" style="display: none;">
                    <h6 class="mb-3">Documents for Outside Events</h6>
                    
                    <div class="mb-3">
                        <label for="letter_of_intent_outside" class="form-label">Letter of Intent <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="letter_of_intent_outside" 
                               name="letter_of_intent" accept=".pdf">
                        <small class="text-muted">PDF only, max 10MB</small>
                    </div>

                    <div class="mb-3">
                        <label for="outside_event_form" class="form-label">Outside Event Form <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="outside_event_form" 
                               name="outside_event_form" accept=".pdf">
                        <small class="text-muted">PDF only, max 10MB</small>
                    </div>

                    <div class="mb-3">
                        <label for="letter_for_venue_outside" class="form-label">Letter from Adviser</label>
                        <input type="file" class="form-control" id="letter_for_venue_outside" 
                               name="letter_for_venue" accept=".pdf">
                        <small class="text-muted">PDF only, max 10MB</small>
                    </div>

                    <div class="mb-3">
                        <label for="letter_for_participation" class="form-label">List of Participants</label>
                        <input type="file" class="form-control" id="letter_for_participation" 
                               name="letter_for_participation" accept=".pdf">
                        <small class="text-muted">PDF only, max 10MB</small>
                    </div>

                    <div class="mb-3">
                        <label for="recommending_approval" class="form-label">Letter for Campus Director</label>
                        <input type="file" class="form-control" id="recommending_approval" 
                               name="recommending_approval" accept=".pdf">
                        <small class="text-muted">PDF only, max 10MB</small>
                    </div>
                </div>

                <!-- Other Documents -->
                <div class="mb-3">
                    <label for="other_documents" class="form-label">Other Supporting Documents</label>
                    <input type="file" class="form-control" id="other_documents" 
                           name="other_documents[]" accept=".pdf" multiple>
                    <small class="text-muted">You can upload multiple PDF files</small>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between mb-4">
            <a href="{{ route('organization.events.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Cancel
            </a>
            <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                <span class="submit-text">
                    <i class="fas fa-paper-plane"></i> Submit Event
                </span>
                <span class="submit-loading" style="display: none;">
                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                    Submitting...
                </span>
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form submission loading effect
    const eventForm = document.getElementById('eventForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = submitBtn.querySelector('.submit-text');
    const submitLoading = submitBtn.querySelector('.submit-loading');
    
    eventForm.addEventListener('submit', function(e) {
        // Client-side validation to prevent past dates
        const todayStr = new Date().toISOString().split('T')[0];
        if (startDate.value && startDate.value < todayStr) {
            e.preventDefault();
            Swal.fire('Error', 'Start date cannot be in the past', 'error');
            return;
        }

        if (endDate.value && startDate.value && endDate.value < startDate.value) {
            e.preventDefault();
            Swal.fire('Error', 'End date cannot be before the start date', 'error');
            return;
        }

        // Disable the button and show loading state
        submitBtn.disabled = true;
        submitText.style.display = 'none';
        submitLoading.style.display = 'inline-block';
    });
    
    // Toggle SDG selection
    const sdgCheckbox = document.getElementById('is_sdg_aligned');
    const sdgSelection = document.getElementById('sdgSelection');
    
    sdgCheckbox.addEventListener('change', function() {
        sdgSelection.style.display = this.checked ? 'block' : 'none';
        if (!this.checked) {
            document.querySelectorAll('.sdg-checkbox').forEach(cb => {
                cb.checked = false;
            });
            document.querySelectorAll('.sdg-icon').forEach(icon => {
                icon.classList.remove('selected');
            });
        }
    });

    // SDG icon selection
    document.querySelectorAll('.sdg-icon-container').forEach(container => {
        container.addEventListener('click', function() {
            const checkbox = this.querySelector('.sdg-checkbox');
            const icon = this.querySelector('.sdg-icon');
            
            checkbox.checked = !checkbox.checked;
            icon.classList.toggle('selected', checkbox.checked);
        });
    });

    // Event type change handler
    const eventTypeSelect = document.getElementById('event_type');
    const insideDocuments = document.getElementById('insideDocuments');
    const outsideDocuments = document.getElementById('outsideDocuments');
    
    eventTypeSelect.addEventListener('change', function() {
        insideDocuments.style.display = 'none';
        outsideDocuments.style.display = 'none';
        
        if (this.value === 'inside') {
            insideDocuments.style.display = 'block';
        } else if (this.value === 'outside') {
            outsideDocuments.style.display = 'block';
        }
    });

    // Trigger on page load if value exists
    if (eventTypeSelect.value) {
        eventTypeSelect.dispatchEvent(new Event('change'));
    }

    // Date validation
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    
    startDate.addEventListener('change', function() {
        endDate.min = this.value;
        if (endDate.value && endDate.value < this.value) {
            endDate.value = this.value;
        }
    });
});
</script>
@endsection

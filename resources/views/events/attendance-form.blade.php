<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Event Attendance - {{ $event->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .attendance-container {
            max-width: 600px;
            margin: 0 auto;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            border: none;
            overflow: hidden;
        }

        .event-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .event-header h1 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .event-header p {
            margin: 5px 0;
            opacity: 0.9;
        }

        .form-section {
            padding: 30px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }

        .form-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 2px solid #e0e0e0;
            padding: 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .rating-input {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .rating-btn {
            width: 50px;
            height: 50px;
            border: 2px solid #e0e0e0;
            background: white;
            border-radius: 10px;
            font-size: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .rating-btn:hover {
            border-color: #667eea;
            transform: scale(1.1);
        }

        .rating-btn.active {
            background: #667eea;
            border-color: #667eea;
            color: white;
        }

        .rating-btn input[type="radio"] {
            display: none;
        }

        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 40px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            border: none;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        .success-message {
            text-align: center;
            padding: 40px;
        }

        .success-message i {
            font-size: 64px;
            color: #28a745;
            margin-bottom: 20px;
        }

        .required {
            color: #dc3545;
        }

        .member-fields, .guest-fields {
            display: none;
        }

        .member-fields.active, .guest-fields.active {
            display: block;
        }

        #rating-section {
            display: none;
        }

        #rating-section.active {
            display: block;
        }
    </style>
</head>
<body>
    <div class="attendance-container">
        <div class="card">
            <div class="event-header">
                @if(isset($organization) && $organization->logo_path)
                    <img src="{{ asset('storage/' . $organization->logo_path) }}" alt="Logo" 
                         style="width: 60px; height: 60px; border-radius: 50%; margin-bottom: 15px; object-fit: cover;">
                @endif
                <h1><i class="fas fa-calendar-check"></i> {{ $event->name }}</h1>
                @if(isset($organization))
                    <p><i class="fas fa-building"></i> {{ $organization->organization_name ?? 'Organization' }}</p>
                @endif
                <p><i class="fas fa-map-marker-alt"></i> {{ $event->location }}</p>
                <p><i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y') }}</p>
            </div>

            <div id="attendance-form-section" class="form-section">
                <div id="error-alert" class="alert alert-danger" style="display: none;"></div>

                <h5 class="section-title">
                    <i class="fas fa-user-check"></i> Attendance Registration
                </h5>

                <form id="attendance-form">
                    <!-- Attendee Type Selection -->
                    <div class="mb-3">
                        <label for="attendee_type" class="form-label">
                            I am a <span class="required">*</span>
                        </label>
                        <select class="form-select" id="attendee_type" name="attendee_type" required>
                            <option value="">Select Type</option>
                            <option value="member">Member of this Organization</option>
                            <option value="guest">Guest / Non-Member</option>
                        </select>
                    </div>

                    <!-- Common Fields -->
                    <div class="mb-3">
                        <label for="full_name" class="form-label">
                            Full Name <span class="required">*</span>
                        </label>
                        <input type="text" class="form-control" id="full_name" name="full_name" 
                               placeholder="Enter your full name" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Email Address
                        </label>
                        <input type="email" class="form-control" id="email" name="email" 
                               placeholder="Enter your email address">
                    </div>

                    <div class="mb-3">
                        <label for="contact_number" class="form-label">
                            Contact Number
                        </label>
                        <input type="text" class="form-control" id="contact_number" name="contact_number" 
                               placeholder="Enter your contact number (11 digits)" maxlength="11" pattern="[0-9]{11}">
                        <small class="text-muted">Enter exactly 11 digits</small>
                    </div>

                    <!-- Member-specific Fields -->
                    <div class="member-fields">
                        <div class="mb-3">
                            <label for="student_id" class="form-label">
                                Student ID <span class="required">*</span>
                            </label>
                            <input type="text" class="form-control" id="student_id" name="student_id" 
                                   placeholder="Enter your student ID (7 digits)" maxlength="7" pattern="[0-9]{7}">
                            <small class="text-muted">Enter exactly 7 digits</small>
                        </div>
                    </div>

                    <!-- Guest-specific Fields -->
                    <div class="guest-fields">
                        <div class="mb-3">
                            <label for="organization_name" class="form-label">
                                Organization/Company Name
                            </label>
                            <input type="text" class="form-control" id="organization_name" name="organization_name" 
                                   placeholder="Enter your organization or company name">
                        </div>
                        <div class="mb-3">
                            <label for="affiliation" class="form-label">
                                Affiliation/Department
                            </label>
                            <input type="text" class="form-control" id="affiliation" name="affiliation" 
                                   placeholder="Enter your affiliation or department">
                        </div>
                    </div>

                    <button type="submit" class="btn-submit" id="submit-btn">
                        <i class="fas fa-check-circle"></i> Register Attendance
                    </button>
                </form>
            </div>

            <!-- Rating Section (shown after attendance registration) -->
            <div id="rating-section" class="form-section">
                <div class="text-center mb-4">
                    <i class="fas fa-check-circle text-success" style="font-size: 48px;"></i>
                    <h5 class="mt-3 text-success">Attendance Recorded!</h5>
                    <p class="text-muted">Please take a moment to rate this event.</p>
                </div>

                <form id="rating-form">
                    <input type="hidden" id="attendee_id" name="attendee_id">
                    
                    <div class="mb-3">
                        <label class="form-label">
                            How would you rate this event? <span class="required">*</span>
                        </label>
                        <div class="rating-input">
                            @for($i = 1; $i <= 5; $i++)
                                <label class="rating-btn" data-rating="{{ $i }}">
                                    <input type="radio" name="rating" value="{{ $i }}" required>
                                    <i class="fas fa-star"></i>
                                </label>
                            @endfor
                        </div>
                        <small class="text-muted">1 = Poor, 5 = Excellent</small>
                    </div>

                    <div class="mb-4">
                        <label for="feedback" class="form-label">
                            Additional Comments (Optional)
                        </label>
                        <textarea class="form-control" id="feedback" name="feedback" rows="4" 
                                  placeholder="Share your thoughts about the event..."></textarea>
                    </div>

                    <button type="submit" class="btn-submit" id="rating-submit-btn">
                        <i class="fas fa-paper-plane"></i> Submit Rating
                    </button>
                    
                    <button type="button" class="btn btn-outline-secondary w-100 mt-3" id="skip-rating-btn">
                        Skip Rating
                    </button>
                </form>
            </div>

            <!-- Final Success Message -->
            <div id="success-message" class="form-section" style="display: none;">
                <div class="success-message">
                    <i class="fas fa-check-circle"></i>
                    <h3>Thank You!</h3>
                    <p class="text-success">Your attendance and feedback have been recorded successfully.</p>
                    <p class="text-muted mt-3">You may now close this page.</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <p style="color: white; opacity: 0.9;">
                <small>&copy; {{ date('Y') }} OrgSync+ | Student Affairs Services</small>
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const eventId = {{ $event->event_id }};
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Attendee type toggle
        document.getElementById('attendee_type').addEventListener('change', function() {
            const memberFields = document.querySelector('.member-fields');
            const guestFields = document.querySelector('.guest-fields');
            const studentIdInput = document.getElementById('student_id');
            
            memberFields.classList.remove('active');
            guestFields.classList.remove('active');
            studentIdInput.removeAttribute('required');
            
            if (this.value === 'member') {
                memberFields.classList.add('active');
                studentIdInput.setAttribute('required', 'required');
            } else if (this.value === 'guest') {
                guestFields.classList.add('active');
            }
        });

        // Rating button interaction
        document.querySelectorAll('.rating-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.rating-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Attendance form submission
        document.getElementById('attendance-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submit-btn');
            const errorAlert = document.getElementById('error-alert');
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Registering...';
            errorAlert.style.display = 'none';

            const formData = {
                attendee_type: document.getElementById('attendee_type').value,
                full_name: document.getElementById('full_name').value,
                email: document.getElementById('email').value,
                contact_number: document.getElementById('contact_number').value,
                student_id: document.getElementById('student_id').value,
                organization_name: document.getElementById('organization_name').value,
                affiliation: document.getElementById('affiliation').value,
            };

            try {
                const response = await fetch(`/event-attendance/${eventId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();

                if (data.success) {
                    // Store attendee_id for rating
                    document.getElementById('attendee_id').value = data.attendee_id;
                    
                    // Show rating section
                    document.getElementById('attendance-form-section').style.display = 'none';
                    document.getElementById('rating-section').classList.add('active');
                } else {
                    errorAlert.textContent = data.message || 'Failed to register attendance';
                    errorAlert.style.display = 'block';
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-check-circle"></i> Register Attendance';
                }
            } catch (error) {
                console.error('Error:', error);
                errorAlert.textContent = 'An error occurred. Please try again.';
                errorAlert.style.display = 'block';
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-check-circle"></i> Register Attendance';
            }
        });

        // Rating form submission
        document.getElementById('rating-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('rating-submit-btn');
            const selectedRating = document.querySelector('input[name="rating"]:checked');
            
            if (!selectedRating) {
                alert('Please select a rating');
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';

            const formData = {
                attendee_id: document.getElementById('attendee_id').value,
                rating: selectedRating.value,
                feedback: document.getElementById('feedback').value,
            };

            try {
                const response = await fetch(`/event-attendance/${eventId}/rating`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();

                // Show success message regardless
                document.getElementById('rating-section').style.display = 'none';
                document.getElementById('success-message').style.display = 'block';
            } catch (error) {
                console.error('Error:', error);
                // Still show success for attendance
                document.getElementById('rating-section').style.display = 'none';
                document.getElementById('success-message').style.display = 'block';
            }
        });

        // Skip rating button
        document.getElementById('skip-rating-btn').addEventListener('click', function() {
            document.getElementById('rating-section').style.display = 'none';
            document.getElementById('success-message').style.display = 'block';
        });
    </script>
</body>
</html>

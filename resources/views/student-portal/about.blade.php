@extends('student-portal.layout')

@section('title', 'About OrgSync+')

@section('content')
<!-- Hero Section -->
<section class="about-hero">
    <div class="about-hero-bg">
        <div class="about-hero-overlay"></div>
    </div>
    <div class="container">
        <div class="about-hero-content">
            <div class="hero-badge">
                <i class="fas fa-info-circle"></i>
                <span>About Us</span>
            </div>
            <h1 class="about-hero-title">
                Welcome to <span class="text-gradient">OrgSync+</span>
            </h1>
            <p class="about-hero-subtitle">
                Empowering student organizations at CTU Main Campus through seamless digital management, 
                collaboration, and community building.
            </p>
        </div>
    </div>
</section>

<!-- What is OrgSync+ Section -->
<section class="section about-intro-section">
    <div class="container">
        <div class="about-intro-grid">
            <div class="about-intro-content">
                <h2 class="section-title">What is OrgSync+?</h2>
                <p class="about-text lead">
                    OrgSync+ is a comprehensive digital platform designed specifically for the student organizations 
                    of Cebu Technological University - Main Campus. It serves as a centralized hub for managing 
                    all aspects of student organization operations.
                </p>
                <p class="about-text">
                    From event management and document processing to member communication and accreditation tracking, 
                    OrgSync+ brings everything together in one seamless, user-friendly experience. Our goal is to 
                    reduce administrative burden, improve transparency, and foster stronger connections within the 
                    CTU community.
                </p>
                <div class="about-stats">
                    <div class="about-stat">
                        <span class="stat-number">{{ $stats['total_organizations'] }}+</span>
                        <span class="stat-label">Accredited Organizations</span>
                    </div>
                    <div class="about-stat">
                        <span class="stat-number">{{ $stats['total_events'] }}+</span>
                        <span class="stat-label">Events Managed</span>
                    </div>
                    <div class="about-stat">
                        <span class="stat-number">{{ $stats['years_active'] }}</span>
                        <span class="stat-label">Years Active</span>
                    </div>
                </div>
            </div>
            <div class="about-intro-image">
                <div class="image-card">
                    <img src="{{ asset('images/SAS IMAGE 2.jpg') }}" alt="OrgSync+ Dashboard" onerror="this.src='{{ asset('images/CTU_BG.jpg') }}'">
                    <div class="image-decoration-1"></div>
                    <div class="image-decoration-2"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Key Features Section -->
<section class="section features-section">
    <div class="container">
        <div class="section-header center">
            <div class="section-badge">
                <i class="fas fa-star"></i>
                <span>Features</span>
            </div>
            <h2 class="section-title">What OrgSync+ Offers</h2>
            <p class="section-subtitle">Discover the powerful features that make managing student organizations easier than ever</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-building"></i>
                </div>
                <h3>Organization Management</h3>
                <p>Comprehensive tools for managing organization profiles, members, officers, and official documents all in one place.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h3>Event Management</h3>
                <p>Plan, submit, and track events with ease. Streamlined approval workflows and automatic documentation.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <h3>Accreditation Tracking</h3>
                <p>Real-time tracking of organization accreditation status with clear visibility into approval stages.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-file-signature"></i>
                </div>
                <h3>Digital Signatures</h3>
                <p>Secure digital signature system for document approvals, eliminating paper-based processes.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <h3>Announcements</h3>
                <p>Stay informed with real-time announcements from SAS, organizations, and campus-wide notifications.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Analytics & Reports</h3>
                <p>Gain insights with comprehensive analytics on events, attendance, and organization activities.</p>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="section how-it-works-section">
    <div class="container">
        <div class="section-header center">
            <div class="section-badge">
                <i class="fas fa-cogs"></i>
                <span>Process</span>
            </div>
            <h2 class="section-title">How It Works</h2>
            <p class="section-subtitle">Simple steps to get involved with student organizations</p>
        </div>
        
        <div class="steps-container">
            <div class="step-card">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Explore</h3>
                    <p>Browse through our list of accredited student organizations and find ones that match your interests.</p>
                </div>
                <div class="step-icon">
                    <i class="fas fa-search"></i>
                </div>
            </div>
            
            <div class="step-connector"></div>
            
            <div class="step-card">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>Connect</h3>
                    <p>Reach out to organizations through their contact information or attend their events to learn more.</p>
                </div>
                <div class="step-icon">
                    <i class="fas fa-handshake"></i>
                </div>
            </div>
            
            <div class="step-connector"></div>
            
            <div class="step-card">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>Join</h3>
                    <p>Apply to become a member through the organization's membership process.</p>
                </div>
                <div class="step-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
            </div>
            
            <div class="step-connector"></div>
            
            <div class="step-card">
                <div class="step-number">4</div>
                <div class="step-content">
                    <h3>Participate</h3>
                    <p>Attend events, contribute to activities, and make the most of your college experience!</p>
                </div>
                <div class="step-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- User Roles Section -->
<section class="section roles-section">
    <div class="container">
        <div class="section-header center">
            <div class="section-badge">
                <i class="fas fa-users-cog"></i>
                <span>Users</span>
            </div>
            <h2 class="section-title">Who Uses OrgSync+?</h2>
            <p class="section-subtitle">Different stakeholders, one unified platform</p>
        </div>
        
        <div class="roles-grid">
            <div class="role-card">
                <div class="role-icon student">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <h3>Students</h3>
                <p>Browse organizations, discover events, and find communities that match your interests and passions.</p>
            </div>
            
            <div class="role-card">
                <div class="role-icon organization">
                    <i class="fas fa-building"></i>
                </div>
                <h3>Student Organizations</h3>
                <p>Manage your organization, submit events, track accreditation, and communicate with members efficiently.</p>
            </div>
            
            <div class="role-card">
                <div class="role-icon adviser">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <h3>Advisers</h3>
                <p>Guide and supervise organizations, review and approve events, and monitor organization activities.</p>
            </div>
            
            <div class="role-card">
                <div class="role-icon sas">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h3>Student Affairs Services</h3>
                <p>Oversee all organizations, manage accreditations, and ensure compliance with university policies.</p>
            </div>
            
            <div class="role-card">
                <div class="role-icon dean">
                    <i class="fas fa-university"></i>
                </div>
                <h3>College Deans</h3>
                <p>Review and endorse college-based organization activities and accreditation applications.</p>
            </div>
            
            <div class="role-card">
                <div class="role-icon director">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h3>Campus Director</h3>
                <p>Final approval authority for major events and organization accreditations.</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="section faq-section">
    <div class="container">
        <div class="section-header center">
            <div class="section-badge">
                <i class="fas fa-question-circle"></i>
                <span>FAQ</span>
            </div>
            <h2 class="section-title">Frequently Asked Questions</h2>
        </div>
        
        <div class="faq-list">
            <div class="faq-item">
                <button class="faq-question">
                    <span>How do I join a student organization?</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>To join a student organization, browse through our list of accredited organizations, find one that interests you, and contact them through their official email or Facebook page. Each organization has its own membership process, which they will guide you through.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <button class="faq-question">
                    <span>How can my organization become accredited?</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>Organizations seeking accreditation must submit an application through OrgSync+ with all required documents including constitution and bylaws, list of officers and members, adviser acceptance letter, and endorsement from the college dean. The application goes through review by SAS and the College Dean before final approval.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <button class="faq-question">
                    <span>Can I attend events from any organization?</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>Yes! Most events are open to all CTU Main Campus students. Check the event details for any specific requirements or restrictions. Some events may be exclusive to organization members.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <button class="faq-question">
                    <span>How do I mark my attendance at an event?</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>During or after attending an event, you can mark your attendance through the event page on the portal. Some events may use QR codes for attendance tracking. Check with the organizing organization for specific instructions.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <button class="faq-question">
                    <span>Who do I contact for technical support?</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>For technical issues or questions about OrgSync+, please contact the Student Affairs Services office or send an email to sas@ctu.edu.ph. For organization-specific inquiries, contact the respective organization directly.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section contact-section">
    <div class="container">
        <div class="contact-card">
            <div class="contact-content">
                <h2>Need More Information?</h2>
                <p>Have questions about student organizations or OrgSync+? We're here to help!</p>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <span class="label">Email</span>
                            <span class="value">sas@ctu.edu.ph</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <span class="label">Phone</span>
                            <span class="value">(032) 402-4060</span>
                        </div>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <span class="label">Location</span>
                            <span class="value">SAS Office, CTU Main Campus</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="contact-actions">
                <a href="mailto:sas@ctu.edu.ph" class="btn btn-primary btn-lg">
                    <i class="fas fa-envelope"></i>
                    Send an Email
                </a>
                <a href="{{ route('portal.organizations') }}" class="btn btn-outline btn-lg">
                    <i class="fas fa-building"></i>
                    Browse Organizations
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // FAQ Accordion
    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', function() {
            const item = this.parentElement;
            const isOpen = item.classList.contains('open');
            
            // Close all other items
            document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
            
            // Toggle current item
            if (!isOpen) {
                item.classList.add('open');
            }
        });
    });
</script>
@endpush

@push('styles')
<style>
    /* About Hero */
    .about-hero {
        position: relative;
        padding: 180px 0 100px;
        text-align: center;
        overflow: hidden;
    }
    
    .about-hero-bg {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, var(--primary-dark) 0%, #1a1a2e 100%);
    }
    
    .about-hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(26, 26, 46, 0.1) 0%, rgba(26, 26, 46, 0.1) 100%);
        opacity: 0.1;
    }
    
    .about-hero-content {
        position: relative;
        z-index: 1;
        max-width: 800px;
        margin: 0 auto;
    }
    
    .about-hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        color: #fff;
        margin: 20px 0;
        line-height: 1.2;
    }
    
    .about-hero-subtitle {
        font-size: 1.25rem;
        color: rgba(255,255,255,0.8);
        line-height: 1.7;
    }
    
    /* About Intro Section */
    .about-intro-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
    }
    
    .about-text.lead {
        font-size: 1.15rem;
        color: var(--text-primary);
        font-weight: 500;
    }
    
    .about-text {
        font-size: 1rem;
        color: var(--text-secondary);
        line-height: 1.8;
        margin-bottom: 20px;
    }
    
    .about-stats {
        display: flex;
        gap: 40px;
        margin-top: 30px;
        padding-top: 30px;
        border-top: 1px solid var(--border-color);
    }
    
    .about-stat .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--primary);
        display: block;
    }
    
    .about-stat .stat-label {
        font-size: 0.9rem;
        color: var(--text-secondary);
    }
    
    .about-intro-image {
        position: relative;
    }
    
    .image-card {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    }
    
    .image-card img {
        width: 100%;
        display: block;
    }
    
    .image-decoration-1,
    .image-decoration-2 {
        position: absolute;
        border-radius: 50%;
    }
    
    .image-decoration-1 {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        top: -30px;
        right: -30px;
        opacity: 0.3;
    }
    
    .image-decoration-2 {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        bottom: -20px;
        left: -20px;
        opacity: 0.5;
    }
    
    /* Features Section */
    .features-section {
        background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
    }
    
    .features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }
    
    .feature-card {
        background: #fff;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        border: 1px solid var(--border-color);
    }
    
    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.1);
    }
    
    .feature-icon {
        width: 60px;
        height: 60px;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--primary-light), rgba(255, 122, 0, 0.1));
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--primary);
        margin-bottom: 20px;
    }
    
    .feature-card h3 {
        font-size: 1.15rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 10px;
    }
    
    .feature-card p {
        font-size: 0.9rem;
        color: var(--text-secondary);
        line-height: 1.6;
        margin: 0;
    }
    
    /* How It Works Section */
    .steps-container {
        display: flex;
        align-items: flex-start;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .step-card {
        background: #fff;
        border-radius: 16px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        width: 220px;
        position: relative;
    }
    
    .step-number {
        position: absolute;
        top: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 36px;
        height: 36px;
        background: var(--primary);
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
    }
    
    .step-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: var(--primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--primary);
        margin: 20px auto;
    }
    
    .step-content h3 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 8px;
    }
    
    .step-content p {
        font-size: 0.85rem;
        color: var(--text-secondary);
        line-height: 1.6;
    }
    
    .step-connector {
        width: 40px;
        height: 2px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
        align-self: center;
        margin-top: 40px;
    }
    
    /* Roles Section */
    .roles-section {
        background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
    }
    
    .roles-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }
    
    .role-card {
        background: #fff;
        border-radius: 16px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    
    .role-card:hover {
        transform: translateY(-5px);
    }
    
    .role-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin: 0 auto 20px;
    }
    
    .role-icon.student { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
    .role-icon.organization { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .role-icon.adviser { background: rgba(139, 92, 246, 0.1); color: #8b5cf6; }
    .role-icon.sas { background: rgba(255, 122, 0, 0.1); color: #ff7a00; }
    .role-icon.dean { background: rgba(236, 72, 153, 0.1); color: #ec4899; }
    .role-icon.director { background: rgba(20, 184, 166, 0.1); color: #14b8a6; }
    
    .role-card h3 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .role-card p {
        font-size: 0.9rem;
        color: var(--text-secondary);
        line-height: 1.6;
        margin: 0;
    }
    
    /* FAQ Section */
    .faq-list {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .faq-item {
        border: 1px solid var(--border-color);
        border-radius: 12px;
        margin-bottom: 12px;
        overflow: hidden;
        background: #fff;
    }
    
    .faq-question {
        width: 100%;
        padding: 20px 25px;
        background: none;
        border: none;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        text-align: left;
        transition: all 0.3s ease;
    }
    
    .faq-question:hover {
        background: #f8fafc;
    }
    
    .faq-question i {
        transition: transform 0.3s ease;
        color: var(--primary);
    }
    
    .faq-item.open .faq-question i {
        transform: rotate(180deg);
    }
    
    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }
    
    .faq-item.open .faq-answer {
        max-height: 300px;
    }
    
    .faq-answer p {
        padding: 0 25px 20px;
        color: var(--text-secondary);
        line-height: 1.7;
        margin: 0;
    }
    
    /* Contact Section */
    .contact-section {
        background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
    }
    
    .contact-card {
        background: linear-gradient(135deg, var(--primary-dark), #1a1a2e);
        border-radius: 24px;
        padding: 50px;
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 40px;
        align-items: center;
        color: #fff;
    }
    
    .contact-content h2 {
        font-size: 2rem;
        margin-bottom: 10px;
    }
    
    .contact-content > p {
        opacity: 0.8;
        margin-bottom: 30px;
    }
    
    .contact-info {
        display: flex;
        gap: 30px;
        flex-wrap: wrap;
    }
    
    .contact-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .contact-item i {
        width: 40px;
        height: 40px;
        background: rgba(255,255,255,0.1);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .contact-item .label {
        display: block;
        font-size: 0.75rem;
        opacity: 0.6;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .contact-item .value {
        font-weight: 500;
    }
    
    .contact-actions {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .contact-actions .btn-outline {
        border-color: rgba(255,255,255,0.3);
        color: #fff;
    }
    
    .contact-actions .btn-outline:hover {
        background: rgba(255,255,255,0.1);
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .about-intro-grid {
            grid-template-columns: 1fr;
        }
        
        .features-grid,
        .roles-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .contact-card {
            grid-template-columns: 1fr;
            text-align: center;
        }
        
        .contact-info {
            justify-content: center;
        }
        
        .contact-actions {
            flex-direction: row;
            justify-content: center;
        }
    }
    
    @media (max-width: 768px) {
        .about-hero-title {
            font-size: 2.5rem;
        }
        
        .about-stats {
            flex-direction: column;
            gap: 20px;
        }
        
        .features-grid,
        .roles-grid {
            grid-template-columns: 1fr;
        }
        
        .steps-container {
            flex-direction: column;
            align-items: center;
        }
        
        .step-connector {
            width: 2px;
            height: 30px;
            margin: 0;
        }
        
        .contact-info {
            flex-direction: column;
            align-items: center;
        }
        
        .contact-actions {
            flex-direction: column;
            width: 100%;
        }
    }
</style>
@endpush

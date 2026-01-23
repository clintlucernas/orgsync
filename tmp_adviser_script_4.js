
// Function to show specific sections
function showSection(sectionName) {
    // Ensure sidebar is visible and expanded
    const sidebar = document.querySelector('.org-sidebar');
    if (sidebar) {
        sidebar.style.display = 'block';
        sidebar.style.visibility = 'visible';
        sidebar.style.opacity = '1';
        sidebar.classList.remove('collapsed');
        const menuToggle = document.getElementById('menuToggle');
        if (menuToggle) {
            menuToggle.setAttribute('aria-expanded', 'true');
            const menuLabel = menuToggle.querySelector('.menu-label');
            if (menuLabel) {
                menuLabel.textContent = 'MENU';
            }
        }
        console.log('Adviser sidebar visibility ensured');
    }
    
    // Hide all dashboard content sections
    const allSections = document.querySelectorAll('.dashboard-content');
    allSections.forEach(section => {
        section.style.display = 'none';
    });
    
    // Show the requested section
    const targetSection = document.getElementById(sectionName);
    if (targetSection) {
        targetSection.style.display = 'block';
    }
    
    // Load dynamic content based on section
    if (sectionName === 'leaderboard') {
        loadStandaloneLeaderboard();
    } else if (sectionName === 'calendar') {
        loadCalendar();
    } else if (sectionName === 'announcement') {
        loadAnnouncements();
    } else if (sectionName === 'home') {
        loadHome();
    } else if (sectionName === 'personnel') {
        loadPersonnel();
    } else if (sectionName === 'accreditation') {
        loadAccreditation();
    } else if (sectionName === 'events') {
        loadEvents();
    } else if (sectionName === 'finance') {
        loadFinance();
    } else if (sectionName === 'organizations') {
        loadOrganizations();
    } else if (sectionName === 'requests') {
        loadEventRequests();
    } else if (sectionName === 'reports') {
        loadReports();
    } else if (sectionName === 'settings') {
        loadSettings();
    }
    
    // Update active menu item
    const menuLinks = document.querySelectorAll('.nav-link, .submenu-link');
    menuLinks.forEach(link => {
        link.classList.remove('active');
    });
    
    const activeLink = document.querySelector(`[data-section="${sectionName}"]`);
    if (activeLink) {
        activeLink.classList.add('active');
        
        // If it's a submenu item, ensure the submenu is open
        if (activeLink.classList.contains('submenu-link')) {
            const submenu = activeLink.closest('.submenu');
            const toggle = submenu.previousElementSibling;
            const arrow = toggle.querySelector('.submenu-arrow');
            
            submenu.classList.add('show');
            arrow.classList.add('rotated');
            toggle.setAttribute('aria-expanded', 'true');
        }
    }
    
    // Store active section
    localStorage.setItem('activeAdviserSection', sectionName);
}

// Load Standalone Leaderboard
function loadStandaloneLeaderboard() {
    const container = document.getElementById('standalone-leaderboard-container');
    if (!container) return;
    
    container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading leaderboard...</p>';
    
    fetch('{{ route("analytics.leaderboard-ajax") }}')
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
        })
        .catch(error => {
            console.error('Error loading leaderboard:', error);
            container.innerHTML = '<p class="text-danger text-center"><i class="fas fa-exclamation-triangle"></i> Error loading leaderboard. Please try again.</p>';
        });
}

// Load Calendar Content
let calendarLoaded = false;
function loadCalendar() {
    if (calendarLoaded) return;
    
    const container = document.getElementById('calendar-container');
    if (!container) return;
    
    container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading calendar...</p>';
    
    fetch('{{ route("calendar.index") }}?ajax=1')
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
            calendarLoaded = true;
            
            // Execute scripts that were loaded via AJAX
            const scripts = container.querySelectorAll('script');
            scripts.forEach(oldScript => {
                const newScript = document.createElement('script');
                if (oldScript.src) {
                    newScript.src = oldScript.src;
                } else {
                    newScript.textContent = oldScript.textContent;
                }
                oldScript.parentNode.replaceChild(newScript, oldScript);
            });
        })
        .catch(error => {
            console.error('Error loading calendar:', error);
            container.innerHTML = '<div class="alert alert-danger">Error loading calendar. Please try again.</div>';
        });
}

// Load Announcements Content
let announcementsLoaded = false;
function loadAnnouncements() {
    if (announcementsLoaded) return;
    
    const container = document.getElementById('announcements-container');
    if (!container) return;
    
    container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading announcements...</p>';
    
    fetch('{{ route("announcements.partial") }}')
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
            announcementsLoaded = true;
        })
        .catch(error => {
            console.error('Error loading announcements:', error);
            container.innerHTML = '<div class="alert alert-danger">Error loading announcements. Please try again.</div>';
        });
}

// Load Home Content
let homeLoaded = false;
function loadHome() {
    if (homeLoaded) return;
    
    const container = document.getElementById('home-container');
    if (!container) return;
    
    // Fetch events and organization data for comprehensive analytics
    Promise.all([
        fetch('/student-org/approved-events').then(r => r.json()).catch(() => ({ events: [] })),
        fetch('/student-org/approved-events?status=COMPLETED').then(r => r.json()).catch(() => ({ events: [] }))
    ])
    .then(([eventsData, financeData]) => {
        const events = eventsData.events || [];
        const completedEvents = financeData.events || [];
        
        // Calculate metrics
        const totalEvents = events.length;
        const pendingEvents = events.filter(e => e.ev_status === 'pending').length;
        const ongoingEvents = events.filter(e => e.ev_status === 'ongoing').length;
        const completedEventsCount = events.filter(e => e.ev_status === 'completed').length;
        const cancelledEvents = events.filter(e => e.ev_status === 'cancelled').length;
        
        // SDG-aligned events
        const sdgAlignedEvents = events.filter(e => e.sdg_aligned === 1 || e.sdg_aligned === true).length;
        
        // Finance metrics with late detection
        let totalIncome = 0;
        let totalExpenses = 0;
        let submittedReports = 0;
        let lateReports = 0;
        const now = new Date();
        
        completedEvents.forEach(event => {
            if (event.report_status === 'submitted' || event.report_status === 'approved') {
                submittedReports++;
                totalIncome += parseFloat(event.total_income || 0);
                totalExpenses += parseFloat(event.total_expenses || 0);
            } else if (event.report_status === 'pending' || !event.report_status) {
                // Check if late (2 days after event end date)
                const endDate = new Date(event.end_date);
                const deadline = new Date(endDate);
                deadline.setDate(deadline.getDate() + 2);
                
                if (now > deadline) {
                    lateReports++;
                }
            }
        });
        
        const netBalance = totalIncome - totalExpenses;
        const pendingReports = completedEventsCount - submittedReports - lateReports;
        
        // Performance metrics
        let totalAttendees = 0;
        let totalRatings = 0;
        let ratingSum = 0;
        const eventsWithPerformance = [];
        
        events.forEach(event => {
            const attendees = event.attendee_count || 0;
            const rating = event.avg_rating || 0;
            const ratingCount = event.rating_count || 0;
            
            totalAttendees += attendees;
            if (rating > 0) {
                totalRatings += ratingCount;
                ratingSum += rating * ratingCount;
            }
            
            if (attendees > 0 || rating > 0) {
                eventsWithPerformance.push({
                    name: event.name,
                    attendees: attendees,
                    rating: rating,
                    ratingCount: ratingCount,
                    date: event.start_date,
                    performanceScore: (attendees * 0.5) + (rating * ratingCount * 0.5)
                });
            }
        });
        
        const avgOverallRating = totalRatings > 0 ? (ratingSum / totalRatings).toFixed(1) : 0;
        const avgAttendees = events.length > 0 ? Math.round(totalAttendees / events.length) : 0;
        
        // Sort by performance score
        eventsWithPerformance.sort((a, b) => b.performanceScore - a.performanceScore);
        const topPerformingEvents = eventsWithPerformance.slice(0, 5);
        
        // Sort by attendees
        const topByAttendees = [...eventsWithPerformance].sort((a, b) => b.attendees - a.attendees).slice(0, 5);
        
        // Sort by rating
        const topByRating = [...eventsWithPerformance].filter(e => e.rating > 0).sort((a, b) => b.rating - a.rating).slice(0, 5);
        
        container.innerHTML = `
            <!-- Page Header -->
            <div style="margin-bottom: 30px;">
                <h2 style="margin: 0 0 8px; color: #1e3c72; font-size: 28px; font-weight: 700;">
                    <i class="fas fa-chart-line"></i> Reports & Analytics
                </h2>
                <p style="margin: 0; color: #6b7280; font-size: 15px;">View organization performance and analytics</p>
            </div>
            
            <!-- Key Metrics Row 1 -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-calendar-check fa-3x mb-3" style="opacity: 0.9;"></i>
                            <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${totalEvents}</h3>
                            <p class="mb-0" style="opacity: 0.9;">Total Events</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-clock fa-3x mb-3" style="opacity: 0.9;"></i>
                            <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${pendingEvents}</h3>
                            <p class="mb-0" style="opacity: 0.9;">Pending Events</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-spinner fa-3x mb-3" style="opacity: 0.9;"></i>
                            <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${ongoingEvents}</h3>
                            <p class="mb-0" style="opacity: 0.9;">Ongoing Events</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-check-circle fa-3x mb-3" style="opacity: 0.9;"></i>
                            <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${completedEventsCount}</h3>
                            <p class="mb-0" style="opacity: 0.9;">Completed Events</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Key Metrics Row 2 - SDG & Performance -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-globe fa-3x mb-3" style="opacity: 0.9;"></i>
                            <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${sdgAlignedEvents}</h3>
                            <p class="mb-0" style="opacity: 0.9;">SDG-Aligned Events</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-3x mb-3" style="opacity: 0.9;"></i>
                            <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${totalAttendees}</h3>
                            <p class="mb-0" style="opacity: 0.9;">Total Attendees</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-user-friends fa-3x mb-3" style="opacity: 0.9;"></i>
                            <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${avgAttendees}</h3>
                            <p class="mb-0" style="opacity: 0.9;">Avg Attendees/Event</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%); color: white;">
                        <div class="card-body text-center">
                            <i class="fas fa-star fa-3x mb-3" style="opacity: 0.9;"></i>
                            <h3 class="mb-0" style="font-size: 2.5rem; font-weight: bold;">${avgOverallRating}</h3>
                            <p class="mb-0" style="opacity: 0.9;">Avg Overall Rating</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Finance Overview -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none;">
                    <h5 class="mb-0"><i class="fas fa-coins"></i> Financial Overview</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-3">
                            <div class="text-center p-3" style="background: #f0fdf4; border-radius: 12px;">
                                <h4 style="color: #059669; font-weight: bold; margin: 0;">₱${totalIncome.toLocaleString('en-US', {minimumFractionDigits: 2})}</h4>
                                <p class="text-muted mb-0">Total Income</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3" style="background: #fef2f2; border-radius: 12px;">
                                <h4 style="color: #dc3545; font-weight: bold; margin: 0;">₱${totalExpenses.toLocaleString('en-US', {minimumFractionDigits: 2})}</h4>
                                <p class="text-muted mb-0">Total Expenses</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3" style="background: ${netBalance >= 0 ? '#f0fdf4' : '#fef2f2'}; border-radius: 12px;">
                                <h4 style="color: ${netBalance >= 0 ? '#059669' : '#dc3545'}; font-weight: bold; margin: 0;">₱${netBalance.toLocaleString('en-US', {minimumFractionDigits: 2})}</h4>
                                <p class="text-muted mb-0">Net Balance</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center p-3" style="background: #eff6ff; border-radius: 12px;">
                                <h4 style="color: #3b82f6; font-weight: bold; margin: 0;">${submittedReports}</h4>
                                <p class="text-muted mb-0">Reports Submitted</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Charts Row -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Event Status Distribution</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="adviserEventStatusChart" height="250"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0"><i class="fas fa-file-invoice-dollar"></i> Finance Report Status</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span><i class="fas fa-check-circle text-success"></i> Submitted Reports</span>
                                    <strong>${submittedReports}</strong>
                                </div>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-success" style="width: ${completedEventsCount > 0 ? (submittedReports / completedEventsCount * 100) : 0}%">
                                        ${completedEventsCount > 0 ? Math.round(submittedReports / completedEventsCount * 100) : 0}%
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span><i class="fas fa-clock text-warning"></i> Pending Reports</span>
                                    <strong>${pendingReports}</strong>
                                </div>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-warning" style="width: ${completedEventsCount > 0 ? (pendingReports / completedEventsCount * 100) : 0}%">
                                        ${completedEventsCount > 0 ? Math.round(pendingReports / completedEventsCount * 100) : 0}%
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span><i class="fas fa-exclamation-triangle text-danger"></i> Late Reports</span>
                                    <strong class="text-danger">${lateReports}</strong>
                                </div>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar bg-danger" style="width: ${completedEventsCount > 0 ? (lateReports / completedEventsCount * 100) : 0}%">
                                        ${completedEventsCount > 0 ? Math.round(lateReports / completedEventsCount * 100) : 0}%
                                    </div>
                                </div>
                            </div>
                            ${lateReports > 0 ? `
                                <div class="alert alert-danger mb-0">
                                    <i class="fas fa-exclamation-circle"></i> ${lateReports} finance report${lateReports > 1 ? 's are' : ' is'} <strong>LATE!</strong> Reports must be submitted within 2 days of event completion.
                                </div>
                            ` : pendingReports > 0 ? `
                                <div class="alert alert-warning mb-0">
                                    <i class="fas fa-exclamation-triangle"></i> ${pendingReports} pending report${pendingReports > 1 ? 's' : ''}. Submit within 2 days of event completion.
                                </div>
                            ` : `
                                <div class="alert alert-success mb-0">
                                    <i class="fas fa-check-circle"></i> All finance reports submitted on time!
                                </div>
                            `}
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Top Performing Events -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none;">
                            <h5 class="mb-0"><i class="fas fa-trophy"></i> Top Events by Attendance</h5>
                        </div>
                        <div class="card-body p-0">
                            ${topByAttendees.length > 0 ? `
                                <div class="list-group list-group-flush">
                                    ${topByAttendees.map((event, index) => `
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="badge ${index === 0 ? 'bg-warning' : index === 1 ? 'bg-secondary' : index === 2 ? 'bg-danger' : 'bg-info'}" style="font-size: 16px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                                        ${index + 1}
                                                    </span>
                                                    <div>
                                                        <strong>${event.name}</strong>
                                                        <br><small class="text-muted">${new Date(event.date).toLocaleDateString()}</small>
                                                    </div>
                                                </div>
                                                <div class="text-end">
                                                    <h5 class="mb-0 text-primary">${event.attendees}</h5>
                                                    <small class="text-muted">attendees</small>
                                                </div>
                                            </div>
                                        </div>
                                    `).join('')}
                                </div>
                            ` : '<p class="text-center text-muted p-4">No attendance data available</p>'}
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; border: none;">
                            <h5 class="mb-0"><i class="fas fa-star"></i> Top Events by Rating</h5>
                        </div>
                        <div class="card-body p-0">
                            ${topByRating.length > 0 ? `
                                <div class="list-group list-group-flush">
                                    ${topByRating.map((event, index) => `
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="badge ${index === 0 ? 'bg-warning' : index === 1 ? 'bg-secondary' : index === 2 ? 'bg-danger' : 'bg-info'}" style="font-size: 16px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                                        ${index + 1}
                                                    </span>
                                                    <div>
                                                        <strong>${event.name}</strong>
                                                        <br><small class="text-muted">${new Date(event.date).toLocaleDateString()}</small>
                                                    </div>
                                                </div>
                                                <div class="text-end">
                                                    <h5 class="mb-0 text-warning">${event.rating.toFixed(1)} <i class="fas fa-star"></i></h5>
                                                    <small class="text-muted">${event.ratingCount} rating${event.ratingCount > 1 ? 's' : ''}</small>
                                                </div>
                                            </div>
                                        </div>
                                    `).join('')}
                                </div>
                            ` : '<p class="text-center text-muted p-4">No rating data available</p>'}
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Events Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0"><i class="fas fa-list"></i> Recent Events</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th>Event Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Attendees</th>
                                    <th>Rating</th>
                                    <th>Finance Report</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${events.slice(0, 10).map(event => {
                                    let reportStatus = 'N/A';
                                    let reportBadge = 'bg-secondary';
                                    
                                    if (event.ev_status === 'completed') {
                                        if (event.report_status === 'submitted' || event.report_status === 'approved') {
                                            reportStatus = 'Submitted';
                                            reportBadge = 'bg-success';
                                        } else {
                                            const endDate = new Date(event.end_date);
                                            const deadline = new Date(endDate);
                                            deadline.setDate(deadline.getDate() + 2);
                                            const now = new Date();
                                            
                                            if (now > deadline) {
                                                reportStatus = 'Late';
                                                reportBadge = 'bg-danger';
                                            } else {
                                                reportStatus = 'Pending';
                                                reportBadge = 'bg-warning';
                                            }
                                        }
                                    }
                                    
                                    return `
                                        <tr>
                                            <td><strong>${event.name}</strong></td>
                                            <td>${new Date(event.start_date).toLocaleDateString()} - ${new Date(event.end_date).toLocaleDateString()}</td>
                                            <td>
                                                <span class="badge" style="background: ${getAdviserStatusColor(event.ev_status)}; color: white;">
                                                    ${(event.ev_status || '').toUpperCase()}
                                                </span>
                                            </td>
                                            <td><strong>${event.attendee_count || 0}</strong></td>
                                            <td>
                                                ${event.avg_rating ? `<span class="text-warning"><strong>${event.avg_rating}</strong> <i class="fas fa-star"></i></span>` : '-'}
                                            </td>
                                            <td>
                                                <span class="badge ${reportBadge}">${reportStatus}</span>
                                            </td>
                                        </tr>
                                    `;
                                }).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        `;
        
        // Create pie chart for event status
        setTimeout(() => {
            const ctx = document.getElementById('adviserEventStatusChart');
            if (ctx && window.Chart) {
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Pending', 'Ongoing', 'Completed', 'Cancelled'],
                        datasets: [{
                            data: [pendingEvents, ongoingEvents, completedEventsCount, cancelledEvents],
                            backgroundColor: ['#fbbf24', '#3b82f6', '#10b981', '#ef4444']
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }
        }, 100);
        
        homeLoaded = true;
    })
    .catch(error => {
        console.error('Error loading analytics:', error);
        container.innerHTML = '<div class="alert alert-danger">Error loading analytics data.</div>';
    });
}

// Get status color for adviser dashboard
function getAdviserStatusColor(status) {
    const statusUpper = (status || '').toUpperCase();
    const colors = {
        'APPROVED': 'linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%)',
        'ONGOING': 'linear-gradient(135deg, #10b981 0%, #059669 100%)',
        'COMPLETED': 'linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%)',
        'PENDING': 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)',
        'CANCELLED': 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)'
    };
    return colors[statusUpper] || 'linear-gradient(135deg, #64748b 0%, #475569 100%)';
}

// Load Reports & Analytics - Fetch and display analytics content inline
let reportsLoaded = false;
function loadReports() {
    if (reportsLoaded) return;
    
    const container = document.getElementById('reports-container');
    if (!container) return;
    
    // Show loading state
    container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading analytics dashboard...</p>';
    
    // Fetch the analytics dashboard and extract content
    fetch('{{ route("analytics.dashboard") }}')
        .then(response => response.text())
        .then(html => {
            // Parse the HTML
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // Extract the main content
            const mainContent = doc.querySelector('.container-fluid .col-12 > div');
            
            if (mainContent) {
                // Get all children after the header
                const children = Array.from(mainContent.children);
                
                // Find where the actual content starts (after the role message or header)
                let startIndex = 0;
                for (let i = 0; i < children.length; i++) {
                    if (children[i].classList.contains('mb-4') && 
                        (children[i].querySelector('#analyticsFilterForm') || 
                         children[i].classList.contains('row'))) {
                        startIndex = i;
                        break;
                    }
                }
                
                // Build the content HTML
                let contentHtml = '<div style="padding: 0;">';
                
                // Add all content sections
                for (let i = startIndex; i < children.length; i++) {
                    contentHtml += children[i].outerHTML;
                }
                
                contentHtml += '</div>';
                
                container.innerHTML = contentHtml;
                
                // Extract and execute script tags to initialize charts
                const scripts = doc.querySelectorAll('script');
                scripts.forEach(scriptElement => {
                    const scriptContent = scriptElement.innerHTML;
                    if (scriptContent && (scriptContent.includes('Chart') || scriptContent.includes('initializeCharts'))) {
                        try {
                            // Create a new script element and execute it
                            const newScript = document.createElement('script');
                            newScript.textContent = scriptContent;
                            document.body.appendChild(newScript);
                        } catch(e) {
                            console.error('Error executing chart script:', e);
                        }
                    }
                });
                
                // Also extract and add styles if any
                const styles = doc.querySelectorAll('style');
                styles.forEach(styleElement => {
                    if (!document.querySelector(`style[data-analytics-style]`)) {
                        const newStyle = document.createElement('style');
                        newStyle.setAttribute('data-analytics-style', 'true');
                        newStyle.textContent = styleElement.textContent;
                        document.head.appendChild(newStyle);
                    }
                });
                
                reportsLoaded = true;
            } else {
                throw new Error('Could not find main content');
            }
        })
        .catch(error => {
            console.error('Error loading analytics dashboard:', error);
            
            // Fallback: Use iframe
            container.innerHTML = `
                <div style="width: 100%; min-height: 1200px; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden;">
                    <iframe src="{{ route('analytics.dashboard') }}" 
                            style="width: 100%; height: 1200px; border: none;" 
                            title="Analytics Dashboard">
                    </iframe>
                </div>
            `;
            reportsLoaded = true;
        });
}

// Load Personnel Content
let personnelLoaded = false;
function loadPersonnel() {
    const container = document.getElementById('personnel-container');
    if (!container) return;
    
    container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading personnel...</p>';
    
    // Fetch organizations the adviser manages and their staff
    fetch('{{ route("adviser.organizations") }}')
        .then(response => response.json())
        .then(data => {
            if (data.length === 0) {
                container.innerHTML = '<div class="alert alert-info"><i class="fas fa-info-circle"></i> No organizations assigned to you yet.</div>';
                return;
            }
            
            let html = '<div class="personnel-list">';
            data.forEach(org => {
                html += `
                    <div class="org-personnel-card" style="background: white; border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                        <h5 style="color: #667eea; margin-bottom: 15px;"><i class="fas fa-building"></i> ${org.orgs_displayed_name || org.orgs_name || org.organization_name}</h5>
                        <div id="personnel-org-${org.orgs_id}" style="padding-left: 15px;">
                            <p class="text-muted"><i class="fas fa-spinner fa-spin"></i> Loading staff...</p>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            container.innerHTML = html;
            personnelLoaded = true;
            
            // Load staff for each organization
            data.forEach(org => {
                loadOrgStaff(org.orgs_id);
            });
        })
        .catch(error => {
            console.error('Error loading personnel:', error);
            container.innerHTML = '<div class="alert alert-danger">Error loading personnel. Please try again.</div>';
        });
}

// Load staff for a specific organization
function loadOrgStaff(orgId) {
    const staffContainer = document.getElementById(`personnel-org-${orgId}`);
    if (!staffContainer) return;
    
    fetch(`{{ url('/adviser/organizations') }}/${orgId}/staff`)
        .then(response => response.json())
        .then(data => {
            if (!data.officers || data.officers.length === 0) {
                staffContainer.innerHTML = '<p class="text-muted">No officers found for this organization.</p>';
                return;
            }
            
            let html = '<div class="staff-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px;">';
            data.officers.forEach(officer => {
                html += `
                    <div style="background: #f8f9fa; border-radius: 8px; padding: 15px; text-align: center;">
                        <i class="fas fa-user-circle fa-3x" style="color: #667eea; margin-bottom: 10px;"></i>
                        <p style="margin: 0; font-weight: 600;">${officer.name || 'N/A'}</p>
                        <small class="text-muted">${officer.position || 'Member'}</small>
                    </div>
                `;
            });
            html += '</div>';
            staffContainer.innerHTML = html;
        })
        .catch(error => {
            console.error('Error loading staff:', error);
            staffContainer.innerHTML = '<p class="text-danger">Error loading staff.</p>';
        });
}

// Load Accreditation Content
let accreditationLoaded = false;
function loadAccreditation() {
    const container = document.getElementById('accreditation-container');
    if (!container) return;
    
    container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading accreditation data...</p>';
    
    fetch('{{ route("adviser.organizations") }}')
        .then(response => response.json())
        .then(data => {
            if (data.length === 0) {
                container.innerHTML = '<div class="alert alert-info"><i class="fas fa-info-circle"></i> No organizations assigned to you yet.</div>';
                return;
            }
            
            let html = `
                <div class="accreditation-list">
                    <table class="data-table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f8f9fa;">
                                <th style="padding: 12px; text-align: left;">Organization</th>
                                <th style="padding: 12px; text-align: center;">Status</th>
                                <th style="padding: 12px; text-align: center;">SAS Approval</th>
                                <th style="padding: 12px; text-align: center;">Dean Approval</th>
                                <th style="padding: 12px; text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            data.forEach(org => {
                const statusBadge = org.status === 'accredited' ? 
                    '<span class="badge badge-success">Accredited</span>' : 
                    '<span class="badge badge-warning">Pending</span>';
                const sasStatus = org.sas_approval_status === 'approved' ? 
                    '<i class="fas fa-check-circle text-success"></i>' : 
                    '<i class="fas fa-clock text-warning"></i>';
                const deanStatus = org.dean_approval_status === 'approved' ? 
                    '<i class="fas fa-check-circle text-success"></i>' : 
                    '<i class="fas fa-clock text-warning"></i>';
                    
                html += `
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 12px;">${org.orgs_name || org.organization_name}</td>
                        <td style="padding: 12px; text-align: center;">${statusBadge}</td>
                        <td style="padding: 12px; text-align: center;">${sasStatus}</td>
                        <td style="padding: 12px; text-align: center;">${deanStatus}</td>
                        <td style="padding: 12px; text-align: center;">
                            <button class="btn btn-sm btn-primary" onclick="viewOrgAccreditation('${org.orgs_id}')">
                                <i class="fas fa-eye"></i> View
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table></div>';
            container.innerHTML = html;
            accreditationLoaded = true;
        })
        .catch(error => {
            console.error('Error loading accreditation:', error);
            container.innerHTML = '<div class="alert alert-danger">Error loading accreditation data. Please try again.</div>';
        });
}

// View organization accreditation details
function viewOrgAccreditation(orgId) {
    window.location.href = `{{ url('/organization/accreditation') }}/${orgId}`;
}

// Load Events Content
let eventsLoaded = false;
function loadEvents() {
    if (eventsLoaded) return;
    
    const container = document.getElementById('events-container');
    if (!container) return;
    
    container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading events...</p>';
    
    fetch('{{ url("/events-hub") }}?ajax=1')
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
            eventsLoaded = true;
            
            // Execute any scripts in the loaded content
            const scripts = container.querySelectorAll('script');
            scripts.forEach(script => {
                const newScript = document.createElement('script');
                if (script.src) {
                    newScript.src = script.src;
                } else {
                    newScript.textContent = script.textContent;
                }
                document.body.appendChild(newScript);
            });
        })
        .catch(error => {
            console.error('Error loading events:', error);
            container.innerHTML = '<div class="alert alert-danger">Error loading events. Please try refreshing the page.</div>';
        });
}

// Load Finance Content
let financeLoaded = false;
function loadFinance() {
    const container = document.getElementById('finance-container');
    if (!container) return;
    
    container.innerHTML = '<p class="text-center" style="padding: 40px 0; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading finance reports...</p>';
    
    fetch('{{ route("finance.reports.partial") }}')
        .then(response => response.text())
        .then(html => {
            container.innerHTML = html;
            financeLoaded = true;
            
            // Execute any scripts in the loaded content
            const scripts = container.querySelectorAll('script');
            scripts.forEach(script => {
                const newScript = document.createElement('script');
                if (script.src) {
                    newScript.src = script.src;
                } else {
                    newScript.textContent = script.textContent;
                }
                document.body.appendChild(newScript);
            });
        })
        .catch(error => {
            console.error('Error loading finance reports:', error);
            container.innerHTML = '<div class="alert alert-danger">Error loading finance reports. <a href="{{ route("finance.reports.index") }}" class="alert-link">Click here</a> to open Finance Reports directly.</div>';
        });
}

// Note: The header clock/date is handled by the layout's updateDateTime() function
// which targets #currentDateTime. Do not override it here.

// Function to load organizations data from API
function loadOrganizations() {
    const tableBody = document.querySelector('#organizationsTable tbody');
    
    // Show loading state
    tableBody.innerHTML = '<tr><td colspan="7" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading organizations...</td></tr>';
    
    // Fetch from API
    fetch('/adviser/organizations', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.organizations) {
            const organizations = data.organizations;
            
            // Update statistics
            document.getElementById('totalOrgsCount').textContent = organizations.length;
            document.getElementById('activeOrgsCount').textContent = organizations.filter(org => org.orgs_status == 1 || org.orgs_status === 'active').length;
            document.getElementById('totalMembersCount').textContent = organizations.reduce((sum, org) => sum + (org.members || 0), 0) || '-';
            document.getElementById('pendingReportsCount').textContent = '0';
            
            if (organizations.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="7" class="text-center">No organizations found under your advisement.</td></tr>';
                return;
            }
            
            // Populate table
            tableBody.innerHTML = organizations.map(org => `
                <tr>
                    <td>${org.organization_name || 'N/A'}</td>
                    <td>${org.orgs_type || 'Academic'}</td>
                    <td>${org.president || '-'}</td>
                    <td><span class="badge badge-${(org.orgs_status == 1 || org.orgs_status === 'active') ? 'success' : 'secondary'}">${(org.orgs_status == 1 || org.orgs_status === 'active') ? 'Active' : 'Inactive'}</span></td>
                    <td>${org.members || '-'}</td>
                    <td>${org.last_activity ? new Date(org.last_activity).toLocaleDateString() : '-'}</td>
                    <td>
                        <button class="btn btn-primary btn-sm" onclick="viewOrganization('${org.orgs_id}')">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <button class="btn btn-secondary btn-sm" onclick="editOrganization('${org.orgs_id}')">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                    </td>
                </tr>
            `).join('');
        } else {
            tableBody.innerHTML = '<tr><td colspan="7" class="text-center text-danger">Failed to load organizations: ' + (data.message || 'Unknown error') + '</td></tr>';
        }
    })
    .catch(error => {
        console.error('Error loading organizations:', error);
        tableBody.innerHTML = '<tr><td colspan="7" class="text-center text-danger">Error loading organizations. Please try again.</td></tr>';
    });
}

// Settings Functions
let settingsLoaded = false;
let hasPinSet = false;

function loadSettings() {
    if (settingsLoaded) return;
    
    // Check PIN status
    fetch('/adviser/settings/pin-status', {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        const statusDiv = document.getElementById('pinStatus');
        const statusIcon = document.getElementById('pinStatusIcon');
        const statusText = document.getElementById('pinStatusText');
        const currentPinRequired = document.getElementById('currentPinRequired');
        const currentPinInput = document.getElementById('currentPin');
        
        if (data.has_pin) {
            hasPinSet = true;
            statusDiv.style.background = '#d4edda';
            statusIcon.style.color = '#28a745';
            statusText.textContent = 'PIN is set. You can update it below.';
            statusText.style.color = '#155724';
            currentPinRequired.style.display = 'inline';
            currentPinInput.required = true;
        } else {
            hasPinSet = false;
            statusDiv.style.background = '#fff3cd';
            statusIcon.style.color = '#856404';
            statusText.textContent = 'No PIN set. Please set your 6-digit PIN to enable event approvals.';
            statusText.style.color = '#856404';
            currentPinRequired.style.display = 'none';
            currentPinInput.required = false;
        }
        
        settingsLoaded = true;
    })
    .catch(error => {
        console.error('Error checking PIN status:', error);
        const statusDiv = document.getElementById('pinStatus');
        statusDiv.style.background = '#f8d7da';
        document.getElementById('pinStatusIcon').style.color = '#dc3545';
        document.getElementById('pinStatusText').textContent = 'Error checking PIN status';
    });
}

function togglePinVisibility(inputId) {
    const input = document.getElementById(inputId);
    const button = input.nextElementSibling;
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

function savePinSettings(event) {
    event.preventDefault();
    
    const currentPin = document.getElementById('currentPin').value;
    const newPin = document.getElementById('newPin').value;
    const confirmPin = document.getElementById('confirmPin').value;
    const pinMatchError = document.getElementById('pinMatchError');
    const savePinBtn = document.getElementById('savePinBtn');
    
    // Validate new PIN
    if (!/^\d{6}$/.test(newPin)) {
        Swal.fire({
            icon: 'error',
            title: 'Invalid PIN',
            text: 'PIN must be exactly 6 digits (numbers only)',
            confirmButtonColor: '#1e3a8a'
        });
        return;
    }
    
    // Check if PINs match
    if (newPin !== confirmPin) {
        pinMatchError.style.display = 'block';
        document.getElementById('confirmPin').focus();
        return;
    }
    pinMatchError.style.display = 'none';
    
    // Check if current PIN is required
    if (hasPinSet && !currentPin) {
        Swal.fire({
            icon: 'error',
            title: 'Current PIN Required',
            text: 'Please enter your current PIN to set a new one',
            confirmButtonColor: '#1e3a8a'
        });
        document.getElementById('currentPin').focus();
        return;
    }
    
    // Disable button and show loading
    savePinBtn.disabled = true;
    savePinBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    
    // Send request to save PIN
    fetch('/adviser/settings/save-pin', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin',
        body: JSON.stringify({
            current_pin: currentPin || null,
            new_pin: newPin
        })
    })
    .then(response => response.json())
    .then(data => {
        savePinBtn.disabled = false;
        savePinBtn.innerHTML = '<i class="fas fa-save"></i> Save PIN';
        
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'PIN Saved!',
                text: data.message || 'Your signature PIN has been updated successfully.',
                confirmButtonColor: '#1e3a8a'
            });
            
            // Reset form and reload settings
            resetPinForm();
            settingsLoaded = false;
            loadSettings();
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message || 'Failed to save PIN. Please try again.',
                confirmButtonColor: '#1e3a8a'
            });
        }
    })
    .catch(error => {
        console.error('Error saving PIN:', error);
        savePinBtn.disabled = false;
        savePinBtn.innerHTML = '<i class="fas fa-save"></i> Save PIN';
        
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'An error occurred while saving your PIN. Please try again.',
            confirmButtonColor: '#1e3a8a'
        });
    });
}

function resetPinForm() {
    document.getElementById('currentPin').value = '';
    document.getElementById('newPin').value = '';
    document.getElementById('confirmPin').value = '';
    document.getElementById('pinMatchError').style.display = 'none';
    
    // Reset visibility
    ['currentPin', 'newPin', 'confirmPin'].forEach(id => {
        const input = document.getElementById(id);
        input.type = 'password';
        const icon = input.nextElementSibling.querySelector('i');
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    });
}

// Function to view organization details
async function viewOrganization(orgId) {
    try {
        // Show loading state
        const modal = document.getElementById('organizationDetailsModal');
        const modalContent = document.getElementById('organizationDetailsContent');
        
        if (!modal || !modalContent) {
            console.error('Organization details modal not found');
            return;
        }
        
        modalContent.innerHTML = `
            <div class="text-center py-5">
                <i class="fas fa-spinner fa-spin fa-3x text-primary"></i>
                <p class="mt-3">Loading organization details...</p>
            </div>
        `;
        modal.style.display = 'flex';
        
        // Fetch organization details
        const response = await fetch(`/adviser/organizations/${orgId}/details`);
        const data = await response.json();
        
        if (!data.success) {
            throw new Error(data.message || 'Failed to load organization details');
        }
        
        const org = data.organization;
        const officers = data.officers;
        const staff = data.staff;
        const stats = data.statistics;
        
        // Build modal content
        modalContent.innerHTML = `
            <div class="org-details-header">
                <div class="org-logo-section">
                    ${org.orgs_logo ? `<img src="/storage/${org.orgs_logo}" alt="${org.orgs_name}" class="org-logo">` : 
                    `<div class="org-logo-placeholder"><i class="fas fa-users fa-3x"></i></div>`}
                </div>
                <div class="org-info-section">
                    <h2 class="org-name">${org.orgs_name}</h2>
                    ${org.orgs_abbreviation ? `<span class="org-abbreviation">(${org.orgs_abbreviation})</span>` : ''}
                    <div class="org-badges">
                        <span class="badge badge-type">${org.orgs_type || 'N/A'}</span>
                        <span class="badge badge-college">${org.orgs_college || 'N/A'}</span>
                        <span class="badge badge-status ${org.orgs_status == 1 ? 'active' : 'inactive'}">${org.orgs_status == 1 ? 'Active' : 'Inactive'}</span>
                    </div>
                    ${org.orgs_email ? `<p class="org-email"><i class="fas fa-envelope"></i> ${org.orgs_email}</p>` : ''}
                </div>
            </div>
            
            ${org.orgs_description ? `
            <div class="org-section">
                <h4><i class="fas fa-info-circle"></i> About</h4>
                <p class="org-description">${org.orgs_description}</p>
            </div>
            ` : ''}
            
            <div class="org-stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
                    <div class="stat-value">${stats.total_events || 0}</div>
                    <div class="stat-label">Total Events</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon approved"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-value">${stats.approved_events || 0}</div>
                    <div class="stat-label">Approved</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon pending"><i class="fas fa-clock"></i></div>
                    <div class="stat-value">${stats.pending_events || 0}</div>
                    <div class="stat-label">Pending</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon completed"><i class="fas fa-flag-checkered"></i></div>
                    <div class="stat-value">${stats.completed_events || 0}</div>
                    <div class="stat-label">Completed</div>
                </div>
            </div>
            
            <div class="org-details-grid">
                <div class="org-section">
                    <h4><i class="fas fa-user-tie"></i> Officers</h4>
                    <div class="officers-list">
                        ${officers.president?.name ? `
                        <div class="officer-item">
                            <span class="officer-role">President</span>
                            <span class="officer-name">${officers.president.name}</span>
                            ${officers.president.email ? `<span class="officer-contact"><i class="fas fa-envelope"></i> ${officers.president.email}</span>` : ''}
                            ${officers.president.degree_program ? `<span class="officer-info">${officers.president.degree_program} - ${officers.president.year_level || ''}</span>` : ''}
                        </div>` : ''}
                        ${officers.vice_president?.name ? `
                        <div class="officer-item">
                            <span class="officer-role">Vice President</span>
                            <span class="officer-name">${officers.vice_president.name}</span>
                        </div>` : ''}
                        ${officers.secretary?.name ? `
                        <div class="officer-item">
                            <span class="officer-role">Secretary</span>
                            <span class="officer-name">${officers.secretary.name}</span>
                        </div>` : ''}
                        ${officers.treasurer?.name ? `
                        <div class="officer-item">
                            <span class="officer-role">Treasurer</span>
                            <span class="officer-name">${officers.treasurer.name}</span>
                        </div>` : ''}
                        ${officers.auditor?.name ? `
                        <div class="officer-item">
                            <span class="officer-role">Auditor</span>
                            <span class="officer-name">${officers.auditor.name}</span>
                        </div>` : ''}
                        ${officers.pio?.name ? `
                        <div class="officer-item">
                            <span class="officer-role">P.I.O.</span>
                            <span class="officer-name">${officers.pio.name}</span>
                        </div>` : ''}
                        ${!officers.president?.name && !officers.vice_president?.name ? '<p class="no-data">No officer information available</p>' : ''}
                    </div>
                </div>
                
                <div class="org-section">
                    <h4><i class="fas fa-chalkboard-teacher"></i> Staff</h4>
                    <div class="staff-list">
                        ${staff.adviser ? `
                        <div class="staff-item">
                            <span class="staff-role">Adviser</span>
                            <span class="staff-name">${staff.adviser.name || staff.adviser.adv_first_name || 'N/A'} ${staff.adviser.adv_last_name || ''}</span>
                            ${staff.adviser.email || staff.adviser.adv_email ? `<span class="staff-contact"><i class="fas fa-envelope"></i> ${staff.adviser.email || staff.adviser.adv_email}</span>` : ''}
                            ${staff.adviser.department || staff.adviser.adv_department ? `<span class="staff-info">${staff.adviser.department || staff.adviser.adv_department}</span>` : ''}
                        </div>` : '<p class="no-data">No adviser assigned</p>'}
                        ${staff.dean ? `
                        <div class="staff-item">
                            <span class="staff-role">College Dean</span>
                            <span class="staff-name">${staff.dean.complete_name || staff.dean.username || 'N/A'}</span>
                            ${staff.dean.user_email ? `<span class="staff-contact"><i class="fas fa-envelope"></i> ${staff.dean.user_email}</span>` : ''}
                            ${staff.dean.department ? `<span class="staff-info">${staff.dean.department}</span>` : ''}
                        </div>` : ''}
                    </div>
                </div>
            </div>
        `;
        
    } catch (error) {
        console.error('Error loading organization details:', error);
        const modalContent = document.getElementById('organizationDetailsContent');
        if (modalContent) {
            modalContent.innerHTML = `
                <div class="text-center py-5 text-danger">
                    <i class="fas fa-exclamation-triangle fa-3x"></i>
                    <p class="mt-3">Failed to load organization details</p>
                    <p class="small">${error.message}</p>
                </div>
            `;
        }
    }
}

function closeOrganizationDetailsModal() {
    const modal = document.getElementById('organizationDetailsModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

// Function to edit organization details
function editOrganization(orgId) {
    // Use JavaScript redirect instead of Laravel route helper to avoid route errors
    window.location.href = `/organizations/${orgId}/edit`;
}

// Initialize dashboard
document.addEventListener('DOMContentLoaded', function() {
    updateDateTime();
    setInterval(updateDateTime, 1000);
    
    // Initialize section display - default to 'home'
    const initialSection = localStorage.getItem('activeAdviserSection') || 'home';
    showSection(initialSection);
    
    // Load organizations data when organizations section is accessed
    document.addEventListener('adviserMenuChanged', function(e) {
        if (e.detail.section === 'organizations') {
            setTimeout(loadOrganizations, 100);
        }
    });
    
    // Handle refresh button
    const refreshBtn = document.getElementById('refreshOrgsBtn');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', loadOrganizations);
    }
    
    console.log('🎓 Adviser Dashboard Loaded Successfully!');
});

function logout() {
    confirmLogout();
}

// Document Approval Functions
async function loadAdviserPendingDocuments() {
    try {
        const response = await fetch('/signatures/pending');
        const data = await response.json();

        const tbody = document.querySelector('#adviserPendingDocumentsTable tbody');
        const badge = document.getElementById('adviserPendingDocsCount');
        
        if (data.success && data.documents.length > 0) {
            tbody.innerHTML = data.documents.map(doc => `
                <tr>
                    <td>${doc.document_type}</td>
                    <td>${doc.event_name}</td>
                    <td>${doc.organization_name}</td>
                    <td>${doc.created_at}</td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick="viewDocument('${doc.document_id}')">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <button class="btn btn-sm btn-success" onclick="signDocument('${doc.routing_id}')">
                            <i class="fas fa-signature"></i> Sign
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="rejectDocument('${doc.routing_id}')">
                            <i class="fas fa-times"></i> Reject
                        </button>
                    </td>
                </tr>
            `).join('');
            
            badge.textContent = data.documents.length;
            badge.style.display = 'inline';
        } else {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center">No pending documents</td></tr>';
            badge.style.display = 'none';
        }
    } catch (error) {
        console.error('Error loading pending documents:', error);
    }
}

async function viewDocument(documentId) {
    window.open(`/signatures/download/${documentId}`, '_blank');
}

async function signDocument(routingId) {
    const result = await Swal.fire({
        title: 'Sign Document',
        text: 'Are you sure you want to digitally sign this document?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Sign It',
        cancelButtonText: 'Cancel'
    });

    if (result.isConfirmed) {
        try {
            const response = await fetch('/signatures/sign', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ routing_id: routingId })
            });

            const data = await response.json();

            if (data.success) {
                Swal.fire('Signed!', data.message, 'success');
                loadAdviserPendingDocuments();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        } catch (error) {
            console.error('Error signing document:', error);
            Swal.fire('Error', 'Failed to sign document', 'error');
        }
    }
}

async function rejectDocument(routingId) {
    const { value: reason } = await Swal.fire({
        title: 'Reject Document',
        input: 'textarea',
        inputLabel: 'Rejection Reason',
        inputPlaceholder: 'Enter reason for rejection...',
        showCancelButton: true,
        confirmButtonText: 'Reject',
        confirmButtonColor: '#dc3545',
        inputValidator: (value) => {
            if (!value) {
                return 'You must provide a reason for rejection';
            }
        }
    });

    if (reason) {
        try {
            const response = await fetch('/signatures/reject', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ 
                    routing_id: routingId,
                    rejection_reason: reason
                })
            });

            const data = await response.json();

            if (data.success) {
                Swal.fire('Rejected!', data.message, 'success');
                loadAdviserPendingDocuments();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        } catch (error) {
            console.error('Error rejecting document:', error);
            Swal.fire('Error', 'Failed to reject document', 'error');
        }
    }
}

// Load event requests when requests section is shown
let eventRequestsRefreshInterval = null;

document.addEventListener('DOMContentLoaded', function() {
    const originalShowSection = window.showSection;
    window.showSection = function(sectionName) {
        originalShowSection(sectionName);
        if (sectionName === 'requests') {
            // Clear any existing refresh interval
            if (eventRequestsRefreshInterval) {
                clearInterval(eventRequestsRefreshInterval);
            }
            
            // Load immediately
            loadEventRequests(true);
            
            // Auto-refresh every 30 seconds (without showing loader to avoid disruption)
            eventRequestsRefreshInterval = setInterval(() => {
                loadEventRequests(false);
                console.log('Auto-refreshed event requests at ' + new Date().toLocaleTimeString());
            }, 30000);
        } else {
            // Stop auto-refresh when leaving the requests section
            if (eventRequestsRefreshInterval) {
                clearInterval(eventRequestsRefreshInterval);
                eventRequestsRefreshInterval = null;
            }
        }
    };
    
    // If the page loads directly to the requests section, load events
    const currentSection = localStorage.getItem('activeAdviserSection');
    if (currentSection === 'requests') {
        setTimeout(() => {
            loadEventRequests();
        }, 1000);
    }
});

// Event Requests Functions
var adviserCurrentFilter = 'pending';
var adviserAllEvents = [];

async function loadEventRequests(showLoader = true) {
    try {
        // Show loading indicator
        if (showLoader) {
            const tableBody = document.querySelector('#eventRequestsTable tbody');
            if (tableBody) {
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading events...</td></tr>';
            }
        }

        console.log('Fetching event requests from /adviser/event-requests');
        const response = await fetch('/adviser/event-requests');
        const data = await response.json();
        console.log('Response received:', data);

        if (data.success) {
            adviserAllEvents = data.events;
            console.log('Events loaded:', adviserAllEvents.length, 'events');
            updateEventCounts();
            filterEventRequests(adviserCurrentFilter);
            updatePendingBadge();
        } else {
            console.error('API returned error:', data.message);
            const tbody = document.querySelector('#eventRequestsTable tbody');
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-warning">' + (data.message || 'No events found') + '</td></tr>';
        }
    } catch (error) {
        console.error('Error loading event requests:', error);
        const tbody = document.querySelector('#eventRequestsTable tbody');
        tbody.innerHTML = '<tr><td colspan="5" class="text-center text-danger"><i class="fas fa-exclamation-circle"></i> Error loading events</td></tr>';
    }
}

function updateEventCounts() {
    const pending = adviserAllEvents.filter(e => e.status === 'pending').length;
    const approved = adviserAllEvents.filter(e => e.status === 'approved').length;
    const rejected = adviserAllEvents.filter(e => e.status === 'rejected').length;
    
    document.getElementById('pendingCount').textContent = pending;
    document.getElementById('approvedCount').textContent = approved;
    document.getElementById('rejectedCount').textContent = rejected;
    document.getElementById('allCount').textContent = adviserAllEvents.length;
}

function updatePendingBadge() {
    const pendingCount = adviserAllEvents.filter(e => e.status === 'pending').length;
    const badge = document.getElementById('pendingRequestsCount');
    
    if (pendingCount > 0) {
        badge.textContent = pendingCount;
        badge.style.display = 'inline-block';
    } else {
        badge.style.display = 'none';
    }
}

// ============== REQUEST TYPE SWITCHING ==============
var currentRequestType = 'events';

function switchRequestType(type) {
    currentRequestType = type;
    
    const eventRequestsTab = document.getElementById('eventRequestsTab');
    const concernRequestsTab = document.getElementById('concernRequestsTab');
    const eventRequestsSection = document.getElementById('eventRequestsSection');
    const concernRequestsSection = document.getElementById('concernRequestsSection');
    
    if (type === 'events') {
        // Update tabs
        eventRequestsTab.style.color = '#1e40af';
        eventRequestsTab.style.borderBottom = '3px solid #1e40af';
        concernRequestsTab.style.color = '#64748b';
        concernRequestsTab.style.borderBottom = '3px solid transparent';
        
        // Show/hide sections
        eventRequestsSection.style.display = 'block';
        concernRequestsSection.style.display = 'none';
        
        // Load data
        loadEventRequests();
    } else {
        // Update tabs
        concernRequestsTab.style.color = '#7c3aed';
        concernRequestsTab.style.borderBottom = '3px solid #7c3aed';
        eventRequestsTab.style.color = '#64748b';
        eventRequestsTab.style.borderBottom = '3px solid transparent';
        
        // Show/hide sections
        eventRequestsSection.style.display = 'none';
        concernRequestsSection.style.display = 'block';
        
        // Load data
        loadConcernRequests();
    }
}

// ============== CONCERN REQUESTS FUNCTIONS ==============
var concernCurrentFilter = 'pending';
var allConcernRequests = [];

async function loadConcernRequests(showLoader = true) {
    try {
        if (showLoader) {
            const tableBody = document.querySelector('#concernRequestsTable tbody');
            if (tableBody) {
                tableBody.innerHTML = '<tr><td colspan="6" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading concern requests...</td></tr>';
            }
        }

        const response = await fetch('/adviser/concern-requests');
        const data = await response.json();

        if (data.success) {
            allConcernRequests = data.concerns;
            updateConcernCounts();
            filterConcernRequests(concernCurrentFilter);
            updateConcernPendingBadge();
        } else {
            const tbody = document.querySelector('#concernRequestsTable tbody');
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-warning">' + (data.message || 'No concern requests found') + '</td></tr>';
        }
    } catch (error) {
        console.error('Error loading concern requests:', error);
        const tbody = document.querySelector('#concernRequestsTable tbody');
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger"><i class="fas fa-exclamation-circle"></i> Error loading concern requests</td></tr>';
    }
}

function updateConcernCounts() {
    const pending = allConcernRequests.filter(c => c.adviser_status === 'pending').length;
    const approved = allConcernRequests.filter(c => c.adviser_status === 'approved').length;
    const rejected = allConcernRequests.filter(c => c.adviser_status === 'rejected').length;
    
    document.getElementById('concernPendingCount').textContent = pending;
    document.getElementById('concernApprovedCount').textContent = approved;
    document.getElementById('concernRejectedCount').textContent = rejected;
    document.getElementById('concernAllCount').textContent = allConcernRequests.length;
}

function updateConcernPendingBadge() {
    const pendingCount = allConcernRequests.filter(c => c.adviser_status === 'pending').length;
    const badge = document.getElementById('concernPendingBadge');
    
    if (badge) {
        if (pendingCount > 0) {
            badge.textContent = pendingCount;
            badge.style.display = 'inline';
        } else {
            badge.style.display = 'none';
        }
    }
}

function filterConcernRequests(filter) {
    concernCurrentFilter = filter;
    
    // Update active tab (only for concern filter tabs)
    document.querySelectorAll('#concernRequestsSection .filter-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    const activeTab = document.querySelector(`#concernRequestsSection [data-filter="${filter}"]`);
    if (activeTab) activeTab.classList.add('active');
    
    // Filter concerns based on adviser_status
    const filteredConcerns = filter === 'all' 
        ? allConcernRequests 
        : allConcernRequests.filter(c => c.adviser_status === filter);
    
    const tbody = document.querySelector('#concernRequestsTable tbody');
    
    if (filteredConcerns.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center">No concern requests found</td></tr>';
        return;
    }
    
    tbody.innerHTML = filteredConcerns.map(concern => {
        const statusBadge = getConcernStatusBadge(concern.adviser_status);
        const concernType = concern.concern_type === 'officer_change' ? 
            '<span style="color: #3b82f6;"><i class="fas fa-user-edit"></i> Officer Change</span>' : 
            '<span style="color: #a855f7;"><i class="fas fa-chalkboard-teacher"></i> Adviser Change</span>';
        
        let details = '';
        if (concern.concern_type === 'officer_change') {
            details = `<strong>${concern.officer_position || 'N/A'}</strong><br><small>New: ${concern.officer_name || 'N/A'}</small>`;
        } else {
            details = `<strong>Current:</strong> ${concern.current_adviser_name || 'N/A'}<br><small>New: ${concern.new_adviser_name || 'N/A'}</small>`;
        }
        
        let actions = '';
        if (concern.adviser_status === 'pending') {
            actions = `
                <button class="btn btn-sm" style="background: #10b981; color: white; padding: 6px 12px; border-radius: 6px; margin-right: 4px;" onclick="approveConcern('${concern.request_id}')">
                    <i class="fas fa-check"></i> Approve
                </button>
                <button class="btn btn-sm" style="background: #ef4444; color: white; padding: 6px 12px; border-radius: 6px;" onclick="rejectConcern('${concern.request_id}')">
                    <i class="fas fa-times"></i> Reject
                </button>
            `;
        } else {
            actions = `<button class="btn btn-sm" style="background: #6366f1; color: white; padding: 6px 12px; border-radius: 6px;" onclick="viewConcernDetails('${concern.request_id}')">
                <i class="fas fa-eye"></i> View
            </button>`;
        }
        
        return `
            <tr>
                <td><strong>${concern.request_id}</strong></td>
                <td>${concern.organization_name || 'N/A'}</td>
                <td>${concernType}</td>
                <td>${details}</td>
                <td>${statusBadge}</td>
                <td>${actions}</td>
            </tr>
        `;
    }).join('');
}

function getConcernStatusBadge(status) {
    switch(status) {
        case 'pending':
            return '<span class="badge badge-warning"><i class="fas fa-clock"></i> Pending</span>';
        case 'approved':
            return '<span class="badge badge-success"><i class="fas fa-check"></i> Approved</span>';
        case 'rejected':
            return '<span class="badge badge-danger"><i class="fas fa-times"></i> Rejected</span>';
        default:
            return '<span class="badge badge-secondary">' + status + '</span>';
    }
}

async function viewConcernDetails(requestId) {
    const concern = allConcernRequests.find(c => c.request_id === requestId);
    if (!concern) return;
    
    let detailsHtml = '';
    
    if (concern.concern_type === 'officer_change') {
        detailsHtml = `
            <div style="text-align: left;">
                <p><strong>Request Type:</strong> ${concern.request_type || 'Update'}</p>
                <hr style="margin: 12px 0;">
                <p><strong>New Officer Details:</strong></p>
                <ul style="margin-left: 20px;">
                    <li><strong>Name:</strong> ${concern.officer_name || 'N/A'}</li>
                    <li><strong>Position:</strong> ${concern.officer_position || 'N/A'}</li>
                    <li><strong>Student ID:</strong> ${concern.officer_student_id || 'N/A'}</li>
                    <li><strong>Email:</strong> ${concern.officer_email || 'N/A'}</li>
                    <li><strong>Contact:</strong> ${concern.officer_contact || 'N/A'}</li>
                    <li><strong>Program:</strong> ${concern.officer_program || 'N/A'}</li>
                </ul>
                <hr style="margin: 12px 0;">
                <p><strong>Reason:</strong></p>
                <p style="background: #f3f4f6; padding: 12px; border-radius: 8px;">${concern.reason || 'N/A'}</p>
            </div>
        `;
    } else {
        detailsHtml = `
            <div style="text-align: left;">
                <p><strong>Current Adviser:</strong> ${concern.current_adviser_name || 'N/A'}</p>
                <hr style="margin: 12px 0;">
                <p><strong>Proposed New Adviser:</strong></p>
                <ul style="margin-left: 20px;">
                    <li><strong>Name:</strong> ${concern.new_adviser_name || 'N/A'}</li>
                    <li><strong>Email:</strong> ${concern.new_adviser_email || 'N/A'}</li>
                    <li><strong>Department:</strong> ${concern.new_adviser_department || 'N/A'}</li>
                    <li><strong>Contact:</strong> ${concern.new_adviser_contact || 'N/A'}</li>
                </ul>
                <hr style="margin: 12px 0;">
                <p><strong>Reason:</strong></p>
                <p style="background: #f3f4f6; padding: 12px; border-radius: 8px;">${concern.reason || 'N/A'}</p>
                ${concern.resignation_letter ? `<p><strong>Resignation Letter:</strong> <a href="/storage/${concern.resignation_letter}" target="_blank" style="color: #3b82f6;">View Document</a></p>` : ''}
            </div>
        `;
    }
    
    Swal.fire({
        title: `<i class="fas fa-file-alt"></i> ${concern.concern_type === 'officer_change' ? 'Officer Change' : 'Adviser Change'} Request`,
        html: detailsHtml,
        width: 600,
        confirmButtonText: 'Close',
        confirmButtonColor: '#6366f1'
    });
}

async function approveConcern(requestId) {
    const result = await Swal.fire({
        title: 'Approve Request?',
        text: 'This concern request will be forwarded to the College Dean for approval.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, Approve',
        cancelButtonText: 'Cancel',
        input: 'textarea',
        inputLabel: 'Remarks (optional)',
        inputPlaceholder: 'Add any remarks or notes...'
    });
    
    if (result.isConfirmed) {
        try {
            const response = await fetch(`/adviser/concern-requests/${requestId}/process`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    action: 'approve',
                    remarks: result.value || ''
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                Swal.fire({
                    title: 'Approved!',
                    text: 'The request has been approved and forwarded to the College Dean.',
                    icon: 'success',
                    confirmButtonColor: '#10b981'
                });
                loadConcernRequests();
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message || 'Failed to approve request',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
            }
        } catch (error) {
            console.error('Error approving concern:', error);
            Swal.fire({
                title: 'Error',
                text: 'An error occurred while processing the request',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
        }
    }
}

async function rejectConcern(requestId) {
    const result = await Swal.fire({
        title: 'Reject Request?',
        text: 'Please provide a reason for rejection.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Reject',
        cancelButtonText: 'Cancel',
        input: 'textarea',
        inputLabel: 'Reason for Rejection',
        inputPlaceholder: 'Enter the reason for rejection...',
        inputValidator: (value) => {
            if (!value) {
                return 'Please provide a reason for rejection';
            }
        }
    });
    
    if (result.isConfirmed) {
        try {
            const response = await fetch(`/adviser/concern-requests/${requestId}/process`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    action: 'reject',
                    remarks: result.value
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                Swal.fire({
                    title: 'Rejected',
                    text: 'The request has been rejected.',
                    icon: 'info',
                    confirmButtonColor: '#6366f1'
                });
                loadConcernRequests();
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message || 'Failed to reject request',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
            }
        } catch (error) {
            console.error('Error rejecting concern:', error);
            Swal.fire({
                title: 'Error',
                text: 'An error occurred while processing the request',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
        }
    }
}

function filterEventRequests(filter) {
    adviserCurrentFilter = filter;
    
    // Update active tab
    document.querySelectorAll('.filter-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    document.querySelector(`[data-filter="${filter}"]`).classList.add('active');
    
    // Filter events
    const filteredEvents = filter === 'all' 
        ? adviserAllEvents 
        : adviserAllEvents.filter(e => e.status === filter);
    
    // Render table
    const tbody = document.querySelector('#eventRequestsTable tbody');
    
    if (filteredEvents.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center">No events found</td></tr>';
        return;
    }
    
    tbody.innerHTML = filteredEvents.map(event => {
        const statusBadge = getStatusBadge(event.status);
        // Format date as MM/DD/YYYY
        const startDate = event.start_date ? new Date(event.start_date).toLocaleDateString('en-US', {month: '2-digit', day: '2-digit', year: 'numeric'}) : event.start_date;
        
        return `
            <tr>
                <td>
                    <strong>${event.event_name}</strong>
                    <br><small class="text-muted">${event.organization_name || ''}</small>
                </td>
                <td>${event.location}</td>
                <td>${startDate}</td>
                <td>${statusBadge}</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary" onclick="viewEventDetails('${event.id}')">
                        View Details
                    </button>
                </td>
            </tr>
        `;
    }).join('');
}

function getStatusBadge(status) {
    const badges = {
        pending: '<span class="badge badge-warning" style="background-color: #f0ad4e; color: #fff; padding: 5px 15px; border-radius: 15px;">Pending</span>',
        approved: '<span class="badge badge-success" style="background-color: #5cb85c; color: #fff; padding: 5px 15px; border-radius: 15px;">Approved</span>',
        rejected: '<span class="badge badge-danger" style="background-color: #d9534f; color: #fff; padding: 5px 15px; border-radius: 15px;">Rejected</span>'
    };
    return badges[status] || '<span class="badge badge-secondary">Unknown</span>';
}

async function viewEventDetails(eventId) {
    try {
        const response = await fetch(`/adviser/event-requests/${eventId}`);
        const data = await response.json();
        
        if (data.success) {
            const event = data.event;
            // selected_sdgs is already an array from Laravel, no need to parse
            const sdgs = event.selected_sdgs && Array.isArray(event.selected_sdgs) ? event.selected_sdgs.join(', ') : 'None';
            
            // Generate adviser and dean info
            const adviserInfo = event.adviser ? `<strong>Adviser:</strong> ${event.adviser.name || 'N/A'} (${event.adviser.email || 'N/A'})` : '<strong>Adviser:</strong> Not assigned';
            const deanInfo = event.dean ? `<strong>College Dean:</strong> ${event.dean.name || 'N/A'} (${event.dean.email || 'N/A'})` : '<strong>College Dean:</strong> Not assigned';
            
            const documentsHtml = generateDocumentsList(event);
            
            Swal.fire({
                title: '<strong>' + event.event_name + '</strong>',
                html: `
                    <div style="text-align: left; max-height: 500px; overflow-y: auto;">
                        <p><strong>Organization:</strong> ${event.organization_name}</p>
                        <p><strong>College:</strong> ${event.organization_college || 'N/A'}</p>
                        <hr>
                        <h5><i class="fas fa-users"></i> Signatories:</h5>
                        <p>${adviserInfo}</p>
                        <p>${deanInfo}</p>
                        <hr>
                        <p><strong>Event Type:</strong> ${event.event_type === 'inside' ? 'Inside Campus' : 'Outside Campus'}</p>
                        <p><strong>Location:</strong> ${event.location}</p>
                        <p><strong>Date:</strong> ${event.start_date} to ${event.end_date}</p>
                        <p><strong>Description:</strong><br>${event.description}</p>
                        <p><strong>SDG Aligned:</strong> ${event.is_sdg_aligned ? 'Yes' : 'No'}</p>
                        ${event.is_sdg_aligned ? `<p><strong>Selected SDGs:</strong> ${sdgs}</p>` : ''}
                        <p><strong>Status:</strong> ${getStatusBadge(event.status)}</p>
                        <p><strong>Submitted:</strong> ${event.submitted_at}</p>
                        <hr>
                        <h5>Documents:</h5>
                        ${documentsHtml}
                    </div>
                `,
                width: '800px',
                showCloseButton: true,
                showCancelButton: event.status === 'pending',
                showConfirmButton: event.status === 'pending',
                confirmButtonText: '<i class="fas fa-check"></i> Approve Event',
                confirmButtonColor: '#28a745',
                cancelButtonText: '<i class="fas fa-times"></i> Reject Event',
                cancelButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    approveEvent(eventId);
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    rejectEvent(eventId);
                }
            });
        }
    } catch (error) {
        console.error('Error loading event details:', error);
        Swal.fire('Error', 'Failed to load event details', 'error');
    }
}

function generateDocumentsList(event) {
    let html = '<ul style="list-style: none; padding: 0;">';
    
    if (event.letter_of_intent) {
        html += `<li><a href="/adviser/event-requests/${event.id}/document/letter_of_intent" target="_blank" class="btn btn-sm btn-outline-primary mb-2"><i class="fas fa-file-pdf"></i> Letter of Intent</a></li>`;
    }
    
    if (event.event_type === 'inside') {
        if (event.letter_for_venue) {
            html += `<li><a href="/adviser/event-requests/${event.id}/document/letter_for_venue" target="_blank" class="btn btn-sm btn-outline-primary mb-2"><i class="fas fa-file-pdf"></i> Letter for Venue</a></li>`;
        }
        if (event.letter_for_participation) {
            html += `<li><a href="/adviser/event-requests/${event.id}/document/letter_for_participation" target="_blank" class="btn btn-sm btn-outline-primary mb-2"><i class="fas fa-file-pdf"></i> Letter for Participation</a></li>`;
        }
    } else {
        if (event.outside_event_form) {
            html += `<li><a href="/adviser/event-requests/${event.id}/document/outside_event_form" target="_blank" class="btn btn-sm btn-outline-primary mb-2"><i class="fas fa-file-pdf"></i> Outside Event Form</a></li>`;
        }
        if (event.recommending_approval) {
            html += `<li><a href="/adviser/event-requests/${event.id}/document/recommending_approval" target="_blank" class="btn btn-sm btn-outline-primary mb-2"><i class="fas fa-file-pdf"></i> Recommending Approval</a></li>`;
        }
    }
    
    if (event.other_documents && event.other_documents.length > 0) {
        event.other_documents.forEach((doc, index) => {
            html += `<li><a href="/adviser/event-requests/${event.id}/document/other_document_${index}" target="_blank" class="btn btn-sm btn-outline-primary mb-2"><i class="fas fa-file"></i> Other Document ${index + 1}</a></li>`;
        });
    }
    
    html += '</ul>';
    return html;
}

async function approveEvent(eventId) {
    // Step 1: Ask for PIN with custom HTML
    const { value: pin } = await Swal.fire({
        title: 'Enter Your Signature PIN',
        html: `
            <p style="margin-bottom: 20px; color: #666;">Please enter your 6-digit signature PIN to approve this event</p>
            <div style="display: flex; gap: 10px; justify-content: center; margin: 20px 0;">
                <input type="password" maxlength="1" class="pin-input" data-index="0" 
                       style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                              border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                <input type="password" maxlength="1" class="pin-input" data-index="1" 
                       style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                              border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                <input type="password" maxlength="1" class="pin-input" data-index="2" 
                       style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                              border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                <input type="password" maxlength="1" class="pin-input" data-index="3" 
                       style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                              border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                <input type="password" maxlength="1" class="pin-input" data-index="4" 
                       style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                              border: 2px solid #ddd; border-radius: 8px; outline: none;" />
                <input type="password" maxlength="1" class="pin-input" data-index="5" 
                       style="width: 50px; height: 60px; text-align: center; font-size: 24px; font-weight: bold; 
                              border: 2px solid #ddd; border-radius: 8px; outline: none;" />
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Verify & Continue',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#28a745',
        didOpen: () => {
            const inputs = document.querySelectorAll('.pin-input');
            
            // Focus first input
            inputs[0].focus();
            
            inputs.forEach((input, index) => {
                // Only allow numbers
                input.addEventListener('input', (e) => {
                    const value = e.target.value;
                    if (!/^\d*$/.test(value)) {
                        e.target.value = '';
                        return;
                    }
                    
                    // Auto-advance to next input
                    if (value && index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                    
                    // Add focus styling
                    e.target.style.borderColor = '#28a745';
                });
                
                // Handle backspace
                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && !e.target.value && index > 0) {
                        inputs[index - 1].focus();
                    }
                });
                
                // Add focus/blur styling
                input.addEventListener('focus', (e) => {
                    e.target.style.borderColor = '#28a745';
                    e.target.style.borderWidth = '2px';
                });
                
                input.addEventListener('blur', (e) => {
                    if (!e.target.value) {
                        e.target.style.borderColor = '#ddd';
                    }
                });
            });
        },
        preConfirm: () => {
            const inputs = document.querySelectorAll('.pin-input');
            const pin = Array.from(inputs).map(input => input.value).join('');
            
            if (pin.length !== 6) {
                Swal.showValidationMessage('Please enter all 6 digits');
                return false;
            }
            
            return pin;
        }
    });

    if (!pin) return;

    // Step 2: Verify PIN
    try {
        const verifyResponse = await fetch('/adviser/verify-pin', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ pin: pin })
        });

        const verifyData = await verifyResponse.json();

        if (!verifyData.success) {
            Swal.fire('Error', verifyData.message || 'Invalid PIN', 'error');
            return;
        }

        // Step 3: Get event details for document signing
        const eventResponse = await fetch(`/adviser/event-requests/${eventId}`);
        const eventData = await eventResponse.json();

        if (!eventData.success) {
            Swal.fire('Error', 'Failed to load event details', 'error');
            return;
        }

        // Step 4: Show document signature interface
        showDocumentSignature(eventId, eventData.event, pin);

    } catch (error) {
        console.error('Error in approval process:', error);
        Swal.fire('Error', 'Failed to process approval', 'error');
    }
}

async function showDocumentSignature(eventId, event, pin) {
    // Collect all documents that need to be signed
    const documents = collectDocumentsForSigning(event);
    
    if (documents.length === 0) {
        Swal.fire('No Documents', 'There are no documents to sign for this event.', 'info');
        return;
    }

    // Show overview of documents to be signed
    const result = await Swal.fire({
        title: '<strong>Document Signing Required</strong>',
        html: `
            <div style="text-align: left;">
                <h5>${event.event_name}</h5>
                <p><strong>Organization:</strong> ${event.organization_name}</p>
                <hr>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> You must view and digitally sign each document individually before approving this event.
                </div>
                <h6>Documents requiring signature (${documents.length}):</h6>
                <ul>
                    ${documents.map(doc => `<li><i class="fas fa-file-pdf"></i> ${doc.label}</li>`).join('')}
                </ul>
            </div>
        `,
        width: '700px',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-signature"></i> Start Signing Documents',
        confirmButtonColor: '#28a745',
        cancelButtonText: '<i class="fas fa-times"></i> Cancel',
        cancelButtonColor: '#6c757d'
    });

    if (result.isConfirmed) {
        // Start the document signing process
        await signDocumentsSequentially(eventId, event, documents, pin);
    }
}

function collectDocumentsForSigning(event) {
    const documents = [];
    
    if (event.letter_of_intent) {
        documents.push({
            label: 'Letter of Intent',
            type: 'letter_of_intent',
            eventId: event.id
        });
    }
    
    if (event.event_type === 'inside') {
        if (event.letter_for_venue) {
            documents.push({
                label: 'Letter for Venue',
                type: 'letter_for_venue',
                eventId: event.id
            });
        }
        if (event.letter_for_participation) {
            documents.push({
                label: 'Letter for Participation',
                type: 'letter_for_participation',
                eventId: event.id
            });
        }
    } else {
        if (event.outside_event_form) {
            documents.push({
                label: 'Outside Event Form',
                type: 'outside_event_form',
                eventId: event.id
            });
        }
        if (event.recommending_approval) {
            documents.push({
                label: 'Recommending Approval',
                type: 'recommending_approval',
                eventId: event.id
            });
        }
    }
    
    if (event.other_documents && event.other_documents.length > 0) {
        event.other_documents.forEach((doc, index) => {
            documents.push({
                label: `Other Document ${index + 1}`,
                type: `other_document_${index}`,
                eventId: event.id
            });
        });
    }
    
    return documents;
}

async function signDocumentsSequentially(eventId, event, documents, pin) {
    const signatures = [];
    
    for (let i = 0; i < documents.length; i++) {
        const doc = documents[i];
        const signatureData = await showDocumentForSigning(doc, i + 1, documents.length, event);
        
        if (signatureData === null) {
            // User cancelled
            Swal.fire('Cancelled', 'Document signing process was cancelled. Event was not approved.', 'info');
            return;
        }
        
        signatures.push({
            document: doc.type,
            signature: signatureData.signature,
            position: signatureData.position,
            signed_at: new Date().toISOString()
        });
    }
    
    // All documents signed, proceed with approval
    await finalizeApproval(eventId, pin, signatures);
}

async function showDocumentForSigning(document, currentIndex, totalDocs, event) {
    return new Promise((resolve) => {
        const documentUrl = `/adviser/event-requests/${document.eventId}/document/${document.type}`;
        
        Swal.fire({
            title: `<strong>Document ${currentIndex} of ${totalDocs}: ${document.label}</strong>`,
            html: `
                <div style="text-align: left;" data-document-url="${documentUrl}">
                    <div class="progress mb-3">
                        <div class="progress-bar bg-success" role="progressbar" style="width: ${(currentIndex / totalDocs) * 100}%">
                            ${currentIndex} of ${totalDocs}
                        </div>
                    </div>
                    
                    <!-- Step Indicator -->
                    <div id="stepIndicator" class="alert alert-info mb-3">
                        <strong>Step 1:</strong> Draw your signature below
                    </div>
                    
                    <!-- Signature Creation Panel -->
                    <div id="signatureCreationPanel" style="text-align: center;">
                        <p class="mb-2"><strong>Draw Your Signature:</strong></p>
                        <div style="border: 2px solid #28a745; border-radius: 8px; background: white; margin: 0 auto;">
                            <canvas id="signaturePad" width="400" height="120" style="cursor: crosshair; touch-action: none;"></canvas>
                        </div>
                        <div class="mt-2">
                            <button id="clearSignature" class="btn btn-sm btn-warning">
                                <i class="fas fa-eraser"></i> Clear
                            </button>
                            <button id="useSignature" class="btn btn-sm btn-success" disabled>
                                <i class="fas fa-arrow-right"></i> Use This Signature
                            </button>
                        </div>

                        <!-- Upload Signature Option -->
                        <div class="mt-3 text-center">
                            <label class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-upload me-1"></i> Upload PNG
                                <input type="file" id="signatureUploadInput" accept="image/png" style="display:none">
                            </label>
                            <div id="signatureUploadPreview" style="margin-top:8px; display:none;"></div>
                            <div id="signatureUploadNotice" class="small text-muted mt-2" style="display:none;">Upload selected — drawing disabled. Click Remove to draw instead.</div>
                            <small class="d-block text-muted mt-2">Or upload a transparent PNG (max 2MB)</small>
                        </div>

                        <!-- Hidden image element used as selected signature (drawn or uploaded) -->
                        <img id="signatureImage" src="" style="display:none;" />
                    </div>
                    
                    <!-- Document Placement Panel (hidden initially) -->
                    <div id="placementPanel" style="display: none;">
                        <div class="alert alert-warning">
                            <i class="fas fa-hand-pointer"></i> Drag and position your signature on the document where you want to sign
                        </div>
                        
                        <!-- Page Navigation -->
                        <div class="mb-2 text-center" id="pageNavigation" style="display: none;">
                            <button id="prevPage" class="btn btn-sm btn-secondary" disabled>
                                <i class="fas fa-chevron-left"></i> Previous
                            </button>
                            <span class="mx-3" style="font-weight: 600;">
                                Page <span id="currentPage">1</span> of <span id="totalPages">1</span>
                            </span>
                            <button id="nextPage" class="btn btn-sm btn-secondary">
                                Next <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                        
                        <!-- Zoom Controls -->
                        <div class="mb-2 text-center">
                            <button id="zoomOut" class="btn btn-sm btn-info">
                                <i class="fas fa-search-minus"></i> Zoom Out
                            </button>
                            <span class="mx-2" style="font-weight: 600;">
                                <span id="zoomLevel">150</span>%
                            </span>
                            <button id="zoomIn" class="btn btn-sm btn-info">
                                <i class="fas fa-search-plus"></i> Zoom In
                            </button>
                            <button id="zoomFit" class="btn btn-sm btn-outline-info ml-2">
                                <i class="fas fa-expand-arrows-alt"></i> Fit
                            </button>
                        </div>
                        
                        <!-- Document Viewer with Signature Overlay -->
                        <div style="position: relative; border: 2px solid #007bff; border-radius: 8px; overflow: auto; background: #f5f5f5; height: 700px; display: flex; align-items: center; justify-content: center;" id="pdfViewerContainer">
                            <canvas id="pdfCanvas" style="max-width: 100%; max-height: 100%; display: block;"></canvas>
                            
                            <!-- Draggable Signature -->
                            <div id="signatureOverlay" style="position: absolute; top: 100px; left: 100px; cursor: grab; border: 2px dashed #28a745; background: rgba(255,255,255,0.9); padding: 5px; border-radius: 4px; z-index: 10; box-shadow: 0 2px 8px rgba(0,0,0,0.2);">
                                <img id="signatureImage" src="" style="width: 120px; height: auto; display: block; pointer-events: none;" />
                                <div style="text-align: center; font-size: 9px; color: #28a745; margin-top: 2px; font-weight: 600;">
                                    <i class="fas fa-arrows-alt"></i> DRAG
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-2 text-muted" style="font-size: 12px;">
                            <i class="fas fa-info-circle"></i> Page <span id="selectedPage">1</span> | Position: <span id="signaturePosition">X: 50, Y: 50</span>
                        </div>
                    </div>
                </div>
            `,
            width: '900px',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-check"></i> Confirm & Sign Document',
            confirmButtonColor: '#28a745',
            cancelButtonText: '<i class="fas fa-times"></i> Cancel Process',
            cancelButtonColor: '#dc3545',
            allowOutsideClick: false,
            didOpen: () => {
                setupSignatureCreation();
            },
            preConfirm: () => {
                const container = Swal.getHtmlContainer();
                const placementPanel = container.querySelector('#placementPanel');
                const canvas = container.querySelector('#signaturePad');
                
                if (!placementPanel || placementPanel.style.display === 'none') {
                    Swal.showValidationMessage('Please draw your signature and click "Use This Signature" to proceed');
                    return false;
                }
                
                if (!canvas) {
                    Swal.showValidationMessage('Signature canvas not found');
                    return false;
                }
                
                // Determine signature source: uploaded image or drawn canvas
                const ctx = canvas.getContext('2d');
                const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                const hasDrawnContent = imageData.data.some(channel => channel !== 0);

                const uploadInput = container.querySelector('#signatureUploadInput');
                const uploadHasFile = uploadInput && uploadInput.files && uploadInput.files.length > 0;
                const signatureImageEl = container.querySelector('#signatureImage');

                if (!hasDrawnContent && !uploadHasFile && !(signatureImageEl && signatureImageEl.src)) {
                    Swal.showValidationMessage('Please draw or upload your signature first');
                    return false;
                }

                const overlay = container.querySelector('#signatureOverlay');
                if (!overlay) {
                    Swal.showValidationMessage('Signature overlay not found');
                    return false;
                }
                
                // Get the PDF canvas and its position
                const pdfCanvas = container.querySelector('#pdfCanvas');
                if (!pdfCanvas) {
                    Swal.showValidationMessage('PDF canvas not found');
                    return false;
                }
                
                const canvasRect = pdfCanvas.getBoundingClientRect();
                const overlayRect = overlay.getBoundingClientRect();
                
                // Calculate position RELATIVE TO THE PDF CANVAS, not the container
                const relativeX = overlayRect.left - canvasRect.left;
                const relativeY = overlayRect.top - canvasRect.top;
                
                // Calculate percentage based on PDF canvas dimensions
                const percentX = parseFloat(((relativeX / canvasRect.width) * 100).toFixed(2));
                const percentY = parseFloat(((relativeY / canvasRect.height) * 100).toFixed(2));
                
                const currentPageSpan = container.querySelector('#currentPage');
                const selectedPage = currentPageSpan ? parseInt(currentPageSpan.textContent) : 1;
                
                const signatureSource = (signatureImageEl && signatureImageEl.src) ? signatureImageEl.src : canvas.toDataURL('image/png');

                return {
                    signature: signatureSource,
                    position: {
                        x: relativeX,
                        y: relativeY,
                        percentX: percentX,
                        percentY: percentY,
                        page: selectedPage
                    }
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                resolve(result.value);
            } else {
                resolve(null);
            }
        });
    });
}

function setupSignatureCreation() {
    const container = Swal.getHtmlContainer();
    const canvas = container.querySelector('#signaturePad');
    const ctx = canvas.getContext('2d');
    const clearBtn = container.querySelector('#clearSignature');
    const useBtn = container.querySelector('#useSignature');
    const creationPanel = container.querySelector('#signatureCreationPanel');
    const placementPanel = container.querySelector('#placementPanel');
    const stepIndicator = container.querySelector('#stepIndicator');
    const signatureImage = container.querySelector('#signatureImage');
    const signatureOverlay = container.querySelector('#signatureOverlay');
    const positionDisplay = container.querySelector('#signaturePosition');
    
    let isDrawing = false;
    let lastX = 0;
    let lastY = 0;
    let hasSignature = false;
    let uploadedSignatureData = null;

    // Get the display size (CSS pixels)
    const displayWidth = canvas.offsetWidth || 400;
    const displayHeight = canvas.offsetHeight || 120;
    
    // Set canvas internal dimensions to match display size (1:1 ratio for simplicity)
    canvas.width = displayWidth;
    canvas.height = displayHeight;
    canvas.style.width = displayWidth + 'px';
    canvas.style.height = displayHeight + 'px';
    
    // Fill with white background
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    
    // Set drawing style
    ctx.strokeStyle = '#000000';
    ctx.lineWidth = 2;
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';

    function getCoordinates(e) {
        const rect = canvas.getBoundingClientRect();
        const scaleX = canvas.width / rect.width;
        const scaleY = canvas.height / rect.height;
        
        let clientX, clientY;
        
        if (e.touches && e.touches.length > 0) {
            clientX = e.touches[0].clientX;
            clientY = e.touches[0].clientY;
        } else {
            clientX = e.clientX;
            clientY = e.clientY;
        }
        
        return {
            x: (clientX - rect.left) * scaleX,
            y: (clientY - rect.top) * scaleY
        };
    }

    function startDrawing(e) {
        e.preventDefault();
        e.stopPropagation();
        isDrawing = true;
        const coords = getCoordinates(e);
        lastX = coords.x;
        lastY = coords.y;
        
        // Start a new path and move to the starting point
        ctx.beginPath();
        ctx.moveTo(lastX, lastY);
    }

    function draw(e) {
        e.preventDefault();
        e.stopPropagation();
        if (!isDrawing) return;
        
        const coords = getCoordinates(e);
        
        // Draw line from last point to current point
        ctx.lineTo(coords.x, coords.y);
        ctx.stroke();
        
        // Start new sub-path from current position for smooth continuous line
        ctx.beginPath();
        ctx.moveTo(coords.x, coords.y);
        
        lastX = coords.x;
        lastY = coords.y;
        
        hasSignature = true;
        useBtn.disabled = false;
    }

    function stopDrawing(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        isDrawing = false;
    }

    // Remove existing listeners to prevent duplicates
    const newCanvas = canvas.cloneNode(true);
    canvas.parentNode.replaceChild(newCanvas, canvas);
    
    // Re-get canvas and context after replacing
    const freshCanvas = container.querySelector('#signaturePad');
    const freshCtx = freshCanvas.getContext('2d');
    
    // Re-apply canvas settings
    freshCanvas.width = displayWidth;
    freshCanvas.height = displayHeight;
    freshCanvas.style.width = displayWidth + 'px';
    freshCanvas.style.height = displayHeight + 'px';
    freshCanvas.style.cursor = 'crosshair';
    freshCanvas.style.touchAction = 'none';
    
    // Fill with white background
    freshCtx.fillStyle = '#ffffff';
    freshCtx.fillRect(0, 0, freshCanvas.width, freshCanvas.height);
    freshCtx.strokeStyle = '#000000';
    freshCtx.lineWidth = 2;
    freshCtx.lineCap = 'round';
    freshCtx.lineJoin = 'round';

    // Updated coordinate function for fresh canvas
    function getFreshCoordinates(e) {
        const rect = freshCanvas.getBoundingClientRect();
        const scaleX = freshCanvas.width / rect.width;
        const scaleY = freshCanvas.height / rect.height;
        
        let clientX, clientY;
        
        if (e.touches && e.touches.length > 0) {
            clientX = e.touches[0].clientX;
            clientY = e.touches[0].clientY;
        } else {
            clientX = e.clientX;
            clientY = e.clientY;
        }
        
        return {
            x: (clientX - rect.left) * scaleX,
            y: (clientY - rect.top) * scaleY
        };
    }

    function freshStartDrawing(e) {
        e.preventDefault();
        e.stopPropagation();
        isDrawing = true;
        const coords = getFreshCoordinates(e);
        lastX = coords.x;
        lastY = coords.y;
        freshCtx.beginPath();
        freshCtx.moveTo(lastX, lastY);
    }

    function freshDraw(e) {
        e.preventDefault();
        e.stopPropagation();
        if (!isDrawing) return;
        
        const coords = getFreshCoordinates(e);
        freshCtx.lineTo(coords.x, coords.y);
        freshCtx.stroke();
        freshCtx.beginPath();
        freshCtx.moveTo(coords.x, coords.y);
        
        lastX = coords.x;
        lastY = coords.y;
        hasSignature = true;
        useBtn.disabled = false;
    }

    function freshStopDrawing(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        isDrawing = false;
    }

    // Mouse events
    freshCanvas.addEventListener('mousedown', freshStartDrawing, { passive: false });
    freshCanvas.addEventListener('mousemove', freshDraw, { passive: false });
    freshCanvas.addEventListener('mouseup', freshStopDrawing, { passive: false });
    freshCanvas.addEventListener('mouseleave', freshStopDrawing, { passive: false });

    // Touch events
    freshCanvas.addEventListener('touchstart', freshStartDrawing, { passive: false });
    freshCanvas.addEventListener('touchmove', freshDraw, { passive: false });
    freshCanvas.addEventListener('touchend', freshStopDrawing, { passive: false });
    freshCanvas.addEventListener('touchcancel', freshStopDrawing, { passive: false });

    // Clear button
    clearBtn.addEventListener('click', () => {
        // Reset canvas with white background
        freshCtx.fillStyle = '#ffffff';
        freshCtx.fillRect(0, 0, freshCanvas.width, freshCanvas.height);
        freshCtx.strokeStyle = '#000000';
        freshCtx.lineWidth = 2;
        freshCtx.lineCap = 'round';
        freshCtx.lineJoin = 'round';
        hasSignature = false;
        useBtn.disabled = true;

        // Clear any uploaded preview
        const uploadPreview = container.querySelector('#signatureUploadPreview');
        const uploadInput = container.querySelector('#signatureUploadInput');
        const uploadNotice = container.querySelector('#signatureUploadNotice');
        if (uploadPreview) uploadPreview.innerHTML = '';
        if (uploadInput) uploadInput.value = '';
        if (uploadNotice) uploadNotice.style.display = 'none';
        uploadedSignatureData = null;

        // Re-enable drawing
        if (freshCanvas) {
            freshCanvas.style.pointerEvents = 'auto';
            freshCanvas.style.opacity = '1';
        }
    });

    // Upload input change handler
    const uploadPreview = container.querySelector('#signatureUploadPreview');
    const uploadInput = container.querySelector('#signatureUploadInput');
    const uploadNotice = container.querySelector('#signatureUploadNotice');

    if (uploadInput) {
        uploadInput.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (!file) return;

            if (!file.type || !file.type.startsWith('image/png')) {
                Swal.fire('Invalid file type', 'Please upload a PNG signature image', 'error');
                e.target.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                Swal.fire('File too large', 'Signature image must be 2MB or smaller', 'error');
                e.target.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(ev) {
                uploadedSignatureData = ev.target.result;
                if (uploadPreview) {
                    uploadPreview.style.display = 'block';
                    uploadPreview.innerHTML = `<img src="${uploadedSignatureData}" style="max-width:260px; max-height:120px; object-fit:contain; border:1px solid #ddd; padding:8px; background:white;" />`;
                }

                // Show notice and disable drawing surface to prevent accidental strokes
                if (uploadNotice) uploadNotice.style.display = 'block';
                if (freshCanvas) {
                    freshCanvas.style.pointerEvents = 'none';
                    freshCanvas.style.opacity = '0.5';
                }

                // Enable use button
                hasSignature = true;
                useBtn.disabled = false;
            };
            reader.readAsDataURL(file);
        });
    }

    // Use signature button
    useBtn.addEventListener('click', async () => {
        // If an uploaded signature exists, prefer that; otherwise use canvas
        const signatureData = uploadedSignatureData ? uploadedSignatureData : freshCanvas.toDataURL('image/png');
        signatureImage.src = signatureData;
        
        creationPanel.style.display = 'none';
        placementPanel.style.display = 'block';
        stepIndicator.innerHTML = '<strong>Step 2:</strong> Auto-detecting signature position... ';
        stepIndicator.className = 'alert alert-info mb-3';
        
        // Load PDF and setup navigation
        const documentUrl = container.querySelector('[data-document-url]')?.dataset.documentUrl;
        if (documentUrl) {
            await loadPdfDocument(documentUrl);
            
            // After PDF loads, try to auto-detect signature position
            await autoDetectSignaturePosition(documentUrl);
        }
        
        stepIndicator.innerHTML = '<strong>Step 2:</strong> Drag your signature to adjust position (auto-positioned)';
        stepIndicator.className = 'alert alert-success mb-3';
        
        // Setup dragging
        setupSignatureDragging();
    });
}

// PDF.js viewer functionality
let pdfDoc = null;
let currentPage = 1;
let pageRendering = false;
let pageNumPending = null;
let currentZoom = 1.5; // Default zoom level
let signatureRelativePos = { percentX: 15, percentY: 15 }; // Store signature position as percentage

async function loadPdfDocument(url) {
    const container = Swal.getHtmlContainer();
    const canvas = container.querySelector('#pdfCanvas');
    const pageNavigation = container.querySelector('#pageNavigation');
    
    // Load PDF.js library if not already loaded
    if (typeof pdfjsLib === 'undefined') {
        await loadPdfJsLibrary();
    }
    
    try {
        // Load PDF document
        const loadingTask = pdfjsLib.getDocument(url);
        pdfDoc = await loadingTask.promise;
        
        const totalPages = pdfDoc.numPages;
        container.querySelector('#totalPages').textContent = totalPages;
        container.querySelector('#selectedPage').textContent = 1;
        
        // Show page navigation if more than 1 page
        if (totalPages > 1) {
            pageNavigation.style.display = 'block';
            setupPageNavigation();
        }
        
        // Setup zoom controls
        setupZoomControls();
        
        // Render first page
        currentPage = 1;
        renderPage(currentPage);
    } catch (error) {
        console.error('Error loading PDF:', error);
        Swal.showValidationMessage('Failed to load PDF document');
    }
}

function loadPdfJsLibrary() {
    return new Promise((resolve, reject) => {
        if (typeof pdfjsLib !== 'undefined') {
            resolve();
            return;
        }
        
        const script = document.createElement('script');
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js';
        script.onload = () => {
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
            resolve();
        };
        script.onerror = reject;
        document.head.appendChild(script);
    });
}

async function renderPage(num) {
    if (pageRendering) {
        pageNumPending = num;
        return;
    }
    
    pageRendering = true;
    
    const container = Swal.getHtmlContainer();
    const canvas = container.querySelector('#pdfCanvas');
    const ctx = canvas.getContext('2d');
    
    try {
        const page = await pdfDoc.getPage(num);
        const viewport = page.getViewport({ scale: currentZoom });
        
        canvas.height = viewport.height;
        canvas.width = viewport.width;
        
        const renderContext = {
            canvasContext: ctx,
            viewport: viewport
        };
        
        await page.render(renderContext).promise;
        
        pageRendering = false;
        
        if (pageNumPending !== null) {
            renderPage(pageNumPending);
            pageNumPending = null;
        }
        
        // Update page display
        container.querySelector('#currentPage').textContent = num;
        container.querySelector('#selectedPage').textContent = num;
        currentPage = num;
        
        // Reposition signature overlay based on new canvas dimensions
        repositionSignatureOverlay();
    } catch (error) {
        console.error('Error rendering page:', error);
        pageRendering = false;
    }
}

function setupPageNavigation() {
    const container = Swal.getHtmlContainer();
    const prevBtn = container.querySelector('#prevPage');
    const nextBtn = container.querySelector('#nextPage');
    
    prevBtn.addEventListener('click', () => {
        if (currentPage <= 1) return;
        currentPage--;
        renderPage(currentPage);
        updatePageButtons();
    });
    
    nextBtn.addEventListener('click', () => {
        if (currentPage >= pdfDoc.numPages) return;
        currentPage++;
        renderPage(currentPage);
        updatePageButtons();
    });
    
    updatePageButtons();
}

function updatePageButtons() {
    const container = Swal.getHtmlContainer();
    const prevBtn = container.querySelector('#prevPage');
    const nextBtn = container.querySelector('#nextPage');
    
    if (prevBtn) prevBtn.disabled = currentPage <= 1;
    if (nextBtn) nextBtn.disabled = currentPage >= pdfDoc.numPages;
}

function setupZoomControls() {
    const container = Swal.getHtmlContainer();
    const zoomInBtn = container.querySelector('#zoomIn');
    const zoomOutBtn = container.querySelector('#zoomOut');
    const zoomFitBtn = container.querySelector('#zoomFit');
    const zoomLevelSpan = container.querySelector('#zoomLevel');
    
    zoomInBtn.addEventListener('click', () => {
        if (currentZoom < 5) { // Max 500%
            currentZoom += 0.25;
            updateZoomDisplay();
            renderPage(currentPage);
        }
    });
    
    zoomOutBtn.addEventListener('click', () => {
        if (currentZoom > 0.5) { // Min 50%
            currentZoom -= 0.25;
            updateZoomDisplay();
            renderPage(currentPage);
        }
    });
    
    zoomFitBtn.addEventListener('click', () => {
        currentZoom = 1.5; // Reset to default
        updateZoomDisplay();
        renderPage(currentPage);
    });
    
    function updateZoomDisplay() {
        zoomLevelSpan.textContent = Math.round(currentZoom * 100);
    }
    
    // Initial display
    updateZoomDisplay();
}

async function autoDetectSignaturePosition(documentUrl) {
    try {
        // First, get the user's role-based signature position
        const rolePosition = await getSignaturePositionForCurrentUser(documentUrl);
        
        if (rolePosition.success) {
            const container = Swal.getHtmlContainer();
            const signatureOverlay = container.querySelector('#signatureOverlay');
            const pdfCanvas = container.querySelector('#pdfCanvas');
            const stepIndicator = container.querySelector('#stepIndicator');
            
            if (signatureOverlay && pdfCanvas) {
                const canvasRect = pdfCanvas.getBoundingClientRect();
                const containerRect = signatureOverlay.parentElement.getBoundingClientRect();
                
                // Calculate position based on role
                const position = rolePosition.position;
                const canvasOffsetX = canvasRect.left - containerRect.left;
                const canvasOffsetY = canvasRect.top - containerRect.top;
                
                const x = canvasOffsetX + (position.percentX / 100) * canvasRect.width;
                const y = canvasOffsetY + (position.percentY / 100) * canvasRect.height;
                
                signatureOverlay.style.left = x + 'px';
                signatureOverlay.style.top = y + 'px';
                
                // Update step indicator with role info
                if (stepIndicator) {
                    stepIndicator.innerHTML = `<strong>Step 2:</strong> Signature auto-positioned for <span class="badge bg-primary">${rolePosition.role}</span> - Drag to adjust if needed`;
                    stepIndicator.className = 'alert alert-success mb-3';
                }
                
                // Store position for later use
                signatureRelativePos = {
                    percentX: position.percentX,
                    percentY: position.percentY
                };
                
                // Add role label to overlay
                let roleLabel = signatureOverlay.querySelector('.signature-role-label');
                if (!roleLabel) {
                    roleLabel = document.createElement('div');
                    roleLabel.className = 'signature-role-label';
                    roleLabel.style.cssText = 'text-align: center; font-size: 8px; color: #28a745; margin-top: 2px; font-weight: 600;';
                    signatureOverlay.appendChild(roleLabel);
                }
                roleLabel.textContent = rolePosition.role;
                
                // Navigate to last page if specified
                if (rolePosition.page && rolePosition.page !== currentPage && pdfDoc) {
                    currentPage = rolePosition.page;
                    await renderPage(currentPage);
                }
                
                console.log('Auto-positioned signature for role:', rolePosition.role, 'at:', position);
                return;
            }
        }
        
        // Fallback: Try document-specific detection
        const urlParts = documentUrl.split('/');
        const eventId = urlParts[urlParts.length - 3];
        const documentType = urlParts[urlParts.length - 1];
        
        // Call detection API
        const response = await fetch(`/adviser/event-requests/${eventId}/document/${documentType}/detect-signature`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const result = await response.json();
        
        if (result.success && result.positions && result.positions.length > 0) {
            // Use the first detected position (highest confidence)
            const detectedPos = result.positions[0];
            
            const container = Swal.getHtmlContainer();
            const signatureOverlay = container.querySelector('#signatureOverlay');
            const pdfCanvas = container.querySelector('#pdfCanvas');
            
            if (signatureOverlay && pdfCanvas) {
                const canvasRect = pdfCanvas.getBoundingClientRect();
                const containerRect = signatureOverlay.parentElement.getBoundingClientRect();
                
                // Calculate position based on detected percentages
                const canvasOffsetX = canvasRect.left - containerRect.left;
                const canvasOffsetY = canvasRect.top - containerRect.top;
                
                const x = canvasOffsetX + (detectedPos.percentX / 100) * canvasRect.width;
                const y = canvasOffsetY + (detectedPos.percentY / 100) * canvasRect.height;
                
                signatureOverlay.style.left = x + 'px';
                signatureOverlay.style.top = y + 'px';
                
                // If detection found a specific page, navigate to it
                if (detectedPos.page && detectedPos.page !== currentPage) {
                    currentPage = detectedPos.page;
                    await renderPage(currentPage);
                }
                
                console.log('Auto-positioned signature at:', detectedPos);
            }
        } else {
            console.log('No signature positions detected, using default');
        }
    } catch (error) {
        console.error('Error detecting signature position:', error);
        // Silently fail - user can still position manually
    }
}

/**
 * Helper function to get signature position for current user
 * Uses the shared function from document-signatures.js if available
 */
async function getSignaturePositionForCurrentUser(documentPath) {
    // Check if the shared function exists
    if (typeof window.getSignaturePositionForCurrentUser === 'function') {
        return await window.getSignaturePositionForCurrentUser(documentPath);
    }
    
    // Fallback implementation
    try {
        let url = '/signatures/position';
        if (documentPath) {
            url += `?document_path=${encodeURIComponent(documentPath)}`;
        }
        
        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            return {
                success: true,
                role: data.user_role,
                userName: data.user_name,
                position: data.position,
                page: data.page,
                pageCount: data.page_count
            };
        }
        
        // Fallback to Adviser position
        return {
            success: false,
            role: 'Adviser',
            position: { percentX: 10, percentY: 82 },
            page: 1
        };
        
    } catch (error) {
        console.error('Error getting signature position:', error);
        return {
            success: false,
            role: 'Adviser',
            position: { percentX: 10, percentY: 82 },
            page: 1
        };
    }
}

function repositionSignatureOverlay() {
    const container = Swal.getHtmlContainer();
    const signatureOverlay = container?.querySelector('#signatureOverlay');
    const pdfCanvas = container?.querySelector('#pdfCanvas');
    
    if (!signatureOverlay || !pdfCanvas) return;
    
    const canvasRect = pdfCanvas.getBoundingClientRect();
    const containerRect = signatureOverlay.parentElement.getBoundingClientRect();
    
    // Calculate absolute position from stored percentage
    const canvasOffsetX = canvasRect.left - containerRect.left;
    const canvasOffsetY = canvasRect.top - containerRect.top;
    
    const x = canvasOffsetX + (signatureRelativePos.percentX / 100) * canvasRect.width;
    const y = canvasOffsetY + (signatureRelativePos.percentY / 100) * canvasRect.height;
    
    signatureOverlay.style.left = x + 'px';
    signatureOverlay.style.top = y + 'px';
}

function setupSignatureDragging() {
    const container = Swal.getHtmlContainer();
    const signatureOverlay = container.querySelector('#signatureOverlay');
    const positionDisplay = container.querySelector('#signaturePosition');
    let isDragging = false;
    let startX, startY;
    let offsetX = 0;
    let offsetY = 0;

    signatureOverlay.addEventListener('mousedown', (e) => {
        isDragging = true;
        startX = e.clientX - signatureOverlay.offsetLeft;
        startY = e.clientY - signatureOverlay.offsetTop;
        signatureOverlay.style.cursor = 'grabbing';
        e.preventDefault();
    });

    document.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        
        e.preventDefault();
        const newX = e.clientX - startX;
        const newY = e.clientY - startY;
        
        // Get PDF canvas boundaries for accurate positioning
        const pdfCanvas = container.querySelector('#pdfCanvas');
        if (!pdfCanvas) return;
        
        const canvasRect = pdfCanvas.getBoundingClientRect();
        const containerRect = signatureOverlay.parentElement.getBoundingClientRect();
        
        // Calculate boundaries relative to container but based on canvas position
        const canvasOffsetX = canvasRect.left - containerRect.left;
        const canvasOffsetY = canvasRect.top - containerRect.top;
        
        const minX = canvasOffsetX;
        const minY = canvasOffsetY;
        const maxX = canvasOffsetX + canvasRect.width - signatureOverlay.offsetWidth;
        const maxY = canvasOffsetY + canvasRect.height - signatureOverlay.offsetHeight;
        
        // Constrain within canvas boundaries
        const constrainedX = Math.max(minX, Math.min(newX, maxX));
        const constrainedY = Math.max(minY, Math.min(newY, maxY));
        
        signatureOverlay.style.left = constrainedX + 'px';
        signatureOverlay.style.top = constrainedY + 'px';
        
        // Display position relative to canvas
        const relX = Math.round(constrainedX - canvasOffsetX);
        const relY = Math.round(constrainedY - canvasOffsetY);
        positionDisplay.textContent = `X: ${relX}, Y: ${relY}`;
    });

    document.addEventListener('mouseup', () => {
        if (isDragging) {
            isDragging = false;
            signatureOverlay.style.cursor = 'grab';
            
            // Save current position as percentage for repositioning
            const pdfCanvas = container.querySelector('#pdfCanvas');
            if (pdfCanvas) {
                const canvasRect = pdfCanvas.getBoundingClientRect();
                const containerRect = signatureOverlay.parentElement.getBoundingClientRect();
                const overlayRect = signatureOverlay.getBoundingClientRect();
                
                const relativeX = overlayRect.left - canvasRect.left;
                const relativeY = overlayRect.top - canvasRect.top;
                
                signatureRelativePos.percentX = (relativeX / canvasRect.width) * 100;
                signatureRelativePos.percentY = (relativeY / canvasRect.height) * 100;
            }
        }
    });
    
    // Touch events for mobile
    signatureOverlay.addEventListener('touchstart', (e) => {
        isDragging = true;
        const touch = e.touches[0];
        startX = touch.clientX - signatureOverlay.offsetLeft;
        startY = touch.clientY - signatureOverlay.offsetTop;
        e.preventDefault();
    });

    document.addEventListener('touchmove', (e) => {
        if (!isDragging) return;
        
        e.preventDefault();
        const touch = e.touches[0];
        const newX = touch.clientX - startX;
        const newY = touch.clientY - startY;
        
        // Get PDF canvas boundaries
        const pdfCanvas = container.querySelector('#pdfCanvas');
        if (!pdfCanvas) return;
        
        const canvasRect = pdfCanvas.getBoundingClientRect();
        const containerRect = signatureOverlay.parentElement.getBoundingClientRect();
        
        const canvasOffsetX = canvasRect.left - containerRect.left;
        const canvasOffsetY = canvasRect.top - containerRect.top;
        
        const minX = canvasOffsetX;
        const minY = canvasOffsetY;
        const maxX = canvasOffsetX + canvasRect.width - signatureOverlay.offsetWidth;
        const maxY = canvasOffsetY + canvasRect.height - signatureOverlay.offsetHeight;
        
        // Constrain within canvas boundaries
        const constrainedX = Math.max(minX, Math.min(newX, maxX));
        const constrainedY = Math.max(minY, Math.min(newY, maxY));
        
        signatureOverlay.style.left = constrainedX + 'px';
        signatureOverlay.style.top = constrainedY + 'px';
        
        const relX = Math.round(constrainedX - canvasOffsetX);
        const relY = Math.round(constrainedY - canvasOffsetY);
        positionDisplay.textContent = `X: ${relX}, Y: ${relY}`;
    });

    document.addEventListener('touchend', () => {
        isDragging = false;
    });
}

async function finalizeApproval(eventId, pin, signatures) {
    try {
        console.log('Finalizing approval with signatures:', signatures);
        
        // Show loading indicator
        Swal.fire({
            title: 'Processing...',
            html: 'Embedding signatures into PDF documents...<br><small>This may take a moment for multiple documents</small>',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        const response = await fetch(`/adviser/event-requests/${eventId}/approve`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ 
                pin: pin,
                signatures: signatures
            })
        });

        const data = await response.json();
        console.log('Approval response:', data);

        if (data.success) {
            let message = `
                <p>All documents have been processed and the event has been approved.</p>
                <p><strong>Total Documents:</strong> ${signatures.length}</p>
            `;
            
            // Add note about PDF embedding status
            if (data.unsigned_count && data.unsigned_count > 0) {
                message += `
                    <div class="alert alert-warning mt-3">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong>Note:</strong> ${data.unsigned_count} document(s) could not be signed.
                        <br>Signatures were recorded in the system but not embedded in those PDFs.
                        <br><small>This may occur with certain PDF formats or corrupted files.</small>
                    </div>
                `;
            } else {
                message += `
                    <div class="alert alert-success mt-3">
                        <i class="fas fa-check-circle"></i> All signatures successfully embedded into PDF files using Python
                    </div>
                `;
            }
            
            Swal.fire({
                icon: 'success',
                title: 'Event Approved!',
                html: message,
                confirmButtonColor: '#28a745'
            });
            loadEventRequests();
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    } catch (error) {
        console.error('Error approving event:', error);
        Swal.fire('Error', 'Failed to approve event. Please try again.', 'error');
    }
}

async function rejectEvent(eventId) {
    const { value: reason } = await Swal.fire({
        title: 'Reject Event',
        input: 'textarea',
        inputLabel: 'Rejection Reason',
        inputPlaceholder: 'Enter reason for rejection...',
        showCancelButton: true,
        confirmButtonText: 'Reject',
        confirmButtonColor: '#dc3545',
        inputValidator: (value) => {
            if (!value) {
                return 'You must provide a reason for rejection';
            }
        }
    });

    if (reason) {
        try {
            const response = await fetch(`/adviser/event-requests/${eventId}/reject`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ 
                    rejection_reason: reason
                })
            });

            const data = await response.json();

            if (data.success) {
                Swal.fire('Rejected!', data.message, 'success');
                loadEventRequests();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        } catch (error) {
            console.error('Error rejecting event:', error);
            Swal.fire('Error', 'Failed to reject event', 'error');
        }
    }
}

// Initialize the adviser dashboard on page load
document.addEventListener('DOMContentLoaded', function() {
    // Get stored section or default to home
    const storedSection = localStorage.getItem('activeAdviserSection');
    const currentSection = storedSection || 'home';
    
    // Show the initial section
    showSection(currentSection);
    
    console.log('Adviser dashboard initialized with section:', currentSection);
});


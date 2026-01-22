<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ request()->url() }}" class="row g-3">
            <input type="hidden" name="section" value="reports">
            <div class="col-md-3">
                <label for="school_year" class="form-label">School Year</label>
                <select name="school_year" id="school_year" class="form-select">
                    @foreach($schoolYears as $year)
                        <option value="{{ $year }}" {{ $schoolYear == $year ? 'selected' : '' }}>
                            {{ $year }}-{{ $year + 1 }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="semester" class="form-label">Semester</label>
                <select name="semester" id="semester" class="form-select">
                    <option value="1" {{ $semester == '1' ? 'selected' : '' }}>1st Semester (Aug-Dec)</option>
                    <option value="2" {{ $semester == '2' ? 'selected' : '' }}>2nd Semester (Jan-May)</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter"></i> Apply Filters
                </button>
            </div>
            <div class="col-md-3 d-flex align-items-end justify-content-end">
                <div class="btn-group">
                    <a href="{{ route('analytics.export', ['format' => 'pdf', 'semester' => $semester, 'school_year' => $schoolYear]) }}" 
                       class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                    <a href="{{ route('analytics.export', ['format' => 'csv', 'semester' => $semester, 'school_year' => $schoolYear]) }}" 
                       class="btn btn-success">
                        <i class="fas fa-file-csv"></i> Export CSV
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Organizations</h5>
                <h2>{{ count($organizations) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Total Events</h5>
                <h2>{{ $eventPerformance->sum('total_events') }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Total Attendees</h5>
                <h2>{{ number_format($eventPerformance->sum('total_attendees')) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Avg Event Rating</h5>
                <h2>{{ $eventPerformance->count() > 0 ? number_format($eventPerformance->avg('avg_rating'), 2) : '0.00' }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Visual Analytics Section -->
<div class="row mb-4">
    <!-- Event Performance Chart -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-calendar-check"></i> Event Performance Comparison</h5>
            </div>
            <div class="card-body">
                <canvas id="eventPerformanceChart" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Financial Overview Chart -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-dollar-sign"></i> Financial Performance</h5>
            </div>
            <div class="card-body">
                <canvas id="financeOverviewChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- SDG Alignment Chart -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-globe"></i> SDG-Aligned Events Overview</h5>
            </div>
            <div class="card-body">
                <canvas id="sdgChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- SDG Breakdown Table -->
@if(count($sdgData) > 0)
<div class="card mb-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="fas fa-table"></i> SDG-Aligned Events Breakdown</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Organization</th>
                        <th>Total SDG Events</th>
                        @for($i = 1; $i <= 17; $i++)
                            <th class="text-center">SDG{{ $i }}</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @foreach($sdgData as $orgsId => $data)
                    <tr>
                        <td><strong>{{ $data['orgs_name'] }}</strong></td>
                        <td><span class="badge bg-primary">{{ $data['total_events'] }}</span></td>
                        @for($i = 1; $i <= 17; $i++)
                            <td class="text-center">
                                @if($data['sdgs'][$i] > 0)
                                    <span class="badge bg-success">{{ $data['sdgs'][$i] }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        @endfor
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<!-- Event Performance Table -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-trophy"></i> Event Performance Metrics</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered" id="eventPerformanceTable">
                <thead class="table-dark">
                    <tr>
                        <th>Rank</th>
                        <th>Organization</th>
                        <th class="text-center">Total Events</th>
                        <th class="text-center">Total Attendees</th>
                        <th class="text-center">Avg Attendees/Event</th>
                        <th class="text-center">Avg Rating</th>
                        <th class="text-center">Performance</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($eventPerformance as $index => $perf)
                    <tr>
                        <td>
                            @if($index == 0)
                                <i class="fas fa-trophy text-warning"></i> #1
                            @elseif($index == 1)
                                <i class="fas fa-medal text-secondary"></i> #2
                            @elseif($index == 2)
                                <i class="fas fa-medal" style="color: #CD7F32"></i> #3
                            @else
                                #{{ $index + 1 }}
                            @endif
                        </td>
                        <td><strong>{{ $perf->orgs_name }}</strong></td>
                        <td class="text-center">{{ $perf->total_events }}</td>
                        <td class="text-center">{{ number_format($perf->total_attendees) }}</td>
                        <td class="text-center">
                            {{ $perf->total_events > 0 ? number_format($perf->total_attendees / $perf->total_events, 1) : '0' }}
                        </td>
                        <td class="text-center">
                            <span class="badge {{ $perf->avg_rating >= 4 ? 'bg-success' : ($perf->avg_rating >= 3 ? 'bg-warning' : 'bg-danger') }}">
                                {{ number_format($perf->avg_rating, 2) }} / 5
                            </span>
                        </td>
                        <td class="text-center">
                            @php
                                $score = ($perf->total_events * 0.3) + ($perf->total_attendees * 0.01) + ($perf->avg_rating * 10);
                            @endphp
                            <div class="progress">
                                <div class="progress-bar {{ $score >= 50 ? 'bg-success' : ($score >= 25 ? 'bg-warning' : 'bg-danger') }}" 
                                     role="progressbar" 
                                     style="width: {{ min($score, 100) }}%">
                                    {{ number_format($score, 1) }}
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

<!-- Financial Reporting Efficiency -->
<div class="card mb-4">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0"><i class="fas fa-clock"></i> Financial Reporting Efficiency</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Organization</th>
                        <th class="text-center">Total Reports</th>
                        <th class="text-center">Submitted</th>
                        <th class="text-center">On-Time Submissions</th>
                        <th class="text-center">Efficiency Rate</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($financialEfficiency as $eff)
                    <tr>
                        <td><strong>{{ $eff->orgs_name }}</strong></td>
                        <td class="text-center">{{ $eff->total_reports }}</td>
                        <td class="text-center">{{ $eff->submitted_reports }}</td>
                        <td class="text-center">{{ $eff->on_time_reports }}</td>
                        <td class="text-center">
                            <span class="badge {{ $eff->efficiency_rate >= 80 ? 'bg-success' : ($eff->efficiency_rate >= 60 ? 'bg-warning' : 'bg-danger') }}">
                                {{ $eff->efficiency_rate }}%
                            </span>
                        </td>
                        <td class="text-center">
                            @if($eff->efficiency_rate >= 80)
                                <i class="fas fa-check-circle text-success"></i> Excellent
                            @elseif($eff->efficiency_rate >= 60)
                                <i class="fas fa-exclamation-triangle text-warning"></i> Good
                            @else
                                <i class="fas fa-times-circle text-danger"></i> Needs Improvement
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Finance Overview -->
<div class="card mb-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="fas fa-money-bill-wave"></i> Financial Overview</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Organization</th>
                        <th class="text-end">Total Income</th>
                        <th class="text-end">Total Expenses</th>
                        <th class="text-end">Net Profit/Loss</th>
                        <th class="text-center">Financial Health</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($financeOverview as $fin)
                    <tr>
                        <td><strong>{{ $fin->orgs_name }}</strong></td>
                        <td class="text-end">₱{{ number_format($fin->total_income, 2) }}</td>
                        <td class="text-end">₱{{ number_format($fin->total_expenses, 2) }}</td>
                        <td class="text-end {{ $fin->net_profit >= 0 ? 'text-success' : 'text-danger' }}">
                            <strong>₱{{ number_format($fin->net_profit, 2) }}</strong>
                        </td>
                        <td class="text-center">
                            @if($fin->net_profit >= 1000)
                                <span class="badge bg-success"><i class="fas fa-arrow-up"></i> Profitable</span>
                            @elseif($fin->net_profit >= 0)
                                <span class="badge bg-info"><i class="fas fa-minus"></i> Break-even</span>
                            @else
                                <span class="badge bg-danger"><i class="fas fa-arrow-down"></i> Loss</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Wait for section to be visible before initializing charts
        function initializeCharts() {
            // Event Performance Chart
            const eventCtx = document.getElementById('eventPerformanceChart');
            if (eventCtx && eventCtx.offsetParent !== null) {
        new Chart(eventCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($eventPerformance->pluck('orgs_name')->take(10)) !!},
                datasets: [
                    {
                        label: 'Total Events',
                        data: {!! json_encode($eventPerformance->pluck('total_events')->take(10)) !!},
                        backgroundColor: 'rgba(54, 162, 235, 0.7)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Avg Rating (x10)',
                        data: {!! json_encode($eventPerformance->pluck('avg_rating')->map(fn($r) => $r * 10)->take(10)) !!},
                        backgroundColor: 'rgba(255, 206, 86, 0.7)',
                        borderColor: 'rgba(255, 206, 86, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Top 10 Organizations by Event Output'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    // Finance Overview Chart
    const financeCtx = document.getElementById('financeOverviewChart');
    if (financeCtx && financeCtx.offsetParent !== null) {
        new Chart(financeCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: {!! json_encode($financeOverview->pluck('orgs_name')->take(10)) !!},
                datasets: [
                    {
                        label: 'Total Income',
                        data: {!! json_encode($financeOverview->pluck('total_income')->take(10)) !!},
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Total Expenses',
                        data: {!! json_encode($financeOverview->pluck('total_expenses')->take(10)) !!},
                        borderColor: 'rgba(255, 99, 132, 1)',
                        backgroundColor: 'rgba(255, 99, 132, 0.2)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Net Profit',
                        data: {!! json_encode($financeOverview->pluck('net_profit')->take(10)) !!},
                        borderColor: 'rgba(153, 102, 255, 1)',
                        backgroundColor: 'rgba(153, 102, 255, 0.2)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Top 10 Organizations Financial Trends'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    // SDG Alignment Chart
    const sdgCtx = document.getElementById('sdgChart');
    if (sdgCtx && sdgCtx.offsetParent !== null) {
        new Chart(sdgCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($sdgData)) !!}.map(key => {!! json_encode($sdgData) !!}[key].orgs_name),
                datasets: [{
                    label: 'Total SDG-Aligned Events',
                    data: {!! json_encode(array_values(array_map(fn($d) => $d['total_events'], $sdgData))) !!},
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(255, 159, 64, 0.7)',
                        'rgba(201, 203, 207, 0.7)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)',
                        'rgba(201, 203, 207, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Organizations with Most SDG-Aligned Events'
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
}

// Initialize charts when DOM is loaded
initializeCharts();

// Re-initialize charts when Reports section is shown
document.addEventListener('click', function(e) {
    if (e.target.closest('[data-section="reports"]')) {
        setTimeout(initializeCharts, 100);
    }
});
});
</script>
@endpush

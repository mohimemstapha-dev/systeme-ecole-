@extends('layouts.app')

@section('content')


<div class="container-fluid py-4">
    <h3 class="mb-1 fw-bold">Admin Dashboard</h3>
    <p class="text-muted">Welcome back, Mostapha! Here's the latest school activity.</p>

    <div class="row g-4 mt-2">
        <div class="col-md-3">
            <div class="card-stat">
                <div class="d-flex justify-content-between">
                    <div class="icon-box bg-primary-subtle"><i class="bi bi-people text-primary"></i></div>
                    <span class="badge bg-success-subtle text-success rounded-pill">+4%</span>
                </div>
                <p class="text-muted mt-3 mb-1">Total Students</p>
                <h3 class="fw-bold mb-0">{{ $students }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat">
                <div class="d-flex justify-content-between">
                    <div class="icon-box bg-purple-subtle"><i class="bi bi-person-badge text-purple"></i></div>
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill">Static</span>
                </div>
                <p class="text-muted mt-3 mb-1">Teachers</p>
                <h3 class="fw-bold mb-0">{{ $teachers }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat">
                <div class="d-flex justify-content-between">
                    <div class="icon-box bg-success-subtle"><i class="bi bi-cash text-success"></i></div>
                    <span class="badge bg-success-subtle text-success rounded-pill">+12%</span>
                </div>
                <p class="text-muted mt-3 mb-1">Monthly Revenue</p>
                <h3 class="fw-bold mb-0">{{ number_format($monthlyRevenue, 0) }} DH</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat">
                <div class="d-flex justify-content-between">
                    <div class="icon-box bg-danger-subtle"><i class="bi bi-calendar-x text-danger"></i></div>
                    <span class="badge bg-danger-subtle text-danger">-2 today</span>
                </div>
                <p class="text-muted mt-3 mb-1">Today's Absences</p>
                <h3 class="fw-bold mb-0">{{ $absences }}</h3>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-8">
            <div class="card-stat">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="fw-bold mb-0">Monthly Enrollment Trends</h5>
                        <small class="text-muted">New student registration growth</small>
                    </div>
                    <button class="btn btn-light-custom btn-sm px-3">Last 6 Months</button>
                </div>
                <div style="height: 300px;">
                    <canvas id="enrollmentChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-stat">
                <h5 class="fw-bold mb-4">Upcoming Events</h5>
                @foreach($upcomingEvents as $event)
                <div class="d-flex align-items-center mb-4">
                    <div class="event-date text-center me-3">
                        <div class="event-month">{{ \Carbon\Carbon::parse($event->event_date)->format('M') }}</div>
                        <div class="event-day">{{ \Carbon\Carbon::parse($event->event_date)->format('d') }}</div>
                    </div>
                    <div>
                        <div class="fw-bold" style="color: #2d3748;">{{ $event->title }}</div>
                        <small class="text-muted">
                            {{ $event->location }} • {{ \Carbon\Carbon::parse($event->event_date)->format('H:i') }}
                        </small>
                    </div>
                </div>
                @endforeach
                <a href="{{ route('events.index') }}" class="text-decoration-none fw-bold small text-primary">View All Events →</a>
            </div>
        </div>
    </div>
</div>


<script>
    window.chartLabels = @json($labels);
    window.chartData = @json($data);
</script>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('js/dashboard-charts.js') }}"></script>

@endsection

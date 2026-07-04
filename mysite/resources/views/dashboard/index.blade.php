@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-speedometer2 me-2"></i>Dashboard</h1>
</div>

<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card kpi-card books h-100">
            <div class="card-body">
                <div class="kpi-label">Total Books</div>
                <div class="kpi-value">{{ number_format($stats['totalBooks']) }}</div>
                <i class="bi bi-book stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card kpi-card members h-100">
            <div class="card-body">
                <div class="kpi-label">Active Members</div>
                <div class="kpi-value">{{ number_format($stats['activeMembers']) }}</div>
                <i class="bi bi-people stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card kpi-card borrowed h-100">
            <div class="card-body">
                <div class="kpi-label">Borrowed Today</div>
                <div class="kpi-value">{{ number_format($stats['borrowedToday']) }}</div>
                <i class="bi bi-arrow-left-right stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card kpi-card fines h-100">
            <div class="card-body">
                <div class="kpi-label">Outstanding Fines</div>
                <div class="kpi-value">Rs.{{ number_format($stats['outstandingFines'], 0) }}</div>
                <i class="bi bi-currency-rupee stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-lg-8 mb-3">
        <div class="card chart-card h-100">
            <div class="card-header">Monthly Borrowing Activity</div>
            <div class="chart-container">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-3">
        <div class="card chart-card h-100">
            <div class="card-header">Inventory Status</div>
            <div class="chart-container">
                <canvas id="inventoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-3">
        <div class="card chart-card h-100">
            <div class="card-header">Most Borrowed Books</div>
            <div class="chart-container">
                <canvas id="mostBorrowedChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-3">
        <div class="card h-100">
            <div class="card-header">Recent Activity</div>
            <ul class="list-group list-group-flush recent-activity-list">
                @forelse($recentBorrowings as $r)
                <li class="list-group-item d-flex justify-content-between">
                    <span><strong>{{ $r->member->full_name }}</strong> - {{ $r->book->title }}</span>
                    <span class="badge badge-{{ $r->status }}">{{ ucfirst($r->status) }}</span>
                </li>
                @empty
                <li class="list-group-item text-muted text-center">No recent activity</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
window.dashboardData = {
    monthly: @json($monthlyActivity),
    mostBorrowed: @json($mostBorrowed),
    inventory: @json($inventory)
};
</script>
<script src="{{ asset('assets/js/dashboard.js') }}"></script>
@endpush

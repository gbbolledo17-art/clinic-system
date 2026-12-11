@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card orange">
            <div>
                <div class="stat-value">{{ $students }}</div>
                <div class="stat-label">Students</div>
            </div>
            <i class="bi bi-people-fill stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card green">
            <div>
                <div class="stat-value">{{ $employees }}</div>
                <div class="stat-label">Employees</div>
            </div>
            <i class="bi bi-person-badge-fill stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card yellowgreen">
            <div>
                <div class="stat-value">{{ $records }}</div>
                <div class="stat-label">Medical Records</div>
            </div>
            <i class="bi bi-folder-fill stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card blue">
            <div>
                <div class="stat-value">{{ $todayVisits }}</div>
                <div class="stat-label">Today's Visits</div>
            </div>
            <i class="bi bi-clipboard2-pulse-fill stat-icon"></i>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary">
        <i class="bi bi-clock-history me-2"></i> Recent Logbook Entries
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Time</th>
                        <th>Patient</th>
                        <th>Reason</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($recentLogs as $log)
                    <tr>
                        <td><i class="bi bi-clock me-1 text-muted"></i> {{ \Carbon\Carbon::parse($log->visit_datetime)->format('h:i A') }}</td>
                        <td>{{ $log->patient->full_name ?? 'N/A' }}</td>
                        <td>{{ $log->reason_of_visit }}</td>
                        <td class="text-end">
                            <a href="{{ route('logbooks.index', ['type' => $log->patient->type ?? 'student']) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i> View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-4 text-muted">No recent visits.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
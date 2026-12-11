@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>System Reports</h2>
    <a href="{{ route('reports.print') }}" target="_blank" class="btn btn-secondary">🖨 Print Report</a>
</div>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card text-bg-primary"><div class="card-body">
            <h5>Total Students</h5><h2>{{ $totalStudents }}</h2>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success"><div class="card-body">
            <h5>Total Employees</h5><h2>{{ $totalEmployees }}</h2>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-warning"><div class="card-body">
            <h5>Total Visits</h5><h2>{{ $totalVisits }}</h2>
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-info"><div class="card-body">
            <h5>Visits This Month</h5><h2>{{ $visitsThisMonth }}</h2>
        </div></div>
    </div>
</div>
@endsection
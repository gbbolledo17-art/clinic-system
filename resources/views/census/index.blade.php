@extends('layouts.app')

@section('title', 'Daily Medical Census')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Medical Census</h2>
    <div>
        <a href="{{ route('census.export', request()->query()) }}" class="btn btn-success me-2">
            <i class="bi bi-download"></i> Download CSV
        </a>
        <a href="{{ route('census.print', request()->query()) }}" target="_blank" class="btn btn-secondary">
            <i class="bi bi-printer"></i> Print Census
        </a>
    </div>
</div>

<form method="GET" class="card p-3 mb-3 shadow-sm">
    <div class="row g-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label">Show</label>
            <select name="mode" class="form-select" onchange="this.form.submit()">
                <option value="day"   @selected($mode === 'day')>By Day</option>
                <option value="month" @selected($mode === 'month')>By Month</option>
                <option value="all"   @selected($mode === 'all')>All Records</option>
            </select>
        </div>

        @if($mode === 'day')
            <div class="col-md-3">
                <label class="form-label">Date</label>
                <input type="date" name="date" value="{{ $date }}" class="form-control">
            </div>
        @endif

        @if($mode === 'month')
            <div class="col-md-3">
                <label class="form-label">Month</label>
                <input type="month" name="month" value="{{ $month }}" class="form-control">
            </div>
        @endif

        <div class="col-md-3">
            <label class="form-label">Patient Type</label>
            <select name="type" class="form-select">
                <option value="all"      @selected($type === 'all')>All</option>
                <option value="student"  @selected($type === 'student')>Student</option>
                <option value="employee" @selected($type === 'employee')>Employee</option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </div>
</form>

<div class="table-responsive bg-white rounded shadow-sm">
    <table class="table table-bordered mb-0">
        <thead class="table-light">
            <tr>
                <th>Date</th>
                <th>Name</th>
                <th>Department/Program</th>
                <th>Age</th>
                <th>Sex</th>
                <th>Complaints</th>
                <th>Assessment</th>
                <th>Diagnosis/Treatment</th>
            </tr>
        </thead>
        <tbody>
        @forelse($census as $record)
            <tr>
                <td>{{ \Carbon\Carbon::parse($record->visit_date)->format('m/d/Y') }}</td>
                <td>{{ $record->patient->full_name ?? 'N/A' }}</td>
                <td>
                    @php
                        $p = $record->patient;
                        $dept = $p->department ?? null;
                        $prog = $p->program ?? null;
                    @endphp
                    {{ $dept ?: ($prog ?: 'N/A') }}
                    {{ $dept && $prog ? ' - ' . $prog : '' }}
                </td>
                <td>{{ $record->patient->birthdate ? \Carbon\Carbon::parse($record->patient->birthdate)->age : 'N/A' }}</td>
                <td>{{ ucfirst($record->patient->sex ?? $record->patient->gender ?? 'N/A') }}</td>
                <td>{{ $record->complaint ?? 'N/A' }}</td>
                <td>{{ $record->diagnosis ?? 'N/A' }}</td>
                <td>{{ $record->treatment ?? 'N/A' }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center py-4">No medical records match the filter.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
@extends('layouts.app')

@section('title', ucfirst($type) . ' Logbook')

@section('content')

<div class="page-header">
    <h2 class="page-title">{{ ucfirst($type) }} Logbook</h2>
    <div>
        {{-- NEW: Download CSV Button --}}
        <a href="{{ route('logbooks.export', ['type' => $type, 'search' => $search]) }}"
           class="btn btn-outline-success me-2">
            <i class="bi bi-download"></i> Download CSV
        </a>

        <a href="{{ route('logbooks.print-options', ['type' => $type, 'search' => $search]) }}"
           class="btn btn-outline-secondary me-2">
            <i class="bi bi-printer"></i> Print
        </a>
        
        <a href="{{ route('logbooks.create', ['type' => $type]) }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> New Log Entry
        </a>
    </div>
</div>

<form class="search-bar">
    <div class="row g-2 align-items-center">
        <input type="hidden" name="type" value="{{ $type }}">
        <div class="col-md-6">
            <input type="text" name="search" value="{{ $search }}" class="form-control"
                   placeholder="🔍 Search name, ID, or reason of visit...">
        </div>
        <div class="col-auto">
            <button class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
        </div>
    </div>
</form>

<div class="table-responsive">
    <table class="table">
        <thead class="table-light">
            <tr>
                <th>Date &amp; Time</th>
                <th>{{ $type === 'student' ? 'Student ID' : 'Access ID' }}</th>
                <th>Name</th>
                <th>{{ $type === 'student' ? 'Program' : 'Work Status' }}</th>
                <th>Year</th>
                <th>Sex</th>
                <th>Address</th>
                <th>Reason of Visit</th>
            </tr>
        </thead>
        <tbody>
        @forelse($logbooks as $log)
            <tr>
                <td>
                    <i class="bi bi-clock me-1 text-muted"></i>
                    {{ \Carbon\Carbon::parse($log->visit_datetime)->format('M d, Y h:i A') }}
                </td>
                <td><span class="badge-soft-green">{{ $log->student_id_access }}</span></td>
                <td><strong>{{ $log->patient->full_name ?? 'N/A' }}</strong></td>
                <td>
                    @if($type === 'student')
                        {{ $log->patient->program ?? $log->program_work_status ?? '—' }}
                    @else
                        {{ $log->patient->work_status ?? $log->program_work_status ?? '—' }}
                    @endif
                </td>
                <td>{{ $log->year ?? '—' }}</td>
                <td>{{ ucfirst($log->sex) }}</td>
                <td>{{ Str::limit($log->address, 30) }}</td>
                <td>{{ $log->reason_of_visit }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center py-5 text-muted">
                    <i class="bi bi-inbox" style="font-size: 2.5rem; opacity: 0.4;"></i>
                    <p class="mt-2 mb-0">No logbook entries found.</p>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $logbooks->links() }}</div>

@endsection
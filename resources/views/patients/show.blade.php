@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Patient File: {{ $patient->full_name }}</h2>
    <div>
        <a href="{{ route('patients.edit', $patient) }}" class="btn btn-warning">
            <i class="bi bi-pencil-square"></i> Edit Patient
        </a>

        {{-- NEW: Print Full Profile Button --}}
        <a href="{{ route('patients.print-profile', $patient) }}" class="btn btn-secondary" target="_blank">
            <i class="bi bi-printer"></i> Print Profile
        </a>

        <a href="{{ route('records.blank', $patient) }}" class="btn btn-secondary" target="_blank">
            <i class="bi bi-file-earmark-medical"></i> Blank Form
        </a>
        <a href="{{ route('records.create', $patient) }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> New Medical Record
        </a>
    </div>
</div>

{{-- Success message --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Patient info card --}}
<div class="card mb-4">
    <div class="card-body row g-3">
        <div class="col-md-4">
            <strong>ID:</strong> {{ $patient->unique_id ?? '—' }}
        </div>
        <div class="col-md-4">
            <strong>Type:</strong> {{ ucfirst($patient->type) }}
        </div>
        <div class="col-md-4">
            <strong>Sex/Gender:</strong>
            {{ ucfirst($patient->sex ?? $patient->gender ?? '—') }}
        </div>

        <div class="col-md-4">
            <strong>Birthdate:</strong>
            {{ $patient->birthdate
                ? \Carbon\Carbon::parse($patient->birthdate)->format('M d, Y')
                : '—' }}
        </div>
        <div class="col-md-4">
            <strong>Contact:</strong> {{ $patient->contact_number ?? '—' }}
        </div>
        <div class="col-md-4">
            <strong>Email:</strong> {{ $patient->email ?? '—' }}
        </div>

        <div class="col-md-4">
            <strong>Address:</strong> {{ $patient->address ?? '—' }}
        </div>

        {{-- Course/Program or Department --}}
        <div class="col-md-4">
            <strong>{{ $patient->type === 'student' ? 'Program' : 'Department' }}:</strong>
            @if($patient->type === 'student')
                {{ $patient->program ?? $patient->course ?? '—' }}
            @else
                {{ $patient->department ?? '—' }}
            @endif
        </div>

        {{-- Year or Position --}}
        <div class="col-md-4">
            <strong>{{ $patient->type === 'student' ? 'Year Level' : 'Position' }}:</strong>
            @if($patient->type === 'student')
                {{ $patient->year ?? $patient->year_level ?? '—' }}
            @else
                {{ $patient->position ?? '—' }}
            @endif
        </div>

        {{-- Employee-only: Work Status --}}
        @if($patient->type === 'employee')
            <div class="col-md-4">
                <strong>Work Status:</strong> {{ $patient->work_status ?? '—' }}
            </div>
        @endif
    </div>
</div>

<h4>Medical Records (Logbook)</h4>
<div class="table-responsive">
    <table class="table table-striped bg-white">
        <thead>
            <tr>
                <th>Date</th>
                <th>Complaint</th>
                <th>Diagnosis</th>
                <th>Treatment</th>
                <th class="text-center" style="width: 200px;">Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($patient->medicalRecords as $r)
            <tr>
                <td>
                    {{ $r->visit_date
                        ? \Carbon\Carbon::parse($r->visit_date)->format('M d, Y')
                        : '—' }}
                </td>
                <td>{{ $r->complaint ?? '—' }}</td>
                <td>{{ $r->diagnosis ?? '—' }}</td>
                <td>{{ $r->treatment ?? '—' }}</td>
                <td class="text-center">
                    <a href="{{ route('records.show', $r) }}" class="btn btn-sm btn-info" title="View">
                        <i class="bi bi-eye"></i> View
                    </a>
                    <a href="{{ route('records.edit', $r) }}" class="btn btn-sm btn-warning" title="Edit">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <a href="{{ route('records.print', $r) }}" class="btn btn-sm btn-secondary" target="_blank" title="Print">
                        <i class="bi bi-printer"></i> Print
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center py-4 text-muted">
                    <i class="bi bi-inbox" style="font-size: 2rem; opacity: 0.4;"></i>
                    <p class="mt-2 mb-0">No medical records yet.</p>
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
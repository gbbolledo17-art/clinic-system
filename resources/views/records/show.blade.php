@extends('layouts.app')

@section('title', 'Medical Record — ' . $record->patient->full_name)

@section('content')

{{-- ============ PAGE HEADER ============ --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="mb-0">
            <i class="bi bi-file-medical text-success"></i>
            Medical Record
        </h2>
        <small class="text-muted">
            {{ $record->patient->full_name }}
            <span class="mx-1">•</span>
            {{ \Carbon\Carbon::parse($record->visit_date)->format('F d, Y') }}
        </small>
    </div>
    <div>
        <a href="{{ route('records.print', $record) }}"
           target="_blank"
           class="btn btn-secondary">
            <i class="bi bi-printer"></i> Print
        </a>
        <a href="{{ route('records.edit', $record) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="{{ route('patients.show', $record->patient_id) }}" class="btn btn-primary">
            <i class="bi bi-arrow-left"></i> Back to File
        </a>
    </div>
</div>

{{-- ============ PATIENT SUMMARY CARD ============ --}}
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <h6 class="text-uppercase text-success fw-bold mb-3">
            <i class="bi bi-person-badge"></i> Patient Information
        </h6>
        <div class="row g-3">
            <div class="col-md-4">
                <small class="text-muted d-block">Full Name</small>
                <strong>{{ $record->patient->full_name }}</strong>
            </div>
            <div class="col-md-2">
                <small class="text-muted d-block">Age</small>
                <strong>
                    {{ $record->patient->birthdate
                        ? \Carbon\Carbon::parse($record->patient->birthdate)->age
                        : '—' }}
                </strong>
            </div>
            <div class="col-md-2">
                <small class="text-muted d-block">Sex</small>
                <strong>{{ ucfirst($record->patient->sex ?? '—') }}</strong>
            </div>
            <div class="col-md-4">
                <small class="text-muted d-block">ID / Access No.</small>
                <strong>{{ $record->patient->unique_id ?? '—' }}</strong>
            </div>
        </div>
    </div>
</div>

{{-- ============ VISIT DETAILS CARD ============ --}}
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <h6 class="text-uppercase text-success fw-bold mb-3">
            <i class="bi bi-calendar-check"></i> Visit Details
        </h6>
        <div class="row g-3">
            <div class="col-md-4">
                <small class="text-muted d-block">Visit Date</small>
                <strong>{{ \Carbon\Carbon::parse($record->visit_date)->format('F d, Y') }}</strong>
            </div>
            <div class="col-md-4">
                <small class="text-muted d-block">Attending Staff</small>
                <strong>{{ $record->attending_staff ?? '—' }}</strong>
            </div>
            <div class="col-md-4">
                <small class="text-muted d-block">Complaint</small>
                <strong>{{ $record->complaint ?? '—' }}</strong>
            </div>
        </div>
    </div>
</div>

{{-- ============ VITAL SIGNS CARD ============ --}}
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <h6 class="text-uppercase text-success fw-bold mb-3">
            <i class="bi bi-heart-pulse"></i> Vital Signs
        </h6>
        <div class="row g-3 text-center">
            <div class="col-6 col-md-2">
                <div class="border rounded p-2">
                    <small class="text-muted d-block">BP</small>
                    <strong>{{ $record->blood_pressure ?? '—' }}</strong>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="border rounded p-2">
                    <small class="text-muted d-block">Temp</small>
                    <strong>{{ $record->temperature ?? '—' }}</strong>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="border rounded p-2">
                    <small class="text-muted d-block">Pulse</small>
                    <strong>{{ $record->pulse_rate ?? '—' }}</strong>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="border rounded p-2">
                    <small class="text-muted d-block">RR</small>
                    <strong>{{ $record->respiratory_rate ?? '—' }}</strong>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="border rounded p-2">
                    <small class="text-muted d-block">Height</small>
                    <strong>{{ $record->height ?? '—' }}</strong>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <div class="border rounded p-2">
                    <small class="text-muted d-block">Weight</small>
                    <strong>{{ $record->weight ?? '—' }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ============ CLINICAL NOTES CARD ============ --}}
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <h6 class="text-uppercase text-success fw-bold mb-3">
            <i class="bi bi-clipboard2-pulse"></i> Clinical Notes
        </h6>

        <div class="mb-3">
            <small class="text-muted d-block mb-1">Diagnosis</small>
            <p class="mb-0">{{ $record->diagnosis ?: '—' }}</p>
        </div>

        <div class="mb-3">
            <small class="text-muted d-block mb-1">Treatment</small>
            <p class="mb-0">{{ $record->treatment ?: '—' }}</p>
        </div>

        <div>
            <small class="text-muted d-block mb-1">Notes</small>
            <p class="mb-0">{{ $record->notes ?: '—' }}</p>
        </div>
    </div>
</div>

{{-- ============ DANGER ZONE ============ --}}
<div class="card border-danger shadow-sm">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <strong class="text-danger">
                <i class="bi bi-exclamation-triangle"></i> Delete this record?
            </strong>
            <div><small class="text-muted">This action cannot be undone.</small></div>
        </div>
        <form method="POST"
              action="{{ route('records.destroy', $record) }}"
              onsubmit="return confirm('Are you sure you want to permanently delete this medical record?');">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline-danger">
                <i class="bi bi-trash"></i> Delete
            </button>
        </form>
    </div>
</div>

@endsection
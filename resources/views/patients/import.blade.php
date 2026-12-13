@extends('layouts.app')

@section('title', 'Bulk Import ' . ucfirst($type) . 's')

@section('content')

<div class="page-header">
    <h2 class="page-title">Bulk Import {{ ucfirst($type) }}s</h2>
    <a href="{{ route('patients.manage', ['type' => $type]) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-lg-9 mx-auto">

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-header bg-primary">
                <i class="bi bi-info-circle me-2"></i> How to Import {{ ucfirst($type) }}s
            </div>
            <div class="card-body">
                <ol class="mb-3 ps-3">
                    <li>Click <strong>"Download CSV Template"</strong> below.</li>
                    <li>Open it in Excel or Google Sheets.</li>
                    <li>Fill in your data — <strong>do not change the column headers</strong>.</li>
                    <li>Save as <strong>CSV (Comma delimited)</strong> format.</li>
                    <li>Upload it using the form below.</li>
                </ol>
                <div class="alert alert-info mb-0">
                    <small>
                        <strong>Required columns:</strong>
                        <code>unique_id</code>, <code>first_name</code>, <code>last_name</code>.
                        Duplicate <code>unique_id</code> values are automatically skipped.
                    </small>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body text-center py-4">
                <h5 class="mb-3">Step 1 — Get the CSV Template</h5>
                <a href="{{ route('patients.template', ['type' => $type]) }}" class="btn btn-warning btn-lg">
                    <i class="bi bi-download me-2"></i>
                    Download {{ ucfirst($type) }} CSV Template
                </a>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary">
                <i class="bi bi-cloud-upload me-2"></i> Step 2 — Upload Your CSV
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('patients.import') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="type" value="{{ $type }}">

                    <div class="mb-3">
                        <label class="form-label fw-bold">Select CSV File</label>
                        <input type="file"
                               name="file"
                               class="form-control form-control-lg @error('file') is-invalid @enderror"
                               accept=".csv,.txt"
                               required>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Max file size: 5MB. Accepted: .csv, .txt</small>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('patients.manage', ['type' => $type]) }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-upload me-1"></i> Import {{ ucfirst($type) }}s
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="bi bi-table me-1"></i> Expected CSV Format — {{ ucfirst($type) }}</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0">
                        <thead class="table-light">
                            @if($type === 'student')
                                <tr>
                                    <th>unique_id</th><th>first_name</th><th>middle_name</th><th>last_name</th>
                                    <th>birthdate</th><th>sex</th><th>contact_number</th><th>email</th>
                                    <th>address</th><th>program</th><th>year</th>
                                </tr>
                            @else
                                <tr>
                                    <th>unique_id</th><th>first_name</th><th>middle_name</th><th>last_name</th>
                                    <th>birthdate</th><th>sex</th><th>contact_number</th><th>email</th>
                                    <th>address</th><th>work_status</th><th>department</th><th>position</th>
                                </tr>
                            @endif
                        </thead>
                        <tbody>
                            @if($type === 'student')
                                <tr class="text-muted small">
                                    <td>2024-0001</td><td>Juan</td><td>Dela</td><td>Cruz</td>
                                    <td>2003-05-15</td><td>Male</td><td>09171234567</td>
                                    <td>juan@nwssu.edu.ph</td><td>Catarman</td><td>BSIT</td><td>3rd Year</td>
                                </tr>
                            @else
                                <tr class="text-muted small">
                                    <td>EMP-0001</td><td>Pedro</td><td>Lopez</td><td>Garcia</td>
                                    <td>1985-03-10</td><td>Male</td><td>09191234567</td>
                                    <td>pedro@nwssu.edu.ph</td><td>Catarman</td><td>Regular</td>
                                    <td>Registrar</td><td>Clerk III</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
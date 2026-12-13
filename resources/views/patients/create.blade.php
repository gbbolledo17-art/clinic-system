@extends('layouts.app')

@section('title', 'Add ' . ucfirst($type))

@section('content')

<div class="page-header">
    <h2 class="page-title">Add New {{ ucfirst($type) }}</h2>
    <a href="{{ route('patients.manage', ['type' => $type]) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('patients.store') }}">
            @csrf
            <input type="hidden" name="type" value="{{ $type }}">

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Student ID / Access ID <span class="text-danger">*</span></label>
                    <input type="text" name="unique_id" value="{{ old('unique_id') }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Middle Name</label>
                    <input type="text" name="middle_name" value="{{ old('middle_name') }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Last Name <span class="text-danger">*</span></label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Birthdate</label>
                    <input type="date" name="birthdate" value="{{ old('birthdate') }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Sex</label>
                    <select name="sex" class="form-select">
                        <option value="">-- Select --</option>
                        <option value="Male"   {{ old('sex') == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('sex') == 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="contact_number" value="{{ old('contact_number') }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" value="{{ old('address') }}" class="form-control">
                </div>

                @if($type === 'student')
                    {{-- ================= PROGRAM (searchable dropdown) ================= --}}
                    <div class="col-md-6">
                        <label class="form-label">Program</label>
                        <select name="program" id="program" class="form-select">
                            <option value="">-- Select Program --</option>
                            @php
                                $programs = [
                                    'BSIT',
                                    'BSCRIM',
                                    'BEED',
                                    'BTLED-HE',
                                    'BTLED-ICT',
                                    'BSA',
                                    'BSF',
                                    'BAT',
                                    'BSABE',
                                ];
                            @endphp
                            @foreach($programs as $prog)
                                <option value="{{ $prog }}" {{ old('program') == $prog ? 'selected' : '' }}>
                                    {{ $prog }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- ================= YEAR (dropdown) ================= --}}
                    <div class="col-md-6">
                        <label class="form-label">Year</label>
                        <select name="year" class="form-select">
                            <option value="">-- Select Year --</option>
                            @foreach(['1st', '2nd', '3rd', '4th'] as $yr)
                                <option value="{{ $yr }}" {{ old('year') == $yr ? 'selected' : '' }}>
                                    {{ $yr }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    {{-- ================= WORK STATUS (searchable dropdown) ================= --}}
                    <div class="col-md-4">
                        <label class="form-label">Work Status</label>
                        <select name="work_status" id="work_status" class="form-select">
                            <option value="">-- Select Work Status --</option>
                            @php
                                $workStatuses = ['JO', 'COS', 'Permanent', 'Part-Time'];
                            @endphp
                            @foreach($workStatuses as $ws)
                                <option value="{{ $ws }}" {{ old('work_status') == $ws ? 'selected' : '' }}>
                                    {{ $ws }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- ================= DEPARTMENT (searchable dropdown) ================= --}}
                    <div class="col-md-4">
                        <label class="form-label">Department</label>
                        <select name="department" id="department" class="form-select">
                            <option value="">-- Select Department --</option>
                            @php
                                $departments = ['Education', 'Admin', 'Faculty'];
                            @endphp
                            @foreach($departments as $dept)
                                <option value="{{ $dept }}" {{ old('department') == $dept ? 'selected' : '' }}>
                                    {{ $dept }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- ================= POSITION (free text) ================= --}}
                    <div class="col-md-4">
                        <label class="form-label">Position</label>
                        <input type="text" name="position" value="{{ old('position') }}" class="form-control">
                    </div>
                @endif
            </div>

            <hr class="my-4">
            <button class="btn btn-success"><i class="bi bi-save me-1"></i> Save {{ ucfirst($type) }}</button>
            <a href="{{ route('patients.manage', ['type' => $type]) }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        // Student: searchable program
        $('#program').select2({
            theme: 'bootstrap-5',
            placeholder: '-- Search or select program --',
            allowClear: true,
            width: '100%'
        });

        // Employee: searchable work status
        $('#work_status').select2({
            theme: 'bootstrap-5',
            placeholder: '-- Select work status --',
            allowClear: true,
            width: '100%'
        });

        // Employee: searchable department
        $('#department').select2({
            theme: 'bootstrap-5',
            placeholder: '-- Select department --',
            allowClear: true,
            width: '100%'
        });
    });
</script>
@endpush    
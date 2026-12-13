@extends('layouts.app')

@section('content')
<h2>Edit {{ ucfirst($patient->type) }}</h2>

{{-- Show validation errors --}}
@if($errors->any())
    <div class="alert alert-danger">
        <strong>Please fix the following:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('patients.update', $patient) }}" class="bg-white p-4 rounded shadow-sm">
    @csrf
    @method('PUT')

    <div class="row g-3">
        {{-- Common fields --}}
        <div class="col-md-4">
            <label class="form-label">ID</label>
            <input type="text" name="unique_id" value="{{ old('unique_id', $patient->unique_id) }}" class="form-control" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">First Name</label>
            <input type="text" name="first_name" value="{{ old('first_name', $patient->first_name) }}" class="form-control" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">Middle Name</label>
            <input type="text" name="middle_name" value="{{ old('middle_name', $patient->middle_name) }}" class="form-control">
        </div>

        <div class="col-md-4">
            <label class="form-label">Last Name</label>
            <input type="text" name="last_name" value="{{ old('last_name', $patient->last_name) }}" class="form-control" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">Birthdate</label>
            <input type="date" name="birthdate" value="{{ old('birthdate', $patient->birthdate) }}" class="form-control">
        </div>

        {{-- IMPORTANT: name must be "sex" (controller expects sex) --}}
        <div class="col-md-4">
            <label class="form-label">Sex</label>
            <select name="sex" class="form-select">
                <option value="">--</option>
                <option value="Male"   @selected(old('sex', $patient->sex) === 'Male')>Male</option>
                <option value="Female" @selected(old('sex', $patient->sex) === 'Female')>Female</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Contact</label>
            <input type="text" name="contact_number" value="{{ old('contact_number', $patient->contact_number) }}" class="form-control">
        </div>

        <div class="col-md-4">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $patient->email) }}" class="form-control">
        </div>

        <div class="col-md-4">
            <label class="form-label">Address</label>
            <input type="text" name="address" value="{{ old('address', $patient->address) }}" class="form-control">
        </div>

        {{-- ============ STUDENT-ONLY FIELDS ============ --}}
        @if($patient->type === 'student')
            <div class="col-md-4">
                <label class="form-label">Program</label>
                <select name="program" class="form-select">
                    <option value="">-- Select Program --</option>
                    @foreach(['BSIT','BSCRIM','BEED','BTLED-HE','BTLED-ICT','BSA','BSF','BAT','BSABE'] as $prog)
                        <option value="{{ $prog }}" @selected(old('program', $patient->program) === $prog)>{{ $prog }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Year Level</label>
                <select name="year" class="form-select">
                    <option value="">-- Select Year --</option>
                    @foreach(['1st','2nd','3rd','4th'] as $yr)
                        <option value="{{ $yr }}" @selected(old('year', $patient->year) === $yr)>{{ $yr }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        {{-- ============ EMPLOYEE-ONLY FIELDS ============ --}}
        @if($patient->type === 'employee')
            <div class="col-md-4">
                <label class="form-label">Work Status</label>
                <select name="work_status" class="form-select">
                    <option value="">-- Select --</option>
                    @foreach(['JO','COS','Permanent','Part-Time'] as $ws)
                        <option value="{{ $ws }}" @selected(old('work_status', $patient->work_status) === $ws)>{{ $ws }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Department</label>
                <select name="department" class="form-select">
                    <option value="">-- Select --</option>
                    @foreach(['Education','Admin','Faculty'] as $dept)
                        <option value="{{ $dept }}" @selected(old('department', $patient->department) === $dept)>{{ $dept }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Position</label>
                <input type="text" name="position" value="{{ old('position', $patient->position) }}" class="form-control">
            </div>
        @endif
    </div>

    <div class="mt-3">
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('patients.manage', ['type' => $patient->type]) }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
@endsection
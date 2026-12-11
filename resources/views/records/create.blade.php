@extends('layouts.app')

@section('content')
<h2>New Medical Record — {{ $patient->full_name }}</h2>
<form method="POST" action="{{ route('records.store', $patient) }}" class="bg-white p-4 rounded shadow-sm">
    @csrf
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Visit Date</label>
            <input type="date" name="visit_date" value="{{ date('Y-m-d') }}" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Attending Staff</label>
            <input type="text" name="attending_staff" class="form-control"></div>

        <div class="col-md-12"><label class="form-label">Chief Complaint</label>
            <input type="text" name="complaint" class="form-control"></div>

        <div class="col-md-2"><label class="form-label">Blood Pressure</label>
            <input type="text" name="blood_pressure" class="form-control" placeholder="120/80"></div>
        <div class="col-md-2"><label class="form-label">Temperature</label>
            <input type="text" name="temperature" class="form-control" placeholder="36.5°C"></div>
        <div class="col-md-2"><label class="form-label">Pulse Rate</label>
            <input type="text" name="pulse_rate" class="form-control"></div>
        <div class="col-md-2"><label class="form-label">Resp. Rate</label>
            <input type="text" name="respiratory_rate" class="form-control"></div>
        <div class="col-md-2"><label class="form-label">Height</label>
            <input type="text" name="height" class="form-control"></div>
        <div class="col-md-2"><label class="form-label">Weight</label>
            <input type="text" name="weight" class="form-control"></div>
        <div class="col-md-2"><label class="form-label">O2 Saturation</label>
            <input type="text" name="O2Saturation" class="form-control"></div>

        <div class="col-md-12"><label class="form-label">Diagnosis</label>
            <textarea name="diagnosis" class="form-control" rows="2"></textarea></div>
        <div class="col-md-12"><label class="form-label">Treatment / Prescription</label>
            <textarea name="treatment" class="form-control" rows="3"></textarea></div>
        <div class="col-md-12"><label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="2"></textarea></div>
    </div>

    <button class="btn btn-primary mt-3">💾 Save & Encode to File</button>
    <a href="{{ route('patients.show', $patient) }}" class="btn btn-secondary mt-3">Cancel</a>
</form>
@endsection
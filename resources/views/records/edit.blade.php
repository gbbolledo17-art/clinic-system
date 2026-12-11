@extends('layouts.app')

@section('content')
<h2>Edit Medical Record</h2>
<form method="POST" action="{{ route('records.update', $record) }}" class="bg-white p-4 rounded shadow-sm">
    @csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Visit Date</label>
            <input type="date" name="visit_date" value="{{ $record->visit_date }}" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Attending Staff</label>
            <input type="text" name="attending_staff" value="{{ $record->attending_staff }}" class="form-control"></div>
        <div class="col-md-12"><label class="form-label">Complaint</label>
            <input type="text" name="complaint" value="{{ $record->complaint }}" class="form-control"></div>
        <div class="col-md-2"><label class="form-label">BP</label>
            <input type="text" name="blood_pressure" value="{{ $record->blood_pressure }}" class="form-control"></div>
        <div class="col-md-2"><label class="form-label">Temp</label>
            <input type="text" name="temperature" value="{{ $record->temperature }}" class="form-control"></div>
        <div class="col-md-2"><label class="form-label">Pulse</label>
            <input type="text" name="pulse_rate" value="{{ $record->pulse_rate }}" class="form-control"></div>
        <div class="col-md-2"><label class="form-label">RR</label>
            <input type="text" name="respiratory_rate" value="{{ $record->respiratory_rate }}" class="form-control"></div>
        <div class="col-md-2"><label class="form-label">Height</label>
            <input type="text" name="height" value="{{ $record->height }}" class="form-control"></div>
        <div class="col-md-2"><label class="form-label">Weight</label>
            <input type="text" name="weight" value="{{ $record->weight }}" class="form-control"></div>
        <div class="col-md-12"><label class="form-label">Diagnosis</label>
            <textarea name="diagnosis" class="form-control" rows="2">{{ $record->diagnosis }}</textarea></div>
        <div class="col-md-12"><label class="form-label">Treatment</label>
            <textarea name="treatment" class="form-control" rows="3">{{ $record->treatment }}</textarea></div>
        <div class="col-md-12"><label class="form-label">Notes</label>
            <textarea name="notes" class="form-control" rows="2">{{ $record->notes }}</textarea></div>
    </div>
    <button class="btn btn-primary mt-3">Update</button>
</form>
@endsection
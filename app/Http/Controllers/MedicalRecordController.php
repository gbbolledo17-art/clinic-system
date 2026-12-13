<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function create(Patient $patient)
    {
        return view('records.create', compact('patient'));
    }

    public function store(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'visit_date' => 'required|date',
            'complaint' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'treatment' => 'nullable|string',
            'blood_pressure' => 'nullable|string',
            'temperature' => 'nullable|string',
            'pulse_rate' => 'nullable|string',
            'respiratory_rate' => 'nullable|string',
            'height' => 'nullable|string',
            'weight' => 'nullable|string',
            'notes' => 'nullable|string',
            'attending_staff' => 'nullable|string',
        ]);

        $validated['patient_id'] = $patient->id;
        $record = MedicalRecord::create($validated);

        return redirect()->route('records.print', $record)
            ->with('success', 'Medical form saved to patient file.');
    }

    public function show(MedicalRecord $record)
    {
        $record->load('patient');
        return view('records.show', compact('record'));
    }

    public function edit(MedicalRecord $record)
    {
        $record->load('patient');
        return view('records.edit', compact('record'));
    }

    public function update(Request $request, MedicalRecord $record)
    {
        $validated = $request->validate([
            'visit_date' => 'required|date',
            'complaint' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'treatment' => 'nullable|string',
            'blood_pressure' => 'nullable|string',
            'temperature' => 'nullable|string',
            'pulse_rate' => 'nullable|string',
            'respiratory_rate' => 'nullable|string',
            'height' => 'nullable|string',
            'weight' => 'nullable|string',
            'notes' => 'nullable|string',
            'attending_staff' => 'nullable|string',
        ]);

        $record->update($validated);

        return redirect()->route('patients.show', $record->patient_id)
            ->with('success', 'Record updated.');
    }

    public function destroy(MedicalRecord $record)
    {
        $patientId = $record->patient_id;
        $record->delete();
        return redirect()->route('patients.show', $patientId)
            ->with('success', 'Record deleted.');
    }

    // Printable form
    public function print(MedicalRecord $record)
    {
        $record->load('patient');
        return view('records.print', compact('record'));
    }

    // Blank medical form (to be filled and printed)
    public function blankForm(Patient $patient)
    {
        return view('records.blank', compact('patient'));
    }
}
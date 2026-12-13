<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Carbon\Carbon;

class PatientController extends Controller
{
    /**
     * Medical Records list — clinical view (View / Encode / Blank).
     * Used by the sidebar's Medical Records → Student/Employee Records.
     */
    public function index(Request $request)
    {
        $type = $request->get('type', 'student');
        $search = $request->get('search');

        $patients = Patient::where('type', $type)
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('unique_id', 'like', "%{$search}%");
                });
            })
            ->orderBy('last_name')
            ->paginate(10);

        return view('patients.index', compact('patients', 'type', 'search'));
    }

    /**
     * Management list — admin view (Add / Bulk Import only).
     * Used by the sidebar's Management → Manage Students/Employees.
     */
    public function manage(Request $request)
    {
        $type = $request->get('type', 'student');
        $search = $request->get('search');

        $patients = Patient::where('type', $type)
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('unique_id', 'like', "%{$search}%");
                });
            })
            ->orderBy('last_name')
            ->paginate(10);

        return view('patients.manage', compact('patients', 'type', 'search'));
    }

    public function create(Request $request)
    {
        $type = $request->get('type', 'student');
        return view('patients.create', compact('type'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'           => 'required|in:student,employee',
            'unique_id'      => 'required|unique:patients,unique_id',
            'first_name'     => 'required|string|max:255',
            'last_name'      => 'required|string|max:255',
            'middle_name'    => 'nullable|string|max:255',
            'birthdate'      => 'nullable|date',
            'sex'            => 'nullable|string',
            'contact_number' => 'nullable|string|max:50',
            'email'          => 'nullable|email',
            'address'        => 'nullable|string',
            'program'        => 'nullable|string',
            'year'           => 'nullable|string',
            'work_status'    => 'nullable|string',
            'department'     => 'nullable|string',
            'position'       => 'nullable|string',
        ]);

        $validated['gender'] = !empty($validated['sex']) ? strtolower($validated['sex']) : null;

        $patient = Patient::create($validated);

        // Redirect back to Management list, not the show page
        return redirect()->route('patients.manage', ['type' => $patient->type])
            ->with('success', ucfirst($patient->type) . ' added successfully.');
    }

    public function show(Patient $patient)
    {
        $patient->load('medicalRecords');
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
{
    $validated = $request->validate([
        'unique_id'      => 'required|unique:patients,unique_id,' . $patient->id,
        'first_name'     => 'required|string|max:255',
        'last_name'      => 'required|string|max:255',
        'middle_name'    => 'nullable|string|max:255',
        'birthdate'      => 'nullable|date',
        'sex'            => 'nullable|string',
        'gender'         => 'nullable|string',   // accept both
        'contact_number' => 'nullable|string|max:50',
        'email'          => 'nullable|email',
        'address'        => 'nullable|string',
        'program'        => 'nullable|string',
        'course'         => 'nullable|string',   // accept both
        'year'           => 'nullable|string',
        'year_level'     => 'nullable|string',   // accept both
        'work_status'    => 'nullable|string',
        'department'     => 'nullable|string',
        'position'       => 'nullable|string',
    ]);

    // Map form field names → database columns
    $validated['sex']    = $validated['sex']    ?? $validated['gender']     ?? null;
    $validated['gender'] = $validated['sex'] ? strtolower($validated['sex']) : null;
    $validated['program'] = $validated['program'] ?? $validated['course']    ?? null;
    $validated['year']    = $validated['year']    ?? $validated['year_level'] ?? null;

    // Mirror to alternate columns (so both exist)
    $validated['course']     = $validated['program'];
    $validated['year_level'] = $validated['year'];

    $patient->update($validated);

    return redirect()
        ->route('patients.show', $patient)
        ->with('success', ucfirst($patient->type) . ' updated successfully.');
}

    /* =========================================================
     * BULK IMPORT (Pure PHP — no external package required)
     * ========================================================= */

    public function importForm(Request $request)
    {
        $type = $request->get('type', 'student');
        return view('patients.import', compact('type'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:5120',
            'type' => 'required|in:student,employee',
        ]);

        $type = $request->type;
        $file = $request->file('file');

        $handle = fopen($file->getRealPath(), 'r');
        if ($handle === false) {
            return back()->withErrors(['file' => 'Unable to open the uploaded file.']);
        }

        // Strip UTF-8 BOM if present
        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }

        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return back()->withErrors(['file' => 'The CSV file appears to be empty.']);
        }

        $header = array_map(function ($h) {
            return strtolower(trim(str_replace([' ', '-'], '_', $h)));
        }, $header);

        $requiredColumns = ['unique_id', 'first_name', 'last_name'];
        $missing = array_diff($requiredColumns, $header);
        if (!empty($missing)) {
            fclose($handle);
            return back()->withErrors([
                'file' => 'Missing required column(s): ' . implode(', ', $missing) . '. Please use the provided template.'
            ]);
        }

        $imported = 0;
        $skipped = 0;
        $errors = [];
        $rowNumber = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;

            if (count(array_filter($row)) === 0) {
                continue;
            }

            if (count($row) < count($header)) {
                $row = array_pad($row, count($header), null);
            }

            $data = array_combine($header, array_slice($row, 0, count($header)));
            $data = array_map(function ($v) {
                return is_string($v) ? trim($v) : $v;
            }, $data);

            if (empty($data['unique_id']) || empty($data['first_name']) || empty($data['last_name'])) {
                $errors[] = "Row {$rowNumber}: Missing required fields (unique_id, first_name, last_name).";
                continue;
            }

            if (Patient::where('unique_id', $data['unique_id'])->exists()) {
                $skipped++;
                continue;
            }

            $birthdate = null;
            if (!empty($data['birthdate'])) {
                try {
                    $birthdate = Carbon::parse($data['birthdate'])->format('Y-m-d');
                } catch (\Exception $e) {
                    $birthdate = null;
                }
            }

            $sex = !empty($data['sex']) ? ucfirst(strtolower($data['sex'])) : null;
            $gender = $sex ? strtolower($sex) : null;

            try {
                Patient::create([
                    'type'           => $type,
                    'unique_id'      => $data['unique_id'],
                    'first_name'     => $data['first_name'],
                    'middle_name'    => $data['middle_name'] ?? null,
                    'last_name'      => $data['last_name'],
                    'birthdate'      => $birthdate,
                    'sex'            => $sex,
                    'gender'         => $gender,
                    'contact_number' => $data['contact_number'] ?? null,
                    'email'          => $data['email'] ?? null,
                    'address'        => $data['address'] ?? null,
                    'program'        => $data['program'] ?? null,
                    'year'           => $data['year'] ?? null,
                    'year_level'     => $data['year'] ?? null,
                    'course'         => $data['program'] ?? null,
                    'work_status'    => $data['work_status'] ?? null,
                    'department'     => $data['department'] ?? null,
                    'position'       => $data['position'] ?? null,
                ]);
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Row {$rowNumber}: " . $e->getMessage();
            }
        }

        fclose($handle);

        $message = "✅ Imported {$imported} record(s).";
        if ($skipped > 0) {
            $message .= " ⚠️ Skipped {$skipped} duplicate ID(s).";
        }
        if (!empty($errors)) {
            $message .= " ❌ " . count($errors) . " row(s) had errors.";
            session()->flash('import_errors', $errors);
        }

        return redirect()->route('patients.manage', ['type' => $type])
            ->with('success', $message);
    }

    public function downloadTemplate(Request $request)
    {
        $type = $request->get('type', 'student');

        if ($type === 'student') {
            $headers = ['unique_id', 'first_name', 'middle_name', 'last_name', 'birthdate', 'sex', 'contact_number', 'email', 'address', 'program', 'year'];
            $sample = [
                ['2024-0001', 'Juan', 'Dela', 'Cruz', '2003-05-15', 'Male', '09171234567', 'juan@nwssu.edu.ph', 'Catarman, Northern Samar', 'BSIT', '3rd Year'],
                ['2024-0002', 'Maria', 'Santos', 'Reyes', '2002-11-20', 'Female', '09181234567', 'maria@nwssu.edu.ph', 'Catarman, Northern Samar', 'BSED', '4th Year'],
            ];
        } else {
            $headers = ['unique_id', 'first_name', 'middle_name', 'last_name', 'birthdate', 'sex', 'contact_number', 'email', 'address', 'work_status', 'department', 'position'];
            $sample = [
                ['EMP-0001', 'Pedro', 'Lopez', 'Garcia', '1985-03-10', 'Male', '09191234567', 'pedro@nwssu.edu.ph', 'Catarman, Northern Samar', 'Regular', 'Registrar', 'Clerk III'],
                ['EMP-0002', 'Ana', 'Cruz', 'Bautista', '1990-07-22', 'Female', '09201234567', 'ana@nwssu.edu.ph', 'Catarman, Northern Samar', 'JO', 'HRMO', 'Assistant'],
            ];
        }

        $filename = "patient_import_template_{$type}.csv";

        $callback = function () use ($headers, $sample) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, $headers);
            foreach ($sample as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        };

        return Response::stream($callback, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ]);
        
    }
        /**
     * Print the full patient profile and medical history.
     */
    public function printProfile(Patient $patient)
    {
        // Load the patient's medical records
        $patient->load('medicalRecords');

        return view('patients.print-profile', compact('patient'));
    }
}
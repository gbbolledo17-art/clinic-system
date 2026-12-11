<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Logbook;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Response;

class LogbookController extends Controller
{
    public function index(Request $request)
    {
        $type   = $request->get('type', 'student');
        $search = $request->get('search');

        $logbooks = Logbook::whereHas('patient', function ($q) use ($type) {
                $q->where('type', $type);
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('reason_of_visit', 'like', "%{$search}%")
                        ->orWhereHas('patient', function ($pq) use ($search) {
                            $pq->where('first_name', 'like', "%{$search}%")
                               ->orWhere('middle_name', 'like', "%{$search}%")
                               ->orWhere('last_name', 'like', "%{$search}%")
                               ->orWhere('unique_id', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('visit_datetime', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('logbooks.index', compact('logbooks', 'type', 'search'));
    }

    public function create(Request $request)
    {
        $type     = $request->get('type', 'student');
        $patients = Patient::where('type', $type)->orderBy('last_name')->get();
        return view('logbooks.create', compact('patients', 'type'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'      => ['required', 'exists:patients,id'],
            'reason_of_visit' => ['required', 'string', 'max:1000'],
            'visit_datetime'  => ['nullable', 'date'],
            'type'            => ['nullable', 'in:student,employee'],
        ]);

        $patient = Patient::findOrFail($validated['patient_id']);
        $visitDatetime = !empty($validated['visit_datetime']) ? Carbon::parse($validated['visit_datetime']) : now();

        Logbook::create([
            'patient_id'          => $patient->id,
            'student_id_access'   => $patient->unique_id,
            'program_work_status' => $patient->type === 'student' ? $patient->program : $patient->work_status,
            'year'                => $patient->year,
            'address'             => $patient->address,
            'sex'                 => $patient->sex,
            'reason_of_visit'     => $validated['reason_of_visit'],
            'visit_datetime'      => $visitDatetime,
        ]);

        return redirect()->route('logbooks.index', ['type' => $patient->type])->with('success', 'Logbook entry added successfully.');
    }

    public function printOptions(Request $request)
    {
        $type   = $request->get('type', 'student');
        $search = $request->get('search', '');

        $availableMonths = Logbook::whereHas('patient', function ($q) use ($type) {
                $q->where('type', $type);
            })
            ->selectRaw("DATE_FORMAT(visit_datetime, '%Y-%m') as ym, COUNT(*) as total")
            ->groupBy('ym')
            ->orderBy('ym', 'desc')
            ->get();

        return view('logbooks.print-options', compact('type', 'search', 'availableMonths'));
    }

    public function print(Request $request)
    {
        $type   = $request->get('type', 'student');
        $search = $request->get('search');
        $month  = $request->get('month');
        $from   = $request->get('from');
        $to     = $request->get('to');

        $query = Logbook::whereHas('patient', function ($q) use ($type) {
                $q->where('type', $type);
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('reason_of_visit', 'like', "%{$search}%")
                        ->orWhereHas('patient', function ($pq) use ($search) {
                            $pq->where('first_name', 'like', "%{$search}%")
                               ->orWhere('middle_name', 'like', "%{$search}%")
                               ->orWhere('last_name', 'like', "%{$search}%")
                               ->orWhere('unique_id', 'like', "%{$search}%");
                        });
                });
            });

        if ($month) {
            $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
            $end   = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
            $query->whereBetween('visit_datetime', [$start, $end]);
        }

        if ($from) $query->where('visit_datetime', '>=', Carbon::parse($from)->startOfDay());
        if ($to)   $query->where('visit_datetime', '<=', Carbon::parse($to)->endOfDay());

        $logbooks = $query->orderBy('visit_datetime', 'desc')->get();

        $periodLabel = 'All Records';
        if ($month) {
            $periodLabel = Carbon::createFromFormat('Y-m', $month)->format('F Y');
        } elseif ($from || $to) {
            $fromLabel = $from ? Carbon::parse($from)->format('M d, Y') : 'Beginning';
            $toLabel   = $to   ? Carbon::parse($to)->format('M d, Y')   : 'Today';
            $periodLabel = "{$fromLabel} — {$toLabel}";
        }

        return view('logbooks.print', compact('logbooks', 'type', 'search', 'month', 'from', 'to', 'periodLabel'));
    }

    public function export(Request $request)
    {
        $type   = $request->get('type', 'student');
        $search = $request->get('search');
        $month  = $request->get('month');
        $from   = $request->get('from');
        $to     = $request->get('to');

        $query = Logbook::whereHas('patient', function ($q) use ($type) {
                $q->where('type', $type);
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('reason_of_visit', 'like', "%{$search}%")
                        ->orWhereHas('patient', function ($pq) use ($search) {
                            $pq->where('first_name', 'like', "%{$search}%")
                               ->orWhere('middle_name', 'like', "%{$search}%")
                               ->orWhere('last_name', 'like', "%{$search}%")
                               ->orWhere('unique_id', 'like', "%{$search}%");
                        });
                });
            });

        // Apply the exact same filters to the CSV export
        if ($month) {
            $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
            $end   = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
            $query->whereBetween('visit_datetime', [$start, $end]);
        }
        if ($from) $query->where('visit_datetime', '>=', Carbon::parse($from)->startOfDay());
        if ($to)   $query->where('visit_datetime', '<=', Carbon::parse($to)->endOfDay());

        $logbooks = $query->orderBy('visit_datetime', 'desc')->get();

        $filename = "logbook_" . $type . "_" . date('Y-m-d_His') . ".csv";

        $callback = function () use ($logbooks, $type) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            $headers = [
                'Date & Time',
                $type === 'student' ? 'Student ID' : 'Employee ID',
                'Full Name',
                $type === 'student' ? 'Program' : 'Work Status',
                'Year', 'Sex', 'Address', 'Reason of Visit'
            ];
            fputcsv($file, $headers);

            foreach ($logbooks as $log) {
                fputcsv($file, [
                    Carbon::parse($log->visit_datetime)->format('M d, Y h:i A'),
                    $log->student_id_access,
                    $log->patient->full_name ?? 'N/A',
                    $type === 'student' ? ($log->patient->program ?? $log->program_work_status ?? '—') : ($log->patient->work_status ?? $log->program_work_status ?? '—'),
                    $log->year ?? '—',
                    ucfirst($log->sex),
                    $log->address,
                    $log->reason_of_visit
                ]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ]);
    }
}
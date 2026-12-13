<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Response; // <-- Added for CSV Export

class CensusController extends Controller
{
    public function index(Request $request)
    {
        $census = $this->buildQuery($request)->get();
        $filters = $this->extractFilters($request);

        return view('census.index', array_merge(
            compact('census'),
            $filters
        ));
    }

    public function print(Request $request)
    {
        $census = $this->buildQuery($request)->get();
        $filters = $this->extractFilters($request);

        return view('census.print', array_merge(
            compact('census'),
            $filters
        ));
    }

    /**
     * Export the filtered census records to a downloadable CSV file.
     */
    public function export(Request $request)
    {
        // Reuse the exact same query logic from your index/print methods
        $census = $this->buildQuery($request)->get();
        
        $filename = "daily_census_" . date('Y-m-d_His') . ".csv";

        $callback = function () use ($census) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Add Header Row
            $headers = [
                'Date', 'Name', 'Department/Program', 'Age', 'Sex', 
                'Complaints', 'Assessment', 'Diagnosis/Treatment'
            ];
            fputcsv($file, $headers);

            // Add Data Rows
            foreach ($census as $record) {
                $p    = $record->patient;
                $dept = $p->department ?? null;
                $prog = $p->program ?? null;
                $work = $p->work_status ?? null;

                // Format department same as print view
                if ($dept) {
                    $department = $dept . ($prog ? ' - ' . $prog : '');
                } elseif ($prog) {
                    $department = $prog;
                } elseif ($work) {
                    $department = $work;
                } else {
                    $department = 'N/A';
                }

                fputcsv($file, [
                    \Carbon\Carbon::parse($record->visit_date)->format('m/d/Y'),
                    $p->full_name ?? 'N/A',
                    $department,
                    $p->birthdate ? \Carbon\Carbon::parse($p->birthdate)->age : 'N/A',
                    ucfirst($p->sex ?? $p->gender ?? 'N/A'),
                    $record->complaint ?? 'N/A',
                    $record->diagnosis ?? 'N/A',
                    $record->treatment ?? 'N/A'
                ]);
            }

            fclose($file);
        };

        // Return the download response
        return Response::stream($callback, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ]);
    }

    /**
     * Build the census query based on filters.
     */
    private function buildQuery(Request $request)
    {
        $query = MedicalRecord::with('patient');

        $mode = $request->get('mode', 'day'); // day | month | all

        if ($mode === 'day') {
            $date = $request->get('date', Carbon::today()->toDateString());
            $query->whereDate('visit_date', $date);
        } elseif ($mode === 'month') {
            $month = $request->get('month', Carbon::today()->format('Y-m')); // e.g. 2026-09
            $start = Carbon::parse($month . '-01')->startOfMonth();
            $end   = $start->copy()->endOfMonth();
            $query->whereBetween('visit_date', [$start->toDateString(), $end->toDateString()]);
        }
        // mode === 'all' → no date constraint

        $type = $request->get('type', 'all'); // all | student | employee
        if ($type === 'student') {
            $query->whereHas('patient', fn ($q) => $q->where('type', 'student'));
        } elseif ($type === 'employee') {
            $query->whereHas('patient', fn ($q) => $q->where('type', 'employee'));
        }

        return $query->orderBy('visit_date');
    }

    /**
     * Normalize filter values for the view.
     */
    private function extractFilters(Request $request): array
    {
        return [
            'mode'  => $request->get('mode', 'day'),
            'date'  => $request->get('date', Carbon::today()->toDateString()),
            'month' => $request->get('month', Carbon::today()->format('Y-m')),
            'type'  => $request->get('type', 'all'),
        ];
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use App\Models\Patient;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        $totalStudents = Patient::where('type', 'student')->count();
        $totalEmployees = Patient::where('type', 'employee')->count();
        $totalVisits = Logbook::count();
        $visitsThisMonth = Logbook::whereMonth('visit_datetime', Carbon::now()->month)->count();

        return view('reports.index', compact('totalStudents', 'totalEmployees', 'totalVisits', 'visitsThisMonth'));
    }

    public function print()
    {
        $data = [
            'totalStudents' => Patient::where('type', 'student')->count(),
            'totalEmployees' => Patient::where('type', 'employee')->count(),
            'totalVisits' => Logbook::count(),
            'visitsThisMonth' => Logbook::whereMonth('visit_datetime', Carbon::now()->month)->count(),
            'recentVisits' => Logbook::with('patient')->latest()->take(20)->get(),
        ];

        return view('reports.print', $data);
    }
}
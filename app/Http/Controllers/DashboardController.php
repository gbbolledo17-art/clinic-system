<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\MedicalRecord;
use App\Models\Logbook;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'students' => Patient::where('type', 'student')->count(),
            'employees' => Patient::where('type', 'employee')->count(),
            'records' => MedicalRecord::count(),
            'todayVisits' => Logbook::whereDate('visit_datetime', Carbon::today())->count(),
            'recentLogs' => Logbook::with('patient')->latest()->take(5)->get(),
        ]);
    }
}
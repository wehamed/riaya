<?php

namespace App\Http\Controllers;

use App\Models\Mosque;
use App\Models\MaintenanceReport;
use App\Models\FieldVisit;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMosques = Mosque::count();
        $openReports = MaintenanceReport::whereIn('status', ['new', 'under_review', 'approved', 'in_progress'])->count();
        $thisMonthVisits = FieldVisit::whereMonth('visit_date', now()->month)->whereYear('visit_date', now()->year)->count();
        $underMaintenance = Mosque::where('status', 'under_maintenance')->count();

        $recentReports = MaintenanceReport::with('mosque')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalMosques', 'openReports', 'thisMonthVisits', 'underMaintenance', 'recentReports'
        ));
    }
}

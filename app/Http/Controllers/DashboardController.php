<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Models\Payement;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Event;
class DashboardController extends Controller
{
    public function index()
    {
        $students=Student::all()->count();
        $teachers=Teacher::all()->count();
        $absences=Attendance::all()->count();
        $monthlyRevenue = Payement::whereMonth('payment_date', Carbon::now()->month)
                          ->whereYear('payment_date', Carbon::now()->year)
                          ->sum('amount');
        $enrollments = Student::select(
        DB::raw('COUNT(id) as count'),
        DB::raw("DATE_FORMAT(created_at, '%M') as month"),
        DB::raw("MONTH(created_at) as month_num")
        )
        ->where('created_at', '>=', Carbon::now()->subMonths(6))
        ->groupBy('month_num', 'month')
        ->orderBy('month_num')
        ->get();


        $labels = $enrollments->pluck('month');
        $data = $enrollments->pluck('count');

        $upcomingEvents = Event::where('event_date', '>=', now())
                        ->orderBy('event_date', 'asc')
                        ->take(3)
                        ->get();
        return view('admin.dashboard'
        ,compact('students',
                 'teachers',
                 'absences',
                 'monthlyRevenue',
                 'labels',
                 'data',
                 'upcomingEvents'));
    }
}

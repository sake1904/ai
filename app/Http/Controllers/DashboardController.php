<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Group;
use App\Models\Student;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'studentCount' => Student::count(),
            'groupCount' => Group::count(),
            'recentAttendance' => AttendanceRecord::with('student')
                ->orderByDesc('recognized_at')
                ->limit(10)
                ->get(),
        ]);
    }
}

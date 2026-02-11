<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Group;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'group_id' => 'nullable|exists:groups,id',
        ]);

        $today = Carbon::today();
        $startDate = isset($filters['start_date']) ? Carbon::parse($filters['start_date']) : $today->copy()->subDays(6);
        $endDate = isset($filters['end_date']) ? Carbon::parse($filters['end_date'])->endOfDay() : $today->copy()->endOfDay();

        $query = AttendanceRecord::query();

        if (!empty($filters['group_id'])) {
            $groupId = (int) $filters['group_id'];
            $query->whereHas('student.groups', function ($groupQuery) use ($groupId) {
                $groupQuery->where('groups.id', $groupId);
            });
        }

        $attendanceToday = (clone $query)->whereDate('recognized_at', $today)->count();
        $attendanceWeek = (clone $query)->whereBetween('recognized_at', [$startDate, $endDate])->count();
        $studentsWithoutGroups = Student::doesntHave('groups')->count();

        $topGroups = Group::withCount('students')
            ->orderByDesc('students_count')
            ->limit(5)
            ->get();

        $dailySeries = (clone $query)->select(DB::raw('date(recognized_at) as day'), DB::raw('count(*) as total'))
            ->whereBetween('recognized_at', [$startDate, $endDate])
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        return view('analytics.index', [
            'attendanceToday' => $attendanceToday,
            'attendanceWeek' => $attendanceWeek,
            'studentsWithoutGroups' => $studentsWithoutGroups,
            'topGroups' => $topGroups,
            'dailySeries' => $dailySeries,
            'groups' => Group::orderBy('name')->get(),
            'filters' => [
                'start_date' => $filters['start_date'] ?? null,
                'end_date' => $filters['end_date'] ?? null,
                'group_id' => $filters['group_id'] ?? null,
            ],
        ]);
    }
}

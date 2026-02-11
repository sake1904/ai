<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Group;
use App\Models\Student;
use App\Services\AttendanceCsvImporter;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);
        $query = $this->buildQuery($filters);

        return view('attendance.index', [
            'records' => $query->limit(200)->get(),
            'filters' => $filters,
            'groups' => Group::orderBy('name')->get(),
        ]);
    }

    public function import(AttendanceCsvImporter $importer): RedirectResponse
    {
        $count = $importer->importToday();

        return redirect()->route('attendance.index')
            ->with('status', "Imported {$count} attendance rows.");
    }

    public function manual(): View
    {
        return view('attendance.manual', [
            'students' => Student::orderBy('name')->get(),
        ]);
    }

    public function storeManual(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
        ]);

        $recognizedAt = Carbon::parse($validated['date'] . ' ' . $validated['time']);

        AttendanceRecord::create([
            'student_id' => (int) $validated['student_id'],
            'source' => 'manual',
            'recognized_at' => $recognizedAt,
            'payload' => [
                'note' => 'Manual attendance entry',
            ],
        ]);

        return redirect()->route('attendance.index')
            ->with('status', 'Добавлена ручная отметка посещаемости.');
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);
        $query = $this->buildQuery($filters);

        $filename = 'attendance-export-' . Carbon::now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Студент', 'Внешний ID', 'Время', 'Источник']);

            $query->chunk(200, function ($records) use ($handle) {
                foreach ($records as $record) {
                    fputcsv($handle, [
                        $record->student->name ?? 'Неизвестно',
                        $record->student->external_id ?? '',
                        $record->recognized_at,
                        $record->source,
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    private function filters(Request $request): array
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'group_id' => 'nullable|exists:groups,id',
        ]);

        return [
            'start_date' => $validated['start_date'] ?? null,
            'end_date' => $validated['end_date'] ?? null,
            'group_id' => $validated['group_id'] ?? null,
        ];
    }

    private function buildQuery(array $filters)
    {
        $query = AttendanceRecord::with('student')->orderByDesc('recognized_at');

        if (!empty($filters['start_date'])) {
            $query->whereDate('recognized_at', '>=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $query->whereDate('recognized_at', '<=', $filters['end_date']);
        }

        if (!empty($filters['group_id'])) {
            $groupId = (int) $filters['group_id'];
            $query->whereHas('student.groups', function ($groupQuery) use ($groupId) {
                $groupQuery->where('groups.id', $groupId);
            });
        }

        return $query;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Student;
use App\Services\FaceRecognitionClient;
use App\Services\AttendanceCsvImporter;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaceRecognitionController extends Controller
{
    public function show(): View
    {
        return view('face', [
            'result' => null,
            'attendance' => null,
            'error' => null,
        ]);
    }

    public function recognize(Request $request, FaceRecognitionClient $client): View
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:4096',
            'student_id' => 'nullable|string|max:64',
        ]);

        try {
            $imagePath = $request->file('image')->getPathname();
            $result = $client->recognize($imagePath, $validated['student_id'] ?? null);

            $student = $this->resolveStudent($result, $validated['student_id'] ?? null);

            if ($student) {
                AttendanceRecord::create([
                    'student_id' => $student->id,
                    'source' => 'face-recognition',
                    'recognized_at' => Carbon::now(),
                    'payload' => $result,
                ]);
            }

            return view('face', [
                'result' => $result,
                'attendance' => null,
                'error' => null,
            ]);
        } catch (\Throwable $error) {
            return view('face', [
                'result' => null,
                'attendance' => null,
                'error' => $error->getMessage(),
            ]);
        }
    }

    public function attendance(FaceRecognitionClient $client): View
    {
        try {
            $attendance = $client->attendance();

            return view('face', [
                'result' => null,
                'attendance' => $attendance,
                'error' => null,
            ]);
        } catch (\Throwable $error) {
            return view('face', [
                'result' => null,
                'attendance' => null,
                'error' => $error->getMessage(),
            ]);
        }
    }

    public function start(FaceRecognitionClient $client, AttendanceCsvImporter $importer): RedirectResponse
    {
        try {
            $client->start();
            $count = $importer->importToday();

            return redirect()->route('attendance.index')
                ->with('status', "Imported {$count} attendance rows.");
        } catch (\Throwable $error) {
            return redirect()->back()->with('error',
                'Python /start did not return. It runs until you press ESC. ' .
                'Run it directly in the Python app, then use Import Attendance.'
            );
        }
    }

    private function resolveStudent(array $result, ?string $fallbackExternalId): ?Student
    {
        if (!empty($fallbackExternalId)) {
            $student = Student::where('external_id', $fallbackExternalId)->first();
            if ($student) {
                return $student;
            }
        }

        $externalId = $result['student_id'] ?? $result['external_id'] ?? $result['id'] ?? null;
        if (is_string($externalId) && $externalId !== '') {
            $student = Student::where('external_id', $externalId)->first();
            if ($student) {
                return $student;
            }
        }

        $name = $result['name'] ?? $result['label'] ?? $result['identity'] ?? null;
        if (is_string($name) && $name !== '') {
            return Student::where('name', $name)->first();
        }

        return null;
    }
}

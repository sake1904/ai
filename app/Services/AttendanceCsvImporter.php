<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class AttendanceCsvImporter
{
    public function importToday(): int
    {
        return $this->importForDate(Carbon::today());
    }

    public function importForDate(Carbon $date): int
    {
        $filePath = $this->buildFilePath($date);
        if (!File::exists($filePath)) {
            return 0;
        }

        $rows = $this->readCsv($filePath);
        $count = 0;
        foreach ($rows as $row) {
            $name = trim($row[0] ?? '');
            $roll = trim($row[1] ?? '');
            $time = trim($row[2] ?? '');
            if ($name === '' || $roll === '' || $time === '') {
                continue;
            }

            $student = $this->resolveStudent($name, $roll);
            if (!$student) {
                continue;
            }

            $recognizedAt = Carbon::parse($date->toDateString() . ' ' . $time);
            $exists = AttendanceRecord::where('student_id', $student->id)
                ->whereDate('recognized_at', $recognizedAt->toDateString())
                ->exists();

            if ($exists) {
                continue;
            }

            AttendanceRecord::create([
                'student_id' => $student->id,
                'source' => 'face-recognition',
                'recognized_at' => $recognizedAt,
                'payload' => [
                    'name' => $name,
                    'roll' => $roll,
                    'time' => $time,
                ],
            ]);

            $count++;
        }

        return $count;
    }

    private function resolveStudent(string $name, string $roll): ?Student
    {
        $student = Student::where('external_id', $roll)->first();
        if ($student) {
            return $student;
        }

        $student = Student::where('name', $name)->first();
        if ($student) {
            return $student;
        }

        if (!config('face_recognition.auto_create_student', true)) {
            return null;
        }

        return Student::create([
            'name' => $name,
            'external_id' => $roll,
        ]);
    }

    private function buildFilePath(Carbon $date): string
    {
        $dir = rtrim(config('face_recognition.attendance_dir'), DIRECTORY_SEPARATOR);
        $format = config('face_recognition.attendance_date_format', 'm_d_y');
        $filename = 'Attendance-' . $date->format($format) . '.csv';

        return $dir . DIRECTORY_SEPARATOR . $filename;
    }

    private function readCsv(string $filePath): array
    {
        $rows = [];
        $handle = fopen($filePath, 'r');
        if ($handle === false) {
            return $rows;
        }

        $isHeader = true;
        while (($row = fgetcsv($handle)) !== false) {
            if ($isHeader) {
                $isHeader = false;
                continue;
            }
            $rows[] = $row;
        }

        fclose($handle);

        return $rows;
    }
}

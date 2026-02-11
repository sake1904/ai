<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        return view('students.index', [
            'students' => Student::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('students.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'external_id' => 'nullable|string|max:255|unique:students,external_id',
            'email' => 'nullable|email|max:255|unique:students,email',
            'interests' => 'nullable|string',
        ]);

        $student = Student::create($validated);

        return redirect()->route('students.show', $student);
    }

    public function show(Student $student): View
    {
        $student->load(['groups', 'attendanceRecords']);

        return view('students.show', [
            'student' => $student,
        ]);
    }
}

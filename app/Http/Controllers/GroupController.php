<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GroupController extends Controller
{
    public function index(): View
    {
        return view('groups.index', [
            'groups' => Group::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('groups.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:groups,name',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $group = Group::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        return redirect()->route('groups.show', $group);
    }

    public function show(Group $group): View
    {
        $group->load('students');

        return view('groups.show', [
            'group' => $group,
            'students' => Student::orderBy('name')->get(),
        ]);
    }

    public function addMember(Request $request, Group $group): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'joined_at' => 'nullable|date',
        ]);

        $group->students()->syncWithoutDetaching([
            $validated['student_id'] => [
                'joined_at' => $validated['joined_at'] ?? null,
            ],
        ]);

        return redirect()->route('groups.show', $group);
    }
}

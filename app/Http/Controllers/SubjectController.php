<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\EvaluableActivity;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::orderBy('name')->get();
        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('subjects.create');
    }

    public function store(Request $request)
    {
        $attrs = $request->validate([
            'name' => 'required|string|max:255|unique:subjects,name',
            'description' => 'nullable|string',
            'activity_type' => 'nullable|string|max:255|required_with:grade,max_grade,activity_date,notes',
            'grade' => 'nullable|numeric|min:0|max:100|required_with:activity_type,max_grade,activity_date,notes',
            'max_grade' => 'nullable|numeric|min:0|max:100',
            'activity_date' => 'nullable|date|required_with:activity_type,grade,max_grade,notes',
            'notes' => 'nullable|string',
        ]);

        $subject = Subject::create([
            'name' => $attrs['name'],
            'description' => $attrs['description'] ?? null,
        ]);

        if (! empty($attrs['activity_type']) && isset($attrs['grade'], $attrs['activity_date'])) {
            EvaluableActivity::create([
                'subject_id' => $subject->id,
                'activity_type' => $attrs['activity_type'],
                'grade' => $attrs['grade'],
                'max_grade' => $attrs['max_grade'] ?? null,
                'activity_date' => $attrs['activity_date'],
                'notes' => $attrs['notes'] ?? null,
            ]);
        }

        return redirect()->route('subjects.show', $subject)->with('success', 'Subject created successfully.');
    }

    public function show(Subject $subject)
    {
        $subject->load('evaluableActivities');
        return view('subjects.show', compact('subject'));
    }

    public function edit(Subject $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $attrs = $request->validate([
            'name' => 'required|string|max:255|unique:subjects,name,' . $subject->id,
            'description' => 'nullable|string',
        ]);

        $subject->update($attrs);

        return redirect()->route('subjects.show', $subject)->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', 'Subject deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\EvaluableActivity;
use App\Models\Subject;
use Illuminate\Http\Request;

class EvaluableActivityController extends Controller
{
    public function store(Request $request, Subject $subject)
    {
        $attrs = $request->validate([
            'activity_type' => 'required|string|max:255',
            'grade' => 'required|numeric|min:0|max:100',
            'max_grade' => 'nullable|numeric|min:0|max:100',
            'activity_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $attrs['subject_id'] = $subject->id;
        EvaluableActivity::create($attrs);

        return redirect()->route('subjects.show', $subject)->with('success', 'Activity added.');
    }

    public function edit(EvaluableActivity $evaluable)
    {
        return view('activities.edit', ['activity' => $evaluable]);
    }

    public function update(Request $request, EvaluableActivity $evaluable)
    {
        $attrs = $request->validate([
            'activity_type' => 'required|string|max:255',
            'grade' => 'required|numeric|min:0|max:100',
            'max_grade' => 'nullable|numeric|min:0|max:100',
            'activity_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $evaluable->update($attrs);

        return redirect()->route('subjects.show', $evaluable->subject)->with('success', 'Activity updated.');
    }

    public function destroy(EvaluableActivity $evaluable)
    {
        $subject = $evaluable->subject;
        $evaluable->delete();

        return redirect()->route('subjects.show', $subject)->with('success', 'Activity deleted.');
    }
}

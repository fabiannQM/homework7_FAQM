@extends('layouts.app')

@section('content')
    <h1>Edit Activity</h1>

    <form action="{{ route('evaluables.update', $activity) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group col-md-4">
                <label for="activity_type">Activity Type</label>
                <input type="text" class="form-control" id="activity_type" name="activity_type" value="{{ old('activity_type', $activity->activity_type) }}" required>
            </div>
            <div class="form-group col-md-2">
                <label for="grade">Grade</label>
                <input type="number" step="0.01" class="form-control" id="grade" name="grade" value="{{ old('grade', $activity->grade) }}" required>
            </div>
            <div class="form-group col-md-2">
                <label for="max_grade">Max Grade (optional)</label>
                <input type="number" step="0.01" class="form-control" id="max_grade" name="max_grade" value="{{ old('max_grade', $activity->max_grade) }}">
            </div>
            <div class="form-group col-md-2">
                <label for="activity_date">Date</label>
                <input type="date" class="form-control" id="activity_date" name="activity_date" value="{{ old('activity_date', $activity->activity_date->format('Y-m-d')) }}" required>
            </div>
        </div>

        <div class="form-group">
            <label for="notes">Notes (optional)</label>
            <textarea class="form-control" id="notes" name="notes">{{ old('notes', $activity->notes) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update Activity</button>
        <a href="{{ route('subjects.show', $activity->subject) }}" class="btn btn-secondary">Back</a>
    </form>
@endsection

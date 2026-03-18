@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>{{ $subject->name }}</h1>
        <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Back to subjects</a>
    </div>

    <p>{{ $subject->description }}</p>

    <h3>Evaluable Activities</h3>

    @if($subject->evaluableActivities->isEmpty())
        <p>No activities yet.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Grade</th>
                    <th>Max Grade</th>
                    <th>Date</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subject->evaluableActivities as $activity)
                    <tr>
                        <td>{{ $activity->activity_type }}</td>
                        <td>{{ $activity->grade }}</td>
                        <td>{{ $activity->max_grade ?? '-' }}</td>
                        <td>{{ $activity->activity_date->format('Y-m-d') }}</td>
                        <td>{{ $activity->notes ?? '-' }}</td>
                        <td>
                            <a href="{{ route('evaluables.edit', $activity) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('evaluables.destroy', $activity) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this activity?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h4 class="mt-4">Add Evaluative Activity</h4>

    <form action="{{ route('subjects.evaluables.store', $subject) }}" method="POST">
        @csrf
        <div class="form-row">
            <div class="form-group col-md-4">
                <label for="activity_type">Activity Type</label>
                <input type="text" class="form-control" id="activity_type" name="activity_type" value="{{ old('activity_type') }}" required>
            </div>
            <div class="form-group col-md-2">
                <label for="grade">Grade</label>
                <input type="number" step="0.01" class="form-control" id="grade" name="grade" value="{{ old('grade') }}" required>
            </div>
            <div class="form-group col-md-2">
                <label for="max_grade">Max Grade (optional)</label>
                <input type="number" step="0.01" class="form-control" id="max_grade" name="max_grade" value="{{ old('max_grade') }}">
            </div>
            <div class="form-group col-md-2">
                <label for="activity_date">Date</label>
                <input type="date" class="form-control" id="activity_date" name="activity_date" value="{{ old('activity_date', now()->format('Y-m-d')) }}" required>
            </div>
        </div>
        <div class="form-group">
            <label for="notes">Notes (optional)</label>
            <textarea class="form-control" id="notes" name="notes">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Add Activity</button>
    </form>
@endsection

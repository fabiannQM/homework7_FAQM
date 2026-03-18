@extends('layouts.app')

@section('content')
    <h1>Add Subject</h1>

    <form action="{{ route('subjects.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea class="form-control" id="description" name="description">{{ old('description') }}</textarea>
        </div>

        <hr>

        <h4>First Evaluative Activity (optional)</h4>
        <p class="text-muted">You can create the subject only, or add its first grade right now.</p>

        <div class="form-row">
            <div class="form-group col-md-4">
                <label for="activity_type">Activity Type</label>
                <input type="text" class="form-control" id="activity_type" name="activity_type" value="{{ old('activity_type') }}">
            </div>
            <div class="form-group col-md-2">
                <label for="grade">Grade</label>
                <input type="number" step="0.01" class="form-control" id="grade" name="grade" value="{{ old('grade') }}">
            </div>
            <div class="form-group col-md-2">
                <label for="max_grade">Max Grade</label>
                <input type="number" step="0.01" class="form-control" id="max_grade" name="max_grade" value="{{ old('max_grade') }}">
            </div>
            <div class="form-group col-md-2">
                <label for="activity_date">Date</label>
                <input type="date" class="form-control" id="activity_date" name="activity_date" value="{{ old('activity_date', now()->format('Y-m-d')) }}">
            </div>
        </div>

        <div class="form-group">
            <label for="notes">Notes</label>
            <textarea class="form-control" id="notes" name="notes">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Create</button>
        <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection

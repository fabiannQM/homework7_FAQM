@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Subjects</h1>
    <a href="{{ route('subjects.create') }}" class="btn btn-success">Add Subject</a>
</div>

@if($subjects->isEmpty())
    <p>No subjects yet, please create one.</p>
@else
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Grades</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subjects as $subject)
                <tr>
                    <td><a href="{{ route('subjects.show', $subject) }}">{{ $subject->name }}</a></td>
                    <td>{{ $subject->description }}</td>
                    <td>
                        <a href="{{ route('subjects.show', $subject) }}" class="btn btn-sm btn-outline-success">View / Add Grades</a>
                    </td>
                    <td>
                        <a href="{{ route('subjects.edit', $subject) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('subjects.destroy', $subject) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete subject and all its activities?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection

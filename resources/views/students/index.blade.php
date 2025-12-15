@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Students</h1>
    
    <a href="{{ route('students.create') }}" class="btn btn-primary mb-3">Create New Student</a>
    
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->address }}</td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <a href="{{ route('students.show', $student->id) }}" class="btn btn-info btn-sm" style="margin-left:10px">Show</a>
                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;"
                                onsubmit="return confirm('Are you sure you want to delete this student?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="margin-left:10px">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No students found. <a href="{{ route('students.create') }}">Create one!</a></td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
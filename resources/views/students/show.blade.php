@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Student Details</h1>
    <div class="card">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $student->id }}</p>
            <p><strong>Name:</strong> {{ $student->name }}</p>
            <p><strong>Email:</strong> {{ $student->email }}</p>
            <p><strong>Address:</strong> {{ $student->address }}</p>
        </div>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-secondary mt-3">Back to Students</a>
</div>
@endsection
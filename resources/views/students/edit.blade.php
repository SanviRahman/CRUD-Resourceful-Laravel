@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Student</h1> <!-- Changed from "Create Task" to "Edit Student" -->
    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT') <!-- Add this for update -->
        
        <!-- Name -->
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" class="form-control" value="{{ $student->name }}"> <!-- Changed $students to $student -->
        </div>

        <pre></pre>

        <!-- Email-->
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $student->email }}"> <!-- Changed $students to $student -->
        </div>

        <pre></pre>

        <!-- Address -->
        <div class="form-group">
            <label for="address">Address</label>
            <input type="text" name="address" class="form-control" value="{{ $student->address }}"> <!-- Already $student here -->
        </div>

        <pre></pre>
        <button type="submit" class="btn btn-success">Update</button> <!-- Changed from "Save" to "Update" -->
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a> <!-- Added cancel button -->
    </form>
</div>
@endsection
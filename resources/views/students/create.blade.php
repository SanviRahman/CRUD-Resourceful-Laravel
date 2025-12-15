@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Task:</h1>
    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <!-- Name -->
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
        </div>
        @error('name')
        <span style="color:red">This field is required.</span>
        @enderror

        <pre></pre>

        <!-- Email-->
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
        </div>
        @error('email')
        <span style="color:red">This field is required.</span>
        @enderror

        <pre></pre>

        <!-- Address -->
        <div class="form-group">
            <label for="address">Address</label>
            <input type="text" name="address" class="form-control" value="{{ old('address') }}">
        </div>
        @error('address')
        <span style="color:red">This field is required.</span>
        @enderror

        <pre></pre>
        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>
@endsection
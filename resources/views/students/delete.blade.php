<h1>Delete Customer</h1>

<p>Are you sure you want to delete this customer?</p>

<form action="{{ route('students.destroy', $students->id) }}" method="POST">
    @csrf
    @method('DELETE')

    <button type="submit">Yes, Delete</button>
</form>

<br>

<a href="{{ route('students.index') }}">Cancel</a>
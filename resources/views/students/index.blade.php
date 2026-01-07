<h1>All Students</h1>

<a href="/add">Add Student</a>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10" style="margin-top:20px;">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

    @foreach($students as $student)
    <tr>
        <td>{{ $student->id }}</td>
        <td>{{ $student->name }}</td>
        <td>{{ $student->email }}</td>
        <td>{{ $student->course }}</td>
        <td>
            <a href="/edit/{{ $student->id }}">Edit</a> |
            <a href="/delete/{{ $student->id }}" onclick="return confirm('Delete this student?')">Delete</a>
        </td>
    </tr>
    @endforeach
</table>

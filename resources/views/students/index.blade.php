<!DOCTYPE html>
<html>
<head>
    <title>Students List</title>
</head>
<body>
    <h1>List of Students</h1>
    <a href="{{ route('students.create') }}">Add New Student</a>
    <ul>
        @foreach ($students as $student)
            <li>{{ $student->name }} ({{ $student->email }})</li>
        @endforeach
    </ul>
</body>
</html>
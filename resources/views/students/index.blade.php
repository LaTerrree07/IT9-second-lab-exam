@extends('layouts.app')

@section('content')
    <h1>Student Records</h1>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('students.create') }}" class="btn btn-primary">+ Add Student</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Student No</th>
            <th>Full Name</th>
            <th>Course</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
        @forelse($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->student_no }}</td>
                <td>{{ $student->full_name }}</td>
                <td>{{ $student->course }}</td>
                <td>{{ $student->email }}</td>
                <td class="actions">
                    <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">View</a>
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('students.destroy', $student) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this student?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No records found.</td>
            </tr>
        @endforelse
    </table>
@endsection
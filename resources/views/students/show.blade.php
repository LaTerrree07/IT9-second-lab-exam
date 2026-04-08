@extends('layouts.app')

@section('content')
    <h2>Student Details</h2>

    <p><strong>Student No:</strong> {{ $student->student_no }}</p>
    <p><strong>Full Name:</strong> {{ $student->full_name }}</p>
    <p><strong>Course:</strong> {{ $student->course }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>

    <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
@endsection
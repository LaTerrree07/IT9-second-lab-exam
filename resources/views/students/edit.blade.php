@extends('layouts.app')

@section('content')
    <h2>Edit Student</h2>

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Student No</label>
        <input type="text" name="student_no" value="{{ old('student_no', $student->student_no) }}">
        @error('student_no') <div class="error">{{ $message }}</div> @enderror

        <label>Full Name</label>
        <input type="text" name="full_name" value="{{ old('full_name', $student->full_name) }}">
        @error('full_name') <div class="error">{{ $message }}</div> @enderror

        <label>Course</label>
        <input type="text" name="course" value="{{ old('course', $student->course) }}">
        @error('course') <div class="error">{{ $message }}</div> @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $student->email) }}">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection
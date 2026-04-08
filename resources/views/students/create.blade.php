@extends('layouts.app')

@section('content')
    <h2>Add Student</h2>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <label>Student No</label>
        <input type="text" name="student_no" value="{{ old('student_no') }}">
        @error('student_no') <div class="error">{{ $message }}</div> @enderror

        <label>Full Name</label>
        <input type="text" name="full_name" value="{{ old('full_name') }}">
        @error('full_name') <div class="error">{{ $message }}</div> @enderror

        <label>Course</label>
        <input type="text" name="course" value="{{ old('course') }}">
        @error('course') <div class="error">{{ $message }}</div> @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <button type="submit" class="btn btn-primary">Save</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection
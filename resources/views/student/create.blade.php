@extends('layouts.app')

@section('title', 'Create Student')

@section('content')

    <h1>Create Student</h1>

    <form action="{{ route('students.store') }}" method="POST">

        @include('student._form')

        <button type="submit">Create Student</button>

    </form>

    <a href="{{ route('students.index') }}">Back to Students</a>

@endsection
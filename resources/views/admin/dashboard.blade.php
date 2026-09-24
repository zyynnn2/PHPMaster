@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('subtitle', 'Manage and monitor PHP Master content')

@section('content')

{{-- EXISTING CONTENT --}}
<div class="existing-content-section">

    <div class="section-header">
        <h2>Existing Content</h2>
        <p>Manage the learning content available to students.</p>
    </div>

    <div class="management-grid">

        {{-- LESSONS --}}
        <a href="{{ route('admin.lessons') }}" class="management-card">

            <div class="card-icon">
                <i class="fas fa-book-open"></i>
            </div>

            <h3>Lessons</h3>

            <p>
                Manage PHP lessons and lesson content.
            </p>

        </a>


        {{-- EXERCISES --}}
        <a href="{{ route('admin.exercises') }}" class="management-card">

            <div class="card-icon">
                <i class="fas fa-code"></i>
            </div>

            <h3>Exercises</h3>

            <p>
                Manage PHP coding exercises.
            </p>

        </a>


        {{-- TEMPLATES --}}
        <a href="{{ route('admin.templates') }}" class="management-card">

            <div class="card-icon">
                <i class="fas fa-layer-group"></i>
            </div>

            <h3>Templates</h3>

            <p>
                Manage project templates for students.
            </p>

        </a>

    </div>

</div>


@endsection

@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('subtitle', 'Manage and monitor PHP Master content')

@section('content')

<div class="management-grid">

    {{-- EXISTING LESSONS --}}
    <div class="management-card">

        <h3>
            <i class="fas fa-book-open"></i>
            Existing Lessons
        </h3>

        <p>
            Manage and organize the PHP lessons available to students.
        </p>

        <a href="{{ route('admin.lessons') }}" class="dashboard-action">
            Manage Lessons
            <i class="fas fa-arrow-right"></i>
        </a>

    </div>


    {{-- EXISTING EXERCISES --}}
    <div class="management-card">

        <h3>
            <i class="fas fa-list-ul"></i>
            Existing Exercises
        </h3>

        <p>
            Manage and organize the coding exercises available to students.
        </p>

        <a href="{{ route('admin.exercises') }}" class="dashboard-action">
            Manage Exercises
            <i class="fas fa-arrow-right"></i>
        </a>

    </div>


    {{-- EXISTING TEMPLATES --}}
    <div class="management-card">

        <h3>
            <i class="fas fa-layer-group"></i>
            Existing Templates
        </h3>

        <p>
            Manage and organize the project templates available to students.
        </p>

        <a href="{{ route('admin.templates') }}" class="dashboard-action">
            Manage Templates
            <i class="fas fa-arrow-right"></i>
        </a>

    </div>

</div>

@endsection

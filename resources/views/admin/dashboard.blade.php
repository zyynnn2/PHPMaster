@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('subtitle', 'Manage and monitor PHP Master content')

@section('content')

{{-- YOUR EXISTING DASHBOARD CONTENT HERE --}}

<div class="existing-content-section">

    <div class="section-header">
        <div>
            <h2>Existing Content</h2>
            <p>Manage the learning content available to students.</p>
        </div>
    </div>

    <div class="existing-content-grid">
{{-- EXISTING CONTENT --}}
<div class="existing-content-section">

    <div class="section-header">
        <div>
            <h2>Existing Content</h2>
            <p>Manage the learning content available to students.</p>
        </div>
    </div>

    <div class="existing-content-grid">

        {{-- EXISTING LESSONS --}}
        <div class="existing-content-card">

            <div class="content-icon">
                <i class="fas fa-book"></i>
            </div>

            <div class="content-info">
                <h3>Lessons</h3>
                <p>Existing PHP lessons available to students.</p>
            </div>

            <a href="{{ route('admin.lessons') }}" class="content-link">
                Manage Lessons
                <i class="fas fa-arrow-right"></i>
            </a>

        </div>


        {{-- EXISTING EXERCISES --}}
        <div class="existing-content-card">

            <div class="content-icon">
                <i class="fas fa-code"></i>
            </div>

            <div class="content-info">
                <h3>Exercises</h3>
                <p>Existing coding exercises available to students.</p>
            </div>

            <a href="{{ route('admin.exercises') }}" class="content-link">
                Manage Exercises
                <i class="fas fa-arrow-right"></i>
            </a>

        </div>


        {{-- EXISTING TEMPLATES --}}
        <div class="existing-content-card">

            <div class="content-icon">
                <i class="fas fa-layer-group"></i>
            </div>

            <div class="content-info">
                <h3>Templates</h3>
                <p>Existing project templates available to students.</p>
            </div>

            <a href="{{ route('admin.templates') }}" class="content-link">
                Manage Templates
                <i class="fas fa-arrow-right"></i>
            </a>

        </div>

    </div>

</div>

@endsection

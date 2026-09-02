@extends('layouts.app')

@section('content')

<div id="dashboardModule" class="module-content">

    <div class="header">

        <div>
            <h1 class="page-title">
                Dashboard
            </h1>

            <p class="page-subtitle">
                Your learning overview
            </p>
        </div>

        <button
            class="mobile-toggle"
            type="button"
        >
            <i class="fas fa-bars"></i>
        </button>

    </div>


    <div class="dashboard-grid">


        <!-- ================================================= -->
        <!-- LEARNING PROGRESS -->
        <!-- ================================================= -->

        <div class="dashboard-card">

            <h3>
                Learning Progress
            </h3>


            <div class="stats-container">


                <!-- LESSONS -->

                <div class="stat-card">

                    <div
                        class="stat-value"
                        id="lessonsCount"
                    >
                        {{ $progress->lessons_completed }}
                    </div>

                    <div>
                        Lessons
                    </div>

                </div>


                <!-- EXERCISES -->

                <div class="stat-card">

                    <div
                        class="stat-value"
                        id="exercisesCount"
                    >
                        {{ $progress->exercises_solved }}
                    </div>

                    <div>
                        Exercises
                    </div>

                </div>


                <!-- PRACTICE TIME -->

                <div class="stat-card">

                    <div
                        class="stat-value"
                        id="practiceHours"
                    >
                        @php
                            $minutes = (int) $progress->practice_minutes;
                            $hours = intdiv($minutes, 60);
                            $remainingMinutes = $minutes % 60;
                        @endphp

                        @if($hours > 0)
                            {{ $hours }}h {{ $remainingMinutes }}m
                        @else
                            {{ $remainingMinutes }}m
                        @endif
                    </div>

                    <div>
                        Practice
                    </div>

                </div>


            </div>

        </div>


        <!-- ================================================= -->
        <!-- QUICK ACTIONS -->
        <!-- ================================================= -->

        <div class="dashboard-card">

            <h3>
                Quick Actions
            </h3>


            <div class="quick-links">


                <a
                    href="/editor"
                    class="quick-link"
                >
                    <i class="fas fa-play-circle"></i>

                    <span>
                        Start Coding
                    </span>
                </a>


                <a
                    href="/lessons"
                    class="quick-link"
                >
                    <i class="fas fa-book"></i>

                    <span>
                        Lessons
                    </span>
                </a>


                <a
                    href="/exercises"
                    class="quick-link"
                >
                    <i class="fas fa-puzzle-piece"></i>

                    <span>
                        Exercises
                    </span>
                </a>


                <a
                    href="/chat"
                    class="quick-link"
                >
                    <i class="fas fa-robot"></i>

                    <span>
                        AI Tutor
                    </span>
                </a>


            </div>

        </div>


    </div>

</div>

@endsection
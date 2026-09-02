@extends('layouts.app')

@section('content')

<div id="progressModule" class="module-content">

    <!-- ================================================= -->
    <!-- HEADER -->
    <!-- ================================================= -->

    <div class="header">

        <div>

            <h1 class="page-title">
                Progress
            </h1>

            <p class="page-subtitle">
                Track your learning performance
            </p>

        </div>


        <button
            class="mobile-toggle"
            type="button"
        >

            <i class="fas fa-bars"></i>

        </button>

    </div>


    <!-- ================================================= -->
    <!-- PROGRESS STATS -->
    <!-- ================================================= -->

    <div class="progress-stats-grid">


        <!-- LESSONS -->

        <div class="progress-card">

            <div class="progress-icon">

                <i class="fas fa-book-open"></i>

            </div>


            <div
                class="progress-big-value"
                id="lessonsCompleted"
            >
                --
            </div>


            <div class="progress-label">
                Lessons Completed
            </div>


            <div
                class="achievement-badge"
                id="lessonProgressBadge"
            >
                --
            </div>

        </div>


        <!-- EXERCISES -->

        <div class="progress-card">

            <div class="progress-icon">

                <i class="fas fa-code"></i>

            </div>


            <div
                class="progress-big-value"
                id="exercisesSolved"
            >
                --
            </div>


            <div class="progress-label">
                Exercises Solved
            </div>


            <div
                class="achievement-badge"
                id="exerciseSuccessRate"
            >
                --
            </div>

        </div>


        <!-- PRACTICE TIME -->

        <div class="progress-card">

            <div class="progress-icon">

                <i class="fas fa-clock"></i>

            </div>


            <div
                class="progress-big-value"
                id="practiceTime"
            >
                --
            </div>


            <div class="progress-label">
                Practice Time
            </div>


            <div
                class="achievement-badge"
                id="weeklyProgress"
            >
                --
            </div>

        </div>


        <!-- ACHIEVEMENTS -->

        <div class="progress-card">

            <div class="progress-icon">

                <i class="fas fa-trophy"></i>

            </div>


            <div
                class="progress-big-value"
                id="achievementsCount"
            >
                --
            </div>


            <div class="progress-label">
                Achievements
            </div>


            <div
                class="achievement-badge"
                id="latestBadge"
            >
                --
            </div>

        </div>


    </div>


    <!-- ================================================= -->
    <!-- OVERALL PROGRESS -->
    <!-- ================================================= -->

    <div class="dashboard-card">

        <h3>
            Overall Progress
        </h3>


        <div style="margin-top:15px;">


            <div class="progress-bar">

                <div
                    id="overallProgressBar"
                ></div>

            </div>


            <div
                style="
                    display:flex;
                    justify-content:space-between;
                    margin-top:10px;
                "
            >

                <span id="overallPercent">
                    --
                </span>


                <span id="remainingLessons">
                    --
                </span>

            </div>


        </div>

    </div>


</div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    loadProgress();

    async function loadProgress() {
        try {
            const response = await fetch('{{ route("progress.data") }}', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error('Failed to load progress.');
            }

            const data = await response.json();

            /*
             * Lessons
             */
            document.getElementById('lessonsCompleted').textContent =
                data.lessons_completed + ' / ' + data.total_lessons;

            document.getElementById('lessonProgressBadge').textContent =
                data.total_lessons > 0
                    ? Math.round(
                        (data.lessons_completed / data.total_lessons) * 100
                    ) + '% completed'
                    : '0% completed';


            /*
             * Exercises
             */
            document.getElementById('exercisesSolved').textContent =
                data.exercises_solved + ' / ' + data.total_exercises;

            document.getElementById('exerciseSuccessRate').textContent =
                data.total_exercises > 0
                    ? Math.round(
                        (data.exercises_solved / data.total_exercises) * 100
                    ) + '% completed'
                    : '0% completed';


            /*
             * Practice Time
             */
            const minutes = Number(data.practice_minutes) || 0;

            const hours = Math.floor(minutes / 60);
            const remainingMinutes = minutes % 60;

            let practiceText = '';

            if (hours > 0) {
                practiceText = hours + 'h ' + remainingMinutes + 'm';
            } else {
                practiceText = remainingMinutes + 'm';
            }

            document.getElementById('practiceTime').textContent =
                practiceText;

            document.getElementById('weeklyProgress').textContent =
                minutes > 0
                    ? 'Keep practicing!'
                    : 'Start practicing';


            /*
             * Achievements
             */
            const achievements = data.achievements || [];

            document.getElementById('achievementsCount').textContent =
                achievements.length;

            if (achievements.length > 0) {
                document.getElementById('latestBadge').textContent =
                    achievements[achievements.length - 1].title;
            } else {
                document.getElementById('latestBadge').textContent =
                    'No achievements yet';
            }


            /*
             * Overall Progress
             */
            const overallProgress =
                Number(data.overall_progress) || 0;

            document.getElementById('overallPercent').textContent =
                overallProgress + '%';

            document.getElementById('overallProgressBar').style.width =
                overallProgress + '%';


            /*
             * Remaining lessons
             */
            const remainingLessons =
                Math.max(
                    0,
                    data.total_lessons - data.lessons_completed
                );

            document.getElementById('remainingLessons').textContent =
                remainingLessons + ' lessons remaining';

        } catch (error) {

            console.error('Progress loading error:', error);

            document.getElementById('lessonsCompleted').textContent = '--';
            document.getElementById('exercisesSolved').textContent = '--';
            document.getElementById('practiceTime').textContent = '--';
            document.getElementById('achievementsCount').textContent = '--';
            document.getElementById('overallPercent').textContent = '--';
            document.getElementById('remainingLessons').textContent = '--';
        }
    }

});
</script>

@endsection
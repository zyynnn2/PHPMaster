@extends('layouts.app')

@section('content')

<div id="lessonsModule" class="module-content">

    <!-- HEADER -->
    <div class="header">
        <div>
            <h1 class="page-title">
                Lessons
            </h1>

            <p class="page-subtitle">
                Learn PHP step by step
            </p>
        </div>

        <button
            class="mobile-toggle"
            type="button"
        >
            <i class="fas fa-bars"></i>
        </button>
    </div>


    <!-- LESSONS GRID -->
    <div
        class="lessons-grid"
        id="lessonsContainer"
    >

        @forelse($lessons as $index => $lesson)

            @php
                /*
                 * LESSON UNLOCK LOGIC
                 *
                 * Lesson 1 = unlocked
                 * Lesson 2 = requires Lesson 1 completed
                 * Lesson 3 = requires Lesson 2 completed
                 * etc.
                 */

                $isUnlocked = false;

                if ($index === 0) {

                    // First lesson is always unlocked
                    $isUnlocked = true;

                } else {

                    // Previous lesson
                    $previousLesson = $lessons->get($index - 1);

                    if ($previousLesson) {

                        $isUnlocked = \App\Models\LessonCompletion::where(
                            'user_id',
                            Auth::id()
                        )
                        ->where(
                            'lesson_id',
                            $previousLesson->id
                        )
                        ->exists();
                    }
                }
            @endphp


            <!-- LESSON CARD -->
            <div
                class="lesson-card {{ !$isUnlocked ? 'lesson-locked' : '' }}"
                @if(!$isUnlocked)
                    style="opacity: 0.65;"
                @endif
            >

                <!-- CARD HEADER -->
                <div class="lesson-card-header">

                    <div class="lesson-icon">
                        <i class="fas {{ $isUnlocked ? 'fa-book-open' : 'fa-lock' }}"></i>
                    </div>

                    <span class="badge badge-{{ $lesson->difficulty }}">
                        {{ ucfirst($lesson->difficulty) }}
                    </span>

                </div>


                <!-- TITLE -->
                <h3 class="lesson-title">
                    {{ $lesson->title }}
                </h3>


                <!-- DESCRIPTION -->
                <p class="lesson-description">
                    {{ $lesson->description }}
                </p>


                <!-- ACTION -->
                @if($isUnlocked)

                    <a
                        href="{{ route('lessons.overview', $lesson->id) }}"
                        class="lesson-button"
                    >

                        @if($lesson->is_completed)

                            Review Lesson
                            <i class="fas fa-check"></i>

                        @else

                            Start Lesson
                            <i class="fas fa-arrow-right"></i>

                        @endif

                    </a>

                @else

                    <button
                        type="button"
                        class="lesson-button"
                        disabled
                        style="opacity:0.55; cursor:not-allowed;"
                    >
                        <i class="fas fa-lock"></i>
                        Locked
                    </button>

                @endif

            </div>

        @empty

            <div class="empty-state">

                <i class="fas fa-book-open"></i>

                <h3>
                    No lessons available
                </h3>

                <p>
                    Lessons will appear here once your instructor publishes them.
                </p>

            </div>

        @endforelse

    </div>

</div>

@endsection
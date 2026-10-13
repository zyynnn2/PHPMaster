@extends('layouts.app')

@section('content')

@php
    // Group the lesson's pages by topic (same way the lesson page does).
    $pageList = $lesson->pages;

    $topicTitles = \App\Models\LessonTopic::whereIn(
        'id',
        $pageList->pluck('lesson_topic_id')->filter()->unique()->values()
    )->pluck('title', 'id');

    $topicGroups = $pageList
        ->groupBy(fn ($page) => $page->lesson_topic_id ?? 0)
        ->map(fn ($pages, $topicId) => [
            'title' => $topicTitles[$topicId] ?? 'Lesson Pages',
            'pages' => $pages,
        ])
        ->values();

    // "What You'll Learn": the objectives the admin wrote.
    $objectives = collect($lesson->objectives ?? [])
        ->map(fn ($item) => trim((string) $item))
        ->filter()
        ->values();
@endphp

<div class="lesson-overview-page">

    <!-- BACK TO LESSONS -->
    <a
        href="{{ route('lessons') }}"
        class="overview-back"
    >
        <i class="fas fa-arrow-left"></i>
        Back to Lessons
    </a>


    <!-- LESSON HERO -->
    <div class="overview-hero">

        <div class="overview-hero-icon">
            <i class="fas fa-book-open"></i>
        </div>

        <div class="overview-hero-content">

            <div class="overview-badges">

                <span class="overview-badge">
                    {{ ucfirst($lesson->difficulty) }}
                </span>

                @if($isCompleted)
                    <span class="overview-completed">
                        <i class="fas fa-check-circle"></i>
                        Completed
                    </span>
                @endif

            </div>

            <h1>
                {{ $lesson->title }}
            </h1>

            <p>
                {{ $lesson->description }}
            </p>

        </div>

    </div>


    <!-- LESSON INFORMATION -->
    <div class="overview-info-grid">

        <!-- TOPICS -->
        <div class="overview-info-card">

            <div class="overview-info-icon">
                <i class="fas fa-book"></i>
            </div>

            <div>
                <span>Topics</span>

                <strong>
                    {{ $topicGroups->count() }}
                </strong>
            </div>

        </div>


        <!-- TIME -->
        <div class="overview-info-card">

            <div class="overview-info-icon">
                <i class="fas fa-clock"></i>
            </div>

            <div>
                <span>Estimated Time</span>

                <strong>
                    {{ $lesson->duration ? $lesson->duration . ' min' : 'Not set' }}
                </strong>
            </div>

        </div>


        <!-- PASSING SCORE -->
        <div class="overview-info-card">

            <div class="overview-info-icon">
                <i class="fas fa-bullseye"></i>
            </div>

            <div>
                <span>Passing Score</span>

                <strong>
                    {{ $passingScore }}%
                </strong>
            </div>

        </div>

    </div>


    <!-- MAIN CONTENT -->
    <div class="overview-content-grid">


        <!-- WHAT YOU'LL LEARN -->
        <div class="overview-section">

            <div class="overview-section-header">

                <div class="overview-section-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>

                <div>
                    <h2>What You'll Learn</h2>

                    <p>
                        By the end of this lesson, you will be able to:
                    </p>
                </div>

            </div>


            <div class="learning-objectives">

                @if($objectives->isNotEmpty())

                    {{-- Objectives written by the admin --}}
                    @foreach($objectives as $objective)

                        <div class="objective-item">

                            <span class="objective-number">
                                {{ $loop->iteration }}
                            </span>

                            <div class="objective-text">
                                <strong>
                                    {{ $objective }}
                                </strong>
                            </div>

                            <i class="fas fa-check"></i>

                        </div>

                    @endforeach

                @else

                    {{-- No objectives written yet: fall back to the topics --}}
                    @forelse($topicGroups as $group)

                        <div class="objective-item">

                            <span class="objective-number">
                                {{ $loop->iteration }}
                            </span>

                            <div class="objective-text">

                                <strong>
                                    {{ $group['title'] }}
                                </strong>

                                <p>
                                    Learn the concepts and practical techniques
                                    covered in this topic.
                                </p>

                            </div>

                            <i class="fas fa-check"></i>

                        </div>

                    @empty

                        <div class="overview-empty">
                            No topics have been added to this lesson yet.
                        </div>

                    @endforelse

                @endif

            </div>

        </div>


        <!-- LEARNING PATH -->
        <div class="overview-section">

            <div class="overview-section-header">

                <div class="overview-section-icon">
                    <i class="fas fa-route"></i>
                </div>

                <div>
                    <h2>Learning Path</h2>

                    <p>
                        Complete each step in order.
                    </p>
                </div>

            </div>


            <div class="learning-path">

                @foreach($topicGroups as $group)

                    <div class="path-item">

                        <div class="path-number">
                            {{ $loop->iteration }}
                        </div>

                        <div class="path-line"></div>

                        <div class="path-content">

                            <strong>
                                {{ $group['title'] }}
                            </strong>

                            <span>
                                {{ $group['pages']->count() }}
                                {{ $group['pages']->count() === 1 ? 'page' : 'pages' }}
                                with activities
                            </span>

                        </div>

                    </div>

                @endforeach


                <!-- ASSESSMENT -->
                <div class="path-item">

                    <div class="path-number assessment">
                        <i class="fas fa-clipboard-check"></i>
                    </div>

                    <div class="path-content">

                        <strong>
                            Summative Assessment
                        </strong>

                        <span>
                            Score {{ $passingScore }}% or higher to
                            complete the lesson.
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- START LEARNING -->
    <div class="overview-start-card">

        <div class="overview-start-content">

            @if($isCompleted)

                <div class="start-status completed">
                    <i class="fas fa-check-circle"></i>
                    Lesson Completed
                </div>

                <h2>
                    Review this lesson anytime
                </h2>

                <p>
                    You have already completed this lesson.
                    Review the topics and assessment to strengthen
                    your PHP knowledge.
                </p>

            @else

                <div class="start-status">
                    <i class="fas fa-play-circle"></i>
                    Ready to learn?
                </div>

                <h2>
                    Start your learning journey
                </h2>

                <p>
                    Work through each topic, answer the Quick Quizzes,
                    and pass the final assessment.
                </p>

            @endif

        </div>


        <a
            href="{{ route('lessons.show', $lesson->id) }}"
            class="overview-start-button"
        >

            @if($isCompleted)

                Review Lesson
                <i class="fas fa-rotate-right"></i>

            @else

                Start Learning
                <i class="fas fa-arrow-right"></i>

            @endif

        </a>

    </div>

</div>


<style>

/* =========================================
   LESSON OVERVIEW
========================================= */

.lesson-overview-page {
    max-width: 1100px;
    margin: 0 auto;
    padding: 30px 20px 60px;
}


/* =========================================
   BACK BUTTON
========================================= */

.overview-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    color: #9ca3af;
    text-decoration: none;

    margin-bottom: 25px;

    font-size: 14px;

    transition: 0.2s ease;
}

.overview-back:hover {
    color: #ffffff;
}


/* =========================================
   HERO
========================================= */

.overview-hero {
    display: flex;
    align-items: center;

    gap: 24px;

    padding: 30px;

    border-radius: 18px;

    background: #151923;

    border: 1px solid #252b38;

    margin-bottom: 20px;
}

.overview-hero-icon {
    width: 72px;
    height: 72px;

    min-width: 72px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 16px;

    background: rgba(67, 97, 238, 0.12);

    color: #4361ee;

    font-size: 28px;
}

.overview-hero-content {
    min-width: 0;
}

.overview-badges {
    display: flex;
    align-items: center;

    gap: 10px;

    margin-bottom: 10px;
}

.overview-badge,
.overview-completed {
    display: inline-flex;
    align-items: center;

    gap: 6px;

    padding: 6px 11px;

    border-radius: 8px;

    font-size: 12px;

    font-weight: 600;
}

.overview-badge {
    background: rgba(67, 97, 238, 0.12);

    color: #6f8cff;
}

.overview-completed {
    background: rgba(34, 197, 94, 0.12);

    color: #4ade80;
}

.overview-hero h1 {
    margin: 0 0 8px;

    color: #ffffff;

    font-size: 30px;

    line-height: 1.2;
}

.overview-hero p {
    margin: 0;

    color: #9ca3af;

    line-height: 1.6;

    font-size: 14px;
}


/* =========================================
   INFORMATION CARDS
========================================= */

.overview-info-grid {
    display: grid;

    grid-template-columns: repeat(3, 1fr);

    gap: 15px;

    margin-bottom: 20px;
}

.overview-info-card {
    display: flex;
    align-items: center;

    gap: 14px;

    padding: 18px;

    border-radius: 14px;

    background: #151923;

    border: 1px solid #252b38;
}

.overview-info-icon {
    width: 42px;
    height: 42px;

    min-width: 42px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 10px;

    background: rgba(67, 97, 238, 0.1);

    color: #6f8cff;
}

.overview-info-card span {
    display: block;

    color: #8b93a3;

    font-size: 12px;

    margin-bottom: 4px;
}

.overview-info-card strong {
    display: block;

    color: #ffffff;

    font-size: 15px;
}


/* =========================================
   CONTENT GRID
========================================= */

.overview-content-grid {
    display: grid;

    grid-template-columns: 1.1fr 0.9fr;

    gap: 20px;
}


/* =========================================
   SECTION
========================================= */

.overview-section {
    background: #151923;

    border: 1px solid #252b38;

    border-radius: 18px;

    padding: 25px;
}

.overview-section-header {
    display: flex;

    gap: 13px;

    margin-bottom: 22px;
}

.overview-section-icon {
    width: 40px;
    height: 40px;

    min-width: 40px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 10px;

    background: rgba(67, 97, 238, 0.1);

    color: #6f8cff;
}

.overview-section h2 {
    color: #ffffff;

    font-size: 18px;

    margin: 0 0 5px;
}

.overview-section-header p {
    color: #8b93a3;

    font-size: 13px;

    margin: 0;
}


/* =========================================
   LEARNING OBJECTIVES
========================================= */

.learning-objectives {
    display: flex;

    flex-direction: column;

    gap: 12px;
}

.objective-item {
    display: flex;

    align-items: center;

    gap: 12px;

    padding: 13px;

    border-radius: 12px;

    background: #10131b;
}

.objective-number {
    width: 30px;
    height: 30px;

    min-width: 30px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 8px;

    background: #202636;

    color: #9ca3af;

    font-size: 12px;

    font-weight: 600;
}

.objective-text {
    flex: 1;
}

.objective-item strong {
    color: #e5e7eb;

    font-size: 13px;
}

.objective-item p {
    margin: 3px 0 0;

    color: #7f8797;

    font-size: 12px;

    line-height: 1.4;
}

.objective-item > i {
    color: #4ade80;

    font-size: 13px;
}


/* =========================================
   LEARNING PATH
========================================= */

.learning-path {
    display: flex;

    flex-direction: column;
}

.path-item {
    display: flex;

    position: relative;

    gap: 12px;

    min-height: 58px;
}

.path-number {
    width: 30px;
    height: 30px;

    min-width: 30px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #202636;

    color: #aab2c2;

    font-size: 11px;

    font-weight: 600;

    z-index: 2;
}

.path-number.assessment {
    color: #6f8cff;
}

.path-line {
    position: absolute;

    left: 14px;

    top: 30px;

    bottom: 0;

    width: 1px;

    background: #2a3040;
}

.path-content {
    padding: 5px 0 20px;
}

.path-content strong {
    display: block;

    color: #e5e7eb;

    font-size: 13px;
}

.path-content span {
    display: block;

    margin-top: 4px;

    color: #7f8797;

    font-size: 12px;

    line-height: 1.4;
}


/* =========================================
   START CARD
========================================= */

.overview-start-card {
    margin-top: 20px;

    padding: 25px;

    border-radius: 18px;

    background: #151923;

    border: 1px solid #252b38;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;
}

.overview-start-content {
    min-width: 0;
}

.start-status {
    display: inline-flex;

    align-items: center;

    gap: 7px;

    color: #6f8cff;

    font-size: 12px;

    font-weight: 600;

    margin-bottom: 8px;
}

.start-status.completed {
    color: #4ade80;
}

.overview-start-card h2 {
    margin: 0 0 7px;

    color: #ffffff;

    font-size: 19px;
}

.overview-start-card p {
    margin: 0;

    color: #8b93a3;

    font-size: 13px;

    line-height: 1.5;
}

.overview-start-button {
    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 9px;

    padding: 13px 20px;

    border-radius: 10px;

    background: #4361ee;

    color: #ffffff;

    text-decoration: none;

    font-size: 13px;

    font-weight: 600;

    white-space: nowrap;

    transition: 0.2s ease;
}

.overview-start-button:hover {
    transform: translateY(-1px);

    opacity: 0.92;
}


/* =========================================
   EMPTY STATE
========================================= */

.overview-empty {
    color: #8b93a3;

    font-size: 13px;

    padding: 10px 0;
}


/* =========================================
   TABLET
========================================= */

@media (max-width: 800px) {

    .overview-content-grid {
        grid-template-columns: 1fr;
    }

    .overview-info-grid {
        grid-template-columns: 1fr;
    }

}


/* =========================================
   MOBILE
========================================= */

@media (max-width: 600px) {

    .lesson-overview-page {
        padding: 20px 15px 40px;
    }

    .overview-hero {
        padding: 22px;

        align-items: flex-start;

        gap: 15px;
    }

    .overview-hero-icon {
        width: 55px;
        height: 55px;

        min-width: 55px;

        font-size: 20px;
    }

    .overview-hero h1 {
        font-size: 23px;
    }

    .overview-hero p {
        font-size: 13px;
    }

    .overview-section {
        padding: 20px;
    }

    .overview-start-card {
        flex-direction: column;

        align-items: stretch;
    }

    .overview-start-button {
        width: 100%;
    }

}

</style>

@endsection
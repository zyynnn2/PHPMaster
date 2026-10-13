@extends('layouts.app')

@section('title', $lesson->title)

@section('content')

<div class="student-lesson-container">

    {{-- =========================================================
         HEADER
    ========================================================== --}}
    <div class="student-lesson-header">

        <div class="student-lesson-header-left">

            <a href="{{ route('lessons') }}" class="student-back-button">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Lessons</span>
            </a>

            <div class="student-lesson-heading">

                <div class="student-lesson-heading-meta">

                    <span class="student-lesson-difficulty">
                        {{ ucfirst($lesson->difficulty ?? 'Beginner') }}
                    </span>

                    @if($isCompleted)
                        <span class="student-lesson-completed-badge">
                            <i class="fas fa-check-circle"></i>
                            Completed
                        </span>
                    @endif

                </div>

                <h1>{{ $lesson->title }}</h1>

            </div>

        </div>

    </div>


    {{-- =========================================================
         MAIN LESSON CARD
    ========================================================== --}}
    <div class="management-card student-lesson-card">

        {{-- INTRO --}}
        <div class="student-lesson-intro">

            <div class="student-lesson-intro-icon">
                <i class="fas fa-book-open"></i>
            </div>

            <div class="student-lesson-intro-content">

                <h2>{{ $lesson->title }}</h2>

                @if($lesson->description)
                    <p>{{ $lesson->description }}</p>
                @endif

            </div>

        </div>


        {{-- =====================================================
             FLASH MESSAGES
        ====================================================== --}}
        @if(session('success'))

            <div class="student-alert student-alert-success">
                <i class="fas fa-circle-check"></i>

                <div>
                    {{ session('success') }}
                </div>
            </div>

        @endif


        @if(session('error'))

            <div class="student-alert student-alert-error">
                <i class="fas fa-circle-exclamation"></i>

                <div>
                    {{ session('error') }}
                </div>
            </div>

        @endif


        {{-- =====================================================
             LEARNING PATH
        ====================================================== --}}
        <div class="student-learning-path">

            <div class="student-section-heading">

                <div>

                    <span class="student-section-eyebrow">
                        YOUR PROGRESS
                    </span>

                    <h3>
                        <i class="fas fa-route"></i>
                        Learning Path
                    </h3>

                </div>

                <span class="student-path-progress">

                    {{ $lesson->pages->where('is_completed', true)->count() }}
                    /
                    {{ $lesson->pages->count() }}
                    Topics

                </span>

            </div>


            <div class="student-learning-path-list">

                @foreach($lesson->pages as $index => $page)

                    @php

                        $isPageCompleted =
                            $page->is_completed ?? false;

                        $isPageUnlocked =
                            $page->is_unlocked ?? false;

                        $activityType =
                            $page->activity_type ?? 'reading';

                    @endphp


                    <div
                        class="student-learning-path-item
                            {{ $isPageCompleted ? 'completed' : '' }}
                            {{ !$isPageCompleted && $isPageUnlocked ? 'current' : '' }}
                            {{ !$isPageUnlocked ? 'locked' : '' }}"
                    >

                        <div class="student-learning-path-icon">

                            @if($isPageCompleted)

                                <i class="fas fa-check"></i>

                            @elseif(!$isPageUnlocked)

                                <i class="fas fa-lock"></i>

                            @else

                                <span>
                                    {{ $index + 1 }}
                                </span>

                            @endif

                        </div>


                        <div class="student-learning-path-content">

                            <span class="student-learning-path-label">
                                Topic {{ $index + 1 }}
                            </span>

                            <span class="student-learning-path-title">
                                {{ $page->title }}
                            </span>


                            {{-- ACTIVITY TYPE --}}

                            <span class="student-learning-path-activity">

                                @if($activityType === 'quiz')

                                    <i class="fas fa-circle-question"></i>
                                    Knowledge Check

                                @elseif($activityType === 'coding')

                                    <i class="fas fa-code"></i>
                                    Coding Activity

                                @else

                                    <i class="fas fa-book-open"></i>
                                    Reading

                                @endif

                            </span>


                            @if($isPageCompleted)

                                <span class="student-learning-path-status">
                                    Completed
                                </span>

                            @elseif($isPageUnlocked)

                                <span class="student-learning-path-status">
                                    Current
                                </span>

                            @else

                                <span class="student-learning-path-status">
                                    Locked
                                </span>

                            @endif

                        </div>

                    </div>


                    @if(!$loop->last)

                        <div
                            class="student-learning-path-connector
                            {{ $isPageCompleted ? 'completed' : '' }}"
                        ></div>

                    @endif

                @endforeach


                {{-- SUMMATIVE ASSESSMENT --}}

                <div
                    class="student-learning-path-item
                        {{ $assessmentPassed ? 'completed' : '' }}
                        {{ $assessmentUnlocked && !$assessmentPassed ? 'current' : '' }}
                        {{ !$assessmentUnlocked ? 'locked' : '' }}"
                >

                    <div class="student-learning-path-icon">

                        @if($assessmentPassed)

                            <i class="fas fa-check"></i>

                        @elseif(!$assessmentUnlocked)

                            <i class="fas fa-lock"></i>

                        @else

                            <i class="fas fa-award"></i>

                        @endif

                    </div>


                    <div class="student-learning-path-content">

                        <span class="student-learning-path-label">
                            Final Step
                        </span>

                        <span class="student-learning-path-title">
                            Summative Assessment
                        </span>

                        @if($assessmentPassed)

                            <span class="student-learning-path-status">
                                Passed
                            </span>

                        @elseif($assessmentUnlocked)

                            <span class="student-learning-path-status">
                                Ready
                            </span>

                        @else

                            <span class="student-learning-path-status">
                                Locked
                            </span>

                        @endif

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             TOPIC PROGRESS
        ====================================================== --}}
        @if($lesson->pages->count())

            @php

                $firstIncompleteIndex =
                    $lesson->pages->search(
                        fn($page) =>
                            !($page->is_completed ?? false)
                    );

                $initialPageIndex =
                    $firstIncompleteIndex === false
                        ? 0
                        : $firstIncompleteIndex;

            @endphp


            <div class="student-topic-progress">

                <div class="student-topic-progress-header">

                    <span>

                        Topic

                        <strong id="studentCurrentPageNumber">
                            {{ $initialPageIndex + 1 }}
                        </strong>

                        of

                        <strong>
                            {{ $lesson->pages->count() }}
                        </strong>

                    </span>


                    <span id="studentCurrentPageTitle">

                        {{ $lesson->pages->get($initialPageIndex)->title }}

                    </span>

                </div>


                <div class="student-topic-progress-bar">

                    @foreach($lesson->pages as $index => $page)

                        <button
                            type="button"
                            class="student-topic-dot
                                {{ $page->is_completed ? 'completed' : '' }}
                                {{ $page->is_unlocked ? '' : 'locked' }}"
                            data-page-index="{{ $index }}"
                            data-page-id="{{ $page->id }}"
                            data-unlocked="{{ $page->is_unlocked ? 'true' : 'false' }}"
                            aria-label="Topic {{ $index + 1 }}"
                        >

                            @if($page->is_completed)

                                <i class="fas fa-check"></i>

                            @elseif(!$page->is_unlocked)

                                <i class="fas fa-lock"></i>

                            @else

                                {{ $index + 1 }}

                            @endif

                        </button>

                    @endforeach

                </div>

            </div>

        @endif


        {{-- =====================================================
             LESSON TOPICS
        ====================================================== --}}
        <div
            id="studentLessonPages"
            class="student-lesson-pages"
        >

            @foreach($lesson->pages as $index => $page)

                @php

                    $pageCompletion =
                        $pageCompletions->get($page->id);

                    $pagePassed =
                        $pageCompletion &&
                        $pageCompletion->passed === true;

                    $pageUnlocked =
                        $page->is_unlocked ?? false;

                    $activityType =
                        $page->activity_type ?? 'reading';

                    $pageQuestions =
                        $lesson->questions
                            ->where('type', 'quick_quiz')
                            ->where('lesson_page_id', $page->id)
                            ->sortBy('question_number')
                            ->values();

                @endphp


                {{-- =================================================
                     LOCKED TOPIC
                ================================================== --}}
                @if(!$pageUnlocked)

                    <section
                        class="student-lesson-page student-lesson-page-locked"
                        data-page="{{ $index + 1 }}"
                        data-page-id="{{ $page->id }}"
                        data-activity-type="{{ $activityType }}"
                        data-unlocked="false"
                        data-completed="false"
                        style="display:none;"
                    >

                        <div class="student-topic-locked-box">

                            <div class="student-topic-locked-icon">
                                <i class="fas fa-lock"></i>
                            </div>

                            <h3>
                                Topic {{ $index + 1 }} is Locked
                            </h3>

                            <p>
                                Complete the previous topic to unlock
                                this topic.
                            </p>

                        </div>

                    </section>

                    @continue

                @endif


                {{-- =================================================
                     UNLOCKED TOPIC
                ================================================== --}}
                <section
                    class="student-lesson-page"
                    data-page="{{ $index + 1 }}"
                    data-page-id="{{ $page->id }}"
                    data-activity-type="{{ $activityType }}"
                    data-unlocked="true"
                    data-completed="{{ $pagePassed ? 'true' : 'false' }}"
                    style="display:none;"
                >

                    {{-- PAGE HEADER --}}

                    <div class="student-page-header">

                        <div>

                            <div class="student-page-number">
                                Topic {{ $index + 1 }}
                            </div>


                            {{-- ACTIVITY BADGE --}}

                            <div class="student-activity-badge">

                                @if($activityType === 'quiz')

                                    <i class="fas fa-circle-question"></i>
                                    Knowledge Check

                                @elseif($activityType === 'coding')

                                    <i class="fas fa-code"></i>
                                    Coding Activity

                                @else

                                    <i class="fas fa-book-open"></i>
                                    Reading

                                @endif

                            </div>

                        </div>


                        @if($pagePassed)

                            <div class="student-page-complete-badge">

                                <i class="fas fa-check-circle"></i>

                                Completed

                            </div>

                        @endif

                    </div>


                    <h2 class="student-page-title">
                        {{ $page->title }}
                    </h2>


                    {{-- =================================================
                         CONTENT
                    ================================================== --}}
                    <div class="student-page-content">

                        {!! nl2br(e($page->content)) !!}

                    </div>


                    {{-- =================================================
                         READING ACTIVITY
                    ================================================== --}}
                    @if($activityType === 'reading')

                        <div class="student-reading-activity">

                            <div class="student-reading-activity-icon">
                                <i class="fas fa-book-open"></i>
                            </div>

                            <div class="student-reading-activity-content">

                                <span class="student-section-eyebrow">
                                    READING ACTIVITY
                                </span>

                                @if($pagePassed)

                                    <strong>
                                        Topic Completed
                                    </strong>

                                    <p>
                                        You have completed this reading topic.
                                    </p>

                                @else

                                    <strong>
                                        Keep Learning
                                    </strong>

                                    <p>
                                        Read this topic, then select Complete Activity
                                        when you are ready to continue.
                                    </p>

                                @endif

                            </div>

                        </div>


                        {{-- MANUAL READING COMPLETION --}}

                        @if(!$pagePassed)

                            <form
                                method="POST"
                                action="{{ route(
                                    'lessons.reading.complete',
                                    [$lesson->id, $page->id]
                                ) }}"
                                class="student-reading-complete-form"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="student-check-answers-button"
                                >
                                    <i class="fas fa-check-circle"></i>
                                    Complete Activity
                                </button>
                            </form>

                        @endif

                    @endif


                    {{-- =================================================
                         CODING ACTIVITY
                    ================================================== --}}
                    @if($activityType === 'coding')

                        <div class="student-coding-activity">

                            <div class="student-coding-activity-icon">
                                <i class="fas fa-code"></i>
                            </div>

                            <div class="student-coding-activity-content">

                                <span class="student-section-eyebrow">
                                    CODING ACTIVITY
                                </span>

                                <h3>
                                    Try It Yourself
                                </h3>

                                <p>
                                    Complete the coding activity to
                                    continue to the next topic.
                                </p>

                                @if($pagePassed)

                                    <div class="student-coding-completed">

                                        <i class="fas fa-check-circle"></i>

                                        Coding activity completed.

                                    </div>

                                @else

                                    <div class="student-coding-placeholder">

                                        <i class="fas fa-terminal"></i>

                                        <span>
                                            Coding activity integration
                                            will be connected here.
                                        </span>

                                    </div>

                                @endif

                            </div>

                        </div>

                    @endif


                    {{-- =================================================
                         QUICK CHECK
                    ================================================== --}}
                    @if($activityType === 'quiz' && $pageQuestions->count())

                        <div class="student-quick-quiz">

                            <div class="student-quick-quiz-header">

                                <div class="student-quick-quiz-icon">
                                    <i class="fas fa-circle-question"></i>
                                </div>

                                <div>

                                    <span class="student-section-eyebrow">
                                        QUICK CHECK
                                    </span>

                                    <h3>
                                        Check Your Understanding
                                    </h3>

                                    <p>
                                        Answer the question below to
                                        unlock the next topic.
                                    </p>

                                </div>

                            </div>


                            {{-- PREVIOUS FAILED SCORE --}}

                            @if($pageCompletion && !$pagePassed)

                                <div class="student-quiz-previous-score">

                                    <i class="fas fa-circle-info"></i>

                                    Your previous score was

                                    <strong>
                                        {{ $pageCompletion->quiz_score }}%
                                    </strong>.

                                    You need

                                    <strong>
                                        {{ $passingScore }}%
                                    </strong>

                                    to pass.

                                </div>

                            @endif


                            {{-- PASSED --}}

                            @if($pagePassed)

                                <div class="student-quiz-completed">

                                    <div class="student-quiz-completed-icon">
                                        <i class="fas fa-check"></i>
                                    </div>

                                    <div>

                                        <strong>
                                            Quick Check Passed
                                        </strong>

                                        <span>
                                            You scored
                                            {{ $pageCompletion->quiz_score }}%.
                                            This topic is complete.
                                        </span>

                                    </div>

                                </div>

                            @else

                                {{-- QUIZ FORM --}}

                                <form
                                    method="POST"
                                    action="{{ route(
                                        'lessons.quick-quiz.submit',
                                        [$lesson->id, $page->id]
                                    ) }}"
                                    class="student-quick-quiz-form"
                                >

                                    @csrf


                                    @foreach($pageQuestions as $question)

                                        <div class="student-quiz-question">

                                            <div class="student-quiz-question-number">
                                                Question {{ $loop->iteration }}
                                            </div>

                                            <h4>
                                                {{ $question->question }}
                                            </h4>


                                            <div class="student-quiz-options">

                                                {{-- A --}}

                                                <label class="student-quiz-option">

                                                    <input
                                                        type="radio"
                                                        name="answers[{{ $question->id }}]"
                                                        value="a"
                                                        required
                                                    >

                                                    <span class="student-quiz-option-letter">
                                                        A
                                                    </span>

                                                    <span>
                                                        {{ $question->option_a }}
                                                    </span>

                                                </label>


                                                {{-- B --}}

                                                <label class="student-quiz-option">

                                                    <input
                                                        type="radio"
                                                        name="answers[{{ $question->id }}]"
                                                        value="b"
                                                        required
                                                    >

                                                    <span class="student-quiz-option-letter">
                                                        B
                                                    </span>

                                                    <span>
                                                        {{ $question->option_b }}
                                                    </span>

                                                </label>


                                                {{-- C --}}

                                                <label class="student-quiz-option">

                                                    <input
                                                        type="radio"
                                                        name="answers[{{ $question->id }}]"
                                                        value="c"
                                                        required
                                                    >

                                                    <span class="student-quiz-option-letter">
                                                        C
                                                    </span>

                                                    <span>
                                                        {{ $question->option_c }}
                                                    </span>

                                                </label>


                                                {{-- D --}}

                                                <label class="student-quiz-option">

                                                    <input
                                                        type="radio"
                                                        name="answers[{{ $question->id }}]"
                                                        value="d"
                                                        required
                                                    >

                                                    <span class="student-quiz-option-letter">
                                                        D
                                                    </span>

                                                    <span>
                                                        {{ $question->option_d }}
                                                    </span>

                                                </label>

                                            </div>

                                        </div>

                                    @endforeach


                                    <div class="student-quiz-actions">

                                        <button
                                            type="submit"
                                            class="student-check-answers-button"
                                        >

                                            <i class="fas fa-check"></i>

                                            Check Answers

                                        </button>

                                    </div>

                                </form>

                            @endif

                        </div>

                    @endif


                </section>

            @endforeach

        </div>


        {{-- =====================================================
             TOPIC NAVIGATION
        ====================================================== --}}
        @if($lesson->pages->count())

            <div class="student-page-navigation">

                <button
                    type="button"
                    id="studentPreviousButton"
                    class="student-navigation-button secondary"
                    onclick="previousStudentLessonPage()"
                >

                    <i class="fas fa-arrow-left"></i>

                    <span>Previous Topic</span>

                </button>


                <div
                    id="studentPageDots"
                    class="student-page-dots"
                ></div>


                <button
                    type="button"
                    id="studentNextButton"
                    class="student-navigation-button"
                    onclick="nextStudentLessonPage()"
                >

                    <span>Next Topic</span>

                    <i class="fas fa-arrow-right"></i>

                </button>

            </div>

        @endif


        {{-- =====================================================
             SUMMATIVE ASSESSMENT
        ====================================================== --}}
        <div class="student-assessment-section">

            @if(!$assessmentUnlocked)

                {{-- LOCKED --}}

                <div class="student-assessment-locked">

                    <div class="student-assessment-locked-icon">
                        <i class="fas fa-lock"></i>
                    </div>

                    <div>

                        <span class="student-section-eyebrow">
                            FINAL ASSESSMENT
                        </span>

                        <h3>
                            Summative Assessment Locked
                        </h3>

                        <p>
                            Complete every topic before taking the
                            summative assessment.
                        </p>

                    </div>

                </div>

            @else

                {{-- UNLOCKED --}}

                <div class="student-assessment-header">

                    <div class="student-assessment-icon">
                        <i class="fas fa-award"></i>
                    </div>

                    <div>

                        <span class="student-section-eyebrow">
                            FINAL ASSESSMENT
                        </span>

                        <h2>
                            Summative Assessment
                        </h2>

                        <p>
                            You must score at least
                            <strong>{{ $passingScore }}%</strong>
                            to complete this lesson.
                        </p>

                    </div>

                </div>


                {{-- LATEST RESULT --}}

                @if($latestAssessment)

                    @if($assessmentPassed)

                        <div class="student-assessment-result passed">

                            <div class="student-assessment-result-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>

                            <div>

                                <strong>
                                    Assessment Passed
                                </strong>

                                <span>
                                    Your score:
                                    {{ $latestAssessment->score }}%
                                </span>

                            </div>

                        </div>

                    @else

                        <div class="student-assessment-result failed">

                            <div class="student-assessment-result-icon">
                                <i class="fas fa-circle-xmark"></i>
                            </div>

                            <div>

                                <strong>
                                    Assessment Not Passed
                                </strong>

                                <span>
                                    Your latest score:
                                    {{ $latestAssessment->score }}%.
                                    Required:
                                    {{ $passingScore }}%.
                                </span>

                            </div>

                        </div>

                    @endif

                @endif


                {{-- =================================================
                     LESSON COMPLETE
                ================================================== --}}
                @if($isCompleted && $assessmentPassed)

                    <div class="student-lesson-complete">

                        <div class="student-lesson-complete-icon">
                            <i class="fas fa-trophy"></i>
                        </div>

                        <div class="student-lesson-complete-content">

                            <span class="student-section-eyebrow">
                                LESSON COMPLETE
                            </span>

                            <h3>
                                Congratulations!
                            </h3>

                            <p>
                                You successfully completed
                                <strong>{{ $lesson->title }}</strong>
                                by passing the summative assessment.
                            </p>

                            <div class="student-exercise-unlocked">

                                <i class="fas fa-unlock"></i>

                                <span>
                                    Your corresponding exercise
                                    is now unlocked.
                                </span>

                            </div>

                            <a
                                href="{{ route('lessons') }}"
                                class="student-return-lessons-button"
                            >

                                <i class="fas fa-arrow-left"></i>

                                Back to Lessons

                            </a>

                        </div>

                    </div>

                @else

                    {{-- =================================================
                         ASSESSMENT QUESTIONS
                    ================================================== --}}

                    @php

                        $summativeQuestions =
                            $lesson->questions
                                ->where('type', 'summative')
                                ->sortBy('question_number')
                                ->values();

                    @endphp


                    @if($summativeQuestions->count())

                        <form
                            method="POST"
                            action="{{ route(
                                'lessons.assessment.submit',
                                $lesson->id
                            ) }}"
                            id="studentAssessmentForm"
                            class="student-assessment-form"
                        >

                            @csrf


                            @foreach($summativeQuestions as $question)

                                <div class="student-assessment-question">

                                    <div class="student-assessment-question-number">
                                        Question {{ $loop->iteration }}
                                    </div>

                                    <h4>
                                        {{ $question->question }}
                                    </h4>


                                    <div class="student-assessment-options">

                                        <label class="student-assessment-option">

                                            <input
                                                type="radio"
                                                name="answers[{{ $question->id }}]"
                                                value="a"
                                                required
                                            >

                                            <span class="student-assessment-letter">
                                                A
                                            </span>

                                            <span>
                                                {{ $question->option_a }}
                                            </span>

                                        </label>


                                        <label class="student-assessment-option">

                                            <input
                                                type="radio"
                                                name="answers[{{ $question->id }}]"
                                                value="b"
                                                required
                                            >

                                            <span class="student-assessment-letter">
                                                B
                                            </span>

                                            <span>
                                                {{ $question->option_b }}
                                            </span>

                                        </label>


                                        <label class="student-assessment-option">

                                            <input
                                                type="radio"
                                                name="answers[{{ $question->id }}]"
                                                value="c"
                                                required
                                            >

                                            <span class="student-assessment-letter">
                                                C
                                            </span>

                                            <span>
                                                {{ $question->option_c }}
                                            </span>

                                        </label>


                                        <label class="student-assessment-option">

                                            <input
                                                type="radio"
                                                name="answers[{{ $question->id }}]"
                                                value="d"
                                                required
                                            >

                                            <span class="student-assessment-letter">
                                                D
                                            </span>

                                            <span>
                                                {{ $question->option_d }}
                                            </span>

                                        </label>

                                    </div>

                                </div>

                            @endforeach


                            <div class="student-assessment-submit-area">

                                <div class="student-assessment-submit-info">

                                    <i class="fas fa-circle-info"></i>

                                    You need at least

                                    <strong>
                                        {{ $passingScore }}%
                                    </strong>

                                    to pass.

                                </div>


                                <button
                                    type="submit"
                                    class="student-submit-assessment-button"
                                    id="studentAssessmentSubmitButton"
                                >

                                    <i class="fas fa-paper-plane"></i>

                                    Submit Assessment

                                </button>

                            </div>

                        </form>

                    @else

                        <div class="student-empty-state">

                            <i class="fas fa-clipboard-question"></i>

                            <h3>
                                Assessment Not Available
                            </h3>

                            <p>
                                This lesson does not have a
                                summative assessment yet.
                            </p>

                        </div>

                    @endif

                @endif

            @endif

        </div>

    </div>

</div>


{{-- =============================================================
     STYLES
============================================================= --}}
<style>

.student-lesson-container {
    width: 100%;
    max-width: 1400px;
    margin: 0 auto;
    padding-bottom: 40px;
}

.student-lesson-header {
    margin-bottom: 20px;
}

.student-lesson-header-left {
    display: flex;
    align-items: flex-start;
    gap: 20px;
}

.student-back-button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #9ca3af;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.2s ease;
}

.student-back-button:hover {
    color: #60a5fa;
}

.student-lesson-heading {
    flex: 1;
}

.student-lesson-heading-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
}

.student-lesson-heading h1 {
    margin: 0;
    color: #f9fafb;
    font-size: 28px;
    font-weight: 700;
}

.student-lesson-difficulty,
.student-lesson-completed-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
}

.student-lesson-difficulty {
    background: rgba(37, 99, 235, 0.12);
    color: #60a5fa;
}

.student-lesson-completed-badge {
    background: rgba(16, 185, 129, 0.12);
    color: #34d399;
}

.student-lesson-card {
    padding: 0 !important;
    overflow: hidden;
}

.student-lesson-intro {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 28px;
    border-bottom: 1px solid #273244;
}

.student-lesson-intro-icon {
    width: 52px;
    height: 52px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(37, 99, 235, 0.12);
    color: #60a5fa;
    font-size: 21px;
    flex-shrink: 0;
}

.student-lesson-intro-content h2 {
    margin: 0 0 5px;
    color: #f9fafb;
    font-size: 21px;
}

.student-lesson-intro-content p {
    margin: 0;
    color: #9ca3af;
    line-height: 1.6;
}


/* =============================================================
   ALERTS
============================================================= */

.student-alert {
    margin: 22px 28px 0;
    padding: 14px 16px;
    border-radius: 8px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 14px;
    line-height: 1.5;
}

.student-alert-success {
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.25);
    color: #6ee7b7;
}

.student-alert-error {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.25);
    color: #fca5a5;
}


/* =============================================================
   LEARNING PATH
============================================================= */

.student-learning-path {
    margin: 28px;
    padding: 22px;
    border: 1px solid #273244;
    border-radius: 12px;
    background: #111827;
}

.student-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 24px;
}

.student-section-eyebrow {
    display: block;
    margin-bottom: 5px;
    color: #6b7280;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}

.student-section-heading h3 {
    margin: 0;
    color: #f3f4f6;
    font-size: 17px;
}

.student-section-heading h3 i {
    margin-right: 7px;
    color: #60a5fa;
}

.student-path-progress {
    color: #9ca3af;
    font-size: 13px;
}

.student-learning-path-list {
    display: flex;
    align-items: stretch;
    gap: 0;
}

.student-learning-path-item {
    flex: 1;
    min-width: 0;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px;
    border: 1px solid #273244;
    border-radius: 10px;
    background: #172033;
    transition: all 0.2s ease;
}

.student-learning-path-item.current {
    border-color: rgba(37, 99, 235, 0.55);
    background: rgba(37, 99, 235, 0.08);
}

.student-learning-path-item.completed {
    border-color: rgba(16, 185, 129, 0.3);
}

.student-learning-path-item.locked {
    opacity: 0.6;
}

.student-learning-path-icon {
    width: 34px;
    height: 34px;
    min-width: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #273244;
    color: #9ca3af;
    font-size: 12px;
    font-weight: 700;
}

.student-learning-path-item.current .student-learning-path-icon {
    background: #2563eb;
    color: white;
}

.student-learning-path-item.completed .student-learning-path-icon {
    background: #059669;
    color: white;
}

.student-learning-path-item.locked .student-learning-path-icon {
    background: #1f2937;
    color: #6b7280;
}

.student-learning-path-content {
    min-width: 0;
}

.student-learning-path-label {
    display: block;
    margin-bottom: 3px;
    color: #6b7280;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.student-learning-path-title {
    display: block;
    color: #e5e7eb;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.4;
}

.student-learning-path-activity {
    display: block;
    margin-top: 5px;
    color: #9ca3af;
    font-size: 10px;
}

.student-learning-path-activity i {
    margin-right: 4px;
    color: #60a5fa;
}

.student-learning-path-status {
    display: block;
    margin-top: 4px;
    color: #6b7280;
    font-size: 11px;
}

.student-learning-path-item.current .student-learning-path-status {
    color: #60a5fa;
}

.student-learning-path-item.completed .student-learning-path-status {
    color: #34d399;
}

.student-learning-path-connector {
    width: 25px;
    height: 2px;
    align-self: center;
    background: #273244;
    flex-shrink: 0;
}

.student-learning-path-connector.completed {
    background: #059669;
}


/* =============================================================
   TOPIC PROGRESS
============================================================= */

.student-topic-progress {
    margin: 0 28px 25px;
}

.student-topic-progress-header {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 12px;
    color: #6b7280;
    font-size: 12px;
}

.student-topic-progress-header strong {
    color: #d1d5db;
}

#studentCurrentPageTitle {
    color: #9ca3af;
}

.student-topic-progress-bar {
    display: flex;
    align-items: center;
    gap: 8px;
}

.student-topic-dot {
    width: 30px;
    height: 30px;
    border: 1px solid #374151;
    border-radius: 50%;
    background: #172033;
    color: #9ca3af;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
}

.student-topic-dot:hover:not(.locked) {
    border-color: #60a5fa;
    color: #60a5fa;
}

.student-topic-dot.completed {
    background: #059669;
    border-color: #059669;
    color: white;
}

.student-topic-dot.locked {
    cursor: not-allowed;
    opacity: 0.45;
}

.student-topic-dot.active {
    background: #2563eb;
    border-color: #2563eb;
    color: white;
}


/* =============================================================
   TOPIC CONTENT
============================================================= */

.student-lesson-pages {
    padding: 0 28px;
}

.student-lesson-page {
    padding: 10px 0 30px;
}

.student-page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 10px;
}

.student-page-number {
    color: #60a5fa;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.student-page-complete-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #34d399;
    font-size: 12px;
    font-weight: 600;
}

.student-page-title {
    margin: 0 0 22px;
    color: #f9fafb;
    font-size: 25px;
    line-height: 1.35;
}

.student-page-content {
    color: #d1d5db;
    font-size: 15px;
    line-height: 1.85;
    white-space: normal;
}

.student-page-content br {
    line-height: 2;
}


/* =============================================================
   ACTIVITY BADGE
============================================================= */

.student-activity-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 6px;
    padding: 5px 9px;
    border-radius: 6px;
    background: rgba(37, 99, 235, 0.1);
    color: #60a5fa;
    font-size: 10px;
    font-weight: 600;
}

.student-activity-badge i {
    font-size: 10px;
}


/* =============================================================
   READING ACTIVITY
============================================================= */

.student-reading-activity {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-top: 35px;
    padding: 18px;
    border: 1px solid rgba(37, 99, 235, 0.25);
    border-radius: 10px;
    background: rgba(37, 99, 235, 0.06);
}

.student-reading-activity-icon {
    width: 40px;
    height: 40px;
    min-width: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: rgba(37, 99, 235, 0.12);
    color: #60a5fa;
}

.student-reading-activity-content strong {
    display: block;
    margin-bottom: 4px;
    color: #e5e7eb;
    font-size: 14px;
}

.student-reading-activity-content p {
    margin: 0;
    color: #9ca3af;
    font-size: 12px;
}

.student-reading-saving {
    display: block;
    margin-top: 9px;
    color: #60a5fa;
    font-size: 11px;
}

.student-reading-complete-form {
    display: none;
}


/* =============================================================
   CODING ACTIVITY
============================================================= */

.student-coding-activity {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-top: 35px;
    padding: 20px;
    border: 1px solid rgba(124, 58, 237, 0.25);
    border-radius: 10px;
    background: rgba(124, 58, 237, 0.06);
}

.student-coding-activity-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: rgba(124, 58, 237, 0.12);
    color: #a78bfa;
}

.student-coding-activity-content {
    flex: 1;
}

.student-coding-activity-content h3 {
    margin: 0 0 5px;
    color: #e5e7eb;
    font-size: 16px;
}

.student-coding-activity-content > p {
    margin: 0 0 14px;
    color: #9ca3af;
    font-size: 13px;
}

.student-coding-placeholder {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 12px;
    border-radius: 7px;
    background: #111827;
    color: #6b7280;
    font-size: 12px;
}

.student-coding-placeholder i {
    color: #a78bfa;
}

.student-coding-completed {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #34d399;
    font-size: 12px;
}


/* =============================================================
   TOPIC POINTS
============================================================= */

.student-topic-points {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-top: 16px;
    color: #9ca3af;
    font-size: 11px;
}

.student-topic-points i {
    color: #fbbf24;
}

.student-topic-points strong {
    color: #d1d5db;
}


/* =============================================================
   LOCKED TOPIC
============================================================= */

.student-topic-locked-box {
    min-height: 260px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    text-align: center;
    padding: 40px;
    border: 1px dashed #374151;
    border-radius: 12px;
    background: #111827;
}

.student-topic-locked-icon {
    width: 58px;
    height: 58px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 18px;
    border-radius: 50%;
    background: #1f2937;
    color: #6b7280;
    font-size: 20px;
}

.student-topic-locked-box h3 {
    margin: 0 0 8px;
    color: #d1d5db;
    font-size: 18px;
}

.student-topic-locked-box p {
    max-width: 480px;
    margin: 0;
    color: #6b7280;
    line-height: 1.6;
}


/* =============================================================
   QUICK QUIZ
============================================================= */

.student-quick-quiz {
    margin-top: 35px;
    padding: 24px;
    border: 1px solid #273244;
    border-radius: 12px;
    background: #111827;
}

.student-quick-quiz-header {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 22px;
}

.student-quick-quiz-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: rgba(37, 99, 235, 0.12);
    color: #60a5fa;
}

.student-quick-quiz-header h3 {
    margin: 0 0 5px;
    color: #f3f4f6;
    font-size: 17px;
}

.student-quick-quiz-header p {
    margin: 0;
    color: #6b7280;
    font-size: 13px;
}

.student-quiz-previous-score {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
    padding: 12px 14px;
    border-radius: 8px;
    background: rgba(245, 158, 11, 0.08);
    border: 1px solid rgba(245, 158, 11, 0.2);
    color: #fbbf24;
    font-size: 13px;
}

.student-quiz-completed {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 15px;
    border-radius: 9px;
    background: rgba(16, 185, 129, 0.08);
    border: 1px solid rgba(16, 185, 129, 0.22);
}

.student-quiz-completed-icon {
    width: 34px;
    height: 34px;
    min-width: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #059669;
    color: white;
    font-size: 13px;
}

.student-quiz-completed strong,
.student-quiz-completed span {
    display: block;
}

.student-quiz-completed strong {
    margin-bottom: 3px;
    color: #6ee7b7;
    font-size: 14px;
}

.student-quiz-completed span {
    color: #9ca3af;
    font-size: 12px;
}

.student-quiz-question {
    padding: 20px 0;
    border-top: 1px solid #273244;
}

.student-quiz-question-number {
    margin-bottom: 8px;
    color: #6b7280;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
}

.student-quiz-question h4 {
    margin: 0 0 17px;
    color: #e5e7eb;
    font-size: 15px;
    line-height: 1.6;
}

.student-quiz-options {
    display: grid;
    gap: 9px;
}

.student-quiz-option {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 14px;
    border: 1px solid #273244;
    border-radius: 8px;
    background: #172033;
    color: #d1d5db;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.student-quiz-option:hover {
    border-color: #3b82f6;
    background: rgba(37, 99, 235, 0.05);
}

.student-quiz-option input {
    margin: 0;
    accent-color: #2563eb;
}

.student-quiz-option-letter {
    width: 25px;
    height: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    background: #273244;
    color: #9ca3af;
    font-size: 11px;
    font-weight: 700;
}

.student-quiz-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 20px;
}

.student-check-answers-button,
.student-submit-assessment-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 17px;
    border: 0;
    border-radius: 7px;
    background: #2563eb;
    color: white;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.student-check-answers-button:hover,
.student-submit-assessment-button:hover {
    background: #1d4ed8;
}


/* =============================================================
   NAVIGATION
============================================================= */

.student-page-navigation {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin: 10px 28px 35px;
    padding-top: 22px;
    border-top: 1px solid #273244;
}

.student-navigation-button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 15px;
    border: 1px solid #2563eb;
    border-radius: 7px;
    background: #2563eb;
    color: white;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.student-navigation-button.secondary {
    border-color: #374151;
    background: #172033;
    color: #d1d5db;
}

.student-navigation-button:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

.student-page-dots {
    display: flex;
    align-items: center;
    gap: 6px;
}


/* =============================================================
   ASSESSMENT
============================================================= */

.student-assessment-section {
    margin: 0 28px 28px;
    padding-top: 25px;
    border-top: 1px solid #273244;
}

.student-assessment-locked {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 22px;
    border: 1px dashed #374151;
    border-radius: 11px;
    background: #111827;
}

.student-assessment-locked-icon {
    width: 48px;
    height: 48px;
    min-width: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #1f2937;
    color: #6b7280;
}

.student-assessment-locked h3 {
    margin: 0 0 5px;
    color: #d1d5db;
    font-size: 17px;
}

.student-assessment-locked p {
    margin: 0;
    color: #6b7280;
    font-size: 13px;
    line-height: 1.5;
}

.student-assessment-header {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 20px;
}

.student-assessment-icon {
    width: 46px;
    height: 46px;
    min-width: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: rgba(37, 99, 235, 0.12);
    color: #60a5fa;
}

.student-assessment-header h2 {
    margin: 0 0 5px;
    color: #f3f4f6;
    font-size: 20px;
}

.student-assessment-header p {
    margin: 0;
    color: #9ca3af;
    font-size: 13px;
}

.student-assessment-result {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    padding: 14px;
    border-radius: 8px;
}

.student-assessment-result.passed {
    background: rgba(16, 185, 129, 0.08);
    border: 1px solid rgba(16, 185, 129, 0.2);
}

.student-assessment-result.failed {
    background: rgba(239, 68, 68, 0.08);
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.student-assessment-result-icon {
    font-size: 19px;
}

.student-assessment-result.passed .student-assessment-result-icon {
    color: #34d399;
}

.student-assessment-result.failed .student-assessment-result-icon {
    color: #f87171;
}

.student-assessment-result strong,
.student-assessment-result span {
    display: block;
}

.student-assessment-result strong {
    margin-bottom: 3px;
    color: #e5e7eb;
    font-size: 13px;
}

.student-assessment-result span {
    color: #9ca3af;
    font-size: 12px;
}

.student-assessment-question {
    padding: 20px 0;
    border-top: 1px solid #273244;
}

.student-assessment-question-number {
    margin-bottom: 8px;
    color: #6b7280;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
}

.student-assessment-question h4 {
    margin: 0 0 16px;
    color: #e5e7eb;
    font-size: 15px;
    line-height: 1.6;
}

.student-assessment-options {
    display: grid;
    gap: 9px;
}

.student-assessment-option {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 14px;
    border: 1px solid #273244;
    border-radius: 8px;
    background: #172033;
    color: #d1d5db;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.student-assessment-option:hover {
    border-color: #3b82f6;
    background: rgba(37, 99, 235, 0.05);
}

.student-assessment-option input {
    margin: 0;
    accent-color: #2563eb;
}

.student-assessment-letter {
    width: 25px;
    height: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    background: #273244;
    color: #9ca3af;
    font-size: 11px;
    font-weight: 700;
}

.student-assessment-submit-area {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #273244;
}

.student-assessment-submit-info {
    color: #6b7280;
    font-size: 12px;
}

.student-assessment-submit-info i {
    margin-right: 5px;
}

.student-assessment-submit-info strong {
    color: #d1d5db;
}


/* =============================================================
   COMPLETE
============================================================= */

.student-lesson-complete {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    padding: 25px;
    border: 1px solid rgba(16, 185, 129, 0.25);
    border-radius: 12px;
    background: rgba(16, 185, 129, 0.06);
}

.student-lesson-complete-icon {
    width: 58px;
    height: 58px;
    min-width: 58px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #059669;
    color: white;
    font-size: 23px;
}

.student-lesson-complete-content h3 {
    margin: 0 0 7px;
    color: #6ee7b7;
    font-size: 21px;
}

.student-lesson-complete-content p {
    margin: 0 0 15px;
    color: #9ca3af;
    line-height: 1.6;
}

.student-exercise-unlocked {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 17px;
    padding: 11px 13px;
    border-radius: 7px;
    background: rgba(16, 185, 129, 0.08);
    color: #6ee7b7;
    font-size: 12px;
}

.student-return-lessons-button {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 13px;
    border: 1px solid #374151;
    border-radius: 7px;
    background: #172033;
    color: #d1d5db;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
}


/* =============================================================
   EMPTY STATE
============================================================= */

.student-empty-state {
    padding: 45px 20px;
    text-align: center;
    border: 1px dashed #374151;
    border-radius: 10px;
}

.student-empty-state > i {
    margin-bottom: 15px;
    color: #6b7280;
    font-size: 28px;
}

.student-empty-state h3 {
    margin: 0 0 7px;
    color: #d1d5db;
    font-size: 17px;
}

.student-empty-state p {
    margin: 0;
    color: #6b7280;
    font-size: 13px;
}


/* =============================================================
   RESPONSIVE
============================================================= */

@media (max-width: 900px) {

    .student-learning-path-list {
        flex-direction: column;
        gap: 8px;
    }

    .student-learning-path-item {
        width: 100%;
    }

    .student-learning-path-connector {
        width: 2px;
        height: 15px;
        margin-left: 30px;
    }

}

@media (max-width: 768px) {

    .student-lesson-heading h1 {
        font-size: 23px;
    }

    .student-lesson-header-left {
        flex-direction: column;
        gap: 12px;
    }

    .student-lesson-intro {
        padding: 22px;
    }

    .student-learning-path,
    .student-alert {
        margin-left: 20px;
        margin-right: 20px;
    }

    .student-topic-progress {
        margin-left: 20px;
        margin-right: 20px;
    }

    .student-lesson-pages {
        padding-left: 20px;
        padding-right: 20px;
    }

    .student-assessment-section {
        margin-left: 20px;
        margin-right: 20px;
    }

    .student-page-navigation {
        margin-left: 20px;
        margin-right: 20px;
    }

    .student-assessment-submit-area {
        align-items: stretch;
        flex-direction: column;
    }

    .student-submit-assessment-button {
        width: 100%;
    }

}

@media (max-width: 480px) {

    .student-lesson-heading h1 {
        font-size: 20px;
    }

    .student-lesson-intro {
        align-items: flex-start;
        padding: 18px;
    }

    .student-lesson-intro-icon {
        width: 44px;
        height: 44px;
        font-size: 18px;
    }

    .student-lesson-intro-content h2 {
        font-size: 18px;
    }

    .student-learning-path {
        margin: 18px;
        padding: 16px;
    }

    .student-topic-progress {
        margin-left: 18px;
        margin-right: 18px;
    }

    .student-lesson-pages {
        padding-left: 18px;
        padding-right: 18px;
    }

    .student-page-title {
        font-size: 21px;
    }

    .student-page-content {
        font-size: 14px;
    }

    .student-quick-quiz {
        padding: 17px;
    }

    .student-assessment-section {
        margin-left: 18px;
        margin-right: 18px;
    }

    .student-page-navigation {
        margin-left: 18px;
        margin-right: 18px;
    }

    .student-navigation-button {
        padding: 9px 11px;
    }

    .student-page-dots {
        display: none;
    }

    .student-lesson-complete {
        flex-direction: column;
    }

}

</style>


{{-- =============================================================
     JAVASCRIPT
============================================================= --}}
<script>

let currentStudentLessonPage = 1;


/*
 * -------------------------------------------------------------
 * GET PAGES
 * -------------------------------------------------------------
 */
function getStudentLessonPages() {

    return Array.from(
        document.querySelectorAll(
            '#studentLessonPages .student-lesson-page[data-unlocked="true"]'
        )
    );
}


/*
 * -------------------------------------------------------------
 * GET CURRENT PAGE
 * -------------------------------------------------------------
 */
function getCurrentStudentLessonPage() {

    return getStudentLessonPages()
        .find(
            page =>
                Number(page.dataset.page) ===
                currentStudentLessonPage
        );
}


/*
 * -------------------------------------------------------------
 * IS PAGE UNLOCKED
 * -------------------------------------------------------------
 */
function isStudentLessonPageUnlocked(page) {

    return page &&
        page.dataset.unlocked === 'true';
}


/*
 * -------------------------------------------------------------
 * IS PAGE COMPLETED
 * -------------------------------------------------------------
 */
function isStudentLessonPageCompleted(page) {

    return page &&
        page.dataset.completed === 'true';
}


/*
 * -------------------------------------------------------------
 * GO TO PAGE
 * -------------------------------------------------------------
 */
function goToStudentLessonPage(pageNumber) {

    const pages =
        getStudentLessonPages();


    const targetPage =
        pages.find(
            page =>
                Number(page.dataset.page) ===
                pageNumber
        );


    if (!targetPage) {
        return;
    }


    /*
     * Never allow navigation to a locked topic.
     */
    if (
        !isStudentLessonPageUnlocked(
            targetPage
        )
    ) {
        return;
    }


    pages.forEach(page => {

        page.style.display =
            'none';

    });


    targetPage.style.display =
        'block';


    currentStudentLessonPage =
        pageNumber;


    updateStudentLessonNavigation();


}


/*
 * -------------------------------------------------------------
 * UPDATE NAVIGATION
 * -------------------------------------------------------------
 */
function updateStudentLessonNavigation() {

    const pages =
        getStudentLessonPages();


    const currentPage =
        getCurrentStudentLessonPage();


    if (!currentPage) {
        return;
    }


    /*
     * Current topic number.
     */
    const currentNumber =
        document.getElementById(
            'studentCurrentPageNumber'
        );


    if (currentNumber) {

        currentNumber.textContent =
            currentStudentLessonPage;

    }


    /*
     * Current topic title.
     */
    const currentTitle =
        document.getElementById(
            'studentCurrentPageTitle'
        );


    if (currentTitle) {

        const title =
            currentPage.querySelector(
                '.student-page-title'
            );


        currentTitle.textContent =
            title
                ? title.textContent.trim()
                : '';

    }


    /*
     * Previous button.
     */
    const previousButton =
        document.getElementById(
            'studentPreviousButton'
        );


    if (previousButton) {

        const hasPreviousPage = pages.some(
            page =>
                Number(page.dataset.page) <
                currentStudentLessonPage
        );

        previousButton.hidden = !hasPreviousPage;
        previousButton.disabled = !hasPreviousPage;
    }


    /*
     * Next button.
     */
    const nextButton =
        document.getElementById(
            'studentNextButton'
        );


    if (nextButton) {

        const nextPage =
            pages.find(
                page =>
                    Number(page.dataset.page) ===
                    currentStudentLessonPage + 1
            );


        /*
         * Next requires:
         *
         * 1. Next topic exists
         * 2. Current topic is completed
         * 3. Next topic is unlocked
         */
        nextButton.hidden = !nextPage;

        nextButton.disabled =
            !nextPage ||
            !isStudentLessonPageCompleted(
                currentPage
            ) ||
            !isStudentLessonPageUnlocked(
                nextPage
            );

    }


    /*
     * Update top topic dots.
     */
    document.querySelectorAll(
        '.student-topic-progress-bar .student-topic-dot'
    ).forEach(dot => {

        const dotPage =
            Number(dot.dataset.pageIndex) + 1;


        dot.classList.toggle(
            'active',
            dotPage ===
            currentStudentLessonPage
        );

    });


    /*
     * Navigation dots.
     */
    const pageDots =
        document.getElementById(
            'studentPageDots'
        );


    if (pageDots) {

        pageDots.innerHTML = '';


        pages.forEach(page => {

            const dot =
                document.createElement(
                    'button'
                );


            dot.type =
                'button';


            dot.className =
                'student-topic-dot';


            if (
                Number(page.dataset.page) ===
                currentStudentLessonPage
            ) {

                dot.classList.add(
                    'active'
                );

            }


            if (
                page.dataset.completed ===
                'true'
            ) {

                dot.classList.add(
                    'completed'
                );

            }


            if (
                page.dataset.unlocked !==
                'true'
            ) {

                dot.classList.add(
                    'locked'
                );

            }


            if (
                page.dataset.completed ===
                'true'
            ) {

                dot.innerHTML =
                    '<i class="fas fa-check"></i>';

            } else {

                dot.textContent =
                    page.dataset.page;

            }


            if (
                page.dataset.unlocked ===
                'true'
            ) {

                dot.addEventListener(
                    'click',
                    () => {

                        goToStudentLessonPage(
                            Number(
                                page.dataset.page
                            )
                        );

                    }
                );

            }


            pageDots.appendChild(
                dot
            );

        });

    }

}


/*
 * -------------------------------------------------------------
 * PREVIOUS
 * -------------------------------------------------------------
 */
function previousStudentLessonPage() {

    if (
        currentStudentLessonPage <=
        1
    ) {

        return;

    }


    goToStudentLessonPage(
        currentStudentLessonPage - 1
    );

}


/*
 * -------------------------------------------------------------
 * NEXT
 * -------------------------------------------------------------
 */
function nextStudentLessonPage() {

    const currentPage =
        getCurrentStudentLessonPage();


    if (!currentPage) {
        return;
    }


    /*
     * Current topic must be completed.
     */
    if (
        !isStudentLessonPageCompleted(
            currentPage
        )
    ) {

        return;

    }


    const nextPage =
        getStudentLessonPages()
            .find(
                page =>
                    Number(page.dataset.page) ===
                    currentStudentLessonPage + 1
            );


    if (!nextPage) {
        return;
    }


    if (
        !isStudentLessonPageUnlocked(
            nextPage
        )
    ) {

        return;

    }


    goToStudentLessonPage(
        currentStudentLessonPage + 1
    );

}


/*
 * -------------------------------------------------------------
 * TOPIC DOTS
 * -------------------------------------------------------------
 */
function setupStudentTopicDots() {

    document.querySelectorAll(
        '.student-topic-progress-bar .student-topic-dot'
    ).forEach(dot => {

        if (
            dot.dataset.unlocked !==
            'true'
        ) {

            return;

        }


        dot.addEventListener(
            'click',
            function () {

                const pageIndex =
                    Number(
                        this.dataset.pageIndex
                    );


                goToStudentLessonPage(
                    pageIndex + 1
                );

            }
        );

    });

}


/*
 * -------------------------------------------------------------
 * ASSESSMENT FORM
 * -------------------------------------------------------------
 */
function setupStudentAssessmentForm() {

    const form =
        document.getElementById(
            'studentAssessmentForm'
        );


    if (!form) {
        return;
    }


    form.addEventListener(
        'submit',
        function () {

            const button =
                document.getElementById(
                    'studentAssessmentSubmitButton'
                );


            if (!button) {
                return;
            }


            button.disabled =
                true;


            button.innerHTML =
                '<i class="fas fa-spinner fa-spin"></i> Submitting...';

        }
    );

}


/*
 * -------------------------------------------------------------
 * INITIALIZE
 * -------------------------------------------------------------
 */
document.addEventListener(
    'DOMContentLoaded',
    function () {

        const pages =
            getStudentLessonPages();


        if (!pages.length) {
            return;
        }


        /*
         * Start at the first unlocked,
         * incomplete topic.
         */
        let initialPage =
            pages.find(
                page =>
                    page.dataset.unlocked ===
                        'true' &&
                    page.dataset.completed !==
                        'true'
            );


        /*
         * If everything is complete,
         * show the first topic for review.
         */
        if (!initialPage) {

            initialPage =
                pages.find(
                    page =>
                        page.dataset.unlocked ===
                        'true'
                );

        }


        if (initialPage) {

            currentStudentLessonPage =
                Number(
                    initialPage.dataset.page
                );


            goToStudentLessonPage(
                currentStudentLessonPage
            );

        }


        setupStudentTopicDots();

        setupStudentAssessmentForm();

        updateStudentLessonNavigation();

    }

);

</script>

@endsection
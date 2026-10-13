@extends('layouts.student-learning')

@section('title', $lesson->title)

@php
    /*
    |--------------------------------------------------------------------------
    | Group the lesson's pages by topic
    |--------------------------------------------------------------------------
    | lesson_pages.lesson_topic_id -> lesson_topics (LessonPage::topic()).
    | Pages keep their page_number order, so the lock order still matches the
    | controller (is_unlocked / is_completed are set there on each page).
    | Pages without a topic are grouped under "Lesson Pages".
    */
    $lessonPages = $lesson->pages;

    // Topic titles, looked up by id (works even if $lesson->pages is a
    // plain collection, which is what the controller returns).
    $topicTitles = \App\Models\LessonTopic::whereIn(
        'id',
        $lessonPages->pluck('lesson_topic_id')->filter()->unique()->values()
    )->pluck('title', 'id');

    $groups = $lessonPages->groupBy(fn ($page) => $page->lesson_topic_id ?? 0);

    $flat = [];        // every page in reading order
    $groupList = [];   // topics with their pages (for the sidebar)
    $topicNumber = 1;

    foreach ($groups as $topicId => $pagesInTopic) {
        $pagesInTopic = $pagesInTopic->values();
        $topicTitle = $topicTitles[$topicId] ?? 'Lesson Pages';
        $items = [];

        foreach ($pagesInTopic as $position => $page) {
            $entry = [
                'page'        => $page,
                'flatIndex'   => count($flat),
                'topicNumber' => $topicNumber,
                'topicTitle'  => $topicTitle,
                'position'    => $position,
                'topicCount'  => $pagesInTopic->count(),
                'completed'   => (bool) ($page->is_completed ?? false),
                'unlocked'    => (bool) ($page->is_unlocked ?? false),
            ];

            $flat[]  = $entry;
            $items[] = $entry;
        }

        $groupList[] = [
            'number'    => $topicNumber,
            'title'     => $topicTitle,
            'items'     => $items,
            'completed' => collect($items)->every(fn ($item) => $item['completed']),
        ];

        $topicNumber++;
    }

    $flatCollection = collect($flat);

    // Start on the first unlocked page that is not completed yet.
    $initialIndex =
        $flatCollection->first(fn ($e) => $e['unlocked'] && !$e['completed'])['flatIndex']
        ?? $flatCollection->first(fn ($e) => $e['unlocked'])['flatIndex']
        ?? 0;

    $totalPages     = count($flat);
    $completedPages = $flatCollection->where('completed', true)->count();

    // Summative assessment is the final step (values come from the controller).
    $assessUnlocked = (bool) ($assessmentUnlocked ?? false);
    $assessPassed   = (bool) ($assessmentPassed ?? false);

    // If every page is done and the assessment is open, start there.
    // This also applies after the assessment is PASSED, so submitting the
    // assessment keeps the student on the assessment (and its result)
    // instead of sending them back to Topic 1.
    $hasOpenPage = $flatCollection->contains(fn ($e) => $e['unlocked'] && !$e['completed']);

    if ($totalPages > 0 && !$hasOpenPage && $assessUnlocked) {
        $initialIndex = $totalPages;
    }

    $totalSteps     = $totalPages + 1;
    $completedSteps = $completedPages + ($assessPassed ? 1 : 0);
    $percentDone    = $totalSteps ? round(($completedSteps / $totalSteps) * 100) : 0;
@endphp

@section('learning-path')
    <div class="path-heading">
        <h2>Learning Path</h2>
        <p>Finish every page of a topic, in order, to complete this lesson.</p>
    </div>

    <ol class="learning-path">
        @foreach($groupList as $group)
            <li class="learning-path-item path-topic-group">
                <div class="path-topic-title {{ $group['completed'] ? 'done' : '' }}">
                    Topic {{ $group['number'] }}: {{ $group['title'] }}
                    @if($group['completed'])
                        <i class="fa-solid fa-circle-check"></i>
                    @endif
                </div>

                <ul class="path-topic-pages">
                    @foreach($group['items'] as $item)
                        @php $activity = $item['page']->activity_type ?? 'reading'; @endphp

                        <li class="learning-path-item">
                            <button
                                type="button"
                                class="learning-path-link {{ $item['completed'] ? 'completed' : '' }} {{ !$item['unlocked'] ? 'locked' : '' }}"
                                data-page-index="{{ $item['flatIndex'] }}"
                                {{ !$item['unlocked'] ? 'disabled' : '' }}
                            >
                                <span class="learning-path-icon">
                                    @if($item['completed'])
                                        <i class="fa-solid fa-check"></i>
                                    @elseif(!$item['unlocked'])
                                        <i class="fa-solid fa-lock"></i>
                                    @else
                                        {{ $item['position'] + 1 }}
                                    @endif
                                </span>

                                <span class="learning-path-label">
                                    <strong>{{ $item['page']->title }}</strong>
                                    <small>
                                        @if($activity === 'quiz')
                                            Knowledge Check
                                        @elseif($activity === 'coding')
                                            Coding Activity
                                        @else
                                            Reading
                                        @endif
                                        &middot;
                                        {{ $item['completed'] ? 'Completed' : ($item['unlocked'] ? 'Available' : 'Locked') }}
                                    </small>
                                </span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            </li>
        @endforeach

        {{-- FINAL STEP: SUMMATIVE ASSESSMENT --}}
        @if($totalPages > 0)
            <li class="learning-path-item path-topic-group">
                <div class="path-topic-title {{ $assessPassed ? 'done' : '' }}">
                    Final Step
                    @if($assessPassed)
                        <i class="fa-solid fa-circle-check"></i>
                    @endif
                </div>

                <ul class="path-topic-pages">
                    <li class="learning-path-item">
                        <button
                            type="button"
                            class="learning-path-link {{ $assessPassed ? 'completed' : '' }} {{ !$assessUnlocked ? 'locked' : '' }}"
                            data-page-index="{{ $totalPages }}"
                            {{ !$assessUnlocked ? 'disabled' : '' }}
                        >
                            <span class="learning-path-icon">
                                @if($assessPassed)
                                    <i class="fa-solid fa-check"></i>
                                @elseif(!$assessUnlocked)
                                    <i class="fa-solid fa-lock"></i>
                                @else
                                    <i class="fa-solid fa-award"></i>
                                @endif
                            </span>

                            <span class="learning-path-label">
                                <strong>Summative Assessment</strong>
                                <small>
                                    {{ $assessPassed ? 'Passed' : ($assessUnlocked ? 'Ready' : 'Locked') }}
                                </small>
                            </span>
                        </button>
                    </li>
                </ul>
            </li>
        @endif
    </ol>
@endsection

@section('learning-content')
    <div class="new-learning-page">

        {{-- Lesson heading --}}
        <div class="lesson-heading">
            <div class="lesson-heading-row">
                <div>
                    <span class="lesson-label">PHP MASTER LESSON</span>
                    <h1>{{ $lesson->title }}</h1>
                    <p>
                        {{ $lesson->description ?: 'Study each page of a topic and complete its activity before moving forward.' }}
                    </p>
                </div>

                @if($isCompleted ?? false)
                    <span class="completion-badge">
                        <i class="fa-solid fa-circle-check"></i>
                        Completed
                    </span>
                @endif
            </div>
        </div>

        {{-- Feedback messages --}}
        @if(session('success'))
            <div class="notice notice-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="notice notice-error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="notice notice-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Progress --}}
        <div class="topic-progress">
            <div class="topic-progress-top">
                <span id="topicCounter">Topic 1</span>
                <span id="topicProgressText">
                    {{ $completedSteps }} of {{ $totalSteps }} steps completed
                </span>
            </div>

            <div class="topic-progress-track">
                <div id="topicProgressFill" style="width: {{ $percentDone }}%;"></div>
            </div>
        </div>

        {{-- Page content --}}
        <section class="learning-card">
            <div id="topicPages">
                @forelse($flat as $item)
                    @php
                        $page = $item['page'];
                        $activityType = $page->activity_type ?? 'reading';

                        $pageCompletion = $pageCompletions->get($page->id);
                        $pagePassed = $pageCompletion && $pageCompletion->passed === true;

                        $pageQuestions = $lesson->questions
                            ->where('type', 'quick_quiz')
                            ->where('lesson_page_id', $page->id)
                            ->sortBy('question_number')
                            ->values();
                    @endphp

                    <article
                        class="topic-page"
                        data-page-index="{{ $item['flatIndex'] }}"
                        data-topic-number="{{ $item['topicNumber'] }}"
                        data-position="{{ $item['position'] }}"
                        data-topic-count="{{ $item['topicCount'] }}"
                        data-unlocked="{{ $item['unlocked'] ? 'true' : 'false' }}"
                        data-completed="{{ $item['completed'] ? 'true' : 'false' }}"
                        style="display:none;"
                    >
                        <span class="topic-number">
                            TOPIC {{ $item['topicNumber'] }}
                            &middot;
                            PAGE {{ $item['position'] + 1 }} OF {{ $item['topicCount'] }}
                        </span>

                        <p class="topic-name">{{ $item['topicTitle'] }}</p>

                        {{-- LOCKED PAGE: content is not rendered --}}
                        @if(!$item['unlocked'])
                            <h2>{{ $page->title }}</h2>

                            <div class="locked-box">
                                <i class="fa-solid fa-lock"></i>
                                <h3>This page is locked</h3>
                                <p>Complete the previous page to unlock it.</p>
                            </div>
                        @else
                            <h2>{{ $page->title }}</h2>

                            <div class="activity-badge">
                                @if($activityType === 'quiz')
                                    <i class="fa-solid fa-circle-question"></i> Knowledge Check
                                @elseif($activityType === 'coding')
                                    <i class="fa-solid fa-code"></i> Coding Activity
                                @else
                                    <i class="fa-solid fa-book-open"></i> Reading
                                @endif
                            </div>

                            {{-- Content is plain text, so it is escaped. If your pages
                                 contain HTML, change this to: {!! $page->content !!} --}}
                            <div class="topic-body">
                                {!! nl2br(e($page->content)) !!}
                            </div>


                            {{-- ================= READING ================= --}}
                            @if($activityType === 'reading')
                                <div class="activity-card activity-reading">
                                    <div class="activity-icon">
                                        <i class="fa-solid fa-book-open"></i>
                                    </div>

                                    <div class="activity-content">
                                        <span class="lesson-label">READING ACTIVITY</span>

                                        @if($pagePassed)
                                            <strong>Page Completed</strong>
                                            <p>You have completed this reading page.</p>
                                        @else
                                            <strong>Keep Learning</strong>
                                            <p>
                                                Read this page, then select Complete Activity
                                                when you are ready to continue.
                                            </p>

                                            <form
                                                method="POST"
                                                action="{{ route('lessons.reading.complete', [$lesson->id, $page->id]) }}"
                                            >
                                                @csrf

                                                <button type="submit" class="learning-button learning-button-primary">
                                                    <i class="fa-solid fa-circle-check"></i>
                                                    Complete Activity
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endif

                @if($activityType === 'coding')
    <div class="activity-card activity-coding">
        <div class="activity-icon">
            <i class="fa-solid fa-code"></i>
        </div>

        <div class="activity-content">
            <span class="lesson-label">CODING ACTIVITY</span>
            <strong>Try It Yourself</strong>

            <p>
                Write PHP code that follows the activity instructions.
                Submit your solution to check whether you passed.
            </p>

            @if($pagePassed)
                <div class="coding-completed">
                    <i class="fa-solid fa-circle-check"></i>
                    <strong>Passed</strong>
                </div>
            @else
                @if(session('coding_result'))
                    <div class="coding-result {{ strtolower(session('coding_result')) }}">
                        @if(session('coding_result') === 'Passed')
                            <i class="fa-solid fa-circle-check"></i>
                        @else
                            <i class="fa-solid fa-circle-xmark"></i>
                        @endif

                        <strong>{{ session('coding_result') }}</strong>
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route('lessons.coding.submit', [
                        'lesson' => $lesson->id,
                        'lessonPage' => $page->id
                    ]) }}"
                    class="coding-form"
                >
                    @csrf

                    <label for="coding-editor-{{ $page->id }}">
                        PHP Code
                    </label>

                    <textarea
                        id="coding-editor-{{ $page->id }}"
                        name="code"
                        class="coding-editor"
                        spellcheck="false"
                        required
                        maxlength="20000"
                        placeholder="Write your PHP code here..."
                    >{{ old('code') }}</textarea>

                    @error('code')
                        <p class="coding-validation-error">
                            {{ $message }}
                        </p>
                    @enderror

                    <button type="submit" class="learning-button learning-button-primary">
                        <i class="fa-solid fa-check"></i>
                        Check Code
                    </button>
                </form>
            @endif
        </div>
    </div>
@endif



                            {{-- ================= QUICK QUIZ ================= --}}
                            @if($activityType === 'quiz')
                                <section class="quick-quiz-card">
                                    <div class="quick-quiz-heading">
                                        <div class="quick-quiz-icon">
                                            <i class="fa-solid fa-circle-question"></i>
                                        </div>

                                        <div>
                                            <span class="lesson-label">QUICK CHECK</span>
                                            <h3>Check Your Understanding</h3>
                                            <p>Answer the questions to unlock the next page.</p>
                                        </div>
                                    </div>

                                    @if($pageCompletion && !$pagePassed)
                                        <div class="previous-score">
                                            <i class="fa-solid fa-circle-info"></i>
                                            Your previous score was
                                            <strong>{{ $pageCompletion->quiz_score }}%</strong>.
                                            You need <strong>{{ $passingScore }}%</strong> to pass.
                                        </div>
                                    @endif

                                    @if($pagePassed)
                                        <div class="quiz-passed">
                                            <div class="quiz-passed-icon">
                                                <i class="fa-solid fa-check"></i>
                                            </div>

                                            <div>
                                                <strong>Quick Check Passed</strong>
                                                <span>
                                                    You scored {{ $pageCompletion->quiz_score }}%.
                                                    This page is complete.
                                                </span>
                                            </div>
                                        </div>
                                    @elseif($pageQuestions->isEmpty())
                                        <div class="quiz-form-placeholder">
                                            <i class="fa-solid fa-clipboard-question"></i>
                                            <p>No quiz questions have been added to this page yet.</p>
                                        </div>
                                    @else
                                        <form
                                            method="POST"
                                            action="{{ route('lessons.quick-quiz.submit', [$lesson->id, $page->id]) }}"
                                        >
                                            @csrf

                                            @foreach($pageQuestions as $question)
                                                <div class="quiz-question">
                                                    <div class="quiz-question-number">
                                                        Question {{ $loop->iteration }}
                                                    </div>

                                                    <h4>{{ $question->question }}</h4>

                                                    <div class="quiz-options">
                                                        @foreach(['a', 'b', 'c', 'd'] as $letter)
                                                            <label class="quiz-option">
                                                                <input
                                                                    type="radio"
                                                                    name="answers[{{ $question->id }}]"
                                                                    value="{{ $letter }}"
                                                                    required
                                                                >

                                                                <span class="quiz-option-letter">
                                                                    {{ strtoupper($letter) }}
                                                                </span>

                                                                <span>{{ $question->{'option_' . $letter} }}</span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach

                                            <div class="quiz-actions">
                                                <button type="submit" class="learning-button learning-button-primary">
                                                    <i class="fa-solid fa-check"></i>
                                                    Check Answers
                                                </button>
                                            </div>
                                        </form>
                                    @endif
                                </section>
                            @endif
                        @endif
                    </article>
                @empty
                    <div class="empty-topics">
                        <i class="fa-solid fa-book-open"></i>
                        <h2>No pages available</h2>
                        <p>Pages for this lesson have not been added yet.</p>
                    </div>
                @endforelse

                {{-- ================= SUMMATIVE ASSESSMENT ================= --}}
                @if($totalPages > 0)
                    @php
                        $summativeQuestions = $lesson->questions
                            ->where('type', 'summative')
                            ->sortBy('question_number')
                            ->values();
                    @endphp

                    <article
                        class="topic-page"
                        data-page-index="{{ $totalPages }}"
                        data-final="true"
                        data-topic-number="0"
                        data-position="0"
                        data-topic-count="1"
                        data-unlocked="{{ $assessUnlocked ? 'true' : 'false' }}"
                        data-completed="{{ $assessPassed ? 'true' : 'false' }}"
                        style="display:none;"
                    >
                        <span class="topic-number">FINAL ASSESSMENT</span>

                        <h2>Summative Assessment</h2>

                        @if(!$assessUnlocked)
                            <div class="locked-box">
                                <i class="fa-solid fa-lock"></i>
                                <h3>Summative Assessment Locked</h3>
                                <p>Complete every page before taking the summative assessment.</p>
                            </div>
                        @else
                            <p class="assessment-intro">
                                You must score at least <strong>{{ $passingScore }}%</strong>
                                to complete this lesson.
                            </p>

                            {{-- Latest result --}}
                            @if($latestAssessment ?? null)
                                @if($assessPassed)
                                    <div class="assessment-result passed">
                                        <i class="fa-solid fa-circle-check"></i>
                                        <div>
                                            <strong>Assessment Passed</strong>
                                            <span>Your score: {{ $latestAssessment->score }}%</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="assessment-result failed">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                        <div>
                                            <strong>Assessment Not Passed</strong>
                                            <span>
                                                Your latest score: {{ $latestAssessment->score }}%.
                                                Required: {{ $passingScore }}%.
                                            </span>
                                        </div>
                                    </div>
                                @endif
                            @endif

                            @if(($isCompleted ?? false) && $assessPassed)
                                {{-- Lesson complete --}}
                                <div class="assessment-complete">
                                    <div class="assessment-complete-icon">
                                        <i class="fa-solid fa-trophy"></i>
                                    </div>

                                    <div>
                                        <span class="lesson-label">LESSON COMPLETE</span>
                                        <h3>Congratulations!</h3>
                                        <p>
                                            You completed <strong>{{ $lesson->title }}</strong>
                                            by passing the summative assessment.
                                        </p>
                                        <p class="assessment-unlocked-note">
                                            <i class="fa-solid fa-unlock"></i>
                                            Your corresponding exercise is now unlocked.
                                        </p>

                                        {{-- Change 'exercises.show' to your real exercise route name --}}
                                        <a href="{{ route('exercises', $lesson->id) }}" class="learning-button learning-button-primary">
                                            Go to Exercise
                                            <i class="fa-solid fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            @elseif($summativeQuestions->count())
                                <form
                                    method="POST"
                                    action="{{ route('lessons.assessment.submit', $lesson->id) }}"
                                    id="studentAssessmentForm"
                                >
                                    @csrf

                                    @foreach($summativeQuestions as $question)
                                        <div class="quiz-question">
                                            <div class="quiz-question-number">
                                                Question {{ $loop->iteration }}
                                            </div>

                                            <h4>{{ $question->question }}</h4>

                                            <div class="quiz-options">
                                                @foreach(['a', 'b', 'c', 'd'] as $letter)
                                                    <label class="quiz-option">
                                                        <input
                                                            type="radio"
                                                            name="answers[{{ $question->id }}]"
                                                            value="{{ $letter }}"
                                                            required
                                                        >

                                                        <span class="quiz-option-letter">
                                                            {{ strtoupper($letter) }}
                                                        </span>

                                                        <span>{{ $question->{'option_' . $letter} }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach

                                    <div class="assessment-submit-area">
                                        <span class="assessment-submit-info">
                                            <i class="fa-solid fa-circle-info"></i>
                                            You need at least <strong>{{ $passingScore }}%</strong> to pass.
                                        </span>

                                        <button
                                            type="submit"
                                            id="studentAssessmentSubmitButton"
                                            class="learning-button learning-button-primary"
                                        >
                                            <i class="fa-solid fa-paper-plane"></i>
                                            Submit Assessment
                                        </button>
                                    </div>
                                </form>
                            @else
                                <div class="quiz-form-placeholder">
                                    <i class="fa-solid fa-clipboard-question"></i>
                                    <p>This lesson does not have a summative assessment yet.</p>
                                </div>
                            @endif
                        @endif
                    </article>
                @endif
            </div>

            {{-- Previous / Next (hidden on the summative assessment) --}}
            @if($totalPages > 0)
                <div class="topic-navigation" id="topicNavigation">
                    <button
                        type="button"
                        id="previousTopic"
                        class="learning-button learning-button-secondary"
                        disabled
                    >
                        <i class="fa-solid fa-arrow-left"></i>
                        <span id="previousLabel">Previous</span>
                    </button>

                    <span id="navigationCount">Page 1</span>

                    <button
                        type="button"
                        id="nextTopic"
                        class="learning-button learning-button-primary"
                    >
                        <span id="nextLabel">Next</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>

                <p class="locked-hint" id="lockedHint" style="display:none;">
                    <i class="fa-solid fa-lock"></i>
                    Complete this page's activity to unlock the next page.
                </p>
            @endif
        </section>
    </div>

    <style>
        /* Sidebar: topics with their pages */
        .path-topic-group { margin-bottom: 14px; }

        .path-topic-title {
            margin: 4px 0 8px;
            color: #8194ff;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .6px;
            text-transform: uppercase;
        }

        .path-topic-title.done { color: #6ee7b7; }

        .path-topic-pages {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        /* Main lesson page */
        .new-learning-page {
            max-width: 1050px;
            margin: 0 auto;
            color: #f3f4f6;
        }

        .lesson-heading { margin-bottom: 28px; }

        .lesson-heading-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
        }

        .lesson-label,
        .topic-number {
            color: #4cc9f0;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .topic-name {
            margin: 10px 0 0;
            color: #8194ff;
            font-size: 12px;
            font-weight: 700;
        }

        .lesson-heading h1 {
            color: #f9fafb;
            font-size: clamp(27px, 3vw, 36px);
            letter-spacing: -.8px;
            line-height: 1.25;
            margin: 10px 0;
        }

        .lesson-heading p {
            color: #9ca3af;
            font-size: 14px;
            line-height: 1.8;
            margin: 0;
        }

        .completion-badge {
            background: rgba(16,185,129,.12);
            border: 1px solid rgba(16,185,129,.25);
            color: #6ee7b7;
            padding: 9px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* Notices */
        .notice {
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .notice p { margin: 4px 0; }

        .notice-success {
            color: #6ee7b7;
            background: rgba(16,185,129,.1);
            border: 1px solid rgba(16,185,129,.25);
        }

        .notice-error {
            color: #fca5a5;
            background: rgba(239,68,68,.1);
            border: 1px solid rgba(239,68,68,.25);
        }

        /* Progress */
        .topic-progress {
            margin-bottom: 20px;
            padding: 17px 20px;
            background: #171c2b;
            border: 1px solid #2b3245;
            border-radius: 13px;
        }

        .topic-progress-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            font-size: 12px;
            font-weight: 700;
            color: #cbd5e1;
        }

        .topic-progress-track {
            height: 6px;
            background: #30384b;
            border-radius: 20px;
            overflow: hidden;
        }

        #topicProgressFill {
            height: 100%;
            background: #4361ee;
            border-radius: 20px;
            transition: width .3s ease;
        }

        /* Lesson card */
        .learning-card {
            background: #171c2b;
            border: 1px solid #2b3245;
            border-radius: 16px;
            padding: clamp(22px, 4vw, 38px);
            margin-bottom: 24px;
            box-shadow: 0 8px 28px rgba(0,0,0,.12);
        }

        .topic-page h2 {
            color: #f9fafb;
            font-size: clamp(23px, 3vw, 29px);
            line-height: 1.4;
            margin: 8px 0 14px;
        }

        .activity-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 22px;
            padding: 5px 10px;
            border-radius: 6px;
            background: rgba(76,201,240,.1);
            color: #4cc9f0;
            font-size: 11px;
            font-weight: 700;
        }

        .topic-body {
            color: #d1d5db;
            font-size: 14px;
            line-height: 1.95;
            overflow-wrap: anywhere;
        }

        .topic-body h1,
        .topic-body h2,
        .topic-body h3,
        .topic-body h4,
        .topic-body strong { color: #f9fafb; }

        .topic-body a { color: #4cc9f0; }

        .topic-body img,
        .topic-body video,
        .topic-body iframe { max-width: 100%; }

        .topic-body pre {
            overflow-x: auto;
            padding: 18px;
            border-radius: 10px;
            background: #0b1020;
            border: 1px solid #30384b;
            color: #e5e7eb;
        }

        .topic-body code { overflow-wrap: anywhere; }

        /* Locked page */
        .locked-box {
            margin-top: 20px;
            padding: 40px 20px;
            text-align: center;
            border: 1px dashed #394156;
            border-radius: 12px;
            background: #111625;
            color: #9ca3af;
        }

        .locked-box > i { font-size: 26px; color: #6b7280; }
        .locked-box h3 { margin: 12px 0 6px; color: #e5e7eb; font-size: 17px; }
        .locked-box p { margin: 0; font-size: 13px; }

        /* Activities */
        .activity-card {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-top: 32px;
            padding: 18px;
            border-radius: 12px;
        }

        .activity-reading {
            border: 1px solid rgba(67,97,238,.28);
            background: rgba(67,97,238,.07);
        }

        .activity-coding {
            border: 1px solid rgba(124,58,237,.28);
            background: rgba(124,58,237,.07);
        }

        .activity-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: rgba(255,255,255,.06);
            color: #8194ff;
        }

        .activity-coding .activity-icon { color: #a78bfa; }

        .activity-content { flex: 1; min-width: 0; }

        .activity-content strong {
            display: block;
            margin: 6px 0 4px;
            color: #f3f4f6;
            font-size: 15px;
        }

        .activity-content p {
            margin: 0 0 14px;
            color: #9ca3af;
            font-size: 12px;
            line-height: 1.7;
        }

        .coding-placeholder,
        .coding-completed {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px;
            border-radius: 8px;
            background: #111625;
            color: #9ca3af;
            font-size: 12px;
        }

        .coding-completed { color: #6ee7b7; }

        /* Quick Quiz */
        .quick-quiz-card {
            margin-top: 34px;
            padding-top: 25px;
            border-top: 1px solid #30384b;
        }

        .quick-quiz-heading {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .quick-quiz-icon {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: rgba(76,201,240,.1);
            border: 1px solid rgba(76,201,240,.22);
            color: #4cc9f0;
            font-size: 19px;
        }

        .quick-quiz-heading h3 {
            color: #f9fafb;
            font-size: 20px;
            margin: 6px 0;
        }

        .quick-quiz-heading p {
            color: #9ca3af;
            font-size: 12px;
            line-height: 1.7;
            margin: 0;
        }

        .previous-score {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 8px;
            background: rgba(245,158,11,.08);
            border: 1px solid rgba(245,158,11,.22);
            color: #fbbf24;
            font-size: 13px;
        }

        .quiz-passed {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 15px;
            border-radius: 10px;
            background: rgba(16,185,129,.08);
            border: 1px solid rgba(16,185,129,.22);
        }

        .quiz-passed-icon {
            width: 34px;
            height: 34px;
            min-width: 34px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #059669;
            color: #fff;
            font-size: 13px;
        }

        .quiz-passed strong,
        .quiz-passed span { display: block; }

        .quiz-passed strong { margin-bottom: 3px; color: #6ee7b7; font-size: 14px; }
        .quiz-passed span { color: #9ca3af; font-size: 12px; }

        .quiz-question {
            padding: 20px 0;
            border-top: 1px solid #30384b;
        }

        .quiz-question-number {
            margin-bottom: 8px;
            color: #6b7280;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .quiz-question h4 {
            margin: 0 0 16px;
            color: #e5e7eb;
            font-size: 15px;
            line-height: 1.6;
        }

        .quiz-options { display: grid; gap: 9px; }

        .quiz-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            border: 1px solid #30384b;
            border-radius: 9px;
            background: #111625;
            color: #d1d5db;
            font-size: 13px;
            cursor: pointer;
            transition: border-color .2s ease, background .2s ease;
        }

        .quiz-option:hover {
            border-color: #4361ee;
            background: rgba(67,97,238,.06);
        }

        .quiz-option input { margin: 0; accent-color: #4361ee; }

        .quiz-option-letter {
            width: 25px;
            height: 25px;
            display: grid;
            place-items: center;
            border-radius: 6px;
            background: #273244;
            color: #9ca3af;
            font-size: 11px;
            font-weight: 700;
        }

        .quiz-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .quiz-form-placeholder {
            margin-top: 18px;
            border: 1px dashed #394156;
            background: #111625;
            padding: 24px;
            border-radius: 12px;
            text-align: center;
            color: #9ca3af;
            font-size: 13px;
            line-height: 1.8;
        }

        .quiz-form-placeholder i {
            display: block;
            margin-bottom: 12px;
            font-size: 26px;
            color: #8194ff;
        }

        .quiz-form-placeholder p { margin: 0; }

        /* Navigation */
        .topic-navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            margin-top: 32px;
            padding-top: 23px;
            border-top: 1px solid #30384b;
        }

        #navigationCount {
            color: #9ca3af;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
        }

        .locked-hint {
            margin: 14px 0 0;
            color: #fbbf24;
            font-size: 12px;
            text-align: right;
        }

        .learning-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 17px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid transparent;
            transition: background .2s ease;
        }

        .learning-button-primary { background: #4361ee; color: #fff; }
        .learning-button-primary:hover:not(:disabled) { background: #354fd3; }

        .learning-button-secondary {
            background: #202638;
            border-color: #394156;
            color: #e5e7eb;
        }

        .learning-button-secondary:hover:not(:disabled) { background: #293147; }

        .learning-button:disabled { opacity: .4; cursor: not-allowed; }

        /* Summative assessment */
        .assessment-intro {
            margin: 0 0 20px;
            color: #9ca3af;
            font-size: 13px;
            line-height: 1.7;
        }

        .assessment-intro strong { color: #f3f4f6; }

        .assessment-result {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding: 14px;
            border-radius: 10px;
        }

        .assessment-result > i { font-size: 19px; }

        .assessment-result strong,
        .assessment-result span { display: block; }

        .assessment-result strong { margin-bottom: 3px; color: #e5e7eb; font-size: 13px; }
        .assessment-result span { color: #9ca3af; font-size: 12px; }

        .assessment-result.passed {
            background: rgba(16,185,129,.08);
            border: 1px solid rgba(16,185,129,.22);
        }

        .assessment-result.passed > i { color: #34d399; }

        .assessment-result.failed {
            background: rgba(239,68,68,.08);
            border: 1px solid rgba(239,68,68,.22);
        }

        .assessment-result.failed > i { color: #f87171; }

        .assessment-complete {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            padding: 22px;
            border-radius: 12px;
            background: rgba(16,185,129,.06);
            border: 1px solid rgba(16,185,129,.25);
        }

        .assessment-complete-icon {
            width: 54px;
            height: 54px;
            min-width: 54px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #059669;
            color: #fff;
            font-size: 22px;
        }

        .assessment-complete h3 { margin: 6px 0; color: #6ee7b7; font-size: 21px; }
        .assessment-complete p { margin: 0 0 14px; color: #9ca3af; font-size: 13px; line-height: 1.7; }

        .assessment-unlocked-note { color: #6ee7b7 !important; }

        .assessment-complete a { text-decoration: none; }

        .assessment-submit-area {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #30384b;
        }

        .assessment-submit-info { color: #9ca3af; font-size: 12px; }
        .assessment-submit-info strong { color: #f3f4f6; }

        /* Empty state */
        .empty-topics {
            text-align: center;
            padding: 50px 15px;
            color: #9ca3af;
        }

        .empty-topics > i { font-size: 36px; color: #4cc9f0; }
        .empty-topics h2 { color: #f9fafb; }

        @media (max-width: 600px) {
            .lesson-heading-row { flex-direction: column; }

            .topic-navigation { flex-wrap: wrap; }

            #navigationCount { order: -1; width: 100%; }

            .topic-navigation .learning-button { flex: 1; }

            .locked-hint { text-align: center; }

            .activity-card { flex-direction: column; }
        }

.coding-form {
    display: grid;
    gap: 10px;
    margin-top: 18px;
}
.coding-form label {
    color: #cbd5e1;
    font-size: 12px;
    font-weight: 700;
}

.coding-editor {
    display: block;
    width: 100%;
    min-height: 230px;
    padding: 16px;
    resize: vertical;
    border: 1px solid #30384b;
    border-radius: 10px;
    outline: none;
    background: #0b1020;
    color: #e5e7eb;
    font: 13px/1.8 Consolas, "Courier New", monospace;
    tab-size: 4;
}

.coding-editor:focus {
    border-color: #4361ee;
    box-shadow: 0 0 0 3px rgba(67, 97, 238, .15);
}

.coding-result,
.coding-completed {
    display: flex;
    align-items: center;
    gap: 9px;
    margin: 14px 0;
    padding: 13px 15px;
    border-radius: 9px;
    font-size: 13px;
}

.coding-result.passed,
.coding-completed {
    color: #6ee7b7;
    background: rgba(16, 185, 129, .08);
    border: 1px solid rgba(16, 185, 129, .25);
}

.coding-result.failed {
    color: #fca5a5;
    background: rgba(239, 68, 68, .08);
    border: 1px solid rgba(239, 68, 68, .25);
}

.coding-completed strong {
    margin: 0;
    color: #6ee7b7;
}

.coding-validation-error {
    margin: 0;
    color: #fca5a5;
}

    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const pages = Array.from(document.querySelectorAll('.topic-page'));

            const pathButtons = Array.from(
                document.querySelectorAll('.learning-path-link[data-page-index]')
            );

            const navigation = document.getElementById('topicNavigation');
            const previousButton = document.getElementById('previousTopic');
            const nextButton = document.getElementById('nextTopic');
            const previousLabel = document.getElementById('previousLabel');
            const nextLabel = document.getElementById('nextLabel');
            const counter = document.getElementById('topicCounter');
            const navigationCount = document.getElementById('navigationCount');
            const lockedHint = document.getElementById('lockedHint');

            if (!pages.length) {
                navigation?.remove();
                return;
            }

            let currentIndex = {{ (int) $initialIndex }};

            function isUnlocked(index) {
                return pages[index]?.dataset.unlocked === 'true';
            }

            function isCompleted(index) {
                return pages[index]?.dataset.completed === 'true';
            }

            function showPage(index, shouldScroll) {
                if (index < 0 || index >= pages.length) return;

                // Never open a locked page.
                if (!isUnlocked(index)) return;

                currentIndex = index;

                const page = pages[currentIndex];
                const topicNumber = Number(page.dataset.topicNumber);
                const position = Number(page.dataset.position);
                const topicCount = Number(page.dataset.topicCount);
                const isFinal = page.dataset.final === 'true';
                const nextIsFinal =
                    pages[currentIndex + 1]?.dataset.final === 'true';

                const isFirstOfTopic = position === 0;
                const isLastOfTopic = position === topicCount - 1;
                const isLastOfLesson = currentIndex === pages.length - 1;

                // The summative assessment has no Previous / Next buttons.
                if (navigation) {
                    navigation.style.display = isFinal ? 'none' : '';
                }

                pages.forEach((p, i) => {
                    p.style.display = i === currentIndex ? '' : 'none';
                });

                pathButtons.forEach(button => {
                    button.classList.toggle(
                        'active',
                        Number(button.dataset.pageIndex) === currentIndex
                    );
                });

                if (counter) {
                    counter.textContent = isFinal
                        ? 'Final Assessment'
                        : 'Topic ' + topicNumber +
                          ' \u00B7 Page ' + (position + 1) +
                          ' of ' + topicCount;
                }

                if (navigationCount) {
                    navigationCount.textContent = isFinal
                        ? 'Final Step'
                        : 'Page ' + (position + 1) + ' of ' + topicCount;
                }

                // PREVIOUS: one page back; at the first page of a topic
                // it goes to the last page of the previous topic.
                if (previousButton) {
                    previousButton.disabled = currentIndex === 0;
                }

                if (previousLabel) {
                    previousLabel.textContent =
                        isFirstOfTopic && currentIndex !== 0 && !isFinal
                            ? 'Previous Topic'
                            : 'Previous';
                }

                // NEXT: needs this page completed and the next page unlocked.
                let waitingForCompletion = false;

                if (nextButton) {
                    if (isLastOfLesson) {
                        nextButton.disabled = true;
                    } else {
                        waitingForCompletion = !isCompleted(currentIndex);

                        nextButton.disabled =
                            waitingForCompletion || !isUnlocked(currentIndex + 1);
                    }
                }

                if (nextLabel) {
                    nextLabel.textContent =
                        nextIsFinal
                            ? 'Final Assessment'
                            : (isLastOfTopic && !isLastOfLesson
                                ? 'Next Topic'
                                : 'Next');
                }

                if (lockedHint) {
                    lockedHint.style.display =
                        (!isFinal && waitingForCompletion) ? '' : 'none';
                }

                if (shouldScroll) {
                    document.querySelector('.lesson-heading')?.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }

            previousButton?.addEventListener('click', function () {
                showPage(currentIndex - 1, true);
            });

            nextButton?.addEventListener('click', function () {
                showPage(currentIndex + 1, true);
            });

            pathButtons.forEach(button => {
                button.addEventListener('click', function () {
                    if (this.disabled) return;

                    showPage(Number(this.dataset.pageIndex), true);
                });
            });

            // Prevent double submission of the assessment.
            document
                .getElementById('studentAssessmentForm')
                ?.addEventListener('submit', function () {
                    const button = document.getElementById(
                        'studentAssessmentSubmitButton'
                    );

                    if (!button) return;

                    button.disabled = true;
                    button.innerHTML =
                        '<i class="fa-solid fa-spinner fa-spin"></i> Submitting...';
                });

            showPage(currentIndex, false);
        });
    </script>
@endsection
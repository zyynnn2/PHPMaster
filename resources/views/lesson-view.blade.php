@extends('layouts.app')

@section('content')

<div class="module-content student-lesson-module">

    {{-- =========================================================
         HEADER
    ========================================================== --}}
    <div class="header student-lesson-header">

        <div>
            <h1 class="page-title">
                {{ $lesson->title }}
            </h1>

            <p class="page-subtitle">
                {{ ucfirst($lesson->difficulty) }}
            </p>
        </div>

        <a
            href="{{ route('lessons') }}"
            class="btn-sm student-back-button"
        >
            <i class="fas fa-arrow-left"></i>
            Back to Lessons
        </a>

    </div>


    {{-- =========================================================
         LESSON CONTENT
    ========================================================== --}}
    <div class="management-card student-lesson-card">

        {{-- LESSON INTRODUCTION --}}
        <div class="student-lesson-intro">

            <div class="student-lesson-icon">
                <i class="fas fa-book-open"></i>
            </div>

            <div>
                <h2>
                    {{ $lesson->title }}
                </h2>

                <p>
                    {{ $lesson->description }}
                </p>
            </div>

        </div>


        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))

            <div class="alert alert-success student-success-message">

                <i class="fas fa-check-circle"></i>

                <div>
                    {{ session('success') }}
                </div>

            </div>

        @endif


        {{-- =====================================================
             LESSON PAGES
        ====================================================== --}}
        @if($lesson->pages->count())

            {{-- PAGE PROGRESS --}}
            <div class="student-lesson-progress">

                <div class="student-progress-top">

                    <span>
                        Lesson Progress
                    </span>

                    <span id="studentPageIndicator">
                        Page 1 of {{ $lesson->pages->count() }}
                    </span>

                </div>


                <div class="student-progress-bar">

                    <div
                        id="studentProgressFill"
                        class="student-progress-fill"
                        style="width: 0%;"
                    ></div>

                </div>

            </div>


            {{-- LESSON PAGES --}}
            <div
                class="lesson-pages student-lesson-pages"
                id="studentLessonPages"
            >

                @foreach($lesson->pages as $index => $page)

                    <div
                        class="lesson-page student-lesson-page"
                        data-page="{{ $index + 1 }}"
                    >

                        {{-- PAGE HEADER --}}
                        <div class="lesson-page-header student-page-header">

                            <div class="student-page-title-wrapper">

                                <span class="page-number">
                                    {{ $index + 1 }}
                                </span>

                                <div>

                                    <span class="student-page-label">
                                        LESSON PAGE {{ $index + 1 }}
                                    </span>

                                    <h3>
                                        {{ $page->title }}
                                    </h3>

                                </div>

                            </div>

                        </div>


                        {{-- PAGE CONTENT --}}
                        <div class="lesson-page-content student-page-content">

                            {!! nl2br(e($page->content)) !!}

                        </div>

                    </div>

                @endforeach

            </div>


            {{-- =================================================
                 PAGE NAVIGATION
            ================================================== --}}
            <div class="student-page-navigation">

                <button
                    type="button"
                    id="studentPrevPage"
                    class="student-navigation-button"
                    onclick="previousStudentLessonPage()"
                    disabled
                >

                    <i class="fas fa-arrow-left"></i>

                    Previous

                </button>


                {{-- PAGE DOTS --}}
                <div class="student-page-dots">

                    @foreach($lesson->pages as $index => $page)

                        <span
                            class="student-page-dot"
                            data-page="{{ $index + 1 }}"
                        ></span>

                    @endforeach

                </div>


                {{-- NEXT BUTTON --}}
                <button
                    type="button"
                    id="studentNextPage"
                    class="student-navigation-button"
                    onclick="nextStudentLessonPage()"
                >

                    Next

                    <i class="fas fa-arrow-right"></i>

                </button>

            </div>

        @else

            {{-- NO CONTENT --}}
            <div class="empty-state">

                <i class="fas fa-book-open"></i>

                <h3>
                    No lesson content available
                </h3>

                <p>
                    This lesson does not have any pages yet.
                </p>

            </div>

        @endif


        {{-- =====================================================
             COMPLETE LESSON
             ONLY SHOWN ON LAST PAGE
        ====================================================== --}}
        <div
            id="completeLessonSection"
            class="complete-lesson-section"
            style="display: none;"
        >

            @if($isCompleted)

                {{-- ALREADY COMPLETED --}}
                <div class="completed-lesson-box">

                    <div class="completed-lesson-icon">

                        <i class="fas fa-check"></i>

                    </div>

                    <div>

                        <h3>
                            Lesson Completed
                        </h3>

                        <p>
                            You have successfully completed this lesson.
                        </p>

                    </div>

                </div>

            @else

                {{-- COMPLETE LESSON --}}
                <div class="complete-lesson-box">

                    <div class="complete-lesson-info">

                        <div class="complete-lesson-icon">

                            <i class="fas fa-flag-checkered"></i>

                        </div>

                        <div>

                            <h3>
                                You've reached the end!
                            </h3>

                            <p>
                                You have finished all pages of this lesson.
                                You can now mark it as complete.
                            </p>

                        </div>

                    </div>


                    <form
                        method="POST"
                        action="{{ route('lessons.complete', $lesson) }}"
                        id="completeLessonForm"
                    >

                        @csrf

                        <button
    type="submit"
    class="complete-lesson-button"
>
    <span class="complete-button-icon">
        <i class="fas fa-check"></i>
    </span>

    <span class="complete-button-text">
        Mark Lesson as Complete
    </span>

    <i class="fas fa-arrow-right complete-button-arrow"></i>
</button>

                    </form>

                </div>

            @endif

        </div>

    </div>

</div>





{{-- ============================================================
     STUDENT LESSON PAGE NAVIGATION
============================================================ --}}
<script>

let currentStudentLessonPage = 1;


/*
|--------------------------------------------------------------------------
| GET LESSON PAGES
|--------------------------------------------------------------------------
*/

function getStudentLessonPages() {

    return document.querySelectorAll(
        '#studentLessonPages .student-lesson-page'
    );

}


/*
|--------------------------------------------------------------------------
| GO TO PAGE
|--------------------------------------------------------------------------
*/

function goToStudentLessonPage(pageNumber) {

    const pages = getStudentLessonPages();

    if (!pages.length) {
        return;
    }

    const totalPages = pages.length;


    if (pageNumber < 1) {
        pageNumber = 1;
    }


    if (pageNumber > totalPages) {
        pageNumber = totalPages;
    }


    currentStudentLessonPage = pageNumber;


    /*
    |--------------------------------------------------------------------------
    | SHOW SELECTED PAGE
    |--------------------------------------------------------------------------
    */

    pages.forEach(function(page, index) {

        if (index + 1 === currentStudentLessonPage) {

            page.style.display = 'block';

        } else {

            page.style.display = 'none';

        }

    });


    updateStudentLessonNavigation();

}


/*
|--------------------------------------------------------------------------
| UPDATE NAVIGATION
|--------------------------------------------------------------------------
*/

function updateStudentLessonNavigation() {

    const pages = getStudentLessonPages();

    const totalPages = pages.length;


    if (!totalPages) {
        return;
    }


    const indicator =
        document.getElementById('studentPageIndicator');


    const progressFill =
        document.getElementById('studentProgressFill');


    const previousButton =
        document.getElementById('studentPrevPage');


    const nextButton =
        document.getElementById('studentNextPage');


    const completeLessonSection =
        document.getElementById('completeLessonSection');


    const dots =
        document.querySelectorAll('.student-page-dot');


    /*
    |--------------------------------------------------------------------------
    | PAGE INDICATOR
    |--------------------------------------------------------------------------
    */

    if (indicator) {

        indicator.textContent =
            'Page ' +
            currentStudentLessonPage +
            ' of ' +
            totalPages;

    }


    /*
    |--------------------------------------------------------------------------
    | PROGRESS BAR
    |--------------------------------------------------------------------------
    */

    if (progressFill) {

        const progress =
            (currentStudentLessonPage / totalPages) * 100;

        progressFill.style.width =
            progress + '%';

    }


    /*
    |--------------------------------------------------------------------------
    | PREVIOUS BUTTON
    |--------------------------------------------------------------------------
    */

    if (previousButton) {

        previousButton.disabled =
            currentStudentLessonPage === 1;

    }


    /*
    |--------------------------------------------------------------------------
    | NEXT BUTTON
    |--------------------------------------------------------------------------
    */

    if (nextButton) {

        nextButton.disabled =
            currentStudentLessonPage === totalPages;

    }


    /*
    |--------------------------------------------------------------------------
    | PAGE DOTS
    |--------------------------------------------------------------------------
    */

    dots.forEach(function(dot) {

        const pageNumber =
            Number(dot.dataset.page);


        if (pageNumber === currentStudentLessonPage) {

            dot.classList.add('active');

        } else {

            dot.classList.remove('active');

        }

    });


    /*
    |--------------------------------------------------------------------------
    | COMPLETE LESSON
    | ONLY SHOW ON LAST PAGE
    |--------------------------------------------------------------------------
    */

    if (completeLessonSection) {

        if (currentStudentLessonPage === totalPages) {

            completeLessonSection.style.display = 'block';

        } else {

            completeLessonSection.style.display = 'none';

        }

    }

}


/*
|--------------------------------------------------------------------------
| PREVIOUS PAGE
|--------------------------------------------------------------------------
*/

function previousStudentLessonPage() {

    if (currentStudentLessonPage > 1) {

        goToStudentLessonPage(
            currentStudentLessonPage - 1
        );

    }

}


/*
|--------------------------------------------------------------------------
| NEXT PAGE
|--------------------------------------------------------------------------
*/

function nextStudentLessonPage() {

    const pages =
        getStudentLessonPages();


    if (
        currentStudentLessonPage <
        pages.length
    ) {

        goToStudentLessonPage(
            currentStudentLessonPage + 1
        );

    }

}


/*
|--------------------------------------------------------------------------
| COMPLETION POPUP
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| INITIALIZE LESSON
|--------------------------------------------------------------------------
*/

document.addEventListener(
    'DOMContentLoaded',
    function() {

        goToStudentLessonPage(1);

    }
);

</script>



{{-- ============================================================
     DARK STUDENT LESSON DESIGN
============================================================ --}}
<style>

.student-lesson-module {
    color: #e5e7eb;
}


/* =========================================================
   MAIN CARD
========================================================= */

.student-lesson-card {
    background: #111827 !important;
    border: 1px solid #1f2937 !important;
    color: #e5e7eb;

    box-shadow:
        0 10px 30px rgba(0, 0, 0, 0.25);
}


/* =========================================================
   HEADER
========================================================= */

.student-lesson-header {
    margin-bottom: 24px;
}


.student-back-button {
    background: #1f2937;
    color: #e5e7eb !important;

    border: 1px solid #374151;

    text-decoration: none;
}


.student-back-button:hover {
    background: #374151;
}


/* =========================================================
   LESSON INTRO
========================================================= */

.student-lesson-intro {
    display: flex;

    align-items: center;

    gap: 18px;

    padding: 24px;

    margin-bottom: 28px;

    border-radius: 16px;

    background: #172033;

    border: 1px solid #263449;
}


.student-lesson-icon {
    width: 56px;
    height: 56px;

    min-width: 56px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 14px;

    background: #2563eb;

    color: white;

    font-size: 22px;
}


.student-lesson-intro h2 {
    margin: 0 0 7px;

    color: #f9fafb;

    font-size: 22px;
}


.student-lesson-intro p {
    margin: 0;

    color: #9ca3af;

    line-height: 1.6;
}


/* =========================================================
   SUCCESS MESSAGE
========================================================= */

.student-success-message {
    display: flex;

    align-items: center;

    gap: 10px;

    margin-bottom: 22px;
}


/* =========================================================
   PROGRESS
========================================================= */

.student-lesson-progress {
    margin-bottom: 22px;
}


.student-progress-top {
    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 9px;

    color: #9ca3af;

    font-size: 13px;

    font-weight: 600;
}


#studentPageIndicator {
    color: #60a5fa;
}


.student-progress-bar {
    width: 100%;

    height: 7px;

    overflow: hidden;

    border-radius: 20px;

    background: #1f2937;
}


.student-progress-fill {
    height: 100%;

    border-radius: inherit;

    background: #3b82f6;

    transition:
        width 0.3s ease;
}


/* =========================================================
   LESSON PAGE
========================================================= */

.student-lesson-page {
    padding: 28px;

    border-radius: 16px;

    background: #151e2e;

    border: 1px solid #263449;

    animation:
        studentPageFade 0.25s ease;
}


@keyframes studentPageFade {

    from {

        opacity: 0;

        transform:
            translateY(5px);

    }

    to {

        opacity: 1;

        transform:
            translateY(0);

    }

}


.student-page-header {
    margin-bottom: 24px;

    padding-bottom: 20px;

    border-bottom:
        1px solid #273449;
}


.student-page-title-wrapper {
    display: flex;

    align-items: center;

    gap: 16px;
}


.student-page-label {
    display: block;

    margin-bottom: 5px;

    color: #60a5fa;

    font-size: 11px;

    font-weight: 700;

    letter-spacing: 0.08em;
}


.student-page-header h3 {
    margin: 0;

    color: #f9fafb;

    font-size: 23px;
}


.student-lesson-page .page-number {
    width: 48px;
    height: 48px;

    min-width: 48px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 13px;

    background: #2563eb;

    color: white;

    font-size: 17px;

    font-weight: 700;
}


/* =========================================================
   CONTENT
========================================================= */

.student-page-content {
    color: #d1d5db;

    font-size: 16px;

    line-height: 1.9;

    white-space: normal;
}


/* =========================================================
   NAVIGATION
========================================================= */

.student-page-navigation {
    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    margin-top: 22px;

    padding: 16px 0 0;
}


.student-navigation-button {
    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 9px;

    min-width: 120px;

    padding: 10px 17px;

    border: 1px solid #374151;

    border-radius: 9px;

    background: #1f2937;

    color: #e5e7eb;

    font-size: 14px;

    font-weight: 600;

    cursor: pointer;

    transition:
        0.2s ease;
}


.student-navigation-button:hover:not(:disabled) {

    background: #374151;

    border-color: #4b5563;

}


.student-navigation-button:disabled {

    opacity: 0.35;

    cursor: not-allowed;

}


/* =========================================================
   PAGE DOTS
========================================================= */

.student-page-dots {
    display: flex;

    align-items: center;

    justify-content: center;

    gap: 7px;
}


.student-page-dot {
    width: 8px;
    height: 8px;

    border-radius: 50%;

    background: #374151;

    transition:
        0.2s ease;
}


.student-page-dot.active {
    width: 22px;

    border-radius: 10px;

    background: #3b82f6;
}


/* =========================================================
   COMPLETE LESSON
========================================================= */

.complete-lesson-section {

    margin-top: 28px;

    padding-top: 25px;

    border-top:
        1px solid #273449;
}


.complete-lesson-box {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    padding: 22px;

    border-radius: 14px;

    background: #172033;

    border: 1px solid #263449;
}


.complete-lesson-info {

    display: flex;

    align-items: center;

    gap: 15px;
}


.complete-lesson-icon {

    width: 46px;
    height: 46px;

    min-width: 46px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 12px;

    background: #1e40af;

    color: #bfdbfe;
}


.complete-lesson-info h3 {

    margin: 0 0 5px;

    color: #f9fafb;

    font-size: 17px;
}


.complete-lesson-info p {

    margin: 0;

    color: #9ca3af;

    font-size: 13px;
}


.complete-lesson-button {

    white-space: nowrap;
}


/* =========================================================
   COMPLETED STATE
========================================================= */

.completed-lesson-box {

    display: flex;

    align-items: center;

    gap: 15px;

    padding: 22px;

    border-radius: 14px;

    background: #10251b;

    border: 1px solid #1f5135;
}


.completed-lesson-icon {

    width: 46px;
    height: 46px;

    min-width: 46px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #16a34a;

    color: white;

    font-size: 18px;
}


.completed-lesson-box h3 {

    margin: 0 0 5px;

    color: #86efac;

    font-size: 17px;
}


.completed-lesson-box p {

    margin: 0;

    color: #9ca3af;

    font-size: 13px;
}




/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 768px) {

    .student-lesson-intro {

        align-items: flex-start;

        padding: 18px;

    }


    .student-lesson-intro h2 {

        font-size: 19px;

    }


    .student-lesson-page {

        padding: 20px;

    }


    .student-page-header h3 {

        font-size: 19px;

    }


    .student-page-content {

        font-size: 15px;

        line-height: 1.8;

    }


    .student-page-navigation {

        gap: 10px;

    }


    .student-navigation-button {

        min-width: 100px;

        padding: 9px 12px;

    }


    .complete-lesson-box {

        align-items: flex-start;

        flex-direction: column;

    }


    .complete-lesson-button {

        width: 100%;

    }
    /* =========================================================
   MARK LESSON AS COMPLETE BUTTON
========================================================= */

.complete-lesson-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 11px;

    min-width: 245px;
    padding: 12px 17px;

    border: 1px solid #3b82f6;
    border-radius: 11px;

    background: linear-gradient(
        135deg,
        #2563eb,
        #1d4ed8
    );

    color: #ffffff;

    font-size: 14px;
    font-weight: 700;

    cursor: pointer;

    box-shadow:
        0 8px 20px rgba(37, 99, 235, 0.25);

    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease,
        background 0.2s ease;
}

.complete-lesson-button:hover {
    background: linear-gradient(
        135deg,
        #3b82f6,
        #2563eb
    );

    transform: translateY(-2px);

    box-shadow:
        0 12px 25px rgba(37, 99, 235, 0.35);
}

.complete-lesson-button:active {
    transform: translateY(0);

    box-shadow:
        0 5px 12px rgba(37, 99, 235, 0.25);
}

.complete-button-icon {
    width: 28px;
    height: 28px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 8px;

    background: rgba(255, 255, 255, 0.15);

    font-size: 12px;
}

.complete-button-text {
    flex: 1;
    text-align: left;
}

.complete-button-arrow {
    font-size: 12px;
    opacity: 0.75;

    transition:
        transform 0.2s ease;
}

.complete-lesson-button:hover
.complete-button-arrow {
    transform: translateX(4px);
}


    .completed-lesson-box {

        align-items: flex-start;

    }

}


@media (max-width: 480px) {

    .student-page-title-wrapper {

        align-items: flex-start;

    }


    .student-lesson-page .page-number {

        width: 40px;
        height: 40px;

        min-width: 40px;

    }


    .student-page-navigation {

        flex-wrap: wrap;

    }


    .student-page-dots {

        order: -1;

        width: 100%;

    }


    .student-navigation-button {

        flex: 1;

    }


    .lesson-completed-popup {

        padding: 30px 22px;

    }

}

</style>

@endsection
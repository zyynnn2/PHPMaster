@extends('layouts.admin')

@section('title', 'Manage Lessons')
@section('subtitle', 'Create, edit, and organize learning materials')

@section('content')

<div class="management-grid">

    {{-- =========================================================
         CREATE LESSON
    ========================================================== --}}

    <div class="management-card">

        <h3>
            <i class="fas fa-plus-circle"></i>
            Create New Lesson
        </h3>

        {{-- LESSON TITLE --}}
        <label for="lessonTitle">
            Lesson Title
        </label>

        <input
            type="text"
            id="lessonTitle"
            class="form-input"
            placeholder="Lesson Title (e.g., PHP Variables)"
        >

        {{-- DESCRIPTION --}}
        <label for="lessonDesc">
            Description
        </label>

        <textarea
            id="lessonDesc"
            class="form-textarea"
            placeholder="Lesson Description - What students will learn..."
        ></textarea>

        {{-- DIFFICULTY --}}
        <label for="lessonDifficulty">
            Difficulty
        </label>

        <select
            id="lessonDifficulty"
            class="form-select"
        >
            <option value="beginner">
                📘 Beginner
            </option>

            <option value="intermediate">
                📙 Intermediate
            </option>

            <option value="advanced">
                📕 Advanced
            </option>
        </select>

        {{-- DURATION --}}
        <label for="lessonDuration">
            Duration
        </label>

        <input
            type="text"
            id="lessonDuration"
            class="form-input"
            placeholder="Duration (e.g., 45 minutes)"
        >


        {{-- =====================================================
             LESSON PAGES
        ====================================================== --}}

        <div class="pages-section">

            <div class="pages-header">

                <div>
                    <h4>
                        <i class="fas fa-book-open"></i>
                        Lesson Pages
                    </h4>

                    <p>
                        Divide your lesson into multiple pages.
                    </p>
                </div>

                <button
                    type="button"
                    class="btn-add-page"
                    onclick="addLessonPage()"
                >
                    <i class="fas fa-plus"></i>
                    Add Page
                </button>

            </div>


            {{-- PAGE EDITORS --}}

            <div id="lessonPages">

                {{-- PAGE 1 --}}

                <div
                    class="lesson-page-editor"
                    data-page="1"
                >

                    <div class="page-editor-header">

                        <div class="page-number">
                            <span>1</span>
                            Page 1
                        </div>

                    </div>

                    <label>
                        Page Title
                    </label>

                    <input
                        type="text"
                        class="form-input page-title"
                        placeholder="e.g., Introduction to Variables"
                    >

                    <label>
                        Page Content
                    </label>

                    <textarea
                        class="form-textarea page-content"
                        placeholder="Write the content for this lesson page..."
                    ></textarea>

                </div>

            </div>


            {{-- =================================================
                 PAGE NAVIGATION
            ================================================== --}}

            <div
                class="lesson-page-navigation"
                id="lessonPageNavigation"
            >

                <button
                    type="button"
                    class="page-nav-btn"
                    id="prevLessonPage"
                    onclick="previousLessonPage()"
                    disabled
                >
                    <i class="fas fa-chevron-left"></i>
                    Previous
                </button>


                <div
                    class="page-indicator"
                    id="lessonPageIndicator"
                >
                    Page 1 of 1
                </div>


                <button
                    type="button"
                    class="page-nav-btn"
                    id="nextLessonPage"
                    onclick="nextLessonPage()"
                    disabled
                >
                    Next
                    <i class="fas fa-chevron-right"></i>
                </button>

            </div>

        </div>


        {{-- PUBLISH --}}

        <button
            type="button"
            class="btn-add"
            onclick="createLesson()"
        >
            <i class="fas fa-save"></i>
            Publish Lesson
        </button>

    </div>



    {{-- =========================================================
         EXISTING LESSONS
    ========================================================== --}}

    <div class="management-card">

        <h3>
            <i class="fas fa-list-ul"></i>
            Existing Lessons
        </h3>

        <div
            id="lessonsList"
            class="existing-items-scroll"
        >

            <div class="empty-state">

                <i class="fas fa-spinner fa-spin"></i>

                <p>
                    Loading lessons...
                </p>

            </div>

        </div>

    </div>

</div>



{{-- =========================================================
     EDIT LESSON MODAL
========================================================== --}}

<div
    id="editModal"
    class="modal"
>

    <div class="modal-content">

        {{-- MODAL HEADER --}}

        <div class="modal-header">

            <div>

                <h3 id="modalTitle">
                    Edit Lesson
                </h3>

                <p class="modal-subtitle">
                    Update lesson information and pages.
                </p>

            </div>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal()"
            >
                <i class="fas fa-times"></i>
            </button>

        </div>


        {{-- MODAL BODY --}}

        <div class="modal-body">

            {{-- TITLE --}}

            <label for="editTitle">
                Lesson Title
            </label>

            <input
                type="text"
                id="editTitle"
                class="form-input"
                placeholder="Lesson title"
            >


            {{-- DESCRIPTION --}}

            <label for="editDesc">
                Description
            </label>

            <textarea
                id="editDesc"
                class="form-textarea"
                placeholder="Lesson description"
            ></textarea>


            {{-- DIFFICULTY --}}

            <label for="editDifficulty">
                Difficulty
            </label>

            <select
                id="editDifficulty"
                class="form-select"
            >

                <option value="beginner">
                    📘 Beginner
                </option>

                <option value="intermediate">
                    📙 Intermediate
                </option>

                <option value="advanced">
                    📕 Advanced
                </option>

            </select>


            {{-- DURATION --}}

            <label for="editDuration">
                Duration
            </label>

            <input
                type="text"
                id="editDuration"
                class="form-input"
                placeholder="Duration (e.g., 45 minutes)"
            >


            {{-- =================================================
                 EDIT LESSON PAGES
            ================================================== --}}

            <div class="pages-section edit-pages-section">

                <div class="pages-header">

                    <div>

                        <h4>
                            <i class="fas fa-book-open"></i>
                            Lesson Pages
                        </h4>

                        <p>
                            Edit the pages included in this lesson.
                        </p>

                    </div>

                    <button
                        type="button"
                        class="btn-add-page"
                        onclick="addEditPage()"
                    >
                        <i class="fas fa-plus"></i>
                        Add Page
                    </button>

                </div>


                <div id="editLessonPages"></div>

            </div>


            {{-- LEGACY FIELD --}}

            <textarea
                id="editContent"
                class="form-textarea"
                style="display:none;"
            ></textarea>


            {{-- LEGACY CODE FIELD --}}

            <textarea
                id="editCode"
                class="form-textarea"
                style="display:none;"
            ></textarea>

        </div>


        {{-- MODAL FOOTER --}}

        <div class="modal-footer">

            <button
                type="button"
                class="btn-secondary"
                onclick="closeModal()"
            >
                Cancel
            </button>

            <button
                type="button"
                class="btn-add"
                onclick="saveEdit()"
            >
                <i class="fas fa-save"></i>
                Save Changes
            </button>

        </div>

    </div>

</div>


@endsection


@section('scripts')

<script src="{{ asset('js/adminLesson.js') }}"></script>

@endsection
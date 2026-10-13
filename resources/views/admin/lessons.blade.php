@extends('layouts.admin')

@section('title', 'Manage Lessons')
@section('subtitle', 'Create, edit, and organize learning materials')

@section('content')

<div class="lesson-admin lesson-scope">

    {{-- =========================================================
         LEFT: CREATE LESSON (step by step)
    ========================================================== --}}

    <div class="lesson-form-column">

        {{-- ---------- STEP 1: DETAILS ---------- --}}

        <section class="lesson-section">

            <header class="section-head">
                <span class="section-step">1</span>

                <div>
                    <h4>Lesson Details</h4>
                    <p>The basic information students see first.</p>
                </div>
            </header>

            <div class="section-body">

                <div class="field-grid">

                    <div class="field field-full">
                        <label for="lessonTitle">Lesson Title</label>

                        <input
                            type="text"
                            id="lessonTitle"
                            class="form-input"
                            placeholder="Lesson Title (e.g., PHP Variables)"
                        >
                    </div>

                    <div class="field field-full">
                        <label for="lessonDesc">Description</label>

                        <textarea
                            id="lessonDesc"
                            class="form-textarea"
                            placeholder="Short summary shown at the top of the lesson..."
                        ></textarea>
                    </div>

                    <div class="field field-full">
                        <label for="lessonDifficulty">Difficulty</label>

                        <select id="lessonDifficulty" class="form-select">
                            <option value="beginner">📘 Beginner</option>
                            <option value="intermediate">📙 Intermediate</option>
                            <option value="advanced">📕 Advanced</option>
                        </select>
                    </div>


                </div>

            </div>

        </section>


        {{-- ---------- STEP 2: WHAT YOU'LL LEARN ---------- --}}

        <section class="lesson-section">

            <header class="section-head">
                <span class="section-step">2</span>

                <div>
                    <h4>What You'll Learn</h4>
                    <p>What students will be able to do after this lesson.</p>
                </div>

                <button
                    type="button"
                    class="btn-add-page section-action"
                    onclick="addObjective('create')"
                >
                    <i class="fas fa-plus"></i>
                    Add
                </button>
            </header>

            <div class="section-body">
                <div id="lessonObjectives"></div>
            </div>

        </section>


        {{-- ---------- STEP 3: TOPICS AND PAGES ---------- --}}

        <section class="lesson-section">

            <header class="section-head">
                <span class="section-step">3</span>

                <div>
                    <h4>Topics &amp; Pages</h4>
                    <p>Each topic has pages. A page is a reading, a quiz or a coding activity.</p>
                </div>

                <button
                    type="button"
                    class="btn-add-page section-action"
                    onclick="addTopic('create')"
                >
                    <i class="fas fa-plus"></i>
                    Add Topic
                </button>
            </header>

            <div class="section-body">
                <div id="lessonTopics" class="topics-container"></div>
            </div>

        </section>


        {{-- ---------- STEP 4: SUMMATIVE ASSESSMENT ---------- --}}

        <section class="lesson-section">

            <header class="section-head">
                <span class="section-step">4</span>

                <div>
                    <h4>Summative Assessment</h4>
                    <p>Final test students take after finishing every page.</p>
                </div>

                <button
                    type="button"
                    class="btn-add-page section-action"
                    onclick="addSummativeQuestion('create')"
                >
                    <i class="fas fa-plus"></i>
                    Add Question
                </button>
            </header>

            <div class="section-body">

                <div class="field passing-field">
                    <label for="lessonPassing">Passing Score (%)</label>

                    <input
                        type="number"
                        id="lessonPassing"
                        class="form-input"
                        min="1"
                        max="100"
                        value="80"
                    >
                </div>

                <div id="lessonSummative" class="question-list"></div>

            </div>

        </section>


        {{-- ---------- PUBLISH BAR ---------- --}}

        <div class="publish-bar">

            <span class="publish-hint">
                <i class="fas fa-circle-info"></i>
                Check every step, then publish.
            </span>

            <button type="button" class="btn-add" onclick="createLesson()">
                <i class="fas fa-save"></i>
                Publish Lesson
            </button>

        </div>

    </div>



    {{-- =========================================================
         RIGHT: EXISTING LESSONS
    ========================================================== --}}

    <aside class="lesson-list-column">

        <div class="lesson-section">

            <header class="section-head">
                <span class="section-step section-step-icon">
                    <i class="fas fa-list-ul"></i>
                </span>

                <div>
                    <h4>Existing Lessons</h4>
                    <p>Edit or delete lessons you already published.</p>
                </div>
            </header>

            <div class="section-body">

                <div id="lessonsList" class="existing-items-scroll">

                    <div class="empty-state">
                        <i class="fas fa-spinner fa-spin"></i>
                        <p>Loading lessons...</p>
                    </div>

                </div>

            </div>

        </div>

    </aside>

</div>



{{-- =========================================================
     EDIT LESSON MODAL
========================================================= --}}

<div id="editModal" class="modal">

    <div class="modal-content lesson-modal">

        {{-- MODAL HEADER --}}

        <div class="modal-header">

            <div>
                <h3 id="modalTitle">Edit Lesson</h3>

                <p class="modal-subtitle">
                    Update lesson information, topics, pages and assessment.
                </p>
            </div>

            <button type="button" class="modal-close" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </button>

        </div>


        {{-- MODAL BODY --}}

        <div class="modal-body lesson-scope">

            {{-- DETAILS --}}

            <section class="lesson-section">

                <header class="section-head">
                    <span class="section-step">1</span>

                    <div>
                        <h4>Lesson Details</h4>
                        <p>The basic information students see first.</p>
                    </div>
                </header>

                <div class="section-body">

                    <div class="field-grid">

                        <div class="field field-full">
                            <label for="editTitle">Lesson Title</label>

                            <input type="text" id="editTitle" class="form-input" placeholder="Lesson title">
                        </div>

                        <div class="field field-full">
                            <label for="editDesc">Description</label>

                            <textarea id="editDesc" class="form-textarea" placeholder="Lesson description"></textarea>
                        </div>

                        <div class="field field-full">
                            <label for="editDifficulty">Difficulty</label>

                            <select id="editDifficulty" class="form-select">
                                <option value="beginner">📘 Beginner</option>
                                <option value="intermediate">📙 Intermediate</option>
                                <option value="advanced">📕 Advanced</option>
                            </select>
                        </div>


                    </div>

                </div>

            </section>


            {{-- WHAT YOU'LL LEARN --}}

            <section class="lesson-section">

                <header class="section-head">
                    <span class="section-step">2</span>

                    <div>
                        <h4>What You'll Learn</h4>
                        <p>What students will be able to do after this lesson.</p>
                    </div>

                    <button
                        type="button"
                        class="btn-add-page section-action"
                        onclick="addObjective('edit')"
                    >
                        <i class="fas fa-plus"></i>
                        Add
                    </button>
                </header>

                <div class="section-body">
                    <div id="editObjectives"></div>
                </div>

            </section>


            {{-- TOPICS AND PAGES --}}

            <section class="lesson-section">

                <header class="section-head">
                    <span class="section-step">3</span>

                    <div>
                        <h4>Topics &amp; Pages</h4>
                        <p>Each topic has pages. A page is a reading, a quiz or a coding activity.</p>
                    </div>

                    <button
                        type="button"
                        class="btn-add-page section-action"
                        onclick="addTopic('edit')"
                    >
                        <i class="fas fa-plus"></i>
                        Add Topic
                    </button>
                </header>

                <div class="section-body">
                    <div id="editTopics" class="topics-container"></div>
                </div>

            </section>


            {{-- SUMMATIVE ASSESSMENT --}}

            <section class="lesson-section">

                <header class="section-head">
                    <span class="section-step">4</span>

                    <div>
                        <h4>Summative Assessment</h4>
                        <p>Final test students take after finishing every page.</p>
                    </div>

                    <button
                        type="button"
                        class="btn-add-page section-action"
                        onclick="addSummativeQuestion('edit')"
                    >
                        <i class="fas fa-plus"></i>
                        Add Question
                    </button>
                </header>

                <div class="section-body">

                    <div class="field passing-field">
                        <label for="editPassing">Passing Score (%)</label>

                        <input type="number" id="editPassing" class="form-input" min="1" max="100" value="80">
                    </div>

                    <div id="editSummative" class="question-list"></div>

                </div>

            </section>

        </div>


        {{-- MODAL FOOTER --}}

        <div class="modal-footer">

            <button type="button" class="btn-cancel" onclick="closeModal()">
                Cancel
            </button>

            <button type="button" class="btn-add" onclick="saveLessonChanges()">
                <i class="fas fa-save"></i>
                Save Changes
            </button>

        </div>

    </div>

</div>


<style>
    /* =========================================================
       LAYOUT
    ========================================================= */

    .lesson-admin {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(300px, 1fr);
        gap: 20px;
        align-items: start;
    }

    .lesson-form-column {
        display: flex;
        flex-direction: column;
        gap: 16px;
        min-width: 0;
    }

    .lesson-list-column {
        position: sticky;
        top: 20px;
        min-width: 0;
    }

    .lesson-list-column .existing-items-scroll {
        max-height: calc(100vh - 190px);
        overflow-y: auto;
        padding-right: 4px;
    }

    @media (max-width: 1000px) {
        .lesson-admin { grid-template-columns: 1fr; }
        .lesson-list-column { position: static; }
        .lesson-list-column .existing-items-scroll { max-height: none; }
    }

    /* =========================================================
       SECTION CARDS
    ========================================================= */

    .lesson-scope .lesson-section {
        background: #151923;
        border: 1px solid #252b38;
        border-radius: 16px;
        overflow: hidden;
    }

    .lesson-scope .section-head {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 20px;
        border-bottom: 1px solid #252b38;
        background: #10131b;
    }

    .lesson-scope .section-head h4 {
        margin: 0 0 3px;
        color: #ffffff;
        font-size: 15px;
    }

    .lesson-scope .section-head p {
        margin: 0;
        color: #8b93a3;
        font-size: 12px;
        line-height: 1.4;
    }

    .lesson-scope .section-step {
        width: 32px;
        height: 32px;
        min-width: 32px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: rgba(67, 97, 238, 0.12);
        color: #6f8cff;
        font-size: 13px;
        font-weight: 700;
    }

    .lesson-scope .section-action {
        margin-left: auto;
        white-space: nowrap;
    }

    .lesson-scope .section-body { padding: 20px; }

    /* =========================================================
       FIELDS
    ========================================================= */

    .lesson-scope .field-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .lesson-scope .field-full { grid-column: 1 / -1; }

    @media (max-width: 600px) {
        .lesson-scope .field-grid { grid-template-columns: 1fr; }
    }

    .lesson-scope label {
        display: block;
        margin: 12px 0 6px;
        color: #9ca3af;
        font-size: 12px;
        font-weight: 600;
    }

    .lesson-scope .field label { margin-top: 0; }

    .lesson-scope .form-input,
    .lesson-scope .form-textarea,
    .lesson-scope .form-select {
        width: 100%;
        box-sizing: border-box;
        margin-bottom: 0;
    }

    .lesson-scope .form-textarea { min-height: 90px; resize: vertical; }

    .lesson-scope .passing-field {
        max-width: 220px;
        margin-bottom: 16px;
    }

    /* =========================================================
       OBJECTIVES
    ========================================================= */

    .lesson-scope .objective-row {
        display: flex;
        gap: 8px;
        align-items: center;
        margin-bottom: 8px;
    }

    .lesson-scope .objective-row .form-input { flex: 1; }

    /* =========================================================
       TOPICS
    ========================================================= */

    .lesson-scope .topic-editor {
        margin-bottom: 16px;
        padding: 16px;
        border-radius: 14px;
        background: #10131b;
        border: 1px solid #2a3040;
        border-left: 3px solid #4361ee;
    }

    .lesson-scope .topic-editor:last-child { margin-bottom: 0; }

    .lesson-scope .topic-editor-header,
    .lesson-scope .page-editor-header,
    .lesson-scope .question-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
    }

    .lesson-scope .topic-label-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #6f8cff;
    }

    .lesson-scope .topic-pages { margin: 14px 0; }

    .lesson-scope .editor-actions {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .lesson-scope .btn-move {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        border: 1px solid #2a3040;
        background: #151923;
        color: #9ca3af;
        cursor: pointer;
    }

    .lesson-scope .btn-move:hover { color: #fff; border-color: #4361ee; }

    /* =========================================================
       PAGES
    ========================================================= */

    .lesson-scope .lesson-page-editor {
        margin-bottom: 12px;
        padding: 16px;
        border-radius: 12px;
        background: #151923;
        border: 1px solid #252b38;
    }

    .lesson-scope .page-number {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .lesson-scope .page-index {
        width: 26px;
        height: 26px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: #202636;
        color: #aab2c2;
        font-size: 12px;
        font-weight: 700;
    }

    .lesson-scope .page-label {
        color: #e5e7eb;
        font-size: 13px;
    }

    /* =========================================================
       QUESTIONS
    ========================================================= */

    .lesson-scope .quiz-builder {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px dashed #2a3040;
    }

    .lesson-scope .question-editor {
        margin: 10px 0;
        padding: 14px;
        border-radius: 12px;
        background: #10131b;
        border: 1px solid #252b38;
    }

    .lesson-scope .question-label { color: #e5e7eb; font-size: 13px; }

    .lesson-scope .option-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
    }

    .lesson-scope .option-row .form-input { flex: 1; }

    .lesson-scope .option-correct {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: 44px;
        margin: 0;
        color: #9ca3af;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .lesson-scope .question-editor .hint {
        display: block;
        margin-top: 4px;
        color: #7f8797;
        font-size: 11px;
    }

    /* =========================================================
       CODING ACTIVITY
    ========================================================= */

    .lesson-scope .coding-builder {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px dashed #2a3040;
    }

    .lesson-scope .coding-builder .hint {
        display: block;
        margin-top: 4px;
        color: #7f8797;
        font-size: 11px;
    }

    .lesson-scope .code-field {
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 13px;
        min-height: 110px;
        tab-size: 4;
        white-space: pre;
    }

    /* =========================================================
       PUBLISH BAR
    ========================================================= */

    .publish-bar {
        position: sticky;
        bottom: 12px;
        z-index: 5;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 14px 18px;
        border-radius: 14px;
        background: #151923;
        border: 1px solid #252b38;
        box-shadow: 0 -8px 24px rgba(0, 0, 0, 0.25);
    }

    .publish-hint {
        color: #8b93a3;
        font-size: 12px;
    }

    .publish-hint i { margin-right: 6px; color: #6f8cff; }

    .publish-bar .btn-add { margin: 0; }

    /* =========================================================
       EDIT MODAL
    ========================================================= */

    #editModal .lesson-modal {
        width: 95%;
        max-width: 980px;
        max-height: 92vh;
        margin: 4vh auto;
        padding: 0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: #0d1017;
        border: 1px solid #252b38;
        border-radius: 18px;
        position: relative;
    }

    /* ---------- header ---------- */

    #editModal .lesson-modal .modal-header {
        flex: 0 0 auto;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin: 0;
        padding: 18px 24px;
        border-bottom: 1px solid #252b38;
        background: #10131b;
    }

    #editModal .lesson-modal .modal-header h3 {
        margin: 0 0 4px;
        color: #ffffff;
        font-size: 18px;
    }

    #editModal .lesson-modal .modal-subtitle {
        margin: 0;
        color: #8b93a3;
        font-size: 12px;
        line-height: 1.4;
    }

    #editModal .lesson-modal .modal-close {
        flex: 0 0 auto;
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        border: 1px solid #2a3040;
        background: #151923;
        color: #9ca3af;
        cursor: pointer;
    }

    #editModal .lesson-modal .modal-close:hover {
        color: #ffffff;
        border-color: #4361ee;
    }

    /* ---------- body (the only part that scrolls) ---------- */

    #editModal .lesson-modal .modal-body {
        flex: 1 1 auto;
        min-height: 0;            /* lets the body scroll instead of overflowing */
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin: 0;
        padding: 20px 24px;
    }

    /* Sections have overflow:hidden, so inside a flex column
       they were being squashed. Never let them shrink. */
    #editModal .lesson-modal .modal-body > .lesson-section {
        flex: 0 0 auto;
    }

    /* ---------- footer ---------- */

    #editModal .lesson-modal .modal-footer {
        flex: 0 0 auto;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        margin: 0;
        padding: 14px 24px;
        border-top: 1px solid #252b38;
        background: #10131b;
    }

    #editModal .lesson-modal .modal-footer .btn-add {
        margin: 0;
    }

    .btn-cancel {
        padding: 11px 18px;
        border-radius: 10px;
        border: 1px solid #2a3040;
        background: #151923;
        color: #cbd5e1;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-cancel:hover {
        color: #ffffff;
        border-color: #4361ee;
    }

    /* ---------- scrollbar ---------- */

    #editModal .lesson-modal .modal-body::-webkit-scrollbar { width: 8px; }
    #editModal .lesson-modal .modal-body::-webkit-scrollbar-thumb {
        background: #2a3040;
        border-radius: 8px;
    }

    /* ---------- small screens ---------- */

    @media (max-width: 600px) {
        #editModal .lesson-modal {
            width: 100%;
            max-height: 100vh;
            margin: 0;
            border-radius: 0;
        }

        #editModal .lesson-modal .modal-header,
        #editModal .lesson-modal .modal-body,
        #editModal .lesson-modal .modal-footer {
            padding-left: 14px;
            padding-right: 14px;
        }
    }
</style>

@endsection
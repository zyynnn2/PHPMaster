@extends('layouts.admin')

@section('title', 'Manage Templates')
@section('subtitle', 'Create, edit, and organize coding templates')

@section('content')

<style>
/* =========================================================
   ADMIN BUILDER UI
   Shared by: Manage Lessons, Manage Exercises, Manage Templates
========================================================= */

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

.lesson-scope .code-input,
.lesson-scope .template-code-editor {
    min-height: 220px;
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 13px;
    line-height: 1.55;
    tab-size: 4;
}

.lesson-scope .form-help {
    display: block;
    margin-top: 6px;
    color: #7f8797;
    font-size: 11px;
    line-height: 1.4;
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

#editModal .lesson-modal .modal-body {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin: 0;
    padding: 20px 24px;
}

/* sections have overflow:hidden, so never let them shrink in the flex column */
#editModal .lesson-modal .modal-body > .lesson-section {
    flex: 0 0 auto;
}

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

#editModal .lesson-modal .modal-footer .btn-add { margin: 0; }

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

#editModal .lesson-modal .modal-body::-webkit-scrollbar { width: 8px; }
#editModal .lesson-modal .modal-body::-webkit-scrollbar-thumb {
    background: #2a3040;
    border-radius: 8px;
}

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

<div class="lesson-admin lesson-scope">

    {{-- =========================================================
         LEFT: CREATE TEMPLATE (step by step)
    ========================================================== --}}

    <div class="lesson-form-column">

        {{-- ---------- STEP 1: DETAILS ---------- --}}

        <section class="lesson-section">

            <header class="section-head">
                <span class="section-step">1</span>

                <div>
                    <h4>Template Details</h4>
                    <p>The basic information students see first.</p>
                </div>
            </header>

            <div class="section-body">

                <div class="field-grid">

                    <div class="field field-full">
                        <label for="templateTitle">Template Title</label>

                        <input
                            type="text"
                            id="templateTitle"
                            class="form-input"
                            placeholder="Template Title (e.g., PHP Calculator)"
                        >
                    </div>

                    <div class="field field-full">
                        <label for="templateDescription">Description</label>

                        <textarea
                            id="templateDescription"
                            class="form-textarea"
                            placeholder="Template Description - What this template is used for..."
                        ></textarea>
                    </div>

                </div>

            </div>

        </section>


        {{-- ---------- STEP 2: CODE ---------- --}}

        <section class="lesson-section">

            <header class="section-head">
                <span class="section-step">2</span>

                <div>
                    <h4>Template Code</h4>
                    <p>The starter code students begin with.</p>
                </div>
            </header>

            <div class="section-body">

                <div class="field field-full">
                    <label for="templateCode">Template Code</label>

                    <textarea
                        id="templateCode"
                        class="form-textarea template-code-editor"
                        placeholder="Write the starter code for this template..."
                        rows="14"
                        spellcheck="false"
                    ></textarea>
                </div>

            </div>

        </section>


        {{-- ---------- PUBLISH BAR ---------- --}}

        <div class="publish-bar">

            <span class="publish-hint">
                <i class="fas fa-circle-info"></i>
                Check every step, then create.
            </span>

            <button type="button" class="btn-add" onclick="createTemplate()">
                <i class="fas fa-save"></i>
                Create Template
            </button>

        </div>

    </div>



    {{-- =========================================================
         RIGHT: EXISTING TEMPLATES
    ========================================================== --}}

    <aside class="lesson-list-column">

        <div class="lesson-section">

            <header class="section-head">
                <span class="section-step">
                    <i class="fas fa-list-ul"></i>
                </span>

                <div>
                    <h4>Existing Templates</h4>
                    <p>Edit or delete templates you already created.</p>
                </div>
            </header>

            <div class="section-body">

                <div id="templatesList" class="existing-items-scroll">

                    <div class="empty-state">
                        <i class="fas fa-spinner fa-spin"></i>
                        <p>Loading templates...</p>
                    </div>

                </div>

            </div>

        </div>

    </aside>

</div>



{{-- =========================================================
     EDIT TEMPLATE MODAL
========================================================== --}}

<div id="editModal" class="modal">

    <div class="modal-content lesson-modal">

        {{-- MODAL HEADER --}}

        <div class="modal-header">

            <div>
                <h3 id="modalTitle">Edit Template</h3>

                <p class="modal-subtitle">
                    Update template information.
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
                        <h4>Template Details</h4>
                        <p>The basic information students see first.</p>
                    </div>
                </header>

                <div class="section-body">

                    <div class="field-grid">

                        <div class="field field-full">
                            <label for="editTitle">Template Title</label>

                            <input type="text" id="editTitle" class="form-input" placeholder="Template title">
                        </div>

                        <div class="field field-full">
                            <label for="editDescription">Description</label>

                            <textarea id="editDescription" class="form-textarea" placeholder="Template description..."></textarea>
                        </div>

                    </div>

                </div>

            </section>


            {{-- CODE --}}

            <section class="lesson-section">

                <header class="section-head">
                    <span class="section-step">2</span>

                    <div>
                        <h4>Template Code</h4>
                        <p>The starter code students begin with.</p>
                    </div>
                </header>

                <div class="section-body">

                    <div class="field field-full">
                        <label for="editCode">Template Code</label>

                        <textarea
                            id="editCode"
                            class="form-textarea template-code-editor"
                            placeholder="Template code..."
                            rows="14"
                            spellcheck="false"
                        ></textarea>
                    </div>

                </div>

            </section>

        </div>


        {{-- MODAL FOOTER --}}

        <div class="modal-footer">

            <button type="button" class="btn-cancel" onclick="closeModal()">
                Cancel
            </button>

            <button type="button" class="btn-add" onclick="saveEdit()">
                <i class="fas fa-save"></i>
                Save Changes
            </button>

        </div>

    </div>

</div>

@endsection


@section('scripts')

<script src="{{ asset('js/adminTemplates.js') }}"></script>

@endsection
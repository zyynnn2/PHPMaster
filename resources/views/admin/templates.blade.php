@extends('layouts.admin')

@section('title', 'Manage Templates')
@section('subtitle', 'Create, edit, and organize coding templates')

@section('content')

<div class="management-grid">

    {{-- =========================================================
         CREATE TEMPLATE
    ========================================================== --}}

    <div class="management-card">

        <h3>
            <i class="fas fa-layer-group"></i>
            Create New Template
        </h3>

        <label for="templateTitle">
            Template Title
        </label>

        <input
            type="text"
            id="templateTitle"
            class="form-input"
            placeholder="Template Title (e.g., PHP Calculator)"
            
        >

        <label for="templateDescription">
            Description
        </label>

        <textarea
            id="templateDescription"
            class="form-textarea"
            placeholder="Template Description - What this template is used for..."
        ></textarea>

        <label for="templateCode">
            Template Code
        </label>

        <textarea
            id="templateCode"
            class="form-textarea template-code-editor"
            placeholder="Write the starter code for this template..."
            rows="14"
            spellcheck="false"
        ></textarea>

        <button
            type="button"
            class="btn-add"
            onclick="createTemplate()"
        >
            <i class="fas fa-save"></i>
            Create Template
        </button>

    </div>


    {{-- =========================================================
         EXISTING TEMPLATES
    ========================================================== --}}

    <div class="management-card">

        <h3>
            <i class="fas fa-list-ul"></i>
            Existing Templates
        </h3>

        <div id="templatesList">

            <div class="empty-state">
                <i class="fas fa-spinner fa-spin"></i>

                <p>
                    Loading templates...
                </p>
            </div>

        </div>

    </div>

</div>


{{-- =========================================================
     EDIT TEMPLATE MODAL
========================================================== --}}

<div
    id="editModal"
    class="modal"
>

    <div class="modal-content">

        <div class="modal-header">

            <div>

                <h3 id="modalTitle">
                    Edit Template
                </h3>

                <p class="modal-subtitle">
                    Update template information.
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


        <div class="modal-body">

            <label for="editTitle">
                Template Title
            </label>

            <input
                type="text"
                id="editTitle"
                class="form-input"
                placeholder="Template title"
            >


            <label for="editDescription">
                Description
            </label>

            <textarea
                id="editDescription"
                class="form-textarea"
                placeholder="Template description..."
            ></textarea>


            <label for="editCode">
                Template Code
            </label>

            <textarea
                id="editCode"
                class="form-textarea template-code-editor"
                placeholder="Template code..."
                rows="14"
                spellcheck="false"
            ></textarea>

        </div>


        <div class="modal-footer">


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

<script src="{{ asset('js/adminTemplates.js') }}"></script>

@endsection
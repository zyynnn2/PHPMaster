@extends('layouts.app')

@section('content')

<div id="filesModule" class="module-content">

    <!-- HEADER -->
    <div class="header">
        <div>
            <h1 class="page-title">Files</h1>
            <p class="page-subtitle">Manage your PHP projects</p>
        </div>

        <button class="mobile-toggle" type="button">
            <i class="fas fa-bars"></i>
        </button>
    </div>


    <!-- FILES -->
    <div class="files-grid" id="filesContainer">

        <!-- CREATE NEW FILE -->
        <div
            class="create-file-btn"
            id="createFileBtn"
        >
            <i class="fas fa-plus"></i>

            <div>
                Create New File
            </div>
        </div>

        <!-- DATABASE FILES WILL APPEAR HERE -->

    </div>


    <!-- CREATE / EDIT FILE MODAL -->
    <div
        id="fileEditorModal"
        class="file-modal"
    >

        <div class="file-modal-content">

            <!-- MODAL HEADER -->
            <div class="file-modal-header">

                <div>
                    <h2 id="fileModalTitle">
                        <i class="fas fa-file-code"></i>
                        Create PHP File
                    </h2>

                    <p>
                        Create and manage your PHP file.
                    </p>
                </div>

                <button
                    type="button"
                    id="closeFileModal"
                    class="file-modal-close"
                >
                    <i class="fas fa-times"></i>
                </button>

            </div>


            <!-- FILENAME -->
            <div class="file-form-group">

                <label for="fileName">
                    File Name
                </label>

                <input
                    type="text"
                    id="fileName"
                    class="form-input"
                    placeholder="example.php"
                >

            </div>


            <!-- PHP CODE -->
            <div class="file-form-group">

                <label for="fileCode">
                    PHP Code
                </label>

                <textarea
                    id="fileCode"
                    class="form-textarea file-code-editor"
                    placeholder="<?php

$name = 'Kevs';

echo 'Hello ' . $name;
?>"
                ></textarea>

            </div>


            <!-- MODAL BUTTONS -->
            <div class="file-modal-actions">

                <button
                    type="button"
                    class="btn-primary"
                    id="saveFileBtn"
                >
                    <i class="fas fa-save"></i>
                    Save File
                </button>

                <button
                    type="button"
                    class="btn-sm"
                    id="cancelFileBtn"
                >
                    Cancel
                </button>

            </div>

        </div>

    </div>

</div>


<meta
    name="csrf-token"
    content="{{ csrf_token() }}"
>

<script src="{{ asset('js/files.js') }}"></script>

@endsection
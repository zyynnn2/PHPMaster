@extends('layouts.admin')

@section('title', 'Manage Exercises')

@section('subtitle', 'Create coding challenges for students to practice')

@section('content')

<div class="management-grid">

    <!-- CREATE EXERCISE -->
    <div class="management-card">

        <h3>
            <i class="fas fa-plus-circle"></i>
            Create New Exercise
        </h3>

        <input
            type="text"
            id="exerciseTitle"
            class="form-input"
            placeholder="Exercise Title"
        >

        <textarea
            id="exerciseDesc"
            class="form-textarea"
            placeholder="Exercise Description / Requirements"
        ></textarea>

        <select
            id="exerciseDifficulty"
            class="form-select"
        >
            <option value="easy">⭐ Easy</option>
            <option value="medium">⭐⭐ Medium</option>
            <option value="hard">⭐⭐⭐ Hard</option>
        </select>

        <textarea
            id="exerciseStarterCode"
            class="form-textarea"
            placeholder="Starter Code Template"
            style="min-height: 120px;"
>&lt;?php
// Write your solution here

function solve() {
    // Your code here
    return null;
}</textarea>

        <button
            type="button"
            class="btn-add"
            onclick="createExercise()"
        >
            <i class="fas fa-save"></i>
            Publish Exercise
        </button>

    </div>


    <!-- EXISTING EXERCISES -->
    <div class="management-card">

        <h3>
            <i class="fas fa-list-ul"></i>
            Existing Exercises
        </h3>

        <div id="exercisesList">
            <div class="empty-state">
                <i class="fas fa-code"></i>
                <p>Loading exercises...</p>
            </div>
        </div>

    </div>

</div>


<!-- EDIT EXERCISE MODAL -->

<div id="editModal" class="modal">

    <div class="modal-content">

        <h3 id="modalTitle">
            Edit Exercise
        </h3>

        <input
            type="text"
            id="editTitle"
            class="form-input"
            placeholder="Exercise Title"
        >

        <textarea
            id="editDesc"
            class="form-textarea"
            placeholder="Exercise Description"
        ></textarea>

        <select
            id="editDifficulty"
            class="form-select"
        >
            <option value="easy">⭐ Easy</option>
            <option value="medium">⭐⭐ Medium</option>
            <option value="hard">⭐⭐⭐ Hard</option>
        </select>

        <textarea
            id="editCode"
            class="form-textarea"
            placeholder="Starter Code"
            style="min-height: 140px;"
        ></textarea>

        <div class="modal-buttons">

            <button
                type="button"
                class="btn-sm btn-delete"
                onclick="closeModal()"
            >
                Cancel
            </button>

            <button
                type="button"
                class="btn-sm btn-edit"
                onclick="saveEdit()"
            >
                Save Changes
            </button>

        </div>

    </div>

</div>

@endsection
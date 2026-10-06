@extends('layouts.admin')

@section('title', 'Manage Exercises')

@section('subtitle', 'Create, edit, and organize coding exercises')

@section('content')

<div class="management-grid">

    {{-- =========================================================
         CREATE EXERCISE
    ========================================================== --}}

    <div class="management-card">

        <h3>
            <i class="fas fa-plus-circle"></i>
            Create New Exercise
        </h3>

        {{-- EXERCISE TITLE --}}
        <label for="exerciseTitle">
            Exercise Title
        </label>

        <input
            type="text"
            id="exerciseTitle"
            class="form-input"
            placeholder="e.g., Create Your First Variable"
        >

        {{-- DESCRIPTION --}}
        <label for="exerciseDesc">
            Description
        </label>

        <textarea
            id="exerciseDesc"
            class="form-textarea"
            placeholder="Describe what the student needs to accomplish..."
        ></textarea>

        {{-- REQUIRED LESSON --}}
        <label for="exerciseLesson">
            Required Lesson
        </label>

        <select
            id="exerciseLesson"
            class="form-select"
        >
            <option value="">
                Select a lesson
            </option>

            @foreach($lessons as $lesson)

                <option value="{{ $lesson->id }}">
                    Lesson {{ $loop->iteration }} - {{ $lesson->title }}
                </option>

            @endforeach

        </select>

        <small class="form-help">
            Students must complete this lesson before they can access this exercise.
        </small>


        {{-- EXERCISE NUMBER --}}
        <label for="exerciseNumber">
            Exercise Number
        </label>

        <input
            type="number"
            id="exerciseNumber"
            class="form-input"
            min="1"
            value="1"
            placeholder="e.g., 1"
        >

        <small class="form-help">
            The order of this exercise inside the selected lesson.
        </small>


        {{-- DIFFICULTY --}}
        <label for="exerciseDifficulty">
            Difficulty
        </label>

        <select
            id="exerciseDifficulty"
            class="form-select"
        >

            <option value="easy">
                ⭐ Easy
            </option>

            <option value="medium">
                ⭐⭐ Medium
            </option>

            <option value="hard">
                ⭐⭐⭐ Hard
            </option>

        </select>


        {{-- INSTRUCTIONS --}}
        <label for="exerciseInstructions">
            Instructions
        </label>

        <textarea
            id="exerciseInstructions"
            class="form-textarea"
            placeholder="Tell the student exactly what they need to do..."
        ></textarea>


        {{-- STARTER CODE --}}
        <label for="exerciseStarterCode">
            Starter PHP Code
        </label>

        <textarea
            id="exerciseStarterCode"
            class="form-textarea code-input"
            placeholder="Starter PHP code..."
        ><?php
// Write your solution here
?></textarea>


    


        {{-- PUBLISH --}}
        <button
            type="button"
            class="btn-add"
            onclick="createExercise()"
        >

            <i class="fas fa-save"></i>
            Publish Exercise

        </button>

    </div>


    {{-- =========================================================
         EXISTING EXERCISES
    ========================================================== --}}

    <div class="management-card">

        <h3>
            <i class="fas fa-list-ul"></i>
            Existing Exercises
        </h3>

        <div id="exercisesList">

            <div class="empty-state">

                <i class="fas fa-spinner fa-spin"></i>

                <p>
                    Loading exercises...
                </p>

            </div>

        </div>

    </div>

</div>


{{-- =========================================================
     EDIT EXERCISE MODAL
========================================================== --}}

<div
    id="editModal"
    class="modal"
>

    <div class="modal-content">

        {{-- HEADER --}}
        <div class="modal-header">

            <div>

                <h3 id="modalTitle">
                    Edit Exercise
                </h3>

                <p class="modal-subtitle">
                    Update the exercise information and lesson requirement.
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


        {{-- BODY --}}
        <div class="modal-body">

            {{-- TITLE --}}
            <label for="editTitle">
                Exercise Title
            </label>

            <input
                type="text"
                id="editTitle"
                class="form-input"
                placeholder="Exercise title"
            >


            {{-- DESCRIPTION --}}
            <label for="editDesc">
                Description
            </label>

            <textarea
                id="editDesc"
                class="form-textarea"
                placeholder="Exercise description"
            ></textarea>


            {{-- REQUIRED LESSON --}}
            <label for="editLesson">
                Required Lesson
            </label>

            <select
                id="editLesson"
                class="form-select"
            >

                <option value="">
                    Select a lesson
                </option>

                @foreach($lessons as $lesson)

                    <option value="{{ $lesson->id }}">
                        Lesson {{ $loop->iteration }} - {{ $lesson->title }}
                    </option>

                @endforeach

            </select>

            <small class="form-help">
                Students must complete the selected lesson before this exercise is unlocked.
            </small>


            {{-- EXERCISE NUMBER --}}
            <label for="editExerciseNumber">
                Exercise Number
            </label>

            <input
                type="number"
                id="editExerciseNumber"
                class="form-input"
                min="1"
                value="1"
            >


            {{-- DIFFICULTY --}}
            <label for="editDifficulty">
                Difficulty
            </label>

            <select
                id="editDifficulty"
                class="form-select"
            >

                <option value="easy">
                    ⭐ Easy
                </option>

                <option value="medium">
                    ⭐⭐ Medium
                </option>

                <option value="hard">
                    ⭐⭐⭐ Hard
                </option>

            </select>


            {{-- INSTRUCTIONS --}}
            <label for="editInstructions">
                Instructions
            </label>

            <textarea
                id="editInstructions"
                class="form-textarea"
                placeholder="Exercise instructions..."
            ></textarea>


            {{-- STARTER CODE --}}
            <label for="editCode">
                Starter PHP Code
            </label>

            <textarea
                id="editCode"
                class="form-textarea code-input"
                placeholder="Starter PHP code..."
                style="min-height:160px;"
            ></textarea>


        </div>


        {{-- FOOTER --}}
        <div class="modal-footer">

        

            <button
                type="button"
                class="btn-add"
                onclick="saveExerciseChanges()"
            >

                <i class="fas fa-save"></i>
                Save Changes

            </button>

        </div>

    </div>

</div>

@endsection


@section('scripts')

<script src="{{ asset('js/adminExercises.js') }}"></script>

@endsection

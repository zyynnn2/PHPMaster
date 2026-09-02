@extends('layouts.app')

@section('content')

<div class="module-content">

    <!-- HEADER -->
    <div class="header">
        <div>
            <h1 class="page-title">
                {{ $exercise->title }}
            </h1>

            <p class="page-subtitle">
                {{ ucfirst($exercise->difficulty) }} Exercise
            </p>
        </div>

        <a
            href="{{ route('exercises') }}"
            class="btn-sm"
            style="text-decoration:none;"
        >
            <i class="fas fa-arrow-left"></i>
            Back to Exercises
        </a>
    </div>


    <!-- EXERCISE INFORMATION -->
    <div class="management-card">

        <div class="item-header">

            <h2>
                <i class="fas fa-code"></i>
                {{ $exercise->title }}
            </h2>

            <span class="badge badge-{{ $exercise->difficulty }}">
                {{ ucfirst($exercise->difficulty) }}
            </span>

        </div>


        <!-- DESCRIPTION -->
        <div style="margin-top:20px;">

            <h3>
                <i class="fas fa-info-circle"></i>
                Description
            </h3>

            <p style="margin-top:10px;">
                {{ $exercise->description ?? 'No description provided.' }}
            </p>

        </div>


        <!-- INSTRUCTIONS -->
        @if(!empty($exercise->instructions))

            <div style="margin-top:30px;">

                <h3>
                    <i class="fas fa-list-check"></i>
                    Instructions
                </h3>

                <p
                    style="
                        margin-top:10px;
                        white-space:pre-wrap;
                    "
                >
                    {{ $exercise->instructions }}
                </p>

            </div>

        @endif


        <!-- STARTER CODE -->
        <div style="margin-top:30px;">

            <h3>
                <i class="fas fa-file-code"></i>
                Starter Code
            </h3>

            <pre
                style="
                    margin-top:15px;
                    padding:20px;
                    border-radius:10px;
                    overflow:auto;
                    background:#111827;
                    color:#f3f4f6;
                    white-space:pre-wrap;
                "
            ><code>{{ $exercise->starter_code }}</code></pre>

        </div>


        <!-- START CODING -->
        <div style="margin-top:30px;">

            <button
                type="button"
                class="btn-add"
                id="startCodingBtn"
            >
                <i class="fas fa-play"></i>
                Start Coding
            </button>

        </div>

    </div>


    <!-- CODE EDITOR -->
    <div
        class="management-card"
        id="codingArea"
        style="display:none; margin-top:20px;"
    >

        <h3>
            <i class="fas fa-terminal"></i>
            Your Solution
        </h3>


        <form
            id="exerciseForm"
            action="{{ route('exercises.submit', $exercise->id) }}"
            method="POST"
        >

            @csrf


            <textarea
                name="code"
                id="codeEditor"
                class="form-textarea"
                style="
                    min-height:400px;
                    margin-top:15px;
                    font-family:monospace;
                    resize:vertical;
                "
                placeholder="Write your PHP solution here..."
            >{{ $exercise->starter_code }}</textarea>


            <!-- BUTTONS -->
            <div
                style="
                    display:flex;
                    gap:10px;
                    margin-top:15px;
                    flex-wrap:wrap;
                "
            >

                <button
                    type="submit"
                    class="btn-add"
                    id="submitExerciseBtn"
                >
                    <i class="fas fa-paper-plane"></i>
                    Submit Solution
                </button>


                <button
                    type="button"
                    class="btn-sm"
                    id="resetCodeBtn"
                >
                    <i class="fas fa-undo"></i>
                    Reset
                </button>

            </div>

        </form>

    </div>




</div>

@endsection


@section('scripts')

<script>
    window.exercisesUrl = "{{ route('exercises') }}";
</script>

<script src="{{ asset('js/exercise.js') }}"></script>

@endsection
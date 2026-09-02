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
                {{ ucfirst($exercise->difficulty) }}
            </p>

        </div>

        <a
            href="{{ route('exercises') }}"
            class="btn-sm"
        >
            <i class="fas fa-arrow-left"></i>
            Back to Exercises
        </a>

    </div>


    <!-- EXERCISE -->

    <div class="management-card">

        <h2>
            {{ $exercise->title }}
        </h2>


        <p style="margin-top:10px;">
            {{ $exercise->description }}
        </p>


        <!-- CODE EDITOR -->

        <div style="margin-top:25px;">

            <h3>
                <i class="fas fa-code"></i>
                Your Code
            </h3>


            <textarea
                id="exerciseCode"
                class="form-textarea"
                style="
                    margin-top:15px;
                    min-height:350px;
                    font-family:monospace;
                    font-size:14px;
                    resize:vertical;
                "
            >{{ $exercise->starter_code }}</textarea>

        </div>


        <!-- SUBMIT -->

        <div
            style="
                margin-top:20px;
                display:flex;
                align-items:center;
                gap:15px;
            "
        >

            <button
                type="button"
                id="submitExerciseBtn"
                class="btn-add"
                onclick="submitExercise()"
            >

                <i class="fas fa-paper-plane"></i>

                Submit Exercise

            </button>


            <span
                id="submissionStatus"
                style="display:none;"
            ></span>

        </div>


        <!-- RESULT -->

        <div
            id="submissionResult"
            style="
                display:none;
                margin-top:20px;
                padding:15px;
                border-radius:8px;
            "
        ></div>

    </div>

</div>


<script>

async function submitExercise()
{
    const code =
        document.getElementById('exerciseCode').value;

    const button =
        document.getElementById('submitExerciseBtn');

    const result =
        document.getElementById('submissionResult');


    if (!code.trim()) {

        showExerciseResult(
            'Please write some code before submitting.',
            'error'
        );

        return;
    }


    // Disable button

    button.disabled = true;

    button.innerHTML = `
        <i class="fas fa-spinner fa-spin"></i>
        Submitting...
    `;


    try {

        const response = await fetch(
            "{{ route('exercises.submit', $exercise->id) }}",
            {

                method: 'POST',

                headers: {

                    'Content-Type':
                        'application/json',

                    'Accept':
                        'application/json',

                    'X-CSRF-TOKEN':
                        document
                            .querySelector(
                                'meta[name="csrf-token"]'
                            )
                            ?.getAttribute('content')

                },

                credentials:
                    'same-origin',

                body: JSON.stringify({

                    code: code

                })

            }
        );


        const data =
            await response.json();


        if (!response.ok) {

            throw new Error(
                data.message ||
                'Unable to submit exercise.'
            );

        }


        showExerciseResult(
            'Exercise submitted successfully!',
            'success'
        );


        console.log(
            'Submission:',
            data.submission
        );


    }
    catch (error) {

        console.error(error);


        showExerciseResult(
            error.message ||
            'Something went wrong.',
            'error'
        );

    }
    finally {

        button.disabled = false;

        button.innerHTML = `
            <i class="fas fa-paper-plane"></i>
            Submit Exercise
        `;

    }
}


function showExerciseResult(message, type)
{

    const result =
        document.getElementById(
            'submissionResult'
        );


    result.style.display = 'block';

    result.textContent = message;


    if (type === 'success') {

        result.style.border =
            '1px solid #10b981';

    }
    else {

        result.style.border =
            '1px solid #ef4444';

    }

}

</script>

@endsection
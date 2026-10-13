document.addEventListener('DOMContentLoaded', function () {

    console.log('exercise.js loaded');

    // ============================================================
    // ELEMENTS
    // ============================================================

    const startButton = document.getElementById('startCodingBtn');
    const codingArea = document.getElementById('codingArea');
    const resetButton = document.getElementById('resetCodeBtn');
    const codeEditor = document.getElementById('codeEditor');

    const exerciseForm = document.getElementById('exerciseForm');
    const submitButton = document.getElementById('submitExerciseBtn');

    const evaluationResult = document.getElementById('evaluationResult');
    const evaluationLoading = document.getElementById('evaluationLoading');

    const evaluationStatus = document.getElementById('evaluationStatus');
    const evaluationFeedback = document.getElementById('evaluationFeedback');
    const evaluationError = document.getElementById('evaluationError');
    const evaluationSuggestion = document.getElementById('evaluationSuggestion');

    const passedMessage = document.getElementById('passedMessage');
    const failedMessage = document.getElementById('failedMessage');


    // ============================================================
    // CHECK ELEMENTS
    // ============================================================

    console.log('Start button:', startButton);
    console.log('Coding area:', codingArea);
    console.log('Code editor:', codeEditor);


    // ============================================================
    // START CODING
    // ============================================================

    if (startButton && codingArea && codeEditor) {

        startButton.addEventListener('click', function () {

            console.log('Start Coding clicked');

            codingArea.style.display = 'block';
            startButton.style.display = 'none';

            codeEditor.focus();

            // Scroll to editor
            codingArea.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        });

    } else {

        console.error('Start Coding elements not found.');

    }


    // ============================================================
    // STARTER CODE
    // ============================================================

    const starterCode = codeEditor
        ? codeEditor.value
        : '';


    // ============================================================
    // RESET CODE
    // ============================================================

    if (resetButton && codeEditor) {

        resetButton.addEventListener('click', function () {

            const confirmed = confirm(
                'Reset your code to the starter code?'
            );

            if (!confirmed) {
                return;
            }

            codeEditor.value = starterCode;

            codeEditor.focus();

        });

    }


    // ============================================================
// SUBMIT EXERCISE
// ============================================================

if (exerciseForm) {

    exerciseForm.addEventListener('submit', async function (event) {

        event.preventDefault();

        console.log('Submitting exercise...');

        // --------------------------------------------------------
        // CHECK CODE
        // --------------------------------------------------------

        if (!codeEditor || !codeEditor.value.trim()) {

            alert('Please write your PHP solution first.');

            return;
        }

        // --------------------------------------------------------
        // SHOW LOADING
        // --------------------------------------------------------

        if (evaluationLoading) {
            evaluationLoading.style.display = 'block';
        }

        if (evaluationResult) {
            evaluationResult.style.display = 'none';
        }

        if (passedMessage) {
            passedMessage.style.display = 'none';
        }

        if (failedMessage) {
            failedMessage.style.display = 'none';
        }

        // --------------------------------------------------------
        // DISABLE SUBMIT BUTTON
        // --------------------------------------------------------

        if (submitButton) {

            submitButton.disabled = true;

            submitButton.innerHTML = `
                <i class="fas fa-spinner fa-spin"></i>
                Evaluating...
            `;
        }

        // --------------------------------------------------------
        // FORM DATA
        // --------------------------------------------------------

        const formData = new FormData(exerciseForm);

        try {

            // ----------------------------------------------------
            // SEND TO LARAVEL
            // ----------------------------------------------------

            const response = await fetch(
                exerciseForm.action,
                {
                    method: 'POST',
                    body: formData,

                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },

                    credentials: 'same-origin'
                }
            );

            // ----------------------------------------------------
            // GET RESPONSE
            // ----------------------------------------------------

            const data = await response.json();

            console.log('Submission response:', data);

            // ----------------------------------------------------
            // HIDE LOADING
            // ----------------------------------------------------

            if (evaluationLoading) {
                evaluationLoading.style.display = 'none';
            }

            // ----------------------------------------------------
            // SERVER ERROR
            // ----------------------------------------------------

            if (!response.ok || data.success === false) {

                showEvaluationError(
                    data.message ||
                    'Something went wrong while submitting your solution.'
                );

                resetSubmitButton();

                return;
            }

            // ----------------------------------------------------
            // GET SAVED SUBMISSION
            // ----------------------------------------------------

            const submission = data.submission;

            // ----------------------------------------------------
            // GET GEMINI EVALUATION
            // ----------------------------------------------------

            const evaluation = data.evaluation;

            if (!evaluation) {

                showEvaluationError(
                    'The server did not return a Gemini evaluation.'
                );

                resetSubmitButton();

                return;
            }

            console.log('Gemini evaluation:', evaluation);

            console.log('Saved submission:', submission);

            // ----------------------------------------------------
            // IMPORTANT
            // ----------------------------------------------------
            // The evaluation has already been saved by Laravel.
            //
            // We DO NOT display the full evaluation here.
            //
            // The user sees the successful submission popup.
            //
            // The evaluation can be viewed from:
            //
            // Submission History
            //
            // ----------------------------------------------------

            showSubmissionSuccess();

            resetSubmitButton();

        } catch (error) {

            console.error(
                'Exercise submission error:',
                error
            );

            if (evaluationLoading) {
                evaluationLoading.style.display = 'none';
            }

            showEvaluationError(
                'Unable to connect to the server. Please try again.'
            );

            resetSubmitButton();
        }
    });
}

    


    // ============================================================
    // RESET SUBMIT BUTTON
    // ============================================================

    function resetSubmitButton() {

        if (!submitButton) {
            return;
        }

        submitButton.disabled = false;

        submitButton.innerHTML = `
            <i class="fas fa-paper-plane"></i>
            Submit Solution
        `;
    }


    // ============================================================
    // DISPLAY EVALUATION
    // ============================================================

    function showSubmissionSuccess() {

    const popup = document.createElement('div');

    popup.innerHTML = `
        <div style="
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            padding: 20px;
        ">

            <div style="
                width: 100%;
                max-width: 380px;
                background: #fff;
                border-radius: 16px;
                padding: 30px;
                text-align: center;
                box-shadow: 0 20px 50px rgba(0,0,0,.2);
            ">

                <div style="
                    width: 60px;
                    height: 60px;
                    margin: 0 auto 16px;
                    border-radius: 50%;
                    background: #ecfdf5;
                    color: #059669;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 28px;
                ">
                    <i class="fas fa-check"></i>
                </div>

                <h2 style="
                    margin: 0 0 10px;
                    font-size: 22px;
                ">
                    Submission Successful
                </h2>

                <p style="
                    margin: 0 0 25px;
                    color: #6b7280;
                ">
                    Check Submission History for your evaluation.
                </p>

                <button
                    type="button"
                    id="submissionSuccessBtn"
                    style="
                        width: 100%;
                        padding: 12px 20px;
                        border: none;
                        border-radius: 10px;
                        background: #4361ee;
                        color: white;
                        font-size: 15px;
                        font-weight: 600;
                        cursor: pointer;
                    "
                >
                    Continue
                </button>

            </div>

        </div>
    `;

    document.body.appendChild(popup);

    document
    .getElementById('submissionSuccessBtn')
    .addEventListener('click', function () {
        window.location.href = '/submissions/history';
    });
}

    function displayEvaluation(evaluation) {

        const status = String(
            evaluation.status || 'failed'
        ).toLowerCase();

        const feedback =
            evaluation.feedback ||
            'No feedback was provided.';

        const error =
            evaluation.error ||
            'None';

        const suggestion =
            evaluation.suggestion ||
            'No suggestion was provided.';


        // --------------------------------------------------------
        // SHOW RESULT
        // --------------------------------------------------------

        if (evaluationResult) {
            evaluationResult.style.display = 'block';
        }


        // --------------------------------------------------------
        // TEXT
        // --------------------------------------------------------

        if (evaluationFeedback) {
            evaluationFeedback.textContent = feedback;
        }

        if (evaluationError) {
            evaluationError.textContent = error;
        }

        if (evaluationSuggestion) {
            evaluationSuggestion.textContent = suggestion;
        }


        // --------------------------------------------------------
        // STATUS
        // --------------------------------------------------------

        if (status === 'passed') {

            if (evaluationStatus) {
                evaluationStatus.textContent = 'Passed';
                evaluationStatus.className =
                    'badge badge-easy';
            }

            if (passedMessage) {
                passedMessage.style.display = 'block';
            }

            if (failedMessage) {
                failedMessage.style.display = 'none';
            }

        } else {

            if (evaluationStatus) {
                evaluationStatus.textContent = 'Failed';
                evaluationStatus.className =
                    'badge badge-hard';
            }

            if (passedMessage) {
                passedMessage.style.display = 'none';
            }

            if (failedMessage) {
                failedMessage.style.display = 'block';
            }
        }


        // --------------------------------------------------------
        // SCROLL
        // --------------------------------------------------------

        if (evaluationResult) {

            evaluationResult.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

        }

    }


    // ============================================================
    // ERROR
    // ============================================================

    function showEvaluationError(message) {

        if (evaluationResult) {
            evaluationResult.style.display = 'block';
        }

        if (evaluationStatus) {
            evaluationStatus.textContent = 'Error';
            evaluationStatus.className =
                'badge badge-hard';
        }

        if (evaluationFeedback) {
            evaluationFeedback.textContent = message;
        }

        if (evaluationError) {
            evaluationError.textContent =
                'The submission could not be evaluated.';
        }

        if (evaluationSuggestion) {
            evaluationSuggestion.textContent =
                'Please try submitting your PHP code again.';
        }

        if (passedMessage) {
            passedMessage.style.display = 'none';
        }

        if (failedMessage) {
            failedMessage.style.display = 'none';
        }

        if (evaluationResult) {

            evaluationResult.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

        }

    }

});

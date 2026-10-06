// ============================================================
// PHP MASTER - EXERCISE MANAGEMENT
// ============================================================


// ============================================================
// LOAD EXERCISES
// ============================================================

async function loadExercises() {

    const container = document.getElementById('exercisesList');

    if (!container) {
        return;
    }

    container.innerHTML = `
        <div class="empty-state">
            <i class="fas fa-spinner fa-spin"></i>
            <p>Loading exercises...</p>
        </div>
    `;

    try {

        const exercises = await apiRequest(
            '/admin/exercises/data'
        );

        renderExercises(
            Array.isArray(exercises)
                ? exercises
                : []
        );

    } catch (error) {

        console.error(
            'Exercise loading error:',
            error
        );

        container.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-exclamation-circle"></i>
                <p>Unable to load exercises.</p>
            </div>
        `;

        showNotification(
            error.message || 'Failed to load exercises.',
            'error'
        );
    }
}


// ============================================================
// RENDER EXERCISES
// ============================================================

function renderExercises(exercises) {

    const container = document.getElementById(
        'exercisesList'
    );

    if (!container) {
        return;
    }

    if (
        !Array.isArray(exercises) ||
        exercises.length === 0
    ) {

        container.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-code"></i>
                <p>
                    No exercises yet.
                    Create your first exercise!
                </p>
            </div>
        `;

        return;
    }

    container.innerHTML = exercises.map(exercise => {

        const description =
            exercise.description ||
            'No description provided';

        const difficulty =
            exercise.difficulty ||
            'easy';

        const createdAt =
            formatDate(exercise.created_at);

        return `
            <div class="list-item">

                <div class="item-header">

                    <span class="item-title">

                        <i class="fas fa-code"></i>

                        ${escapeHtml(
                            exercise.title || 'Untitled Exercise'
                        )}

                    </span>

                    <span
                        class="badge badge-${escapeHtml(
                            difficulty
                        )}"
                    >
                        ${escapeHtml(difficulty)}
                    </span>

                </div>


                <div class="item-desc">

                    ${escapeHtml(
                        description.substring(0, 100)
                    )}

                    ${
                        description.length > 100
                            ? '...'
                            : ''
                    }

                </div>


                <div class="item-meta">

                    <span>

                        <i class="far fa-calendar"></i>

                        ${createdAt}

                    </span>

                    <span>

                        <i class="fas fa-book"></i>

                        Lesson ${
                            exercise.lesson?.title
                                ? escapeHtml(exercise.lesson.title)
                                : exercise.lesson_id || 'N/A'
                        }

                    </span>

                    <span>

                        <i class="fas fa-list-ol"></i>

                        Exercise #${
                            exercise.exercise_number || 'N/A'
                        }

                    </span>

                </div>


                <div class="action-buttons">

                    <button
                        type="button"
                        class="btn-sm btn-edit"
                        onclick="openEditExercise(${Number(
                            exercise.id
                        )})"
                    >

                        <i class="fas fa-edit"></i>
                        Edit

                    </button>


                    <button
                        type="button"
                        class="btn-sm btn-delete"
                        onclick="deleteExercise(${Number(
                            exercise.id
                        )})"
                    >

                        <i class="fas fa-trash"></i>
                        Delete

                    </button>

                </div>

            </div>
        `;

    }).join('');
}


// ============================================================
// CREATE EXERCISE
// ============================================================

async function createExercise() {

    const titleInput = document.getElementById('exerciseTitle');
    const descriptionInput = document.getElementById('exerciseDesc');
    const lessonInput = document.getElementById('exerciseLesson');
    const numberInput = document.getElementById('exerciseNumber');
    const difficultyInput = document.getElementById('exerciseDifficulty');
    const instructionsInput = document.getElementById('exerciseInstructions');
    const starterCodeInput = document.getElementById('exerciseStarterCode');
    

    const title = titleInput?.value.trim() || '';
    const description = descriptionInput?.value.trim() || '';
    const lessonId = lessonInput?.value || '';
    const exerciseNumber = numberInput?.value || '';
    const difficulty = difficultyInput?.value || 'easy';
    const instructions = instructionsInput?.value.trim() || '';
    const starterCode = starterCodeInput?.value || '';
    

    // ==============================
    // VALIDATION
    // ==============================

    if (!lessonId) {
        showNotification(
            'Please select a required lesson.',
            'error'
        );
        return;
    }

    if (!exerciseNumber || Number(exerciseNumber) < 1) {
        showNotification(
            'Please enter a valid exercise number.',
            'error'
        );
        return;
    }

    if (!title) {
        showNotification(
            'Please enter an exercise title.',
            'error'
        );
        return;
    }

    if (!['easy', 'medium', 'hard'].includes(difficulty)) {
        showNotification(
            'Please select a valid difficulty.',
            'error'
        );
        return;
    }

    // ==============================
    // SEND TO LARAVEL
    // ==============================

    try {

        const response = await apiRequest(
            '/admin/exercises',
            {
                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },

                body: JSON.stringify({
                    lesson_id: Number(lessonId),
                    title: title,
                    description: description || null,
                    difficulty: difficulty,
                    instructions: instructions || null,
                    starter_code: starterCode || null,
                    
                    exercise_number: Number(exerciseNumber),
                    
                })
            }
        );

        console.log(
            'Exercise created:',
            response
        );

        // ==============================
        // CLEAR FORM
        // ==============================

        if (titleInput) {
            titleInput.value = '';
        }

        if (descriptionInput) {
            descriptionInput.value = '';
        }

        if (lessonInput) {
            lessonInput.value = '';
        }

        if (numberInput) {
            numberInput.value = '1';
        }

        if (difficultyInput) {
            difficultyInput.value = 'easy';
        }

        if (instructionsInput) {
            instructionsInput.value = '';
        }

        if (starterCodeInput) {
            starterCodeInput.value = '';
        }

        

        showNotification(
            'Exercise published successfully!',
            'success'
        );

        await loadExercises();

    } catch (error) {

        console.error(
            'Create exercise error:',
            error
        );

        showNotification(
            error.message ||
            'Failed to create exercise.',
            'error'
        );
    }
}


// ============================================================
// OPEN EDIT EXERCISE
// ============================================================

async function openEditExercise(id) {

    try {

        const exercise =
            await apiRequest(
                `/admin/exercises/${id}`
            );


        // ----------------------------------------------------
        // STORE EDIT INFORMATION
        // ----------------------------------------------------

        window.editId = id;
        window.editType = 'exercise';


        // ----------------------------------------------------
        // MODAL TITLE
        // ----------------------------------------------------

        const modalTitle =
            document.getElementById('modalTitle');

        if (modalTitle) {

            modalTitle.textContent =
                'Edit Exercise';
        }


        // ----------------------------------------------------
        // TITLE
        // ----------------------------------------------------

        const editTitle =
            document.getElementById('editTitle');

        if (editTitle) {

            editTitle.value =
                exercise.title || '';
        }


        // ----------------------------------------------------
        // DESCRIPTION
        // ----------------------------------------------------

        const editDesc =
            document.getElementById('editDesc');

        if (editDesc) {

            editDesc.value =
                exercise.description || '';
        }


        // ----------------------------------------------------
        // LESSON
        // ----------------------------------------------------

        const editLesson =
            document.getElementById('editLesson');

        if (editLesson) {

            editLesson.value =
                exercise.lesson_id || '';
        }


        // ----------------------------------------------------
        // EXERCISE NUMBER
        // ----------------------------------------------------

        const editExerciseNumber =
            document.getElementById(
                'editExerciseNumber'
            );

        if (editExerciseNumber) {

            editExerciseNumber.value =
                exercise.exercise_number || 1;
        }


        // ----------------------------------------------------
        // DIFFICULTY
        // ----------------------------------------------------

        const editDifficulty =
            document.getElementById(
                'editDifficulty'
            );

        if (editDifficulty) {

            editDifficulty.value =
                exercise.difficulty || 'easy';
        }


        // ----------------------------------------------------
        // INSTRUCTIONS
        // ----------------------------------------------------

        const editInstructions =
            document.getElementById(
                'editInstructions'
            );

        if (editInstructions) {

            editInstructions.value =
                exercise.instructions || '';
        }


        // ----------------------------------------------------
        // STARTER CODE
        // ----------------------------------------------------

        const editCode =
            document.getElementById('editCode');

        if (editCode) {

            editCode.value =
                exercise.starter_code || '';
        }


        // ----------------------------------------------------
        // SOLUTION CODE
        // ----------------------------------------------------

        


        // ----------------------------------------------------
        // OPEN MODAL
        // ----------------------------------------------------

        openModal();


    } catch (error) {

        console.error(
            'Open edit exercise error:',
            error
        );

        showNotification(
            error.message ||
            'Unable to load exercise.',
            'error'
        );
    }
}

// ============================================================
// DELETE EXERCISE
// ============================================================
async function deleteExercise(id) {

    if (!id) {
        showNotification(
            'Invalid exercise selected.',
            'error'
        );
        return;
    }

    const confirmed = confirm(
        'Are you sure you want to delete this exercise?\n\nThis action cannot be undone.'
    );

    if (!confirmed) {
        return;
    }

    try {

        await apiRequest(
            `/admin/exercises/${id}`,
            {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        showNotification(
            'Exercise deleted successfully!',
            'success'
        );

        // Reload the exercise list
        await loadExercises();

    } catch (error) {

        console.error(
            'Delete exercise error:',
            error
        );

        showNotification(
            error.message ||
            'Failed to delete exercise.',
            'error'
        );
    }
}

// ============================================================
// SAVE EDIT
// ============================================================

async function saveExerciseChanges() {
alert('saveEdit() is running');
    const id = window.editId;

    if (!id) {

        showNotification(
            'No exercise selected for editing.',
            'error'
        );

        return;
    }


    // --------------------------------------------------------
    // GET INPUTS
    // --------------------------------------------------------

    const titleInput =
        document.getElementById('editTitle');

    const descriptionInput =
        document.getElementById('editDesc');

    const lessonInput =
        document.getElementById('editLesson');

    const exerciseNumberInput =
        document.getElementById(
            'editExerciseNumber'
        );

    const difficultyInput =
        document.getElementById(
            'editDifficulty'
        );

    const instructionsInput =
        document.getElementById(
            'editInstructions'
        );

    const starterCodeInput =
        document.getElementById('editCode');

    


    // --------------------------------------------------------
    // VALUES
    // --------------------------------------------------------

    const title =
        titleInput?.value.trim() || '';

    const description =
        descriptionInput?.value.trim() || '';

    const lessonId =
        lessonInput?.value || '';

    const exerciseNumber =
        exerciseNumberInput?.value || '';

    const difficulty =
        difficultyInput?.value || 'easy';

    const instructions =
        instructionsInput?.value.trim() || '';

    const starterCode =
        starterCodeInput?.value || '';

    


    // --------------------------------------------------------
    // VALIDATION
    // --------------------------------------------------------

    if (!title) {

        showNotification(
            'Please enter an exercise title.',
            'error'
        );

        return;
    }


    if (!lessonId) {

        showNotification(
            'Please select a required lesson.',
            'error'
        );

        return;
    }


    if (!exerciseNumber) {

        showNotification(
            'Please enter an exercise number.',
            'error'
        );

        return;
    }


    if (Number(exerciseNumber) < 1) {

        showNotification(
            'Exercise number must be at least 1.',
            'error'
        );

        return;
    }


    if (
        ![
            'easy',
            'medium',
            'hard'
        ].includes(difficulty)
    ) {

        showNotification(
            'Please select a valid difficulty.',
            'error'
        );

        return;
    }


    // --------------------------------------------------------
    // UPDATE
    // --------------------------------------------------------

    try {

        await apiRequest(
            `/admin/exercises/${id}`,
            {
                method: 'PUT',

                headers: {
                    'Content-Type':
                        'application/json',

                    'Accept':
                        'application/json'
                },

                body: JSON.stringify({

                    lesson_id:
                        Number(lessonId),

                    title,

                    description:
                        description || null,

                    difficulty,

                    instructions:
                        instructions || null,

                    starter_code:
                        starterCode || null,

                    

                    exercise_number:
                        Number(exerciseNumber),

                    
                })
            }
        );


        showNotification(
            'Exercise updated successfully!',
            'success'
        );


        closeModal();


        await loadExercises();


    } catch (error) {

        console.error(
            'Save exercise error:',
            error
        );

        showNotification(
            error.message ||
            'Failed to update exercise.',
            'error'
        );
    }
}


// ============================================================
// INITIALIZE
// ============================================================

document.addEventListener(
    'DOMContentLoaded',
    function () {

        loadExercises();

    }
);

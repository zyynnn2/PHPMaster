// ============================================================
// PHP MASTER - LESSON MANAGEMENT
// ============================================================


// ============================================================
// CURRENT CREATE LESSON PAGE
// ============================================================

let currentLessonPage = 1;


// ============================================================
// GET LESSON PAGES
// ============================================================

function getLessonPages() {

    const container =
        document.getElementById('lessonPages');

    if (!container) {
        return [];
    }

    const pageEditors =
        container.querySelectorAll(
            '.lesson-page-editor'
        );

    const pages = [];

    pageEditors.forEach(page => {

        const titleInput =
            page.querySelector('.page-title');

        const contentInput =
            page.querySelector('.page-content');

        pages.push({

            title: titleInput
                ? titleInput.value.trim()
                : '',

            content: contentInput
                ? contentInput.value.trim()
                : ''

        });

    });

    return pages;
}


// ============================================================
// VALIDATE LESSON PAGES
// ============================================================

function validateLessonPages(pages) {

    if (
        !Array.isArray(pages) ||
        pages.length === 0
    ) {

        showNotification(
            'A lesson must have at least one page.',
            'error'
        );

        return false;
    }


    for (
        let i = 0;
        i < pages.length;
        i++
    ) {

        if (!pages[i].title) {

            showNotification(
                `Please enter a title for Page ${i + 1}.`,
                'error'
            );

            return false;
        }


        if (!pages[i].content) {

            showNotification(
                `Please enter content for Page ${i + 1}.`,
                'error'
            );

            return false;
        }

    }

    return true;
}


// ============================================================
// ADD LESSON PAGE
// ============================================================

function addLessonPage() {

    const container =
        document.getElementById('lessonPages');

    if (!container) {
        return;
    }


    // IMPORTANT:
    // Only calculate the page number here.
    // Do NOT duplicate this declaration.

    const pageNumber =
        container.querySelectorAll(
            '.lesson-page-editor'
        ).length + 1;


    const page =
        document.createElement('div');


    page.className =
        'lesson-page-editor';

    page.dataset.page =
        pageNumber;


    page.innerHTML = `

        <div class="page-editor-header">

            <div class="page-number">

                <span>
                    ${pageNumber}
                </span>

                Page ${pageNumber}

            </div>


            <button
                type="button"
                class="btn-sm btn-delete"
                onclick="removeLessonPage(this)"
            >
                <i class="fas fa-trash"></i>
                Remove
            </button>

        </div>


        <label>
            Page Title
        </label>

        <input
            type="text"
            class="form-input page-title"
            placeholder="e.g., Creating Variables"
        >


        <label>
            Page Content
        </label>

        <textarea
            class="form-textarea page-content"
            placeholder="Write the content for this lesson page..."
        ></textarea>

    `;


    container.appendChild(page);


    // Show newly created page

    showLessonPage(pageNumber);
}


// ============================================================
// SHOW CURRENT LESSON PAGE
// ============================================================

function showLessonPage(pageNumber) {

    const pages =
        document.querySelectorAll(
            '#lessonPages .lesson-page-editor'
        );


    if (!pages.length) {
        return;
    }


    if (pageNumber < 1) {
        pageNumber = 1;
    }


    if (pageNumber > pages.length) {
        pageNumber = pages.length;
    }


    currentLessonPage =
        pageNumber;


    pages.forEach((page, index) => {

        const isCurrent =
            index + 1 === currentLessonPage;


        page.style.display =
            isCurrent
                ? 'block'
                : 'none';

    });


    updateLessonPageNavigation();
}


// ============================================================
// UPDATE PAGE NAVIGATION
// ============================================================

function updateLessonPageNavigation() {

    const pages =
        document.querySelectorAll(
            '#lessonPages .lesson-page-editor'
        );


    const indicator =
        document.getElementById(
            'lessonPageIndicator'
        );


    const previousButton =
        document.getElementById(
            'prevLessonPage'
        );


    const nextButton =
        document.getElementById(
            'nextLessonPage'
        );


    const totalPages =
        pages.length;


    // Page indicator

    if (indicator) {

        indicator.textContent =
            `Page ${currentLessonPage} of ${totalPages}`;

    }


    // Previous

    if (previousButton) {

        previousButton.disabled =
            currentLessonPage === 1;

    }


    // Next

    if (nextButton) {

        nextButton.disabled =
            currentLessonPage === totalPages;

    }

}


// ============================================================
// PREVIOUS PAGE
// ============================================================

function previousLessonPage() {

    if (currentLessonPage > 1) {

        showLessonPage(
            currentLessonPage - 1
        );

    }

}


// ============================================================
// NEXT PAGE
// ============================================================

function nextLessonPage() {

    const pages =
        document.querySelectorAll(
            '#lessonPages .lesson-page-editor'
        );


    if (
        currentLessonPage <
        pages.length
    ) {

        showLessonPage(
            currentLessonPage + 1
        );

    }

}


// ============================================================
// REMOVE LESSON PAGE
// ============================================================

function removeLessonPage(button) {

    const container =
        document.getElementById(
            'lessonPages'
        );


    if (!container) {
        return;
    }


    const pages =
        container.querySelectorAll(
            '.lesson-page-editor'
        );


    if (pages.length <= 1) {

        showNotification(
            'A lesson must have at least one page.',
            'error'
        );

        return;
    }


    const page =
        button.closest(
            '.lesson-page-editor'
        );


    if (page) {

        const removedPageNumber =
            Number(page.dataset.page);

        page.remove();


        // If the removed page was before
        // the current page, move current page back.

        if (
            removedPageNumber <=
            currentLessonPage
        ) {

            currentLessonPage =
                Math.max(
                    1,
                    currentLessonPage - 1
                );

        }

    }


    renumberLessonPages();


    showLessonPage(
        currentLessonPage
    );

}


// ============================================================
// RENUMBER LESSON PAGES
// ============================================================

function renumberLessonPages() {

    const container =
        document.getElementById(
            'lessonPages'
        );


    if (!container) {
        return;
    }


    const pages =
        container.querySelectorAll(
            '.lesson-page-editor'
        );


    pages.forEach((page, index) => {

        const number =
            index + 1;


        page.dataset.page =
            number;


        const numberElement =
            page.querySelector(
                '.page-number'
            );


        if (numberElement) {

            numberElement.innerHTML = `

                <span>
                    ${number}
                </span>

                Page ${number}

            `;


            const header =
                numberElement.parentElement;


            const removeButton =
                page.querySelector(
                    '.btn-delete'
                );


            if (
                removeButton &&
                header
            ) {

                header.appendChild(
                    removeButton
                );

            }

        }

    });


    // Make sure current page is valid

    if (
        currentLessonPage >
        pages.length
    ) {

        currentLessonPage =
            pages.length;

    }

}


// ============================================================
// CLEAR LESSON FORM
// ============================================================

function clearLessonForm() {

    const titleInput =
        document.getElementById(
            'lessonTitle'
        );


    const descriptionInput =
        document.getElementById(
            'lessonDesc'
        );


    const difficultyInput =
        document.getElementById(
            'lessonDifficulty'
        );




    if (titleInput) {
        titleInput.value = '';
    }


    if (descriptionInput) {
        descriptionInput.value = '';
    }


    if (difficultyInput) {

        difficultyInput.value =
            'beginner';

    }




    const pagesContainer =
        document.getElementById(
            'lessonPages'
        );


    if (!pagesContainer) {
        return;
    }


    // Reset back to Page 1

    pagesContainer.innerHTML = `

        <div
            class="lesson-page-editor"
            data-page="1"
        >

            <div class="page-editor-header">

                <div class="page-number">

                    <span>1</span>

                    Page 1

                </div>

            </div>


            <label>
                Page Title
            </label>

            <input
                type="text"
                class="form-input page-title"
                placeholder="e.g., Introduction to Variables"
            >


            <label>
                Page Content
            </label>

            <textarea
                class="form-textarea page-content"
                placeholder="Write the content for this lesson page..."
            ></textarea>

        </div>

    `;


    currentLessonPage = 1;


    updateLessonPageNavigation();

}


// ============================================================
// LOAD LESSONS
// ============================================================

async function loadLessons() {

    const container =
        document.getElementById(
            'lessonsList'
        );


    if (!container) {
        return;
    }


    container.innerHTML = `

        <div class="empty-state">

            <i class="fas fa-spinner fa-spin"></i>

            <p>
                Loading lessons...
            </p>

        </div>

    `;


    try {

        const lessons =
            await apiRequest(
                '/admin/lessons/data'
            );


        renderLessons(
            Array.isArray(lessons)
                ? lessons
                : []
        );


        loadOverview();


    } catch (error) {

        console.error(
            'Lesson loading error:',
            error
        );


        container.innerHTML = `

            <div class="empty-state">

                <i class="fas fa-exclamation-circle"></i>

                <p>
                    Unable to load lessons.
                </p>

            </div>

        `;


        showNotification(
            error.message ||
            'Failed to load lessons.',
            'error'
        );

    }

}


// ============================================================
// RENDER LESSONS
// ============================================================

function renderLessons(lessons) {

    const container =
        document.getElementById(
            'lessonsList'
        );


    if (!container) {
        return;
    }


    if (
        !Array.isArray(lessons) ||
        lessons.length === 0
    ) {

        container.innerHTML = `

            <div class="empty-state">

                <i class="fas fa-book-open"></i>

                <p>
                    No lessons yet.
                    Create your first lesson!
                </p>

            </div>

        `;

        return;
    }


    container.innerHTML =
        lessons.map(lesson => {

            const description =
                lesson.description ||
                'No description provided';


            const difficulty =
                lesson.difficulty ||
                'beginner';


            


            const createdAt =
                formatDate(
                    lesson.created_at
                );


            const pageCount =
                Array.isArray(lesson.pages)
                    ? lesson.pages.length
                    : 0;


            return `

                <div class="list-item">

                    <div class="item-header">

                        <span class="item-title">

                            <i class="fas fa-book"></i>

                            ${escapeHtml(
                                lesson.title ||
                                'Untitled Lesson'
                            )}

                        </span>


                        <span
                            class="badge badge-${escapeHtml(
                                difficulty
                            )}"
                        >

                            ${escapeHtml(
                                difficulty
                            )}

                        </span>

                    </div>


                    <div class="item-desc">

                        ${escapeHtml(
                            description.substring(
                                0,
                                100
                            )
                        )}

                        ${
                            description.length > 100
                                ? '...'
                                : ''
                        }

                    </div>


                    <div class="item-meta">

                        <span>

                            <i class="fas fa-file-alt"></i>

                            ${pageCount}

                            page${
                                pageCount !== 1
                                    ? 's'
                                    : ''
                            }

                        </span>


                    


                        <span>

                            <i class="far fa-calendar"></i>

                            ${createdAt}

                        </span>

                    </div>


                    <div class="action-buttons">

                        <button
                            type="button"
                            class="btn-sm btn-edit"
                            onclick="openEditLesson(${Number(
                                lesson.id
                            )})"
                        >

                            <i class="fas fa-edit"></i>

                            Edit

                        </button>


                        <button
                            type="button"
                            class="btn-sm btn-delete"
                            onclick="deleteLesson(${Number(
                                lesson.id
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
// CREATE LESSON
// ============================================================

async function createLesson() {

    const titleInput =
        document.getElementById(
            'lessonTitle'
        );


    const descriptionInput =
        document.getElementById(
            'lessonDesc'
        );


    const difficultyInput =
        document.getElementById(
            'lessonDifficulty'
        );



    const title =
        titleInput?.value.trim() || '';


    const description =
        descriptionInput?.value.trim() || '';


    const difficulty =
        difficultyInput?.value ||
        'beginner';


  


    if (!title) {

        showNotification(
            'Please enter a lesson title.',
            'error'
        );

        return;

    }


    if (
        ![
            'beginner',
            'intermediate',
            'advanced'
        ].includes(difficulty)
    ) {

        showNotification(
            'Please select a valid difficulty.',
            'error'
        );

        return;

    }


    const pages =
        getLessonPages();


    if (
        !validateLessonPages(pages)
    ) {

        return;

    }


    try {

        await apiRequest(
            '/admin/lessons',
            {

                method: 'POST',

                headers: {
                    'Content-Type':
                        'application/json'
                },

                body: JSON.stringify({

                    title,

                    description:
                        description ||
                        'No description provided',

                    difficulty,

                

                    pages

                })

            }
        );


        clearLessonForm();


        showNotification(
            'Lesson created successfully!',
            'success'
        );


        await loadLessons();


    } catch (error) {

        console.error(
            'Create lesson error:',
            error
        );


        showNotification(
            error.message ||
            'Failed to create lesson.',
            'error'
        );

    }

}


// ============================================================
// DELETE LESSON
// ============================================================

async function deleteLesson(id) {

    if (
        !confirm(
            'Delete this lesson?\n\n' +
            'This action cannot be undone.'
        )
    ) {

        return;

    }


    try {

        await apiRequest(
            `/admin/lessons/${id}`,
            {
                method: 'DELETE'
            }
        );


        showNotification(
            'Lesson deleted successfully.',
            'success'
        );


        await loadLessons();


    } catch (error) {

        console.error(
            'Delete lesson error:',
            error
        );


        showNotification(
            error.message ||
            'Failed to delete lesson.',
            'error'
        );

    }

}


// ============================================================
// ADD EDIT PAGE
// ============================================================

function addEditPage(pageData = {}) {

    const container =
        document.getElementById(
            'editLessonPages'
        );


    if (!container) {
        return;
    }


    const pageNumber =
        container.querySelectorAll(
            '.lesson-page-editor'
        ).length + 1;


    const page =
        document.createElement('div');


    page.className =
        'lesson-page-editor';


    page.dataset.page =
        pageNumber;


    page.innerHTML = `

        <div class="page-editor-header">

            <div class="page-number">

                <span>
                    ${pageNumber}
                </span>

                Page ${pageNumber}

            </div>


            <button
                type="button"
                class="btn-sm btn-delete"
                onclick="removeEditPage(this)"
            >

                <i class="fas fa-trash"></i>

                Remove

            </button>

        </div>


        <label>
            Page Title
        </label>

        <input
            type="text"
            class="form-input page-title"
            placeholder="Page title"
            value="${escapeHtml(
                pageData.title || ''
            )}"
        >


        <label>
            Page Content
        </label>

        <textarea
            class="form-textarea page-content"
            placeholder="Write the content for this lesson page..."
        >${escapeHtml(
            pageData.content || ''
        )}</textarea>

    `;


    container.appendChild(page);


    renumberEditPages();

}


// ============================================================
// REMOVE EDIT PAGE
// ============================================================

function removeEditPage(button) {

    const container =
        document.getElementById(
            'editLessonPages'
        );


    if (!container) {
        return;
    }


    const pages =
        container.querySelectorAll(
            '.lesson-page-editor'
        );


    if (pages.length <= 1) {

        showNotification(
            'A lesson must have at least one page.',
            'error'
        );

        return;

    }


    const page =
        button.closest(
            '.lesson-page-editor'
        );


    if (page) {
        page.remove();
    }


    renumberEditPages();

}


// ============================================================
// RENUMBER EDIT PAGES
// ============================================================

function renumberEditPages() {

    const container =
        document.getElementById(
            'editLessonPages'
        );


    if (!container) {
        return;
    }


    const pages =
        container.querySelectorAll(
            '.lesson-page-editor'
        );


    pages.forEach((page, index) => {

        const number =
            index + 1;


        page.dataset.page =
            number;


        const numberElement =
            page.querySelector(
                '.page-number'
            );


        if (numberElement) {

            numberElement.innerHTML = `

                <span>
                    ${number}
                </span>

                Page ${number}

            `;


            const header =
                numberElement.parentElement;


            const removeButton =
                page.querySelector(
                    '.btn-delete'
                );


            if (
                removeButton &&
                header
            ) {

                header.appendChild(
                    removeButton
                );

            }

        }

    });

}


// ============================================================
// GET EDIT PAGES
// ============================================================

function getEditPages() {

    const container =
        document.getElementById(
            'editLessonPages'
        );


    if (!container) {
        return [];
    }


    const pageEditors =
        container.querySelectorAll(
            '.lesson-page-editor'
        );


    const pages = [];


    pageEditors.forEach(page => {

        const titleInput =
            page.querySelector(
                '.page-title'
            );


        const contentInput =
            page.querySelector(
                '.page-content'
            );


        pages.push({

            title: titleInput
                ? titleInput.value.trim()
                : '',

            content: contentInput
                ? contentInput.value.trim()
                : ''

        });

    });


    return pages;

}


// ============================================================
// OPEN EDIT LESSON
// ============================================================

async function openEditLesson(id) {

    try {

        const lesson =
            await apiRequest(
                `/admin/lessons/${id}`
            );


        editId = id;
        editType = 'lesson';


        const modalTitle =
            document.getElementById(
                'modalTitle'
            );


        if (modalTitle) {

            modalTitle.textContent =
                'Edit Lesson';

        }


        const editTitle =
            document.getElementById(
                'editTitle'
            );


        if (editTitle) {

            editTitle.value =
                lesson.title || '';

        }


        const editDesc =
            document.getElementById(
                'editDesc'
            );


        if (editDesc) {

            editDesc.value =
                lesson.description || '';

        }


        const difficulty =
            document.getElementById(
                'editDifficulty'
            );


        if (difficulty) {

            difficulty.value =
                lesson.difficulty ||
                'beginner';

        }


        


        const pagesContainer =
            document.getElementById(
                'editLessonPages'
            );


        if (pagesContainer) {

            pagesContainer.innerHTML =
                '';


            const pages =
                Array.isArray(
                    lesson.pages
                )
                    ? lesson.pages
                    : [];


            if (pages.length > 0) {

                pages.forEach(page => {

                    addEditPage({

                        title:
                            page.title,

                        content:
                            page.content

                    });

                });

            } else {

                addEditPage();

            }

        }


        const editContent =
            document.getElementById(
                'editContent'
            );


        if (editContent) {

            editContent.style.display =
                'none';

            editContent.value =
                '';

        }


        const editCode =
            document.getElementById(
                'editCode'
            );


        if (editCode) {

            editCode.style.display =
                'none';

            editCode.value =
                '';

        }


        openModal();


    } catch (error) {

        console.error(
            'Open edit lesson error:',
            error
        );


        showNotification(
            error.message ||
            'Unable to load lesson.',
            'error'
        );

    }

}
// ============================================================
// SAVE EDITED LESSON
// ============================================================

async function saveEdit() {

    // Make sure an item is selected
    if (!editId || editType !== 'lesson') {

        showNotification(
            'No lesson selected for editing.',
            'error'
        );

        return;
    }


    const editTitle =
        document.getElementById(
            'editTitle'
        );

    const editDesc =
        document.getElementById(
            'editDesc'
        );

    const editDifficulty =
        document.getElementById(
            'editDifficulty'
        );


    const title =
        editTitle?.value.trim() || '';

    const description =
        editDesc?.value.trim() || '';

    const difficulty =
        editDifficulty?.value || 'beginner';


    // Validate title
    if (!title) {

        showNotification(
            'Please enter a lesson title.',
            'error'
        );

        return;
    }


    // Validate difficulty
    if (
        ![
            'beginner',
            'intermediate',
            'advanced'
        ].includes(difficulty)
    ) {

        showNotification(
            'Please select a valid difficulty.',
            'error'
        );

        return;
    }


    // Get edited pages
    const pages =
        getEditPages();


    // Validate pages
    if (
        !Array.isArray(pages) ||
        pages.length === 0
    ) {

        showNotification(
            'A lesson must have at least one page.',
            'error'
        );

        return;
    }


    for (
        let i = 0;
        i < pages.length;
        i++
    ) {

        if (!pages[i].title) {

            showNotification(
                `Please enter a title for Page ${i + 1}.`,
                'error'
            );

            return;
        }


        if (!pages[i].content) {

            showNotification(
                `Please enter content for Page ${i + 1}.`,
                'error'
            );

            return;
        }

    }


    try {

        await apiRequest(
            `/admin/lessons/${editId}`,
            {

                method: 'PUT',

                headers: {
                    'Content-Type':
                        'application/json'
                },

                body: JSON.stringify({

                    title,

                    description:
                        description ||
                        'No description provided',

                    difficulty,

                    pages

                })

            }
        );


        closeModal();


        showNotification(
            'Lesson updated successfully!',
            'success'
        );


        await loadLessons();


    } catch (error) {

        console.error(
            'Save lesson error:',
            error
        );


        showNotification(
            error.message ||
            'Failed to update lesson.',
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

        loadLessons();

        // Make sure Page 1 is displayed

        showLessonPage(1);

    }
);

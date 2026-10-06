let editId = null;
let editType = null;


// ============================================================
// CSRF TOKEN
// ============================================================

function csrfToken() {

    const meta =
        document.querySelector(
            'meta[name="csrf-token"]'
        );

    return meta
        ? meta.getAttribute('content')
        : '';
}


// ============================================================
// API HELPER
// ============================================================

async function apiRequest(url, options = {}) {

    const defaultHeaders = {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
    };

    const headers = {
        ...defaultHeaders,
        ...(options.headers || {})
    };

    if (
        options.method &&
        !['GET', 'HEAD'].includes(
            options.method.toUpperCase()
        )
    ) {
        headers['X-CSRF-TOKEN'] =
            csrfToken();
    }

    const response =
        await fetch(
            url,
            {
                ...options,
                headers,
                credentials: 'same-origin'
            }
        );

    let data = null;

    try {

        data =
            await response.json();

    } catch (error) {

        data = null;

    }

    if (!response.ok) {

        let message =
            'Something went wrong.';

        if (data?.errors) {

            const firstError =
                Object.values(
                    data.errors
                )[0];

            if (
                Array.isArray(firstError) &&
                firstError.length
            ) {

                message =
                    firstError[0];

            }

        }

        if (data?.message) {

            message =
                data.message;

        }

        throw new Error(message);

    }

    return data;

}


// ============================================================
// NOTIFICATION
// ============================================================

function showNotification(
    message,
    type = 'info'
) {

    const notification =
        document.getElementById(
            'notification'
        );

    if (!notification) {

        alert(message);

        return;

    }

    notification.textContent =
        message;

    notification.style.display =
        'block';

    notification.style.borderLeftColor =
        type === 'success'
            ? '#10b981'
            : type === 'error'
                ? '#ef4444'
                : '#f72585';

    clearTimeout(
        notification._timer
    );

    notification._timer =
        setTimeout(
            () => {

                notification.style.display =
                    'none';

            },
            3000
        );

}


// ============================================================
// HTML ESCAPE
// ============================================================

function escapeHtml(value) {

    if (
        value === null ||
        value === undefined
    ) {

        return '';

    }

    return String(value).replace(
        /[&<>"']/g,
        char => {

            const entities = {

                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'

            };

            return entities[char];

        }
    );

}


// ============================================================
// DATE FORMAT
// ============================================================

function formatDate(date) {

    if (!date) {

        return '';

    }

    const parsedDate =
        new Date(date);

    if (
        Number.isNaN(
            parsedDate.getTime()
        )
    ) {

        return '';

    }

    return parsedDate.toLocaleDateString();

}


// ============================================================
// MODAL
// ============================================================

function openModal() {

    const modal =
        document.getElementById(
            'editModal'
        );

    if (!modal) {

        return;

    }

    modal.classList.add(
        'active'
    );

}


function closeModal() {

    const modal =
        document.getElementById(
            'editModal'
        );

    if (modal) {

        modal.classList.remove(
            'active'
        );

    }

    const editTitle =
        document.getElementById(
            'editTitle'
        );

    const editDesc =
        document.getElementById(
            'editDesc'
        );

    const editContent =
        document.getElementById(
            'editContent'
        );

    const editCode =
        document.getElementById(
            'editCode'
        );

    const editPages =
        document.getElementById(
            'editLessonPages'
        );

    if (editTitle) {

        editTitle.value = '';

    }

    if (editDesc) {

        editDesc.value = '';

    }

    if (editContent) {

        editContent.value = '';

    }

    if (editCode) {

        editCode.value = '';

    }

    if (editPages) {

        editPages.innerHTML = '';

    }

    editId = null;
    editType = null;

}


// ============================================================
// MOBILE SIDEBAR
// ============================================================

function initMobileSidebar() {

    const toggle =
        document.getElementById(
            'mobileToggle'
        );

    const sidebar =
        document.getElementById(
            'sidebar'
        );

    if (!toggle || !sidebar) {

        return;

    }

    toggle.addEventListener(
        'click',
        () => {

            sidebar.classList.toggle(
                'active'
            );

        }
    );

}


// ============================================================
// SIDEBAR LINKS
// ============================================================

function initSidebarLinks() {

    const sidebar =
        document.getElementById(
            'sidebar'
        );

    if (!sidebar) {

        return;

    }

    sidebar
        .querySelectorAll('a')
        .forEach(link => {

            link.addEventListener(
                'click',
                () => {

                    sidebar.classList.remove(
                        'active'
                    );

                }
            );

        });

}


// ============================================================
// MODAL BACKDROP
// ============================================================

function initModal() {

    const modal =
        document.getElementById(
            'editModal'
        );

    if (!modal) {

        return;

    }

    modal.addEventListener(
        'click',
        event => {

            if (
                event.target === modal
            ) {

                closeModal();

            }

        }
    );

}


// ============================================================
// ESC KEY
// ============================================================

function initEscapeKey() {

    document.addEventListener(
        'keydown',
        event => {

            if (
                event.key === 'Escape'
            ) {

                closeModal();

            }

        }
    );

}


// ============================================================
// OVERVIEW
// ============================================================

async function loadOverview() {

    const container =
        document.getElementById(
            'overviewStats'
        );

    if (!container) {

        return;

    }

    try {

        const lessons =
            await apiRequest(
                '/admin/lessons/data'
            );

        const lessonList =
            Array.isArray(lessons)
                ? lessons
                : [];

        const totalLessons =
            lessonList.length;

        const beginnerLessons =
            lessonList.filter(
                lesson =>
                    lesson.difficulty ===
                    'beginner'
            ).length;

        const intermediateLessons =
            lessonList.filter(
                lesson =>
                    lesson.difficulty ===
                    'intermediate'
            ).length;

        const advancedLessons =
            lessonList.filter(
                lesson =>
                    lesson.difficulty ===
                    'advanced'
            ).length;

        container.innerHTML = `

            <div
                class="stat-card"
                onclick="window.location.href='/admin/lessons'"
            >

                <div class="stat-value">
                    ${totalLessons}
                </div>

                <div class="stat-label">
                    <i class="fas fa-book-open"></i>
                    Total Lessons
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-value">
                    ${beginnerLessons}
                </div>

                <div class="stat-label">
                    <i class="fas fa-seedling"></i>
                    Beginner Lessons
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-value">
                    ${intermediateLessons}
                </div>

                <div class="stat-label">
                    <i class="fas fa-layer-group"></i>
                    Intermediate Lessons
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-value">
                    ${advancedLessons}
                </div>

                <div class="stat-label">
                    <i class="fas fa-graduation-cap"></i>
                    Advanced Lessons
                </div>

            </div>

        `;

    } catch (error) {

        console.error(
            'Overview error:',
            error
        );

    }

}


// ============================================================
// INITIALIZE ADMIN
// ============================================================

document.addEventListener(
    'DOMContentLoaded',
    () => {

        console.log(
            'PHP Master Admin initialized.'
        );

        loadOverview();

        initMobileSidebar();

        initSidebarLinks();

        initModal();

        initEscapeKey();

        console.log(
            'PHP Master Admin ready.'
        );

    }
);


// ============================================================
// SAVE EDIT
// ============================================================

async function saveEdit() {

    if (
        !editId ||
        !editType
    ) {

        showNotification(
            'Nothing is being edited.',
            'error'
        );

        return;

    }


    const titleElement =
        document.getElementById(
            'editTitle'
        );

    const descriptionElement =
        document.getElementById(
            'editDesc'
        );

    const difficultyElement =
        document.getElementById(
            'editDifficulty'
        );


    const title =
        titleElement?.value.trim() ||
        '';

    const description =
        descriptionElement?.value.trim() ||
        '';

    const difficulty =
        difficultyElement?.value ||
        '';


    if (!title) {

        showNotification(
            'Title is required.',
            'error'
        );

        return;

    }


    let url = '';
    let body = {};


    // ========================================================
    // LESSON
    // ========================================================

    if (
        editType === 'lesson'
    ) {

        if (
            ![
                'beginner',
                'intermediate',
                'advanced'
            ].includes(difficulty)
        ) {

            showNotification(
                'Please select a valid lesson difficulty.',
                'error'
            );

            return;

        }


        const pages =
            getEditPages();


        if (
            !validateLessonPages(
                pages
            )
        ) {

            return;

        }


        url =
            `/admin/lessons/${editId}`;


        body = {

            title,

            description:
                description ||
                'No description provided',

            difficulty,

            pages

        };

    }


    // ========================================================
    // EXERCISE
    // ========================================================

    else if (
        editType === 'exercise'
    ) {

        const starterCodeElement =
            document.getElementById(
                'editCode'
            );

        const starterCode =
            starterCodeElement?.value ||
            '';


        if (
            ![
                'easy',
                'medium',
                'hard'
            ].includes(difficulty)
        ) {

            showNotification(
                'Please select a valid exercise difficulty.',
                'error'
            );

            return;

        }


        url =
            `/admin/exercises/${editId}`;


        body = {

            title,

            description:
                description ||
                'No description provided',

            difficulty,

            starter_code:
                starterCode

        };

    }

    else {

        return;

    }


    // ========================================================
    // SEND UPDATE
    // ========================================================

    try {

        await apiRequest(
            url,
            {

                method: 'PUT',

                headers: {
                    'Content-Type':
                        'application/json'
                },

                body:
                    JSON.stringify(
                        body
                    )

            }
        );


        const savedType =
            editType;


        closeModal();


        showNotification(

            savedType === 'lesson'
                ? 'Lesson updated successfully.'
                : 'Exercise updated successfully.',

            'success'

        );


        if (
            savedType === 'lesson'
        ) {

            await loadLessons();

        } else {

            await loadExercises();

        }

    } catch (error) {

        console.error(
            'Save edit error:',
            error
        );

        showNotification(
            error.message ||
            'Failed to update.',
            'error'
        );

    }

}

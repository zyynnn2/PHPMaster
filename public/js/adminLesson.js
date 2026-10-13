// ============================================================
// PHP MASTER - LESSON MANAGEMENT
// ============================================================
// Uses these helpers that already exist elsewhere in your admin JS:
// apiRequest, showNotification, escapeHtml, formatDate,
// openModal, closeModal, loadOverview, and the globals
// editId / editType.
// ============================================================


// ============================================================
// SETTINGS
// ============================================================

let questionUid = 0;

const LESSON_SCOPES = {
    create: {
        objectives: 'lessonObjectives',
        topics:     'lessonTopics',
        summative:  'lessonSummative',
        fields: {
            title:      'lessonTitle',
            desc:       'lessonDesc',
            difficulty: 'lessonDifficulty',
            duration:   'lessonDuration',
            passing:    'lessonPassing'
        }
    },
    edit: {
        objectives: 'editObjectives',
        topics:     'editTopics',
        summative:  'editSummative',
        fields: {
            title:      'editTitle',
            desc:       'editDesc',
            difficulty: 'editDifficulty',
            duration:   'editDuration',
            passing:    'editPassing'
        }
    }
};


// ============================================================
// HTML BUILDERS
// ============================================================

function objectiveHtml(text = '') {
    return `
        <div class="objective-row">
            <input
                type="text"
                class="form-input objective-input"
                placeholder="e.g., Declare and use variables"
                value="${escapeHtml(text)}"
            >
            <button type="button" class="btn-sm btn-delete" onclick="removeObjective(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    `;
}


function questionHtml(q = {}) {

    const uid = ++questionUid;
    const correct = q.correct_answer || 'a';

    const options = ['a', 'b', 'c', 'd'].map(letter => `
        <div class="option-row">
            <label class="option-correct" title="Mark as the correct answer">
                <input
                    type="radio"
                    name="correct-${uid}"
                    value="${letter}"
                    ${correct === letter ? 'checked' : ''}
                >
                <span>${letter.toUpperCase()}</span>
            </label>

            <input
                type="text"
                class="form-input q-option"
                data-letter="${letter}"
                placeholder="Option ${letter.toUpperCase()}"
                value="${escapeHtml(q['option_' + letter] || '')}"
            >
        </div>
    `).join('');

    return `
        <div class="question-editor">

            <div class="question-header">
                <strong class="question-label">Question</strong>

                <button type="button" class="btn-sm btn-delete" onclick="removeQuestion(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>

            <textarea
                class="form-textarea q-text"
                placeholder="Write the question..."
            >${escapeHtml(q.question || '')}</textarea>

            ${options}

            <small class="hint">
                Select the radio button next to the correct answer.
            </small>

        </div>
    `;
}


function pageHtml(p = {}) {

    const type = p.activity_type || 'reading';

    const questions = (p.questions || [])
        .map(q => questionHtml(q))
        .join('');

    return `
        <div class="lesson-page-editor" data-id="${p.id || ''}">

            <div class="page-editor-header">

                <div class="page-number">
                    <span class="page-index">1</span>
                    <strong class="page-label">Page 1</strong>
                </div>

                <div class="editor-actions">
                    <button type="button" class="btn-move" title="Move up"
                        onclick="moveItem(this, '.lesson-page-editor', -1)">
                        <i class="fas fa-arrow-up"></i>
                    </button>

                    <button type="button" class="btn-move" title="Move down"
                        onclick="moveItem(this, '.lesson-page-editor', 1)">
                        <i class="fas fa-arrow-down"></i>
                    </button>

                    <button type="button" class="btn-sm btn-delete" onclick="removePage(this)">
                        <i class="fas fa-trash"></i>
                        Remove
                    </button>
                </div>

            </div>

            <label>Page Title</label>

            <input
                type="text"
                class="form-input page-title"
                placeholder="e.g., Creating Variables"
                value="${escapeHtml(p.title || '')}"
            >

            <label>Activity Type</label>

            <select class="form-select page-activity" onchange="onActivityChange(this)">
                <option value="reading" ${type === 'reading' ? 'selected' : ''}>📖 Reading</option>
                <option value="quiz"    ${type === 'quiz'    ? 'selected' : ''}>❓ Quiz (Knowledge Check)</option>
                <option value="coding"  ${type === 'coding'  ? 'selected' : ''}>💻 Coding Activity</option>
            </select>

            <label>Page Content</label>

            <textarea
                class="form-textarea page-content"
                placeholder="Write the content for this lesson page..."
            >${escapeHtml(p.content || '')}</textarea>

            <div class="quiz-builder" style="display:${type === 'quiz' ? 'block' : 'none'};">

                <label>Quick Quiz Questions</label>

                <div class="question-list">${questions}</div>

                <button type="button" class="btn-add-page" onclick="addQuestionToPage(this)">
                    <i class="fas fa-plus"></i>
                    Add Question
                </button>

            </div>

            <div class="coding-builder" style="display:${type === 'coding' ? 'block' : 'none'};">

                <label>Starter Code (optional)</label>
                <textarea
                    class="form-textarea code-field code-starter"
                    spellcheck="false"
                    placeholder="Code the student starts with"
                >${escapeHtml(p.starter_code || '')}</textarea>

                <label>Grading Criteria</label>
                <textarea
                    class="form-textarea code-criteria"
                    placeholder="What must be true for the student to pass, e.g. Declares a variable, assigns a string, echoes a greeting"
                >${escapeHtml(p.grading_criteria || '')}</textarea>

                <label>Sample Solution (optional, hidden from students)</label>
                <textarea
                    class="form-textarea code-field code-solution"
                    spellcheck="false"
                    placeholder="A reference answer to help the AI judge"
                >${escapeHtml(p.sample_solution || '')}</textarea>

                <label>Hint (optional)</label>
                <input
                    type="text"
                    class="form-input code-hint"
                    placeholder="A small nudge if the student gets stuck"
                    value="${escapeHtml(p.hint || '')}"
                >

                <small class="hint">
                    Use "Page Content" above to explain the task to the student.
                </small>

            </div>

        </div>
    `;
}


function topicHtml(t = {}) {

    const pages = (t.pages && t.pages.length ? t.pages : [{}])
        .map(p => pageHtml(p))
        .join('');

    return `
        <div class="topic-editor" data-id="${t.id || ''}">

            <div class="topic-editor-header">

                <div class="topic-label-wrap">
                    <i class="fas fa-layer-group"></i>
                    <strong class="topic-label">Topic 1</strong>
                </div>

                <div class="editor-actions">
                    <button type="button" class="btn-move" title="Move up"
                        onclick="moveItem(this, '.topic-editor', -1)">
                        <i class="fas fa-arrow-up"></i>
                    </button>

                    <button type="button" class="btn-move" title="Move down"
                        onclick="moveItem(this, '.topic-editor', 1)">
                        <i class="fas fa-arrow-down"></i>
                    </button>

                    <button type="button" class="btn-sm btn-delete" onclick="removeTopic(this)">
                        <i class="fas fa-trash"></i>
                        Remove Topic
                    </button>
                </div>

            </div>

            <label>Topic Title</label>

            <input
                type="text"
                class="form-input topic-title"
                placeholder="e.g., Variables and Data Types"
                value="${escapeHtml(t.title || '')}"
            >

            <div class="topic-pages">${pages}</div>

            <button type="button" class="btn-add-page" onclick="addPageToTopic(this)">
                <i class="fas fa-plus"></i>
                Add Page to this Topic
            </button>

        </div>
    `;
}


// ============================================================
// ADD / REMOVE / MOVE
// ============================================================

function addObjective(scope, text = '') {

    const container =
        document.getElementById(LESSON_SCOPES[scope].objectives);

    if (container) {
        container.insertAdjacentHTML('beforeend', objectiveHtml(text));
    }
}


function removeObjective(button) {
    button.closest('.objective-row')?.remove();
}


function addTopic(scope, data = {}) {

    const container =
        document.getElementById(LESSON_SCOPES[scope].topics);

    if (!container) return;

    container.insertAdjacentHTML('beforeend', topicHtml(data));

    renumberAll();
}


function removeTopic(button) {

    const topic = button.closest('.topic-editor');
    const container = topic?.parentElement;

    if (!topic || !container) return;

    if (container.querySelectorAll(':scope > .topic-editor').length <= 1) {
        showNotification('A lesson must have at least one topic.', 'error');
        return;
    }

    topic.remove();
    renumberAll();
}


function addPageToTopic(button) {

    const list = button.closest('.topic-editor')?.querySelector('.topic-pages');

    if (!list) return;

    list.insertAdjacentHTML('beforeend', pageHtml());

    renumberAll();
}


function removePage(button) {

    const page = button.closest('.lesson-page-editor');
    const list = page?.parentElement;

    if (!page || !list) return;

    if (list.querySelectorAll(':scope > .lesson-page-editor').length <= 1) {
        showNotification('A topic must have at least one page.', 'error');
        return;
    }

    page.remove();
    renumberAll();
}


function onActivityChange(select) {

    const page = select.closest('.lesson-page-editor');
    if (!page) return;

    const quizBuilder   = page.querySelector('.quiz-builder');
    const codingBuilder = page.querySelector('.coding-builder');

    const isQuiz   = select.value === 'quiz';
    const isCoding = select.value === 'coding';

    if (quizBuilder)   quizBuilder.style.display   = isQuiz ? 'block' : 'none';
    if (codingBuilder) codingBuilder.style.display = isCoding ? 'block' : 'none';

    const list = quizBuilder?.querySelector('.question-list');

    if (isQuiz && list && !list.children.length) {
        addQuestion(list);
    }
}


function addQuestion(list, data = {}) {

    if (!list) return;

    list.insertAdjacentHTML('beforeend', questionHtml(data));

    renumberQuestions(list);
}


function addQuestionToPage(button) {
    addQuestion(button.closest('.quiz-builder')?.querySelector('.question-list'));
}


function addSummativeQuestion(scope) {
    addQuestion(document.getElementById(LESSON_SCOPES[scope].summative));
}


function removeQuestion(button) {

    const question = button.closest('.question-editor');
    const list = question?.parentElement;

    if (!question || !list) return;

    question.remove();

    renumberQuestions(list);
}


function moveItem(button, selector, direction) {

    const item = button.closest(selector);

    if (!item) return;

    const sibling = direction < 0
        ? item.previousElementSibling
        : item.nextElementSibling;

    if (!sibling || !sibling.matches(selector)) return;

    if (direction < 0) {
        item.parentNode.insertBefore(item, sibling);
    } else {
        item.parentNode.insertBefore(sibling, item);
    }

    renumberAll();
}


// ============================================================
// NUMBERING
// ============================================================

function renumberQuestions(list) {

    list.querySelectorAll(':scope > .question-editor').forEach((question, index) => {

        const label = question.querySelector('.question-label');

        if (label) {
            label.textContent = `Question ${index + 1}`;
        }
    });
}


function renumberAll() {

    document.querySelectorAll('.topics-container').forEach(container => {

        container.querySelectorAll(':scope > .topic-editor').forEach((topic, topicIndex) => {

            const topicLabel = topic.querySelector('.topic-label');

            if (topicLabel) {
                topicLabel.textContent = `Topic ${topicIndex + 1}`;
            }

            topic
                .querySelectorAll(':scope > .topic-pages > .lesson-page-editor')
                .forEach((page, pageIndex) => {

                    page.dataset.page = pageIndex + 1;

                    const index = page.querySelector('.page-index');
                    const label = page.querySelector('.page-label');

                    if (index) index.textContent = pageIndex + 1;
                    if (label) label.textContent = `Page ${pageIndex + 1}`;
                });
        });
    });

    document.querySelectorAll('.question-list').forEach(renumberQuestions);
}


// ============================================================
// READ THE FORM
// ============================================================

function readQuestions(list) {

    if (!list) return [];

    return Array.from(list.querySelectorAll(':scope > .question-editor')).map(q => {

        const option = letter =>
            q.querySelector(`.q-option[data-letter="${letter}"]`)?.value.trim() || '';

        return {
            question:       q.querySelector('.q-text')?.value.trim() || '',
            option_a:       option('a'),
            option_b:       option('b'),
            option_c:       option('c'),
            option_d:       option('d'),
            correct_answer: q.querySelector('input[type="radio"]:checked')?.value || 'a'
        };
    });
}


function collectLesson(scope) {

    const config = LESSON_SCOPES[scope];

    const value = id =>
        document.getElementById(id)?.value.trim() || '';

    const objectives = Array.from(
        document.querySelectorAll(`#${config.objectives} .objective-input`)
    )
        .map(input => input.value.trim())
        .filter(Boolean);

    const topics = Array.from(
        document.getElementById(config.topics)
            ?.querySelectorAll(':scope > .topic-editor') || []
    ).map(topic => ({

        id: topic.dataset.id ? Number(topic.dataset.id) : null,

        title: topic.querySelector('.topic-title')?.value.trim() || '',

        pages: Array.from(
            topic.querySelectorAll(':scope > .topic-pages > .lesson-page-editor')
        ).map(page => {

            const type =
                page.querySelector('.page-activity')?.value || 'reading';

            const isCoding = type === 'coding';

            return {
                id: page.dataset.id ? Number(page.dataset.id) : null,
                title: page.querySelector('.page-title')?.value.trim() || '',
                content: page.querySelector('.page-content')?.value.trim() || '',
                activity_type: type,
                questions: type === 'quiz'
                    ? readQuestions(page.querySelector('.question-list'))
                    : [],

                // Coding fields (code boxes are NOT trimmed, to keep indentation)
                starter_code:     isCoding ? (page.querySelector('.code-starter')?.value || '') : null,
                grading_criteria: isCoding ? (page.querySelector('.code-criteria')?.value.trim() || '') : null,
                sample_solution:  isCoding ? (page.querySelector('.code-solution')?.value || '') : null,
                hint:             isCoding ? (page.querySelector('.code-hint')?.value.trim() || '') : null
            };
        })
    }));

    return {
        title:       value(config.fields.title),
        description: value(config.fields.desc) || 'No description provided',
        difficulty:  value(config.fields.difficulty) || 'beginner',
        duration:    value(config.fields.duration),
        assessment_passing_score: Number(value(config.fields.passing)) || 80,
        objectives,
        topics,
        summative_questions: readQuestions(document.getElementById(config.summative))
    };
}


// ============================================================
// VALIDATE (before sending)
// ============================================================

function questionError(question, label) {

    if (!question.question) {
        return `${label}: please write the question.`;
    }

    if (
        !question.option_a || !question.option_b ||
        !question.option_c || !question.option_d
    ) {
        return `${label}: please fill in all four options.`;
    }

    return '';
}


function validateLessonData(data) {

    if (!data.title) {
        return 'Please enter a lesson title.';
    }

    if (
        data.assessment_passing_score < 1 ||
        data.assessment_passing_score > 100
    ) {
        return 'Passing score must be between 1 and 100.';
    }

    if (!data.topics.length) {
        return 'A lesson must have at least one topic.';
    }

    for (let t = 0; t < data.topics.length; t++) {

        const topic = data.topics[t];

        if (!topic.title) {
            return `Please enter a title for Topic ${t + 1}.`;
        }

        if (!topic.pages.length) {
            return `Topic ${t + 1} needs at least one page.`;
        }

        for (let p = 0; p < topic.pages.length; p++) {

            const page = topic.pages[p];
            const where = `Topic ${t + 1}, Page ${p + 1}`;

            if (!page.title) {
                return `${where}: please enter a page title.`;
            }

            if (!page.content) {
                return `${where}: please enter the page content.`;
            }

            if (page.activity_type === 'quiz') {

                if (!page.questions.length) {
                    return `${where} is a Quiz page and needs at least one question.`;
                }

                for (let q = 0; q < page.questions.length; q++) {

                    const error = questionError(
                        page.questions[q],
                        `${where}, Question ${q + 1}`
                    );

                    if (error) return error;
                }
            }

            if (page.activity_type === 'coding' && !page.grading_criteria) {
                return `${where} is a Coding page and needs grading criteria.`;
            }
        }
    }

    if (!data.summative_questions.length) {
        return 'Add at least one question to the Summative Assessment.';
    }

    for (let q = 0; q < data.summative_questions.length; q++) {

        const error = questionError(
            data.summative_questions[q],
            `Summative Question ${q + 1}`
        );

        if (error) return error;
    }

    return '';
}


// ============================================================
// RESET / FILL THE FORM
// ============================================================

function resetBuilder(scope) {

    const config = LESSON_SCOPES[scope];
    const fields = config.fields;

    const set = (id, value) => {
        const element = document.getElementById(id);
        if (element) element.value = value;
    };

    set(fields.title, '');
    set(fields.desc, '');
    set(fields.difficulty, 'beginner');
    set(fields.duration, '');
    set(fields.passing, '80');

    document.getElementById(config.objectives).innerHTML = '';
    document.getElementById(config.topics).innerHTML = '';
    document.getElementById(config.summative).innerHTML = '';

    addObjective(scope);
    addTopic(scope);
    addSummativeQuestion(scope);
}


function clearLessonForm() {
    resetBuilder('create');
}


function fillBuilder(scope, lesson) {

    const config = LESSON_SCOPES[scope];
    const fields = config.fields;

    const set = (id, value) => {
        const element = document.getElementById(id);
        if (element) element.value = value;
    };

    set(fields.title, lesson.title || '');
    set(fields.desc, lesson.description || '');
    set(fields.difficulty, lesson.difficulty || 'beginner');
    set(fields.duration, lesson.duration || '');
    set(fields.passing, lesson.assessment_passing_score || 80);

    const objectives = document.getElementById(config.objectives);
    const topics = document.getElementById(config.topics);
    const summative = document.getElementById(config.summative);

    objectives.innerHTML = '';
    topics.innerHTML = '';
    summative.innerHTML = '';

    const savedObjectives = Array.isArray(lesson.objectives)
        ? lesson.objectives
        : [];

    if (savedObjectives.length) {
        savedObjectives.forEach(text => addObjective(scope, text));
    } else {
        addObjective(scope);
    }

    const savedTopics = Array.isArray(lesson.topics) ? lesson.topics : [];

    if (savedTopics.length) {
        savedTopics.forEach(topic => addTopic(scope, topic));
    } else {
        addTopic(scope);
    }

    const savedQuestions = Array.isArray(lesson.summative_questions)
        ? lesson.summative_questions
        : [];

    if (savedQuestions.length) {
        savedQuestions.forEach(q => addQuestion(summative, q));
    } else {
        addSummativeQuestion(scope);
    }

    renumberAll();
}


// ============================================================
// LOAD LESSONS
// ============================================================

async function loadLessons() {

    const container = document.getElementById('lessonsList');

    if (!container) return;

    container.innerHTML = `
        <div class="empty-state">
            <i class="fas fa-spinner fa-spin"></i>
            <p>Loading lessons...</p>
        </div>
    `;

    try {

        const lessons = await apiRequest('/admin/lessons/data');

        renderLessons(Array.isArray(lessons) ? lessons : []);

        loadOverview();

    } catch (error) {

        console.error('Lesson loading error:', error);

        container.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-exclamation-circle"></i>
                <p>Unable to load lessons.</p>
            </div>
        `;

        showNotification(
            error.message || 'Failed to load lessons.',
            'error'
        );
    }
}


// ============================================================
// RENDER LESSONS
// ============================================================

function renderLessons(lessons) {

    const container = document.getElementById('lessonsList');

    if (!container) return;

    if (!Array.isArray(lessons) || lessons.length === 0) {

        container.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-book-open"></i>
                <p>No lessons yet. Create your first lesson!</p>
            </div>
        `;

        return;
    }

    container.innerHTML = lessons.map(lesson => {

        const description = lesson.description || 'No description provided';
        const difficulty = lesson.difficulty || 'beginner';
        const createdAt = formatDate(lesson.created_at);

        const pages = Array.isArray(lesson.pages) ? lesson.pages : [];
        const pageCount = pages.length;

        const topicCount = new Set(
            pages.map(page => page.lesson_topic_id ?? 0)
        ).size;

        return `
            <div class="list-item">

                <div class="item-header">
                    <span class="item-title">
                        <i class="fas fa-book"></i>
                        ${escapeHtml(lesson.title || 'Untitled Lesson')}
                    </span>

                    <span class="badge badge-${escapeHtml(difficulty)}">
                        ${escapeHtml(difficulty)}
                    </span>
                </div>

                <div class="item-desc">
                    ${escapeHtml(description.substring(0, 100))}${description.length > 100 ? '...' : ''}
                </div>

                <div class="item-meta">
                    <span>
                        <i class="fas fa-layer-group"></i>
                        ${topicCount} topic${topicCount !== 1 ? 's' : ''}
                    </span>

                    <span>
                        <i class="fas fa-file-alt"></i>
                        ${pageCount} page${pageCount !== 1 ? 's' : ''}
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
                        onclick="openEditLesson(${Number(lesson.id)})"
                    >
                        <i class="fas fa-edit"></i>
                        Edit
                    </button>

                    <button
                        type="button"
                        class="btn-sm btn-delete"
                        onclick="deleteLesson(${Number(lesson.id)})"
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

    const data = collectLesson('create');
    const error = validateLessonData(data);

    if (error) {
        showNotification(error, 'error');
        return;
    }

    try {

        await apiRequest('/admin/lessons', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        });

        clearLessonForm();

        showNotification('Lesson created successfully!', 'success');

        await loadLessons();

    } catch (err) {

        console.error('Create lesson error:', err);

        showNotification(
            err.message || 'Failed to create lesson.',
            'error'
        );
    }
}


// ============================================================
// OPEN EDIT LESSON
// ============================================================

async function openEditLesson(id) {

    try {

        const lesson = await apiRequest(`/admin/lessons/${id}`);

        editId = id;
        editType = 'lesson';

        const modalTitle = document.getElementById('modalTitle');

        if (modalTitle) {
            modalTitle.textContent = 'Edit Lesson';
        }

        fillBuilder('edit', lesson);

        openModal();

    } catch (error) {

        console.error('Open edit lesson error:', error);

        showNotification(
            error.message || 'Unable to load lesson.',
            'error'
        );
    }
}


// ============================================================
// SAVE EDITED LESSON
// ============================================================

async function saveLessonChanges() {

    if (!editId) {
        showNotification('No lesson selected for editing.', 'error');
        return;
    }

    const data = collectLesson('edit');
    const error = validateLessonData(data);

    if (error) {
        showNotification(error, 'error');
        return;
    }

    try {

        await apiRequest(`/admin/lessons/${editId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        });

        showNotification('Lesson updated successfully!', 'success');

        if (typeof closeModal === 'function') {
            closeModal();
        }

        await loadLessons();

    } catch (err) {

        console.error('Save lesson changes error:', err);

        showNotification(
            err.message || 'Failed to update lesson.',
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
            'This also deletes its pages, quizzes and student progress.\n' +
            'This action cannot be undone.'
        )
    ) {
        return;
    }

    try {

        await apiRequest(`/admin/lessons/${id}`, {
            method: 'DELETE'
        });

        showNotification('Lesson deleted successfully.', 'success');

        await loadLessons();

    } catch (error) {

        console.error('Delete lesson error:', error);

        showNotification(
            error.message || 'Failed to delete lesson.',
            'error'
        );
    }
}


// ============================================================
// INITIALIZE
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    resetBuilder('create');

    loadLessons();
});
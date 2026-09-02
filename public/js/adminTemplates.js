// ============================================================
// ADMIN TEMPLATES
// ============================================================

document.addEventListener("DOMContentLoaded", function () {
    loadTemplates();
});


// ============================================================
// CSRF TOKEN
// ============================================================

function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');

    return meta ? meta.getAttribute("content") : "";
}


// ============================================================
// LOAD TEMPLATES
// ============================================================

async function loadTemplates() {
    const container = document.getElementById("templatesList");

    if (!container) return;

    container.innerHTML = `
        <div class="empty-state">
            <i class="fas fa-spinner fa-spin"></i>
            <p>Loading templates...</p>
        </div>
    `;

    try {
        const response = await fetch("/admin/templates/data", {
            method: "GET",
            headers: {
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest"
            },
            credentials: "same-origin"
        });

        if (!response.ok) {
            throw new Error("Failed to load templates.");
        }

        const data = await response.json();

        // Laravel may return either:
        // { templates: [...] }
        // or directly [...]
        const templates = Array.isArray(data)
            ? data
            : (data.templates || data.data || []);

        renderTemplates(templates);

    } catch (error) {
        console.error("Load templates error:", error);

        container.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-exclamation-circle"></i>
                <p>Failed to load templates.</p>
                <button
                    type="button"
                    class="btn-secondary"
                    onclick="loadTemplates()"
                >
                    <i class="fas fa-refresh"></i>
                    Try Again
                </button>
            </div>
        `;
    }
}


// ============================================================
// RENDER TEMPLATE LIST
// ============================================================

// ============================================================
// RENDER TEMPLATE LIST
// ============================================================
function renderTemplates(templates) {

    const container = document.getElementById("templatesList");

    if (!container) {
        return;
    }

    if (
        !Array.isArray(templates) ||
        templates.length === 0
    ) {
        container.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-layer-group"></i>
                <p>
                    No templates yet.
                    Create your first template!
                </p>
            </div>
        `;
        return;
    }

    container.innerHTML = templates.map(template => {

        const title =
            template.title || "Untitled Template";

        const description =
            template.description ||
            "No description provided";

        return `
            <div class="list-item">

                <div class="item-header">

                    <span class="item-title">
                        <i class="fas fa-layer-group"></i>
                        ${escapeHtml(title)}
                    </span>

                    <span class="badge badge-beginner">
                        PHP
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
                        <i class="fas fa-code"></i>
                        PHP Template
                    </span>

                    ${
                        template.created_at
                            ? `
                                <span>
                                    <i class="far fa-calendar"></i>
                                    ${formatDate(template.created_at)}
                                </span>
                            `
                            : ''
                    }

                </div>

                <div class="action-buttons">

                    <button
                        type="button"
                        class="btn-sm btn-edit"
                        onclick="editTemplate(${Number(template.id)})"
                    >
                        <i class="fas fa-edit"></i>
                        Edit
                    </button>

                    <button
                        type="button"
                        class="btn-sm btn-delete"
                        onclick="deleteTemplate(${Number(template.id)})"
                    >
                        <i class="fas fa-trash"></i>
                        Delete
                    </button>

                </div>

            </div>
        `;

    }).join("");
}


// ============================================================
// CREATE TEMPLATE
// ============================================================

async function createTemplate() {

    const titleInput = document.getElementById("templateTitle");
    const descriptionInput = document.getElementById("templateDescription");
    const codeInput = document.getElementById("templateCode");

    if (!titleInput || !descriptionInput || !codeInput) {
        showNotification(
            "Template form could not be found.",
            "error"
        );

        return;
    }

    const title = titleInput.value.trim();
    const description = descriptionInput.value.trim();
    const code = codeInput.value;

    // Validation
    if (!title) {
        showNotification(
            "Please enter a template title.",
            "error"
        );

        titleInput.focus();
        return;
    }

    if (!code.trim()) {
        showNotification(
            "Please enter template code.",
            "error"
        );

        codeInput.focus();
        return;
    }

    try {

        const response = await fetch("/admin/templates", {
            method: "POST",

            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": getCsrfToken(),
                "X-Requested-With": "XMLHttpRequest"
            },

            credentials: "same-origin",

            body: JSON.stringify({
                title: title,
                description: description,
                code: code,
                language: "php"
            })
        });

        const data = await response.json();

        if (!response.ok) {

            if (data.errors) {
                const firstError = Object.values(data.errors)[0][0];

                throw new Error(firstError);
            }

            throw new Error(
                data.message || "Failed to create template."
            );
        }

        // Clear form
        titleInput.value = "";
        descriptionInput.value = "";
        codeInput.value = "";

        showNotification(
            data.message || "Template created successfully.",
            "success"
        );

        await loadTemplates();

    } catch (error) {

        console.error("Create template error:", error);

        showNotification(
            error.message || "Failed to create template.",
            "error"
        );
    }
}


// ============================================================
// EDIT TEMPLATE
// ============================================================

let editingTemplateId = null;


async function editTemplate(id) {

    try {

        const response = await fetch(
            `/admin/templates/${id}`,
            {
                method: "GET",

                headers: {
                    "Accept": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                },

                credentials: "same-origin"
            }
        );

        if (!response.ok) {
            throw new Error("Failed to load template.");
        }

        const data = await response.json();

        const template = data.template || data.data || data;

        editingTemplateId = template.id;

        const titleInput =
            document.getElementById("editTitle");

        const descriptionInput =
            document.getElementById("editDescription");

        const codeInput =
            document.getElementById("editCode");

        if (!titleInput ||
            !descriptionInput ||
            !codeInput) {

            throw new Error(
                "Edit form fields were not found."
            );
        }

        titleInput.value = template.title || "";

        descriptionInput.value =
            template.description || "";

        codeInput.value =
            template.code || "";

        openModal();

    } catch (error) {

        console.error("Edit template error:", error);

        showNotification(
            error.message || "Failed to load template.",
            "error"
        );
    }
}


// ============================================================
// OPEN MODAL
// ============================================================

function openModal() {

    const modal = document.getElementById("editModal");

    if (!modal) return;

    modal.style.display = "flex";

    document.body.classList.add("modal-open");

    setTimeout(() => {

        const titleInput =
            document.getElementById("editTitle");

        if (titleInput) {
            titleInput.focus();
        }

    }, 100);
}


// ============================================================
// CLOSE MODAL
// ============================================================

function closeModal() {

    const modal = document.getElementById("editModal");

    if (!modal) return;

    modal.style.display = "none";

    document.body.classList.remove("modal-open");

    editingTemplateId = null;
}


// ============================================================
// SAVE EDIT
// ============================================================

async function saveEdit() {

    if (!editingTemplateId) {

        showNotification(
            "No template selected.",
            "error"
        );

        return;
    }

    const titleInput =
        document.getElementById("editTitle");

    const descriptionInput =
        document.getElementById("editDescription");

    const codeInput =
        document.getElementById("editCode");

    if (!titleInput ||
        !descriptionInput ||
        !codeInput) {

        showNotification(
            "Edit form could not be found.",
            "error"
        );

        return;
    }

    const title = titleInput.value.trim();

    const description =
        descriptionInput.value.trim();

    const code =
        codeInput.value;

    if (!title) {

        showNotification(
            "Please enter a template title.",
            "error"
        );

        titleInput.focus();

        return;
    }

    if (!code.trim()) {

        showNotification(
            "Please enter template code.",
            "error"
        );

        codeInput.focus();

        return;
    }

    try {

        const response = await fetch(
            `/admin/templates/${editingTemplateId}`,
            {
                method: "PUT",

                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": getCsrfToken(),
                    "X-Requested-With": "XMLHttpRequest"
                },

                credentials: "same-origin",

                body: JSON.stringify({
                    title: title,
                    description: description,
                    code: code,
                    language: "php"
                })
            }
        );

        const data = await response.json();

        if (!response.ok) {

            if (data.errors) {

                const firstError =
                    Object.values(data.errors)[0][0];

                throw new Error(firstError);
            }

            throw new Error(
                data.message ||
                "Failed to update template."
            );
        }

        closeModal();

        showNotification(
            data.message ||
            "Template updated successfully.",
            "success"
        );

        await loadTemplates();

    } catch (error) {

        console.error(
            "Save template error:",
            error
        );

        showNotification(
            error.message ||
            "Failed to update template.",
            "error"
        );
    }
}


// ============================================================
// DELETE TEMPLATE
// ============================================================

async function deleteTemplate(id) {

    const confirmed = confirm(
        "Are you sure you want to delete this template?"
    );

    if (!confirmed) return;

    try {

        const response = await fetch(
            `/admin/templates/${id}`,
            {
                method: "DELETE",

                headers: {
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": getCsrfToken(),
                    "X-Requested-With": "XMLHttpRequest"
                },

                credentials: "same-origin"
            }
        );

        const data = await response.json();

        if (!response.ok) {

            throw new Error(
                data.message ||
                "Failed to delete template."
            );
        }

        showNotification(
            data.message ||
            "Template deleted successfully.",
            "success"
        );

        await loadTemplates();

    } catch (error) {

        console.error(
            "Delete template error:",
            error
        );

        showNotification(
            error.message ||
            "Failed to delete template.",
            "error"
        );
    }
}


// ============================================================
// NOTIFICATION
// ============================================================

function showNotification(message, type = "success") {

    const notification =
        document.getElementById("notification");

    if (!notification) {
        console.log(message);
        return;
    }

    notification.textContent = message;

    notification.className =
        `notification ${type}`;

    notification.classList.add("show");

    setTimeout(() => {

        notification.classList.remove("show");

    }, 3000);
}


// ============================================================
// ESCAPE HTML
// Prevent code/title/description from injecting HTML
// ============================================================

function escapeHtml(value) {

    if (value === null || value === undefined) {
        return "";
    }

    return String(value)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}


// ============================================================
// CLOSE MODAL WHEN CLICKING OUTSIDE
// ============================================================

document.addEventListener("click", function (event) {

    const modal =
        document.getElementById("editModal");

    if (!modal) return;

    if (event.target === modal) {
        closeModal();
    }

});


// ============================================================
// ESC KEY CLOSE MODAL
// ============================================================

document.addEventListener("keydown", function (event) {

    if (event.key === "Escape") {

        const modal =
            document.getElementById("editModal");

        if (
            modal &&
            modal.style.display !== "none"
        ) {
            closeModal();
        }
    }

});
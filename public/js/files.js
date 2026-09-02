document.addEventListener("DOMContentLoaded", function () {

    const filesContainer = document.getElementById("filesContainer");

    const createFileBtn = document.getElementById("createFileBtn");

    const fileModal = document.getElementById("fileEditorModal");

    const closeFileModal = document.getElementById("closeFileModal");

    const cancelFileBtn = document.getElementById("cancelFileBtn");

    const saveFileBtn = document.getElementById("saveFileBtn");

    const fileName = document.getElementById("fileName");

    const fileCode = document.getElementById("fileCode");

    const fileModalTitle = document.getElementById("fileModalTitle");

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute("content");


    /*
    |--------------------------------------------------------------------------
    | Current Editing File
    |--------------------------------------------------------------------------
    */

    let editingFileId = null;


    /*
    |--------------------------------------------------------------------------
    | Load Files
    |--------------------------------------------------------------------------
    */

    async function loadFiles() {

        try {

            const response = await fetch("/files/data", {
                method: "GET",
                headers: {
                    "Accept": "application/json"
                }
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || "Unable to load files."
                );
            }

            renderFiles(data.files);

        } catch (error) {

            console.error("Load Files Error:", error);

            filesContainer.innerHTML = `
                <div class="file-empty-state">
                    <i class="fas fa-triangle-exclamation"></i>
                    <p>Unable to load your files.</p>
                </div>
            `;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Render Files
    |--------------------------------------------------------------------------
    */

    function renderFiles(files) {

        /*
         * Keep Create New File button.
         */
        const createButton = `
            <div
                class="create-file-btn"
                id="createFileBtn"
            >
                <i class="fas fa-plus"></i>

                <div>
                    Create New File
                </div>
            </div>
        `;


        /*
         * No files yet.
         */
        if (!files || files.length === 0) {

            filesContainer.innerHTML = createButton + `
                <div class="file-empty-state">
                    <i class="fas fa-folder-open"></i>
                    <h3>No files yet</h3>
                    <p>Create your first PHP file.</p>
                </div>
            `;

            attachCreateButton();

            return;
        }


        /*
         * Generate file cards.
         */
        let html = createButton;

        files.forEach(function (file) {

            const safeFilename = escapeHtml(file.filename);

            const updatedDate = file.updated_at
                ? new Date(file.updated_at).toLocaleString()
                : "Recently";


            html += `
                <div class="file-card">

                    <div class="file-card-icon">
                        <i class="fab fa-php"></i>
                    </div>

                    <div class="file-card-info">

                        <h3>
                            ${safeFilename}
                        </h3>

                        <p>
                            PHP File
                        </p>

                        <small>
                            Updated ${escapeHtml(updatedDate)}
                        </small>

                    </div>

                    <div class="file-card-actions">

                        <button
                            type="button"
                            class="btn-primary open-file-btn"
                            data-id="${file.id}"
                        >
                            <i class="fas fa-folder-open"></i>
                            Open
                        </button>

                        <button
                            type="button"
                            class="btn-sm delete-file-btn"
                            data-id="${file.id}"
                        >
                            <i class="fas fa-trash"></i>
                        </button>

                    </div>

                </div>
            `;
        });


        filesContainer.innerHTML = html;


        /*
         * Reattach create button.
         */
        attachCreateButton();


        /*
         * Open buttons.
         */
        document
            .querySelectorAll(".open-file-btn")
            .forEach(function (button) {

                button.addEventListener("click", function () {

                    const id = this.dataset.id;

                    openFile(id);

                });

            });


        /*
         * Delete buttons.
         */
        document
            .querySelectorAll(".delete-file-btn")
            .forEach(function (button) {

                button.addEventListener("click", function () {

                    const id = this.dataset.id;

                    deleteFile(id);

                });

            });

    }


    /*
    |--------------------------------------------------------------------------
    | Create Button
    |--------------------------------------------------------------------------
    */

    function attachCreateButton() {

        const button = document.getElementById("createFileBtn");

        if (!button) {
            return;
        }

        button.addEventListener("click", openCreateModal);

    }


    /*
    |--------------------------------------------------------------------------
    | Open Create Modal
    |--------------------------------------------------------------------------
    */

    function openCreateModal() {

        editingFileId = null;

        fileModalTitle.innerHTML = `
            <i class="fas fa-file-code"></i>
            Create PHP File
        `;

        fileName.value = "";

        fileCode.value = `<?php

echo "Hello World";
`;

        fileModal.classList.add("active");

        document.body.style.overflow = "hidden";

        setTimeout(function () {
            fileName.focus();
        }, 100);

    }


    /*
    |--------------------------------------------------------------------------
    | Open Existing File
    |--------------------------------------------------------------------------
    */

    async function openFile(id) {

        try {

            const response = await fetch(
                `/files/${id}`,
                {
                    method: "GET",
                    headers: {
                        "Accept": "application/json"
                    }
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || "Unable to open file."
                );
            }

            const file = data.file;

            editingFileId = file.id;

            fileModalTitle.innerHTML = `
                <i class="fas fa-pen-to-square"></i>
                Edit PHP File
            `;

            fileName.value = file.filename;

            fileCode.value = file.code;

            fileModal.classList.add("active");

            document.body.style.overflow = "hidden";

            setTimeout(function () {
                fileCode.focus();
            }, 100);

        } catch (error) {

            console.error("Open File Error:", error);

            alert(
                error.message || "Unable to open file."
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Save File
    |--------------------------------------------------------------------------
    */

    async function saveFile() {

        const filename = fileName.value.trim();

        const code = fileCode.value;


        if (!filename) {

            alert("Please enter a filename.");

            fileName.focus();

            return;
        }


        if (!filename.toLowerCase().endsWith(".php")) {

            alert("Please use a PHP filename.");

            fileName.focus();

            return;
        }


        if (!code.trim()) {

            alert("Please enter some PHP code.");

            fileCode.focus();

            return;
        }


        saveFileBtn.disabled = true;

        saveFileBtn.innerHTML = `
            <i class="fas fa-spinner fa-spin"></i>
            Saving...
        `;


        try {

            let url = "/files";

            let method = "POST";


            /*
             * Editing existing file.
             */
            if (editingFileId) {

                url = `/files/${editingFileId}`;

                method = "PUT";

            }


            const response = await fetch(url, {

                method: method,

                headers: {

                    "Content-Type": "application/json",

                    "X-CSRF-TOKEN": csrfToken,

                    "Accept": "application/json"

                },

                body: JSON.stringify({

                    filename: filename,

                    code: code

                })

            });


            const data = await response.json();


            if (!response.ok || !data.success) {

                throw new Error(
                    data.message ||
                    "Unable to save file."
                );

            }


            closeModal();

            await loadFiles();


            alert(
                editingFileId
                    ? "File updated successfully!"
                    : "File created successfully!"
            );


        } catch (error) {

            console.error("Save File Error:", error);

            alert(
                error.message ||
                "Unable to save file."
            );

        } finally {

            saveFileBtn.disabled = false;

            saveFileBtn.innerHTML = `
                <i class="fas fa-save"></i>
                Save File
            `;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Delete File
    |--------------------------------------------------------------------------
    */

    async function deleteFile(id) {

        const confirmed = confirm(
            "Are you sure you want to delete this file?"
        );


        if (!confirmed) {
            return;
        }


        try {

            const response = await fetch(
                `/files/${id}`,
                {

                    method: "DELETE",

                    headers: {

                        "X-CSRF-TOKEN": csrfToken,

                        "Accept": "application/json"

                    }

                }
            );


            const data = await response.json();


            if (!response.ok || !data.success) {

                throw new Error(
                    data.message ||
                    "Unable to delete file."
                );

            }


            await loadFiles();


        } catch (error) {

            console.error("Delete File Error:", error);

            alert(
                error.message ||
                "Unable to delete file."
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Close Modal
    |--------------------------------------------------------------------------
    */

    function closeModal() {

        fileModal.classList.remove("active");

        document.body.style.overflow = "";

        editingFileId = null;

        fileName.value = "";

        fileCode.value = "";

    }


    /*
    |--------------------------------------------------------------------------
    | Modal Events
    |--------------------------------------------------------------------------
    */

    createFileBtn?.addEventListener(
        "click",
        openCreateModal
    );


    closeFileModal?.addEventListener(
        "click",
        closeModal
    );


    cancelFileBtn?.addEventListener(
        "click",
        closeModal
    );


    saveFileBtn?.addEventListener(
        "click",
        saveFile
    );


    /*
    |--------------------------------------------------------------------------
    | Click Outside Modal
    |--------------------------------------------------------------------------
    */

    fileModal?.addEventListener(
        "click",
        function (event) {

            if (event.target === fileModal) {

                closeModal();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | ESC
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        "keydown",
        function (event) {

            if (event.key === "Escape") {

                closeModal();

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | Escape HTML
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value) {

        const div = document.createElement("div");

        div.textContent = value ?? "";

        return div.innerHTML;

    }


    /*
    |--------------------------------------------------------------------------
    | Initial Load
    |--------------------------------------------------------------------------
    */

    loadFiles();

});
document.addEventListener("DOMContentLoaded", function () {

    const codeInput = document.getElementById("codeToDebug");
    const debugButton = document.getElementById("debugCodeBtn");
    const debugResult = document.getElementById("debugResult");
    const lineNumbers = document.getElementById("codeLineNumbers");

    const csrfToken =
        document.querySelector('meta[name="csrf-token"]')?.getAttribute("content");

    if (!codeInput || !debugButton) {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | Update line numbers
    |--------------------------------------------------------------------------
    */

    function updateLineNumbers() {

        const lines = codeInput.value.split("\n");

        lineNumbers.innerHTML = "";

        lines.forEach((_, index) => {

            const line = document.createElement("div");

            line.textContent = index + 1;

            lineNumbers.appendChild(line);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Keep line numbers synchronized with textarea
    |--------------------------------------------------------------------------
    */

    codeInput.addEventListener("input", function () {

        updateLineNumbers();

        clearDebugResult();
    });

    /*
    |--------------------------------------------------------------------------
    | Sync scrolling
    |--------------------------------------------------------------------------
    */

    codeInput.addEventListener("scroll", function () {

        lineNumbers.scrollTop = codeInput.scrollTop;
    });

    /*
    |--------------------------------------------------------------------------
    | Clear previous result
    |--------------------------------------------------------------------------
    */

    function clearDebugResult() {

        debugResult.style.display = "none";

        debugResult.innerHTML = "";
    }

    /*
    |--------------------------------------------------------------------------
    | Escape HTML
    |--------------------------------------------------------------------------
    */

    function escapeHtml(text) {

        const div = document.createElement("div");

        div.textContent = text ?? "";

        return div.innerHTML;
    }

    /*
    |--------------------------------------------------------------------------
    | Debug Code
    |--------------------------------------------------------------------------
    */

    async function debugCode() {

        const code = codeInput.value.trim();

        if (!code) {

            debugResult.style.display = "block";

            debugResult.innerHTML = `
                <div class="debug-error">
                    Please enter PHP code to debug.
                </div>
            `;

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Loading state
        |--------------------------------------------------------------------------
        */

        debugButton.disabled = true;

        debugButton.innerHTML = `
            <i class="fas fa-spinner fa-spin"></i>
            Debugging...
        `;

        debugResult.style.display = "block";

        debugResult.innerHTML = `
            <div class="debug-loading">
                <i class="fas fa-spinner fa-spin"></i>
                AI is analyzing your PHP code...
            </div>
        `;

        try {

            const response = await fetch("/debugging/debug", {

                method: "POST",

                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },

                body: JSON.stringify({
                    code: code
                })
            });

            const data = await response.json();

            if (!response.ok || !data.success) {

                throw new Error(
                    data.message ||
                    "Unable to debug the PHP code."
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Get AI result
            |--------------------------------------------------------------------------
            */

            const error =
                data.error ||
                "No obvious error detected.";

            const fix =
                data.fix ||
                "No fix needed.";

            /*
            |--------------------------------------------------------------------------
            | Display result
            |--------------------------------------------------------------------------
            */

            debugResult.innerHTML = `
                <div class="debug-result-card">

                    <div class="debug-result-header">
                        <i class="fas fa-bug"></i>
                        AI Debugging Result
                    </div>

                    <div class="debug-section">

                        <div class="debug-label">
                            ERROR
                        </div>

                        <div class="debug-value">
                            ${escapeHtml(error)}
                        </div>

                    </div>

                    <div class="debug-section">

                        <div class="debug-label">
                            FIX
                        </div>

                        <div class="debug-value">
                            ${escapeHtml(fix)}
                        </div>

                    </div>

                </div>
            `;

            debugResult.style.display = "block";

            /*
            |--------------------------------------------------------------------------
            | Scroll result into view
            |--------------------------------------------------------------------------
            */

            debugResult.scrollIntoView({
                behavior: "smooth",
                block: "nearest"
            });

        } catch (error) {

            console.error("Debugging Error:", error);

            debugResult.innerHTML = `

                <div class="debug-result-card error">

                    <div class="debug-result-header">

                        <i class="fas fa-triangle-exclamation"></i>

                        Debugging Error

                    </div>

                    <div class="debug-value">

                        ${escapeHtml(error.message)}

                    </div>

                </div>

            `;

            debugResult.style.display = "block";

        } finally {

            debugButton.disabled = false;

            debugButton.innerHTML = `

                <i class="fas fa-magic"></i>

                Debug Code

            `;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Debug button
    |--------------------------------------------------------------------------
    */

    debugButton.addEventListener("click", debugCode);

    /*
    |--------------------------------------------------------------------------
    | Initial line numbers
    |--------------------------------------------------------------------------
    */

    updateLineNumbers();

});
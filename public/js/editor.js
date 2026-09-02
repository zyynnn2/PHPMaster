document.addEventListener("DOMContentLoaded", function () {

    // ============================================================
    // ELEMENTS
    // ============================================================

    const codeEditor =
        document.getElementById("codeEditor");

    const consoleOutput =
        document.getElementById("consoleOutput");

    const runButton =
        document.getElementById("runCode");

    const saveButton =
        document.getElementById("saveCode");

    const analyzeButton =
        document.getElementById("aiAnalyze");

    const explanation =
        document.getElementById("codeExplanation");

    const lineNumbers =
        document.querySelector("#editorModule .line-numbers");

    const csrfToken =
        document.querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content");


    // ============================================================
    // STATE
    // ============================================================

    let lastOutput = "";
    let lastErrors = "";
    let lastExitCode = null;


    // ============================================================
    // DYNAMIC LINE NUMBERS
    // ============================================================

    function updateLineNumbers() {

        if (!codeEditor || !lineNumbers) {
            return;
        }

        const lines =
            codeEditor.value.split("\n");

        lineNumbers.innerHTML = lines
            .map((_, index) => {
                return `<span>${index + 1}</span>`;
            })
            .join("");
    }


    // Initial line numbers
    updateLineNumbers();


    // Update line numbers whenever code changes
    codeEditor?.addEventListener(
        "input",
        function () {

            updateLineNumbers();

            // Clear previous execution data
            lastOutput = "";
            lastErrors = "";
            lastExitCode = null;
        }
    );


    // ============================================================
    // RUN PHP CODE
    // ============================================================

    runButton?.addEventListener(
        "click",
        async function () {

            const code =
                codeEditor.value.trim();

            if (!code) {

                consoleOutput.textContent =
                    "Please write some PHP code first.";

                return;
            }

            consoleOutput.textContent =
                "Running code...";

            runButton.disabled = true;

            try {

                const response = await fetch(
                    "/editor/run",
                    {
                        method: "POST",

                        headers: {
                            "Content-Type":
                                "application/json",

                            "X-CSRF-TOKEN":
                                csrfToken,

                            "Accept":
                                "application/json"
                        },

                        body: JSON.stringify({
                            code: code
                        })
                    }
                );


                const data =
                    await response.json();


                console.log(
                    "RUN RESPONSE:",
                    data
                );


                if (!response.ok) {

                    throw new Error(
                        data.message ||
                        "Unable to run PHP code."
                    );
                }


                lastOutput =
                    data.output || "";

                lastErrors =
                    data.errors || "";

                lastExitCode =
                    data.exit_code ?? null;


                consoleOutput.textContent =
                    lastOutput ||
                    "Program finished successfully with no output.";


            } catch (error) {

                console.error(
                    "Run Error:",
                    error
                );


                consoleOutput.textContent =
                    "Error: " +
                    error.message;


                lastOutput = "";

                lastErrors =
                    error.message;

                lastExitCode = 1;


            } finally {

                runButton.disabled = false;
            }
        }
    );


    // ============================================================
    // SHORT AI EXPLANATION
    // ============================================================

    function getShortExplanation(text) {

        if (!text || !text.trim()) {

            return "No AI response was returned.";
        }


        const match =
            text.match(
                /CODE EXPLANATION:\s*([\s\S]*?)(?=\n\s*(?:WHAT WENT WRONG|WHY IT HAPPENED|HOW TO FIX IT|LEARNING TIP):|$)/i
            );


        if (match && match[1]) {

            return match[1]
                .replace(/\s+/g, " ")
                .trim();
        }


        return text
            .replace(/\s+/g, " ")
            .substring(0, 300)
            .trim();
    }


    // ============================================================
    // FORMAT DETAILED ANALYSIS
    // ============================================================

    function formatDetailedAnalysis(text) {

        if (!text || !text.trim()) {

            return `
                <div class="analysis-section">

                    <div class="analysis-section-title">
                        <i class="fas fa-robot"></i>
                        AI Analysis
                    </div>

                    <div class="analysis-section-text">
                        No detailed analysis was returned.
                    </div>

                </div>
            `;
        }


        const sections = [

            {
                title: "CODE EXPLANATION",
                icon: "fa-lightbulb"
            },

            {
                title: "WHAT WENT WRONG",
                icon: "fa-triangle-exclamation"
            },

            {
                title: "WHY IT HAPPENED",
                icon: "fa-circle-question"
            },

            {
                title: "HOW TO FIX IT",
                icon: "fa-wrench"
            },

            {
                title: "LEARNING TIP",
                icon: "fa-graduation-cap"
            }

        ];


        let html = "";


        sections.forEach(
            (section, index) => {

                const currentTitle =
                    section.title;

                const nextTitle =
                    sections[index + 1]?.title;


                let regex;


                if (nextTitle) {

                    regex = new RegExp(
                        currentTitle +
                        ":\\s*([\\s\\S]*?)(?=" +
                        nextTitle +
                        ":)",
                        "i"
                    );

                } else {

                    regex = new RegExp(
                        currentTitle +
                        ":\\s*([\\s\\S]*)$",
                        "i"
                    );
                }


                const match =
                    text.match(regex);


                if (
                    !match ||
                    !match[1]?.trim()
                ) {
                    return;
                }


                const content =
                    match[1].trim();


                html += `
                    <div class="analysis-section">

                        <div class="analysis-section-title">

                            <i class="fas ${section.icon}"></i>

                            ${section.title}

                        </div>


                        <div class="analysis-section-text">

                            ${escapeHtml(content)
                                .replace(/\n/g, "<br>")}

                        </div>

                    </div>
                `;
            }
        );


        if (!html) {

            html = `
                <div class="analysis-section">

                    <div class="analysis-section-title">

                        <i class="fas fa-robot"></i>

                        AI Analysis

                    </div>


                    <div class="analysis-section-text">

                        ${escapeHtml(text)
                            .replace(/\n/g, "<br>")}

                    </div>

                </div>
            `;
        }


        return html;
    }


    // ============================================================
    // OPEN ANALYSIS MODAL
    // ============================================================

    function openAnalysisModal() {

        const modal =
            document.getElementById(
                "analysisModal"
            );


        if (!modal) {
            return;
        }


        modal.classList.add("active");

        document.body.style.overflow =
            "hidden";
    }


    // ============================================================
    // CLOSE ANALYSIS MODAL
    // ============================================================

    function closeAnalysisModal() {

        const modal =
            document.getElementById(
                "analysisModal"
            );


        if (!modal) {
            return;
        }


        modal.classList.remove("active");

        document.body.style.overflow =
            "";
    }


    // ============================================================
    // CLOSE BUTTON
    // ============================================================

    document
        .getElementById("closeAnalysisModal")
        ?.addEventListener(
            "click",
            closeAnalysisModal
        );


    // ============================================================
    // CLICK OUTSIDE MODAL
    // ============================================================

    document
        .getElementById("analysisModal")
        ?.addEventListener(
            "click",
            function (event) {

                if (event.target === this) {

                    closeAnalysisModal();
                }
            }
        );


    // ============================================================
    // ESC KEY
    // ============================================================

    document.addEventListener(
        "keydown",
        function (event) {

            if (event.key === "Escape") {

                closeAnalysisModal();
            }
        }
    );


    // ============================================================
    // AI ANALYZE - GEMINI
    // ============================================================

    analyzeButton?.addEventListener(
        "click",
        async function () {

            const code =
                codeEditor.value.trim();


            if (!code) {

                explanation.innerHTML = `
                    <p>
                        Please write PHP code first.
                    </p>
                `;

                return;
            }


            // ----------------------------------------------------
            // UI
            // ----------------------------------------------------

            explanation.innerHTML = `
                <div class="ai-result">

                    <p>
                        Analyzing your PHP code...
                    </p>

                </div>
            `;


            analyzeButton.disabled = true;


            try {

                // =================================================
                // RUN PHP FIRST
                // =================================================

                const runResponse =
                    await fetch(
                        "/editor/run",
                        {
                            method: "POST",

                            headers: {
                                "Content-Type":
                                    "application/json",

                                "X-CSRF-TOKEN":
                                    csrfToken,

                                "Accept":
                                    "application/json"
                            },

                            body: JSON.stringify({
                                code: code
                            })
                        }
                    );


                const runData =
                    await runResponse.json();


                if (!runResponse.ok) {

                    throw new Error(
                        runData.message ||
                        "Unable to run PHP code."
                    );
                }


                lastOutput =
                    runData.output || "";

                lastErrors =
                    runData.errors || "";

                lastExitCode =
                    runData.exit_code ?? null;


                // =================================================
                // SEND PHP CODE + RESULT TO GEMINI
                // =================================================

                const response =
                    await fetch(
                        "/editor/analyze",
                        {
                            method: "POST",

                            headers: {
                                "Content-Type":
                                    "application/json",

                                "X-CSRF-TOKEN":
                                    csrfToken,

                                "Accept":
                                    "application/json"
                            },

                            body: JSON.stringify({

                                code: code,

                                output:
                                    lastOutput,

                                errors:
                                    lastErrors,

                                exit_code:
                                    lastExitCode
                            })
                        }
                    );


                const data =
                    await response.json();


                if (
                    !response.ok ||
                    !data.success
                ) {

                    throw new Error(
                        data.message ||
                        "Gemini PHP analysis failed."
                    );
                }


                // =================================================
                // GEMINI RESPONSE
                // =================================================

                const fullResponse =
                    data.response || "";


                if (!fullResponse.trim()) {

                    throw new Error(
                        "AI returned an empty response."
                    );
                }


                // =================================================
                // SHORT RESULT
                // =================================================

                const shortExplanation =
                    getShortExplanation(
                        fullResponse
                    );


                explanation.innerHTML = `

                    <div class="ai-result">

                        <p>
                            ${escapeHtml(
                                shortExplanation
                            )}
                        </p>


                        <button
                            type="button"
                            class="analysis-view-btn"
                            id="viewDetailedAnalysis"
                        >

                            <i class="fas fa-up-right-and-down-left-from-center"></i>

                            View Detailed Analysis

                        </button>

                    </div>
                `;


                // =================================================
                // DETAILED MODAL
                // =================================================

                const modalContent =
                    document.getElementById(
                        "analysisModalContent"
                    );


                if (modalContent) {

                    modalContent.innerHTML =
                        formatDetailedAnalysis(
                            fullResponse
                        );
                }


                // =================================================
                // VIEW BUTTON
                // =================================================

                const viewButton =
                    document.getElementById(
                        "viewDetailedAnalysis"
                    );


                viewButton?.addEventListener(
                    "click",
                    openAnalysisModal
                );


                console.log(
                    "FULL GEMINI PHP ANALYSIS:",
                    fullResponse
                );


            } catch (error) {

                console.error(
                    "AI Analyze Error:",
                    error
                );


                explanation.innerHTML = `

                    <p class="error-message">

                        ${escapeHtml(
                            error.message
                        )}

                    </p>

                `;


            } finally {

                analyzeButton.disabled = false;
            }
        }
    );


    // ============================================================
    // SAVE CODE
    // ============================================================

    saveButton?.addEventListener(
        "click",
        async function () {

            const code =
                codeEditor.value.trim();


            if (!code) {

                alert(
                    "Please write some PHP code before saving."
                );

                return;
            }


            const filename =
                prompt(
                    "Enter a filename:",
                    "practice.php"
                );


            if (!filename) {
                return;
            }


            saveButton.disabled = true;


            try {

                const response =
                    await fetch(
                        "/editor/save",
                        {
                            method: "POST",

                            headers: {
                                "Content-Type":
                                    "application/json",

                                "X-CSRF-TOKEN":
                                    csrfToken,

                                "Accept":
                                    "application/json"
                            },

                            body: JSON.stringify({

                                filename:
                                    filename,

                                code:
                                    code
                            })
                        }
                    );


                const data =
                    await response.json();


                if (!response.ok) {

                    throw new Error(
                        data.message ||
                        "Unable to save file."
                    );
                }


                alert(
                    "File saved successfully!"
                );


            } catch (error) {

                console.error(
                    "Save Error:",
                    error
                );


                alert(
                    "Save failed: " +
                    error.message
                );


            } finally {

                saveButton.disabled = false;
            }
        }
    );


    // ============================================================
    // ESCAPE HTML
    // ============================================================

    function escapeHtml(text) {

        const div =
            document.createElement("div");


        div.textContent =
            text ?? "";


        return div.innerHTML;
    }

});
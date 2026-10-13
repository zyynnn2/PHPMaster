document.addEventListener("DOMContentLoaded", async function () {
    const codeEditor = document.getElementById("codeEditor");
    const consoleOutput = document.getElementById("consoleOutput");
    const runButton = document.getElementById("runCode");
    const saveButton = document.getElementById("saveCode");
    const analyzeButton = document.getElementById("aiAnalyze");
    const explanation = document.getElementById("codeExplanation");

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute("content") || "";

    let lastOutput = "";
    let lastErrors = "";
    let lastExitCode = null;

    // ---------------------------------------------------------
    // WAIT FOR MONACO TO INITIALIZE
    // ---------------------------------------------------------

    if (!window.phpMonacoEditor) {
        await new Promise(resolve => {
            window.addEventListener(
                "php-monaco-ready",
                resolve,
                { once: true }
            );
        });
    }

    const editor = window.phpMonacoEditor;

    // Use Monaco's current content when available.
    function getCode() {
        return editor
            ? editor.getValue()
            : (codeEditor?.value || "");
    }

    // Keep the hidden textarea synchronized for compatibility.
    function syncCode() {
        if (codeEditor) {
            codeEditor.value = getCode();
        }
    }

    // ---------------------------------------------------------
    // EDITOR STATE
    // ---------------------------------------------------------

    function updateEditorState() {
        syncCode();

        lastOutput = "";
        lastErrors = "";
        lastExitCode = null;
    }

    if (editor) {
        editor.onDidChangeModelContent(updateEditorState);
    } else {
        codeEditor?.addEventListener("input", updateEditorState);
    }

    // ---------------------------------------------------------
    // LIVE PHP SYNTAX CHECKING
    // ---------------------------------------------------------

    let syntaxTimer = null;
    let syntaxRequest = 0;

    // Number of lines the server adds before your code
    // (for example a wrapper). Keep 0 unless every error
    // is off by the same amount, even for simple errors.
    const SERVER_LINE_OFFSET = 0;

    /**
     * PHP reports the line where it NOTICED the problem,
     * which is often the line AFTER the real mistake.
     * Example: missing ";" on line 3 is reported on line 4.
     * This moves the marker back up to the correct line.
     */
    function getMarkerLine(model, reportedLine, message) {
        const lastLine = model.getLineCount();

        let line = (Number(reportedLine) || 1) - SERVER_LINE_OFFSET;
        line = Math.max(1, Math.min(line, lastLine));

        const isEndOfFile = /unexpected end of file/i.test(message);
        const tokenMatch = message.match(
            /unexpected (?:token )?["'`](.+?)["'`]/i
        );
        const lineText = model.getLineContent(line).trim();

        // The unexpected token starts the line, so the real
        // mistake is on the line above it.
        const tokenStartsLine =
            tokenMatch && lineText.startsWith(tokenMatch[1]);

        if (tokenStartsLine) {
            line--;
        }

        // Skip blank lines going upward.
        if (tokenStartsLine || isEndOfFile) {
            while (line > 1 && model.getLineContent(line).trim() === "") {
                line--;
            }
        }

        return Math.max(1, Math.min(line, lastLine));
    }

    async function checkPhpSyntax() {
        if (!editor) return;

        const requestId = ++syntaxRequest;
        const model = editor.getModel();
        const code = editor.getValue();

        if (!model) return;

        // Clear old syntax markers while checking new code.
        monaco.editor.setModelMarkers(
            model,
            "php-syntax",
            []
        );

        if (!code.trim()) return;

        try {
            const response = await fetch("/editor/check-syntax", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json"
                },
                body: JSON.stringify({ code })
            });

            const data = await response.json();

            // Ignore outdated responses.
            if (requestId !== syntaxRequest) return;

            if (!response.ok || !Array.isArray(data.errors)) {
                return;
            }

            const markers = data.errors.map(error => {
                const message = error.message || "PHP syntax error";
                const line = getMarkerLine(model, error.line, message);

                return {
                    severity: monaco.MarkerSeverity.Error,
                    message: message,
                    startLineNumber: line,
                    startColumn: 1,
                    endLineNumber: line,
                    endColumn: model.getLineMaxColumn(line)
                };
            });

            monaco.editor.setModelMarkers(
                model,
                "php-syntax",
                markers
            );
        } catch (error) {
            console.error("PHP syntax check failed:", error);
        }
    }

    function scheduleSyntaxCheck() {
        clearTimeout(syntaxTimer);
        syntaxTimer = setTimeout(checkPhpSyntax, 600);
    }

    if (editor) {
        editor.onDidChangeModelContent(scheduleSyntaxCheck);

        // Check code already loaded from a template.
        scheduleSyntaxCheck();
    }

    // ---------------------------------------------------------
    // RUN PHP CODE
    // ---------------------------------------------------------

    runButton?.addEventListener("click", async function () {
        const code = getCode().trim();

        if (!code) {
            if (consoleOutput) {
                consoleOutput.textContent =
                    "Please write some PHP code first.";
            }
            return;
        }

        if (consoleOutput) {
            consoleOutput.textContent = "Running code...";
        }

        runButton.disabled = true;

        try {
            const response = await fetch("/editor/run", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json"
                },
                body: JSON.stringify({ code })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || data.errors ||
                    "Unable to run PHP code."
                );
            }

            lastOutput = data.output || "";
            lastErrors = data.errors || "";
            lastExitCode = data.exit_code ?? null;

            if (consoleOutput) {
                consoleOutput.textContent =
                    lastOutput ||
                    (lastErrors
                        ? lastErrors
                        : "Program finished successfully with no output.");
            }
        } catch (error) {
            console.error("Run Error:", error);

            if (consoleOutput) {
                consoleOutput.textContent =
                    "Error: " + error.message;
            }

            lastOutput = "";
            lastErrors = error.message;
            lastExitCode = 1;
        } finally {
            runButton.disabled = false;
        }
    });

    // ---------------------------------------------------------
    // SHORT AI EXPLANATION
    // ---------------------------------------------------------

    function getShortExplanation(text) {
        if (!text || !text.trim()) {
            return "No AI response was returned.";
        }

        const match = text.match(
            /CODE EXPLANATION:\s*([\s\S]*?)(?=\n\s*(?:WHAT WENT WRONG|WHY IT HAPPENED|HOW TO FIX IT|LEARNING TIP):|$)/i
        );

        if (match && match[1]) {
            return match[1].replace(/\s+/g, " ").trim();
        }

        return text.replace(/\s+/g, " ").substring(0, 300).trim();
    }

    // ---------------------------------------------------------
    // ESCAPE HTML
    // ---------------------------------------------------------

    function escapeHtml(text) {
        const div = document.createElement("div");
        div.textContent = text ?? "";
        return div.innerHTML;
    }

    // ---------------------------------------------------------
    // FORMAT DETAILED AI ANALYSIS
    // ---------------------------------------------------------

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
            { title: "CODE EXPLANATION", icon: "fa-lightbulb" },
            { title: "WHAT WENT WRONG", icon: "fa-triangle-exclamation" },
            { title: "WHY IT HAPPENED", icon: "fa-circle-question" },
            { title: "HOW TO FIX IT", icon: "fa-wrench" },
            { title: "LEARNING TIP", icon: "fa-graduation-cap" }
        ];

        let html = "";

        sections.forEach((section, index) => {
            const currentTitle = section.title;
            const nextTitle = sections[index + 1]?.title;

            let regex;

            if (nextTitle) {
                regex = new RegExp(
                    currentTitle + ":\\s*([\\s\\S]*?)(?=" +
                    nextTitle + ":)",
                    "i"
                );
            } else {
                regex = new RegExp(
                    currentTitle + ":\\s*([\\s\\S]*)$",
                    "i"
                );
            }

            const match = text.match(regex);

            if (!match || !match[1]?.trim()) return;

            const content = match[1].trim();

            html += `
                <div class="analysis-section">
                    <div class="analysis-section-title">
                        <i class="fas ${section.icon}"></i>
                        ${section.title}
                    </div>
                    <div class="analysis-section-text">
                        ${escapeHtml(content).replace(/\n/g, "<br>")}
                    </div>
                </div>
            `;
        });

        if (!html) {
            html = `
                <div class="analysis-section">
                    <div class="analysis-section-title">
                        <i class="fas fa-robot"></i>
                        AI Analysis
                    </div>
                    <div class="analysis-section-text">
                        ${escapeHtml(text).replace(/\n/g, "<br>")}
                    </div>
                </div>
            `;
        }

        return html;
    }

    // ---------------------------------------------------------
    // ANALYSIS MODAL
    // ---------------------------------------------------------

    function openAnalysisModal() {
        const modal = document.getElementById("analysisModal");

        if (!modal) return;

        modal.classList.add("active");
        document.body.style.overflow = "hidden";
    }

    function closeAnalysisModal() {
        const modal = document.getElementById("analysisModal");

        if (!modal) return;

        modal.classList.remove("active");
        document.body.style.overflow = "";
    }

    document
        .getElementById("closeAnalysisModal")
        ?.addEventListener("click", closeAnalysisModal);

    document
        .getElementById("analysisModal")
        ?.addEventListener("click", function (event) {
            if (event.target === this) {
                closeAnalysisModal();
            }
        });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            closeAnalysisModal();
        }
    });

    // ---------------------------------------------------------
    // AI ANALYZE - GEMINI
    // ---------------------------------------------------------

    analyzeButton?.addEventListener("click", async function () {
        const code = getCode().trim();

        if (!code) {
            if (explanation) {
                explanation.innerHTML =
                    "<p>Please write PHP code first.</p>";
            }
            return;
        }

        if (explanation) {
            explanation.innerHTML = `
                <div class="ai-result">
                    <p>Analyzing your PHP code...</p>
                </div>
            `;
        }

        analyzeButton.disabled = true;

        try {
            const runResponse = await fetch("/editor/run", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json"
                },
                body: JSON.stringify({ code })
            });

            const runData = await runResponse.json();

            if (!runResponse.ok) {
                throw new Error(
                    runData.message ||
                    runData.errors ||
                    "Unable to run PHP code."
                );
            }

            lastOutput = runData.output || "";
            lastErrors = runData.errors || "";
            lastExitCode = runData.exit_code ?? null;

            const response = await fetch("/editor/analyze", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    code,
                    output: lastOutput,
                    errors: lastErrors,
                    exit_code: lastExitCode
                })
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || "PHP analysis failed."
                );
            }

            const fullResponse = data.response || "";

            if (!fullResponse.trim()) {
                throw new Error("AI returned an empty response.");
            }

            const shortExplanation =
                getShortExplanation(fullResponse);

            if (explanation) {
                explanation.innerHTML = `
                    <div class="ai-result">
                        <p>${escapeHtml(shortExplanation)}</p>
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
            }

            const modalContent = document.getElementById(
                "analysisModalContent"
            );

            if (modalContent) {
                modalContent.innerHTML =
                    formatDetailedAnalysis(fullResponse);
            }

            document
                .getElementById("viewDetailedAnalysis")
                ?.addEventListener("click", openAnalysisModal);

            console.log("FULL PHP ANALYSIS:", fullResponse);
        } catch (error) {
            console.error("AI Analyze Error:", error);

            if (explanation) {
                explanation.innerHTML = `
                    <p class="error-message">
                        ${escapeHtml(error.message)}
                    </p>
                `;
            }
        } finally {
            analyzeButton.disabled = false;
        }
    });

    // ---------------------------------------------------------
    // SAVE PHP CODE
    // ---------------------------------------------------------

    saveButton?.addEventListener("click", async function () {
        const code = getCode().trim();

        if (!code) {
            alert("Please write some PHP code before saving.");
            return;
        }

        const filename = prompt(
            "Enter a filename:",
            "practice.php"
        );

        if (!filename) return;

        saveButton.disabled = true;

        try {
            const response = await fetch("/editor/save", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    filename,
                    code
                })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || "Unable to save file."
                );
            }

            alert("File saved successfully!");
        } catch (error) {
            console.error("Save Error:", error);
            alert("Save failed: " + error.message);
        } finally {
            saveButton.disabled = false;
        }
    });
});
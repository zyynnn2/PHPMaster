@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/style.css') }}">

<div id="editorModule" class="module-content">

    <div class="header">
        <div>
            <h1 class="page-title">AI Code Editor</h1>
            <p class="page-subtitle">
                Write, run, and understand your PHP code with AI
            </p>
        </div>

        <button class="mobile-toggle" type="button">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <div class="editor-container">

        <div class="editor-panel">

            <div class="editor-header">
                <div class="editor-title">
                    <div class="editor-title-icon">
                        <i class="fas fa-code"></i>
                    </div>

                    <div>
                        <h3>Code Editor</h3>
                        <span>PHP</span>
                    </div>
                </div>

                <div class="editor-actions">
                    <button type="button" class="editor-btn run-btn" id="runCode">
                        <i class="fas fa-play"></i>
                        <span>Run</span>
                    </button>

                    <button type="button" class="editor-btn" id="saveCode">
                        <i class="fas fa-save"></i>
                        <span>Save</span>
                    </button>

                    <button type="button" class="editor-btn ai-btn" id="aiAnalyze">
                        <i class="fas fa-robot"></i>
                        <span>AI Analyze</span>
                    </button>
                </div>
            </div>

            <div class="code-editor-wrapper">
                <div id="monacoEditor"></div>

                <textarea
                    id="codeEditor"
                    spellcheck="false"
                    placeholder="Write your PHP code here..."
                    hidden>{{ $template?->code ?? '' }}</textarea>
            </div>

            <div class="output-console">
                <div class="console-header">
                    <div class="console-title">
                        <i class="fas fa-terminal"></i>
                        <span>Output</span>
                    </div>

                    <span class="console-status" id="consoleStatus">Ready</span>
                </div>

                <div class="console-body">
                    <pre id="consoleOutput">Ready</pre>
                </div>
            </div>

        </div>

        <div class="ai-analysis-panel">
            <div class="ai-card">

                <div class="ai-card-header">
                    <div class="ai-card-title">
                        <div class="ai-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>

                        <div>
                            <h3>Code Explanation</h3>
                            <span>AI-powered feedback</span>
                        </div>
                    </div>
                </div>

                <div id="codeExplanation" class="ai-card-content">
                    <div class="ai-empty-state">
                        <div class="ai-empty-icon">
                            <i class="fas fa-robot"></i>
                        </div>

                        <h4>Ready to analyze</h4>

                        <p>
                            Write your PHP code and click
                            <strong>AI Analyze</strong>
                            to receive an explanation.
                        </p>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <div id="analysisModal" class="analysis-modal">
        <div class="analysis-modal-box">

            <div class="analysis-modal-header">
                <div>
                    <i class="fas fa-robot"></i>
                    <span>Detailed Code Analysis</span>
                </div>

                <button
                    type="button"
                    id="closeAnalysisModal"
                    class="analysis-close"
                    aria-label="Close analysis">
                    <i class="fas fa-xmark"></i>
                </button>
            </div>

            <div id="analysisModalContent" class="analysis-modal-content"></div>
        </div>
    </div>

</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.52.2/min/vs/loader.min.js"></script>

<script>
(function () {
    'use strict';

    const editorElement = document.getElementById('monacoEditor');
    const originalEditor = document.getElementById('codeEditor');

    if (!editorElement || !originalEditor) {
        console.error('PHP Master: Monaco editor elements are missing.');
        return;
    }

    const amdRequire = window.require;

    if (typeof amdRequire !== 'function') {
        console.error('PHP Master: Monaco loader failed to load.');
        return;
    }

    const MONACO_BASE = 'https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.52.2/min/';

    // Allows Monaco web workers to load from the CDN
    window.MonacoEnvironment = {
        getWorkerUrl: function () {
            const code =
                "self.MonacoEnvironment = { baseUrl: '" + MONACO_BASE + "' };" +
                "importScripts('" + MONACO_BASE + "vs/base/worker/workerMain.js');";
            return 'data:text/javascript;charset=utf-8,' + encodeURIComponent(code);
        }
    };

    amdRequire.config({
        paths: { vs: MONACO_BASE + 'vs' }
    });

    amdRequire(['vs/editor/editor.main'], function () {
        const monacoApi = window.monaco;

        if (!monacoApi || !monacoApi.editor) {
            console.error('PHP Master: Monaco editor failed to initialize.');
            return;
        }

        monacoApi.editor.defineTheme('php-master-blue', {
            base: 'vs-dark',
            inherit: true,
            rules: [
                { token: 'keyword', foreground: '569CD6' },
                { token: 'keyword.control', foreground: 'C586C0' },
                { token: 'string', foreground: 'CE9178' },
                { token: 'number', foreground: 'B5CEA8' },
                { token: 'comment', foreground: '6A9955', fontStyle: 'italic' },
                { token: 'variable', foreground: '9CDCFE' },
                { token: 'type', foreground: '4EC9B0' },
                { token: 'delimiter', foreground: 'D4DCE8' }
            ],
            colors: {
                'editor.background': '#111827',
                'editor.foreground': '#D4DCE8',
                'editorLineNumber.foreground': '#64748B',
                'editorLineNumber.activeForeground': '#60A5FA',
                'editorCursor.foreground': '#60A5FA',
                'editor.lineHighlightBackground': '#1B2638',
                'editor.lineHighlightBorder': '#00000000',
                'editor.selectionBackground': '#264F78',
                'editor.inactiveSelectionBackground': '#1D3555',
                'editorGutter.background': '#111827',
                'editorIndentGuide.background1': '#273449',
                'editorIndentGuide.activeBackground1': '#4361EE',
                'editorBracketMatch.background': '#1E3A5F',
                'editorBracketMatch.border': '#60A5FA',
                'editorError.foreground': '#F87171',
                'editorWarning.foreground': '#FBBF24',
                'editorOverviewRuler.errorForeground': '#EF4444',
                'editorOverviewRuler.warningForeground': '#F59E0B',
                'scrollbarSlider.background': '#33415599',
                'scrollbarSlider.hoverBackground': '#475569CC',
                'scrollbarSlider.activeBackground': '#64748BCC'
            }
        });

        // IMPORTANT: the PHP open tag is split so Blade/PHP doesn't parse it
        const PHP_OPEN_TAG = '<' + '?php';
        const defaultCode = PHP_OPEN_TAG + '\n\n// Start writing your PHP code here\n';

        const initialCode = originalEditor.value.trim()
            ? originalEditor.value
            : defaultCode;

        window.phpMonacoEditor = monacoApi.editor.create(editorElement, {
            value: initialCode,
            language: 'php',
            theme: 'php-master-blue',

            automaticLayout: true,
            readOnly: false,
            domReadOnly: false,

            fontSize: 14,
            fontFamily: 'Consolas, "Courier New", monospace',
            lineHeight: 23,

            minimap: { enabled: false },

            lineNumbers: 'on',
            lineNumbersMinChars: 3,

            roundedSelection: false,
            scrollBeyondLastLine: false,

            tabSize: 4,
            insertSpaces: true,

            renderLineHighlight: 'line',
            renderLineHighlightOnlyWhenFocus: true,

            wordWrap: 'on',
            wrappingIndent: 'indent',

            folding: true,
            showFoldingControls: 'mouseover',
            matchBrackets: 'always',

            padding: { top: 14, bottom: 14 },

            cursorBlinking: 'smooth',
            smoothScrolling: true,

            suggestOnTriggerCharacters: true,
            quickSuggestions: true,

            bracketPairColorization: { enabled: true },

            guides: {
                indentation: true,
                bracketPairs: true,
                highlightActiveIndentation: true
            },

            stickyScroll: { enabled: false }
        });

        const editor = window.phpMonacoEditor;
        const model = editor.getModel();

        function clearPhpSyntaxMarkers() {
            if (model) {
                monacoApi.editor.setModelMarkers(model, 'php-syntax-check', []);
            }
        }

        // Keep the hidden textarea synchronized with Monaco
        editor.onDidChangeModelContent(function () {
            originalEditor.value = editor.getValue();
            clearPhpSyntaxMarkers();
        });

        originalEditor.value = editor.getValue();

        // Notify other scripts that Monaco is ready
        window.dispatchEvent(new Event('php-monaco-ready'));

        requestAnimationFrame(function () {
            editor.layout();
        });

        window.addEventListener('resize', function () {
            editor.layout();
        });

        console.log('PHP Master: Monaco editor initialized.');
    }, function (error) {
        console.error('PHP Master: Failed to load Monaco.', error);
    });
})();
</script>

<script src="{{ asset('js/editor.js') }}"></script>

@endsection
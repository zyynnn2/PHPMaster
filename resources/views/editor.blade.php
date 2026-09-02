@extends('layouts.app')

@section('content')

<div id="editorModule" class="module-content">

    <!-- HEADER -->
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


    <!-- EDITOR WORKSPACE -->
    <div class="editor-container">

        <!-- CODE EDITOR -->
        <div class="editor-panel">

            <!-- EDITOR TOP BAR -->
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

                    <button
                        type="button"
                        class="editor-btn run-btn"
                        id="runCode"
                    >
                        <i class="fas fa-play"></i>
                        <span>Run</span>
                    </button>

                    <button
                        type="button"
                        class="editor-btn"
                        id="saveCode"
                    >
                        <i class="fas fa-save"></i>
                        <span>Save</span>
                    </button>

                    <button
                        type="button"
                        class="editor-btn ai-btn"
                        id="aiAnalyze"
                    >
                        <i class="fas fa-robot"></i>
                        <span>AI Analyze</span>
                    </button>

                </div>

            </div>


            <!-- CODE AREA -->
            <div class="code-editor-wrapper">

                <div class="line-numbers" id="lineNumbers">
                    <span>1</span>
                    <span>2</span>
                    <span>3</span>
                    <span>4</span>
                </div>

                <textarea
    id="codeEditor"
    spellcheck="false"
    placeholder="Write your PHP code here..."
>{{ $template?->code ?? '' }}</textarea>


            <!-- OUTPUT -->
            <div class="output-console">

                <div class="console-header">

                    <div class="console-title">
                        <i class="fas fa-terminal"></i>
                        <span>Output</span>
                    </div>

                    <span class="console-status">
                        Ready
                    </span>

                </div>

                <div class="console-body">
                    <pre id="consoleOutput">Ready</pre>
                </div>

            </div>

        </div>


        <!-- AI ANALYSIS -->
        <div class="ai-analysis-panel">
    <div class="ai-card">

        <!-- AI HEADER -->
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

        <!-- AI CONTENT -->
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


    <!-- DETAILED ANALYSIS MODAL -->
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
                >
                    <i class="fas fa-xmark"></i>
                </button>

            </div>

            <div
                id="analysisModalContent"
                class="analysis-modal-content"
            ></div>

        </div>

    </div>

</div>

<script src="{{ asset('js/editor.js') }}"></script>

@endsection
@extends('layouts.app')

@section('content')

<div id="debuggingModule" class="module-content">


    <!-- ================================================= -->
    <!-- HEADER -->
    <!-- ================================================= -->

    <div class="header">

        <div>

            <h1 class="page-title">
                AI Debugging Assistant
            </h1>

            <p class="page-subtitle">
                Detect and fix PHP errors automatically
            </p>

        </div>


        <button
            class="mobile-toggle"
            type="button"
        >

            <i class="fas fa-bars"></i>

        </button>

    </div>


    <!-- ================================================= -->
    <!-- DEBUG PANEL -->
    <!-- ================================================= -->

    <div class="debug-panel">


        <h3>

            <i class="fas fa-bug"></i>

            Debug Code

        </h3>


        <p>
            Paste your PHP code and get AI-powered
            error detection and fixes.
        </p>


        <!-- ================================================= -->
        <!-- INPUT AREA -->
        <!-- ================================================= -->

        <div class="debug-input-area">

    <div class="code-editor-wrapper">

        <!-- LINE NUMBERS -->
        <div
            class="code-line-numbers"
            id="codeLineNumbers"
        >
            <div>1</div>
        </div>

        <!-- ERROR MARKERS -->
        <div
            class="code-error-markers"
            id="codeErrorMarkers"
        >
        </div>

        <!-- CODE AREA -->
        <textarea
            id="codeToDebug"
            spellcheck="false"
            placeholder="Paste your PHP code here..."
        ></textarea>

    </div>

    <button
        type="button"
        class="btn-primary"
        id="debugCodeBtn"
        style="margin-top:15px;"
    >
        <i class="fas fa-magic"></i>
        Debug Code
    </button>

</div>


        <!-- ================================================= -->
        <!-- OUTPUT -->
        <!-- ================================================= -->

        <div
            id="debugResult"
            class="debug-output"
            style="display:none;"
        ></div>


    </div>


</div>
<script src="{{ asset('js/debugging.js') }}"></script>
@endsection
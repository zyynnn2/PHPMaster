<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
        
    >
    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >


    <title>PHP Master</title>


    <!-- Google Font -->

    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap"
    >


    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >


    <!-- PHP Master CSS -->

    <link
        rel="stylesheet"
        href="{{ asset('css/style.css') }}"
    >

</head>

 @yield('scripts')
<body>


<div class="app-container">


    <!-- ================================================= -->
    <!-- SIDEBAR -->
    <!-- ================================================= -->

    <div class="sidebar" data-bind="nav">


        <!-- LOGO -->

        <div class="logo">

            <i class="fas fa-code"></i>

            <h1>
                PHP Master
            </h1>

        </div>


        <!-- ================================================= -->
        <!-- MAIN -->
        <!-- ================================================= -->

        <div class="nav-section">

            <div class="nav-title">
                Main
            </div>


            <a
                href="/dashboard"
                class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}"
            >

                <i class="fas fa-home"></i>

                <span>
                    Dashboard
                </span>

            </a>


            <a
                href="/editor"
                class="nav-item {{ request()->is('editor') ? 'active' : '' }}"
            >

                <i class="fas fa-code"></i>

                <span>
                    AI Code Editor
                </span>

            </a>


            <a
                href="/chat"
                class="nav-item {{ request()->is('chat') ? 'active' : '' }}"
            >

                <i class="fas fa-robot"></i>

                <span>
                    AI Chat Tutor
                </span>

            </a>

        </div>


        <!-- ================================================= -->
        <!-- LEARNING -->
        <!-- ================================================= -->

        <div class="nav-section">

            <div class="nav-title">
                Learning
            </div>


            <a
                href="/lessons"
                class="nav-item {{ request()->is('lessons') ? 'active' : '' }}"
            >

                <i class="fas fa-graduation-cap"></i>

                <span>
                    Learning Lessons
                </span>

            </a>


            <a
                href="/exercises"
                class="nav-item {{ request()->is('exercises') ? 'active' : '' }}"
            >

                <i class="fas fa-dumbbell"></i>

                <span>
                    Practice Exercises
                </span>

            </a>


            <a
                href="/templates"
                class="nav-item {{ request()->is('templates') ? 'active' : '' }}"
            >

                <i class="fas fa-layer-group"></i>

                <span>
                    Project Templates
                </span>

            </a>

            

        </div>


        <!-- ================================================= -->
        <!-- TOOLS -->
        <!-- ================================================= -->

        <div class="nav-section">

            <div class="nav-title">
                Tools
            </div>


        


            <a
                href="/debugging"
                class="nav-item {{ request()->is('debugging') ? 'active' : '' }}"
            >

                <i class="fas fa-bug"></i>

                <span>
                    AI Debugging
                </span>

            </a>


            <a
                href="/files"
                class="nav-item {{ request()->is('files') ? 'active' : '' }}"
            >

                <i class="fas fa-folder"></i>

                <span>
                    File Management
                </span>

            </a>

        </div>


        <!-- ================================================= -->
        <!-- PROGRESS -->
        <!-- ================================================= -->

        <div class="nav-section">

            <div class="nav-title">
                Progress
            </div>


            <a
                href="/progress"
                class="nav-item {{ request()->is('progress') ? 'active' : '' }}"
            >

                <i class="fas fa-chart-line"></i>

                <span>
                    Progress Tracking
                </span>

            </a>

            <!-- SUBMISSION HISTORY -->

    <a
        href="{{ route('submissions.history') }}"
        class="nav-item {{ request()->is('submissions/history') ? 'active' : '' }}"
    >

        <i class="fas fa-history"></i>

        <span>
            Submission History
        </span>

    </a>



        </div>


        <!-- ================================================= -->
        <!-- USER -->
        <!-- ================================================= -->

        <div class="sidebar-footer">

            <div class="user-profile">


                <!-- AVATAR -->

                <div class="user-avatar">

                    {{ strtoupper(substr(auth()->user()->full_name ?? 'U', 0, 1)) }}

                </div>


                <!-- USER INFO -->

                <div class="user-info">

                    <div class="user-name">

                        {{ auth()->user()->full_name ?? 'Guest' }}

                    </div>


                    <div class="user-status">
                        Online
                    </div>

                </div>


                <!-- LOGOUT -->

                <form method="POST" action="{{ route('logout') }}">
    @csrf

    <button type="submit" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i>
    </button>
</form>


            </div>

        </div>


    </div>


    <!-- ================================================= -->
    <!-- MAIN CONTENT -->
    <!-- ================================================= -->

    <main
        id="appContent"
        class="main-content"
    >

        @yield('content')

    </main>


</div>


<!-- PHP MASTER JAVASCRIPT -->

<script src="{{ asset('js/app.js') }}"></script>


</body>

</html>
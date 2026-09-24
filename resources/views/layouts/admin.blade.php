<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>PHP Master - Admin</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    <div class="admin-badge">
        <i class="fas fa-user-shield"></i>
        <span>Administrator</span>
    </div>

    <div class="sidebar" id="sidebar">

        <div class="logo">
            <i class="fas fa-chalkboard-user"></i>
            <h1>PHP Master</h1>
        </div>

        <div class="nav-section">
 <a href="{{ route('admin.dashboard') }}"
               class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                <i class="fas fa-home"></i>
                <span>Manage Lessons</span>

            </a>
            <div class="nav-title">
                <i class="fas fa-graduation-cap"></i>
                Content Management
            </div>

            <a href="{{ route('admin.lessons') }}"
               class="nav-item {{ request()->routeIs('admin.lessons') ? 'active' : '' }}">

                <i class="fas fa-book-open"></i>
                <span>Manage Lessons</span>

            </a>

            <a href="{{ route('admin.exercises') }}"
               class="nav-item {{ request()->routeIs('admin.exercises') ? 'active' : '' }}">

                <i class="fas fa-code"></i>
                <span>Manage Exercises</span>

            </a>

            <a href="{{ route('admin.template') }}"
               class="nav-item {{ request()->routeIs('admin.template') ? 'active' : '' }}">

                <i class="fas fa-layer-group"></i>
                <span>Manage Template</span>

            </a>

            

        </div>

        <div class="sidebar-footer">

            <div class="admin-info">

                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->full_name, 0, 1)) }}
                </div>

                <div class="admin-details">

                    <div class="admin-name">
                        {{ auth()->user()->full_name }}
                    </div>

                    <div class="admin-role">
                        Administrator
                    </div>

                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>

            </div>

        </div>

    </div>


    <main class="main-content">

        <div class="header">

            <div>

                <h1 class="page-title">
                    @yield('title')
                </h1>

                <p class="page-subtitle">
                    @yield('subtitle')
                </p>

            </div>

            <button class="mobile-toggle" id="mobileToggle">
                <i class="fas fa-bars"></i>
            </button>

        </div>


        @yield('content')

    </main>


    <div id="editModal" class="modal">

        <div class="modal-content">

            <h3 id="modalTitle">
                Edit Item
            </h3>

            <input type="text"
                   id="editTitle"
                   class="form-input"
                   placeholder="Title">

            <textarea id="editDesc"
                      class="form-textarea"
                      placeholder="Description"></textarea>

            <select id="editDifficulty"
                    class="form-select">
            </select>

            <input type="text"
                   id="editDuration"
                   class="form-input"
                   placeholder="Duration"
                   style="display:none;">

            <textarea id="editCode"
                      class="form-textarea"
                      placeholder="Starter Code"
                      style="display:none; min-height:120px;"></textarea>

            <div class="modal-buttons">

                <button class="btn-sm btn-delete"
                        onclick="closeModal()">
                    Cancel
                </button>

                <button class="btn-sm btn-edit"
                        onclick="saveEdit()">
                    Save Changes
                </button>

            </div>

        </div>

    </div>


    <div id="notification" class="notification"></div>


    <script src="{{ asset('js/admin.js') }}"></script>
<script src="{{ asset('js/adminLesson.js') }}"></script>
<script src="{{ asset('js/adminExercises.js') }}"></script>
<script src="{{ asset('js/adminTemplates.js') }}"></script>

    @stack('scripts')

</body>
</html>

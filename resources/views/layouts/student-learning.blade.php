<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'PHP Master Learning')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: 'Inter', sans-serif;
        background: #101522;
        color: #f3f4f6;
    }

    button,
    a {
        font: inherit;
    }

    /* Top navigation */
    .learning-topbar {
        height: 68px;
        padding: 0 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #171c2b;
        border-bottom: 1px solid #2b3245;
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .learning-brand {
        color: #4cc9f0;
        font-size: 19px;
        font-weight: 800;
        text-decoration: none;
    }

    .learning-brand i {
        margin-right: 8px;
    }

    .learning-exit {
        color: #cbd5e1;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: color .2s ease;
    }

    .learning-exit:hover {
        color: #4cc9f0;
    }

    /* Main layout */
    .learning-layout {
        display: grid;
        grid-template-columns: 300px minmax(0, 1fr);
        min-height: calc(100vh - 68px);
    }

    /* Vertical learning path sidebar */
    .learning-sidebar {
        background: #171c2b;
        border-right: 1px solid #2b3245;
        padding: 26px 18px;
        min-width: 0;
    }

    .learning-sidebar h2 {
        color: #f9fafb;
        font-size: 16px;
        margin: 0 0 9px;
    }

    .learning-sidebar-description {
        font-size: 12px;
        color: #9ca3af;
        line-height: 1.7;
        margin-bottom: 25px;
    }

    .learning-path {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .learning-path-item {
        position: relative;
        margin-bottom: 7px;
    }

    /* Vertical connector */
    .learning-path-item:not(:last-child)::after {
        content: "";
        position: absolute;
        left: 24px;
        top: 49px;
        height: calc(100% - 35px);
        border-left: 1px solid #394156;
        pointer-events: none;
    }

    .learning-path-link {
        position: relative;
        z-index: 1;
        width: 100%;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px;
        border: 1px solid transparent;
        border-radius: 10px;
        background: transparent;
        color: #cbd5e1;
        text-align: left;
        text-decoration: none;
        font-size: 12px;
        line-height: 1.5;
        cursor: pointer;
        transition: background .2s ease, border-color .2s ease;
    }

    .learning-path-link:hover:not(:disabled) {
        background: #202638;
    }

    .learning-path-link.active {
        background: rgba(67, 97, 238, .14);
        border-color: rgba(67, 97, 238, .35);
        color: #a5b4fc;
        font-weight: 700;
    }

    .learning-path-link.locked,
    .learning-path-link:disabled {
        color: #6b7280;
        cursor: not-allowed;
        opacity: .8;
    }

    .learning-path-icon {
        flex-shrink: 0;
        display: grid;
        place-items: center;
        width: 26px;
        height: 26px;
        border: 1px solid #394156;
        border-radius: 50%;
        font-size: 11px;
        background: #202638;
        color: #cbd5e1;
    }

    .learning-path-link.active .learning-path-icon {
        background: #4361ee;
        border-color: #4361ee;
        color: #fff;
    }

    .learning-path-link.completed .learning-path-icon {
        color: #6ee7b7;
        border-color: #047857;
        background: rgba(16, 185, 129, .12);
    }

    .learning-path-label {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .learning-path-label strong {
        overflow-wrap: anywhere;
    }

    .learning-path-label small {
        color: #9ca3af;
        font-size: 10px;
        font-weight: 500;
    }

    .learning-path-link.active .learning-path-label small {
        color: #a5b4fc;
    }

    /* Main content area */
    .learning-main {
        min-width: 0;
        padding: 34px;
    }

    .learning-content {
        max-width: 1050px;
        margin: 0 auto;
        background: #171c2b;
        border: 1px solid #2b3245;
        border-radius: 16px;
        padding: 32px;
    }

    .learning-footer {
        max-width: 1050px;
        margin: 20px auto 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    /* Shared buttons */
    .learning-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        border: 1px solid transparent;
        border-radius: 9px;
        padding: 12px 18px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background .2s ease, border-color .2s ease;
    }

    .learning-button-primary {
        background: #4361ee;
        color: #fff;
    }

    .learning-button-primary:hover:not(:disabled) {
        background: #354fd3;
    }

    .learning-button-secondary {
        background: #202638;
        color: #e5e7eb;
        border-color: #394156;
    }

    .learning-button-secondary:hover:not(:disabled) {
        background: #293147;
    }

    .learning-button:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    /* Responsive tablet layout */
    @media (max-width: 900px) {
        .learning-layout {
            grid-template-columns: 1fr;
        }

        .learning-sidebar {
            border-right: 0;
            border-bottom: 1px solid #2b3245;
            padding: 20px;
        }

        .learning-path {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 8px;
        }

        .learning-path-item {
            flex: 0 0 205px;
            margin-bottom: 0;
        }

        .learning-path-item:not(:last-child)::after {
            display: none;
        }

        .learning-main {
            padding: 24px 18px;
        }

        .learning-content {
            padding: 24px;
        }
    }

    /* Responsive mobile layout */
    @media (max-width: 480px) {
        .learning-topbar {
            height: 60px;
            padding: 0 16px;
        }

        .learning-brand {
            font-size: 17px;
        }

        .learning-exit {
            font-size: 12px;
        }

        .learning-layout {
            min-height: calc(100vh - 60px);
        }

        .learning-sidebar {
            padding: 18px 14px;
        }

        .learning-main {
            padding: 18px 12px;
        }

        .learning-content {
            padding: 18px;
            border-radius: 12px;
        }

        .learning-footer {
            align-items: stretch;
        }

        .learning-button {
            padding: 11px 12px;
            font-size: 12px;
        }
    }

    .logo {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #4cc9f0;
}

.logo i {
    font-size: 22px;
}

.logo h1 {
    margin: 0;
    font-size: 19px;
    font-weight: 800;
}
</style>


    @stack('styles')
</head>
<body>
    <header class="learning-topbar">
        <div class="logo">
    <i class="fas fa-code"></i>
    <h1>PHP Master</h1>
</div>

        <a class="learning-exit" href="{{ route('lessons') }}">
            <i class="fa-solid fa-arrow-left"></i>
            Exit Lesson
        </a>
    </header>

    <div class="learning-layout">
        <aside class="learning-sidebar">
            @yield('learning-path')
        </aside>

        <main class="learning-main">
            @yield('learning-content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>PHP Master - Sign In</title>

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    >

    <link
        rel="stylesheet"
        href="{{ asset('css/style.css') }}"
    >

</head>

<body>

<div class="auth-box">

    <div class="auth-header">

        <h1>
            <i class="fas fa-code"></i>
            PHP Master
        </h1>

        <p>
            AI-Powered PHP Learning Platform
        </p>

    </div>
@if (session('success'))
    <div class="auth-success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="auth-error">
        {{ $errors->first() }}
    </div>
@endif

    <form
        id="loginForm"
        class="auth-form"
        method="POST"
        action="/login"
    >

        @csrf


        <div class="form-group">

            <label for="loginEmail">
                <i class="fas fa-envelope"></i>
                Email Address
            </label>

            <input
                type="email"
                id="loginEmail"
                name="email"
                placeholder="Enter your email"
                autocomplete="email"
                required
            >

        </div>


        <div class="form-group">

            <label for="loginPassword">
                <i class="fas fa-lock"></i>
                Password
            </label>

            <input
                type="password"
                id="loginPassword"
                name="password"
                placeholder="Enter your password"
                autocomplete="current-password"
                required
            >

        </div>


        <button
            type="submit"
            class="auth-btn"
        >
            Sign In
        </button>


        <div class="auth-switch">

            Don't have an account?

            <a href="/signup">
                Sign Up
            </a>

        </div>

    </form>

</div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const password = document.getElementById('loginPassword');

    if (!password) return;

    // Create a wrapper around the input
    const wrapper = document.createElement('div');
    wrapper.style.position = 'relative';
    wrapper.style.width = '100%';

    password.parentNode.insertBefore(wrapper, password);
    wrapper.appendChild(password);

    const toggle = document.createElement('button');

    toggle.type = 'button';
    toggle.className = 'password-toggle';
    toggle.innerHTML = '<i class="fas fa-eye"></i>';
    toggle.setAttribute('aria-label', 'Show password');

    wrapper.appendChild(toggle);

    toggle.addEventListener('click', function () {
        if (password.type === 'password') {
            password.type = 'text';
            toggle.innerHTML = '<i class="fas fa-eye-slash"></i>';
            toggle.setAttribute('aria-label', 'Hide password');
        } else {
            password.type = 'password';
            toggle.innerHTML = '<i class="fas fa-eye"></i>';
            toggle.setAttribute('aria-label', 'Show password');
        }
    });

});
</script>
</body>

</html>
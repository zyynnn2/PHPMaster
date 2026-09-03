<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>PHP Master - Sign Up</title>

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
@if ($errors->any())
    <div class="auth-error">
        {{ $errors->first() }}
    </div>
@endif

    <form
        id="signupForm"
        class="auth-form"
        method="POST"
        action="/register"
    >

        @csrf


        <div class="form-group">

            <label for="signupName">

                <i class="fas fa-user"></i>
                Full Name

            </label>

            <input
                type="text"
                id="signupName"
                name="full_name"
                placeholder="Enter your full name"
                autocomplete="name"
                required
            >

        </div>


        <div class="form-group">

            <label for="signupEmail">

                <i class="fas fa-envelope"></i>
                Email Address

            </label>

            <input
                type="email"
                id="signupEmail"
                name="email"
                placeholder="Enter your email"
                autocomplete="email"
                required
            >

        </div>


        <div class="form-group">

            <label for="signupPassword">

                <i class="fas fa-lock"></i>
                Password

            </label>

            <input
                type="password"
                id="signupPassword"
                name="password"
                placeholder="Create a password"
                autocomplete="new-password"
                required
            >

        </div>


        <div class="form-group">

            <label for="confirmPassword">

                <i class="fas fa-lock"></i>
                Confirm Password

            </label>

            <input
                type="password"
                id="confirmPassword"
                name="password_confirmation"
                placeholder="Confirm your password"
                autocomplete="new-password"
                required
            >

        </div>


        <button
            type="submit"
            class="auth-btn"
        >
            Create Account
        </button>


        <div class="auth-switch">

            Already have an account?

            <a href="/login">
                Sign In
            </a>

        </div>

    </form>

</div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const passwords = [
        document.getElementById('signupPassword'),
        document.getElementById('confirmPassword')
    ];

    passwords.forEach(function (password) {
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

});
</script>
</body>

</html>
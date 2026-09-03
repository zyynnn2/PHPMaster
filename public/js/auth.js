function bindAuth() {

    const loginForm = document.getElementById("loginForm");
    const signupForm = document.getElementById("signupForm");

    // =====================================================
    // LOGIN
    // =====================================================

    if (loginForm && !loginForm.dataset.bound) {

        loginForm.dataset.bound = "true";

        loginForm.addEventListener("submit", async (e) => {

            e.preventDefault();

            const email =
                document.getElementById("loginEmail")?.value.trim();

            const password =
                document.getElementById("loginPassword")?.value;

            if (!email || !password) {
                alert("Please enter your email and password.");
                return;
            }

            try {

                const csrfToken =
                    document.querySelector('input[name="_token"]')?.value;

                const formData = new FormData();

                formData.append("email", email);
                formData.append("password", password);

                if (csrfToken) {
                    formData.append("_token", csrfToken);
                }

                const res = await fetch("/login", {
                    method: "POST",
                    headers: {
                        "Accept": "application/json"
                    },
                    credentials: "same-origin",
                    body: formData
                });

                const data = await res.json();

                console.log("Login response:", data);

                if (data.success) {

                    // Store user information for the SPA
                    sessionStorage.setItem(
                        "phpMasterUser",
                        JSON.stringify(data.user)
                    );

                    // Show application
                    window.showApp();

                    // Load dashboard
                    window.loadPage("dashboard");

                    // Update user information in UI
                    window.setUserUI(data.user);

                } else {

                    alert(
                        data.message ||
                        "Invalid email or password."
                    );
                }

            } catch (error) {

                console.error("Login error:", error);

                alert(
                    "Unable to connect to the server. Please try again."
                );
            }

        });
    }


    // =====================================================
    // SIGNUP
    // =====================================================

    if (signupForm && !signupForm.dataset.bound) {

        signupForm.dataset.bound = "true";

        signupForm.addEventListener("submit", async (e) => {

            e.preventDefault();

            const name =
                document.getElementById("signupName")?.value.trim();

            const email =
                document.getElementById("signupEmail")?.value.trim();

            const password =
                document.getElementById("signupPassword")?.value;

            const confirm =
                document.getElementById("confirmPassword")?.value;


            if (!name || !email || !password || !confirm) {

                alert("Please fill in all fields.");

                return;
            }


            if (password !== confirm) {

                alert("Passwords do not match.");

                return;
            }


            try {

                const csrfToken =
                    document.querySelector('input[name="_token"]')?.value;

                const formData = new FormData();

                formData.append("full_name", name);
                formData.append("email", email);
                formData.append("password", password);
                formData.append("password_confirmation", confirm);

                if (csrfToken) {
                    formData.append("_token", csrfToken);
                }


                const res = await fetch("/register", {

                    method: "POST",

                    headers: {
                        "Accept": "application/json"
                    },

                    credentials: "same-origin",

                    body: formData

                });


                const data = await res.json();

                console.log("Signup response:", data);


                if (data.success) {

                    alert("Account created successfully!");

                    // Return to login
                    window.loadAuth("login");

                } else {

                    // Laravel validation errors
                    if (data.errors) {

                        const firstError =
                            Object.values(data.errors)[0]?.[0];

                        alert(
                            firstError ||
                            "Please check your information."
                        );

                    } else {

                        alert(
                            data.message ||
                            "Unable to create account."
                        );
                    }
                }

            } catch (error) {

                console.error("Signup error:", error);

                alert(
                    "Unable to connect to the server. Please try again."
                );
            }

        });
    }


    // =====================================================
    // SIGN UP SWITCH
    // =====================================================

    const showSignup =
        document.getElementById("showSignup");

    if (showSignup && !showSignup.dataset.bound) {

        showSignup.dataset.bound = "true";

        showSignup.onclick = (e) => {

            e.preventDefault();

            window.loadAuth("signup");

        };
    }

        // =====================================================
    // PASSWORD SHOW / HIDE
    // =====================================================

    const passwordFields = [
        document.getElementById("loginPassword"),
        document.getElementById("signupPassword"),
        document.getElementById("confirmPassword")
    ];

    passwordFields.forEach(password => {
        if (!password || password.dataset.toggleBound) return;

        password.dataset.toggleBound = "true";

        const wrapper = password.parentElement;

        if (!wrapper) return;

        wrapper.style.position = "relative";

        const toggle = document.createElement("button");

        toggle.type = "button";
        toggle.className = "password-toggle";
        toggle.innerHTML = '<i class="fas fa-eye"></i>';
        toggle.setAttribute("aria-label", "Show password");

        wrapper.appendChild(toggle);

        toggle.addEventListener("click", () => {
            const isPassword = password.type === "password";

            password.type = isPassword ? "text" : "password";

            toggle.innerHTML = isPassword
                ? '<i class="fas fa-eye-slash"></i>'
                : '<i class="fas fa-eye"></i>';

            toggle.setAttribute(
                "aria-label",
                isPassword ? "Hide password" : "Show password"
            );
        });
    });


    // =====================================================
    // LOGIN SWITCH
    // =====================================================

    const showLogin =
        document.getElementById("showLogin");

    if (showLogin && !showLogin.dataset.bound) {

        showLogin.dataset.bound = "true";

        showLogin.onclick = (e) => {

            e.preventDefault();

            window.loadAuth("login");

        };
    }

}


// =====================================================
// MAKE AVAILABLE TO OTHER SPA FILES
// =====================================================

window.bindAuth = bindAuth;
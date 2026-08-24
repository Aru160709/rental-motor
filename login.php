<?php

$pageTitle = "Sign In";

include "includes/header.php";

?>

<section class="auth-page">

    <div class="auth-card">

        <div class="auth-mark">
            <span class="brand-mark">M</span>
        </div>

        <h1>
            Welcome Back
        </h1>

        <p>
            Sign in to manage your rentals and profile.
        </p>


        <form onsubmit="return fakeLogin(event)">

            <label class="field">
                Email Address

                <input
                    type="email"
                    placeholder="name@example.com"
                    required
                >
            </label>

            <label class="field">
                Password

                <input
                    type="password"
                    placeholder="********"
                    required
                >
            </label>

            <div class="field-row">

                <label class="checkbox">
                    <input type="checkbox">
                    Remember Me
                </label>

                <a href="#" class="link-muted">
                    Forgot Password?
                </a>

            </div>

            <button
                type="submit"
                class="btn btn-primary full"
            >
                Sign In
            </button>

        </form>


        <div class="divider">
            <span>OR CONTINUE WITH</span>
        </div>


        <div class="social-row">

            <button
                type="button"
                class="btn btn-outline half"
                onclick="fakeLogin(event)"
            >
                G&nbsp; Google
            </button>

            <button
                type="button"
                class="btn btn-outline half"
                onclick="fakeLogin(event)"
            >
                &#63743;&nbsp; Apple
            </button>

        </div>


        <p class="auth-footer">
            Don't have an account?
            <a href="#" onclick="return fakeLogin(event)">Register</a>
        </p>

    </div>

</section>


<?php

include "includes/footer.php";

?>

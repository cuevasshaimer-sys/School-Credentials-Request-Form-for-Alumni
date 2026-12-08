
<?php

session_start();


// If already logged in, redirect based on role
if (isset($_SESSION["userid"])) {

    $role = strtolower($_SESSION["role"] ?? "student");

    if ($role === "registrar") {
        header("Location: registrar_dashboard.php");
        exit;
    }

    header("Location: request.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | School Credentials</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="auth-container">

    <div class="auth-card">

        <h2>Welcome Back!</h2>

        <p class="subtitle">Login to your account</p>

        <div id="message"></div>

        <form id="loginForm">

            <div class="mb-3">

                <label>Email Address</label>

                <input
                    type="email"
                    name="emailaddress"
                    class="form-control"
                    placeholder="Enter your email address"
                    required
                >

            </div>

            <div class="mb-3">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    required
                >

            </div>

            <button
                type="submit"
                class="btn btn-primary w-100"
                id="loginButton"
            >
                Login
            </button>

        </form>

        <p class="text-center mt-3">

            Don't have an account?

            <a href="register.php">Create an account</a>

        </p>

    </div>

</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="assets/js/script.js"></script>

</body>

</html>

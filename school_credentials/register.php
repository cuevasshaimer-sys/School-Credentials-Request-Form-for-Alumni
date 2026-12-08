
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | School Credentials</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">

        <h2>Create Account</h2>
        <p class="subtitle">School Credentials Request System</p>

        <div id="message"></div>

        <form id="registerForm" novalidate>

            <div class="mb-3">
                <label for="idno">ID Number</label>
                <input type="text" id="idno" name="idno" class="form-control" required>
                <div class="invalid-feedback" data-error-for="idno"></div>
            </div>

            <div class="mb-3">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" class="form-control" required>
                <div class="invalid-feedback" data-error-for="fullname"></div>
            </div>

            <div class="mb-3">
                <label for="bdate">Birth Date</label>
                <input type="date" id="bdate" name="bdate" class="form-control" required>
                <div class="invalid-feedback" data-error-for="bdate"></div>
            </div>

            <div class="mb-3">
                <label for="yeargraduated">Year Graduated</label>
                <input type="text" name="yeargraduated"
                       id="yeargraduated"
                       class="form-control"
                       maxlength="4"
                       pattern="[0-9]{4}"
                       title="Enter exactly 4 digits"
                       required>
                <div class="invalid-feedback" data-error-for="yeargraduated"></div>
            </div>

            <div class="mb-3">
                <label for="programcode">Program</label>
                <input type="text" id="programcode" name="programcode" class="form-control" required>
                <div class="invalid-feedback" data-error-for="programcode"></div>
            </div>

            <div class="mb-3">
                <label for="emailaddress">Email Address</label>
                <input type="email" id="emailaddress" name="emailaddress" class="form-control" required>
                <div class="invalid-feedback" data-error-for="emailaddress"></div>
            </div>

            <div class="mb-3">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       class="form-control" minlength="8" required>
                <div class="invalid-feedback" data-error-for="password"></div>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Register
            </button>

        </form>

        <p class="text-center mt-3">
            Already have an account?
            <a href="index.php">Login here</a>
        </p>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/js/script.js"></script>

</body>
</html>

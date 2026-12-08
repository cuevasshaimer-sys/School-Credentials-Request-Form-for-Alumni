
<?php

session_start();

if (!isset($_SESSION["userid"])) {
    header("Location: index.php");
    exit;
}

require_once "config/database.php";

$userid = $_SESSION["userid"];

$stmt = $conn->prepare(
    "SELECT fullname, idno, yeargraduated, programcode
     FROM userinfo
     WHERE userid = ?"
);

$stmt->bind_param("i", $userid);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    session_destroy();
    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | School Credentials</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="container py-5">

    <div class="dashboard-card">

        <h2>
            Welcome, <?= htmlspecialchars($user["fullname"]) ?>!
        </h2>

        <p>You have successfully logged in.</p>

        <hr>

        <p>
            <strong>ID Number:</strong>
            <?= htmlspecialchars($user["idno"]) ?>
        </p>

        <p>
            <strong>Year Graduated:</strong>
            <?= htmlspecialchars($user["yeargraduated"]) ?>
        </p>

        <p>
            <strong>Program:</strong>
            <?= htmlspecialchars($user["programcode"]) ?>
        </p>

        <hr>

        <h5 class="mb-3">School Credentials Services</h5>

        <div class="d-grid gap-2">

            <a href="request.php" class="btn btn-primary">
                Request School Credentials
            </a>

            <a href="request_status.php" class="btn btn-outline-primary">
                Track My Request
            </a>

        </div>

        <hr>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>

    </div>

</div>

</body>
</html>

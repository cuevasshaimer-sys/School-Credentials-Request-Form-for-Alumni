
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

require_once "../config/database.php";

function sendResponse($success, $message, $errors = []) {
    echo json_encode([
        "success" => $success,
        "message" => $message,
        "errors" => $errors
    ]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendResponse(false, "Invalid request method.");
}

$idno = trim($_POST["idno"] ?? "");
$fullname = trim($_POST["fullname"] ?? "");
$bdate = trim($_POST["bdate"] ?? "");
$yeargraduated = trim($_POST["yeargraduated"] ?? "");
$programcode = trim($_POST["programcode"] ?? "");
$emailaddress = trim($_POST["emailaddress"] ?? "");
$password = $_POST["password"] ?? "";

$requiredFields = [
    "idno" => [$idno, "ID Number"],
    "fullname" => [$fullname, "Full Name"],
    "bdate" => [$bdate, "Birth Date"],
    "yeargraduated" => [$yeargraduated, "Year Graduated"],
    "programcode" => [$programcode, "Program"],
    "emailaddress" => [$emailaddress, "Email Address"],
    "password" => [$password, "Password"]
];

$errors = [];

foreach ($requiredFields as $field => $data) {
    if ($data[0] === "") {
        $errors[$field] = $data[1] . " is required.";
    }
}

if ($errors) {
    sendResponse(false, "Please correct the highlighted fields.", $errors);
}

if (!filter_var($emailaddress, FILTER_VALIDATE_EMAIL)) {
    $errors["emailaddress"] = "Enter a valid email address.";
}

if (!preg_match("/^[0-9]{4}$/", $yeargraduated)) {
    $errors["yeargraduated"] = "Year graduated must be exactly 4 digits.";
}

$date = DateTime::createFromFormat("!Y-m-d", $bdate);

if (!$date || $date->format("Y-m-d") !== $bdate) {
    $errors["bdate"] = "Enter a valid birth date.";
}

if (strlen($password) < 8) {
    $errors["password"] = "Password must be at least 8 characters.";
}

if ($errors) {
    sendResponse(false, "Please correct the highlighted fields.", $errors);
}

// Check duplicate email
$stmt = $conn->prepare(
    "SELECT userid FROM `user` WHERE emailaddress = ?"
);
$stmt->bind_param("s", $emailaddress);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    $errors["emailaddress"] = "Email already registered.";
}

// Check duplicate ID
$stmt = $conn->prepare(
    "SELECT userid FROM userinfo WHERE idno = ?"
);
$stmt->bind_param("s", $idno);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    $errors["idno"] = "ID number already registered.";
}

if ($errors) {
    sendResponse(false, "Please correct the highlighted fields.", $errors);
}

$conn->begin_transaction();

try {

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO `user` (emailaddress, password, status)
         VALUES (?, ?, 1)"
    );

    $stmt->bind_param("ss", $emailaddress, $hashedPassword);
    $stmt->execute();

    $userid = $conn->insert_id;

    $stmt = $conn->prepare(
        "INSERT INTO userinfo
        (userid, idno, fullname, bdate, yeargraduated, programcode)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "isssss",
        $userid,
        $idno,
        $fullname,
        $bdate,
        $yeargraduated,
        $programcode
    );

    $stmt->execute();

    $conn->commit();

    sendResponse(true, "Registration successful! You can now log in.");

} catch (Throwable $e) {

    $conn->rollback();

    error_log($e->getMessage());

    sendResponse(false, "Registration failed. Please check your database structure.");

}

?>

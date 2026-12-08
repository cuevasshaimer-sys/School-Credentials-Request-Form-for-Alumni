
<?php

session_start();

header("Content-Type: application/json");

require_once "../config/database.php";


function sendResponse($success, $message, $redirect = null, $role = null) {
    echo json_encode([
        "success" => $success,
        "message" => $message,
        "redirect" => $redirect,
        "role" => $role
    ]);
    exit;
}


// Check request method
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendResponse(false, "Invalid request method.");
}


// Get login information
$emailaddress = trim($_POST["emailaddress"] ?? "");
$password = $_POST["password"] ?? "";

if ($emailaddress === "" || $password === "") {
    sendResponse(false, "Please enter your email and password.");
}


// Get user account including role
$stmt = $conn->prepare(
    "SELECT userid, password, status, role
     FROM `user`
     WHERE emailaddress = ?
     LIMIT 1"
);

$stmt->bind_param("s", $emailaddress);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    sendResponse(false, "Invalid email or password.");
}

$user = $result->fetch_assoc();


// Check account status and password
if (
    (int) $user["status"] !== 1 ||
    !password_verify($password, $user["password"])
) {
    sendResponse(false, "Invalid email or password.");
}


// Check user role
$role = strtolower(trim($user["role"]));

if (!in_array($role, ["student", "registrar"], true)) {
    sendResponse(false, "Invalid account role. Please contact the administrator.");
}


// Create secure session
session_regenerate_id(true);

$_SESSION["userid"] = (int) $user["userid"];
$_SESSION["role"] = $role;


// Send students to the request form and registrars to request management
if ($role === "registrar") {

    $redirect = "registrar_dashboard.php";

} else {

    $redirect = "request.php";

}


// Return successful login response
sendResponse(
    true,
    "Login successful!",
    $redirect,
    $role
);

?>

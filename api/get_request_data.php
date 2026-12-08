
<?php
session_start();
header("Content-Type: application/json");

require_once "../config/database.php";
require_once __DIR__ . "/RequestDataFacade.php";

function response($success, $message, $data = []) {
    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ]);
    exit;
}

// Get the logged-in user ID from the session
$userid = $_SESSION["userid"] ?? $_SESSION["user_id"] ?? null;

if (!$userid) {
    response(false, "Please log in first.");
}

try {
    $requestDataFacade = new RequestDataFacade($conn);
    $data = $requestDataFacade->getForUser($userid);

    if (!$data["user"]) {
        response(false, "User information not found.");
    }

    response(true, "Request information loaded.", $data);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    response(false, "Unable to load request information.");
}
?>

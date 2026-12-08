
<?php

session_start();

header("Content-Type: application/json");

require_once "../config/database.php";


function sendResponse($success, $message, $request = null) {

    echo json_encode([
        "success" => $success,
        "message" => $message,
        "request" => $request
    ]);

    exit;
}


// ======================================
// CHECK STUDENT LOGIN
// ======================================

$userid = $_SESSION["userid"] ?? null;
$role = strtolower($_SESSION["role"] ?? "");

if (!$userid) {

    http_response_code(401);

    sendResponse(
        false,
        "Please log in first."
    );

}

if ($role !== "student") {

    http_response_code(403);

    sendResponse(
        false,
        "This page is only available to Student accounts."
    );

}


// ======================================
// GET STUDENT REQUEST
// ======================================

try {

    $stmt = $conn->prepare(
        "SELECT
            requestedid,
            status,
            daterequested,
            scheduleddate,
            remarks,
            claimeddate
         FROM credentials_request
         WHERE userid = ?
         ORDER BY requestedid DESC
         LIMIT 1"
    );

    if (!$stmt) {
        throw new Exception($conn->error);
    }

    $stmt->bind_param("i", $userid);

    $stmt->execute();

    $request = $stmt->get_result()->fetch_assoc();


    // Return the student's request
    sendResponse(
        true,
        "Request status retrieved successfully.",
        $request
    );


} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    sendResponse(
        false,
        "Unable to retrieve request status."
    );

}

?>


<?php

session_start();

header("Content-Type: application/json");

date_default_timezone_set("Asia/Manila");

require_once "../config/database.php";
require_once __DIR__ . "/../config/RequestStatusWorkflow.php";

function sendResponse($success, $message, $data = null) {
    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ]);
    exit;
}

// Check Registrar authentication
if (
    !isset($_SESSION["userid"]) ||
    strtolower($_SESSION["role"] ?? "") !== "registrar"
) {
    http_response_code(403);
    sendResponse(false, "Unauthorized access. Registrar account required.");
}

// Check request method
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    sendResponse(false, "Invalid request method.");
}

// Get submitted information
$requestid = filter_input(INPUT_POST, "requestedid", FILTER_VALIDATE_INT);
$newStatus = strtolower(trim($_POST["status"] ?? ""));
$scheduledInput = trim($_POST["scheduleddate"] ?? "");
$remarks = trim($_POST["remarks"] ?? "");

if (!$requestid || $requestid < 1) {
    sendResponse(false, "Invalid request ID.");
}

$allowedStatuses = [
    "pending",
    "processing",
    "scheduled",
    "claimed"
];

if (!in_array($newStatus, $allowedStatuses, true)) {
    sendResponse(false, "Invalid request status.");
}

// Validate scheduled date and time
$scheduledDate = null;

if ($newStatus === "scheduled") {

    if ($scheduledInput === "") {
        sendResponse(false, "Please provide the scheduled date and time.");
    }

    $date = DateTime::createFromFormat(
        "!Y-m-d\TH:i",
        $scheduledInput
    );

    $dateErrors = DateTime::getLastErrors();

    if (
        !$date ||
        (
            $dateErrors &&
            (
                $dateErrors["warning_count"] > 0 ||
                $dateErrors["error_count"] > 0
            )
        ) ||
        $date->format("Y-m-d\TH:i") !== $scheduledInput
    ) {
        sendResponse(false, "Invalid scheduled date and time.");
    }

    $scheduledDate = $date->format("Y-m-d H:i:s");
}

try {

    $conn->begin_transaction();

    // Get current status and lock the request
    $stmt = $conn->prepare(
        "SELECT requestedid, status
         FROM credentials_request
         WHERE requestedid = ?
         FOR UPDATE"
    );

    $stmt->bind_param("i", $requestid);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows !== 1) {
        $conn->rollback();
        sendResponse(false, "Request not found.");
    }

    $request = $result->fetch_assoc();
    $currentStatus = strtolower($request["status"]);

    $workflow = new RequestStatusWorkflow();

    if (!$workflow->canTransition($currentStatus, $newStatus)) {
        $conn->rollback();

        sendResponse(
            false,
            "This status change is not allowed. Current status: " .
            ucfirst($currentStatus)
        );
    }

    // Update to Scheduled
    if ($newStatus === "scheduled") {

        $stmt = $conn->prepare(
            "UPDATE credentials_request
             SET status = 'scheduled',
                 scheduleddate = ?,
                 claimeddate = NULL,
                 remarks = ?
             WHERE requestedid = ?"
        );

        $stmt->bind_param(
            "ssi",
            $scheduledDate,
            $remarks,
            $requestid
        );
    }

    // Update to Claimed
    elseif ($newStatus === "claimed") {

        $stmt = $conn->prepare(
            "UPDATE credentials_request
             SET status = 'claimed',
                 claimeddate = NOW(),
                 remarks = ?
             WHERE requestedid = ?"
        );

        $stmt->bind_param(
            "si",
            $remarks,
            $requestid
        );
    }

    // Update to Pending or Processing
    else {

        $stmt = $conn->prepare(
            "UPDATE credentials_request
             SET status = ?,
                 scheduleddate = NULL,
                 claimeddate = NULL,
                 remarks = ?
             WHERE requestedid = ?"
        );

        $stmt->bind_param(
            "ssi",
            $newStatus,
            $remarks,
            $requestid
        );
    }

    $stmt->execute();

    $conn->commit();

    sendResponse(
        true,
        "Request status successfully updated to " .
        ucfirst($newStatus) . ".",
        [
            "requestedid" => $requestid,
            "previous_status" => $currentStatus,
            "new_status" => $newStatus,
            "scheduleddate" => $scheduledDate
        ]
    );

} catch (Throwable $e) {

    try {
        $conn->rollback();
    } catch (Throwable $rollbackError) {
        error_log($rollbackError->getMessage());
    }

    error_log($e->getMessage());

    http_response_code(500);

    sendResponse(
        false,
        "Unable to update request status. Please check the database and try again."
    );
}

?>

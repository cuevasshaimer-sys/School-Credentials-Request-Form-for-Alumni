
<?php

session_start();
header("Content-Type: application/json");

require_once "../config/database.php";

if (
    !isset($_SESSION["userid"]) ||
    strtolower($_SESSION["role"] ?? "") !== "registrar"
) {
    http_response_code(403);

    echo json_encode([
        "success" => false,
        "message" => "Unauthorized access. Registrar account required."
    ]);
    exit;
}

$status = strtolower(trim($_GET["status"] ?? "pending"));

$allowedStatuses = [
    "pending",
    "processing",
    "scheduled",
    "claimed"
];

if (!in_array($status, $allowedStatuses, true)) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request status."
    ]);
    exit;
}

try {

    $stmt = $conn->prepare(
        "SELECT
            requestedid,
            userid,
            idno,
            fullname,
            mobileno,
            messengername,
            yeargraduated,
            programcode,
            comments,
            status,
            daterequested,
            scheduleddate,
            claimeddate,
            remarks
         FROM credentials_request
         WHERE status = ?
         ORDER BY daterequested DESC"
    );

    if (!$stmt) {
        throw new Exception($conn->error);
    }

    $stmt->bind_param("s", $status);
    $stmt->execute();

    $result = $stmt->get_result();

    $requests = [];

    while ($row = $result->fetch_assoc()) {
        $requests[] = $row;
    }

    echo json_encode([
        "success" => true,
        "status" => $status,
        "total" => count($requests),
        "requests" => $requests
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to load registrar requests."
    ]);
}

?>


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

$requestid = filter_input(
    INPUT_GET,
    "requestedid",
    FILTER_VALIDATE_INT
);

if (!$requestid || $requestid < 1) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request ID."
    ]);
    exit;
}

try {

    // Get main request information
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
            remarks,
            claimeddate,
            claimedacknowledge
         FROM credentials_request
         WHERE requestedid = ?
         LIMIT 1"
    );

    $stmt->bind_param("i", $requestid);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows !== 1) {

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Request not found."
        ]);
        exit;
    }

    $request = $result->fetch_assoc();


    // Get request purposes, documents and fees
    $stmt = $conn->prepare(
        "SELECT
            rp.requestpurposeid,
            rp.typeid,
            rt.typename,
            rd.requestdocumentid,
            rd.docid,
            cd.document,
            rd.fee

         FROM credentials_request_purpose rp

         LEFT JOIN credentials_request_type rt
            ON rp.typeid = rt.typeid

         LEFT JOIN credentials_request_document rd
            ON rp.requestpurposeid = rd.requestpurposeid

         LEFT JOIN credentials_doc cd
            ON rd.docid = cd.docid

         WHERE rp.requestidid = ?

         ORDER BY
            rp.requestpurposeid ASC,
            rd.requestdocumentid ASC"
    );

    $stmt->bind_param("i", $requestid);
    $stmt->execute();

    $result = $stmt->get_result();

    $purposes = [];
    $grandTotal = 0;

    while ($row = $result->fetch_assoc()) {

        $purposeId = $row["requestpurposeid"];

        if (!isset($purposes[$purposeId])) {

            $purposes[$purposeId] = [
                "requestpurposeid" => $purposeId,
                "typeid" => $row["typeid"],
                "typename" => $row["typename"],
                "documents" => []
            ];
        }

        if ($row["docid"] !== null) {

            $fee = (float) $row["fee"];

            $purposes[$purposeId]["documents"][] = [
                "requestdocumentid" => $row["requestdocumentid"],
                "docid" => $row["docid"],
                "document" => $row["document"],
                "fee" => $fee
            ];

            $grandTotal += $fee;
        }
    }

    echo json_encode([
        "success" => true,
        "message" => "Request details loaded successfully.",
        "request" => $request,
        "purposes" => array_values($purposes),
        "total_fee" => $grandTotal
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve request details."
    ]);
}

?>

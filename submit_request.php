
<?php

session_start();

header("Content-Type: application/json");

date_default_timezone_set("Asia/Manila");

require_once "../config/database.php";


function response($success, $message) {
    echo json_encode([
        "success" => $success,
        "message" => $message
    ]);
    exit;
}


// ======================================
// CHECK LOGGED-IN USER
// ======================================

$userid = $_SESSION["userid"] ?? $_SESSION["user_id"] ?? null;

if (!$userid) {
    response(false, "Please log in first.");
}


// ======================================
// CHECK REQUEST METHOD
// ======================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    response(false, "Invalid request method.");
}


// ======================================
// GET SUBMITTED INFORMATION
// ======================================

$idno = trim($_POST["idno"] ?? "");
$fullname = trim($_POST["fullname"] ?? "");
$mobileno = trim($_POST["mobileno"] ?? "");
$messengername = trim($_POST["messengername"] ?? "");
$yeargraduated = trim($_POST["yeargraduated"] ?? "");
$programcode = trim($_POST["programcode"] ?? "");
$comments = trim($_POST["comments"] ?? "");
$consent = $_POST["consent"] ?? "";

$purposes = json_decode($_POST["purposes"] ?? "[]", true);

$selectedDocuments = json_decode(
    $_POST["documents"] ?? "{}",
    true
);


// ======================================
// VALIDATE REQUIRED FIELDS
// ======================================

if (
    $idno === "" ||
    $fullname === "" ||
    $mobileno === "" ||
    $messengername === "" ||
    $yeargraduated === "" ||
    $programcode === ""
) {
    response(false, "Please complete all required fields.");
}


// ======================================
// VALIDATE ID NUMBER
// Example: 2024-2275 = 9 characters
// ======================================

if (!preg_match("/^.{9}$/uD", $idno)) {
    response(
        false,
        "ID Number must contain exactly 9 characters."
    );
}


// ======================================
// VALIDATE MOBILE NUMBER
// ======================================

if (!preg_match("/^[0-9]{11}$/", $mobileno)) {
    response(
        false,
        "Mobile Number must contain exactly 11 digits."
    );
}


// ======================================
// VALIDATE YEAR GRADUATED
// ======================================

if (!preg_match("/^[0-9]{4}$/", $yeargraduated)) {
    response(
        false,
        "Year Graduated must contain 4 digits."
    );
}


// ======================================
// VALIDATE DATA PROTECTION CONSENT
// ======================================

if ($consent !== "yes") {
    response(
        false,
        "Please agree to the Data Protection Clause."
    );
}


// ======================================
// VALIDATE SELECTED PURPOSES
// ======================================

if (!is_array($purposes) || count($purposes) === 0) {
    response(
        false,
        "Please select at least one purpose."
    );
}


// ======================================
// VALIDATE SELECTED DOCUMENTS
// ======================================

if (!is_array($selectedDocuments)) {
    response(
        false,
        "Invalid document selections."
    );
}


// ======================================
// CHECK OFFICE SCHEDULE
// Monday to Thursday
// 8:00 AM to 5:00 PM
// ======================================

$day = (int) date("N");
$hour = (int) date("G");


if ($day < 1 || $day > 4 || $hour < 8 || $hour >= 17) {

    response(
        false,
        "The Registrar's Office is closed. Requests are accepted Monday to Thursday, 8:00 AM to 5:00 PM."
    );

}


// ======================================
// CHECK ACTIVE REQUEST
// Student can request again only
// after previous request is claimed.
// ======================================

$stmt = $conn->prepare(
    "SELECT requestedid
     FROM credentials_request
     WHERE userid = ?
       AND status <> 'claimed'
     LIMIT 1"
);

$stmt->bind_param("i", $userid);

$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {

    response(
        false,
        "You still have an active request. You can request again after your previous request is claimed."
    );

}


// ======================================
// SAVE REQUEST TO DATABASE
// ======================================

try {

    $conn->begin_transaction();


    // ==================================
    // SAVE MAIN REQUEST
    // ==================================

    $stmt = $conn->prepare(
        "INSERT INTO credentials_request
        (
            userid,
            idno,
            fullname,
            mobileno,
            messengername,
            yeargraduated,
            programcode,
            comments,
            status
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')"
    );

    $stmt->bind_param(
        "isssssss",
        $userid,
        $idno,
        $fullname,
        $mobileno,
        $messengername,
        $yeargraduated,
        $programcode,
        $comments
    );

    $stmt->execute();

    $requestid = $conn->insert_id;


    // ==================================
    // PREPARE PURPOSE INSERT
    // ==================================

    $purposeStmt = $conn->prepare(
        "INSERT INTO credentials_request_purpose
        (requestidid, typeid)
        VALUES (?, ?)"
    );


    // ==================================
    // PREPARE DOCUMENT INSERT
    // ==================================

    $documentStmt = $conn->prepare(
        "INSERT INTO credentials_request_document
        (requestpurposeid, docid, fee)
        SELECT ?, docid, fee
        FROM credentials_doc
        WHERE docid = ?"
    );


    // ==================================
    // PROCESS SELECTED PURPOSES
    // ==================================

    foreach ($purposes as $typeid) {

        $typeid = (int) $typeid;


        // Check if purpose exists
        $checkPurpose = $conn->prepare(
            "SELECT typeid
             FROM credentials_request_type
             WHERE typeid = ?"
        );

        $checkPurpose->bind_param("i", $typeid);

        $checkPurpose->execute();


        if ($checkPurpose->get_result()->num_rows === 0) {

            throw new Exception("Invalid request purpose.");

        }


        // Save selected purpose
        $purposeStmt->bind_param(
            "ii",
            $requestid,
            $typeid
        );

        $purposeStmt->execute();

        $requestpurposeid = $conn->insert_id;


        // Get selected documents
        $docs = $selectedDocuments[(string) $typeid] ?? [];


        if (!is_array($docs) || count($docs) === 0) {

            throw new Exception(
                "Please select at least one document for every purpose."
            );

        }


        // ==================================
        // PROCESS SELECTED DOCUMENTS
        // ==================================

        foreach ($docs as $docid) {

            $docid = (int) $docid;


            // Verify document belongs to selected purpose
            $checkDoc = $conn->prepare(
                "SELECT d.docid
                 FROM credentials_request_type_doc r
                 INNER JOIN credentials_doc d
                    ON FIND_IN_SET(d.docid, r.credentials_docs) > 0
                 WHERE r.typeid = ?
                   AND d.docid = ?"
            );

            $checkDoc->bind_param(
                "ii",
                $typeid,
                $docid
            );

            $checkDoc->execute();


            if ($checkDoc->get_result()->num_rows === 0) {

                throw new Exception(
                    "Invalid document selection."
                );

            }


            // Save document and corresponding fee
            $documentStmt->bind_param(
                "ii",
                $requestpurposeid,
                $docid
            );

            $documentStmt->execute();


            if ($documentStmt->affected_rows !== 1) {

                throw new Exception(
                    "Unable to save selected document."
                );

            }

        }

    }


    // ==================================
    // COMMIT DATABASE TRANSACTION
    // ==================================

    $conn->commit();


    response(
        true,
        "Your credentials request was submitted successfully. Status: Pending."
    );


} catch (Throwable $e) {

    $conn->rollback();

    error_log($e->getMessage());

    response(
        false,
        "Request submission failed. Please check your information and database structure."
    );

}

?>

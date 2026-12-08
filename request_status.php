
<?php
session_start();

$userid = $_SESSION["userid"] ?? $_SESSION["user_id"] ?? null;

if (!$userid) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Status</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .status-card {
            max-width: 750px;
            margin: 60px auto;
            padding: 30px;
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
        }

        .status-header {
            margin-bottom: 20px;
        }

        .status-panel {
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .status-panel h5 {
            margin-bottom: 12px;
        }

        .request-details {
            background: #f8f9fa;
            border: 1px solid #e5e5e5;
            padding: 18px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .detail-row {
            margin-bottom: 12px;
        }

        .detail-row:last-child {
            margin-bottom: 0;
        }

        .status-badge {
            font-size: 14px;
            padding: 8px 12px;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="status-card">

        <div class="status-header">
            <h2>My Credentials Request</h2>
            <p class="text-muted">
                Track the progress of your school credentials request.
            </p>
        </div>

        <hr>

        <div id="statusContent">
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="text-muted mt-2">Loading request status...</p>
            </div>
        </div>

        <div class="mt-4">
            <a href="dashboard.php" class="btn btn-secondary">
                Back to Dashboard
            </a>
        </div>

    </div>
</div>

<script>
function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, function(character) {
        const entities = {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        };

        return entities[character];
    });
}

function displayValue(value, fallback) {
    if (value === null || value === undefined || value === "") {
        return fallback;
    }

    return escapeHTML(value);
}

function getStatusPanel(status, request) {

    const scheduledDate = displayValue(
        request.scheduleddate,
        "Not yet scheduled"
    );

    const claimedDate = displayValue(
        request.claimeddate,
        "Not yet claimed"
    );

    const remarks = displayValue(
        request.remarks,
        "No remarks from the Registrar yet."
    );

    switch (status) {

        case "pending":
            return `
                <div class="status-panel bg-warning-subtle border border-warning">
                    <h5>Request Submitted</h5>

                    <p class="mb-2">
                        Your credentials request has been successfully submitted.
                    </p>

                    <p class="mb-0">
                        Please wait while the Registrar reviews your request.
                        You will see an update here once it is processed.
                    </p>
                </div>
            `;

        case "processing":
            return `
                <div class="status-panel bg-info-subtle border border-info">
                    <h5>Request is Being Processed</h5>

                    <p class="mb-2">
                        The Registrar is currently processing your credentials request.
                    </p>

                    <p class="mb-0">
                        Please wait for the next status update or scheduled claiming date.
                    </p>
                </div>
            `;

        case "scheduled":
            return `
                <div class="status-panel bg-primary-subtle border border-primary">
                    <h5>Request Scheduled</h5>

                    <p>
                        Your requested credentials are scheduled for claiming.
                    </p>

                    <div class="alert alert-primary mb-0">
                        <strong>Scheduled Date and Time:</strong><br>
                        ${scheduledDate}
                    </div>

                    <p class="mt-3 mb-0">
                        Please follow the scheduled date and instructions
                        provided by the Registrar's Office.
                    </p>
                </div>
            `;

        case "claimed":
            return `
                <div class="status-panel bg-success-subtle border border-success">
                    <h5>Documents Successfully Claimed</h5>

                    <p>
                        Your credentials request has been marked as claimed.
                    </p>

                    <div class="alert alert-success mb-3">
                        <strong>Claimed Date:</strong><br>
                        ${claimedDate}
                    </div>

                    <p class="mb-0">
                        You may now submit another credentials request if you need
                        additional school documents.
                    </p>

                    <a href="request.php" class="btn btn-success mt-3">
                        Request Again
                    </a>
                </div>
            `;

        default:
            return `
                <div class="status-panel bg-secondary-subtle border border-secondary">
                    <h5>Status Update</h5>
                    <p class="mb-0">
                        Your request has an unrecognized status.
                        Please contact the Registrar's Office.
                    </p>
                </div>
            `;
    }
}

async function loadStatus() {

    const container = document.getElementById("statusContent");

    try {

        const response = await fetch("api/get_request_status.php", {
            method: "GET",
            credentials: "same-origin",
            cache: "no-store"
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            container.innerHTML = `
                <div class="alert alert-danger">
                    ${displayValue(result.message, "Unable to load request status.")}
                </div>
            `;
            return;
        }

        if (!result.request) {
            container.innerHTML = `
                <div class="alert alert-info">
                    You have not submitted a credentials request yet.
                </div>

                <a href="request.php" class="btn btn-primary">
                    Submit a Request
                </a>
            `;
            return;
        }

        const request = result.request;
        const status = String(request.status ?? "").toLowerCase();

        const statusColors = {
            pending: "warning",
            processing: "info",
            scheduled: "primary",
            claimed: "success"
        };

        const color = statusColors[status] || "secondary";

        container.innerHTML = `
            <div>
                <h5>
                    Request ID: ${displayValue(request.requestedid, "N/A")}
                </h5>

                <p class="mb-0">
                    Current Status:
                    <span class="badge bg-${color} status-badge">
                        ${escapeHTML(status.toUpperCase() || "UNKNOWN")}
                    </span>
                </p>
            </div>

            ${getStatusPanel(status, request)}

            <div class="request-details">
                <h5 class="mb-3">Request Details</h5>

                <div class="detail-row">
                    <strong>Date Requested:</strong><br>
                    ${displayValue(request.daterequested, "Not available")}
                </div>

                <div class="detail-row">
                    <strong>Scheduled Date:</strong><br>
                    ${displayValue(request.scheduleddate, "Not yet scheduled")}
                </div>

                <div class="detail-row">
                    <strong>Registrar's Remarks:</strong><br>
                    ${displayValue(request.remarks, "No remarks yet.")}
                </div>

                <div class="detail-row">
                    <strong>Claimed Date:</strong><br>
                    ${displayValue(request.claimeddate, "Not yet claimed")}
                </div>
            </div>
        `;

    } catch (error) {

        container.innerHTML = `
            <div class="alert alert-danger">
                Unable to load request status.
                Please check your connection and try again.
            </div>
        `;

        console.error(error);
    }
}

loadStatus();
</script>

</body>
</html>

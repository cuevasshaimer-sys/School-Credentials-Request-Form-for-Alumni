
<?php

session_start();

// Check login
if (!isset($_SESSION["userid"])) {
    header("Location: index.php");
    exit;
}

// Check Registrar role
if (strtolower($_SESSION["role"] ?? "") !== "registrar") {
    header("Location: dashboard.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrar Dashboard | School Credentials</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
            color: #252525;
        }

        .top-header {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 18px 0;
        }

        .main-container {
            max-width: 1450px;
            margin: auto;
            padding: 30px 22px;
        }

        .page-title {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .page-subtitle {
            color: #777;
            margin: 0;
        }

        .dashboard-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            min-width: 0;
        }

        .status-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 25px 0;
        }

        .status-tab {
            background: white;
            color: #555;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 11px 18px;
            cursor: pointer;
            font-weight: 600;
        }

        .status-tab:hover {
            background: #f8f9fa;
        }

        .status-tab.active {
            background: #212529;
            color: white;
            border-color: #212529;
        }

        .tab-count {
            display: inline-block;
            background: #e9ecef;
            color: #333;
            border-radius: 20px;
            padding: 2px 8px;
            font-size: 12px;
            margin-left: 5px;
        }

        .status-tab.active .tab-count {
            background: white;
            color: #222;
        }

        .workspace {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.25fr);
            gap: 20px;
            align-items: start;
        }

        .request-list {
            max-height: 700px;
            overflow: auto;
        }

        .request-table {
            min-width: 600px;
            font-size: 13px;
        }

        .request-table th {
            background: #f8f9fa;
            white-space: nowrap;
            font-weight: 700;
        }

        .request-table td {
            vertical-align: middle;
        }

        .request-row {
            cursor: pointer;
        }

        .request-row:hover {
            background: #f8f9fa;
        }

        .request-row.active {
            background: #e9ecef;
            font-weight: 600;
        }

        .status-label {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            padding: 5px 9px;
            border-radius: 20px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-processing {
            background: #cfe2ff;
            color: #084298;
        }

        .status-scheduled {
            background: #e2d9f3;
            color: #59359a;
        }

        .status-claimed {
            background: #d1e7dd;
            color: #0f5132;
        }

        .detail-section {
            border-bottom: 1px solid #eee;
            padding: 18px 0;
        }

        .detail-section:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #777;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .detail-value {
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .document-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            border-bottom: 1px solid #eee;
            padding: 10px 0;
        }

        .document-item:last-child {
            border-bottom: none;
        }

        .fee {
            font-weight: 700;
            white-space: nowrap;
        }

        .total-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            font-weight: 700;
            margin-top: 12px;
        }

        .empty-state {
            text-align: center;
            padding: 55px 20px;
            color: #888;
        }

        .action-panel {
            background: #f8f9fa;
            padding: 18px;
            border-radius: 9px;
            margin-top: 15px;
        }

        .hidden {
            display: none !important;
        }

        @media (max-width: 1000px) {
            .workspace {
                grid-template-columns: 1fr;
            }

            .request-list {
                max-height: 400px;
            }
        }

        @media (max-width: 576px) {
            .main-container {
                padding: 18px 12px;
            }

            .status-tab {
                flex: 1;
                padding: 10px;
                font-size: 13px;
            }

            .dashboard-card {
                padding: 16px;
            }
        }
    </style>

</head>

<body>

<header class="top-header">
    <div class="container-fluid px-4 d-flex justify-content-between align-items-center">

        <div>
            <h5 class="mb-0 fw-bold">School Credentials</h5>
            <small class="text-muted">Registrar's Office</small>
        </div>

        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">Registrar</span>

            <a href="logout.php" class="btn btn-outline-danger btn-sm">
                Logout
            </a>
        </div>

    </div>
</header>


<main class="main-container">

    <div class="mb-3">
        <h2 class="page-title">Request Management</h2>

        <p class="page-subtitle">
            Manage and monitor student school credentials requests.
        </p>
    </div>

    <div id="globalMessage"></div>


    <!-- STATUS TABS -->

    <div class="status-tabs">

        <button type="button"
                class="status-tab active"
                data-status="pending">

            Incoming
            <span class="tab-count" id="count-pending">0</span>

        </button>

        <button type="button"
                class="status-tab"
                data-status="processing">

            Processing
            <span class="tab-count" id="count-processing">0</span>

        </button>

        <button type="button"
                class="status-tab"
                data-status="scheduled">

            Scheduled
            <span class="tab-count" id="count-scheduled">0</span>

        </button>

        <button type="button"
                class="status-tab"
                data-status="claimed">

            Claimed
            <span class="tab-count" id="count-claimed">0</span>

        </button>

    </div>


    <!-- TWO COLUMN WORKSPACE -->

    <div class="workspace">

        <!-- REQUEST TABLE -->

        <section class="dashboard-card">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="fw-bold mb-0" id="listTitle">
                    Incoming Requests
                </h5>

                <button type="button"
                        class="btn btn-sm btn-outline-secondary"
                        id="refreshButton">

                    Refresh

                </button>

            </div>

            <div id="requestList" class="request-list">

                <div class="empty-state">
                    Loading requests...
                </div>

            </div>

        </section>


        <!-- REQUEST DETAILS -->

        <section class="dashboard-card">

            <div id="requestDetails">

                <div class="empty-state">

                    <h5>Select a request</h5>

                    <p class="mb-0">
                        Choose a request from the table to view its details.
                    </p>

                </div>

            </div>

        </section>

    </div>

</main>


<script>

// ======================================
// GLOBAL VARIABLES
// ======================================

const requestList = document.getElementById("requestList");
const requestDetails = document.getElementById("requestDetails");
const globalMessage = document.getElementById("globalMessage");

let activeStatus = "pending";
let selectedRequestId = null;

const statusTitles = {
    pending: "Incoming Requests",
    processing: "Processing Requests",
    scheduled: "Scheduled Requests",
    claimed: "Claimed Requests"
};


// ======================================
// ESCAPE HTML
// ======================================

function escapeHTML(value) {

    return String(value ?? "").replace(/[&<>"']/g, function(char) {

        return {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        }[char];

    });

}


// ======================================
// FORMAT CURRENCY
// ======================================

function formatCurrency(amount) {

    return new Intl.NumberFormat("en-PH", {
        style: "currency",
        currency: "PHP"
    }).format(Number(amount || 0));

}


// ======================================
// FORMAT DATE
// ======================================

function displayDate(value) {

    return value ? escapeHTML(value) : "Not available";

}


// ======================================
// SHOW MESSAGE
// ======================================

function showMessage(message, type = "success") {

    globalMessage.innerHTML = `

        <div class="alert alert-${type} alert-dismissible fade show">

            ${escapeHTML(message)}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    `;

}


// ======================================
// API REQUEST HELPER
// ======================================

async function apiRequest(url, options = {}) {

    const response = await fetch(url, {
        credentials: "same-origin",
        ...options
    });

    let result;

    try {
        result = await response.json();
    } catch (error) {
        throw new Error("Invalid server response. Check the PHP API.");
    }

    if (!response.ok || !result.success) {
        throw new Error(
            result.message || "Unable to process request."
        );
    }

    return result;

}


// ======================================
// LOAD TAB COUNTS
// ======================================

async function loadCounts() {

    const statuses = [
        "pending",
        "processing",
        "scheduled",
        "claimed"
    ];

    const results = await Promise.all(
        statuses.map(status =>
            apiRequest(
                `api/registrar_requests.php?status=${status}`
            )
        )
    );

    results.forEach(result => {

        document.getElementById(
            `count-${result.status}`
        ).textContent = result.total;

    });

}


// ======================================
// CLEAR REQUEST DETAILS
// ======================================

function clearDetails() {

    selectedRequestId = null;

    requestDetails.innerHTML = `

        <div class="empty-state">

            <h5>Select a request</h5>

            <p class="mb-0">
                Choose a request from the table to view its details.
            </p>

        </div>

    `;

}


// ======================================
// LOAD REQUEST LIST
// ======================================

async function loadRequests(status, selectFirst = true) {

    activeStatus = status;

    requestList.innerHTML = `
        <div class="empty-state">Loading requests...</div>
    `;

    document.getElementById("listTitle").textContent =
        statusTitles[status];

    try {

        const result = await apiRequest(
            `api/registrar_requests.php?status=${encodeURIComponent(status)}`
        );

        const requests = result.requests || [];

        if (requests.length === 0) {

            requestList.innerHTML = `

                <div class="empty-state">

                    <h6>No ${escapeHTML(status)} requests</h6>

                    <p class="mb-0">
                        There are currently no requests in this tab.
                    </p>

                </div>

            `;

            clearDetails();
            return;

        }

        requestList.innerHTML = `

            <table class="table table-bordered table-hover request-table mb-0">

                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Student Name</th>
                        <th>ID Number</th>
                        <th>Date Requested</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody id="requestTableBody"></tbody>

            </table>

        `;

        const tableBody = document.getElementById("requestTableBody");

        requests.forEach(request => {

            const row = document.createElement("tr");

            row.className = "request-row";
            row.dataset.requestid = request.requestedid;

            row.innerHTML = `

                <td>#${escapeHTML(request.requestedid)}</td>

                <td>${escapeHTML(request.fullname)}</td>

                <td>${escapeHTML(request.idno)}</td>

                <td>${displayDate(request.daterequested)}</td>

                <td>
                    <span class="status-label status-${escapeHTML(request.status)}">
                        ${escapeHTML(request.status)}
                    </span>
                </td>

            `;

            row.addEventListener("click", function() {

                document.querySelectorAll(".request-row").forEach(item => {
                    item.classList.remove("active");
                });

                row.classList.add("active");

                loadRequestDetails(request.requestedid);

            });

            tableBody.appendChild(row);

        });

        if (selectFirst && requests.length > 0) {

            const firstRow = requestList.querySelector(".request-row");

            firstRow.classList.add("active");

            await loadRequestDetails(requests[0].requestedid);

        } else {

            clearDetails();

        }

    } catch (error) {

        requestList.innerHTML = `
            <div class="alert alert-danger">
                ${escapeHTML(error.message)}
            </div>
        `;

        clearDetails();

    }

}


// ======================================
// LOAD REQUEST DETAILS
// ======================================

async function loadRequestDetails(requestid) {

    selectedRequestId = requestid;

    requestDetails.innerHTML = `
        <div class="empty-state">Loading request details...</div>
    `;

    try {

        const result = await apiRequest(
            `api/get_registrar_request.php?requestedid=${encodeURIComponent(requestid)}`
        );

        const request = result.request;

        const purposes = result.purposes || [];

        let purposesHTML = "";

        if (purposes.length === 0) {

            purposesHTML = `
                <p class="text-muted">
                    No purpose records found.
                </p>
            `;

        }

        purposes.forEach(purpose => {

            purposesHTML += `

                <div class="mb-3">

                    <h6 class="fw-bold">
                        ${escapeHTML(purpose.typename || "Unnamed Purpose")}
                    </h6>

            `;

            if (!purpose.documents || purpose.documents.length === 0) {

                purposesHTML += `
                    <p class="text-muted small">
                        No documents selected.
                    </p>
                `;

            } else {

                purpose.documents.forEach(document => {

                    purposesHTML += `

                        <div class="document-item">

                            <span>
                                ${escapeHTML(document.document)}
                            </span>

                            <span class="fee">
                                ${formatCurrency(document.fee)}
                            </span>

                        </div>

                    `;

                });

            }

            purposesHTML += "</div>";

        });


        // ======================================
        // STATUS TRANSITION OPTIONS
        // ======================================

        let options = [];

        const currentStatus = String(
            request.status || ""
        ).toLowerCase();


        if (currentStatus === "pending") {

            options = [
                {
                    value: "processing",
                    label: "Move to Processing"
                }
            ];

        }

        else if (currentStatus === "processing") {

            options = [
                {
                    value: "pending",
                    label: "Return to Pending"
                },
                {
                    value: "scheduled",
                    label: "Set as Scheduled"
                }
            ];

        }

        else if (currentStatus === "scheduled") {

            options = [
                {
                    value: "processing",
                    label: "Return to Processing"
                },
                {
                    value: "claimed",
                    label: "Mark as Claimed"
                }
            ];

        }

        else if (currentStatus === "claimed") {

            options = [
                {
                    value: "pending",
                    label: "Return to Pending"
                },
                {
                    value: "processing",
                    label: "Move to Processing"
                },
                {
                    value: "scheduled",
                    label: "Set as Scheduled"
                }
            ];

        }


        // ======================================
        // BUILD ACTION PANEL
        // ======================================

        let actionHTML = "";

        if (options.length > 0) {

            const optionHTML = options.map(option => `

                <option value="${option.value}">
                    ${option.label}
                </option>

            `).join("");


            actionHTML = `

                <div class="action-panel">

                    <h6 class="fw-bold mb-3">
                        Update Request Status
                    </h6>

                    <form id="updateStatusForm">

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                New Status
                            </label>

                            <select
                                class="form-select"
                                id="newStatus"
                                name="status"
                                required
                            >

                                <option value="">
                                    Select an action
                                </option>

                                ${optionHTML}

                            </select>

                        </div>


                        <div class="mb-3 hidden" id="scheduleWrapper">

                            <label class="form-label fw-semibold">
                                Scheduled Date and Time
                            </label>

                            <input
                                type="datetime-local"
                                class="form-control"
                                id="scheduleddate"
                                name="scheduleddate"
                            >

                            <small class="text-muted">
                                Select the date and time for the student to claim the document.
                            </small>

                        </div>


                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Remarks
                            </label>

                            <textarea
                                class="form-control"
                                name="remarks"
                                rows="3"
                                placeholder="Enter remarks or instructions..."
                            >${escapeHTML(request.remarks || "")}</textarea>

                        </div>


                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                            id="updateButton"
                        >
                            Save Changes
                        </button>

                    </form>

                </div>

            `;

        } else {

            actionHTML = `

                <div class="alert alert-secondary mt-3">

                    No status actions are available for this request.

                </div>

            `;

        }


        // ======================================
        // DISPLAY REQUEST DETAILS
        // ======================================

        requestDetails.innerHTML = `

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">

                <div>

                    <h4 class="fw-bold mb-1">
                        Request #${escapeHTML(request.requestedid)}
                    </h4>

                    <p class="text-muted mb-0">
                        Submitted: ${displayDate(request.daterequested)}
                    </p>

                </div>

                <span class="status-label status-${escapeHTML(request.status)}">
                    ${escapeHTML(request.status)}
                </span>

            </div>


            <div class="detail-section">

                <h6 class="fw-bold mb-3">
                    Requestor Information
                </h6>

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="detail-label">Full Name</div>
                        <div class="detail-value">
                            ${escapeHTML(request.fullname)}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">ID Number</div>
                        <div class="detail-value">
                            ${escapeHTML(request.idno)}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">Mobile Number</div>
                        <div class="detail-value">
                            ${escapeHTML(request.mobileno)}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">Messenger Name</div>
                        <div class="detail-value">
                            ${escapeHTML(request.messengername)}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">Year Graduated</div>
                        <div class="detail-value">
                            ${escapeHTML(request.yeargraduated)}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-label">Program</div>
                        <div class="detail-value">
                            ${escapeHTML(request.programcode)}
                        </div>
                    </div>

                </div>

            </div>


            <div class="detail-section">

                <h6 class="fw-bold mb-3">
                    Purpose and Required Documents
                </h6>

                ${purposesHTML}

                <div class="total-box">

                    <span>Total Fees</span>

                    <span>
                        ${formatCurrency(result.total_fee)}
                    </span>

                </div>

            </div>


            <div class="detail-section">

                <h6 class="fw-bold mb-3">
                    Request Information
                </h6>

                <div class="mb-3">

                    <div class="detail-label">
                        Student Comments
                    </div>

                    <div class="detail-value">
                        ${escapeHTML(request.comments || "No comments provided.")}
                    </div>

                </div>

                <div class="mb-3">

                    <div class="detail-label">
                        Scheduled Date
                    </div>

                    <div class="detail-value">
                        ${displayDate(request.scheduleddate)}
                    </div>

                </div>

                <div class="mb-3">

                    <div class="detail-label">
                        Claimed Date
                    </div>

                    <div class="detail-value">
                        ${displayDate(request.claimeddate)}
                    </div>

                </div>

            </div>


            ${actionHTML}

        `;

    } catch (error) {

        requestDetails.innerHTML = `
            <div class="alert alert-danger">
                ${escapeHTML(error.message)}
            </div>
        `;

    }

}


// ======================================
// SHOW OR HIDE SCHEDULE FIELD
// ======================================

requestDetails.addEventListener("change", function(e) {

    if (e.target.id === "newStatus") {

        const scheduleWrapper =
            document.getElementById("scheduleWrapper");

        const scheduleInput =
            document.getElementById("scheduleddate");

        if (!scheduleWrapper || !scheduleInput) {
            return;
        }

        if (e.target.value === "scheduled") {

            scheduleWrapper.classList.remove("hidden");

            scheduleInput.required = true;

        } else {

            scheduleWrapper.classList.add("hidden");

            scheduleInput.required = false;

            scheduleInput.value = "";

        }

    }

});


// ======================================
// SUBMIT STATUS UPDATE
// ======================================

requestDetails.addEventListener("submit", async function(e) {

    if (e.target.id !== "updateStatusForm") {
        return;
    }

    e.preventDefault();

    const form = e.target;

    const updateButton = document.getElementById("updateButton");

    const newStatus = form.querySelector('[name="status"]').value;

    if (!newStatus) {

        showMessage("Please select a new status.", "warning");
        return;

    }

    const formData = new FormData(form);

    const updatedRequestId = selectedRequestId;

    formData.append("requestedid", updatedRequestId);


    // ======================================
    // DEBUG: CHECK SCHEDULED DATE AND TIME
    // ======================================

    console.log(
        "Scheduled Date Input:",
        document.getElementById("scheduleddate")?.value
    );

    console.log(
        "Scheduled Date Sent:",
        formData.get("scheduleddate")
    );

    console.log(
        "Request ID:",
        updatedRequestId
    );

    console.log(
        "New Status:",
        newStatus
    );


    updateButton.disabled = true;
    updateButton.textContent = "Saving...";

    try {

        const result = await apiRequest(
            "api/update_request_status.php",
            {
                method: "POST",
                body: formData
            }
        );


        // DEBUG: SERVER RESPONSE
        console.log("Server Response:", result);


        showMessage(result.message, "success");

        activeStatus = newStatus;

        document.querySelectorAll(".status-tab").forEach(tab => {

            tab.classList.toggle(
                "active",
                tab.dataset.status === newStatus
            );

        });

        await loadCounts();

        await loadRequests(newStatus, false);

        // Re-select updated request if it exists in the new tab

        const updatedRow = requestList.querySelector(
            `.request-row[data-requestid="${CSS.escape(String(updatedRequestId))}"]`
        );

        if (updatedRow) {

            updatedRow.classList.add("active");

            await loadRequestDetails(updatedRequestId);

        } else {

            clearDetails();

        }

        await loadCounts();

    } catch (error) {

        showMessage(error.message, "danger");

        updateButton.disabled = false;
        updateButton.textContent = "Save Changes";

    }

});


// ======================================
// TAB NAVIGATION
// ======================================

document.querySelectorAll(".status-tab").forEach(tab => {

    tab.addEventListener("click", function() {

        const status = this.dataset.status;

        document.querySelectorAll(".status-tab").forEach(button => {
            button.classList.remove("active");
        });

        this.classList.add("active");

        loadRequests(status);

    });

});


// ======================================
// REFRESH BUTTON
// ======================================

document.getElementById("refreshButton").addEventListener("click", async function() {

    await loadCounts();

    await loadRequests(activeStatus);

});


// ======================================
// INITIALIZE DASHBOARD
// ======================================

async function initializeDashboard() {

    try {

        await loadCounts();

        await loadRequests("pending");

    } catch (error) {

        requestList.innerHTML = `
            <div class="alert alert-danger">
                ${escapeHTML(error.message)}
            </div>
        `;

    }

}

initializeDashboard();

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

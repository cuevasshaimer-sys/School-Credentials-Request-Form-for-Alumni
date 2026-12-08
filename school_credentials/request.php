<?php
session_start();

$userid = $_SESSION["userid"] ?? $_SESSION["user_id"] ?? null;

if (!$userid) {
    header("Location: index.php");
    exit;
}

date_default_timezone_set("Asia/Manila");

$now = new DateTimeImmutable("now");
$day = (int) $now->format("N");
$hour = (int) $now->format("G");
$minute = (int) $now->format("i");

$currentMinutes = ($hour * 60) + $minute;

// Monday to Thursday, 8:00 AM to 5:00 PM
$officeOpen = (
    $day >= 1 &&
    $day <= 4 &&
    $currentMinutes >= 480 &&
    $currentMinutes < 1380
);

// Display Closed Panel outside office schedule
if (!$officeOpen) {
    $currentDate = $now->format("F d, Y");
    $currentTime = $now->format("h:i A");
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Request Form Closed | School Credentials</title>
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

            .closed-container {
                max-width: 700px;
                margin: 90px auto;
                padding: 20px;
            }

            .closed-card {
                background: #ffffff;
                border: 1px solid #e5e5e5;
                border-radius: 12px;
                padding: 40px 30px;
                text-align: center;
            }

            .closed-icon {
                width: 75px;
                height: 75px;
                background: #fff3cd;
                color: #856404;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 35px;
                font-weight: bold;
                margin: 0 auto 22px;
            }

            .schedule-box {
                background: #f8f9fa;
                border: 1px solid #eeeeee;
                border-radius: 9px;
                padding: 18px;
                margin: 25px 0;
            }
        </style>
    </head>
    <body>
        <div class="container closed-container">
            <div class="closed-card">
                <div class="closed-icon">!</div>

                <h2 class="fw-bold mb-3">
                    Request Form is Currently Closed
                </h2>

                <p class="text-muted">
                    The Registrar's Office is currently not accepting
                    school credentials requests.
                </p>

                <div class="schedule-box">
                    <h5 class="fw-bold mb-3">Office Schedule</h5>
                    <p class="mb-2"><strong>Monday to Thursday</strong></p>
                    <h4 class="text-primary">8:00 AM – 5:00 PM</h4>
                </div>

                <p class="text-muted small">
                    Current Date: <?= htmlspecialchars($currentDate) ?>
                    <br>
                    Current Time: <?= htmlspecialchars($currentTime) ?>
                </p>

                <div class="alert alert-warning">
                    Please return during the official office schedule
                    to submit your credentials request.
                </div>

                <a href="dashboard.php" class="btn btn-primary px-4">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>School Credentials Request</title>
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
.main-container {
max-width: 950px;
margin: 35px auto;
}
.form-card {
background: white;
padding: 30px;
border-radius: 12px;
border: 1px solid #e5e5e5;
}
.form-panel {
display: none;
}
.form-panel.active {
display: block;
}
.panel-title {
font-weight: 700;
color: #222;
margin-bottom: 8px;
}
.panel-description {
color: #777;
margin-bottom: 25px;
}
.required {
color: red;
}
.purpose-documents {
background: #f8f9fa;
padding: 17px;
border-radius: 8px;
margin-top: 12px;
}
.fee {
color: #198754;
font-weight: bold;
}
.step-information {
color: #777;
font-size: 14px;
margin-bottom: 8px;
}
.step-indicators {
display: flex;
justify-content: space-between;
gap: 8px;
margin: 22px 0;
}
.step-item {
flex: 1;
text-align: center;
color: #999;
font-size: 12px;
font-weight: 600;
}
.step-circle {
width: 34px;
height: 34px;
border-radius: 50%;
background: #e9ecef;
color: #666;
display: flex;
align-items: center;
justify-content: center;
margin: 0 auto 7px;
font-size: 14px;
}
.step-item.active {
color: #0d6efd;
}
.step-item.active .step-circle {
background: #0d6efd;
color: white;
}
.step-item.completed .step-circle {
background: #198754;
color: white;
}
.progress {
height: 7px;
border-radius: 10px;
background: #e9ecef;
}
.progress-bar {
background: #0d6efd;
transition: width 0.3s ease;
}
.navigation-buttons {
display: flex;
justify-content: space-between;
align-items: center;
gap: 10px;
margin-top: 30px;
padding-top: 20px;
border-top: 1px solid #eee;
}
.reminder-item {
background: #f8f9fa;
border: 1px solid #eeeeee;
padding: 13px 15px;
border-radius: 8px;
margin-bottom: 10px;
}
.reminder-item:last-child {
margin-bottom: 0;
}
.review-section {
border-bottom: 1px solid #eee;
padding: 12px 0;
}
.review-section:last-child {
border-bottom: none;
}
.review-document {
display: flex;
justify-content: space-between;
gap: 12px;
padding: 6px 0;
}
.empty-message {
color: #777;
background: #f8f9fa;
padding: 15px;
border-radius: 8px;
}
@media (max-width: 576px) {
.main-container {
margin: 15px auto;
padding: 0 10px;
}
.form-card {
padding: 20px 16px;
}
.step-item {
font-size: 10px;
}
.step-circle {
width: 30px;
height: 30px;
}
}
</style>
</head>
<body>
<div class="container main-container">
<div class="mb-4">
<h2 class="fw-bold">
School Credentials Request Form
</h2>
<p class="text-muted">
Complete the following steps to request your school credentials.
</p>
</div>

<div id="officeStatus" class="alert alert-info">
Registrar's Office Schedule:
Monday to Thursday, 8:00 AM – 5:00 PM.
</div>

<div class="form-card">
<div class="d-flex justify-content-between align-items-center">
<span class="step-information" id="stepLabel">
Step 1 of 5
</span>
<span class="step-information" id="stepPercentage">
20% Complete
</span>
</div>

<div class="progress mb-3">
<div
class="progress-bar"
id="progressBar"
style="width: 20%"
></div>
</div>

<div class="step-indicators">
<div class="step-item active" data-indicator="1">
<div class="step-circle">1</div>
Reminders
</div>
<div class="step-item" data-indicator="2">
<div class="step-circle">2</div>
Information
</div>
<div class="step-item" data-indicator="3">
<div class="step-circle">3</div>
Purpose
</div>
<div class="step-item" data-indicator="4">
<div class="step-circle">4</div>
Documents
</div>
<div class="step-item" data-indicator="5">
<div class="step-circle">5</div>
Protection
</div>
</div>

<div id="message" role="alert"></div>

<form id="requestForm" novalidate>

<section class="form-panel active" data-step="1">
<h4 class="panel-title">
1. Important Reminders
</h4>
<p class="panel-description">
Please read the reminders before continuing.
</p>

<div class="reminder-item">
<strong>Complete Information</strong>
<p class="mb-0 mt-1">
Please provide correct and complete information.
</p>
</div>

<div class="reminder-item">
<strong>Purpose of Request</strong>
<p class="mb-0 mt-1">
Select the appropriate purpose of your request.
</p>
</div>

<div class="reminder-item">
<strong>Required Documents</strong>
<p class="mb-0 mt-1">
Select the required documents for every selected purpose.
</p>
</div>

<div class="reminder-item">
<strong>Processing</strong>
<p class="mb-0 mt-1">
Wait for the Registrar's Office to process your request.
</p>
</div>

<div class="reminder-item">
<strong>Request Again</strong>
<p class="mb-0 mt-1">
You may submit another request after your previous request is claimed.
</p>
</div>

<div class="alert alert-info mt-4 mb-0">
<strong>Office Schedule:</strong>
Monday to Thursday, 8:00 AM – 5:00 PM.
</div>
</section>

<section class="form-panel" data-step="2">
<h4 class="panel-title">
2. Requestor Information
</h4>
<p class="panel-description">
Please review your registered information and complete the required contact details.
</p>

<div class="mb-3">
<label class="form-label">ID Number</label>
<input
type="text"
class="form-control"
id="idno"
name="idno"
maxlength="9"
readonly
>
</div>

<div class="mb-3">
<label class="form-label">Full Name</label>
<input
type="text"
class="form-control"
id="fullname"
name="fullname"
readonly
>
</div>

<div class="mb-3">
<label class="form-label">
Mobile Number <span class="required">*</span>
</label>
<input
type="text"
class="form-control"
id="mobileno"
name="mobileno"
maxlength="11"
inputmode="numeric"
placeholder="09XXXXXXXXX"
>
<small class="text-muted">
Enter exactly 11 digits.
</small>
</div>

<div class="mb-3">
<label class="form-label">
Messenger Name <span class="required">*</span>
</label>
<input
type="text"
class="form-control"
id="messengername"
name="messengername"
placeholder="Enter your Messenger name"
>
</div>

<div class="mb-3">
<label class="form-label">Year Graduated</label>
<input
type="text"
class="form-control"
id="yeargraduated"
name="yeargraduated"
maxlength="4"
readonly
>
</div>

<div class="mb-3">
<label class="form-label">Program</label>
<input
type="text"
class="form-control"
id="programcode"
name="programcode"
readonly
>
</div>
</section>

<section class="form-panel" data-step="3">
<h4 class="panel-title">
3. Purpose of Request
</h4>
<p class="panel-description">
Select one or more purposes for requesting school credentials.
</p>

<div id="purposeList">
<p class="text-muted">Loading purposes...</p>
</div>

<div class="alert alert-info mt-4 mb-0">
Select at least one purpose before proceeding.
</div>
</section>

<section class="form-panel" data-step="4">
<h4 class="panel-title">
4. Required Documents
</h4>
<p class="panel-description">
Select at least one required document for each selected purpose.
</p>

<div id="documentList">
<p class="text-muted">
Select a purpose first to view its available documents.
</p>
</div>

<div class="alert alert-info mt-4 mb-0">
The displayed fees are based on the available document records.
</div>
</section>

<section class="form-panel" data-step="5">
<h4 class="panel-title">
5. Data Protection Clause
</h4>
<p class="panel-description">
Please read the data protection statement before submitting.
</p>

<div class="alert alert-light border">
<h6 class="fw-bold">Data Protection</h6>
<p class="mb-0">
I understand that the personal information I provide
will be collected and processed by the university
for the purpose of handling my school credentials request.
</p>
</div>

<div class="mb-3">
<label class="form-label">
Comments or Questions (Optional)
</label>
<textarea
class="form-control"
id="comments"
name="comments"
rows="4"
placeholder="Enter your comments or questions..."
></textarea>
</div>

<div class="form-check mt-4">
<input
class="form-check-input"
type="checkbox"
id="consent"
name="consent"
value="yes"
>
<label
class="form-check-label"
for="consent"
>
I have read and agree to the Data Protection Clause.
<span class="required">*</span>
</label>
</div>

<div class="alert alert-warning mt-4">
Please review your request before final submission.
</div>
</section>

<div class="navigation-buttons">
<div>
<a
href="dashboard.php"
class="btn btn-outline-secondary"
id="dashboardButton"
>
Back to Dashboard
</a>

<button
type="button"
class="btn btn-secondary"
id="previousButton"
style="display:none;"
>
Back
</button>
</div>

<div>
<button
type="button"
class="btn btn-primary"
id="nextButton"
>
Next
</button>

<button
type="button"
class="btn btn-success"
id="reviewButton"
style="display:none;"
>
Review and Submit
</button>
</div>
</div>

</form>
</div>
</div>

<div
class="modal fade"
id="confirmModal"
tabindex="-1"
aria-labelledby="confirmModalTitle"
aria-hidden="true"
>
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title" id="confirmModalTitle">
Confirm Credentials Request
</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal"
></button>
</div>

<div class="modal-body">
<p>
Are you sure you want to submit this credentials request?
</p>

<div id="reviewSummary"></div>

<div class="alert alert-warning mb-0">
Please make sure that all information is correct
before confirming.
</div>
</div>

<div class="modal-footer">
<button
type="button"
class="btn btn-secondary"
data-bs-dismiss="modal"
>
Cancel
</button>

<button
type="button"
class="btn btn-primary"
id="confirmSubmitButton"
>
Confirm Submission
</button>
</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
let availablePurposes = [];
let availableDocuments = [];
let selectedDocumentMap = {};
let currentStep = 1;
const totalSteps = 5;

const requestForm = document.getElementById("requestForm");
const purposeList = document.getElementById("purposeList");
const documentList = document.getElementById("documentList");
const message = document.getElementById("message");
const officeStatus = document.getElementById("officeStatus");
const nextButton = document.getElementById("nextButton");
const previousButton = document.getElementById("previousButton");
const reviewButton = document.getElementById("reviewButton");
const dashboardButton = document.getElementById("dashboardButton");
const progressBar = document.getElementById("progressBar");
const stepLabel = document.getElementById("stepLabel");
const stepPercentage = document.getElementById("stepPercentage");
const submitButton = document.getElementById("confirmSubmitButton");

const confirmationModal = new bootstrap.Modal(
document.getElementById("confirmModal")
);

function escapeHTML(value) {
return String(value ?? "").replace(/[&<>"']/g, char => ({
"&": "&amp;",
"<": "&lt;",
">": "&gt;",
'"': "&quot;",
"'": "&#039;"
})[char]);
}

function showMessage(text, type = "danger") {
message.innerHTML = `
<div class="alert alert-${type}">
${escapeHTML(text)}
</div>
`;
}

function clearMessage() {
message.innerHTML = "";
}

function getSelectedPurposes() {
return Array.from(
document.querySelectorAll(".purpose-checkbox:checked")
).map(item => String(item.value));
}

function getSelectedDocuments() {
const selectedPurposes = getSelectedPurposes();
const selectedDocuments = {};

selectedPurposes.forEach(typeid => {
selectedDocuments[typeid] = Array.from(
document.querySelectorAll(
`.document-checkbox[data-typeid="${typeid}"]:checked`
)
).map(item => String(item.value));
});

return selectedDocuments;
}

function showStep(step) {
currentStep = step;

document.querySelectorAll(".form-panel").forEach(panel => {
const panelStep = Number(panel.dataset.step);

panel.classList.toggle(
"active",
panelStep === currentStep
);
});

document.querySelectorAll(".step-item").forEach(item => {
const indicatorStep = Number(item.dataset.indicator);

item.classList.remove("active", "completed");

if (indicatorStep === currentStep) {
item.classList.add("active");
} else if (indicatorStep < currentStep) {
item.classList.add("completed");
}
});

const percentage = Math.round(
(currentStep / totalSteps) * 100
);

progressBar.style.width = percentage + "%";

stepLabel.textContent =
`Step ${currentStep} of ${totalSteps}`;

stepPercentage.textContent =
`${percentage}% Complete`;

previousButton.style.display =
currentStep === 1 ? "none" : "inline-block";

nextButton.style.display =
currentStep === totalSteps ? "none" : "inline-block";

reviewButton.style.display =
currentStep === totalSteps ? "inline-block" : "none";

dashboardButton.style.display =
currentStep === 1 ? "inline-block" : "none";

document.querySelector(".form-card").scrollIntoView({
behavior: "smooth",
block: "start"
});
}

function validateStep(step) {
clearMessage();

if (step === 1) {
return true;
}

if (step === 2) {
const idno = document.getElementById("idno").value.trim();
const fullname = document.getElementById("fullname").value.trim();
const mobileno = document.getElementById("mobileno").value.trim();
const messengername = document.getElementById("messengername").value.trim();
const yeargraduated = document.getElementById("yeargraduated").value.trim();
const programcode = document.getElementById("programcode").value.trim();

if (
idno === "" ||
fullname === "" ||
yeargraduated === "" ||
programcode === ""
) {
showMessage(
"Unable to retrieve your registered information. Please check your account."
);
return false;
}

if (!/^.{9}$/u.test(idno)) {
showMessage("ID Number must contain exactly 9 characters.");
return false;
}

if (!/^[0-9]{11}$/.test(mobileno)) {
showMessage(
"Mobile Number must contain exactly 11 digits."
);
return false;
}

if (messengername === "") {
showMessage("Please enter your Messenger Name.");
return false;
}

if (!/^[0-9]{4}$/.test(yeargraduated)) {
showMessage(
"Year Graduated must contain exactly 4 digits."
);
return false;
}

return true;
}

if (step === 3) {
const selectedPurposes = getSelectedPurposes();

if (selectedPurposes.length === 0) {
showMessage(
"Please select at least one purpose."
);
return false;
}

return true;
}

if (step === 4) {
const selectedPurposes = getSelectedPurposes();

if (selectedPurposes.length === 0) {
showMessage(
"Please select at least one purpose first."
);
return false;
}

for (const typeid of selectedPurposes) {
const selectedDocs = document.querySelectorAll(
`.document-checkbox[data-typeid="${typeid}"]:checked`
);

if (selectedDocs.length === 0) {
const purpose = availablePurposes.find(
item => String(item.typeid) === typeid
);

showMessage(
`Please select at least one document for ${purpose?.typename || "every selected purpose"}.`
);

return false;
}
}

return true;
}

if (step === 5) {
if (!document.getElementById("consent").checked) {
showMessage(
"Please agree to the Data Protection Clause."
);
return false;
}

return true;
}

return true;
}

nextButton.addEventListener("click", function() {
if (!validateStep(currentStep)) {
return;
}

if (currentStep < totalSteps) {
showStep(currentStep + 1);
}
});

previousButton.addEventListener("click", function() {
clearMessage();

if (currentStep > 1) {
showStep(currentStep - 1);
}
});

async function loadRequestData() {
try {
const response = await fetch(
"api/get_request_data.php",
{
credentials: "same-origin"
}
);

const result = await response.json();

if (!response.ok || !result.success) {
showMessage(
result.message || "Unable to load request information."
);
return;
}

if (!result.data || !result.data.user) {
showMessage(
"Student information is missing."
);
return;
}

const user = result.data.user;

document.getElementById("idno").value =
user.idno ?? "";

document.getElementById("fullname").value =
user.fullname ?? "";

document.getElementById("yeargraduated").value =
user.yeargraduated ?? "";

document.getElementById("programcode").value =
user.programcode ?? "";

availablePurposes =
Array.isArray(result.data.purposes)
? result.data.purposes
: [];

availableDocuments =
Array.isArray(result.data.documents)
? result.data.documents
: [];

displayPurposes();

if (availablePurposes.length === 0) {
purposeList.innerHTML = `
<div class="alert alert-warning">
No request purposes found. Please ask the administrator to add the reference data.
</div>
`;
}

} catch (error) {
showMessage(
"Unable to load request information. Check the API and database connection."
);
}
}

function displayPurposes() {
purposeList.innerHTML = "";

availablePurposes.forEach(purpose => {
const item = document.createElement("div");

item.className = "form-check mb-3";

item.innerHTML = `
<input
class="form-check-input purpose-checkbox"
type="checkbox"
value="${escapeHTML(purpose.typeid)}"
id="purpose${escapeHTML(purpose.typeid)}"
>
<label
class="form-check-label"
for="purpose${escapeHTML(purpose.typeid)}"
>
${escapeHTML(purpose.typename)}
</label>
`;

purposeList.appendChild(item);
});

document.querySelectorAll(".purpose-checkbox").forEach(checkbox => {
checkbox.addEventListener("change", function() {
clearMessage();
displayDocuments();
});
});
}

function displayDocuments() {
const selectedPurposes = getSelectedPurposes();

documentList.innerHTML = "";

if (selectedPurposes.length === 0) {
documentList.innerHTML = `
<p class="empty-message">
Select a purpose first to view its available documents.
</p>
`;

return;
}

selectedPurposes.forEach(typeid => {
const purpose = availablePurposes.find(
item => String(item.typeid) === String(typeid)
);

const docs = availableDocuments.filter(
item => String(item.typeid) === String(typeid)
);

const section = document.createElement("div");

section.className = "purpose-documents";

section.innerHTML = `
<h6 class="fw-bold mb-3">
${escapeHTML(purpose?.typename || "Selected Purpose")}
</h6>
`;

if (docs.length === 0) {
section.innerHTML += `
<p class="text-danger mb-0">
No documents are configured for this purpose.
</p>
`;
}

docs.forEach(doc => {
const documentId = String(doc.docid);

const savedSelection =
selectedDocumentMap[typeid] || [];

const isSelected =
savedSelection.includes(documentId);

const item = document.createElement("div");

item.className = "form-check mb-2";

item.innerHTML = `
<input
class="form-check-input document-checkbox"
type="checkbox"
data-typeid="${escapeHTML(typeid)}"
value="${escapeHTML(documentId)}"
id="doc${escapeHTML(typeid)}_${escapeHTML(documentId)}"
${isSelected ? "checked" : ""}
>
<label
class="form-check-label"
for="doc${escapeHTML(typeid)}_${escapeHTML(documentId)}"
>
${escapeHTML(doc.document)}
- <span class="fee">
₱${Number(doc.fee).toFixed(2)}
</span>
</label>
`;

section.appendChild(item);
});

documentList.appendChild(section);
});
}

documentList.addEventListener("change", function(e) {
if (!e.target.classList.contains("document-checkbox")) {
return;
}

const typeid = String(e.target.dataset.typeid);

const selectedDocs = Array.from(
document.querySelectorAll(
`.document-checkbox[data-typeid="${typeid}"]:checked`
)
).map(item => String(item.value));

selectedDocumentMap[typeid] = selectedDocs;
});

function formatCurrency(amount) {
return new Intl.NumberFormat("en-PH", {
style: "currency",
currency: "PHP"
}).format(Number(amount || 0));
}

function buildReviewSummary() {
const selectedPurposes = getSelectedPurposes();
const selectedDocuments = getSelectedDocuments();

let totalFee = 0;
let html = "";

html += `
<div class="review-section">
<strong>Requestor</strong>
<p class="mb-0 mt-1">
${escapeHTML(document.getElementById("fullname").value)}
</p>
<small class="text-muted">
${escapeHTML(document.getElementById("idno").value)}
</small>
</div>
`;

selectedPurposes.forEach(typeid => {
const purpose = availablePurposes.find(
item => String(item.typeid) === String(typeid)
);

html += `
<div class="review-section">
<strong>
${escapeHTML(purpose?.typename || "Purpose")}
</strong>
`;

const docs = availableDocuments.filter(doc =>
selectedDocuments[typeid]?.includes(String(doc.docid))
);

docs.forEach(doc => {
totalFee += Number(doc.fee);

html += `
<div class="review-document">
<span>
${escapeHTML(doc.document)}
</span>
<strong>
${formatCurrency(doc.fee)}
</strong>
</div>
`;
});

html += `</div>`;
});

html += `
<div class="review-section d-flex justify-content-between">
<strong>Total Fees</strong>
<strong class="text-success">
${formatCurrency(totalFee)}
</strong>
</div>
`;

return html;
}

reviewButton.addEventListener("click", function() {
if (!validateStep(5)) {
return;
}

document.getElementById("reviewSummary").innerHTML =
buildReviewSummary();

confirmationModal.show();
});

function checkOfficeSchedule() {
const now = new Date();

const day = now.getDay();
const hour = now.getHours();

const open =
day >= 1 &&
day <= 4 &&
hour >= 8 &&
hour < 17;

if (open) {
officeStatus.className = "alert alert-success";

officeStatus.textContent =
"Registrar's Office is within its request schedule: Monday to Thursday, 8:00 AM to 5:00 PM.";

} else {
officeStatus.className = "alert alert-warning";

officeStatus.textContent =
"The Registrar's Office is closed. Requests are accepted Monday to Thursday, 8:00 AM to 5:00 PM.";
}
}

async function submitRequest() {
clearMessage();

const selectedPurposes = getSelectedPurposes();
const selectedDocuments = getSelectedDocuments();

const formData = new FormData(requestForm);

formData.set(
"purposes",
JSON.stringify(selectedPurposes)
);

formData.set(
"documents",
JSON.stringify(selectedDocuments)
);

formData.set(
"consent",
document.getElementById("consent").checked
? "yes"
: ""
);

submitButton.disabled = true;
submitButton.textContent = "Submitting...";

try {
const response = await fetch(
"api/submit_request.php",
{
method: "POST",
body: formData,
credentials: "same-origin"
}
);

let result;

try {
result = await response.json();
} catch (error) {
throw new Error(
"Invalid response from the request submission API."
);
}

if (!response.ok || !result.success) {
confirmationModal.hide();

showMessage(
result.message || "Unable to submit your request.",
"danger"
);

submitButton.disabled = false;
submitButton.textContent = "Confirm Submission";

return;
}

confirmationModal.hide();

message.innerHTML = `
<div class="alert alert-success">
${escapeHTML(result.message)}
<p class="mb-0 mt-2">
Redirecting to your request status...
</p>
</div>
`;

submitButton.textContent = "Submitted";

setTimeout(function() {
window.location.href = "request_status.php";
}, 2000);

} catch (error) {
confirmationModal.hide();

showMessage(error.message, "danger");

submitButton.disabled = false;
submitButton.textContent = "Confirm Submission";
}
}

submitButton.addEventListener("click", function() {
if (!validateStep(5)) {
confirmationModal.hide();
return;
}

submitRequest();
});

showStep(1);
loadRequestData();
checkOfficeSchedule();
</script>
</body>
</html>
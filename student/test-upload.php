<?php
session_start();
include_once '../api/config/database.php';
include_once '../api/classes/Student.php';
include_once '../api/classes/Upload.php';
include_once '../api/classes/Project.php';
include_once '../api/classes/UploadCategory.php';

// Set JSON header at the very start
header('Content-Type: application/json');

// ===== LOGGING FUNCTION =====
function logError($message) {
    $logFile = __DIR__ . '/upload_logs.txt';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
}

function sendResponse($success, $message, $code = 200) {
    http_response_code($code);
    echo json_encode([
        'status' => $success,
        'success' => $success ? ['message' => $message] : null,
        'error' => !$success ? ['message' => $message] : null
    ]);
    die();
}

// ===== INITIALIZE =====
logError("=== NEW UPLOAD REQUEST ===");
logError("POST: " . json_encode($_POST));
logError("FILES: " . implode(', ', array_keys($_FILES)));

$conn = Database::getInstance();
$student = new Student($conn);
$upload = new Upload($conn);
$project = new Project($conn);
$uc = new UploadCategory($conn);

define('UPLOAD_DIR', 'uploads/');

// Create uploads dir if needed
if (!is_dir(UPLOAD_DIR)) {
    if (!mkdir(UPLOAD_DIR, 0755, true)) {
        logError("ERROR: Could not create uploads dir");
        sendResponse(false, 'Could not create uploads folder', 400);
    }
    logError("Created uploads directory");
}

// ===== VALIDATION =====
if (!isset($_FILES['file'], $_POST['student'], $_POST['category'])) {
    logError("ERROR: Missing required fields");
    sendResponse(false, 'Missing file, student, or category', 400);
}

$reg_no = $_POST['student'];
$cat_id = $_POST['category'];

logError("Processing: student=$reg_no, category=$cat_id");

// Check student exists
if (!$student->regExists($reg_no)) {
    logError("ERROR: Student not found: $reg_no");
    sendResponse(false, 'Student not found', 404);
}

//  Check category exists
if (!$uc->categoryExists($cat_id)) {
    logError("ERROR: Category not found: $cat_id");
    sendResponse(false, 'Category not found', 404);
}

// Get project
$projectData = $project->viewStudentProject($reg_no);
if (!$projectData || !isset($projectData['id'])) {
    logError("ERROR: No project for student");
    sendResponse(false, 'You have no project assigned', 400);
}

$pid = $projectData['id'];
logError("Found project ID: $pid");

// Check if already uploaded (unless editing)
if (!isset($_POST['edit']) && $uc->hasUpload($pid, $cat_id)) {
    logError("ERROR: File already exists");
    sendResponse(false, 'You already uploaded for this category', 400);
}

// ===== FILE VALIDATION =====
$file = $_FILES['file'];
$file_tmp = $file['tmp_name'];
$file_name = $file['name'];
$file_size = $file['size'];

logError("File: $file_name, Size: $file_size, Tmp: $file_tmp");

// Check temp file exists
if (!is_uploaded_file($file_tmp)) {
    logError("ERROR: Invalid temp file");
    sendResponse(false, 'File upload failed - invalid temp file', 400);
}

// Check extension
$ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
$allowed = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'jpg', 'jpeg', 'png', 'gif', 'zip', 'rar', 'mp4', 'avi', 'txt'];

if (!in_array($ext, $allowed)) {
    logError("ERROR: Invalid extension: $ext");
    sendResponse(false, 'File type not allowed', 400);
}

// Check size (50MB max)
if ($file_size > 52428800) {
    logError("ERROR: File too large: $file_size");
    sendResponse(false, 'File exceeds 50MB limit', 400);
}

// ===== CREATE UPLOAD DIR =====
$uploadDir = UPLOAD_DIR . str_replace('/', '', $reg_no) . '/' . $cat_id . '/';

if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0755, true)) {
        logError("ERROR: Could not create: $uploadDir");
        sendResponse(false, 'Could not create upload folder', 400);
    }
    logError("Created directory: $uploadDir");
}

// ===== SAVE FILE =====
$newFilename = bin2hex(random_bytes(5)) . '.' . $ext;
$fullPath = $uploadDir . $newFilename;

logError("Moving file to: $fullPath");

if (!move_uploaded_file($file_tmp, $fullPath)) {
    logError("ERROR: Failed to move_uploaded_file");
    sendResponse(false, 'Failed to save file - check folder permissions', 400);
}

logError("File moved successfully");

// ===== SAVE TO DATABASE =====
if (!$upload->addUpload($newFilename, $pid, $cat_id)) {
    logError("ERROR: Database insert failed");
    @unlink($fullPath);
    sendResponse(false, 'Failed to save to database', 400);
}

logError("SUCCESS: File uploaded - $newFilename");
sendResponse(true, 'File uploaded successfully', 200);
?>


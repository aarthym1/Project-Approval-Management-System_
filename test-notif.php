<?php
require_once 'api/config/database.php';
$conn = Database::getInstance();

// Find a project
$stmt = $conn->query("SELECT id, status, student FROM project LIMIT 1");
$project = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$project) {
    die("No project found to test.");
}

$pid = $project['id'];
$oldStatus = $project['status'];
$newStatus = ($oldStatus == 1) ? 0 : 1;
$studentReg = $project['student'];

echo "Project ID: $pid\n";
echo "Old Status: $oldStatus\n";
echo "New Status: $newStatus\n";
echo "Student: $studentReg\n\n";

// Update status to trigger theoretical notification
$stmt = $conn->prepare("UPDATE project SET status = ? WHERE id = ?");
$stmt->execute([$newStatus, $pid]);

echo "Updated status.\n\n";

// Check notifications table
$stmt = $conn->prepare("SELECT * FROM notifications WHERE reference_id = ? AND type = 'project.status' ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$pid]);
$notification = $stmt->fetch(PDO::FETCH_ASSOC);

if ($notification) {
    echo "✅ Notification found!\n";
    print_r($notification);
} else {
    echo "❌ No notification found in DB.\n";
}

// Revert status
$stmt = $conn->prepare("UPDATE project SET status = ? WHERE id = ?");
$stmt->execute([$oldStatus, $pid]);
echo "\nReverted status to original.\n";
?>

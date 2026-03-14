<?php
include_once 'api/config/database.php';

$conn = Database::getInstance();
$stmt = $conn->query("SELECT * FROM project WHERE id = 15");
$project = $stmt->fetch(PDO::FETCH_ASSOC);

if ($project) {
    echo "Project found:\n";
    print_r($project);
    
    if (is_null($project['supervisor'])) {
        echo "\nWARNING: Supervisor is NULL. This will cause the trigger to fail!\n";
    }
} else {
    echo "Project 15 not found.\n";
    
    // Check all projects
    $stmt = $conn->query("SELECT * FROM project");
    $all = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Found " . count($all) . " projects.\n";
    print_r($all);
}


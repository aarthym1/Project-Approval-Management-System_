<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo json_encode(['step' => 'Starting']);

// Step 1: Include database
try {
    include_once 'config/database.php';
    echo json_encode(['step' => 'Database class loaded']);
} catch (Exception $e) {
    die(json_encode(['error' => 'Failed to load database: ' . $e->getMessage()]));
}

// Step 2: Get connection
try {
    $conn = Database::getInstance();
    echo json_encode(['step' => 'Database connected', 'conn_type' => gettype($conn)]);
} catch (Exception $e) {
    die(json_encode(['error' => 'Failed to get connection: ' . $e->getMessage()]));
}

// Step 3: Test query
try {
    $stmt = $conn->prepare('SELECT COUNT(*) as count FROM user');
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode(['step' => 'Query successful', 'user_count' => $result['count']]);
} catch (Exception $e) {
    die(json_encode(['error' => 'Query failed: ' . $e->getMessage()]));
}
?>


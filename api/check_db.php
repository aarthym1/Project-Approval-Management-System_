<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    include_once 'config/database.php';
    $conn = Database::getInstance();
    
    // Test database connection
    $query = 'SELECT COUNT(*) as user_count FROM user';
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'database' => 'Connected',
        'total_users' => $result['user_count'],
        'status' => 'OK'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'error' => $e->getMessage(),
        'status' => 'ERROR'
    ]);
}
?>


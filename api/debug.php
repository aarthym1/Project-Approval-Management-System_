<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

error_reporting(E_ALL);
ini_set('display_errors', 1);

$debug = [];

// Test 1: Check database connection
try {
    include_once 'config/database.php';
    $conn = Database::getInstance();
    $debug['database'] = 'Connected';
} catch (Exception $e) {
    $debug['database'] = 'ERROR: ' . $e->getMessage();
    echo json_encode($debug);
    exit;
}

// Test 2: Check user table
try {
    $query = 'SELECT COUNT(*) as count FROM user';
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $debug['user_table_count'] = $result['count'];
} catch (Exception $e) {
    $debug['user_table_error'] = $e->getMessage();
}

// Test 3: Get sample usernames
try {
    $query = 'SELECT username, level FROM user LIMIT 10';
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $debug['sample_users'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $debug['sample_users_error'] = $e->getMessage();
}

// Test 4: Test User class
try {
    include_once 'classes/User.php';
    $user = new User($conn);
    
    // Test with first user if available
    if (!empty($debug['sample_users'])) {
        $test_username = $debug['sample_users'][0]['username'];
        $user->setUsername($test_username);
        $exists = $user->userExists($test_username);
        $debug['test_user_class'] = [
            'test_username' => $test_username,
            'exists' => $exists
        ];
    }
} catch (Exception $e) {
    $debug['user_class_error'] = $e->getMessage();
}

// Test 5: Check includes
$debug['includes'] = [
    'database.php' => file_exists('config/database.php') ? 'OK' : 'NOT FOUND',
    'User.php' => file_exists('classes/User.php') ? 'OK' : 'NOT FOUND',
    'Student.php' => file_exists('classes/Student.php') ? 'OK' : 'NOT FOUND',
    'Lecturer.php' => file_exists('classes/Lecturer.php') ? 'OK' : 'NOT FOUND'
];

echo json_encode($debug, JSON_PRETTY_PRINT);
?>


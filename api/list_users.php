<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    include_once 'config/database.php';
    $conn = Database::getInstance();
    
    // Get all usernames
    $query = 'SELECT username, level FROM user LIMIT 20';
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get students
    $query2 = 'SELECT reg_no FROM student LIMIT 20';
    $stmt2 = $conn->prepare($query2);
    $stmt2->execute();
    $students = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    
    // Get lecturers
    $query3 = 'SELECT emp_id FROM lecturer LIMIT 20';
    $stmt3 = $conn->prepare($query3);
    $stmt3->execute();
    $lecturers = $stmt3->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'users' => $users,
        'students' => $students,
        'lecturers' => $lecturers
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'error' => $e->getMessage()
    ]);
}
?>


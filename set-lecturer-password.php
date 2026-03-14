<?php
require_once 'api/config/database.php';

$conn = Database::getInstance();

// John Smith's ID
$username = 'PU-4567';
$newPassword = 'password123';

// Hash the password using bcrypt
$hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

try {
    $query = "UPDATE user SET password = :password WHERE username = :username";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':password', $hashedPassword);
    $stmt->bindParam(':username', $username);
    
    if ($stmt->execute()) {
        echo "<h2 style='color:green'>✓ Password updated for John Smith!</h2>";
        echo "<p><strong>Login Details:</strong></p>";
        echo "<p>Username: <code>PU-4567</code></p>";
        echo "<p>Password: <code>password123</code></p>";
    } else {
        echo "<h2 style='color:red'>✗ Failed to update password</h2>";
    }
} catch (Exception $e) {
    echo "<h2 style='color:red'>✗ Error: " . $e->getMessage() . "</h2>";
}
?>


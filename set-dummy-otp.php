<?php
/**
 * Dummy OTP Generator - For Testing Only
 * This script sets a dummy OTP of 1234 for testing purposes
 */

include_once 'api/config/database.php';

$conn = Database::getInstance();

// You can change the username here to set OTP for different users
$username = '12345'; // Change this to set OTP for a different user
$otp = 1234;

try {
    $query = 'UPDATE user SET otp = :otp WHERE username = :username';
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':otp', $otp);
    
    if ($stmt->execute()) {
        echo "<h2 style='color: green;'>✓ Success!</h2>";
        echo "<p><strong>Username:</strong> {$username}</p>";
        echo "<p><strong>OTP:</strong> {$otp}</p>";
        echo "<p style='color: blue;'>You can now use this OTP to verify your account during login.</p>";
    } else {
        echo "<h2 style='color: red;'>✗ Error updating OTP</h2>";
    }
} catch (Exception $e) {
    echo "<h2 style='color: red;'>✗ Database Error</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}

// Display all current users with their OTP
echo "<hr>";
echo "<h3>All Users & Their Current OTPs:</h3>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Username</th><th>OTP</th><th>Level</th></tr>";

try {
    $query = 'SELECT username, otp, level FROM user ORDER BY username';
    $result = $conn->query($query);
    
    foreach ($result as $row) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td><strong>" . ($row['otp'] ?? 'NULL') . "</strong></td>";
        echo "<td>" . $row['level'] . "</td>";
        echo "</tr>";
    }
} catch (Exception $e) {
    echo "<tr><td colspan='3'>Error fetching users: " . $e->getMessage() . "</td></tr>";
}
echo "</table>";
?>


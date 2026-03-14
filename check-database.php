<?php
/**
 * Database Diagnostic Script
 * Checks if categories exist and their deadlines
 */

include_once 'api/config/database.php';

$conn = Database::getInstance();

echo "<h2>Database Diagnostic Check</h2>";
echo "<hr>";

try {
    // Check if database connection works
    echo "<h3>1. Database Connection</h3>";
    $result = $conn->query("SELECT 1");
    echo "<p style='color: green;'>✓ Database connection is working</p>";
    
    // Check upload_category table
    echo "<h3>2. Upload Categories</h3>";
    $query = 'SELECT id, name, start_date, deadline FROM upload_category ORDER BY deadline ASC';
    $stmt = $conn->query($query);
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($categories) === 0) {
        echo "<p style='color: red;'>✗ No categories found in database!</p>";
        echo "<p>You need to run the fix script first.</p>";
    } else {
        echo "<p style='color: green;'>✓ Found " . count($categories) . " categories</p>";
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Name</th><th>Start Date</th><th>Deadline</th><th>Status</th></tr>";
        
        foreach ($categories as $cat) {
            $today = date('Y-m-d');
            $deadline = $cat['deadline'];
            $remainingDays = (strtotime($deadline) - strtotime($today)) / 60 / 60 / 24;
            
            if ($remainingDays < 0) {
                $status = "<span style='color: red;'>❌ EXPIRED</span>";
            } else {
                $status = "<span style='color: green;'>✓ " . floor($remainingDays) . " days left</span>";
            }
            
            echo "<tr>";
            echo "<td>" . $cat['id'] . "</td>";
            echo "<td>" . $cat['name'] . "</td>";
            echo "<td>" . $cat['start_date'] . "</td>";
            echo "<td>" . $deadline . "</td>";
            echo "<td>" . $status . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Check Projects
    echo "<h3>3. Student Projects</h3>";
    $query = 'SELECT id, title, student FROM project LIMIT 5';
    $stmt = $conn->query($query);
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($projects) === 0) {
        echo "<p style='color: red;'>✗ No projects found!</p>";
    } else {
        echo "<p style='color: green;'>✓ Found " . count($projects) . " projects</p>";
    }
    
    // Check User Sessions
    echo "<h3>4. Current Session</h3>";
    session_start();
    if (isset($_SESSION['username'])) {
        echo "<p style='color: green;'>✓ User logged in: " . $_SESSION['username'] . "</p>";
    } else {
        echo "<p style='color: orange;'>⚠ No user session - make sure you're logged in</p>";
    }
    
    echo "<hr>";
    echo "<h3 style='color: green;'>Next Steps:</h3>";
    echo "<p>1. If categories are EXPIRED, run: <a href='fix-categories.php' class='btn btn-warning'>Fix Categories</a></p>";
    echo "<p>2. If database is working, try <a href='student/add-upload.php' class='btn btn-primary'>Go Back to Upload</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database Error: " . $e->getMessage() . "</p>";
}

?>
<style>
    table {
        margin: 20px 0;
        font-family: monospace;
    }
    td, th {
        padding: 10px;
        text-align: left;
    }
    th {
        background-color: #f0f0f0;
    }
</style>


<?php
/**
 * Update Upload Categories with Current Deadlines
 * This fixes the issue where no categories appear in the upload form
 */

include_once 'api/config/database.php';

$conn = Database::getInstance();

echo "<h2>Updating Upload Categories...</h2>";

try {
    // Update all categories with future deadlines
    $updates = [
        [1, 'chapter 1', 'lorem ipsum dorem isit', '2026-02-01', '2026-04-30'],
        [2, 'chapter 2', 'lorem ipsum dorem', '2026-05-01', '2026-06-30'],
        [3, 'chapter 3', 'lorem ipsum', '2026-07-01', '2026-08-31'],
        [4, 'chapter 4', 'lorem ipsum', '2026-09-01', '2026-10-31'],
        [5, 'Final Report', 'all the chapters combined', '2026-11-01', '2026-12-31'],
        [6, 'chapter 5', 'lorem ipsum', '2026-12-15', '2027-01-31'],
        [7, 'Concept Paper 2026-2027', 'give in the concept paper', '2026-02-17', '2026-03-31']
    ];
    
    foreach ($updates as $cat) {
        $query = 'UPDATE upload_category SET name = :name, description = :desc, start_date = :start_date, deadline = :deadline WHERE id = :id';
        
        $stmt = $conn->prepare($query);
        
        $stmt->bindParam(':id', $cat[0]);
        $stmt->bindParam(':name', $cat[1]);
        $stmt->bindParam(':desc', $cat[2]);
        $stmt->bindParam(':start_date', $cat[3]);
        $stmt->bindParam(':deadline', $cat[4]);
        
        if ($stmt->execute()) {
            echo "<p style='color: green;'>✓ Updated: <strong>" . $cat[1] . "</strong> - Deadline: " . $cat[4] . "</p>";
        } else {
            echo "<p style='color: red;'>✗ Failed to update: " . $cat[1] . "</p>";
        }
    }
    
    echo "<h3 style='color: green;'>✓✓✓ All categories updated successfully!</h3>";
    echo "<p>You should now see all categories in the upload form.</p>";
    echo "<p><a href='student/add-upload.php' class='btn btn-primary'>Go to Upload Page</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

?>


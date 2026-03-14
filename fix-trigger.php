<?php
/**
 * Fix Database Trigger Issue
 * This script fixes the typo in the delete_notification trigger
 */

include_once 'api/config/database.php';

$conn = Database::getInstance();

echo "<h2>Fixing Database Trigger Issue...</h2>";

try {
    // Drop the old trigger with typo
    $conn->exec("DROP TRIGGER IF EXISTS delete_notification");
    echo "<p style='color: green;'>✓ Dropped old trigger</p>";
    
    // Create the new trigger with correct column name
    $trigger = "
    CREATE TRIGGER delete_notification BEFORE DELETE ON upload 
    FOR EACH ROW 
    BEGIN
        DELETE FROM notifications WHERE reference_id = OLD.id;
    END
    ";
    
    $conn->exec($trigger);
    echo "<p style='color: green;'>✓ Created fixed trigger with correct column name</p>";
    
    // Also check and fix other potential triggers
    $conn->exec("DROP TRIGGER IF EXISTS project_BEFORE_DELETE");
    $projectTrigger = "
    CREATE TRIGGER project_BEFORE_DELETE BEFORE DELETE ON project 
    FOR EACH ROW 
    DELETE FROM fyp_ms.upload WHERE upload.project_id = OLD.id
    ";
    $conn->exec($projectTrigger);
    echo "<p style='color: green;'>✓ Fixed project_BEFORE_DELETE trigger</p>";
    
    echo "<h3 style='color: green;'>✓✓✓ All triggers fixed successfully!</h3>";
    echo "<p>You should now be able to delete projects without errors.</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
    echo "<p style='color: red;'>Error Code: " . $e->getCode() . "</p>";
}

?>


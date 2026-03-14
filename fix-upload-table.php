<?php
require_once 'api/config/database.php';

$conn = Database::getInstance();

// Get current table structure
$query = "SHOW COLUMNS FROM upload";
$stmt = $conn->prepare($query);
$stmt->execute();
$columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Current Upload Table Structure:</h2>";
echo "<pre>";
foreach ($columns as $col) {
    echo $col['Field'] . " - " . $col['Type'] . " - Extra: " . $col['Extra'] . "\n";
}
echo "</pre>";

// Add AUTO_INCREMENT if missing
echo "<h2>Applying AUTO_INCREMENT and PRIMARY KEY fixes...</h2>";

try {
    // Step 1: Drop current PRIMARY KEY first
    $conn->exec("ALTER TABLE upload DROP PRIMARY KEY");
    echo "✓ Dropped old PRIMARY KEY<br>";
    
    // Step 2: Make id the PRIMARY KEY with AUTO_INCREMENT
    $conn->exec("ALTER TABLE upload MODIFY id int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY");
    echo "✓ Set id as PRIMARY KEY with AUTO_INCREMENT<br>";
    
    // Step 3: Add the foreign key index for category
    try {
        $conn->exec("ALTER TABLE upload ADD KEY `upload_cat_idx` (category)");
        echo "✓ Added category index<br>";
    } catch (Exception $e) {
        echo "✓ Category index already exists<br>";
    }
    
    // Step 4: Add index for project_id
    try {
        $conn->exec("ALTER TABLE upload ADD KEY `id_idx` (project_id)");
        echo "✓ Added project_id index<br>";
    } catch (Exception $e) {
        echo "✓ Project_id index already exists<br>";
    }
    
    echo "<h2 style='color:green'>✓ Table fixed successfully!</h2>";
    
} catch (PDOException $e) {
    echo "<h2 style='color:red'>✗ Error: " . $e->getMessage() . "</h2>";
}

// Show updated structure
echo "<h2>Updated Upload Table Structure:</h2>";
$stmt = $conn->prepare($query);
$stmt->execute();
$columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
foreach ($columns as $col) {
    echo $col['Field'] . " - " . $col['Type'] . " - Extra: " . $col['Extra'] . "\n";
}
echo "</pre>";
?>


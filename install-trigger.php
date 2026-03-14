<?php
require_once 'api/config/database.php';
$conn = Database::getInstance();

// Check existing triggers
$stmt = $conn->query("SHOW TRIGGERS WHERE `Table` = 'project'");
$triggers = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<h2>Existing triggers on 'project':</h2><pre>";
foreach ($triggers as $t) {
    echo "Trigger: " . $t['Trigger'] . "\n";
    echo "Event: " . $t['Event'] . "\n";
    echo "Timing: " . $t['Timing'] . "\n\n";
}
echo "</pre>";

$triggerExists = false;
foreach ($triggers as $t) {
    if ($t['Trigger'] === 'project_update_notification') {
        $triggerExists = true;
        break;
    }
}

if ($triggerExists) {
    echo "<p style='color:green'>✅ Trigger 'project_update_notification' already exists.</p>";
} else {
    echo "<p style='color:orange'>⚠️ Trigger not found. Installing now...</p>";
    
    // Drop in case of partial install
    $conn->exec("DROP TRIGGER IF EXISTS `project_update_notification`");
    
    $sql = "
CREATE TRIGGER `project_update_notification` AFTER UPDATE ON `project` FOR EACH ROW BEGIN
    DECLARE lvl INT;
    
    SET lvl = NEW.status + 1;
    
    IF (NEW.status = 1) THEN
        SET lvl = 1;
    END IF;
    
    IF (NEW.status = 0) THEN
        SET lvl = 2;
    END IF;

    IF (NEW.status != OLD.status) THEN
        DELETE FROM notifications WHERE recipient_id = NEW.student AND reference_id = NEW.id AND type = 'project.status';
        INSERT INTO notifications SET recipient_id = NEW.student, sender_id = 'system', type = 'project.status', level = lvl, reference_id = NEW.id;
    END IF;
END";
    
    try {
        $conn->exec($sql);
        echo "<p style='color:green'>✅ Trigger installed successfully!</p>";
    } catch (Exception $e) {
        echo "<p style='color:red'>❌ Error: " . $e->getMessage() . "</p>";
    }
}

// Also check the notifications table structure
echo "<h2>Notifications table columns:</h2><pre>";
$stmt = $conn->query("DESCRIBE notifications");
$cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($cols as $col) {
    echo $col['Field'] . " (" . $col['Type'] . ")\n";
}
echo "</pre>";
?>

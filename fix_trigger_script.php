<?php
include_once 'api/config/database.php';

try {
    $conn = Database::getInstance();
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Dropping old trigger...\n";
    $conn->exec("DROP TRIGGER IF EXISTS `add_notification`");
    
    echo "Creating new trigger...\n";
    $sql = "
    CREATE TRIGGER `add_notification` AFTER INSERT ON `upload` FOR EACH ROW BEGIN
        DECLARE done INT DEFAULT FALSE;
        DECLARE c1 VARCHAR(20);
        DECLARE c2 VARCHAR(20);
        DECLARE cur CURSOR FOR SELECT student,supervisor FROM project WHERE id=NEW.project_id;
        DECLARE CONTINUE HANDLER FOR NOT FOUND SET done=TRUE;
        OPEN cur;
        ins_loop: LOOP
        FETCH cur INTO c1,c2;
        IF done THEN
        LEAVE ins_loop;
        END IF;

        -- Check if supervisor is valid before inserting
        IF c2 IS NOT NULL AND c2 != '' THEN
            INSERT INTO notifications SET recipient_id = c2, sender_id = c1, type = 'upload.new', reference_id = NEW.id;
        END IF;

        -- Notify student (sender is system)
        IF c1 IS NOT NULL AND c1 != '' THEN
            INSERT INTO notifications SET recipient_id = c1, sender_id = 'system', type = 'upload.new',level = 1, reference_id = NEW.id;
        END IF;
        
        END LOOP;
        CLOSE cur;
    END
    ";
    
    $conn->exec($sql);
    echo "Trigger updated successfully!\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit(1);
}


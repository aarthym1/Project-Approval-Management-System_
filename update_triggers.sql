DELIMITER $$

DROP TRIGGER IF EXISTS `add_notification`$$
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
    IF c2 IS NOT NULL THEN
        INSERT INTO notifications SET recipient_id = c2, sender_id = c1, type = 'upload.new', reference_id = NEW.id;
    END IF;
    IF c1 IS NOT NULL THEN
        INSERT INTO notifications SET recipient_id = c1, sender_id = 'system', type = 'upload.new',level = 1, reference_id = NEW.id;
    END IF;
    END LOOP;
    CLOSE cur;
    
END
$$

DROP TRIGGER IF EXISTS `category_add_notification`$$
CREATE TRIGGER `category_add_notification` AFTER INSERT ON `upload_category` FOR EACH ROW BEGIN
	DECLARE done INT DEFAULT FALSE;
    DECLARE c1 VARCHAR(20);
    DECLARE c2 VARCHAR(20);
    DECLARE cur CURSOR FOR SELECT student, supervisor FROM project;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done=TRUE;
    OPEN cur;
    ins_loop: LOOP
    FETCH cur INTO c1, c2;
    IF done THEN
    LEAVE ins_loop;
    END IF;
    IF c1 IS NOT NULL THEN
        INSERT INTO notifications SET recipient_id = c1, sender_id = 'system', type = 'category.new', reference_id = NEW.id;
    END IF;
    IF c2 IS NOT NULL THEN
        INSERT INTO notifications SET recipient_id = c2, sender_id = 'system', type = 'category.new', reference_id = NEW.id;
    END IF;
    END LOOP;
    CLOSE cur;
END
$$
DELIMITER ;

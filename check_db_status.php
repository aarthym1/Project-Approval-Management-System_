<?php
$ini = parse_ini_file('api/config/app.ini');
try {
    $pdo = new PDO('mysql:host=' . $ini['host'], $ini['db_user'], $ini['db_password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if database exists
    $stmt = $pdo->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '" . $ini['db_name'] . "'");
    if ($stmt->fetch()) {
        echo "Database '" . $ini['db_name'] . "' exists.\n";
        
        // Check tables
        $pdo->exec("USE " . $ini['db_name']);
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        if (count($tables) > 0) {
            echo "Tables found: " . implode(", ", $tables) . "\n";
        } else {
            echo "Database is empty.\n";
            exit(2); // Empty DB
        }
    } else {
        echo "Database '" . $ini['db_name'] . "' does NOT exist.\n";
        exit(1); // DB missing
    }
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
    exit(3); // Connection failed
}


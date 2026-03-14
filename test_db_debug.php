<?php
header('Content-Type: text/plain');

echo "Testing database availability to PHP...\n";
echo "===================================\n\n";

// Direct test
echo "1. Direct PDO Test (localhost):\n";
try {
    $pdo = new PDO('mysql:host=localhost;dbname=fyp_ms', 'root', '');
    $result = $pdo->query('SELECT COUNT(*) FROM user')->fetchColumn();
    echo "✓ SUCCESS - Users count: $result\n";
} catch (Exception $e) {
    echo "✗ FAILED - " . $e->getMessage() . "\n";
}

echo "\n2. Direct PDO Test (127.0.0.1):\n";
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=fyp_ms', 'root', '');
    $result = $pdo->query('SELECT COUNT(*) FROM user')->fetchColumn();
    echo "✓ SUCCESS - Users count: $result\n";
} catch (Exception $e) {
    echo "✗ FAILED - " . $e->getMessage() . "\n";
}

echo "\n3. Check available databases via PDO:\n";
try {
    $pdo = new PDO('mysql:host=localhost', 'root', '');
    $result = $pdo->query('SHOW DATABASES')->fetchAll(PDO::FETCH_COLUMN);
    echo "Available databases:\n";
    foreach ($result as $db) {
        if (strpos($db, 'fyp') !== false) {
            echo "  ✓ $db\n";
        }
    }
} catch (Exception $e) {
    echo "✗ FAILED - " . $e->getMessage() . "\n";
}

echo "\n4. Parse ini file:\n";
$ini_path = __DIR__ . '/api/config/app.ini';
$ini = parse_ini_file($ini_path, true);
$config = $ini['database'];
echo "INI Config:\n";
foreach ($config as $key => $value) {
    echo "  $key = '$value'\n";
}

echo "\n5. Test with INI config:\n";
try {
    $dsn = 'mysql:host=' . trim($config['host']) . ';dbname=' . trim($config['db_name']);
    echo "DSN: $dsn\n";
    $pdo = new PDO($dsn, trim($config['db_user']), trim($config['db_password']));
    $result = $pdo->query('SELECT COUNT(*) FROM user')->fetchColumn();
    echo "✓ SUCCESS - Users count: $result\n";
} catch (Exception $e) {
    echo "✗ FAILED - " . $e->getMessage() . "\n";
}
?>


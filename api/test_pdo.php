<?php
header('Content-Type: text/plain');

echo "Testing PDO connection...\n";
echo "PHP Version: " . PHP_VERSION . "\n";

$connections_to_test = [
    'localhost' => 'mysql:host=localhost;dbname=fyp_ms',
    '127.0.0.1' => 'mysql:host=127.0.0.1;dbname=fyp_ms',
];

foreach ($connections_to_test as $name => $dsn) {
    echo "\n\nTesting: $name\n";
    echo "DSN: $dsn\n";
    
    try {
        $conn = new PDO($dsn, 'root', '');
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $conn->query('SELECT VERSION()');
        $version = $stmt->fetchColumn();
        echo "✓ Connected successfully!\n";
        echo "MySQL Version: " . $version . "\n";
        
        // Test user table
        $stmt = $conn->query('SELECT COUNT(*) FROM fyp_ms.user');
        $count = $stmt->fetchColumn();
        echo "User count: " . $count . "\n";
        
    } catch (Exception $e) {
        echo "✗ Connection failed: " . $e->getMessage() . "\n";
    }
}
?>


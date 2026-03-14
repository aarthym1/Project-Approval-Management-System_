<?php
header('Content-Type: text/plain');

$hosts_and_ports = [
    ['host' => 'localhost', 'port' => null],
    ['host' => 'localhost', 'port' => 3306],
    ['host' => '127.0.0.1', 'port' => null],
    ['host' => '127.0.0.1', 'port' => 3306],
];

foreach ($hosts_and_ports as $config) {
    $host = $config['host'];
    $port = $config['port'];
    
    $dsn = 'mysql:host=' . $host;
    if ($port) {
        $dsn .= ';port=' . $port;
    }
    $dsn .= ';dbname=fyp_ms';
    
    echo "Testing: $host" . ($port ? ":$port" : '') . "\n";
    
    try {
        $conn = new PDO($dsn, 'root', '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 5
        ]);
        $result = $conn->query('SELECT COUNT(*) FROM user');
        $count = $result->fetchColumn();
        echo "✓ Success! User count: $count\n";
    } catch (Exception $e) {
        echo "✗ Failed: " . $e->getMessage() . "\n";
    }
    echo "\n";
}
?>


<?php
header('Content-Type: text/plain');

$ini_path = __DIR__ . '/config/app.ini';
echo "INI Path: " . $ini_path . "\n";
echo "File exists: " . (file_exists($ini_path) ? 'YES' : 'NO') . "\n";
echo "File readable: " . (is_readable($ini_path) ? 'YES' : 'NO') . "\n\n";

$ini = parse_ini_file($ini_path, true);

echo "Parsed INI (var_dump):\n";
var_dump($ini);

if (isset($ini['database'])) {
    echo "\nDatabase section:\n";
    foreach ($ini['database'] as $key => $value) {
        echo "  $key = '$value'\n";
    }
}
?>


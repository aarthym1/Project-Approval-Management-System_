<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include_once 'api/config/database.php';
include_once 'api/classes/Upload.php';

try {
    $conn = Database::getInstance();
    $upload = new Upload($conn);
    $res = $upload->addUpload('testfile123.pdf', 14, 7);
    echo "Result: " . ($res ? 'SUCCESS' : 'FAILURE') . "\n";
} catch (Exception $e) {
    echo "EXCEPTION CAUGHT: " . $e->getMessage() . "\n";
}


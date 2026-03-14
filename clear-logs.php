<?php
$logFile = 'student/upload_logs.txt';
if (file_exists($logFile)) {
    unlink($logFile);
}
echo "Logs cleared";
?>


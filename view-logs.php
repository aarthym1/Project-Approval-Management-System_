<?php
/**
 * Upload Debug Log Viewer
 * Shows detailed logs of upload attempts
 */
?>
<!DOCTYPE html>
<html>
<head>
    <title>Upload Debug Logs</title>
    <style>
        body { font-family: monospace; background: #222; color: #0f0; padding: 20px; }
        .log { white-space: pre-wrap; background: #111; padding: 15px; border-radius: 5px; }
        .success { color: #0f0; }
        .error { color: #f00; }
        .info { color: #0ff; }
        h1 { color: #fff; }
        .clear-btn { 
            padding: 10px 20px; 
            background: #f00; 
            color: #fff; 
            border: none; 
            cursor: pointer; 
            border-radius: 3px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <h1>📋 Upload Debug Logs</h1>
    <button class="clear-btn" onclick="clearLogs()">Clear Logs</button>
    <div class="log">
<?php
    $logFile = 'student/upload_logs.txt';
    
    if (file_exists($logFile)) {
        $logs = file_get_contents($logFile);
        $lines = explode("\n", trim($logs));
        
        // Show newest logs first
        $lines = array_reverse($lines);
        
        foreach ($lines as $line) {
            if (empty($line)) continue;
            
            if (strpos($line, 'ERROR') !== false || strpos($line, 'Failed') !== false) {
                echo "<span class='error'>❌ $line</span>\n";
            } elseif (strpos($line, 'SUCCESS') !== false || strpos($line, 'successfully') !== false) {
                echo "<span class='success'>✓ $line</span>\n";
            } else {
                echo "<span class='info'>ℹ $line</span>\n";
            }
        }
    } else {
        echo "<span class='info'>No logs yet. Try uploading a file.</span>";
    }
?>
    </div>
    
    <script>
        function clearLogs() {
            if (confirm('Clear all logs?')) {
                fetch('clear-logs.php').then(() => location.reload());
            }
        }
        
        // Auto refresh every 2 seconds
        setInterval(() => location.reload(), 2000);
    </script>
</body>
</html>


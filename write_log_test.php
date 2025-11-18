<?php
$logfile = __DIR__ . '/logs/alert_calls.log';
$msg = date('c') . " -> Test log entry from PHP\n";
file_put_contents($logfile, $msg, FILE_APPEND | LOCK_EX);
echo "Wrote to log: " . htmlspecialchars($msg);
?>

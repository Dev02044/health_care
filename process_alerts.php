<?php
// process_alerts.php (MySQLi version)
require 'db.php';

// Fetch un-notified alerts
$sql = "
SELECT a.*, p.patient_name, g.phone AS guardian_phone, g.guardian_name
FROM alert a
JOIN patient p ON p.patient_id = a.patient_id
LEFT JOIN guardian g ON g.guardian_id = p.guardian_id
WHERE a.notified = 0
ORDER BY a.created_at ASC
LIMIT 20";

$result = mysqli_query($conn, $sql);

while ($a = mysqli_fetch_assoc($result)) {

    $message        = $a['message'];
    $phone          = $a['guardian_phone'];
    $guardian_name  = $a['guardian_name'] ?: 'Guardian';
    $patient_name   = $a['patient_name'];
    $alert_id       = $a['alert_id'];
    $vital_id       = $a['vital_id'];

    // Simulated call / SMS API
    $success = call_guardian($phone, $guardian_name, $patient_name, $message);

    if ($success) {

        // Mark alert as notified
        $update = "UPDATE alert SET notified = 1, notified_on = NOW() WHERE alert_id = $alert_id";
        mysqli_query($conn, $update);

        // Mark vitals as processed
        if (!empty($vital_id)) {
            mysqli_query($conn, "UPDATE vitals SET processed_flag = 1 WHERE id = $vital_id");
        }

    } else {
        // Optional retry logic here
    }
}

function call_guardian($phone, $guardian_name, $patient_name, $message) {
    $log = date('c') . " -> Would call $phone : $message\n";
    file_put_contents(__DIR__ . '/logs/alert_calls.log', $log, FILE_APPEND);

    return true; // Simulate success
}
?>

<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = intval($_POST['patient_id']);
    $heart_rate = $_POST['heart_rate'] !== "" ? intval($_POST['heart_rate']) : NULL;
    $systolic   = $_POST['systolic'] !== "" ? intval($_POST['systolic']) : NULL;
    $diastolic  = $_POST['diastolic'] !== "" ? intval($_POST['diastolic']) : NULL;
    $spo2       = $_POST['spo2'] !== "" ? floatval($_POST['spo2']) : NULL;
    $temperature= $_POST['temperature'] !== "" ? floatval($_POST['temperature']) : NULL;
    $notes      = $_POST['notes'] ?? '';

    // Insert vitals
    $stmt = mysqli_prepare($conn, "INSERT INTO vitals (patient_id, heart_rate, systolic, diastolic, spo2, temperature, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiiidds", $patient_id, $heart_rate, $systolic, $diastolic, $spo2, $temperature, $notes);
    mysqli_stmt_execute($stmt);
    $vital_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    // Check thresholds and create alert record if necessary
    $alerts = [];
    if ($heart_rate !== NULL && ($heart_rate < 40 || $heart_rate > 120)) $alerts[] = "Abnormal heart rate: $heart_rate bpm";
    if ($systolic !== NULL && ($systolic < 90 || $systolic > 160)) $alerts[] = "Abnormal blood pressure: {$systolic}/{$diastolic}";
    if ($spo2 !== NULL && $spo2 < 92) $alerts[] = "Low SpO2: $spo2%";
    if ($temperature !== NULL && ($temperature < 35 || $temperature > 38)) $alerts[] = "Abnormal temperature: $temperature °C";

    if (!empty($alerts)) {
        $message = implode("; ", $alerts);
        $stmt2 = mysqli_prepare($conn, "INSERT INTO alert (patient_id, vital_id, message) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt2, "iis", $patient_id, $vital_id, $message);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_close($stmt2);

        // Optional: immediate notification log (process_alerts.php or scheduler will actually call)
        file_put_contents(__DIR__ . '/logs/alert_calls.log', date('c') . " -> Alert for patient $patient_id: $message\n", FILE_APPEND);
        $msg = "Vitals saved. Alert created: " . htmlspecialchars($message);
    } else {
        $msg = "Vitals saved.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Vitals Saved</title></head>
<body>
<h2><?php echo $msg ?? 'Add Vitals'; ?></h2>
<p><a href="vitals_form.php">Add more</a> | <a href="view_patients.php">View Patients</a></p>
</body>
</html>

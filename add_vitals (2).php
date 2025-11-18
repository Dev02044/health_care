<?php
include "db.php";

$pid = $_POST['patient_id'];
$hr = $_POST['heart_rate'];
$bp = $_POST['blood_pressure'];
$tmp = $_POST['temperature'];

$sql = "INSERT INTO vitals (patient_id, heart_rate, blood_pressure, temperature)
        VALUES ('$pid', '$hr', '$bp', '$tmp')";
mysqli_query($conn, $sql);

// -------------------- AUTO ALERT --------------------
if($hr < 50 || $hr > 120 || $tmp > 38){
    $g = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT guardian.phone, guardian.guardian_name 
                             FROM patient 
                             JOIN guardian ON patient.guardian_id = guardian.guardian_id
                             WHERE patient.patient_id = $pid")
    );

    echo "<h3>⚠ Alert Sent to Guardian: {$g['guardian_name']} ({$g['phone']})</h3>";
}

echo "<p>Vitals Added.</p>";
?>
</body>
</html>
<?php
require 'db.php';
$pid = intval($_GET['id'] ?? 0);
if ($pid <= 0) { die("Patient not specified."); }

// Fetch patient
$patient = mysqli_fetch_assoc(mysqli_query($conn, "SELECT p.*, d.doctor_name, g.guardian_name FROM patient p LEFT JOIN doctor d ON p.doctor_id=d.doctor_id LEFT JOIN guardian g ON p.guardian_id=g.guardian_id WHERE p.patient_id=$pid"));

// Vitals
$vitals = mysqli_query($conn, "SELECT * FROM vitals WHERE patient_id=$pid ORDER BY recorded_at DESC LIMIT 50");

// Prescriptions
$presc = mysqli_query($conn, "SELECT * FROM prescription WHERE patient_id=$pid ORDER BY prescribed_on DESC");

// Reports
$reports = mysqli_query($conn, "SELECT * FROM medical_report WHERE patient_id=$pid ORDER BY uploaded_on DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Patient Overview</title></head>
<body>
<h2>Overview: <?= htmlspecialchars($patient['patient_name']) ?></h2>
<p>Doctor: <?= htmlspecialchars($patient['doctor_name'] ?? 'N/A') ?> | Guardian: <?= htmlspecialchars($patient['guardian_name'] ?? 'N/A') ?></p>

<h3>Vitals</h3>
<table border="1" cellpadding="5">
<tr><th>Date</th><th>HR</th><th>BP</th><th>SpO2</th><th>Temp</th><th>Notes</th></tr>
<?php while($r = mysqli_fetch_assoc($vitals)): ?>
<tr>
  <td><?= $r['recorded_at'] ?></td>
  <td><?= $r['heart_rate'] ?></td>
  <td><?= $r['systolic'].'/'.$r['diastolic'] ?></td>
  <td><?= $r['spo2'] ?></td>
  <td><?= $r['temperature'] ?></td>
  <td><?= htmlspecialchars($r['notes']) ?></td>
</tr>
<?php endwhile; ?>
</table>

<h3>Prescriptions</h3>
<table border="1" cellpadding="5">
<tr><th>Date</th><th>Medicine</th><th>Dosage</th><th>Notes</th></tr>
<?php while($p = mysqli_fetch_assoc($presc)): ?>
<tr>
  <td><?= $p['prescribed_on'] ?></td>
  <td><?= htmlspecialchars($p['medicine']) ?></td>
  <td><?= htmlspecialchars($p['dosage']) ?></td>
  <td><?= htmlspecialchars($p['notes']) ?></td>
</tr>
<?php endwhile; ?>
</table>

<h3>Medical Reports</h3>
<table border="1" cellpadding="5">
<tr><th>Date</th><th>Description</th><th>File</th></tr>
<?php while($f = mysqli_fetch_assoc($reports)): ?>
<tr>
  <td><?= $f['uploaded_on'] ?></td>
  <td><?= htmlspecialchars($f['description']) ?></td>
  <td><a href="<?= htmlspecialchars($f['file_path']) ?>" target="_blank">View</a></td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>

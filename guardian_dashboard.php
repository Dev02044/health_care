<?php
require 'db.php';
session_start();
if (empty($_SESSION['guardian_id'])) {
    header("Location: guardian_login.php");
    exit;
}
$gid = intval($_SESSION['guardian_id']);
$guardian_name = $_SESSION['guardian_name'];
// Fetch patients for this guardian
$patients = mysqli_query($conn, "SELECT * FROM patient WHERE guardian_id = $gid");
?>
<!DOCTYPE html>
<html>
<head><title>Guardian Dashboard</title></head>
<body>
<h2>Welcome, <?= htmlspecialchars($guardian_name) ?></h2>
<h3>Your Patients</h3>
<?php while($p = mysqli_fetch_assoc($patients)): ?>
  <div style="border:1px solid #ccc;padding:8px;margin:10px 0;">
    <strong><?= htmlspecialchars($p['patient_name']) ?></strong> (Age: <?= htmlspecialchars($p['age']) ?>)
    <br>
    <a href="view_patient_overview.php?id=<?= $p['patient_id'] ?>">View Overview</a>
  </div>
<?php endwhile; ?>

<p><a href="logout.php">Logout</a></p>
</body>
</html>

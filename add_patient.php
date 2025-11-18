<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['patient_name'];
    $age  = intval($_POST['age']);
    $doctor_id = $_POST['doctor_id'] ?: NULL;
    $guardian_id = $_POST['guardian_id'] ?: NULL;

    $stmt = mysqli_prepare($conn, "INSERT INTO patient (patient_name, age, doctor_id, guardian_id) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "siii", $name, $age, $doctor_id, $guardian_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    $msg = "Patient added successfully.";
}
$doctors = mysqli_query($conn, "SELECT doctor_id, doctor_name FROM doctor ORDER BY doctor_name");
$guardians = mysqli_query($conn, "SELECT guardian_id, guardian_name FROM guardian ORDER BY guardian_name");
?>
<!DOCTYPE html>
<html>
<head><title>Add Patient</title></head>
<body>
<h2>Add Patient</h2>
<?php if(!empty($msg)) echo "<p style='color:green'>$msg</p>"; ?>
<form method="post">
    <label>Patient Name</label><br><input type="text" name="patient_name" required><br><br>
    <label>Age</label><br><input type="number" name="age"><br><br>

    <label>Doctor</label><br>
    <select name="doctor_id">
        <option value="">-- Select Doctor --</option>
        <?php while($d = mysqli_fetch_assoc($doctors)): ?>
            <option value="<?= $d['doctor_id'] ?>"><?= htmlspecialchars($d['doctor_name']) ?></option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Guardian</label><br>
    <select name="guardian_id">
        <option value="">-- Select Guardian --</option>
        <?php while($g = mysqli_fetch_assoc($guardians)): ?>
            <option value="<?= $g['guardian_id'] ?>"><?= htmlspecialchars($g['guardian_name']) ?></option>
        <?php endwhile; ?>
    </select><br><br>

    <button type="submit">Add Patient</button>
</form>
</body>
</html>

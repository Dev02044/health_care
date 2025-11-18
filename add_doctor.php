<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['doctor_name'];
    $spec = $_POST['specialization'];
    $phone = $_POST['phone'];

    $stmt = mysqli_prepare($conn, "INSERT INTO doctor (doctor_name, specialization, phone) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $name, $spec, $phone);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    $msg = "Doctor added successfully.";
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Doctor</title></head>
<body>
<h2>Add Doctor</h2>
<?php if(!empty($msg)) echo "<p style='color:green'>$msg</p>"; ?>
<form method="post">
    <label>Doctor Name</label><br><input type="text" name="doctor_name" required><br><br>
    <label>Specialization</label><br><input type="text" name="specialization"><br><br>
    <label>Phone</label><br><input type="text" name="phone"><br><br>
    <button type="submit">Add Doctor</button>
</form>
</body>
</html>

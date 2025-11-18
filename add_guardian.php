<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['guardian_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = mysqli_prepare($conn, "INSERT INTO guardian (guardian_name, phone, email, password) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $name, $phone, $email, $pass);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    $msg = "Guardian added successfully (can login using provided email/password).";
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Guardian</title></head>
<body>
<h2>Add Guardian</h2>
<?php if(!empty($msg)) echo "<p style='color:green'>$msg</p>"; ?>
<form method="post">
    <label>Guardian Name</label><br><input type="text" name="guardian_name" required><br><br>
    <label>Phone</label><br><input type="text" name="phone" required><br><br>
    <label>Email</label><br><input type="email" name="email" required><br><br>
    <label>Password</label><br><input type="password" name="password" required><br><br>
    <button type="submit">Add Guardian</button>
</form>
</body>
</html>
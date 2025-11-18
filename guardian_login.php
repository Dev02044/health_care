<?php
require 'db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $res = mysqli_prepare($conn, "SELECT guardian_id, password, guardian_name FROM guardian WHERE email = ?");
    mysqli_stmt_bind_param($res, "s", $email);
    mysqli_stmt_execute($res);
    mysqli_stmt_bind_result($res, $gid, $hash, $gname);

    if (mysqli_stmt_fetch($res)) {
        if (password_verify($pass, $hash)) {
            $_SESSION['guardian_id'] = $gid;
            $_SESSION['guardian_name'] = $gname;
            header("Location: guardian_dashboard.php");
            exit;
        } else {
            $error = "Invalid credentials.";
        }
    } else {
        $error = "Invalid credentials.";
    }
    mysqli_stmt_close($res);
}
?>
<!DOCTYPE html>
<html>
<head><title>Guardian Login</title></head>
<body>
<h2>Guardian Login</h2>
<?php if(!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="post">
    <label>Email</label><br><input type="email" name="email" required><br><br>
    <label>Password</label><br><input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
</form>
</body>
</html>

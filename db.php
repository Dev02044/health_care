<?php
// db.php - mysqli connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "health_care";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("DB Connection failed: " . mysqli_connect_error());
}
?>

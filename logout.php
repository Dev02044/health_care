<?php
session_start();
session_unset();
session_destroy();
header("Location: guardian_login.php");
exit;

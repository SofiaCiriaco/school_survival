<?php
session_start();

if (isset($_SESSION['role'])) {
    header("Location: " . $_SESSION['role'] . "_dashboard.php");
    exit();
}

header("Location: login.php");
exit();
?>

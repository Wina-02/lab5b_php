<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: lab5b_login.php");
    exit;
}

if (isset($_GET['matric'])) {
    $mysqli = new mysqli("localhost", "root", "", "Lab_5b");
    if ($mysqli->connect_errno) die("DB connection failed: " . $mysqli->connect_error);

    $stmt = $mysqli->prepare("DELETE FROM users WHERE matric=?");
    $stmt->bind_param("s", $_GET['matric']);
    $stmt->execute();
    $stmt->close();
    $mysqli->close();
}

header("Location: lab5b_register.php");
exit;
?>

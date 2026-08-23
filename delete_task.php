<?php
include("db.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] != "teacher") {
    header("Location: dashboard.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage_tasks.php");
    exit();
}

$id = (int)$_GET['id'];
$tid = $_SESSION['user_id'];

$conn->query("DELETE FROM tasks WHERE id=$id AND teacher_id=$tid");

header("Location: manage_tasks.php");
exit();
?>

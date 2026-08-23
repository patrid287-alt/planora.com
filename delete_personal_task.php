<?php
include("db.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] != "student") {
    header("Location: dashboard.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: view_tasks.php");
    exit();
}

$id=(int)$_GET['id'];

$conn->query("DELETE FROM personal_tasks WHERE id=$id AND student_id={$_SESSION['user_id']}");

header("Location:view_tasks.php");
exit();
?>

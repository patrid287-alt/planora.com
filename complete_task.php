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

$t=(int)$_GET['id'];
$s=$_SESSION['user_id'];

$check=$conn->query("SELECT * FROM task_status WHERE task_id=$t AND student_id=$s");

if($check->num_rows>0){
$conn->query("UPDATE task_status SET status='completed' WHERE task_id=$t AND student_id=$s");
}else{
$conn->query("INSERT INTO task_status (task_id,student_id,status) VALUES ($t,$s,'completed')");
}

header("Location:view_tasks.php");
exit();
?>

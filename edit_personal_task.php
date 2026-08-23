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

$res=$conn->query("SELECT * FROM personal_tasks WHERE id=$id AND student_id={$_SESSION['user_id']}");
$data=$res->fetch_assoc();

if (!$data) {
    header("Location: view_tasks.php");
    exit();
}

if(isset($_POST['update'])){
$title = $_POST['title'];
$deadline = $_POST['deadline'];

$conn->query("UPDATE personal_tasks 
SET title='$title', deadline='$deadline'
WHERE id=$id AND student_id={$_SESSION['user_id']}");

header("Location:view_tasks.php");
exit();
}
?>

<form method="POST">
Title:<input name="title" value="<?= $data['title'] ?>" required><br>
Deadline:<input type="date" name="deadline" value="<?= $data['deadline'] ?>" required><br>
<button name="update">Update</button>
</form>

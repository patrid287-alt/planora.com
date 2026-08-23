<?php
include("db.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if($_SESSION['role']!="student") {
    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['add'])){
$title = $_POST['title'];
$deadline = $_POST['deadline'];

if ($title != "" && $deadline != "") {
$conn->query("INSERT INTO personal_tasks (student_id,title,deadline)
VALUES ({$_SESSION['user_id']},'$title','$deadline')");

header("Location:view_tasks.php");
exit();
} else {
echo "Please fill all fields.";
}
}
?>

<form method="POST">
Title:<input name="title" required><br>
Deadline:<input type="date" name="deadline" required><br>
<button name="add">Add</button>
</form>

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

$res = $conn->query("SELECT * FROM tasks WHERE id=$id AND teacher_id=$tid");
$data = $res->fetch_assoc();

if (!$data) {
    header("Location: manage_tasks.php");
    exit();
}

if (isset($_POST['update'])) {
$title = $_POST['title'];
$deadline = $_POST['deadline'];

if ($title != "" && $deadline != "") {
$conn->query("UPDATE tasks SET title='$title', deadline='$deadline' WHERE id=$id AND teacher_id=$tid");
header("Location: manage_tasks.php");
exit();
} else {
echo "Please fill all fields.";
}
}
?>

<h2>Edit Task</h2>

<form method="POST">
Title:<input name="title" value="<?= $data['title'] ?>" required><br>
Deadline:<input type="date" name="deadline" value="<?= $data['deadline'] ?>" required><br>
<button name="update">Update Task</button>
</form>

<p><a href="manage_tasks.php">Back</a></p>

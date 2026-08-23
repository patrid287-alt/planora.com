<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<h2>Dashboard</h2>


<?php if($_SESSION['role']=="teacher"){ ?>
<a href="add_task.php">Add Task</a><br>
<a href="manage_tasks.php">Manage Tasks</a><br>
<a href="upload_pyq.php">Upload PYQ</a><br>
<a href="view_pyq.php">View PYQ</a><br>
<a href="upload_notes.php">Upload Notes</a><br>
<a href="view_notes.php">View Notes</a><br>
<?php } ?>

<?php if($_SESSION['role']=="student"){ ?>
<a href="view_tasks.php">View Tasks</a><br>
<a href="view_pyq.php">View PYQ</a><br>
<a href="view_notes.php">View Notes</a><br>
<a href="add_personal_task.php">Add Personal Task</a><br>
<?php } ?>

<?php if($_SESSION['role']=="admin"){ ?>
<a href="users.php">Manage Students</a><br>
<?php } ?>

<a href="logout.php">Logout</a>

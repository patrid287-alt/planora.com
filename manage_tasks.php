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

$tid = $_SESSION['user_id'];
?>

<h2>Manage Tasks</h2>
<p><a href="add_task.php">Add New Task</a></p>

<table border="1" cellpadding="10">
<tr>
    <th>Title</th>
    <th>Deadline</th>
    <th>Actions</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM tasks WHERE teacher_id=$tid ORDER BY id DESC");

while ($r = $res->fetch_assoc()) {
?>
<tr>
    <td><?= $r['title'] ?></td>
    <td><?= $r['deadline'] ?></td>
    <td>
        <a href="edit_task.php?id=<?= $r['id'] ?>">Edit</a> |
        <a href="delete_task.php?id=<?= $r['id'] ?>">Delete</a>
    </td>
</tr>
<?php } ?>
</table>

<p><a href="dashboard.php">Back</a></p>

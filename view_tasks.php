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

$uid=$_SESSION['user_id'];
?>

<h3>Assigned Tasks</h3>
<table border="1">
<tr><th>Title</th><th>Deadline</th><th>Status</th><th>Action</th></tr>

<?php
$res=$conn->query("SELECT t.*,ts.status FROM tasks t
LEFT JOIN task_status ts ON t.id=ts.task_id AND ts.student_id=$uid");

while($r=$res->fetch_assoc()){
$status=$r['status']?$r['status']:'pending';
?>
<tr>
<td><?= $r['title'] ?></td>
<td><?= $r['deadline'] ?></td>
<td><?= $status ?></td>
<td>
<?php if($status=="pending"){ ?>
<a href="complete_task.php?id=<?= $r['id'] ?>">Done</a>
<?php } ?>
</td>
</tr>
<?php } ?>
</table>

<h3>Your Personal Tasks</h3>
<table border="1">
<tr><th>Title</th><th>Deadline</th><th>Actions</th></tr>

<?php
$p=$conn->query("SELECT * FROM personal_tasks WHERE student_id=$uid");

while($r=$p->fetch_assoc()){
?>
<tr>
<td><?= $r['title'] ?></td>
<td><?= $r['deadline'] ?></td>
<td>
<a href="edit_personal_task.php?id=<?= $r['id'] ?>">Edit</a> |
<a href="delete_personal_task.php?id=<?= $r['id'] ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>

<?php
include("db.php");
session_start();

// optional: block if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<h2>PYQ Files</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Subject</th>
    <th>Year</th>
    <th>Actions</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM pyq");

while($r = $res->fetch_assoc()){
?>

<tr>
    <td><?= $r['subject'] ?></td>
    <td><?= $r['year'] ?></td>
    <td>
        <a href="uploads/<?= $r['file'] ?>" target="_blank">View</a> |
        <a href="uploads/<?= $r['file'] ?>" download>Download</a>
        <?php if($_SESSION['role']=="teacher" && $r['teacher_id']==$_SESSION['user_id']){ ?>
        | <a href="delete_pyq.php?id=<?= $r['id'] ?>">Delete</a>
        <?php } ?>
    </td>
</tr>

<?php } ?>
</table>

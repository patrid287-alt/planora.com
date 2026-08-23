<?php
include("db.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if($_SESSION['role']!="admin") {
    header("Location: dashboard.php");
    exit();
}

if(isset($_GET['delete'])){
$id = (int)$_GET['delete'];
$conn->query("DELETE FROM users WHERE id=$id AND role='student'");
header("Location: users.php");
exit();
}
?>

<h2>Students</h2>

<table border="1">
<tr><th>Name</th><th>Email</th><th>Action</th></tr>

<?php
$res=$conn->query("SELECT * FROM users WHERE role='student'");
while($row=$res->fetch_assoc()){
?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><a href="?delete=<?= $row['id'] ?>">Delete</a></td>
</tr>
<?php } ?>
</table>

<?php
include("db.php");
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['register'])){
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$check = $conn->query("SELECT id FROM users WHERE email='$email'");

if ($check && $check->num_rows > 0) {
echo "Email already exists!";
} else {
$conn->query("INSERT INTO users (name,email,password,role,status)
VALUES ('$name','$email','$password','student','approved')");

$_SESSION['user_id']=$conn->insert_id;
$_SESSION['role']="student";

header("Location: dashboard.php");
exit();
}
}
?>

<h2>Register (Student)</h2>

<form method="POST">
Name:<input name="name" required><br>
Email:<input type="email" name="email" required><br>
Password:<input type="password" name="password" required><br>
<button name="register">Register</button>
</form>

<p><a href="login.php">Back to Login</a></p>

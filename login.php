<?php
include("db.php");
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['login'])){
$email = $_POST['email'];
$pass = $_POST['password'];

$res = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$pass'");

if($res && $res->num_rows>0){
$user = $res->fetch_assoc();

$_SESSION['user_id']=$user['id'];
$_SESSION['role']=$user['role'];

header("Location: dashboard.php");
exit();
}else{
echo "Invalid credentials!";
}
}
?>

<h2>Login</h2>

<form method="POST">
Email:<input type="email" name="email" required><br>
Password:<input type="password" name="password" required><br>
<button name="login">Login</button>
</form>

<p>Student? <a href="register.php">Register here</a></p>

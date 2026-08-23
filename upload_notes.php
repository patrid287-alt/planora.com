<?php
include("db.php");
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if($_SESSION['role']!="teacher") {
    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['upload'])){
$subject = $_POST['subject'];
$year = $_POST['year'];
$file = $_FILES['file']['name'];

if ($subject != "" && $year != "" && $file != "") {
move_uploaded_file($_FILES['file']['tmp_name'],"uploads/".$file);

$conn->query("INSERT INTO notes (teacher_id,subject,year,file)
VALUES ({$_SESSION['user_id']},'$subject','$year','$file')");

header("Location: dashboard.php");
exit();
} else {
echo "Please fill all fields and choose a file.";
}
}
?>

<form method="POST" enctype="multipart/form-data">
Subject:<input name="subject" required><br>
Year:<input name="year" required><br>
File:<input type="file" name="file" required><br>
<button name="upload">Upload</button>
</form>

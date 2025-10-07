<?php
include "db.php";
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);

    if (!empty($name) && !empty($email) && !empty($course)) {
        $sql = "INSERT INTO students (name, email, course) VALUES ('$name', '$email', '$course')";
        if ($conn->query($sql)) {
            $msg = "✅ Student added successfully!";
        } else {
            $msg = "❌ Error: " . $conn->error;
        }
    } else {
        $msg = "⚠️ All fields are required!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Student</title>
<style>
body{font-family:Arial,sans-serif;background:#eef6ff;margin:0;display:flex;justify-content:center;align-items:center;height:100vh;}
.container{background:white;padding:30px;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);width:400px;}
input{width:100%;padding:10px;margin:10px 0;border:1px solid #ccc;border-radius:8px;}
button{padding:10px 20px;background:#0077cc;color:white;border:none;border-radius:8px;font-weight:bold;cursor:pointer;}
button:hover{background:#005fa3;}
.msg{margin-top:10px;text-align:center;font-weight:bold;}
</style>
</head>
<body>
<div class="container">
  <h2>Add Student</h2>
  <form method="POST">
    <input type="text" name="name" placeholder="Enter Name" required>
    <input type="email" name="email" placeholder="Enter Email" required>
    <input type="text" name="course" placeholder="Enter Course" required>
    <button type="submit">Add Student</button>
  </form>
  <p class="msg"><?= $msg ?></p>
  <p><a href="view_students.php">📋 View All Students</a></p>
</div>
</body>
</html>

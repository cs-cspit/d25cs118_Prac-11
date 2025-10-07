<?php
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Records</title>
<style>
body{font-family:Arial,sans-serif;background:#f4f6f9;margin:0;}
h2{text-align:center;color:#0077cc;margin-top:20px;}
.table-container{width:80%;margin:20px auto;background:white;padding:20px;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);}
table{width:100%;border-collapse:collapse;}
th,td{padding:12px;border-bottom:1px solid #ddd;text-align:left;}
th{background:#0077cc;color:white;}
tr:hover{background:#f1f1f1;}
a{display:block;text-align:center;margin:20px;color:#0077cc;text-decoration:none;font-weight:bold;}
a:hover{text-decoration:underline;}
</style>
</head>
<body>
<h2>Student Records</h2>
<div class="table-container">
<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
  </tr>
  <?php
  $result = $conn->query("SELECT * FROM students");
  if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$row['id']}</td>
                  <td>{$row['name']}</td>
                  <td>{$row['email']}</td>
                  <td>{$row['course']}</td>
                </tr>";
      }
  } else {
      echo "<tr><td colspan='4'>No students found</td></tr>";
  }
  ?>
</table>
</div>
<a href="add_student.php">➕ Add New Student</a>
</body>
</html>

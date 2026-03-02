<?php          
include "db.php";
 
$students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM clients"))['c'];
$revRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(amount_paid),0) AS s FROM payments"));
$revenue = $revRow['s'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
</head>
<body>

<h2>Dashboard</h2>
 
<ul>
  <li>Total Student: <b><?php echo $student; ?></b></li>
</ul>
 
<p>
  Quick links:
  <a href="/Lab_exam/pages/student_add.php">Add Student</a> |
</p>
 
</body>
</html>
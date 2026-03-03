<?php
    session_start();
    include "db.php"; 
    if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

    $query = mysqli_query($conn, "SELECT * FROM students ORDER BY student_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Student Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main-wrapper">
    <div class="container">
        <header class="dashboard-header">
            <h1>Student Records</h1>
            <div class="user-nav">
                Welcome, <strong><?php echo $_SESSION['username']; ?></strong> | 
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </header>

        <div class="action-bar">
            <a href="student_add.php" class="btn-add">Add New Student +</a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th style="text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($query)) { ?>
                        <tr>
                            <td><span style="background: #eff6ff; color: #2563eb; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 12px;">#<?php echo $row['student_id']; ?></span></td>
                            <td><strong><?php echo $row['full_name']; ?></strong></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['course']; ?></td>
                            <td style="text-align: center;">
                                <a href="student_edit.php?id=<?php echo $row['student_id']; ?>" style="color: #2563eb; text-decoration: none; font-weight: 600; margin-right: 10px;">Edit</a>
                                <a href="student_delete.php?id=<?php echo $row['student_id']; ?>" style="color: #dc2626; text-decoration: none; font-weight: 600;" onclick="return confirm('Delete this record?')">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <footer>
            <p>Made by Alberto Candilas | All Rights Reserved 2026</p>
        </footer>
    </div>
</div>

</body>
</html>
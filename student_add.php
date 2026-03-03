<?php
include "db.php"; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email     = $_POST['email'];
    $course     = $_POST['course'];

    if ($full_name == "" || $email == "") {
        $message = "Name and Email are required!";
    } else {
        $sql = "INSERT INTO students (full_name, email, course)
            VALUES ('$full_name', '$email', '$course')";
        mysqli_query($conn, $sql);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <h1>Create Student Record</h1>
    <form action="" method="POST">
        <label>Full Name</label>
        <input type="text" name="full_name" required placeholder="Juan Dela Cruz">

        <label>Email Address</label>
        <input type="email" name="email" required placeholder="juan@example.com">

        <label>Course</label>
        <input type="text" name="course" required placeholder="BSIT">

        <button type="submit" class="btn-submit">Add Student +</button>
    </form>
</body>
</html>
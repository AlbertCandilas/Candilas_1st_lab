<?php 
    include "db.php";

    $id = $_GET['id'];

    if (!isset($_GET['id'])) {
        header("Location: index.php");
        exit();
    }

    $sql = "DELETE FROM students WHERE student_id=$id";
    mysqli_query($conn, $sql);
    header("Location: index.php");
    exit();
?>
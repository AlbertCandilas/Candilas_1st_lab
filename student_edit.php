<?php
    include "db.php";
    $id = $_GET['id'];
    $get = mysqli_query($conn, "SELECT * FROM students WHERE student_id = $id");
    $client = mysqli_fetch_assoc($get);

    if (isset($_POST['update'])) {
        $full_name = $_POST['full_name'];
        $email     = $_POST['email'];
        $course    = $_POST['course'];
        $sql = "UPDATE students SET full_name='$full_name', email='$email', course='$course' WHERE student_id=$id";
        mysqli_query($conn, $sql);
        header("Location: index.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Edit Student Record</h2>
        <form method="post">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" value="<?php echo $client['full_name']; ?>" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="<?php echo $client['email']; ?>" required>
            </div>
            <div class="form-group">
                <label>Course</label>
                <input type="text" name="course" value="<?php echo $client['course']; ?>" required>
            </div>
            <button type="submit" name="update" class="btn-submit">Update Record</button>
            <br><br>
            <a href="index.php">Cancel and Go Back</a>
        </form>
    </div>
</body>
</html>
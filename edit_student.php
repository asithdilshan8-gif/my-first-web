<?php
include 'db_config.php';
session_start();


if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}


if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
    $student = mysqli_fetch_assoc($result);

    if (!$student) {
        die("Student not found!");
    }
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);

    $update_sql = "UPDATE students SET full_name='$full_name', email='$email', course='$course', mobile='$mobile' WHERE id=$id";

    if (mysqli_query($conn, $update_sql)) {
        header("Location: admin_dashboard.php?msg=UpdatedSuccessfully");
        exit();
    } else {
        $error = "Update Failed: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student | Beacon Campus</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }
        .edit-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 400px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        }
        h2 { text-align: center; color: #00d4ff; margin-bottom: 25px; }
        .input-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-size: 14px; color: #ccc; }
        input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            background: rgba(255, 255, 255, 0.05);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-sizing: border-box;
        }
        .btn-save {
            width: 100%;
            padding: 12px;
            background: #00d4ff;
            border: none;
            border-radius: 8px;
            color: #0f0c29;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }
        .btn-save:hover { background: #008fb3; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #ccc; text-decoration: none; font-size: 13px; }
    </style>
</head>
<body>

<div class="edit-container">
    <h2>Edit Student Details</h2>
    <form method="POST">
        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?php echo $student['full_name']; ?>" required>
        </div>
        <div class="input-group">
            <label>Email Address</label>
            <input type="email" name="email" value="<?php echo $student['email']; ?>" required>
        </div>
        <div class="input-group">
            <label>Course</label>
            <input type="text" name="course" value="<?php echo $student['course']; ?>" required>
        </div>
        <div class="input-group">
            <label>Mobile Number</label>
            <input type="text" name="mobile" value="<?php echo $student['mobile']; ?>" required>
        </div>
        <button type="submit" class="btn-save">Update Student</button>
        <a href="admin_dashboard.php" class="back-link">Cancel and Go Back</a>
    </form>
</div>

</body>
</html>
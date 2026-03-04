<?php
include 'db_config.php';
session_start();


if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET['id']) && isset($_GET['type'])) {
    
    $id = intval($_GET['id']); 
    $type = $_GET['type'];

    if ($type == 'student') {
        
        $sql = "DELETE FROM students WHERE id = $id";
    } elseif ($type == 'message') {
        
        $sql = "DELETE FROM messages WHERE id = $id";
    }

    if (mysqli_query($conn, $sql)) {
        
        header("Location: admin_dashboard.php?msg=DeletedSuccessfully");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "Invalid Request!";
}
?>
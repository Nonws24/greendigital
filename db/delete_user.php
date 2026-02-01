<?php 
include('server.php');
session_start();

if ($_SESSION['user']['role'] !== "admin") {
    $_SESSION['errors'] = "คุณไม่มีสิทเข้าถึงหน้านี้";
    header('location: login.php');
}

if (isset($_GET['delete'])){
    $id = $_GET['delete'];


    $stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
    $stmt->bind_param('i',$id);
    $stmt->execute();

    header('location:../admin_manage_users.php');
}
?>
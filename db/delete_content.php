<?php
session_start();
include('server.php');

if (isset($_GET['delete'])) {
    $id =$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM content WHERE id = ?");
    $stmt->bind_param("i",$id);
    $stmt->execute();

    $_SESSION['success'] = "ลบข้อมูลสำเร็จ";
    header('location: ../admin_manage_content.php');
}
?>
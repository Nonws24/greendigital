<?php
session_start();
include('server.php');

if (isset($_GET['delete'])){
    $view_id = $_GET['view'];
    $delete_id = $_GET['delete'];

    $stmt = $conn->prepare('DELETE FROM register_content WHERE id = ?');
    $stmt->bind_param('s',$delete_id);
    $stmt->execute();

    $_SESSION['success']  = 'ลบข้อมูลสำเร็จ';
    header('location: ../admin_view_content.php?view_id='.$view_id);
}


?>
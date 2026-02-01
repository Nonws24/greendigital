<?php
session_start();
include('server.php');


if (isset($_POST['reg_cont'])) {
    $content_id   = $_POST['view_id'];
    $id           = $_POST['id'];
    $fullname     = trim($_POST['fullname']);
    $address      = trim($_POST['address']);
    $phone_number = trim($_POST['phone_number']);
    $note         = trim($_POST['note']);

    $stmt = $conn->prepare("UPDATE register_content SET fullname=?,address = ?,phone_number =?,note =? WHERE id = ?");
    $stmt->bind_param("ssssi", $fullname, $address, $phone_number, $note ,$id );
    $stmt->execute(); 

    $_SESSION['success'] = "แก้ไขข้อมูลสำเร็จ";
    header('location: ../admin_view_content.php?view_id='.$content_id);
    exit();

}



?>

<?php
include('server.php');
session_start();

if (isset($_GET['not_all'])){
    $id = $_GET['not_all'];

    $status = 'notallowed';
    $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
    $stmt->bind_param('si',$status,$id);
    $stmt->execute();

    header('location: ../admin_manage_users.php');

}
if (isset($_GET['allow'])){
    $id = $_GET['allow'];

    $status = 'allow';
    $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
    $stmt->bind_param('si',$status,$id);
    $stmt->execute();

    header('location: ../admin_manage_users.php');

}
?>
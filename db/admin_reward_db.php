<?php
session_start();
include('server.php');

// เพิ่มของรางวัล
if (isset($_POST['add_reward'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $point = $_POST['point_cost'];
    $stock = $_POST['stock'];
    $image = $_POST['image']; // กรณีใช้ URL

    $sql = "INSERT INTO rewards (name, description, image, point_cost, stock) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssii", $name, $desc, $image, $point, $stock);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "เพิ่มของรางวัลสำเร็จ";
    } else {
        $_SESSION['errors'] = "เกิดข้อผิดพลาด";
    }
    header('location: ../admin_manage_rewards.php');
}

// แก้ไขของรางวัล
if (isset($_POST['edit_reward'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $point = $_POST['point_cost'];
    $stock = $_POST['stock'];
    $image = $_POST['image'];

    $sql = "UPDATE rewards SET name=?, description=?, image=?, point_cost=?, stock=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssiii", $name, $desc, $image, $point, $stock, $id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "แก้ไขข้อมูลสำเร็จ";
    } else {
        $_SESSION['errors'] = "เกิดข้อผิดพลาด";
    }
    header('location: ../admin_manage_rewards.php');
}
?>
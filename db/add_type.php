<?php 
session_start();
include('server.php');

// --- ส่วนเพิ่มข้อมูล (Add) ---
if (isset($_POST['type_recy'])){
    $type = $_POST['type'];
    $price = $_POST['price'];
    $sell = $_POST['sell'];
    // รับค่าคะแนน (ถ้าไม่มีให้เป็น 1)
    $point = !empty($_POST['point_per_kg']) ? $_POST['point_per_kg'] : 1; 
    $promotion = $_POST['promotion'];
    $quantity = $_POST['quantity'];
    
    // เพิ่ม point_per_kg ลงใน Database
    $stmt = $conn->prepare("INSERT INTO type_recycle(type, price, sell, point_per_kg, promotion, quantity) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param('ssssss', $type, $price, $sell, $point, $promotion, $quantity);
    $stmt->execute();
    
    $_SESSION['success'] = "เพิ่มข้อมูลสำเร็จ";
    header('location: ../admin_manage_type.php');
}

// --- ส่วนแก้ไขข้อมูล (Edit) ---
if (isset($_POST['edit_type'])){
    $id = $_POST['id']; // รับ ID เพื่อใช้ระบุแถวที่จะแก้
    $type = $_POST['type'];
    $price = $_POST['price'];
    $sell = $_POST['sell'];
    // รับค่าคะแนน
    $point = !empty($_POST['point_per_kg']) ? $_POST['point_per_kg'] : 1;
    $promotion = $_POST['promotion'];
    $quantity = $_POST['quantity'];

    // แก้ไข SQL: อัปเดตทุกช่องรวมถึงชื่อ type และ point_per_kg โดยอ้างอิงจาก ID
    $stmt = $conn->prepare("UPDATE type_recycle SET type = ?, price = ?, sell = ?, point_per_kg = ?, promotion = ?, quantity = ? WHERE id = ?");
    $stmt->bind_param('sssssss', $type, $price, $sell, $point, $promotion, $quantity, $id);
    $stmt->execute();
    
    $_SESSION['success'] = "แก้ไขข้อมูลสำเร็จ";
    header('location: ../admin_manage_type.php');
}
?>
<?php
session_start();
include('server.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user']['id'];

    // อัปเดตสถานะเป็น 'sent' เฉพาะของ User คนนั้น
    $stmt = $conn->prepare("UPDATE recycle SET status = 'sent' WHERE id = ? AND user_id = ? AND status = 'wait'");
    $stmt->bind_param("ii", $id, $user_id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "ยืนยันการส่งขยะเรียบร้อย กรุณารอแอดมินตรวจสอบ";
    } else {
        $_SESSION['errors'] = "เกิดข้อผิดพลาด";
    }
}

header('location: ../recycle.php');
?>
<?php
session_start();
include('server.php');

if (isset($_POST['confirm_payment'])) {
    $id = $_POST['id'];
    $admin_slip_path = "";

    // 1. จัดการอัปโหลดรูปภาพสลิป
    if (!empty($_FILES['admin_slip']['name'])) {
        $file_tmp = $_FILES['admin_slip']['tmp_name'];
        $file_name = basename($_FILES['admin_slip']['name']);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($file_ext, $allowed)) {
            // ตั้งชื่อไฟล์ใหม่กันซ้ำ
            $new_name = "slip_" . time() . "_" . uniqid() . "." . $file_ext;
            $upload_dir = "../img/"; // ต้องสร้างโฟลเดอร์ img/slips ไว้ด้วย
            $upload_path = $upload_dir . $new_name;
            
            // Path ที่จะเก็บใน DB (ตัด ../ ออก)
            $db_path = "img/" . $new_name;

            if (move_uploaded_file($file_tmp, $upload_path)) {
                $admin_slip_path = $db_path;
            } else {
                $_SESSION['errors'] = "อัปโหลดรูปภาพไม่สำเร็จ";
                header('location: ../admin_manage_recycle.php');
                exit();
            }
        }
    }

    // 2. อัปเดตสถานะและบันทึก path รูปสลิป
    // ปรับสถานะเป็น 'completed' หรือ 'sell' ตามที่คุณใช้ (ในที่นี้ใช้ completed เพื่อสื่อว่าจบกระบวนการ)
    $sql = "UPDATE recycle SET status = 'completed', admin_slip = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $admin_slip_path, $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "ยืนยันการชำระเงินและแนบสลิปเรียบร้อย";
    } else {
        $_SESSION['errors'] = "เกิดข้อผิดพลาด: " . $conn->error;
    }

    header('location: ../admin_manage_recycle.php');
} else {
    // กรณีเข้าไฟล์นี้โดยตรงให้ดีดกลับ
    header('location: ../admin_manage_recycle.php');
}
?>
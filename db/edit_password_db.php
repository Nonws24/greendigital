<?php
session_start();
require_once('server.php');


if(isset($_POST['edit_password'])){
    $id_card = $_POST['id_card'];
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    
    $stmt = $conn->prepare('SELECT * FROM users WHERE id_card = ? limit 1');
    $stmt->bind_param('s',$id_card);
    $stmt->execute();
    $result = $stmt->get_result();
    $id_card_row = $result->fetch_all(MYSQLI_ASSOC);

    if ($result->num_rows === 0){
        $_SESSION['errors'] = 'ไม่มีผู้ใช้นี้ในระบบ';
        header('location: ../login.php');
    }
    if ($password !== $password2){
        $_SESSION['errors'] = 'รหัสผ่านทั้ง 2 ไม่ตรงกัน';
        header('location: ../edit_password.php');
    }

    if (strlen($password) < 6) {
        $_SESSION['errors'] = "รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร";
        
        header('location: ../edit_password.php');
        
    }

    // ตรวจสอบความยาวสูงสุด เช่น ไม่เกิน 20 ตัวอักษร
    if (strlen($password) > 20) {
        $_SESSION['errors'] = "รหัสผ่านต้องไม่เกิน 20 ตัวอักษร";
        
        header('location: ../edit_password.php');
    }

    if (preg_match('/[A-Z]/', $password) === 0) {
        $_SESSION['errors'] = "รหัสผ่านต้องมีพิมพ์ใหญ่อย่างน้อย 1 ตัว";
        header('location: ../edit_password.php');
    }


    $password_hash = password_hash($password,PASSWORD_DEFAULT);
    $stmt = $conn->prepare('UPDATE users SET password = ? WHERE id_card = ?');
    $stmt->bind_param('ss',$password_hash,$id_card);
    $stmt->execute();
    $_SESSION['success'] = 'แก้ไขรหัสผ่านสำเร็จ';
    header('location: ../index.php');  
}
?>
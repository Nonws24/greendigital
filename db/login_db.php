<?php 
include('server.php');
session_start();


if (isset($_POST['log_user'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s",$username);

    if ($stmt->execute()){
        $result = $stmt->get_result();
        $chack_user = $result->fetch_assoc();
    }
    
    if ($chack_user['status'] === 'notallowed') {
        $_SESSION['errors'] = 'ถูกระงับสิทธ์การใช้งาน';
        header('location:../login.php');
        exit();
    }

    if (!isset($chack_user)) {
        $_SESSION['errors'] = 'ไม่มีชื่อผู้ใช้นี้ กรุณาสมัครสมาชิก';
        header('location: ../login.php');
        exit();
    } 
    
    if(password_verify($password,$chack_user['password'])) {
        $_SESSION['user'] = $chack_user;
        $_SESSION['success'] = 'เข้าสู่ระบบสำเร็จ';
        if ($_SESSION['user']['role'] === 'admin'){
            header('location:../admin.php');
        } else {
            header('location: ../index.php');
        }
        
    } else {
        $_SESSION['errors'] = 'รหัสผ่านไม่ถูกต้อง';
        header('location: ../login.php');
    }
    
    
}
?>
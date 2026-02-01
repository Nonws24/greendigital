<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('server.php');
session_start();

if (isset($_POST['reg_user'])) {
    // print_r($_POST);

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $id_card = $_POST['id_card'];


    if (!empty($_FILES['profile']['name'])) {
        $file_tmp = $_FILES['profile']['tmp_name'];
        $file_name = basename($_FILES['profile']['name']);
        $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allow_type = ['png', 'jpg', 'jpeg', 'gif'];

        if ($_FILES['profile']['size'] > 5 * 1024 * 1024) {
            $_SESSION['errors'] =  'ขนาดไฟล์ใหญ่เกิน 5MB';
            if ($_SESSION['user']['role'] === 'admin') {
                header('location: ../admin_manage_users.php');
            } else {
                header('location: ../register.php');
            }
            exit();
        }
        if (!in_array($file_ext, $allow_type)) {
            $_SESSION['errors'] = 'ไม่รองรับไฟล์นี้';

            if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
                header('location: ../admin_manage_users.php');
            } else {
                header('location: ../register.php');
            }
            exit();
        } else {
            $location = '../profile/';
            $new_filename = 'profile' . time() . uniqid() . '.' . $file_ext;
            $new_file = $location . $new_filename;

            if (move_uploaded_file($file_tmp, $new_file)) {
                $real_filename = 'profile/' . $new_filename;
            }
        }
    }



    if (strlen($password) < 6) {
        $_SESSION['errors'] = "รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร";
        if ($_SESSION['user']['role'] === 'admin') {
            header('location: ../admin_manage_users.php');
            exit();
        } else {
            header('location: ../register.php');
            exit();
        }
    }

    // ตรวจสอบความยาวสูงสุด เช่น ไม่เกิน 20 ตัวอักษร
    if (strlen($password) > 20) {
        $_SESSION['errors'] = "รหัสผ่านต้องไม่เกิน 20 ตัวอักษร";
        if ($_SESSION['user']['role'] === 'admin') {
            header('location: ../admin_manage_users.php');
            exit();
        } else {
            header('location: ../register.php');
            exit();
        }
    }

    if (preg_match('/[A-Z]/', $password) === 0) {
        $_SESSION['errors'] = "รหัสผ่านต้องมีพิมพ์ใหญ่อย่างน้อย 1 ตัว";
        if ($_SESSION['user']['role'] === 'admin') {
            header('location: ../admin_manage_users.php');
            exit();
        } else {
            header('location: ../register.php');
            exit();
        }
    }

    if ($password !== $password_confirm) {
        $_SESSION['errors'] = "รหัสผ่านทั้งสองไม่ตรงกัน";
        if ($_SESSION['user']['role'] === 'admin') {
            header('location: ../admin_manage_users.php');
            exit();
        } else {
            header('location: ../register.php');
            exit();
        }
    }
    $stmt = $conn->prepare('SELECT * FROM users WHERE email = ? or username = ? ');
    $stmt->bind_param("ss", $email, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $chack_user = $result->fetch_assoc();

    if ($email === $chack_user['email']) {
        $_SESSION['errors'] = "Email นี้ถูกใช้สมัครไปแล้ว";
        if ($_SESSION['user']['role'] === 'admin') {
            header('location: ../admin_manage_users.php');
            exit();
        } else {
            header('location: ../register.php');
            exit();
        }
    }
    if ($username === $chack_user['username']) {
        $_SESSION['errors'] = "Username นี้ถูกใช้สมัครไปแล้ว";
        if ($_SESSION['user']['role'] === 'admin') {
            header('location: ../admin_manage_users.php');
            exit();
        } else {
            header('location: ../register.php');
            exit();
        }
    }

    


    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    if (!empty($role)) {
        if (isset($real_filename)) {
            $stmt_adduser = $conn->prepare('INSERT INTO users(username,password,fullname,email,role,profile,id_card) VALUES (?,?,?,?,?,?,?)');
            $stmt_adduser->bind_param("sssssss", $username, $password_hash, $fullname, $email, $role,$real_filename,$id_card);
        } else {
            $stmt_adduser = $conn->prepare('INSERT INTO users(username,password,fullname,email,role,id_card) VALUES (?,?,?,?,?,?)');
            $stmt_adduser->bind_param("ssssss", $username, $password_hash, $fullname, $email, $role,$id_card);
        }
    } else {
        if(isset($real_filename)){
            $stmt_adduser = $conn->prepare('INSERT INTO users(username,password,fullname,email,profile,id_card) VALUES (?,?,?,?,?,?)');
            $stmt_adduser->bind_param("ssssss", $username, $password_hash, $fullname, $email,$real_filename,$id_card);
        }else{
            $stmt_adduser = $conn->prepare('INSERT INTO users(username,password,fullname,email,id_card) VALUES (?,?,?,?,?)');
            $stmt_adduser->bind_param("sssss", $username, $password_hash, $fullname, $email, $id_card);
        }
        
    }

    $stmt_adduser->execute();

    $_SESSION['success'] = 'สมัครสมาชิกสำเร็จ';
    if ($_SESSION['user']['role'] === 'admin') {
        header('location: ../admin_manage_users.php');
        exit();
    } else {
        header('location: ../register.php');
        exit();
    }
}

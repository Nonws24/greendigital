<?php
include('server.php');
session_start();

if (isset($_POST['edit_user'])) {
    $id = $_POST['id'];
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $fullname = trim($_POST['fullname']);
    $role = $_POST['role'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $id_card = $_POST['id_card'];
    if (!empty($password)) {
        if ($password !== $password_confirm) {
            $_SESSION['errors'] = 'รหัสผ่านทั้ง 2 ไม่ตรงกัน';
            if($_SESSION['user']['role'] === 'admin'){
                header('location: ../admin_manage_users.php' . '?edit=' . $id);
            } else {
                header('location: ../edit_user.php');
            }
            exit();
        }
        if (strlen($password) < 6) {
            $_SESSION['errors'] = 'รหัสผ่านต้องมี 6-20 ตัวอักษร';
            if($_SESSION['user']['role'] === 'admin'){
                header('location: ../admin_manage_users.php' . '?edit=' . $id);
            } else {
                header('location: ../edit_user.php');
            }
            exit();
        }
        if (strlen($password) > 20) {
            $_SESSION['errors'] = 'รหัสผ่านต้องมี 6-20 ตัวอักษร';
            if($_SESSION['user']['role'] === 'admin'){
                header('location: ../admin_manage_users.php' . '?edit=' . $id);
            } else {
                header('location: ../edit_user.php');
            }
            exit();
        }

        $password_hash = password_hash($password, PASSWORD_DEFAULT);
    }

    if (!empty($_FILES['profile']['name'])) {
        $filetmp = $_FILES['profile']['tmp_name'];
        $filename = basename($_FILES['profile']['name']);
        $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $all_type = ['png', 'jpg', 'jpeg', 'gif'];

        if (!in_array($file_ext, $all_type)) {
            $_SESSION['errors'] = 'ไม่รองรับไฟล์ชนิดนี้';
            if($_SESSION['user']['role'] === 'admin'){
                header('location: ../admin_manage_users.php' . '?edit=' . $id);
            } else {
                header('location: ../edit_user.php');
            }
            exit();
        } else {

            $filelocation = '../profile/';
            $new_filename = 'profile' . time() . uniqid() . '.' . $file_ext;
            $newfile_location = $filelocation . $new_filename;

            if (move_uploaded_file($filetmp, $newfile_location)) {
                $realfile_location = 'profile/' . $new_filename;
            } else {
                $_SESSION['errors'] = "อัพโหลดไฟล์ไม่สำเร็จ";
                if($_SESSION['user']['role'] === 'admin'){
                    header('location: ../admin_manage_users.php' . '?edit=' . $id);
                } else {
                    header('location: ../edit_user.php');
                }
                exit();
            }
        }
    }

    if (empty($password)) {
        if (isset($realfile_location)) {
            $stmt = $conn->prepare('UPDATE users SET username = ?, email = ?, fullname = ?, role = ?, profile = ?, id_card = ?  WHERE id = ?');
            $stmt->bind_param('ssssssi', $username, $email, $fullname, $role, $realfile_location,$id_card, $id);
        } else {
            $stmt = $conn->prepare('UPDATE users SET username = ?, email = ?, fullname = ?, role = ?, id_card = ? WHERE id = ?');
            $stmt->bind_param('sssssi', $username, $email, $fullname, $role,$id_card, $id);
        }
    } else {
        if (isset($realfile_location)) {
            $stmt = $conn->prepare('UPDATE users SET username = ?, email = ?, fullname = ?, role = ?, password = ?,profile = ?, id_card = ? WHERE id = ?');
            $stmt->bind_param('sssssssi', $username, $email, $fullname, $role, $password_hash, $realfile_location,$id_card, $id);
        } else {
            $stmt = $conn->prepare('UPDATE users SET username = ?, email = ?, fullname = ?, role = ?, password = ? , id_card = ? WHERE id = ?');
            $stmt->bind_param('ssssssi', $username, $email, $fullname, $role, $password_hash,$id_card, $id);
        }
    }

    $stmt->execute();

    $_SESSION['success'] = 'แก้ไขข้อมูลสำเร็จ';
    if($_SESSION['user']['role'] === 'admin'){
        header('location: ../admin_manage_users.php' . '?edit=' . $id);
    } else {
        header('location: ../edit_user.php');
    }
    exit();
}

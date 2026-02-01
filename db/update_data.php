<?php
session_start();
include('server.php');

if (isset($_POST['recycle'])){
    print_r($_POST);
    $id = $_POST['id'];
    $type = $_POST['type'];
    $quantity = $_POST['quantity'];
    $unit = $_POST['unit'];
    $date = $_POST['date'];
    $details = $_POST['details'];
    print_r($_FILES);


    if((!empty($_FILES['recycle']['name']))){
        $file_tmp = $_FILES['recycle']['tmp_name'];
        $file_basename = basename($_FILES['recycle']['name']);
        $file_ext = strtolower(pathinfo($file_basename,PATHINFO_EXTENSION));
        $allow_type = ['png','jpg','jpeg'];
        
        if (!in_array($file_ext,$allow_type)){
            $_SESSION['errors'] = "ไม่รองรับชนิดไฟล์นี้";
            header('location: ../admin_manage_recycle.php');
            exit();
        } else {
            $location = "../img/";
            $new_name = 'recycle'.time().uniqid().'.'.$file_ext;
            $newfile = $location.$new_name;

            if (move_uploaded_file($file_tmp , $newfile)){
                $real_location = "img/".$new_name;
            }
        }
    }

    if (isset($real_location)){
         $stmt = $conn->prepare('UPDATE recycle SET image = ?, type = ?,quantity =?,unit = ?,date = ?,details =? WHERE id = ?');
            $stmt->bind_param('sssssss',$real_location,$type,$quantity,$unit,$date,$details,$id);
            $stmt->execute();
            $_SESSION['success'] = "แก้ไขข้อมูลสำเร็จ ✅";
            header('location: ../admin_manage_recycle.php');
    } else {
        $stmt = $conn->prepare('UPDATE recycle SET type = ?,quantity =?,unit = ?,date = ?,details =? WHERE id = ?');
    $stmt->bind_param('ssssss',$type,$quantity,$unit,$date,$details,$id);
    $stmt->execute();
    $_SESSION['success'] = "แก้ไขข้อมูลสำเร็จ ✅";
    header('location: ../admin_manage_recycle.php');
    }
    
}


if (isset($_POST['power'])){
    if ($_POST['type'] ==="ไฟฟ้า") {
        $user_id = $_POST['user_id']; // ต้องแน่ใจว่ามีค่า
        // $section = $_POST['section'];
        $type = $_POST['type'];
        $date = $_POST['date'];
        $detil = $_POST['details'];
        $quantity = $_POST['quantity'];
        $hours = $_POST['hours'];
        $unit = $_POST['unit'];

        print_r($_POST);
        
        $sum = $quantity *  $hours;
        $total1 = $sum / 1000;
        $total2 = $total1 * $unit;

        echo $total2;

        $stmt = $conn->prepare('UPDATE data_elec SET type = ? , date = ? , details = ?,quantity = ? , hours = ? , unit = ?, sum_power = ? WHERE id = ?');
        $stmt->bind_param('ssssssss',  $type, $date, $detil, $quantity, $hours, $unit, $total2 , $user_id);
        $stmt->execute();
        $_SESSION['success'] = 'เพ่ิมข้อมูลสำเร็จ';
        header('location: ../admin_manage_data.php');

    }

    if ($_POST['type'] ==="น้ำ"){
        $user_id = $_POST['user_id']; // ต้องแน่ใจว่ามีค่า
        // $section = $_POST['section'];
        $type = $_POST['type'];
        $date = $_POST['date'];
        $detil = $_POST['details'];
        $quantity = $_POST['quantity'];
        $unit = $_POST['unit'];
        print_r($_POST);

        $sum_water = $quantity * $unit;
        
    


        $stmt = $conn->prepare('UPDATE data_elec SET type = ? ,date = ?, details =?, quantity = ? ,unit =?, sum_power =? WHERE id = ?  ');
        $stmt->bind_param('sssssss', $type, $date, $detil, $quantity, $unit, $sum_water, $user_id);
        $stmt->execute();
        $_SESSION['success'] = 'เพ่ิมข้อมูลสำเร็จ';
        header('location: ../admin_manage_data.php');
    }

}


?>
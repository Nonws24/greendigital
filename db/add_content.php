<?php
include('server.php');
session_start();


if (isset($_POST['add_content'])) {
    $content_name = $_POST['content_name'];
    $content_info = $_POST['content_info'];
    $user_id = $_SESSION['user']['id'] ;
    $point = $_POST['point'];

    if (isset($_FILES['file_img'])) {
        $file_img_tmp = $_FILES['file_img']['tmp_name'];
        $filename = basename($_FILES['file_img']['name']);
        $fileext = strtolower(pathinfo($_FILES['file_img']['name'], PATHINFO_EXTENSION));
        $allowfile = ['png', 'jpg', 'jpeg', 'gif'];

        if (!in_array($fileext, $allowfile)) {
            $_SESSION['errors'] = 'ไม่รองรับไฟล์รูปภาพนี้';
            header('location: ../admin_manage_content.php');
            exit();
        } else {
            $img_location = "../img/";
            $new_imgfilename = 'img' . time() . uniqid() . '.' . $fileext;
            $filelocation_add = $img_location . $new_imgfilename;

            if (move_uploaded_file($file_img_tmp, $filelocation_add)) {
                $realfilelocation = 'img/' . $new_imgfilename;
            }
        }
    }

    if (!empty($_FILES['file_pdf']['name'])) {
        $file_pdf_tmp = $_FILES['file_pdf']['tmp_name'];
        $file_pdf_name = basename($_FILES['file_pdf']['name']);
        $file_pdf_ext = strtolower(pathinfo($_FILES['file_pdf']['name'], PATHINFO_EXTENSION));
        $allow_pdf_file = ['pdf'];

        if (!in_array($file_pdf_ext, $allow_pdf_file)) {
            $_SESSION['errors'] = 'ไม่รองรับไฟล์ PDF นี้';
            header('location: ../admin_manage_content.php');
            exit();
        } else {
            $pdf_location = "../pdf/";
            $new_pdffilename = 'pdf' . time() . uniqid() . '.' . $file_pdf_ext;
            $file_pdf_location_add = $pdf_location . $new_pdffilename;

            if (move_uploaded_file($file_pdf_tmp, $file_pdf_location_add)) {
                $realfile_pdf_location = 'pdf/' . $new_pdffilename;
            }
        }
    }
    print_r($_FILES);
    print_r($_POST);

    if (isset($realfile_pdf_location)) {
        $stmt = $conn->prepare('INSERT INTO content(user_id,content_name,content_info,con_link,con_img,point) VALUES (?,?,?,?,?,?)');
        $stmt->bind_param("ssssss",$user_id,$content_name, $content_info, $realfile_pdf_location, $realfilelocation,$point);

    } else {
        $stmt = $conn->prepare('INSERT INTO content(user_id,content_name,content_info,con_img,point) VALUES (?,?,?,?,?)');
        $stmt->bind_param("sssss",$user_id, $content_name, $content_info, $realfilelocation,$point);
    }
    $stmt->execute();

    $_SESSION['success'] = "อัพโหลดไฟล์สำเร็จ";
    header('location: ../admin_manage_content.php');
}

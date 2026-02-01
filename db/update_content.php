<?php 
include('server.php');
session_start();

if (isset($_POST['edit_content'])) {
    $content_name = $_POST['content_name'];
    $content_info = $_POST['content_info'];
    $show_strat = $_POST['show_strat'];
    $show_end = $_POST['show_end'];
    $point = $_POST['point'];

    $show_strat = str_replace('T',' ',$show_strat);
    $show_end = str_replace('T',' ',$show_end);

   $id = $_POST['id'];
   $s = "";
   $prepare = [];
   $bind_param = [];
    if (isset($_FILES['file_img']) && $_FILES['file_img']['error'] === UPLOAD_ERR_OK) {
        $file_img_tmp = $_FILES['file_img']['tmp_name'];
        $filename = basename($_FILES['file_img']['name']);
        $fileext = strtolower(pathinfo($_FILES['file_img']['name'], PATHINFO_EXTENSION));
        $allowfile = ['png','jpg','jpeg','gif'];
    
        if (!in_array($fileext, $allowfile)) {
            $_SESSION['errors'] = 'ไม่รองรับไฟล์รูปภาพนี้';
            header('location: ../admin_manage_content.php');
            exit();
            
        } else {
            $img_location = "../img/";
            $new_imgfilename = 'img'.time().uniqid().'.'.$fileext;
            $filelocation_add = $img_location.$new_imgfilename;
    
            if (move_uploaded_file($file_img_tmp, $filelocation_add)) {
                $realfilelocation = 'img/'.$new_imgfilename;
                $s .= 's';
                $prepare[] = 'con_img = ?';
                $bind_param[] = $realfilelocation;
            } else {
                $_SESSION['errors'] = 'อัพโหลดไฟล์ไม่สำเร็จ';
            }
            
        }
    }
    
    if (isset($_FILES['file_pdf']) && $_FILES['file_pdf']['error'] === UPLOAD_ERR_OK) {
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
            $new_pdffilename = 'pdf'.time().uniqid().'.'.$file_pdf_ext;
            $file_pdf_location_add = $pdf_location.$new_pdffilename;
    
            if (move_uploaded_file($file_pdf_tmp, $file_pdf_location_add)) {
                $realfile_pdf_location = 'pdf/'.$new_pdffilename;
                $s .= 's';
                $prepare[] = 'con_pdf = ?';
                $bind_param[] = $realfile_pdf_location; 
            }
        }
    }
    if (!empty($content_name)){
        $s .= "s";
        $prepare[] = "content_name = ?";
        $bind_param[] = $content_name;
    }
    if (!empty($content_info)){
        $s .= "s";
        $prepare[] = "content_info = ?";
        $bind_param[] = $content_info;
    }
    if (!empty($show_strat)){
        $s .= "s";
        $prepare[] = "show_start = ?";
        $bind_param[] = $show_strat;
    }
    if (!empty($show_end)){
        $s .= "s";
        $prepare[] = "show_end = ?";
        $bind_param[] = $show_end;
    }
    if (!empty($point)){
        $s .= "s";
        $prepare[] = "point = ?";
        $bind_param[] = $point;
    }

    $sql = 'UPDATE content ';
    if (count($prepare) > 0){
        $sql .= ' SET '.implode( ",",$prepare).' WHERE id = ?';
        $s .= 'i';
    }
    $stmt = $conn->prepare($sql);
    if (count($bind_param) > 0 ){
        $bind_param[] = $id ;
        $stmt->bind_param($s, ...$bind_param);
    }
    $stmt->execute();

    $_SESSION['success'] = "อัพโหลดไฟล์สำเร็จ";
    header('location: ../admin_manage_content.php');  
}
?>
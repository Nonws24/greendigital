<?php
session_start();
include('server.php');


if (isset($_POST['reg_cont'])) {
    $content_id   = $_POST['view_id'];
    $fullname         = trim($_POST['fullname']);
    $address      = trim($_POST['address']);
    $phone_number = trim($_POST['phone_number']);
    $note         = trim($_POST['note']);


    $stmt_content = $conn->prepare('SELECT * FROM content WHERE id = ? LIMIT 1');
    $stmt_content->bind_param('s',$content_id);
    $stmt_content->execute();
    $result_contant = $stmt_content->get_result();
    $content = $result_contant->fetch_assoc();      


    $stmt_chk = $conn->prepare("SELECT * FROM register_content WHERE content_id  = ? AND fullname = ?");
    $stmt_chk->bind_param("is", $content_id, $fullname );
    $stmt_chk->execute();
    $result = $stmt_chk->get_result();

        if($result->num_rows > 0) {
            $_SESSION['errors'] = "คุณได้ลงทะเบียนนี้ไปแล้ว";
            header('location: ../view_content.php?view_id='.$content_id);
            exit();
    }

    $stmt = $conn->prepare("INSERT INTO register_content(content_id, fullname, address, phone_number, note) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $content_id, $fullname, $address, $phone_number, $note);
    
    if($stmt->execute()){
        $stmt_content = $conn->prepare('SELECT * FROM content WHERE id = ? LIMIT 1');
        $stmt_content->bind_param('s',$content_id);
        $stmt_content->execute();
        $result_contant = $stmt_content->get_result();
        $content = $result_contant->fetch_assoc();

        $stmt_save = $conn->prepare('UPDATE users SET points = points + ? WHERE id = ?');
        $stmt_save->bind_param('ss',$content['point'],$_SESSION['user']['id']);
        $stmt_save->execute();
    }

    $_SESSION['success'] = "ลงทะเบียนสำเร็จ";
    header('location: ../view_content.php?view_id='.$content_id);
    exit();

}



?>

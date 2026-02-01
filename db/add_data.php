<?php 
session_start();
include('server.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// --- ส่วนบันทึกค่าไฟ ---
if (isset($_POST['power'])) {
    $user_id = $_SESSION['user']['id']; 
    $section = $_POST['section'];
    $type = $_POST['type']; // 'ไฟฟ้า'
    $date = $_POST['date'];
    $detil = $_POST['details'];
    $quantity = $_POST['quantity'];
    $hours = $_POST['hours'];
    $unit = $_POST['unit'];

    // 1. คำนวณค่าไฟปัจจุบัน
    $sum = $quantity * $hours;
    $total1 = $sum / 1000;
    $total2 = $total1 * $unit; // ราคาปัจจุบัน

    // 2. ดึงข้อมูล "ค่าไฟ" ล่าสุดก่อนวันที่บันทึก
    $stmt_prev = $conn->prepare("SELECT sum_power FROM data_elec WHERE user_id = ? AND type = ? ORDER BY id DESC LIMIT 1");
    $stmt_prev->bind_param("is", $user_id, $type);
    $stmt_prev->execute();
    $result_prev = $stmt_prev->get_result();
    $prev_data = $result_prev->fetch_assoc();
    echo $total2;
    echo $prev_data['sum_power'];

    if($total2 < $prev_data['sum_power']){
        $save = $prev_data['sum_power'] - $total2;
    } else {
        $save = 0;
    }

    // 3. บันทึกข้อมูล
    $stmt = $conn->prepare('INSERT INTO data_elec(user_id, section, type, date, details, quantity, hours, unit, sum_power,save) VALUES (?,?,?,?,?,?,?,?,?,?)');
    $stmt->bind_param('ssssssssss', $user_id, $section, $type, $date, $detil, $quantity, $hours, $unit, $total2,$save);
    
    if ($stmt->execute()) {
        
    } else {
        $_SESSION['errors'] = 'เกิดข้อผิดพลาดในการบันทึก';
    }
    
    header('location: ../utility.php');
}

// --- ส่วนบันทึกค่าน้ำ ---
if (isset($_POST['water'])){
    $user_id = $_SESSION['user']['id'];
    $section = $_POST['section'];
    $type = $_POST['type']; // 'น้ำ'
    $date = $_POST['date'];
    $detil = $_POST['details'];
    $quantity = $_POST['quantity'];
    $unit = $_POST['unit'];
    
    // 1. คำนวณค่าน้ำ
    $sum_water = $quantity * $unit; 
    
    // 2. ดึงข้อมูลเก่า
    $stmt_prev = $conn->prepare("SELECT sum_power FROM data_elec WHERE user_id = ? AND type = ?  ORDER BY id DESC LIMIT 1");
    $stmt_prev->bind_param("is", $user_id, $type);
    $stmt_prev->execute();
    $result_prev = $stmt_prev->get_result();
    $prev_data = $result_prev->fetch_assoc();

    if($sum_water < $prev_data['sum_power']){
        $save = $prev_data['sum_power'] - $sum_water;
    } else {
        $save = 0;
    }

    // 3. บันทึกข้อมูล
    $stmt = $conn->prepare('INSERT INTO data_elec(user_id, section, type, date, details, quantity, unit, sum_power,save) VALUES (?,?,?,?,?,?,?,?,?)');
    $stmt->bind_param('sssssssss', $user_id, $section, $type, $date, $detil, $quantity, $unit, $sum_water,$save);
    
    if ($stmt->execute()) {
        $msg = "บันทึกสำเร็จ!";

        
    } else {
        $_SESSION['errors'] = 'เกิดข้อผิดพลาดในการบันทึก';
    }

    header('location: ../utility.php');
}

// --- ส่วนรีไซเคิล (คงเดิม) ---
if(isset($_POST['recycle'])){
    $user_id = $_SESSION['user']['id'];
    $type = $_POST['type'];
    $date = $_POST['date'];
    $detil = $_POST['details'];
    $quantity = $_POST['quantity'];
    
    $real_file_location = ''; 
    if (!empty($_FILES['recycle_img']['name'])){
        $file_tmp = $_FILES['recycle_img']['tmp_name'];
        $file_dasename = basename($_FILES['recycle_img']['name']);
        $file_ext = strtolower(pathinfo($file_dasename,PATHINFO_EXTENSION));
        $allow_type = ['png','jpg','jpeg'];

        if (in_array($file_ext,$allow_type)){
            $location = '../img/';
            $new_name = 'recycle'.time().uniqid().'.'.$file_ext;
            $new_filelocation = $location.$new_name;

            if (move_uploaded_file($file_tmp,$new_filelocation)){
                $real_file_location = 'img/'.$new_name;
            }
        }
    }

    $stmt_type = $conn->prepare('SELECT * FROM type_recycle WHERE type = ? limit 1');
    $stmt_type->bind_param("s",$type);
    $stmt_type->execute();
    $result = $stmt_type->get_result();
    $type_recy = $result->fetch_assoc();
    
    $point_rate = isset($type_recy['point_per_kg']) ? $type_recy['point_per_kg'] : 1;

    if ($quantity >= $type_recy['quantity']){
        $calc_quantity = $quantity + $type_recy['promotion'];
    } else {
        $calc_quantity = $quantity;
    }

    $sum = $calc_quantity * $type_recy['price'];
    $sell = $calc_quantity * $type_recy['sell'];
    $unit = $type_recy['price'];

    $points_earned = floor($quantity * $point_rate); 

    $stmt = $conn->prepare('INSERT INTO recycle(user_id, image, type, date, details, quantity, unit, sum_recycle, sell, points_earned) VALUES (?,?,?,?,?,?,?,?,?,?)');
    $stmt->bind_param('ssssssssdi', $user_id, $real_file_location, $type, $date, $detil, $quantity, $unit, $sum, $sell, $points_earned);
    
    if($stmt->execute()){
        $stmt_update_user = $conn->prepare("UPDATE users SET points = points + ? WHERE id = ?");
        $stmt_update_user->bind_param("ii", $points_earned, $user_id);
        $stmt_update_user->execute();

        $_SESSION['success'] = "เพิ่มข้อมูลสำเร็จ ได้รับ $points_earned คะแนน!";
    } else {
        $_SESSION['errors'] = "เกิดข้อผิดพลาด: " . $conn->error;
    }

    header('location: ../recycle.php');
}
?>
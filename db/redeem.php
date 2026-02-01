<?php
session_start();
include('server.php');

if (isset($_POST['redeem_submit'])) {
    $user_id = $_SESSION['user']['id'];
    $reward_id = $_POST['reward_id'];
    $point_cost = $_POST['point_cost'];

    // 1. เช็คคะแนนปัจจุบันอีกครั้ง (กันพลาด)
    $stmt_check = $conn->prepare("SELECT points FROM users WHERE id = ?");
    $stmt_check->bind_param('i', $user_id);
    $stmt_check->execute();
    $res = $stmt_check->get_result();
    $user = $res->fetch_assoc();

    if ($user['points'] >= $point_cost) {
        
        // 2. เช็คสต็อกของรางวัล
        $stmt_stock = $conn->prepare("SELECT stock, name FROM rewards WHERE id = ?");
        $stmt_stock->bind_param('i', $reward_id);
        $stmt_stock->execute();
        $res_stock = $stmt_stock->get_result();
        $reward = $res_stock->fetch_assoc();

        if ($reward['stock'] > 0) {
            // เริ่ม Transaction (เพื่อความปลอดภัยของข้อมูล)
            $conn->begin_transaction();

            try {
                // A. หักคะแนน User
                $stmt_deduct = $conn->prepare("UPDATE users SET points = points - ? WHERE id = ?");
                $stmt_deduct->bind_param('ii', $point_cost, $user_id);
                $stmt_deduct->execute();

                // B. ลดสต็อกของรางวัล
                $stmt_cut_stock = $conn->prepare("UPDATE rewards SET stock = stock - 1 WHERE id = ?");
                $stmt_cut_stock->bind_param('i', $reward_id);
                $stmt_cut_stock->execute();

                // C. บันทึกประวัติ
                $stmt_hist = $conn->prepare("INSERT INTO history_redeem (user_id, reward_id, reward_name, point_used, status) VALUES (?, ?, ?, ?, 'pending')");
                $stmt_hist->bind_param('iisi', $user_id, $reward_id, $reward['name'], $point_cost);
                $stmt_hist->execute();

                // ยืนยัน Transaction
                $conn->commit();

                $_SESSION['success'] = "แลกของรางวัลสำเร็จ! กรุณาติดต่อเจ้าหน้าที่เพื่อรับของ";
            } catch (Exception $e) {
                $conn->rollback();
                $_SESSION['errors'] = "เกิดข้อผิดพลาดในการบันทึกข้อมูล";
            }
        } else {
            $_SESSION['errors'] = "เสียใจด้วย ของรางวัลหมดแล้ว";
        }

    } else {
        $_SESSION['errors'] = "คะแนนสะสมของคุณไม่เพียงพอ";
    }

    header('location: ../rewards.php');
} else {
    header('location: ../rewards.php');
}
?>
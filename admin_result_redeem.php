<?php
include('db/server.php');
session_start();

if ($_SESSION['user']['role'] !== "admin") {
    header('location: login.php');
}

// อัปเดตสถานะ
if (isset($_GET['complete_id'])) {
    $id = $_GET['complete_id'];
    $stmt = $conn->prepare("UPDATE history_redeem SET status = 'completed' WHERE id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        $_SESSION['success'] = "ดำเนินการเรียบร้อย (มอบของรางวัลแล้ว)";
    }
    header('location: admin_result_redeem.php');
}

// ดึงข้อมูลการแลก
$sql = "SELECT h.*, u.username, u.fullname 
        FROM history_redeem h 
        JOIN users u ON h.user_id = u.id 
        ORDER BY h.date_redeem DESC";
$result = $conn->query($sql);
$redeem_list = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายงานการแลกของรางวัล - Admin</title>
    <?php include('_linkcss.php') ?>
</head>
<body>
    <div class="d-flex">
        <?php include("_sildbar_admin.php") ?>
        <div class="main-display w-100">
            <a id="sidebarBtn" class="sidebar-btn me-3"> 〈 </a>
            <?php include("_header_admin.php") ?>

            <div class="container">
                <h1>รายการขอแลกของรางวัล 🎁</h1>
                <?php include('_alert.php') ?>

                <div class="card mt-3 p-3">
                    <table class="table text-center table-hover">
                        <thead>
                            <tr>
                                <th>วันที่/เวลา</th>
                                <th>ผู้ใช้งาน</th>
                                <th>ของรางวัล</th>
                                <th>คะแนนที่ใช้</th>
                                <th>สถานะ</th>
                                <th>จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($redeem_list as $row): ?>
                            <tr>
                                <td><?= $row['date_redeem'] ?></td>
                                <td><?= $row['fullname'] ?> <br> <small class="text-muted">(<?= $row['username'] ?>)</small></td>
                                <td class="text-success fw-bold"><?= $row['reward_name'] ?></td>
                                <td><?= $row['point_used'] ?></td>
                                <td>
                                    <?php if($row['status'] == 'pending'): ?>
                                        <span class="badge bg-warning text-dark">รอดำเนินการ</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">สำเร็จ</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($row['status'] == 'pending'): ?>
                                        <a onclick="return confirm('ยืนยันว่าได้มอบของรางวัลให้ผู้ใช้แล้ว?')" 
                                           href="?complete_id=<?= $row['id'] ?>" 
                                           class="btn btn-primary btn-sm">✔ มอบของรางวัล</a>
                                    <?php else: ?>
                                        <button class="btn btn-secondary btn-sm" disabled>ดำเนินการแล้ว</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
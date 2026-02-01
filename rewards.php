<?php
session_start();
include('db/server.php');

if (!isset($_SESSION['user']['username'])) {
    header('location: login.php');
}

$user_id = $_SESSION['user']['id'];

// 1. ดึงคะแนนล่าสุดของ User
$stmt_user = $conn->prepare("SELECT points FROM users WHERE id = ?");
$stmt_user->bind_param('i', $user_id);
$stmt_user->execute();
$res_user = $stmt_user->get_result();
$user_data = $res_user->fetch_assoc();
$my_points = $user_data['points'] ?? 0;

// 2. ดึงรายการของรางวัล
$stmt_rewards = $conn->prepare("SELECT * FROM rewards WHERE stock > 0 ORDER BY point_cost ASC");
$stmt_rewards->execute();
$result_rewards = $stmt_rewards->get_result();
$rewards = $result_rewards->fetch_all(MYSQLI_ASSOC);

// 3. [ใหม่] ดึงประวัติการแลกของ User คนนี้ เพื่อเอามาเช็คสถานะ
$stmt_history = $conn->prepare("SELECT reward_id, status FROM history_redeem WHERE user_id = ?");
$stmt_history->bind_param('i', $user_id);
$stmt_history->execute();
$res_history = $stmt_history->get_result();

// สร้าง Array เก็บไว้เช็ค (Key = reward_id, Value = status)
$my_redemptions = [];
while ($row = $res_history->fetch_assoc()) {
    $my_redemptions[$row['reward_id']] = $row['status'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แลกของรางวัล - Green Digital</title>
    <?php include('_linkcss.php') ?>
    <style>
        .reward-card {
            transition: transform 0.2s;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        .reward-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }
        .point-display {
            background: linear-gradient(135deg, #FFD700 0%, #FDB931 100%);
            color: #333;
            border-radius: 15px;
        }
        .img-reward {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <?php include("_sildbar_user.php") ?>
        <div class="main-display w-100">
            <a id="sidebarBtn" class="sidebar-btn me-3"> 〈 </a>
            <?php include("_header_user.php") ?>

            <div class="container mt-4">
                <?php include('_alert.php'); ?>

                <div class="p-4 mb-4 shadow-sm point-display d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">คะแนนสะสมของคุณ</h4>
                        <h1 class="fw-bold display-4">💎 <?= number_format($my_points) ?></h1>
                    </div>
                    <div class="text-end">
                        <small>สะสมแต้มจากการรีไซเคิล</small><br>
                        <a href="recycle.php" class="btn btn-dark mt-2">ไปหน้ารีไซเคิล</a>
                    </div>
                </div>

                <h3 class="mb-3 border-bottom pb-2">🎁 ของรางวัลที่แลกได้</h3>

                <div class="row">
                    <?php if (count($rewards) > 0) : ?>
                        <?php foreach ($rewards as $item) : ?>
                            <?php 
                                // เช็คว่าคะแนนพอไหม
                                $can_redeem = ($my_points >= $item['point_cost']);
                                
                                // [ใหม่] เช็คว่า User เคยแลกชิ้นนี้ไปหรือยัง?
                                $is_redeemed = array_key_exists($item['id'], $my_redemptions);
                                $redeem_status = $is_redeemed ? $my_redemptions[$item['id']] : null;
                            ?>
                            <div class="col-md-4 mb-4">
                                <div class="card h-100 shadow-sm reward-card">
                                    <img src="<?= $item['image'] ?>" class="card-img-top img-reward" alt="<?= $item['name'] ?>">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title"><?= $item['name'] ?></h5>
                                        <p class="card-text text-muted small"><?= $item['description'] ?></p>
                                        <div class="mt-auto">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <span class="badge bg-warning text-dark fs-6">💎 <?= $item['point_cost'] ?> คะแนน</span>
                                                <small class="text-muted">เหลือ <?= $item['stock'] ?> ชิ้น</small>
                                            </div>
                                            
                                            <?php if ($is_redeemed) : ?>
                                                <div class="d-grid gap-2">
                                                    <?php if ($redeem_status == 'pending') : ?>
                                                        <button class="btn btn-warning disabled" style="opacity: 0.8;">
                                                            🕒 รอดำเนินการ
                                                        </button>
                                                    <?php elseif ($redeem_status == 'completed') : ?>
                                                        <button class="btn btn-success disabled" style="opacity: 0.8;">
                                                            ✅ ได้รับของแล้ว
                                                        </button>
                                                    <?php else : ?>
                                                        <button class="btn btn-secondary disabled">
                                                            แลกแล้ว
                                                        </button>
                                                    <?php endif; ?>
                                                </div>

                                            <?php else : ?>
                                                <?php 
                                                    $btn_class = $can_redeem ? "btn-success" : "btn-secondary disabled";
                                                    $btn_text = $can_redeem ? "แลกทันที" : "คะแนนไม่พอ";
                                                ?>
                                                <form action="db/redeem.php" method="POST" onsubmit="return confirm('คุณต้องการแลก <?= $item['name'] ?> ใช่หรือไม่?');">
                                                    <input type="hidden" name="reward_id" value="<?= $item['id'] ?>">
                                                    <input type="hidden" name="point_cost" value="<?= $item['point_cost'] ?>">
                                                    <button type="submit" name="redeem_submit" class="btn <?= $btn_class ?> w-100" <?= (!$can_redeem) ? 'disabled' : '' ?>>
                                                        <?= $btn_text ?>
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div class="col-12 text-center py-5 text-muted">
                            <h3>ยังไม่มีของรางวัลในขณะนี้</h3>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <footer class="card text-center p-3 mt-4">
                &copy; วิทยาลัยการอาชีพเวียงสระ
            </footer>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
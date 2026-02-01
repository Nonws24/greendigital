<?php
session_start();
include('db/server.php');




if (isset($_GET['view_id'])) {
    $view_id = $_GET['view_id'];

    $stmt = $conn->prepare('SELECT * FROM content WHERE id = ?');

    $stmt->bind_param("i", $view_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $content = $result->fetch_assoc();
}


$stmt_user = $conn->prepare('SELECT points FROM users WHERE id = ?');
$stmt_user->bind_param('i', $_SESSION['user']['id']);
$stmt_user->execute();
$res_user = $stmt_user->get_result();
$user_data = $res_user->fetch_assoc();
$current_points = $user_data['points'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Content</title>
    <?php include('_linkcss.php'); ?>
    <style>
        .utility_bg{
            display: none;
        }
        .utility_bg.active{
            display: flex;
        }
    </style>
    <style>
        .point-card {
            background: linear-gradient(45deg, #11998e, #38ef7d);
            color: white;
            border-radius: 15px;
        }
        .btn-redeem {
            background-color: #fff;
            color: #11998e;
            font-weight: bold;
            border: none;
        }
        .btn-redeem:hover {
            background-color: #f0f0f0;
        }
        /* Style สำหรับ Popup รูปสลิป */
        .slip-popup {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        .slip-content {
            background: white;
            padding: 20px;
            border-radius: 10px;
            max-width: 90%;
            max-height: 90%;
            text-align: center;
            position: relative;
        }
        .slip-content img {
            max-width: 100%;
            max-height: 70vh;
            border: 1px solid #ddd;
        }
        .close-slip {
            position: absolute;
            top: 10px; right: 15px;
            font-size: 24px;
            cursor: pointer;
            color: #333;
        }
    </style>
</head>

<body>
    <div class="d-flex ">
        <?php include('_sildbar_user.php') ?>
        <div class="main-display w-100">
            <a id="sidebarBtn" class="sidebar-btn  me-3"> 〈 </a>
            <nav class="usernavbar">
                <div class="webname">
                    <h1>Green Digital</h1>
                    <!-- <p class="btn btn-success ms-3 viewbtn">ยอดการเข้าชม <?= $new_views ?></p> -->
                </div>
                <ul>
                    <?php if (isset($_SESSION['user'])) : ?>
                        <div class="username me-3"><?= $_SESSION['user']['fullname'] ?></div>
                        <a href="db/logout.php" onclick="return window.confirm('คุณแน่ใจหรอที่จะออกจากระบบ')" class="text-light btn btn-danger">ออกจากระบบ</a>
                    <?php else: ?>
                        <a class="btn-login" href="login.php">เข้าสู่ระบบ</a>
                        <a class="btn-register" href="register.php">สมัครสมาชิก</a>
                    <?php endif ?>
                </ul>
            </nav>
            
            <div class="container mb-4">
                <div class="card point-card p-4 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">คะแนนสะสมของคุณ (Green Points)</h4>
                            <h1 class="display-4 fw-bold mt-2">💎 <?= number_format($current_points) ?> คะแนน</h1>
                        </div>
                        <div>
                            <a href="rewards.php" class="btn btn-redeem btn-lg shadow">🎁 แลกของรางวัล</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <?php include('_alert.php'); ?>
                <div class="text-center">
                    <img class="w-75 " src="<?= $content['con_img'] ?>" alt="">
                </div>
                <div class="mt-3">
                    <h2><?= $content['content_name'] ?></h3>
                </div>
                <div class="mt-3">
                    <h5><?= $content['content_info'] ?></h5>
                </div>
                <div class="mt-3">
                    คะแนน <h5><?= $content['point'] ?></h5>
                </div>
                <div>
                    ลิ้งไฟล์ PDF <a href="<?= $content['con_link'] ?>"><?= $content['con_link'] ?></a>
                </div>                             
            </div>

            
            <div class="container">
                <?php if (isset($_SESSION['user']['username'])): ?>
                    <a class="btn btn-success p-3" onclick="openPopup('#regis_content')" >ลงทะเบียนเข้าร่วมกิจกรรม</a>
                <?php else : ?>       
                    <a class="btn btn-success p-3" onclick="return window.alert('กรุณาเข้าสู่ระบบก่อนลงทะเบียน')" href="login.php" >ลงทะเบียนเข้าร่วมกิจกรรม</a>
                <?php endif ?>  
            </div>
            
                <div class="utility_bg" id="regis_content">
                    <form action="db/registerContent_db.php" method="post">
                        <input type="hidden" name="view_id" value="<?= $view_id ?>">
                        <div class="d-flex justify-content-between">
                            <h3>ลงทะเบียนเข้าร่วมกิจกรรม</h3>
                            <h3><a onclick="openPopup('#regis_content')">x</a></h3>
                        </div>
                        <div class="mt-3">
                            <label for="fullname">ชื่อ-นามสกุล :</label>
                            <input class="form-control mb-3" type="text" name="fullname" step="0.01" value="<?= $_SESSION['user']['fullname'] ?>" placeholder="ชื่อ-นามสกุล...">
                        </div>
                        <div class="mt-3">
                            <label for="address">ที่อยู่ :</label>
                            <input class="form-control mb-3" type="text" name="address" step="0.01" placeholder="ที่อยู่...">
                        </div>
                        <div class="mt-3">
                            <label for="phone_number">เบอร์โทรติดต่อ :</label>
                            <input class="form-control mb-3" type="text" name="phone_number" step="0.01" placeholder="เบอร์โทรติดต่อ...">
                        </div>
                        <div class="mt-3">
                            <label for="note">เหตุผลที่เข้าร่วม :</label>
                            <textarea class="form-control mb-3" type="text" name="note" step="0.01" rows="5" placeholder="เหตุผลที่เข้าร่วม..."></textarea>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-primary w-100" type="submit" name="reg_cont">ลงทะเบียน</button>
                        </div>

                    </form>
                </div>           
            

            <footer class="card  text-center p-3">
                &copy; วิทยาลัยการอาชีพเวียงสระ
            </footer>
        </div>

    </div>

    <script src="script.js"></script>
    
</body>

</html>
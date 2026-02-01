<?php
include('db/server.php');
session_start();

if ($_SESSION['user']['role'] !== "admin") {
    $_SESSION['errors'] = "คุณไม่มีสิทเข้าถึงหน้านี้";
    header('location: login.php');
}
if (isset($_GET['username'])){
    $username = $_GET['username'];
}
if (isset($_GET['status'])){
    $status = $_GET['status'];
}
if (isset($_GET['type'])){
    $type = $_GET['type'];
}

$s = "";
$prepare = [];
$bind_param = [];

$sql = 'SELECT r.id, c.content_name ,r.fullname,r.address,r.phone_number,r.note FROM register_content r JOIN content c on r.content_id = c.id  ';

if (!empty($username)) {
    $s .= 's';
    $prepare[] = 'r.fullname LIKE ?';
    $bind_param[] = '%' . $username . '%';
}
if (!empty($status)) {
    $s .= 's';
    $prepare[] = 'c.content_name LIKE ?';
    $bind_param[] = '%' . $status . '%';
}
if (count($prepare) > 0) {
    $sql .= ' WHERE ' . implode(' AND ', $prepare) . ' ORDER BY r.id DESC ';
}
$stmt = $conn->prepare($sql);
if (count($bind_param) > 0) {
    $stmt->bind_param($s, ...$bind_param);
}
// $stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);

$sum = count($users);



// $sql2 = "SELECT COUNT(*) as sum_register FROM register_content ";



// if (count($prepare) > 0) {
//     $sql2 .= ' WHERE ' . implode(' AND ', $prepare);
// }
// $stmt_sum = $conn->prepare($sql2);
// if (count($bind_param) > 0) {
//     $stmt_sum->bind_param($s, ...$bind_param);
// }
// $stmt_sum->execute();
// $sum_result = $stmt_sum->get_result();
// $sum_recy = $sum_result->fetch_assoc();


$stmt_type = $conn->prepare('SELECT content_name FROM content');
$stmt_type->execute();
$result = $stmt_type->get_result();
$type_recy = $result->fetch_all(MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <?php include('_linkcss.php') ?>
    <style>
        .print-btn {
            position: fixed;
            margin: 1rem;
            right: 0;
            bottom: 0;
            }
            .result_header {
                display: none;
            }
        @media print {
            .sidebar{
                display: none;
            }
            .sidebar-btn {
                display: none;
            }
            .usernavbar {
                display: none;
            }

            .result_header {
                display: block;
            }
            .container {
                padding: 0;
            }
            .card_search {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="result_header text-center">
            <h1>สรุปรายงาน</h1>
        </div>
    <div class="d-flex">
        <?php include("_sildbar_admin.php") ?>
        
        <div class="main-display w-100">
            <a id="sidebarBtn" class="sidebar-btn  me-3"> 〈 </a>

            <nav class="usernavbar">
                <div class="webname">
                    <h1>Green Digital</h1>
                    <!-- <p>ยอดการเข้าชม <?= $new_views ?></p> -->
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

            <div class="container">


            <div class="card_search">
                    <form class="row" action="admin_result_content.php" method="get">
                        <div class="col-sm">
                            <label class="form-label" for="">ค้นหาชื่อผู้เข้าร่วมกิจกรรม</label>
                            <input class="form-control" type="text" name="username" value="<?php if(!empty($_GET['username'])){ echo $username; } ?>" placeholder="ชื่อผู้ใช้">
                        </div>
                        <div class="col-sm ms-3">
                            <label class="form-label" for="">เลือกกิจกรรมข่าวสาร</label>
                            <select class="form-control" name="status" type="text">
                                <option value="" >---เลือกกิจกรรมข่าวสาร---</option>
                                <?php foreach($type_recy as $rows) :?>
                                    <option value="<?= $rows['content_name'] ?>"><?= $rows['content_name'] ?></option>
                                <?php endforeach ?>
                                </select>      
                        </div>
    
                        <div class="col-sm search_btn">
                            <button class="btn btn-primary ms-3" type="submit" name="search">ค้นหา</button>
                            <a class="btn btn-danger ms-3" href="admin_result_content.php">ล้าง</a>
                        </div>
                    </form>
                </div>
                <?php include('_alert.php'); ?>
                <div class="container col-sm  text-center p-3">
                        <h2>ข้อมูลข่าวสารกิจกรรม</h2>
                        <div class="row">
                            <div class="col">
                                <canvas class="myChart" id="myChart3"></canvas>
                            </div>
                        </div>
                        <div id="diff"></div>
                    </div>
            </div>
            <div class="container ">
                <div class="row">
                    <div class="col-sm card w-100">
                        <table class="table text-center ">
                            <tr>
                                <th>id</th>
                                <th>ชื่อกิจกรรม</th>
                                <th>ชื่อผู้เข้าร่วม</th>
                                <th>ที่อยู่</th>
                                <th>เบอร์โทร</th>
                                <th>รายละเอียด</th>
                                
                            </tr>
                            <?php foreach ($users as $rows) : ?>
                                <tr>
                                    <td><?= $rows['id'] ?></td>
                                    <td><?= $rows['content_name'] ?></td>
                                    <td><?= $rows['fullname'] ?></td>
                                    <td><?= $rows['address'] ?> </td>
                                    <td><?= $rows['phone_number'] ?> </td>
                                    <td><?= $rows['note'] ?> </td>     
                                </tr>
                            <?php endforeach ?>
                        </table>
                                <div class="row text-center">
                                    <div class="col-sm-10 p-2 border">
                                        รวม
                                    </div>
                                    <div class="col-sm-2 p-2 border">
                                        <?= $sum ?> คน
                                    </div>
                                    
                                </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
    <div class="print-btn btn btn-success" onclick="return window.print()">Print</div>

    <script src="chart.js/dist/chart.umd.js"></script>
    <script src="script.js"></script>
    <script>
        
        let notify_box = document.getElementById('notify_box')

        function notify() {
            fetch('db/notify.php')
                .then(res => res.json())
                .then(data => {
                    notify_box.innerHTML = '';
                    if (data.num_messages > 0) {
                        notify_box.innerHTML = `<div class="text-danger">มีข้อความใหม่ ${data.num_messages} ข้อความ</div>`;
                    }
                    //  console.log(data.num_messages);
                });

        }
        notify();
        // เรียก notify() ทุกๆ 5 วินาที
        setInterval(notify, 2000);



        fetch("db/admin_data_api.php")
            .then((res) => res.json())
            .then(function(data) {
                if (data.error) {
                    document.getElementById("diff").innerHTML = data.error;
                    return;
                }

                let ctx3 = document.getElementById("myChart3").getContext("2d");
                new Chart(ctx3, {
                    type: "pie",
                    data: {
                        labels: data.labels_reg,
                        datasets: [{
                                label: " (จำนวนผู้เข้าร่วม)",
                                data: data.reg,

                            },

                        ],
                    },

                });
                document.getElementById("diff").innerHTML =
                    "น้ำ: " +
                    data.diff.water +
                    " หน่วย, " +
                    "ไฟฟ้า: " +
                    data.diff.electricity +
                    " หน่วย";
            });
    </script>

</body>

</html>
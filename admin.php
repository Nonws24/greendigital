<?php
include('db/server.php');
session_start();

if ($_SESSION['user']['role'] !== "admin") {
    $_SESSION['errors'] = "คุณไม่มีสิทเข้าถึงหน้านี้";
    header('location: login.php');
}


$stmt = $conn->prepare("SELECT COUNT(*)as num_user  FROM users ");
$stmt->execute();
$result = $stmt->get_result();
$num_user = $result->fetch_assoc();


$stmt_view  = $conn->query("SELECT view FROM view ");
$view = $stmt_view->fetch_assoc();
$stmt_content = $conn->prepare('SELECT * FROM content ');


$stmt_data_power = $conn->prepare('SELECT SUM(sum_power) as sum_power , type ,date FROM data_elec GROUP BY type ');
$stmt_data_power->execute();
$result_power = $stmt_data_power->get_result();
$data_power = $result_power->fetch_all(MYSQLI_ASSOC);

$stmt_data_recycle = $conn->prepare('SELECT type,date,quantity, SUM(sum_recycle) as sum_recycle FROM recycle GROUP BY type');
$stmt_data_recycle->execute();
$result_recycle = $stmt_data_recycle->get_result();
$data_recycle = $result_recycle->fetch_all(MYSQLI_ASSOC);


$reg_content = $conn->prepare('SELECT COUNT(*) as reg_sum , c.content_name ,r.register_date FROM register_content r JOIN content c ON r.content_id = c.id GROUP BY r.content_id ');
$reg_content->execute();
$reg_result = $reg_content->get_result();
$reg_rows = $reg_result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <?php include('_linkcss.php') ?>
</head>

<body>
    
    <div class="d-flex">
        <?php include("_sildbar_admin.php") ?>

        <div class="main-display w-100">
            <a id="sidebarBtn" class="sidebar-btn  me-3"> 〈 </a>

            <?php include("_header_admin.php") ?>
            <div class="container">
                <?php include('_alert.php'); ?>
                <div class="row">
                    <div class="col">
                        <div class="card text-center p-3 bg-primary text-light h-100">
                            <h3>จำนวนผู้ใช้ทั้งหมด 👤</h3>
                            <h4><?= $num_user['num_user'] ?> คน</h4>
                            <a href="admin_manage_users.php" id="users_notify"></a>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card  text-center bg-warning p-3 h-100">
                            <h3>จำนวนการเข้าชม 🖥️</h3>
                            <h4><?= $view['view'] ?> ครั้ง</h4>
                        </div>
                    </div>
                    <div class="col">
                        <div onclick="window.location.href='admin_manage_chat.php'" class="card text-center p-3 h-100">
                            <h3>การแจ้งเตือน 🔔</h3>
                            <div id="notify_box">

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="container col-sm  text-center p-3">
                        <h2>เปรียบเทียบค่าไฟ-น้ำ ต่อวัน</h2>
                        <div class="row">
                            <div class="col">
                                <canvas class="myChart" id="myChart2"></canvas>
                            </div>
                        </div>
                        <div id="diff"></div>
                        <table class="table text-center border mt-3">
                            <tr>
                                <th>ประเภท</th>
                                <th>วัน/เดือน/ปี</th>
                                <th class="text-warning">ราคา (บาท)</th>
                            </tr>
                            <?php foreach ($data_power as $rows) : ?>
                                <tr>
                                    <td><?= $rows['type'] ?></td>
                                    <td><?= $rows['date'] ?> </td>
                                    
                                    <td><?= $rows['sum_power'] ?> บาท</td>
                                </tr>
                            <?php endforeach ?>
                        </table>
                    </div>
                    
                    <div class="container col-sm  text-center p-3">
                        <h2>ข้อมูลข่าวสารกิจกรรม</h2>
                        <div class="row">
                            <div class="col">
                                <canvas class="myChart" id="myChart3"></canvas>
                            </div>
                        </div>
                        <div id="diff"></div>
                        <table class="table text-center border mt-3 ">
                            <tr>
                                <th>ชื่อกิจกรรม</th>
                                <th>วัน/เดือน/ปี</th>
                                <th>จำนวนสมาชิก</th>
                            </tr>
                            <?php foreach ($reg_rows as $rows) : ?>
                                <tr>
                                    <td><?= $rows['content_name'] ?></td>
                                    <td><?= $rows['register_date'] ?> </td>
                                    <td><?= $rows['reg_sum'] ?> คน</td>
                                </tr>
                            <?php endforeach ?>
                        </table>
                        

                    </div>
                    <div class="container col-sm  text-center p-3">
                        <h2>จำนวนการรีไซเคิล</h2>
                        <div class="row">
                            <div class="col">
                                <canvas class="myChart" id="myChart"></canvas>
                            </div>
                        </div>
                        <div id="diff"></div>
                        <table class="table text-center border mt-3">
                            <tr>
                                <th>ชนิดของขยะ</th>
                                <th>วัน/เดือน/ปี</th>
                                <th>กก.</th>
                                <th class="text-success">ค่ารีไซเคิล (บาท)</th>
                            </tr>
                            <?php foreach ($data_recycle as $rows) : ?>
                                <tr>
                                    <td><?= $rows['type'] ?></td>
                                    <td><?= $rows['date'] ?> </td>
                                    <td><?= $rows['quantity'] ?> </td>
                                    <td><?= $rows['sum_recycle'] ?> บาท</td>
                                </tr>
                            <?php endforeach ?>
                        </table>

                    </div>
                </div>
            </div>
            
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col"></div>
        </div>
    </div>
    <script src="chart/dist/chart.umd.js"></script>
    <script src="script.js"></script>
    <script type="module">

/* ===== notify ===== */
const notify_box = document.getElementById('notify_box');

function notify() {
  fetch('db/notify.php')
    .then(res => res.json())
    .then(data => {
      notify_box.innerHTML = '';
      if (data.num_messages > 0) {
        notify_box.innerHTML =
          `<div class="text-danger">มีข้อความใหม่ ${data.num_messages} ข้อความ</div>`;
      }
    });
}

notify();
setInterval(notify, 2000);

/* ===== user notify ===== */
const users_notify = document.getElementById('users_notify');

function user_notify() {
  fetch('db/user_notify.php')
    .then(res => res.json())
    .then(data => {
      users_notify.innerHTML = '';
      if (data.users > 0) {
        users_notify.innerHTML =
          `<div class="text-danger bg-light rounded-3">มีผู้ใช้ใหม่ ${data.users} คน</div>`;
      }
    });
}

user_notify();
setInterval(user_notify, 2000);

/* ===== charts ===== */
fetch("db/admin_data_api.php")
  .then(res => res.json())
  .then(data => {

    if (data.error) {
      document.getElementById("diff").innerHTML = data.error;
      return;
    }

    new Chart(document.getElementById("myChart"), {
      type: "pie",
      data: {
        labels: data.labels_recycle,
        datasets: [{
          label: "จำนวนการรีไซเคิล",
          data: data.recycle
        }]
      }
    });

    new Chart(document.getElementById("myChart2"), {
      type: "pie",
      data: {
        labels: data.labels,
        datasets: [{
          label: "ค่าไฟ-น้ำ",
          data: data.current
        }]
      }
    });

    new Chart(document.getElementById("myChart3"), {
      type: "pie",
      data: {
        labels: data.labels_reg,
        datasets: [{
          label: "ผู้เข้าร่วมกิจกรรม",
          data: data.reg
        }]
      }
    });

    document.getElementById("diff").innerHTML =
      `น้ำ: ${data.diff.water} หน่วย, ไฟฟ้า: ${data.diff.electricity} หน่วย`;
  });
</script>

</body>

</html>
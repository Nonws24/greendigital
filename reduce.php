<?php
include('db/server.php');
session_start();

if (!isset($_SESSION['user']['username'])) {
    $_SESSION['errors'] = 'เข้าสู่ระบบก่อน';
    header('location: login.php');
}

$stmt = $conn->prepare('SELECT * FROM recycle WHERE user_id = ? ORDER BY id DESC');
$stmt->bind_param('i', $_SESSION['user']['id']);
$stmt->execute();
$result = $stmt->get_result();
$recycle = $result->fetch_all(MYSQLI_ASSOC);


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Digital Page</title>
    <?php include('_linkcss.php') ?>


</head>

<body>
    <div class="d-flex ">
        <?php include("_sildbar_user.php") ?>
        <div class="main-display w-100">
            <a id="sidebarBtn" class="sidebar-btn  me-3"> 〈 </a>
            <?php include("_header_user.php") ?>
            <!-- ลดการใช้พลังงาน -->

            <div class="container">
                <?php include('_alert.php'); ?>
            </div>

            <div class="container card text-center p-3">
                <h2>จำนวนการลดการใช้ขยะ</h2>
                <div class="row">
                    <div class="col">
                        <canvas class="myChart" id="myChart"></canvas>
                    </div>
                </div>
                <div id="diff"></div>
            </div>


            <div class="container  d-flex">
                <a class="btn btn-warning p-2 shadow d-flex align-items-center" onclick="openPopup('#utility')">
                    <h2> ♻️ </h2> เพิ่มข้อมูล ลดการใช้ขยะ
                </a>

            </div>


            <div class="utility_bg" id="utility">
                <form action="db/add_data.php" method="post">
                    <div class="d-flex justify-content-between">
                        <h3>เพิ่มข้อมูล ลดการใช้ขยะ ♻️</h3>
                        <h3><a href="recycle.php">x</a></h3>
                    </div>
                    <input hidden type="text" name="user_id" value="<?= $_SESSION['user']['id'] ?>">
                    <input hidden type="text" name="section" value="การรีไซเคิล">
                    <div class="mt-3">
                        <select class="form-control" id="powerType" name="type" id="">
                            <option value="" disabled selected>--เลือกชนิด ลดการใช้ขยะ--</option>
                            <option value="พลาสติก">พลาสติก</option>
                            <option value="กระดาษ">กระดาษ</option>
                            <option value="แก้ว">แก้ว</option>
                        </select>
                    </div>
                    <div class="form-elec">
                        <div class="mt-3">
                            <input class="form-control" type="number" name="quantity" step="0.01" placeholder="จำนวน กก.">
                        </div>
                       
                        <div class="mt-3">
                            <input class="form-control" type="date" name="date" placeholder="">
                        </div>
                        <div class="mt-3">
                            <input class="form-control" type="text" name="details" placeholder="รายละเอียดการใช้">
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-primary w-100" type="submit" name="recycle">บันทึก</button>
                        </div>
                    </div>
                </form>
            </div>


            <div class="container  ">
                <div class="">
                    <div class="col-sm card p-3">
                        <table class="table text-center">
                            <tr>
                                <th>ชนิดของขยะ</th>
                                <th>วัน/เดือน/ปี</th>
                                <th>กก.</th>
                                <th class="text-warning">รายละเอียดลดการใช้ขยะ</th>
                            </tr>
                            <?php foreach ($recycle as $rows) : ?>
                                <tr>
                                    <td><?= $rows['type'] ?></td>
                                    <td><?= $rows['date'] ?> </td>
                                    <td><?= $rows['quantity'] ?> </td>
                                    <td><?= $rows['sum_recycle'] ?> </td>
                                </tr>
                            <?php endforeach ?>
                        </table>
                    </div>
                </div>
            </div>

            <footer class="card  text-center p-3">
                &copy; วิทยาลัยการอาชีพเวียงสระ
            </footer>
        </div>

    </div>
    <script src="chart.js/dist/chart.umd.js"></script>
    <script src="script.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            fetch("db/data_api.php")
                .then((res) => res.json())
                .then(function(data) {
                    if (data.error) {
                        document.getElementById("diff").innerHTML = data.error;
                        return;
                    }

                    let ctx = document.getElementById("myChart").getContext("2d");
                    new Chart(ctx, {
                        type: "pie",
                        data: {
                            labels: data.labels_recycle,
                            datasets: [{
                                    label: " (ค่าไฟฟ้า ต่อวัน)",
                                    data: data.recycle,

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


        });
    </script>
</body>

</html>
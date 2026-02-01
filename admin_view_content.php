<?php
session_start();
include('db/server.php');


if (isset($_GET['view_id'])) {
    $view_id = $_GET['view_id'];

    if(isset($_GET['fullname'])){
        $fullname = $_GET['fullname'];
    }
    
    $stmt = $conn->prepare("SELECT * FROM content WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $view_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $content = $result->fetch_assoc();

    $s = "";
    $prepare = [];
    $bind_param = [];
    $sql = "SELECT * FROM register_content";
    if (!empty($fullname)){
        $s .= "s";
        $prepare[] .= " fullname LIKE ? "  ;
        $bind_param[] .= '%'.$fullname.'%';
    }

    if (!empty($prepare)){
        $sql .= " WHERE ". implode(' AND ', $prepare);
    }
    $reg_content = $conn->prepare($sql);
    if(!empty($bind_param)){
        $reg_content->bind_param($s, ...$bind_param);
    }
    
    $reg_content->execute();
    $reg_result = $reg_content->get_result();
    $reg_rows = $reg_result->fetch_all(MYSQLI_ASSOC);
    
    $i = 1;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Content</title>
    <?php include('_linkcss.php'); ?>
</head>

<body>
    <div class="d-flex ">
        <?php include("_sildbar_admin.php") ?>
        <div class="main-display w-100">
            <a id="sidebarBtn" class="sidebar-btn  me-3"> 〈 </a>
            <?php include("_header_user.php") ?>
            <div class="container">
                
                <div class="text-center">
                    <img class=" " src="<?= $content['con_img'] ?>" width="500px" alt="">
                </div>
                <div class="mt-3">
                    <h2><?= $content['content_name'] ?></h3>
                </div>
                <div class="mt-3">
                    <h5><?= $content['content_info'] ?></h5>
                </div>
                <div>
                    ลิ้งไฟล์ PDF <a href="<?= $content['con_link'] ?>"><?= $content['con_link'] ?></a>
                </div>
                <div class="card_search mt-3">
                    <form class="row"  action="admin_view_content.php" method="get">
                        <input type="text" hidden name="view_id" value="<?= $_GET['view_id'] ?>">
                        <div class="col ms-3">
                            <label class="form-label" for="">ค้นหาชื่อผู้ใช้</label>
                            <input class="form-control" type="text" name="fullname" value="<?php if (isset($fullname)){
                                echo $fullname ;
                            } ?>" placeholder="ชื่อผู้ใช้">
                        </div>
                        
                        <div class="col-sm search_btn">
                            <button class="btn btn-primary" type="submit" name="search">ค้นหา</button>
                            <a class="btn btn-danger ms-3" href="admin_view_content.php?view_id=<?= $_GET['view_id'] ?>">ล้าง</a>
                        </div>
                    </form>
                </div>
                <?php include('_alert.php') ?>
                <div class="mt-3">
                    <h2 class="btn btn-primary">รายชื่อผู้เข้าร่วมกิจกรรม</h2>
                </div>
                <div class="p-3 mt-3 border">
                    <table class="table p-3 text-center " >
                        <tr>
                            <th>id</th>
                            <th>ชื่อ-นามสกุล</th>
                            <th>ที่อยู่</th>
                            <th>เบอร์โทร</th>
                            <th>ลบ/แก้ไข</th>
                        </tr>
                        <?php foreach($reg_rows as $rows): ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= $rows['fullname'] ?></td>
                            <td><?= $rows['address'] ?></td>
                            <td><?= $rows['phone_number'] ?></td>
                            <td>
                                <a class="btn btn-danger" onclick="return window.confirm('แน่ใจหรอว่าจะลบคำขอนี้')" href="db/delete_register_content.php?delete=<?= $rows['id'] ?>&view=<?= $_GET['view_id'] ?>">ลบ</a>
                                <a class="btn btn-warning" onclick="openPopup('#edit_content<?= $rows['id'] ?>')">แก้ไข</a>
                            </td>
                        </tr>
                        <?php $i++ ?>
                        <?php endforeach ?> 
                    </table>
                </div>
            </div>
           <?php foreach($reg_rows as $rows): ?>
            <div class="utility_bg" id="edit_content<?= $rows['id'] ?>">
                    <form action="db/update_register_content.php" method="post">
                        <input type="hidden" name="view_id" value="<?= $_GET['view_id'] ?>">
                        <input type="hidden" name="id" value="<?= $rows['id'] ?>">
                        <div class="d-flex justify-content-between">
                            <h3>ลงทะเบียนเข้าร่วมกิจกรรม</h3>
                            <h3><a onclick="openPopup('#edit_content<?= $rows['id'] ?>')">x</a></h3>
                        </div>
                        <div class="mt-3">
                            <label for="fullname">ชื่อ-นามสกุล :</label>
                            <input class="form-control mb-3" type="text" name="fullname"  value="<?= $rows['fullname'] ?>" placeholder="ชื่อ-นามสกุล...">
                        </div>
                        <div class="mt-3">
                            <label for="address">ที่อยู่ :</label>
                            <input class="form-control mb-3" type="text" name="address" value="<?= $rows['address'] ?>" placeholder="ที่อยู่...">
                        </div>
                        <div class="mt-3">
                            <label for="phone_number">เบอร์โทรติดต่อ :</label>
                            <input class="form-control mb-3" type="text" name="phone_number" value="<?= $rows['phone_number'] ?>" placeholder="เบอร์โทรติดต่อ...">
                        </div>
                        <div class="mt-3">
                            <label for="note">เหตุผลที่เข้าร่วม :</label>
                            <textarea class="form-control mb-3" type="text" name="note"  rows="5" placeholder="เหตุผลที่เข้าร่วม..."><?= $rows['note'] ?></textarea>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-primary w-100" type="submit" name="reg_cont">ลงทะเบียน</button>
                        </div>

                    </form>
                </div>     
                <?php endforeach ?> 
                <a href="print_content_report.php?<?= http_build_query($_GET) ?> " target="_blank" class="print-btn btn btn-danger">
        🖨️ Export PDF
    </a>
            <footer class="card  text-center p-3">
                &copy; วิทยาลัยการอาชีพเวียงสระ
            </footer>
        </div>

    </div>
    <script src="script.js"></script>
</body>

</html>
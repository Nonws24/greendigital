<?php
include('db/server.php');
session_start();


// อ่านค่า
$result = $conn->query("SELECT * FROM view WHERE id = 1");
$row = $result->fetch_assoc();
$views = $row['view'];
$new_views = $views + 1;
$conn->query("UPDATE view SET view = $new_views WHERE id = 1");




$stmt_content = $conn->prepare('SELECT * FROM content WHERE (show_start IS NULL OR NOW() >= show_start) AND (show_end IS NULL OR NOW() <= show_end) ORDER BY id DESC limit 3');
$stmt_content->execute();
$result_content = $stmt_content->get_result();
$content = $result_content->fetch_all(MYSQLI_ASSOC);

if(isset($_SESSION['user']['id'])){
    $me = $_SESSION['user']['id'];       // id ของเรา
$partner = 1;  // id ของ admin หรือคู่สนทนา
}
date_default_timezone_set('asia/bangkok');
// $now = date();
// echo $now;
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Digital Page</title>
    <?php include('_linkcss.php') ?>
    <style>
       
    </style>
</head>

<body>
    <div class="d-flex ">
        <?php include("_sildbar_user.php") ?>
        <div class="main-display w-100">
            <a id="sidebarBtn" class="sidebar-btn  me-3"> 〈 </a>
            <?php include("_header_user.php") ?>
            <div class="slider">
                <div class="slides">
                    <img src="img/b5.png" alt="รูป 1">
                    <img src="img/b4.png" alt="รูป 2">
                    <!-- <img src="img/b2.png" alt="รูป 3"> -->
                </div>
                <button class="btnsn prev">&#10094;</button>
                <button class="btnsn next">&#10095;</button>
            </div>
            <div class="container p-3 mt-3">
                <div class="row text-center">
                    <div class="col-sm mt-3">
                        <a class="btn btn-primary p-4 shadow w-100 d-flex justify-content-center align-items-center" href="utility.php"><h2> 🔋 </h2> ลดการใช้พลังงาน</a>
                    </div>
                    <div class="col-sm mt-3">
                        <a class="btn btn-danger p-4 shadow w-100 d-flex justify-content-center align-items-center" href="reduce.php"><h2> 📩 </h2> สมัครเข้าร่วมกิจกรรม</a>
                    </div>
                    <div class="col-sm mt-3">
                        <a class="btn btn-warning p-4 shadow w-100 d-flex justify-content-center align-items-center" href="recycle.php"><h2> ♻️ </h2> การรีไซเคิล</a>
                    </div>
                </div>
                    
            </div>
            <div class="p-3">
                <div class="card-content container mt-3 md-3">
                    <div class="card_header">
                        <h1>Green Digital</h1>
                        <h4>ข่าวสารกิจกรรม</h4>
                        
                    </div>
                    <div class="card_item mt-3">
                        <div class="card-item-grid">
                            <?php foreach ($content as $rows): ?>
                                <div class="">
                                    <a class="content-link" href="view_content.php?view_id=<?= $rows['id'] ?>">
                                        <img class="card-item-img" src="<?= $rows['con_img'] ?>" width="100%" height="100%" alt="">
                                    </a>
                                </div>
                            <?php endforeach ?>
                        </div>
                    </div>
                </div>

                <div class="card-contact container">
                    <div>
                        <h1>ติดต่อ</h1>
                    </div>
                    <div class="contact-grid">
                        <div class="contact-item">
                            <h6> 🏠 ที่อยู่</h6>
                        </div>
                        <div class="contact-item">
                            <h6>📧 อีเมล</h6>
                        </div>
                        <div class="contact-item">
                            <h6> ☎️ โทรศัพท์</h6>
                        </div>
                        <div class="contact-item">
                            <h6>
                                <p class=" viewbtn">ยอดการเข้าชม <?= $new_views ?></p>
                            </h6>
                        </div>
                    </div>
                </div>
                <div class="container">
                    <div class="card">

                    </div>
                </div>
            </div>
            <?php if (isset($_SESSION['user']['username'])) : ?>
                <div class="massager_icon">
                    <h1 class="icon_msg" onclick="setTimeout(scrollTotop, 50)">💬</h1>
                </div>
                <div class="massager_box">
                    <div class="d-flex ">
                        <div class="main-display w-100">
                            <div class="chat-header">
                                <h3>ติดต่อ Admin</h3>
                                <a class="btn btn-danger" id="close">✖︎</a>
                            </div>
                            <div class="" id="chat-box">
                            </div>
                            <form id="chat-form">
                                <input class="form-control" type="text" id="message" placeholder="พิมพ์ข้อความ..." required>
                                <button class="btn btn-primary" type="submit">ส่ง</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif ?>


            <footer class="card  text-center p-3">
                &copy; วิทยาลัยการอาชีพเวียงสระ
            </footer>
        </div>

    </div>

    <script src="script.js"></script>
    <script>
        let me = <?= $me ?>;
        let partner = <?= $partner ?>;
        let lastId = 0;

        
        function scrollTotop(){
            let chatBox = document.querySelector("#chat-box");
            chatBox.scrollTop = chatBox.scrollHeight;
        }
        
        
        
        function pollMessages() {
            fetch(`db/get_messages.php?me=${me}&partner=${partner}&last_id=${lastId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.length) {
                        let chatBox = document.querySelector("#chat-box");
                        data.forEach(m => {
                            let css = (m.sender_id == me ? "you" : "other");
                            chatBox.innerHTML += `<div class="msg ${css}">${m.message}</div>`;
                            lastId = m.id;
                            
                        });
                        chatBox.scrollTop = chatBox.scrollHeight;
                    }
                    // pollMessages();
                })
                .catch(() => setTimeout(pollMessages, 3000));
        }
        setInterval(pollMessages, 1000)
        pollMessages();

        document.getElementById("chat-form").addEventListener("submit", function(e) {
            e.reventDefault();
            let formData = new FormData();
            formData.append("sender_id", me);
            formData.append("receiver_id", partner);
            formData.append("message", document.getElementById("message").value);

            fetch("db/send_message.php", {
                    method: "POST",
                    body: formData
                })
                .then(res => res.json())
                .then(() => {
                    document.getElementById("message").value = "";
                });
        });

        
    </script>
</body>

</html>
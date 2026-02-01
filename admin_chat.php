<?php
include('db/server.php');
session_start();

if ($_SESSION['user']['role'] !== "admin") {
    $_SESSION['errors'] = "คุณไม่มีสิทเข้าถึงหน้านี้";
    header('location: login.php');
}

$stmt = $conn->prepare('SELECT * FROM utility WHERE user_id = ? ORDER BY id DESC');
$stmt->bind_param('i', $_SESSION['user']['id']);
$stmt->execute();
$result = $stmt->get_result();
$utility = $result->fetch_all(MYSQLI_ASSOC);


$me = 1;
$partner = $_GET['partner'];




$u_me = $_SESSION['user']['id'];
$u_partner = $_GET['partner'];

$stmt = $conn->prepare("UPDATE messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ? AND is_read = 0");
$stmt->bind_param("ii", $u_partner, $u_me);
$stmt->execute();
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Digital Page</title>
    <!-- <?php include('_linkcss.php') ?> -->
    <script src="chart.js/dist/chart.umd.js"></script>
    <link rel="stylesheet" href="bootstrap/dist/css/bootstrap.css">
    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }
        #chat-box {
            border: 1px solid #ccc;
            height: 100vh;
            overflow-y: auto;
            padding: 75px 10px;
        }

        .msg {
            margin: 5px 0;
            padding: 5px 10px;
            border-radius: 10px;
            max-width: 60%;
            width: fit-content;
            word-wrap: break-word;
        }


        .you {
            background: #dcf8c6;
            align-self: flex-end;
            margin-left: auto;
        }

        .other {
            background: #fff;
            border: 1px solid #ddd;
        }

        #chat-wrapper {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        #chat-form {
            display: flex;
            position: fixed;
            width: 100%;
            bottom: 0;
            padding: 1rem;
        }

        .chat-header {
            display: flex;
            position: fixed;
            justify-content: space-between;
            padding: 10px 20px;
            background-color: #ffff;
            width: 100%;
            box-shadow: 0 0 10px #c6c6c6;
        }
    </style>
</head>

<body>
    <div class="d-flex ">
        <div class="main-display w-100">
            <div class="chat-header">
                <h3>ติดต่อ Admin</h3>
                <a class="btn btn-danger" href="admin_manage_chat.php">กลับ</a>
            </div>
            <div class="" id="chat-box"></div>

            <form id="chat-form">
                <input class="form-control" type="text" id="message" placeholder="พิมพ์ข้อความ..." required>
                <button class="btn btn-primary" type="submit">ส่ง</button>
            </form>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        let me = <?= $me ?>;
        let partner = <?= $partner ?>;
        let lastId = 0;

        function pollMessages() {
            fetch(`db/get_messages.php?me=${me}&partner=${partner}&last_id=${lastId}`)
                .then(function(res) {
                    return res.json();
                })
                .then(data => {
                    if (data.length) {
                        let chatBox = document.getElementById("chat-box");
                        data.forEach(m => {
                            let css = (m.sender_id == me ? "you" : "other");
                            chatBox.innerHTML += `<div class="msg ${css}">${m.message}</div>`;
                            lastId = m.id;
                        });
                        chatBox.scrollTop = chatBox.scrollHeight;
                    }
                    
                    setTimeout(pollMessages, 1000);
                })
                .catch(function() {
                    return setTimeout(pollMessages, 1000);
                });
        }
       

        pollMessages();


        document.getElementById("chat-form").addEventListener("submit", function(e) {
            e.preventDefault();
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
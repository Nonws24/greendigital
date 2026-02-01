<?php
include('db/server.php');
session_start();




$stmt_content = $conn->prepare('SELECT * FROM content WHERE (show_start IS NULL OR NOW() >= show_start) AND (show_end IS NULL OR NOW() <= show_end) ORDER BY id DESC');
$stmt_content->execute();
$result_content = $stmt_content->get_result();
$content = $result_content->fetch_all(MYSQLI_ASSOC);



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
                <?php include("_sildbar_user.php") ?>

        <div class="main-display w-100">
            <a id="sidebarBtn" class="sidebar-btn  me-3"> 〈 </a>
            <?php include('_header_user.php') ?>

            <div class="container">
                <h1>ข่าวสารกิจกรรม</h1>
                <?php include('_alert.php') ?>
                <div class=" p-2 mt-3">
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
                    
                    
                </div>
                
            </div>
        </div>
    </div>
    <script src="script.js"></script>
</body>

</html>
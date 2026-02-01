<?php
// header('Content-Type: application/json; charset=utf-8');
include 'server.php';
session_start();

$elec = "ไฟฟ้า";
$stmt_elec = $conn->prepare('SELECT SUM(sum_power) as sum_power  FROM data_elec WHERE user_id = ? AND type = ? ');
$stmt_elec->bind_param("ss",$_SESSION['user']['id'],$elec);
$stmt_elec->execute();
$result = $stmt_elec->get_result();
$row_elec = $result->fetch_assoc();
$water = "น้ำ";
$stmt_water = $conn->prepare('SELECT SUM(sum_power) as sum_power FROM data_elec WHERE user_id = ? AND type = ?');
$stmt_water->bind_param("ss",$_SESSION['user']['id'],$water);
$stmt_water->execute();
$result_water = $stmt_water->get_result();
$row_water = $result_water->fetch_assoc();



$plastic =  'พลาสติก';
$stmt_plastic = $conn->prepare('SELECT type, SUM(quantity) as quantity FROM recycle  WHERE user_id = ? AND type = ? ');
$stmt_plastic->bind_param("ss",$_SESSION['user']['id'],$plastic);
$stmt_plastic->execute();
$result_plastic = $stmt_plastic->get_result();
$row_plastic = $result_plastic->fetch_assoc();


$paper = 'กระดาษ';
$stmt_paper = $conn->prepare('SELECT type, SUM(quantity) as quantity FROM recycle  WHERE user_id = ? AND type = ? ');
$stmt_paper->bind_param("ss",$_SESSION['user']['id'],$paper);
$stmt_paper->execute();
$result_paper = $stmt_paper->get_result();
$row_paper = $result_paper->fetch_assoc();


$glass = "แก้ว";
$stmt_glass = $conn->prepare('SELECT type, SUM(quantity) as quantity FROM recycle  WHERE user_id = ? AND type = ? ');
$stmt_glass->bind_param("ss",$_SESSION['user']['id'],$glass);
$stmt_glass->execute();
$result_glass = $stmt_glass->get_result();
$row_glass = $result_glass->fetch_assoc();
// print_r($row_recycle);


$data = [
    'labels' => ['ไฟฟ้า','น้ำ'],
    'current' => [(float)$row_elec['sum_power'], (float)$row_water['sum_power']],

    'labels_recycle' => ['พลาสติก','กระดาษ','แก้ว'],
    'recycle' => [(float)$row_plastic['quantity'],(float)$row_paper['quantity'],(float)$row_glass['quantity']],
    // 'months' => [$previous['month'], $current['month']]
];

echo json_encode($data, JSON_UNESCAPED_UNICODE);

<?php 
session_start();
include('server.php');

$alert_newuser = "alert";
$stmt = $conn->prepare('SELECT COUNT(*) as users FROM users WHERE alert_newuser  = ?');
$stmt->bind_param('s',$alert_newuser);
$stmt->execute();
$result = $stmt->get_result();
$user_noti = $result->fetch_assoc();

echo json_encode($user_noti , JSON_UNESCAPED_UNICODE);

?>


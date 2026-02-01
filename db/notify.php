<?php 
session_start();
include('server.php');

$stmt = $conn->prepare('SELECT COUNT(*) as num_messages FROM messages WHERE is_read = 0 and sender_id != 1');
$stmt->execute();
$result = $stmt->get_result();
$messages = $result->fetch_assoc();

echo json_encode($messages , JSON_UNESCAPED_UNICODE);

?>


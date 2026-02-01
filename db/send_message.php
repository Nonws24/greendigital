<?php
header("Content-Type: application/json");
include "server.php";

$sender   = $_POST['sender_id'];
$receiver = $_POST['receiver_id'];
$message  = $_POST['message'];
$is_read = 0;
$stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, is_read) VALUES (?, ?, ?,?)");
$stmt->bind_param("iisi", $sender, $receiver, $message ,$is_read);
$stmt->execute();

echo json_encode(["status" => "ok"]);
?>

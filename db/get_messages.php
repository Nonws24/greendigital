<?php
include "server.php";

$me       = (int)$_GET['me'];
$partner  = (int)$_GET['partner'];
$last_id  = (int)$_GET['last_id'];

$stmt = $conn->prepare("SELECT id, sender_id, message, created_at 
                    FROM messages 
                    WHERE id > ? 
                    AND ((sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)) 
                    ORDER BY id ASC
");
$stmt->bind_param("iiiii", $last_id, $me, $partner, $partner, $me);
$stmt->execute();

$result   = $stmt->get_result();
$messages = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode($messages);
?>
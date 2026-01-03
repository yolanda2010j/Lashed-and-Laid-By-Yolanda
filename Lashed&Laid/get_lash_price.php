<?php
include "db.php";
$name = $_GET['name'] ?? '';
$stmt = $conn->prepare("SELECT price FROM services WHERE name=? LIMIT 1");
$stmt->bind_param("s",$name);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$stmt->close();
echo json_encode(['price'=>floatval($res['price'] ?? 0)]);
?>

<?php
require_once "../connection.php";
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false]);
    exit;
}

$id = $_POST['id'] ?? '';
$status = $_POST['status'] ?? '';

$stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
$success = $stmt->execute([$status, $id]);

echo json_encode(["success" => $success]);
?>
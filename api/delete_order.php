<?php
require_once "../connection.php";
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false]);
    exit;
}

$id = $_POST['id'];

$stmt = $pdo->prepare("DELETE FROM orders WHERE id=?");
$success = $stmt->execute([$id]);

echo json_encode(["success" => $success]);
?>
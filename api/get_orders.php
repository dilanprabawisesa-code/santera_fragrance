<?php
require_once "../connection.php";
header("Content-Type: application/json");

$limit = $_GET['limit'] ?? 5;
$page  = $_GET['page'] ?? 1;
$search = $_GET['search'] ?? '';

$offset = ($page - 1) * $limit;

$where = "";
$params = [];

if($search != ''){
    $where = "WHERE nama LIKE ?";
    $params[] = "%$search%";
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM orders $where");
$countStmt->execute($params);
$totalData = $countStmt->fetchColumn();

$sql = "SELECT * FROM orders $where ORDER BY id DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "success" => true,
    "total" => $totalData,
    "page" => (int)$page,
    "limit" => (int)$limit,
    "data" => $data
]);
<?php
require_once "../connection.php";
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Method not allowed"]);
    exit;
}

$kode = "STR-" . strtoupper(substr(uniqid(), -6));

$sql = "INSERT INTO orders 
(kode_pesanan,nama,whatsapp,varian,ukuran,jumlah,alamat) 
VALUES (?,?,?,?,?,?,?)";

$stmt = $pdo->prepare($sql);

$success = $stmt->execute([
    $kode,
    $_POST['nama'],
    $_POST['whatsapp'],
    $_POST['varian'],
    $_POST['ukuran'],
    $_POST['jumlah'],
    $_POST['alamat']
]);

echo json_encode([
    "success" => $success,
    "kode_pesanan" => $kode
]);
?>
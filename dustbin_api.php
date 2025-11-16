<?php
require_once "1)config.php";
header("Content-Type: application/json");

$q = trim($_GET["q"] ?? '');
$status = trim($_GET["status"] ?? '');
$limit = 500;

$sql = "SELECT * FROM dustbins WHERE 1";
$params = [];
$types = "";

if ($q !== "") {
    $sql .= " AND (name LIKE ? OR address LIKE ? OR notes LIKE ?)";
    $like = "%$q%";
    $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= "sss";
}

if ($status !== "") {
    $sql .= " AND status = ?";
    $params[] = $status;
    $types .= "s";
}

$sql .= " ORDER BY id DESC LIMIT $limit";

$stmt = mysqli_prepare($connection, $sql);
if ($params) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

$data = [];
while ($row = mysqli_fetch_assoc($res)) $data[] = $row;

echo json_encode($data);
exit;

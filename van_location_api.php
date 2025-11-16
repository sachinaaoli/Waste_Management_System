<?php
require_once '1)config.php';
header('Content-Type: application/json');
$van_id = intval($_GET['van'] ?? 1);
$sql = "SELECT latitude, longitude, updated_at FROM vans WHERE id = ? LIMIT 1";
if ($stmt = mysqli_prepare($connection, $sql)) {
  mysqli_stmt_bind_param($stmt, 'i', $van_id);
  mysqli_stmt_execute($stmt);
  $res = mysqli_stmt_get_result($stmt);
  $row = mysqli_fetch_assoc($res);
  mysqli_stmt_close($stmt);
  if ($row) {
    echo json_encode(['lat' => (float)$row['latitude'], 'lng' => (float)$row['longitude'], 'updated' => $row['updated_at']]);
    exit;
  }
}
echo json_encode(['error' => 'not found']);

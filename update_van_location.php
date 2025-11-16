<?php
// update_van_location.php
require_once '1)config.php';
header('Content-Type: application/json');

// Accept only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); echo json_encode(['error'=>'POST only']); exit;
}

$van_id = intval($_POST['van'] ?? 0);
$lat = isset($_POST['lat']) ? trim($_POST['lat']) : null;
$lng = isset($_POST['lng']) ? trim($_POST['lng']) : null;
$token = trim($_POST['token'] ?? '');

if ($van_id <= 0 || $lat === null || $lng === null || $token === '') {
    http_response_code(400); echo json_encode(['error'=>'invalid_parameters']); exit;
}

// verify token
$checkSql = "SELECT id, van_token FROM vans WHERE id = ? LIMIT 1";
if ($cs = mysqli_prepare($connection, $checkSql)) {
    mysqli_stmt_bind_param($cs, 'i', $van_id);
    mysqli_stmt_execute($cs);
    $cres = mysqli_stmt_get_result($cs);
    $van = mysqli_fetch_assoc($cres);
    mysqli_stmt_close($cs);
    if (!$van) { http_response_code(404); echo json_encode(['error'=>'van_not_found']); exit; }
    if (!hash_equals($van['van_token'] ?? '', $token)) {
        http_response_code(403); echo json_encode(['error'=>'invalid_token']); exit;
    }
} else {
    http_response_code(500); echo json_encode(['error'=>'db_prepare']); exit;
}

// validate coordinates numerically
$latf = floatval($lat);
$lngf = floatval($lng);
if (!is_finite($latf) || !is_finite($lngf) || $latf < -90 || $latf > 90 || $lngf < -180 || $lngf > 180) {
    http_response_code(400); echo json_encode(['error'=>'invalid_coordinates']); exit;
}

// Update vans table
$updateSql = "UPDATE vans SET latitude = ?, longitude = ?, updated_at = NOW() WHERE id = ? LIMIT 1";
if ($us = mysqli_prepare($connection, $updateSql)) {
    mysqli_stmt_bind_param($us, 'ddi', $latf, $lngf, $van_id);
    $ok = mysqli_stmt_execute($us);
    mysqli_stmt_close($us);
    if (!$ok) { http_response_code(500); echo json_encode(['error'=>'update_failed']); exit; }
} else {
    http_response_code(500); echo json_encode(['error'=>'db_update_prepare']); exit;
}

// Insert into van_history (audit)
$insSql = "INSERT INTO van_history (van_id, latitude, longitude) VALUES (?, ?, ?)";
if ($is = mysqli_prepare($connection, $insSql)) {
    mysqli_stmt_bind_param($is, 'idd', $van_id, $latf, $lngf);
    mysqli_stmt_execute($is);
    mysqli_stmt_close($is);
}

// Return success and latest position
echo json_encode(['ok'=>true, 'van'=>$van_id, 'lat'=>$latf, 'lng'=>$lngf, 'updated'=>date('Y-m-d H:i:s')]);
exit;

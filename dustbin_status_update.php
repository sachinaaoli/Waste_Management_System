<?php
// dustbin_status_update.php
// Replaces previous version: now also updates `notes` automatically based on status.
require_once '1)config.php';
header('Content-Type: application/json');

session_start();
// Optional auth: uncomment to require login
// if (!isset($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'login_required']); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); echo json_encode(['error'=>'POST only']); exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$status = isset($_POST['status']) ? trim($_POST['status']) : '';

$valid = ['empty','half','full','overflow'];
if ($id <= 0 || $status === '' || !in_array($status, $valid, true)) {
    http_response_code(400); echo json_encode(['error'=>'invalid_parameters']); exit;
}

/*
  NOTES MAPPING
  Adjust the messages below as you like. You can include placeholders like {time} or {user}
  If you want the updater's name, you can fetch it by user id and insert it.
*/
$statusNotesMap = [
    'empty'    => 'Marked empty — ready for use.',
    'half'     => 'Half full — schedule pickup soon.',
    'full'     => 'Full — needs immediate pickup.',
    'overflow' => 'Overflowing — urgent collection required.'
];

// Optional: include timestamp or username in notes
$timeStr = date('Y-m-d H:i:s');
$userId = intval($_SESSION['user_id'] ?? 0);
// If you want username, you can query users table here (optional):
// $username = 'Unknown';
// if ($userId) { /* fetch username from login table */ }

$computedNote = $statusNotesMap[$status] ?? '';
// Optionally add time/user context
$computedNote .= " (updated at $timeStr)";
// Example with user id: $computedNote .= " by user #$userId";

/* Verify dustbin exists */
$checkSql = "SELECT id FROM dustbins WHERE id = ? LIMIT 1";
if ($cs = mysqli_prepare($connection, $checkSql)) {
    mysqli_stmt_bind_param($cs, 'i', $id);
    mysqli_stmt_execute($cs);
    $cres = mysqli_stmt_get_result($cs);
    $exists = mysqli_fetch_assoc($cres);
    mysqli_stmt_close($cs);
    if (!$exists) {
        http_response_code(404); echo json_encode(['error'=>'not_found']); exit;
    }
} else {
    http_response_code(500); echo json_encode(['error'=>'db_prepare_fail']); exit;
}

/* Update status AND notes atomically */
$updateSql = "UPDATE dustbins SET status = ?, notes = ? WHERE id = ? LIMIT 1";
if ($us = mysqli_prepare($connection, $updateSql)) {
    mysqli_stmt_bind_param($us, 'ssi', $status, $computedNote, $id);
    $ok = mysqli_stmt_execute($us);
    mysqli_stmt_close($us);
    if (! $ok) { http_response_code(500); echo json_encode(['error'=>'update_failed']); exit; }
} else {
    http_response_code(500); echo json_encode(['error'=>'db_update_prepare']); exit;
}

/* Insert into history (dustbin_history) including notes and user_id for audit */
$hSql = "INSERT INTO dustbin_history (dustbin_id, status, user_id, note) VALUES (?, ?, ?, ?)";
if ($hs = mysqli_prepare($connection, $hSql)) {
    mysqli_stmt_bind_param($hs, 'isis', $id, $status, $userId, $computedNote);
    mysqli_stmt_execute($hs);
    mysqli_stmt_close($hs);
    // ignore history errors
}

/* Return updated row */
$fetchSql = "SELECT id,name,address,latitude,longitude,status,notes,created_at FROM dustbins WHERE id = ? LIMIT 1";
if ($fs = mysqli_prepare($connection, $fetchSql)) {
    mysqli_stmt_bind_param($fs, 'i', $id);
    mysqli_stmt_execute($fs);
    $res = mysqli_stmt_get_result($fs);
    $row = mysqli_fetch_assoc($res);
    mysqli_stmt_close($fs);
    echo json_encode(['ok'=>true, 'row'=>$row]);
    exit;
}

echo json_encode(['ok'=>true]);

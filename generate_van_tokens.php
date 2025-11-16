<?php
require_once '1)config.php';
session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['usertype'] ?? '') !== 'admin') {
    echo "Forbidden";
    exit;
}

$sql = "SELECT id FROM vans WHERE van_token IS NULL OR van_token = ''";
$res = mysqli_query($connection, $sql);
if (!$res) die("DB error: " . mysqli_error($connection));

$updated = 0;
while ($r = mysqli_fetch_assoc($res)) {
    $vid = intval($r['id']);
    $token = bin2hex(random_bytes(16));
    $u = "UPDATE vans SET van_token = ? WHERE id = ? LIMIT 1";
    if ($st = mysqli_prepare($connection, $u)) {
        mysqli_stmt_bind_param($st, 'si', $token, $vid);
        mysqli_stmt_execute($st);
        mysqli_stmt_close($st);
        $updated++;
    }
}
echo "Tokens generated for $updated vans.";

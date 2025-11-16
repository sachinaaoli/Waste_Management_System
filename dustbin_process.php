<?php
// dustbin_process.php
require_once '1)config.php';
session_start();
// if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'admin') { echo "Access denied"; exit; }

$action = $_REQUEST['action'] ?? '';
if (!in_array($action, ['create','update','delete'])) {
    header('Location: dustbin_admin.php'); exit;
}

if ($action === 'create') {
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $lat = $_POST['latitude'] === '' ? null : floatval($_POST['latitude']);
    $lng = $_POST['longitude'] === '' ? null : floatval($_POST['longitude']);
    $status = $_POST['status'] ?? 'empty';
    $notes = $_POST['notes'] ?? '';

    $sql = "INSERT INTO dustbins (name,address,latitude,longitude,status,notes) VALUES (?, ?, ?, ?, ?, ?)";
    if ($stmt = mysqli_prepare($connection, $sql)) {
        mysqli_stmt_bind_param($stmt, 'sddsss', $name, $address, $lat, $lng, $status, $notes);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header('Location: dustbin_admin.php'); exit;
}

if ($action === 'update') {
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $lat = $_POST['latitude'] === '' ? null : floatval($_POST['latitude']);
    $lng = $_POST['longitude'] === '' ? null : floatval($_POST['longitude']);
    $status = $_POST['status'] ?? 'empty';
    $notes = $_POST['notes'] ?? '';

    $sql = "UPDATE dustbins SET name = ?, address = ?, latitude = ?, longitude = ?, status = ?, notes = ? WHERE id = ? LIMIT 1";
    if ($stmt = mysqli_prepare($connection, $sql)) {
        mysqli_stmt_bind_param($stmt, 'sddsssi', $name, $address, $lat, $lng, $status, $notes, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header('Location: dustbin_admin.php'); exit;
}

if ($action === 'delete') {
    $id = intval($_GET['id'] ?? 0);
    if ($id) {
        $sql = "DELETE FROM dustbins WHERE id = ? LIMIT 1";
        if ($stmt = mysqli_prepare($connection, $sql)) {
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
    header('Location: dustbin_admin.php'); exit;
}

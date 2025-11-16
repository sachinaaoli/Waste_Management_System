<?php
// login.php - secure login handler (replace your current file)
require_once "1)config.php"; // must define $connection (mysqli)
session_start();

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    // redirect with a short message (login.html can read ?err=)
    header('Location: login.html?err=' . urlencode('Please provide username and password.'));
    exit;
}

/* Fetch user row using prepared statement */
$sql = "SELECT id, username, password, usertype FROM login WHERE username = ? LIMIT 1";
$stmt = mysqli_prepare($connection, $sql);
if (! $stmt) {
    error_log("DB prepare failed: " . mysqli_error($connection));
    header('Location: login.html?err=' . urlencode('Server error. Try again later.'));
    exit;
}
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (! $row) {
    header('Location: login.html?err=' . urlencode('Invalid username or password.'));
    exit;
}

$stored = $row['password'];
$authenticated = false;

/*
  Two storage cases handled:
  1) Properly hashed password (password_hash) -> password_verify
  2) Legacy plain-text stored -> exact compare, then migrate to a hash
*/
if (password_verify($password, $stored)) {
    $authenticated = true;
} elseif (hash_equals($stored, $password)) {
    // Legacy plaintext match — migrate to hashed password
    $authenticated = true;
    $newHash = password_hash($password, PASSWORD_DEFAULT);
    $updateSql = "UPDATE login SET password = ? WHERE id = ?";
    if ($upd = mysqli_prepare($connection, $updateSql)) {
        mysqli_stmt_bind_param($upd, 'si', $newHash, $row['id']);
        mysqli_stmt_execute($upd);
        mysqli_stmt_close($upd);
    } else {
        error_log("DB update failed while migrating password: " . mysqli_error($connection));
        // continue anyway -- user authenticated
    }
}

if (! $authenticated) {
    header('Location: login.html?err=' . urlencode('Invalid username or password.'));
    exit;
}

/* Authentication succeeded */
session_regenerate_id(true);
$_SESSION['user_id'] = intval($row['id']);
$_SESSION['username'] = $row['username'];
$_SESSION['usertype'] = $row['usertype']; // e.g. admin / driver / people

// Redirect according to role - customize page names if needed
switch ($row['usertype']) {
    case 'admin':
        header('Location: admin.php');
        exit;
    case 'driver':
        header('Location: driver_dashboard.php'); // recommended driver dashboard
        exit;
    case 'people':
    default:
        header('Location: index.php');
        exit;
}

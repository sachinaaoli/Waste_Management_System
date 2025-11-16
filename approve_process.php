<?php
// approve_process.php - Approve or reject driver requests
require_once '1)config.php';
session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['usertype'] ?? '') !== 'admin') {
    http_response_code(403);
    echo "Forbidden";
    exit;
}

$action = $_POST['action'] ?? '';
$driver_id = intval($_POST['driver_id'] ?? 0);
$admin_user = intval($_SESSION['user_id']);

if (!in_array($action, ['approve','reject'])) {
    http_response_code(400); echo "Bad action"; exit;
}
if ($driver_id <= 0) { http_response_code(400); echo "Bad driver_id"; exit; }

if ($action === 'reject') {
    // set driver.status = 'rejected'
    $sql = "UPDATE driver SET status = 'rejected' WHERE id = ? LIMIT 1";
    if ($stmt = mysqli_prepare($connection, $sql)) {
        mysqli_stmt_bind_param($stmt, 'i', $driver_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    // log
    $hsql = "INSERT INTO driver_history (driver_id, action, admin_user_id, note) VALUES (?, 'rejected', ?, ?)";
    $note = "Rejected by admin #$admin_user";
    if ($hstmt = mysqli_prepare($connection, $hsql)) {
        mysqli_stmt_bind_param($hstmt, 'iis', $driver_id, $admin_user, $note);
        mysqli_stmt_execute($hstmt);
        mysqli_stmt_close($hstmt);
    }
    header('Location: approve_driver.php?msg=' . urlencode('Driver rejected'));
    exit;
}

// APPROVE path:
$van_id = intval($_POST['van_id'] ?? 0);
$provided_password = trim($_POST['password'] ?? '');

// Basic checks
if ($van_id <= 0) { header('Location: approve_driver.php?err=' . urlencode('Select a van')); exit; }

// fetch driver row to get fullname/phone/email if any
$drvSql = "SELECT fullname, phone, image, age, address FROM driver WHERE id = ? LIMIT 1";
$fullname = $phone = '';
if ($dstmt = mysqli_prepare($connection, $drvSql)) {
    mysqli_stmt_bind_param($dstmt, 'i', $driver_id);
    mysqli_stmt_execute($dstmt);
    $dres = mysqli_stmt_get_result($dstmt);
    $drv = mysqli_fetch_assoc($dres);
    mysqli_stmt_close($dstmt);
    if ($drv) {
        $fullname = $drv['fullname'];
        $phone = $drv['phone'];
    } else {
        header('Location: approve_driver.php?err=' . urlencode('Driver not found')); exit;
    }
}

// Prepare username: try phone or generated
$base_user = preg_replace('/\s+/', '', strtolower($fullname));
if (empty($base_user) && !empty($phone)) $base_user = 'driver' . preg_replace('/\D/','', $phone);
if (empty($base_user)) $base_user = 'driver' . time();
$username = $base_user . rand(10,99);

// Choose password: provided or random
if ($provided_password !== '') {
    $plain_password = $provided_password;
} else {
    $plain_password = bin2hex(random_bytes(4)); // 8 hex chars
}

// create login record (table `login` assumed: username, password, usertype, email?)
// check username uniqueness
$uniqueUser = $username;
$counter = 0;
while (true) {
    $chkSql = "SELECT id FROM login WHERE username = ? LIMIT 1";
    if ($cstmt = mysqli_prepare($connection, $chkSql)) {
        mysqli_stmt_bind_param($cstmt, 's', $uniqueUser);
        mysqli_stmt_execute($cstmt);
        $cres = mysqli_stmt_get_result($cstmt);
        if (mysqli_fetch_assoc($cres)) {
            $counter++;
            $uniqueUser = $username . $counter;
        } else {
            mysqli_stmt_close($cstmt);
            break;
        }
    } else {
        break;
    }
}
$username = $uniqueUser;
$hashed = password_hash($plain_password, PASSWORD_DEFAULT);

// Insert into login table
$insSql = "INSERT INTO login (username, password, usertype) VALUES (?, ?, 'driver')";
if ($istmt = mysqli_prepare($connection, $insSql)) {
    mysqli_stmt_bind_param($istmt, 'ss', $username, $hashed);
    mysqli_stmt_execute($istmt);
    $newLoginId = mysqli_insert_id($connection);
    mysqli_stmt_close($istmt);
} else {
    die("DB error creating login: " . mysqli_error($connection));
}

// Set vans.driver_user_id = new login id and generate van_token
$token = bin2hex(random_bytes(16));
$updateVan = "UPDATE vans SET driver_user_id = ?, van_token = ? WHERE id = ? LIMIT 1";
if ($vstmt = mysqli_prepare($connection, $updateVan)) {
    mysqli_stmt_bind_param($vstmt, 'isi', $newLoginId, $token, $van_id);
    mysqli_stmt_execute($vstmt);
    mysqli_stmt_close($vstmt);
}

// mark driver record as approved and optionally store login_id
$updateDriver = "UPDATE driver SET status = 'approved' WHERE id = ? LIMIT 1";
if ($dst = mysqli_prepare($connection, $updateDriver)) {
    mysqli_stmt_bind_param($dst, 'i', $driver_id);
    mysqli_stmt_execute($dst);
    mysqli_stmt_close($dst);
}

// log history
$hsql = "INSERT INTO driver_history (driver_id, action, admin_user_id, note) VALUES (?, 'approved', ?, ?)";
$note = "Approved and linked to van #$van_id, login id $newLoginId";
if ($hstmt = mysqli_prepare($connection, $hsql)) {
    mysqli_stmt_bind_param($hstmt, 'iis', $driver_id, $admin_user, $note);
    mysqli_stmt_execute($hstmt);
    mysqli_stmt_close($hstmt);
}

// Show credentials & token to admin (in production you'd email them)
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Driver Approved</title></head><body>
  <h2>Driver Approved</h2>
  <p>Driver: <?php echo htmlspecialchars($fullname); ?></p>
  <p>Assigned Van: <?php echo intval($van_id); ?></p>
  <h3>Driver Login Credentials</h3>
  <ul>
    <li>Username: <strong><?php echo htmlspecialchars($username); ?></strong></li>
    <li>Password: <strong><?php echo htmlspecialchars($plain_password); ?></strong></li>
    <li>Login ID: <?php echo intval($newLoginId); ?></li>
  </ul>

  <h3>Van Token (for device):</h3>
  <p><code><?php echo htmlspecialchars($token); ?></code></p>

  <p><a href="approve_driver.php">Back to list</a></p>
</body></html>

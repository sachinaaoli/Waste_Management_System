<?php
// driverdata.php - handle driver signup form upload safely
require_once '1)config.php';
session_start();

// Helper: simple sanitization
function trim_input($v){ return trim($v ?? ''); }

// POST values
$fullname = trim_input($_POST['fullname'] ?? '');
$age = trim_input($_POST['age'] ?? '');
$address = trim_input($_POST['address'] ?? '');
$phone = trim_input($_POST['phone'] ?? '');
$message = trim_input($_POST['message'] ?? '');

// basic validation
$errors = [];
if ($fullname === '') $errors[] = 'Full name required';
if ($age !== '' && !ctype_digit($age)) $errors[] = 'Age must be a number';
if ($phone === '') $errors[] = 'Phone required';

// handle file upload
$uploadDir = __DIR__ . '/driver_images';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

$filename = null;
if (!empty($_FILES['driverimage']) && $_FILES['driverimage']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['driverimage'];
    if ($file['error'] !== UPLOAD_ERR_OK) $errors[] = 'File upload error';
    else {
        $maxSize = 2 * 1024 * 1024; // 2 MB
        if ($file['size'] > $maxSize) $errors[] = 'Image too large (max 2MB)';

        // validate extension & mime
        $allowedExt = ['jpg','jpeg','png'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        $allowedMime = ['image/jpeg','image/png'];
        if (!in_array($ext, $allowedExt) || !in_array($mime, $allowedMime)) {
            $errors[] = 'Only JPG/PNG images allowed';
        }

        if (empty($errors)) {
            // create safe, unique filename
            $filename = bin2hex(random_bytes(8)) . '.' . $ext;
            $dest = $uploadDir . '/' . $filename;
            if (!move_uploaded_file($file['tmp_name'], $dest)) {
                $errors[] = 'Failed to move uploaded file';
            }
        }
    }
}

// If errors, show them and stop (you may redirect instead)
if (!empty($errors)) {
    // For demo, show as plain text. In production redirect back with flash messages.
    header('Content-Type: text/plain; charset=utf-8');
    echo "Errors:\n" . implode("\n", $errors);
    exit;
}

// Insert into DB with prepared statement
$sql = "INSERT INTO driver (fullname, age, address, phone, message, image) VALUES (?, ?, ?, ?, ?, ?)";
if ($stmt = mysqli_prepare($connection, $sql)) {
    // set null for empty age
    $ageVal = ($age === '') ? null : intval($age);
    $imgVal = $filename ?? null;
    mysqli_stmt_bind_param($stmt, 'sissss', $fullname, $ageVal, $address, $phone, $message, $imgVal);
    $ok = mysqli_stmt_execute($stmt);
    if (!$ok) {
        // log error
        error_log('DB insert error: ' . mysqli_error($connection));
        header('Content-Type: text/plain; charset=utf-8');
        echo "DB error when saving record";
        exit;
    }
    mysqli_stmt_close($stmt);
} else {
    error_log('DB prepare error: ' . mysqli_error($connection));
    echo "DB prepare failed";
    exit;
}

// redirect with success (use header redirect)
header('Location: index.php?msg=' . urlencode('Your request recorded. Wait for response.'));
exit;

<?php
// approve_driver.php - Admin page: list pending driver requests and approve
require_once '1)config.php';
session_start();

// REQUIRE admin role: adapt to your session usertype naming
if (!isset($_SESSION['user_id']) || ($_SESSION['usertype'] ?? '') !== 'admin') {
    // Simple redirect to login
    header('Location: login.html');
    exit;
}

// fetch pending drivers
$sql = "SELECT id, fullname, age, address, phone, message, image, status FROM driver ORDER BY id ASC";
$res = mysqli_query($connection, $sql);
if ($res === false) { die("DB error: " . mysqli_error($connection)); }

// fetch vans (for assignment)
$vans = [];
$vsql = "SELECT id, name FROM vans ORDER BY id";
if ($vstmt = mysqli_prepare($connection, $vsql)) {
    mysqli_stmt_execute($vstmt);
    $vres = mysqli_stmt_get_result($vstmt);
    while ($v = mysqli_fetch_assoc($vres)) $vans[] = $v;
    mysqli_stmt_close($vstmt);
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Approve Drivers</title>
<style>
  body{font-family:Arial;padding:12px}
  .card{border:1px solid #ddd;padding:10px;margin:8px;border-radius:6px;background:#fff}
  img{max-width:160px;height:100px;object-fit:cover;border-radius:4px}
  .btn{padding:6px 10px;background:#28a745;color:#fff;border-radius:4px;text-decoration:none}
  .btn-danger{background:#dc3545}
  form.inline{display:inline-block;margin-left:8px}
</style>
</head>
<body>
  <h2>Pending Driver Requests</h2>
  <p><a href="admin.php">Back to Admin</a></p>

  <?php while ($row = mysqli_fetch_assoc($res)): ?>
    <?php
      $id = intval($row['id']);
      $name = htmlspecialchars($row['fullname']);
      $age = htmlspecialchars($row['age']);
      $address = htmlspecialchars($row['address']);
      $phone = htmlspecialchars($row['phone']);
      $message = htmlspecialchars($row['message']);
      $img = !empty($row['image']) && is_file(__DIR__ . '/driver_images/' . $row['image']) ? 'driver_images/' . htmlspecialchars($row['image']) : 'driver_images/default.png';
      $status = $row['status'];
    ?>
    <div class="card">
      <div style="display:flex; gap:12px;">
        <div><img src="<?php echo $img; ?>" alt="driver image"></div>
        <div>
          <strong><?php echo $name; ?></strong><br>
          Age: <?php echo $age; ?><br>
          Phone: <?php echo $phone; ?><br>
          Address: <?php echo $address; ?><br>
          Message: <?php echo nl2br($message); ?><br>
          <div style="margin-top:8px">
            Status: <strong><?php echo htmlspecialchars($status); ?></strong>
          </div>

          <?php if ($status === 'pending'): ?>
            <form class="inline" method="post" action="approve_process.php">
              <input type="hidden" name="action" value="approve">
              <input type="hidden" name="driver_id" value="<?php echo $id; ?>">
              Assign van:
              <select name="van_id" required>
                <option value="">--select van--</option>
                <?php foreach ($vans as $v): ?>
                  <option value="<?php echo intval($v['id']); ?>"><?php echo htmlspecialchars($v['name'] ?? ('Van ' . $v['id'])); ?></option>
                <?php endforeach; ?>
              </select>
              <label>Initial password:
                <input type="text" name="password" value="" placeholder="(leave blank to auto-generate)">
              </label>
              <button class="btn" type="submit">Approve</button>
            </form>

            <form class="inline" method="post" action="approve_process.php" onsubmit="return confirm('Reject this driver request?')">
              <input type="hidden" name="action" value="reject">
              <input type="hidden" name="driver_id" value="<?php echo $id; ?>">
              <button type="submit" class="btn btn-danger">Reject</button>
            </form>
          <?php else: ?>
            <!-- show approved/rejected info -->
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endwhile; ?>

</body>
</html>

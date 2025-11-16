<?php
// driverDataDisplay.php
require_once '1)config.php'; // should set $connection
session_start();

// Optional: require admin role to see pending drivers
// if (!isset($_SESSION['user_id']) || $_SESSION['usertype'] !== 'admin') {
//     header('Location: login.html'); exit;
//}

$query = "SELECT id, fullname, age, address, phone, message, image FROM driver ORDER BY id DESC";
$result = mysqli_query($connection, $query);
if ($result === false) {
    echo "DB error: " . htmlspecialchars(mysqli_error($connection));
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Driver Requests</title>
  <style>
    body { font-family: Arial, sans-serif; margin:12px; }
    a { color: green; padding: 6px; }
    .card { margin:12px; padding:12px; float:left; width:230px; border:1px dashed #222; border-radius:6px; background:#fff; }
    .card img { display:block; margin:0 auto 8px; border-radius:6px; object-fit:cover; }
    .clearfix::after { content:""; display:block; clear:both; }
    .meta { font-size:13px; color:#333; }
    .actions { margin-top:8px; }
  </style>
</head>
<body>
  <h2>Driver Requests</h2>
  <div class="clearfix">
  <?php
    $i = 1;
    while ($row = mysqli_fetch_assoc($result)):
      // safe values
      $id = intval($row['id']);
      $fullname = htmlspecialchars($row['fullname']);
      $age = htmlspecialchars($row['age']);
      $address = htmlspecialchars($row['address']);
      $phone = htmlspecialchars($row['phone']);
      $message = htmlspecialchars($row['message']);
      $image = htmlspecialchars($row['image']);
      $imgpath = "driver_images/" . $image;
      if (!is_file($imgpath)) $imgpath = "driver_images/default.png"; // fallback image
  ?>
    <div class="card">
      <img src="<?php echo $imgpath; ?>" width="160" height="100" alt="driver image">
      <div class="meta">
        <strong><?php echo $i++; ?></strong><br>
        <strong><?php echo $fullname; ?></strong><br>
        Age: <?php echo $age; ?><br>
        Address: <?php echo $address; ?><br>
        Phone: <?php echo $phone; ?><br>
        Message: <?php echo nl2br($message); ?>
      </div>
      <div class="actions">
        <a href="dActiveDrivers.php?id=<?php echo $id; ?>">Move</a> |
        <a href="deleteDriverRequest.php?id=<?php echo $id; ?>" onclick="return confirm('Delete this driver request?')">Delete</a>
      </div>
    </div>
  <?php endwhile; ?>
  </div>
</body>
</html>

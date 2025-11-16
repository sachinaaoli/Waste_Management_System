<?php
// dustbin_admin.php
require_once '1)config.php';
session_start();
// Optionally restrict to admin
// if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'admin') { header('Location: login.html'); exit; }

$dustbins = [];
$sql = "SELECT id, name, address, latitude, longitude, status, notes, created_at FROM dustbins ORDER BY id DESC";
if ($stmt = mysqli_prepare($connection, $sql)) {
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) $dustbins[] = $row;
    mysqli_stmt_close($stmt);
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Manage Dustbins</title>
  <style>
    body{font-family:Arial;padding:12px}
    table{width:100%;border-collapse:collapse}
    th,td{padding:8px;border:1px solid #eee}
    .btn{padding:6px 10px;text-decoration:none;border-radius:4px;background:#4CAF50;color:#fff}
    .btn-danger{background:#d9534f}
  </style>
</head>
<body>
  <h2>Manage Dustbins</h2>
  <p><a class="btn" href="dustbin_form.php">+ Add New Dustbin</a> &nbsp; <a href="dustbin.php">View Map/List</a></p>

  <table>
    <thead>
      <tr><th>#</th><th>Name</th><th>Address</th><th>Lat</th><th>Lng</th><th>Status</th><th>Created</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php if (empty($dustbins)): ?>
        <tr><td colspan="8">No dustbins yet.</td></tr>
      <?php else:
        $i=1;
        foreach ($dustbins as $d): ?>
          <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars($d['name']); ?></td>
            <td><?php echo htmlspecialchars($d['address']); ?></td>
            <td><?php echo htmlspecialchars($d['latitude']); ?></td>
            <td><?php echo htmlspecialchars($d['longitude']); ?></td>
            <td><?php echo htmlspecialchars($d['status']); ?></td>
            <td><?php echo htmlspecialchars($d['created_at']); ?></td>
            <td>
              <a class="btn" href="dustbin_form.php?id=<?php echo $d['id']; ?>">Edit</a>
              <a class="btn btn-danger" href="dustbin_process.php?action=delete&id=<?php echo $d['id']; ?>" onclick="return confirm('Delete this dustbin?')">Delete</a>
            </td>
          </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>

</body>
</html>

<?php
// dustbin_form.php
require_once '1)config.php';
session_start();
// if (!isset($_SESSION['usertype']) || $_SESSION['usertype'] !== 'admin') { header('Location: login.html'); exit; }

$id = intval($_GET['id'] ?? 0);
$mode = $id ? 'Edit' : 'Add';
$record = ['name'=>'','address'=>'','latitude'=>'','longitude'=>'','status'=>'empty','notes'=>''];

if ($id) {
    $sql = "SELECT id,name,address,latitude,longitude,status,notes FROM dustbins WHERE id = ? LIMIT 1";
    if ($stmt = mysqli_prepare($connection, $sql)) {
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $record = mysqli_fetch_assoc($res) ?: $record;
        mysqli_stmt_close($stmt);
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo $mode; ?> Dustbin</title>
  <style>body{font-family:Arial;padding:12px}label{display:block;margin-top:8px}input[type=text],textarea,select{width:100%;padding:8px;border:1px solid #ccc;border-radius:4px}</style>
</head>
<body>
  <h2><?php echo $mode; ?> Dustbin</h2>
  <form method="post" action="dustbin_process.php">
    <input type="hidden" name="action" value="<?php echo $id ? 'update' : 'create'; ?>">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

    <label>Name <input type="text" name="name" required value="<?php echo htmlspecialchars($record['name']); ?>"></label>
    <label>Address <input type="text" name="address" value="<?php echo htmlspecialchars($record['address']); ?>"></label>
    <label>Latitude <input type="text" name="latitude" value="<?php echo htmlspecialchars($record['latitude']); ?>" placeholder="27.70"></label>
    <label>Longitude <input type="text" name="longitude" value="<?php echo htmlspecialchars($record['longitude']); ?>" placeholder="85.34"></label>
    <label>Status
      <select name="status">
        <?php $opts=['empty','half','full','overflow']; foreach($opts as $o): ?>
          <option value="<?php echo $o; ?>" <?php if($record['status']==$o) echo 'selected'; ?>><?php echo ucfirst($o); ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Notes <textarea name="notes" rows="4"><?php echo htmlspecialchars($record['notes']); ?></textarea></label>

    <p>
      <button type="submit">Save</button>
      <a href="dustbin_admin.php">Cancel</a>
    </p>
  </form>
</body>
</html>

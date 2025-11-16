<?php
// driver_location_sender.php
require_once '1)config.php';
session_start();

// require login for driver
if (!isset($_SESSION['user_id'])) {
    // For testing you can set a session manually or remove this redirect
    // header('Location: login.html'); exit;
}

$user_id = intval($_SESSION['user_id'] ?? 0);

// fetch van mapped to this user
$van_id = 0;
$van_token = '';
if ($user_id > 0) {
    $sql = "SELECT id, van_token FROM vans WHERE driver_user_id = ? LIMIT 1";
    if ($stmt = mysqli_prepare($connection, $sql)) {
        mysqli_stmt_bind_param($stmt, 'i', $user_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($r = mysqli_fetch_assoc($res)) {
            $van_id = intval($r['id']);
            $van_token = $r['van_token'];
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Driver Location Sender</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <style>body{font-family:Arial;padding:12px}button{padding:10px 14px;margin:6px}#status{margin-top:10px}</style>
</head>
<body>
  <h2>Driver Location Sender</h2>
  <p>Logged-in user id: <strong><?php echo htmlspecialchars($user_id ?: 'N/A'); ?></strong></p>
  <p>Van ID: <strong id="vanIdDisplay"><?php echo intval($van_id); ?></strong></p>

  <?php if (!$van_id || !$van_token): ?>
    <div style="color:darkred">No van assigned or token missing. Contact admin to assign a van.</div>
  <?php endif; ?>

  <button id="startBtn"<?php if(!$van_id || !$van_token) echo ' disabled'; ?>>Start Tracking</button>
  <button id="stopBtn" disabled>Stop Tracking</button>

  <div id="status">Not started</div>

<script>
const VAN_ID = <?php echo intval($van_id); ?>;
const VAN_TOKEN = '<?php echo addslashes($van_token); ?>';
const UPDATE_URL = 'update_van_location.php';
const UPDATE_INTERVAL_MS = 10000;
let timerId = null;
const statusEl = document.getElementById('status');
const startBtn = document.getElementById('startBtn');
const stopBtn = document.getElementById('stopBtn');

function showStatus(msg) { statusEl.innerHTML = msg; }

async function sendPositionOnce() {
  if (!navigator.geolocation) {
    showStatus('Geolocation not supported.');
    return;
  }
  navigator.geolocation.getCurrentPosition(async pos => {
    const lat = pos.coords.latitude;
    const lng = pos.coords.longitude;
    const fm = new FormData();
    fm.append('van', VAN_ID);
    fm.append('lat', lat);
    fm.append('lng', lng);
    fm.append('token', VAN_TOKEN);
    try {
      const res = await fetch(UPDATE_URL, { method:'POST', body: fm });
      const data = await res.json().catch(()=>null);
      if (res.ok && data && data.ok) {
        showStatus('Location sent: ' + lat.toFixed(6) + ', ' + lng.toFixed(6));
      } else {
        const err = (data && data.error) ? data.error : ('HTTP '+res.status);
        showStatus('Send failed: ' + err);
        console.error('update failed', data);
      }
    } catch (e) {
      showStatus('Network error sending location.');
      console.error(e);
    }
  }, err => {
    showStatus('GPS error: ' + err.message);
  }, { enableHighAccuracy: true, timeout: 15000 });
}

startBtn.addEventListener('click', () => {
  if (timerId) return;
  if (!VAN_ID || !VAN_TOKEN) {
    alert('No van mapping found for this account. Contact admin.');
    return;
  }
  sendPositionOnce();
  timerId = setInterval(()=> sendPositionOnce(), UPDATE_INTERVAL_MS);
  startBtn.disabled = true; stopBtn.disabled = false;
  showStatus('Tracking started.');
});

stopBtn.addEventListener('click', () => {
  if (timerId) { clearInterval(timerId); timerId = null; }
  startBtn.disabled = false; stopBtn.disabled = true;
  showStatus('Tracking stopped.');
});
</script>
</body>
</html>

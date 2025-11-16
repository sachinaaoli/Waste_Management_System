<?php
// driver_dashboard.php
require_once '1)config.php';
session_start();

// Require login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

$user_id = intval($_SESSION['user_id']);

// Fetch assigned van
$van = null;
$van_id = 0;
$sql = "SELECT id, name, latitude, longitude, updated_at FROM vans WHERE driver_user_id=? LIMIT 1";
if ($stmt = $connection->prepare($sql)) {
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $van = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($van) $van_id = intval($van['id']);
}

// Fetch dustbins (limited)
$dustbins = [];
$dsql = "SELECT id, name, address, latitude, longitude, status, notes FROM dustbins ORDER BY id DESC LIMIT 500";
if ($dstmt = $connection->prepare($dsql)) {
    $dstmt->execute();
    $dustbins = $dstmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $dstmt->close();
}

// Fetch recent dustbin history
$history = [];
$hsql = "SELECT dh.id, dh.dustbin_id, dh.status, dh.note, dh.user_id, dh.changed_at, d.name AS dustbin_name
         FROM dustbin_history dh
         LEFT JOIN dustbins d ON d.id = dh.dustbin_id
         ORDER BY dh.changed_at DESC LIMIT 20";
if ($hstmt = $connection->prepare($hsql)) {
    $hstmt->execute();
    $history = $hstmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $hstmt->close();
}

// Fetch van history
$van_history = [];
if ($van_id) {
    $vhsql = "SELECT id, van_id, latitude, longitude, recorded_at FROM van_history WHERE van_id=? ORDER BY recorded_at DESC LIMIT 20";
    if ($vhstmt = $connection->prepare($vhsql)) {
        $vhstmt->bind_param('i', $van_id);
        $vhstmt->execute();
        $van_history = $vhstmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $vhstmt->close();
    }
}

// Fetch scrap orders
$scrap_orders = [];
$squery = "SELECT * FROM cart ORDER BY id DESC";
if ($sresult = $connection->query($squery)) {
    while ($row = $sresult->fetch_assoc()) {
        $scrap_orders[] = $row;
    }
}

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8"/>
<title>Driver Dashboard</title>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<style>
body{font-family:Arial,Helvetica,sans-serif;margin:12px;background:#f6f7f9}
header{display:flex;align-items:center;gap:12px;margin-bottom:10px}
h1{margin:0;font-size:20px}
.muted{color:#666;font-size:13px}
.btn{display:inline-block;padding:8px 10px;background:#007bff;color:#fff;border-radius:4px;text-decoration:none}
.btn-red{background:#dc3545}
#map{height:420px;border-radius:6px;border:1px solid #ccc}
.grid{display:flex;gap:12px}
.left{flex:2}
.right{flex:1}
.card{background:#fff;padding:12px;border-radius:6px;border:1px solid #e6e6e6;margin-bottom:12px}
table{width:100%;border-collapse:collapse}
th,td{padding:6px;border-bottom:1px solid #eee;font-size:13px;text-align:left}
.status-empty{color:green}
.status-half{color:orange}
.status-full{color:red}
.status-overflow{color:darkred}
select.inline-status{padding:4px}
button{padding:4px 6px;border:none;border-radius:3px;background:#007bff;color:#fff;cursor:pointer}
button:disabled{background:#ccc;cursor:not-allowed;}
</style>
</head>
<body>

<header>
  <h1>Driver Dashboard</h1>
  <div class="muted">User: <?=htmlspecialchars($_SESSION['username'] ?? '')?></div>
  <div style="margin-left:auto">
    <a class="btn" href="driver_location_sender.php" target="_blank">Open Tracking Sender</a>
    <a class="btn btn-red" href="logout.php">Logout</a>
  </div>
</header>

<div class="card">
  <strong>Assigned Van:</strong>
  <?php if($van): ?>
    <div>Van: <strong><?=htmlspecialchars($van['name'])?></strong> — ID: <?=$van['id']?></div>
    <div class="muted">Last known: <?=htmlspecialchars($van['updated_at'])?></div>
    <div class="muted">Lat: <?=htmlspecialchars($van['latitude'])?>, Lng: <?=htmlspecialchars($van['longitude'])?></div>
  <?php else: ?>
    <div class="muted">No van assigned.</div>
  <?php endif; ?>
</div>

<div class="grid">
<div class="left">
  <div class="card"><div id="map"></div></div>

  <div class="card">
    <strong>Recent Van Locations</strong>
    <table>
      <thead><tr><th>#</th><th>Lat</th><th>Lng</th><th>Time</th></tr></thead>
      <tbody id="vanHistoryBody">
      <?php if(empty($van_history)): ?>
        <tr><td colspan="4" class="muted">No van history available.</td></tr>
      <?php else: 
        $i=1;
        foreach($van_history as $vh): ?>
        <tr>
          <td><?=$i++?></td>
          <td><?=htmlspecialchars($vh['latitude'])?></td>
          <td><?=htmlspecialchars($vh['longitude'])?></td>
          <td><?=htmlspecialchars($vh['recorded_at'])?></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="right">
  <div class="card">
    <strong>Dustbins</strong>
    <div style="max-height:220px;overflow:auto;margin-top:8px">
      <table>
        <thead><tr><th>#</th><th>Name</th><th>Status</th></tr></thead>
        <tbody id="dustbinListBody">
        <?php if(empty($dustbins)): ?>
          <tr><td colspan="3" class="muted">No dustbins found.</td></tr>
        <?php else: 
          $j=1;
          foreach($dustbins as $d): ?>
          <tr>
            <td><?=$j++?></td>
            <td><?=htmlspecialchars($d['name'])?></td>
            <td class="status-<?=htmlspecialchars($d['status'])?>"><?=htmlspecialchars($d['status'])?></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <strong>Recent Activity (Dustbins)</strong>
    <div style="max-height:260px;overflow:auto;margin-top:8px" id="historyPanel">
      <?php if(empty($history)): ?>
        <div class="muted">No recent activity.</div>
      <?php else: foreach($history as $h): ?>
        <div style="margin-bottom:8px">
          <strong><?=htmlspecialchars($h['dustbin_name'] ?? ('#'.$h['dustbin_id']))?></strong>
          <div class="muted"><?=htmlspecialchars($h['status'])?> — <?=htmlspecialchars($h['changed_at'])?></div>
          <?php if(!empty($h['note'])): ?><div><?=htmlspecialchars($h['note'])?></div><?php endif; ?>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>

  <div class="card">
    <strong>Scrap Orders</strong>
    <div style="max-height:260px;overflow:auto;margin-top:8px">
      <table>
        <thead><tr><th>#</th><th>Customer</th><th>Phone</th><th>Items</th><th>Total</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php $sno=1; foreach($scrap_orders as $srow): 
          $items = json_decode($srow['items'], true);
          $items_text = '';
          if(!empty($items)) {
            foreach($items as $item) $items_text .= htmlspecialchars($item['name']).' x '.$item['quantity'].' '.$item['unit'].'<br>';
          }
          $status = $srow['status'] ?? 'pending';
        ?>
        <tr id="orderRow_<?=$srow['id']?>">
          <td><?=$sno++?></td>
          <td><?=htmlspecialchars($srow['firstname'].' '.$srow['lastname'])?></td>
          <td><?=htmlspecialchars($srow['phone'])?></td>
          <td><?=$items_text?></td>
          <td>Rs. <?=number_format($srow['total_cost'],2)?></td>
          <td id="status_<?=$srow['id']?>"><?=htmlspecialchars($status)?></td>
          <td>
            <?php if($status!=='completed'): ?>
              <button onclick="markCompleted(<?=$srow['id']?>)">Mark Completed</button>
            <?php else: ?> - <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
// JS for polling map, dustbins, and updating van history
const VAN_ID = <?=$van_id?>;
const POLL_MS = 8000;
const vanApi = VAN_ID ? 'van_location_api.php?van='+VAN_ID : null;
const dustbinApi = 'dustbin_api.php';
const updateUrl = 'dustbin_status_update.php';

const map = L.map('map').setView([27.7015,85.3421], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19}).addTo(map);

let vanMarker = null;
let dustbinMarkers = {};

function escapeHtml(s){ return (s||'').toString().replace(/[&<>"']/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
function statusColor(status){ return {empty:'green',half:'orange',full:'red',overflow:'darkred'}[status]||'blue'; }

async function pollVan() {
  if(!vanApi) return;
  try {
    const r = await fetch(vanApi,{cache:'no-store'});
    const data = await r.json();
    const lat = parseFloat(data.lat), lng = parseFloat(data.lng);
    if(!isFinite(lat)||!isFinite(lng)) return;
    if(!vanMarker){
      vanMarker=L.marker([lat,lng],{title:'Your van'}).addTo(map).bindPopup('Your van');
      map.setView([lat,lng],14);
    }else vanMarker.setLatLng([lat,lng]);
    prependVanHistoryRow(lat,lng,data.updated||'');
  }catch(e){console.error(e);}
}

async function pollDustbins() {
  try{
    const r = await fetch(dustbinApi+'?',{cache:'no-store'});
    const data = await r.json();
    updateDustbinsOnMap(data);
    updateDustbinList(data);
  }catch(e){console.error(e);}
}

function updateDustbinsOnMap(data){
  const seen = new Set();
  data.forEach(d=>{
    seen.add(String(d.id));
    const lat=parseFloat(d.latitude), lng=parseFloat(d.longitude);
    if(!isFinite(lat)||!isFinite(lng)) return;
    if(!dustbinMarkers[d.id]){
      const m=L.circleMarker([lat,lng],{radius:8,fillColor:statusColor(d.status),color:'#000',weight:1,fillOpacity:0.9}).addTo(map);
      m.bindPopup(buildPopupHtml(d));
      dustbinMarkers[d.id]=m;
    }else{
      dustbinMarkers[d.id].setLatLng([lat,lng]);
      dustbinMarkers[d.id].setStyle({fillColor:statusColor(d.status)});
      dustbinMarkers[d.id].getPopup().setContent(buildPopupHtml(d));
    }
  });
  Object.keys(dustbinMarkers).forEach(id=>{ if(!seen.has(id)){ map.removeLayer(dustbinMarkers[id]); delete dustbinMarkers[id]; } });
}

function buildPopupHtml(d){
  return `<strong>${escapeHtml(d.name)}</strong><br>${escapeHtml(d.address||'')}<br>
    Status:<select id="popup_status_${d.id}">
      <option value="empty"${d.status==='empty'?' selected':''}>empty</option>
      <option value="half"${d.status==='half'?' selected':''}>half</option>
      <option value="full"${d.status==='full'?' selected':''}>full</option>
      <option value="overflow"${d.status==='overflow'?' selected':''}>overflow</option>
    </select>
    <button onclick="updateStatus(${d.id},document.getElementById('popup_status_${d.id}'))">Update</button>
    <div style="margin-top:6px"><small>${escapeHtml(d.notes||'')}</small></div>`;
}

function updateDustbinList(data){
  const tbody=document.getElementById('dustbinListBody'); tbody.innerHTML='';
  data.forEach((d,i)=>{
    const tr=document.createElement('tr');
    tr.innerHTML=`<td>${i+1}</td><td>${escapeHtml(d.name)}</td><td>
      <select class="inline-status" onchange="updateStatus(${d.id},this)">
        <option value="empty"${d.status==='empty'?' selected':''}>empty</option>
        <option value="half"${d.status==='half'?' selected':''}>half</option>
        <option value="full"${d.status==='full'?' selected':''}>full</option>
        <option value="overflow"${d.status==='overflow'?' selected':''}>overflow</option>
      </select></td>`;
    tbody.appendChild(tr);
  });
}

function prependVanHistoryRow(lat,lng,updated){
  const tbody=document.getElementById('vanHistoryBody');
  const tr=document.createElement('tr');
  tr.innerHTML=`<td>•</td><td>${lat.toFixed(6)}</td><td>${lng.toFixed(6)}</td><td>${escapeHtml(updated)}</td>`;
  tbody.insertBefore(tr,tbody.firstChild);
  while(tbody.childElementCount>20) tbody.removeChild(tbody.lastChild);
}

async function updateStatus(id,selectEl){
  const newStatus=selectEl.value;
  if(!confirm('Change status to "'+newStatus+'"?')){ pollDustbins(); return; }
  try{
    const fm=new FormData(); fm.append('id',id); fm.append('status',newStatus);
    const res=await fetch(updateUrl,{method:'POST',body:fm});
    const data=await res.json();
    if(data.error) alert('Error: '+data.error);
    else await pollDustbins();
  }catch(e){alert('Network error');console.error(e);}
}

function markCompleted(orderId){
  if(!confirm('Mark this order as completed?')) return;
  fetch('mark_order_completed.php',{method:'POST',body:new URLSearchParams({id:orderId})})
    .then(r=>r.json()).then(d=>{
      if(d.ok) document.getElementById('status_'+orderId).innerText='completed';
      else alert('Error marking completed');
    }).catch(e=>alert('Network error'));
}

pollDustbins(); pollVan(); setInterval(()=>{pollDustbins(); pollVan();},POLL_MS);
</script>
</body>
</html>

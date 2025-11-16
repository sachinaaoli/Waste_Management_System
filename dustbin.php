<?php
// dustbin.php — with status update integration
session_start();
require_once "1)config.php";
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Available Dustbins</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <style>
    body { font-family: Arial, sans-serif; margin: 12px; background:#f8f9fa; }
    h1 { text-align:center; margin-bottom: 10px; }
    .controls { background:#fff; padding:8px; border:1px solid #ddd; border-radius:6px; margin-bottom:12px; display:flex; gap:8px; align-items:center; }
    #map { height:450px; border:1px solid #ccc; border-radius:6px; margin-bottom:12px; }
    table { width:100%; border-collapse:collapse; background:#fff; border-radius:6px; overflow:hidden; }
    th, td { padding:8px; border:1px solid #eaeaea; font-size:14px; text-align:left; }
    th { background:#f1f1f1; }
    select.inline-status { width:100px; padding:4px; }
    button { padding:6px 10px; border:0; background:#4CAF50; color:#fff; border-radius:4px; cursor:pointer; }
    .muted { color:#666; font-size:13px; margin-left:6px; }
  </style>
</head>
<body>
  <h1>Available Dustbins</h1>

  <div class="controls">
    <label>Search: <input id="searchInput" placeholder="name or address"></label>
    <label>Status:
      <select id="filterStatus">
        <option value="">All</option>
        <option value="empty">Empty</option>
        <option value="half">Half</option>
        <option value="full">Full</option>
        <option value="overflow">Overflow</option>
      </select>
    </label>
    <button id="searchBtn">Apply</button>
    <span id="info" class="muted"> </span>
    <span style="margin-left:auto">Total: <strong id="count">0</strong></span>
  </div>

  <div id="map"></div>

  <h3>Dustbin List</h3>
  <table>
    <thead>
      <tr><th>#</th><th>Name</th><th>Address</th><th>Lat</th><th>Lng</th><th>Status</th><th>Notes</th></tr>
    </thead>
    <tbody id="listBody"></tbody>
  </table>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const API_URL = "dustbin_api.php";
const UPDATE_URL = "dustbin_status_update.php";
const POLL_INTERVAL = 10000;

let map = L.map('map').setView([27.7015,85.3421], 14);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19}).addTo(map);

let markers = {}; // id -> marker

function escapeHtml(s) {
  return (s||'').toString().replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
}
function statusColor(status) {
  return { 'empty':'green','half':'orange','full':'red','overflow':'darkred' }[status] || 'blue';
}

function getQuery() {
  const q = document.getElementById('searchInput').value.trim();
  const s = document.getElementById('filterStatus').value;
  const parts = [];
  if (q) parts.push('q=' + encodeURIComponent(q));
  if (s) parts.push('status=' + encodeURIComponent(s));
  return parts.length ? ('?' + parts.join('&')) : '';
}

async function fetchDustbins() {
  document.getElementById('info').textContent = "Loading...";
  try {
    const r = await fetch(API_URL + getQuery(), {cache:'no-store'});
    if (!r.ok) throw new Error('HTTP ' + r.status);
    const data = await r.json();
    renderData(data);
  } catch (e) {
    console.error(e);
    document.getElementById('info').textContent = "Error loading data";
  } finally {
    document.getElementById('info').textContent = "";
  }
}

function renderData(data) {
  document.getElementById('count').textContent = data.length;
  const tbody = document.getElementById('listBody');
  tbody.innerHTML = '';
  const seen = new Set();

  data.forEach((d, idx) => {
    seen.add(String(d.id));
    // markers
    const lat = parseFloat(d.latitude);
    const lng = parseFloat(d.longitude);
    if (isFinite(lat) && isFinite(lng)) {
      let popupHtml = `
        <strong>${escapeHtml(d.name)}</strong><br>
        ${escapeHtml(d.address || '')}<br>
        Status:
        <select id="popup_status_${d.id}">
          <option value="empty"${d.status==='empty'?' selected':''}>empty</option>
          <option value="half"${d.status==='half'?' selected':''}>half</option>
          <option value="full"${d.status==='full'?' selected':''}>full</option>
          <option value="overflow"${d.status==='overflow'?' selected':''}>overflow</option>
        </select>
        <button onclick="(function(){ const s = document.getElementById('popup_status_${d.id}'); updateStatus(${d.id}, s); })()">Update</button>
        <br><small>${escapeHtml(d.notes || '')}</small>
      `;

      if (!markers[d.id]) {
        const m = L.circleMarker([lat, lng], {
          radius: 8, fillColor: statusColor(d.status), color:'#000', weight:1, fillOpacity:0.9
        }).addTo(map);
        m.bindPopup(popupHtml);
        markers[d.id] = m;
      } else {
        markers[d.id].setLatLng([lat,lng]);
        markers[d.id].setStyle({ fillColor: statusColor(d.status) });
        markers[d.id].getPopup().setContent(popupHtml);
      }
    }

    // table row (status inline select)
    const statusSelect = `<select class="inline-status" onchange="updateStatus(${d.id}, this)">
      <option value="empty"${d.status==='empty'?' selected':''}>empty</option>
      <option value="half"${d.status==='half'?' selected':''}>half</option>
      <option value="full"${d.status==='full'?' selected':''}>full</option>
      <option value="overflow"${d.status==='overflow'?' selected':''}>overflow</option>
    </select>`;

    const tr = document.createElement('tr');
    tr.innerHTML = `<td>${idx+1}</td>
                    <td>${escapeHtml(d.name)}</td>
                    <td>${escapeHtml(d.address || '')}</td>
                    <td>${escapeHtml(d.latitude)}</td>
                    <td>${escapeHtml(d.longitude)}</td>
                    <td>${statusSelect}</td>
                    <td>${escapeHtml(d.notes || '')}</td>`;
    tbody.appendChild(tr);
  });

  // remove markers that are gone
  Object.keys(markers).forEach(id => {
    if (!seen.has(id)) {
      map.removeLayer(markers[id]);
      delete markers[id];
    }
  });

  // adjust bounds
  const points = Object.values(markers).map(m => m.getLatLng());
  if (points.length) {
    const bounds = L.latLngBounds(points);
    map.fitBounds(bounds.pad(0.2));
  }
}

// updateStatus: called by popup button or inline select
async function updateStatus(id, selectEl) {
  const newStatus = selectEl.value;
  if (!confirm('Change status to "' + newStatus + '"?')) return;
  try {
    const fm = new FormData();
    fm.append('id', id);
    fm.append('status', newStatus);
    const res = await fetch(UPDATE_URL, { method: 'POST', body: fm });
    if (!res.ok) {
      alert('Server error: ' + res.status);
      return;
    }
    const data = await res.json();
    if (data.error) {
      alert('Error: ' + data.error);
      return;
    }
    // success -> refresh data so marker color and table reflect new status
    fetchDustbins();
    // optional small toast:
    // alert('Status updated');
  } catch (e) {
    console.error(e);
    alert('Network error');
  }
}

document.getElementById('searchBtn').addEventListener('click', fetchDustbins);
document.getElementById('filterStatus').addEventListener('change', fetchDustbins);
document.getElementById('searchInput').addEventListener('keyup', e => { if (e.key === 'Enter') fetchDustbins(); });

fetchDustbins();
setInterval(fetchDustbins, POLL_INTERVAL);
</script>
</body>
</html>

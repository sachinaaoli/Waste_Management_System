<?php require_once '1)config.php'; ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8"/>
  <title>Live Van Map</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <style>#map{height:600px;width:100%;max-width:1000px}#info{margin:8px 0}</style>
</head>
<body>
  <h2>Van Live Map</h2>
  <div id="info">Loading...</div>
  <div id="map"></div>

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    const VAN_ID = parseInt((new URLSearchParams(window.location.search)).get('van')) || 1;
    const map = L.map('map').setView([27.7,85.32], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{maxZoom:19}).addTo(map);
    let marker = null;

    async function poll(){
      try {
        const res = await fetch('van_location_api.php?van=' + VAN_ID, {cache:'no-store'});
        const data = await res.json();
        if (data.error) {
          document.getElementById('info').textContent = data.error;
          return;
        }
        const lat = parseFloat(data.lat), lng = parseFloat(data.lng);
        document.getElementById('info').textContent = 'Van #' + VAN_ID + ' — Updated: ' + (data.updated || 'n/a');
        if (!marker) {
          marker = L.marker([lat, lng]).addTo(map).bindPopup('Van #' + VAN_ID).openPopup();
          map.setView([lat, lng], 14);
        } else {
          marker.setLatLng([lat, lng]);
        }
      } catch (e) {
        document.getElementById('info').textContent = 'Error fetching location';
        console.error(e);
      }
    }

    poll();
    setInterval(poll, 8000);
  </script>
</body>
</html>

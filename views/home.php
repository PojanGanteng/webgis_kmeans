<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>WebGIS Kerusakan Jalan</title>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<style>
#map {
    width: 100%;
    height: 90vh;
}
</style>

</head>
<body>

<h3 style="padding:10px;">WebGIS Kerusakan Jalan</h3>

<a href="index.php?p=login" 
   style="padding:6px 12px; background:#007bff; color:white; text-decoration:none; border-radius:4px;">
    Login Admin
</a>
<br><br>


<div id="map"></div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
var map = L.map('map').setView([2.3, 99.8], 11);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19
}).addTo(map);

fetch("api/geojson.php")
    .then(res => res.json())
    .then(data => {
        L.geoJSON(data, {
            style: feature => ({
                color: feature.properties.color || "blue",
                weight: 3
            })
        }).addTo(map);
    });
</script>

</body>
</html>

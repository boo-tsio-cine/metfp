<!DOCTYPE html>
<html>
<head>
    <title>Carte de Madagascar</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        #map { height: 600px; }
    </style>
</head>
<body>

<h1>Carte de Madagascar</h1>
<div id="map"></div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    // Initialiser la carte centrée sur Madagascar
    var map = L.map('map').setView([-18.7669, 46.8691], 6);

    // Ajouter les tuiles OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
    }).addTo(map);

    // Ajouter un marqueur sur Madagascar
    L.marker([-18.7669, 46.8691]).addTo(map)
        .bindPopup('Bienvenue à Madagascar!')
        .openPopup();
</script>

</body>
</html>
</html>

<!DOCTYPE html>
<html>
<head>
<title>Nearby Party Halls</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<style>
body{
    margin:0;
    font-family:Segoe UI;
}

#map{
    height:100vh;
}

.back-btn{
    position:absolute;
    top:15px;
    left:15px;
    background:#2563eb;
    color:white;
    padding:10px 15px;
    border-radius:8px;
    text-decoration:none;
    z-index:1000;
}

.map-type{
    position:absolute;
    top:15px;
    right:15px;
    z-index:1000;
}

.map-type button{
    padding:8px 10px;
    margin-left:5px;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
</style>
</head>

<body>

<a href="welcome.php" class="back-btn">⬅ Back</a>

<div class="map-type">
    <button onclick="setNormal()">Map</button>
    <button onclick="setSatellite()">Satellite</button>
</div>

<div id="map"></div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
let map, normalLayer, satelliteLayer;

navigator.geolocation.getCurrentPosition(success, error);

function success(position){

    const lat = position.coords.latitude;
    const lon = position.coords.longitude;

    map = L.map('map').setView([lat, lon], 14);

    normalLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png');
    satelliteLayer = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'
    );

    normalLayer.addTo(map);

    // 📍 User marker
    L.marker([lat, lon])
        .addTo(map)
        .bindPopup("📍 You are here")
        .openPopup();

    // 🔥 PASTE YOUR API URL HERE
    let apiUrl = "https://api.geoapify.com/v1/geocode/search?text=38%20Upper%20Montagu%20Street%2C%20Westminster%20W1H%201LJ%2C%20United%20Kingdom&apiKey=YOUR_API_KEY";

    // Replace latitude & longitude dynamically if needed
    apiUrl = apiUrl.replace("LAT", lat).replace("LON", lon);

    fetch(apiUrl)
    .then(res => res.json())
    .then(data => {

        // 👇 Geoapify format
        if(data.features){

            data.features.forEach(place => {

                const p = place.properties;

                const name = p.name || "Party Hall";
                const dist = p.distance ? (p.distance/1000).toFixed(2) + " km" : "";

                L.marker([p.lat, p.lon])
                    .addTo(map)
                    .bindPopup(`
                        🏢 <b>${name}</b><br>
                        📍 ${p.address_line1 || ""}<br>
                        📏 ${dist}
                    `);
            });

        } else {
            alert("No halls found 😕");
        }

    })
    .catch(err => {
        console.log(err);
        alert("Error fetching halls");
    });
}

// 🌍 Map toggle
function setNormal(){
    map.removeLayer(satelliteLayer);
    normalLayer.addTo(map);
}

function setSatellite(){
    map.removeLayer(normalLayer);
    satelliteLayer.addTo(map);
}

function error(){
    alert("Please allow location access");
}
</script>

</body>
</html>
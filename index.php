<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Kecamatan & Peta</title>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<style>
body, html {
    height: 100%;
    margin: 0;
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #ffd6e8, #ffe0f0, #ffe8f5, #e0d7ff, #c3e4ff);
    background-size: 400% 400%;
    animation: gradientMove 10s ease infinite;
    color: #333;
}

@keyframes gradientMove {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

h1 {
    text-align: center;
    color: #d63384;
    margin: 20px 0;
    text-shadow: 2px 2px 6px rgba(255, 200, 230, 0.6);
}

/* Tombol Tengah */
.center-button {
    text-align: center;
    margin: 20px 0;
}

.center-button a {
    display: inline-block;
    background: linear-gradient(45deg, #ff80bf, #ffb3d9, #ff99cc);
    color: #fff;
    padding: 10px 20px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s ease;
    box-shadow: 0 4px 8px rgba(255, 105, 180, 0.3);
    margin: 0 5px;
}

.center-button a:hover {
    transform: scale(1.05);
    background: linear-gradient(45deg, #ff66b2, #ff99cc, #ffb3e6);
}

/* Tabel */
table {
    width: 90%;
    margin: 20px auto;
    border-collapse: collapse;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    background-color: #fff;
}

th {
    background: linear-gradient(45deg, #ffb6c1, #ffcce0, #ffd6f0);
    color: #5a004b;
    padding: 12px;
}

td {
    padding: 10px;
    border-bottom: 1px solid #ffe6f0;
    font-size: 14px;
}

tr:nth-child(even) { background-color: #fff4f8; }
tr:hover { background-color: #ffe0f2; }

/* Tombol Aksi */
.aksi a {
    padding: 5px 10px;
    border-radius: 10px;
    color: white;
    font-size: 12px;
    text-decoration: none;
    margin: 2px;
}
.hapus { background-color: #ff5c8d; }
.edit { background-color: #4CAF50; }
.hapus:hover { background-color: #e04a76; }
.edit:hover { background-color: #45a049; }

/* Peta */
#map {
    height: 500px;
    width: 90%;
    margin: 20px auto;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    display: none;
    opacity: 0;
    transform: scale(0.98);
    transition: opacity 0.6s ease, transform 0.6s ease;
}

#map.show {
    opacity: 1;
    transform: scale(1);
}
</style>
</head>

<body>
<h1>🌸 Web GIS Kecamatan Sleman 🌈</h1>

<!-- Tombol -->
<div class="center-button">
    <a href='input_pgweb8/index.html'>+ Input Data</a>
    <a href='#' id="showMapBtn">🌍 Lihat Peta</a>
</div>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "latihan_8";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) { die("Koneksi gagal: " . $conn->connect_error); }

$sql = "SELECT * FROM data_kecamatan";
$result = $conn->query($sql);

$kecamatan_data = [];

if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr><th>ID</th><th>Nama Kecamatan</th><th>Longitude</th><th>Latitude</th><th>Luas</th><th>Jumlah Penduduk</th><th colspan='2'>Aksi</th></tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["kecamatan"]."</td>
                <td>".$row["longitude"]."</td>
                <td>".$row["latitude"]."</td>
                <td>".$row["luas"]."</td>
                <td>".$row["jumlah_penduduk"]."</td>
                <td class='aksi'><a href='hapus.php?id=".$row["id"]."' class='hapus' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Hapus</a></td>
                <td class='aksi'><a href='edit.php?id=".$row["id"]."' class='edit'>Edit</a></td>
              </tr>";

        $kecamatan_data[] = [
            "nama" => $row["kecamatan"],
            "lat" => (float)$row["latitude"],
            "lng" => (float)$row["longitude"],
            "luas" => $row["luas"],
            "penduduk" => $row["jumlah_penduduk"]
        ];
    }
    echo "</table>";
} else { echo "<p style='text-align:center;'>0 hasil</p>"; }
$conn->close();
?>

<div id="map"></div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
var kecamatanData = <?php echo json_encode($kecamatan_data); ?>;
var map;
var mapInitialized = false;

document.getElementById("showMapBtn").addEventListener("click", function() {
    var mapDiv = document.getElementById("map");

    if (mapDiv.style.display === "none") {
        mapDiv.style.display = "block";
        setTimeout(() => mapDiv.classList.add("show"), 10);

        if (!mapInitialized) {
            map = L.map('map').setView([-7.8, 110.4], 10);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            kecamatanData.forEach(function(kec) {
                L.marker([kec.lat, kec.lng])
                .addTo(map)
                .bindPopup("<b>" + kec.nama + "</b><br>Luas: " + kec.luas + " km²<br>Penduduk: " + kec.penduduk);
            });

            mapInitialized = true;
        }

    } else {
        mapDiv.classList.remove("show");
        setTimeout(() => mapDiv.style.display = "none", 600);
    }
});
</script>

</body>
</html>

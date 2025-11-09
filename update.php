<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "latihan_8";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$id = $_POST['id'];
$kecamatan = $_POST['kecamatan'];
$longitude = $_POST['longitude'];
$latitude = $_POST['latitude'];
$luas = $_POST['luas'];
$jumlah_penduduk = $_POST['jumlah_penduduk'];

$sql = "UPDATE data_kecamatan 
        SET kecamatan='$kecamatan', 
            longitude=$longitude, 
            latitude=$latitude, 
            luas=$luas, 
            jumlah_penduduk=$jumlah_penduduk 
        WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "<script>
            alert('Data berhasil diperbarui!');
            window.location.href='index.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal memperbarui data!');
            window.location.href='index.php';
          </script>";
}

$conn->close();
?>

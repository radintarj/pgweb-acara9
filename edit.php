<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "latihan_8";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$id = $_GET['id'];
$sql = "SELECT * FROM data_kecamatan WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    echo "Data tidak ditemukan!";
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Kecamatan</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #ffe0f0, #f9e0ff, #e0f7ff);
            text-align: center;
            margin-top: 40px;
        }
        input, button {
            padding: 10px;
            margin: 8px;
            border-radius: 10px;
            border: 1px solid #ddd;
            width: 300px;
        }
        button {
            background-color: #d63384;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #b32d70;
        }
    </style>
</head>
<body>
    <h2>🌷 Edit Data Kecamatan 🌷</h2>
    <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?= $row['id']; ?>">
        <input type="text" name="kecamatan" value="<?= $row['kecamatan']; ?>" required><br>
        <input type="text" name="longitude" value="<?= $row['longitude']; ?>" required><br>
        <input type="text" name="latitude" value="<?= $row['latitude']; ?>" required><br>
        <input type="text" name="luas" value="<?= $row['luas']; ?>" required><br>
        <input type="text" name="jumlah_penduduk" value="<?= $row['jumlah_penduduk']; ?>" required><br>
        <button type="submit">💾 Simpan Perubahan</button>
    </form>
</body>
</html>

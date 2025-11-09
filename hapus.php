<?php
// hapus.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "latihan_8";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
    header("Location: index.php?msg=" . urlencode("⚠️ Parameter ID tidak ditemukan"));
    exit;
}

$id = (int)$_GET['id'];
if ($id <= 0) {
    header("Location: index.php?msg=" . urlencode("⚠️ ID tidak valid"));
    exit;
}

// Gunakan prepared statement untuk aman
$stmt = $conn->prepare("DELETE FROM data_kecamatan WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $msg = ($stmt->affected_rows > 0) ? "Data berhasil dihapus!" : "Data tidak ditemukan.";
    header("Location: index.php?msg=" . urlencode($msg));
} else {
    $msg = "Gagal menghapus data: " . $stmt->error;
    header("Location: index.php?msg=" . urlencode($msg));
}

$stmt->close();
$conn->close();
exit;
?>

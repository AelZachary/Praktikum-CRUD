<?php
include "koneksi.php";

// pastikan ada id di URL
if (!isset($_GET['id'])) {
    die("ID tidak diberikan.");
}

$id = (int) $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM datamahasiswa WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Detail Mahasiswa</title></head>
<body>
    <h2>Detail Mahasiswa</h2>
    <p><b>Nama:</b> <?php echo htmlspecialchars($data['nama']); ?></p>
    <p><b>No Mhs:</b> <?php echo htmlspecialchars($data['no_mhs']); ?></p>
    <p><b>Email:</b> <?php echo htmlspecialchars($data['email']); ?></p>
    <p><b>Jurusan:</b> <?php echo htmlspecialchars($data['jurusan']); ?></p>
    <p><b>Foto:</b><br>
        <?php
        $fotoPath = "img/" . $data['foto'];
        if (!empty($data['foto']) && file_exists($fotoPath)) {
            echo "<img src='".htmlspecialchars($fotoPath)."' width='150'>";
        } else {
            echo "❌ Tidak ada file: " . htmlspecialchars($fotoPath);
        }
        ?>
    </p>
    <p><a href="tampil.php">Kembali</a></p>
</body>
</html>

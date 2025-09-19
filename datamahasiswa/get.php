<?php
include 'koneksi.php';

$sql = "SELECT * FROM datamahasiswa ORDER BY id ASC";
$result = mysqli_query($conn, $sql);

$datamahasiswa = [];
if ($result) {
    $datamahasiswa = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <style>
        table {border-collapse: collapse;}
        td, th {border:1px solid #ccc; padding:8px;}
    </style>
</head>
<body>
    <h1>Data Mahasiswa (GET)</h1>
    <a href="tampil.php">Kembali ke Daftar</a>
    <br><br>

    <?php if (count($datamahasiswa) > 0): ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>No Mhs</th>
            <th>Email</th>
            <th>Jurusan</th>
            <th>Foto</th>
        </tr>
        <?php foreach ($datamahasiswa as $row): ?>
        <?php $foto = trim($row['foto']); ?>
        <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['nama']); ?></td>
            <td><?php echo htmlspecialchars($row['no_mhs']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['jurusan']); ?></td>
            <td>
                <?php
                $fotoPath = "img/" . $foto;
                if (!empty($foto) && file_exists($fotoPath)) {
                    echo "<img src='$fotoPath' width='100'>";
                } else {
                    echo "❌ Tidak ada file: " . htmlspecialchars($fotoPath);
                }
                ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php else: ?>
        <p>Tidak ada data mahasiswa.</p>
    <?php endif; ?>
</body>
</html>

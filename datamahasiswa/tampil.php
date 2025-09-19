<?php
include 'koneksi.php';

$sql = "SELECT * FROM datamahasiswa ORDER BY id DESC";
$res = mysqli_query($conn, $sql);

$datamahasiswa = [];
if ($res) {
    $datamahasiswa = mysqli_fetch_all($res, MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Daftar Mahasiswa</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>
    <a href="upload.php">Tambah Data Mahasiswa</a>
    <br><br>

    <?php if (count($datamahasiswa) > 0) : ?>
    <table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>#</th>
            <th>Nama</th>
            <th>No Mhs</th>
            <th>Email</th>
            <th>Jurusan</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $i = 1; foreach ($datamahasiswa as $row): ?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo htmlspecialchars($row['nama']); ?></td>
            <td><?php echo htmlspecialchars($row['no_mhs']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['jurusan']); ?></td>
            <td>
                <?php
                $fotoPath = "img/" . $row['foto'];
                if (!empty($row['foto']) && file_exists($fotoPath)) {
                    echo "<img src='".htmlspecialchars($fotoPath)."' width='100'>";
                } else {
                    echo "❌ Tidak ada file: " . htmlspecialchars($fotoPath);
                }
                ?>
            </td>

            <td>
                <a href="detail.php?id=<?php echo $row['id']; ?>">Detail</a> | 
                <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                <a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus data?');">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    </table>
    <?php else : ?>
        <p>Tidak ada data.</p>
    <?php endif; ?>
</body>
</html>

<?php
include 'koneksi.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = trim($_POST['nama']);
    $no_mhs  = trim($_POST['no_mhs']);
    $email   = trim($_POST['email']);
    $jurusan = trim($_POST['jurusan']);

    $fotoFilename = null;
    if (!empty($_FILES['foto']['name'])) {
        $fotoFilename = $_FILES['foto']['name'];
        $tmp = $_FILES['foto']['tmp_name'];
        move_uploaded_file($tmp, "img/" . $fotoFilename);
    }

    $sql = "INSERT INTO datamahasiswa (nama,no_mhs,email,jurusan,foto) VALUES ('$nama','$no_mhs','$email','$jurusan','$fotoFilename')";
    if (mysqli_query($conn, $sql)) {
        header("Location: tampil.php");
        exit;
    } else {
        $errors[] = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h2>Tambah Data Mahasiswa</h2>
    <a href="tampil.php">Kembali</a>
    <form method="POST" enctype="multipart/form-data">
        Nama: <input type="text" name="nama" required><br>
        No Mhs: <input type="text" name="no_mhs" required><br>
        Email: <input type="email" name="email" required><br>
        Jurusan: <input type="text" name="jurusan" required><br>
        Foto: <input type="file" name="foto"><br><br>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>

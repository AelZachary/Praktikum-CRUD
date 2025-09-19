<?php
include 'koneksi.php';

$id = $_GET['id'] ?? null;
if (!$id) { die("ID tidak ada"); }

$result = mysqli_query($conn, "SELECT * FROM datamahasiswa WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $nama    = $_POST['nama'];
    $no_mhs  = $_POST['no_mhs'];
    $email   = $_POST['email'];
    $jurusan = $_POST['jurusan'];

    if (!empty($_FILES['foto']['name'])) {
        $foto = $_FILES['foto']['name'];
        $tmp  = $_FILES['foto']['tmp_name'];
        move_uploaded_file($tmp, "img/" . $foto);
    } else {
        $foto = $data['foto'];
    }

    $sql = "UPDATE datamahasiswa SET nama='$nama', no_mhs='$no_mhs', email='$email', jurusan='$jurusan', foto='$foto' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data berhasil diupdate!');window.location='tampil.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h2>Edit Data Mahasiswa</h2>
    <form method="POST" enctype="multipart/form-data">
        Nama: <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required><br>
        No Mhs: <input type="text" name="no_mhs" value="<?php echo $data['no_mhs']; ?>" required><br>
        Email: <input type="email" name="email" value="<?php echo $data['email']; ?>" required><br>
        Jurusan: <input type="text" name="jurusan" value="<?php echo $data['jurusan']; ?>" required><br>
        Foto: <input type="file" name="foto"><br>
        <img src="img/<?php echo $data['foto']; ?>" width="100"><br><br>
        <button type="submit" name="update">Update</button>
    </form>
</body>
</html>

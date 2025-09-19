<?php
include 'koneksi.php';

$id = $_GET['id'] ?? null;
if (!$id) { die("ID tidak ada"); }

mysqli_query($conn, "DELETE FROM datamahasiswa WHERE id=$id");
header("Location: tampil.php");
exit;
?>

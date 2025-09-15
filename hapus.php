<?php 
include "koneksi.php"; 
$id = $_GET['id'];
mysqli_query($mysqli, "DELETE FROM obat WHERE id=$id");
echo "<script>alert('Data berhasil dihapus!');location='index.php';</script>";
?>

<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Obat</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
    <h2>➕ Tambah Obat</h2>
    <form method="post">
        <div class="form-group">
            <label>Kode Obat</label>
            <input type="text" name="kode_obat" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Nama Obat</label>
            <input type="text" name="nama_obat" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Jenis Obat</label>
            <input type="text" name="jenis_obat" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php
if (isset($_POST['simpan'])) {
    $kode = $_POST['kode_obat'];
    $nama = $_POST['nama_obat'];
    $jenis = $_POST['jenis_obat'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $query = "INSERT INTO obat (kode_obat, nama_obat, jenis_obat, harga, stok) 
              VALUES ('$kode','$nama','$jenis','$harga','$stok')";
    $simpan = mysqli_query($koneksi, $query);

    if ($simpan) {
        echo "<script>alert('Data berhasil disimpan!');window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal simpan data!');</script>";
    }
}
?>
</body>
</html>

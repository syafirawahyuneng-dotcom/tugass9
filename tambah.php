<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Tambah Barang</h2>
    <form method="POST">
        <label>Nama Barang:</label>
        <input type="text" name="nama_barang" required>

        <label>Stok:</label>
        <input type="number" name="stok" required>

        <label>Harga:</label>
        <input type="number" step="0.01" name="harga" required>

        <input type="submit" name="simpan" value="Simpan">
    </form>

    <?php
    if (isset($_POST['simpan'])) {
        $nama  = $_POST['nama_barang'];
        $stok  = $_POST['stok'];
        $harga = $_POST['harga'];

        $sql = "INSERT INTO barang (nama_barang, stok, harga) VALUES ('$nama', '$stok', '$harga')";
        mysqli_query($koneksi, $sql);

        echo "<script>alert('Data berhasil disimpan'); window.location='index.php';</script>";
    }
    ?>
</body>
</html>
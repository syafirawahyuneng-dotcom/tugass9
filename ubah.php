<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Ubah Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Ubah Barang</h2>
    <?php
    $id = $_GET['id'];
    $result = mysqli_query($koneksi, "SELECT * FROM barang WHERE id=$id");
    $row = mysqli_fetch_assoc($result);
    ?>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <label>Nama Barang:</label>
        <input type="text" name="nama_barang" value="<?php echo $row['nama_barang']; ?>" required>

        <label>Stok:</label>
        <input type="number" name="stok" value="<?php echo $row['stok']; ?>" required>

        <label>Harga:</label>
        <input type="number" step="0.01" name="harga" value="<?php echo $row['harga']; ?>" required>

        <input type="submit" name="update" value="Update">
    </form>
    <?php
    if (isset($_POST['update'])) {
        $id    = $_POST['id'];
        $nama  = $_POST['nama_barang'];
        $stok  = $_POST['stok'];
        $harga = $_POST['harga'];

        $sql = "UPDATE barang SET nama_barang='$nama', stok='$stok', harga='$harga' WHERE id=$id";
        mysqli_query($koneksi, $sql);

        echo "<script>alert('Data berhasil diubah'); window.location='index.php';</script>";
    }
    ?>
</body>
</html>
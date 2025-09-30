<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        h2 {
            color: #333;
            text-align: center;
        }

        a {
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 14px;
        }

        .btn-tambah {
            background: #28a745;
            color: white;
        }

        .btn-edit {
            background: #ffc107;
            color: black;
        }

        .btn-hapus {
            background: #dc3545;
            color: white;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        table th {
            background: #007bff;
            color: white;
        }
    </style>
</head>
<body>
    <h2>Data Barang</h2>
    <div style="text-align:center;">
        <a href="tambah.php" class="btn-tambah">+ Tambah Barang</a>
    </div>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
        <?php
        $result = mysqli_query($koneksi, "SELECT * FROM barang");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['nama_barang']."</td>
                <td>".$row['stok']."</td>
                <td>Rp ".number_format($row['harga'],0,",",".")."</td>
                <td>
                    <a class='btn-edit' href='ubah.php?id=".$row['id']."'>Ubah</a>
                    <a class='btn-hapus' href='hapus.php?id=".$row['id']."' onclick='return confirm(\"Yakin mau hapus?\")'>Hapus</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>
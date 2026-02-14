<?php
include 'header.php';
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "
    SELECT penjualan.*, barang.nama_barang
    FROM penjualan 
    JOIN barang ON penjualan.id_barang = barang.id_barang
    WHERE id_jual='$id'
");
$d = mysqli_fetch_assoc($data);
?>

<div class="container">
    <h3>Edit Transaksi</h3>

    <form action="transaksi_update.php" method="post">
        <input type="hidden" name="id_jual" value="<?= $d['id_jual']; ?>">

        <div class="form-group">
            <label>Barang</label>
            <input type="text" class="form-control" value="<?= $d['nama_barang']; ?>" readonly>
        </div>

        <div class="form-group">
            <label>Total Harga</label>
            <input type="number" name="total_harga"
                   class="form-control"
                   value="<?= $d['total_harga']; ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="transaksi.php" class="btn btn-default">Kembali</a>
    </form>
</div>
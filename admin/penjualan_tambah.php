<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <h3>Tambah Penjualan</h3>

    <form method="post" action="penjualan_aksi.php">
        <div class="form-group">
            <label>Barang</label>
            <select name="barang" class="form-control" required>
                <option value="">-- Pilih Barang --</option>
                <?php
                $barang = mysqli_query($koneksi, "SELECT * FROM barang");
                while($b = mysqli_fetch_array($barang)){
                ?>
                <option value="<?= $b['id_barang'] ?>">
                    <?= $b['nama_barang'] ?> (Stok: <?= $b['stok'] ?>)
                </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" required>
        </div>

        <input type="submit" value="Simpan" class="btn btn-success">
        <a href="penjualan.php" class="btn btn-default">Kembali</a>
    </form>
</div>
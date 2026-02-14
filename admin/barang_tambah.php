<?php
    include 'header.php';
    include '../koneksi.php';
?>

<div class="container">
    <div class="alert alert-info text-center">
        <h4 style="margin-bottom: 0px;"><b>Tambah Data Barang</b></h4>
    </div>

    <div class="panel">
        <div class="panel-heading">
            <h4>Form Tambah Barang</h4>
        </div>

        <div class="panel-body">
            <form method="post" action="barang_aksi.php">

                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Harga Jual</label>
                    <input type="number" name="harga_jual" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>

                <div class="form-group">
                    <input type="submit" value="Simpan" class="btn btn-primary">
                    <a href="barang.php" class="btn btn-default">Kembali</a>
                </div>

            </form>
        </div>
    </div>

</div>
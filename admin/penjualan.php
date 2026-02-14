<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">
    <h3>Data Penjualan</h3>
    <br><br>

    <table class="table table-bordered table-striped">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Barang</th>
            <th>Total Harga</th>
            <th>Kasir</th>
        </tr>

        <?php
        $no = 1;
        $data = mysqli_query($koneksi,
            "SELECT penjualan.*, barang.nama_barang, user.user_nama
             FROM penjualan 
             JOIN barang ON penjualan.id_barang = barang.id_barang
             JOIN user ON penjualan.user_id = user.user_id
             ORDER BY id_jual DESC"
        );

        while($d = mysqli_fetch_array($data)){
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['tgl_jual'] ?></td>
            <td><?= $d['nama_barang'] ?></td>
            <td>Rp. <?= number_format($d['total_harga']) ?></td>
            <td><?= $d['user_nama'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>-
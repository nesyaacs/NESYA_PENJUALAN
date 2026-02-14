<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">

    <div class="panel">
        <div class="panel-heading">
            <h4>Data Pendapatan</h4>
        </div>

        <div class="panel-body">

            <?php
            $total = mysqli_query($koneksi, "SELECT SUM(total_harga) AS total_pemasukan FROM penjualan");
            $t = mysqli_fetch_assoc($total);
            ?>

            <div class="alert alert-success">
                <h4>
                    Total Pendapatan :
                    <b>Rp. <?php echo number_format($t['total_pemasukan']); ?></b>
                </h4>
            </div>

            <table class="table table-bordered table-striped">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                </tr>

                <?php
                $data = mysqli_query($koneksi,
                    "SELECT penjualan.*, barang.nama_barang
                     FROM penjualan
                     JOIN barang ON penjualan.id_barang = barang.id_barang
                     ORDER BY tgl_penjualan DESC"
                );

                $no = 1;
                while ($d = mysqli_fetch_array($data)) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $d['tgl_penjualan']; ?></td>
                    <td><?php echo $d['nama_barang']; ?></td>
                    <td><?php echo $d['jumlah']; ?></td>
                    <td>Rp. <?php echo number_format($d['total_harga']); ?></td>
                </tr>
                <?php } ?>
            </table>

        </div>
    </div>
</div>
<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">

    <div class="panel">
        <div class="panel-heading">
            <h4>Filter Laporan Penjualan</h4>
        </div>
        <div class="panel-body">
            <form action="laporan.php" method="get">
                <table class="table table-bordered table-striped">
                    <tr>
                        <th>Dari Tanggal</th>
                        <th>Sampai Tanggal</th>
                        <th width="1%"></th>
                    </tr>
                    <tr>
                        <td>
                            <input type="date" name="tgl_dari" class="form-control" required>
                        </td>
                        <td>
                            <input type="date" name="tgl_sampai" class="form-control" required>
                        </td>
                        <td>
                            <input type="submit" class="btn btn-primary" value="Filter">
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </div>

    <br>

    <?php
    if (isset($_GET['tgl_dari']) && isset($_GET['tgl_sampai'])) {
        $dari   = $_GET['tgl_dari'];
        $sampai = $_GET['tgl_sampai'];
    ?>
    <div class="panel">
        <div class="panel-heading">
            <h4>
                Data Laporan Penjualan dari 
                <b><?php echo $dari; ?></b> sampai 
                <b><?php echo $sampai; ?></b>
            </h4>
        </div>
        <div class="panel-body">

            <a target="_blank"
               href="laporan_cetak.php?dari=<?php echo $dari; ?>&sampai=<?php echo $sampai; ?>"
               class="btn btn-primary">
               <i class="glyphicon glyphicon-print"></i> Cetak
            </a>

            <br><br>

            <table class="table table-bordered table-striped">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Total Harga</th>
                </tr>

                <?php
                $data = mysqli_query($koneksi,
                    "SELECT penjualan.*, barang.nama_barang
                     FROM penjualan
                     JOIN barang ON penjualan.id_barang = barang.id_barang
                     WHERE tgl_jual BETWEEN '$dari' AND '$sampai'
                     ORDER BY tgl_jual DESC"
                );

                $no = 1;
                $total = 0;

                while ($d = mysqli_fetch_array($data)) {
                    $total += $d['total_harga'];
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $d['tgl_jual']; ?></td>
                    <td><?php echo $d['nama_barang']; ?></td>
                    <td>Rp. <?php echo number_format($d['total_harga']); ?></td>
                </tr>
                <?php } ?>

                <tr>
                    <th colspan="3">Total</th>
                    <th>Rp. <?php echo number_format($total); ?></th>
                </tr>
            </table>
        </div>
    </div>
    <?php } ?>

</div>
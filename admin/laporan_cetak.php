<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <link rel="stylesheet" type="text/css" href="../asset/css/bootstrap.css">
</head>
<body>

<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
}

include '../koneksi.php';

$dari   = $_GET['dari'];
$sampai = $_GET['sampai'];

$data = mysqli_query($koneksi,
    "SELECT penjualan.*, barang.nama_barang, user.user_nama
     FROM penjualan
     JOIN barang ON penjualan.id_barang = barang.id_barang
     JOIN user ON penjualan.user_id = user.user_id
     WHERE tgl_jual BETWEEN '$dari' AND '$sampai'
     ORDER BY id_jual DESC"
);
?>

<div class="col-md-10 col-md-offset-1">

    <center>
        <h2>TOKO CINTA</h2>
        <h4>Laporan Penjualan</h4>
        <p>Periode: <b><?php echo $dari; ?></b> s/d <b><?php echo $sampai; ?></b></p>
        <hr>
    </center>

    <table class="table table-bordered table-striped">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Barang</th>
            <th>Kasir</th>
            <th>Total Harga</th>
        </tr>

        <?php
        $no = 1;
        $grand_total = 0;

        while ($p = mysqli_fetch_assoc($data)) {
            $grand_total += $p['total_harga'];
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $p['tgl_jual']; ?></td>
            <td><?php echo $p['nama_barang']; ?></td>
            <td><?php echo $p['user_nama']; ?></td>
            <td>Rp. <?php echo number_format($p['total_harga']); ?></td>
        </tr>
        <?php } ?>

        <tr>
            <th colspan="4" style="text-align:right;">TOTAL</th>
            <th>Rp. <?php echo number_format($grand_total); ?></th>
        </tr>
    </table>

    <br>
    <center><i>"Terima kasih telah berbelanja"</i></center>
    <hr style="border-top:2px dashed #000;">

</div>

<script type="text/javascript">
    window.print();
</script>

</body>
</html>
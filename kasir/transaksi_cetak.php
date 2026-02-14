<?php
include '../koneksi.php';
session_start();

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    die("ID transaksi tidak ditemukan");
}

$id = $_GET['id'];

$trx = mysqli_fetch_assoc(
    mysqli_query($koneksi, "
        SELECT * FROM penjualan
        WHERE id_jual='$id' AND user_id='$user_id'
    ")
);

if (!$trx) {
    die("Data transaksi tidak ditemukan");
}

$waktu = $trx['tgl_jual'];

$user = mysqli_fetch_assoc(
    mysqli_query($koneksi, "
        SELECT * FROM user WHERE user_id='$user_id'
    ")
);

$data = mysqli_query($koneksi, "
    SELECT penjualan.*, barang.nama_barang, barang.harga_jual
    FROM penjualan
    JOIN barang ON penjualan.id_barang = barang.id_barang
    WHERE penjualan.tgl_jual='$waktu'
    AND penjualan.user_id='$user_id'
");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Struk Penjualan</title>
    <style>
        body {
            font-family: monospace;
            font-size: 12px;
        }

        .struk {
            width: 220px;
            margin: auto;
        }

        .center {
            text-align: center;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }
    </style>
</head>

<body onload="window.print()">

    <div class="struk">

        <div class="center">
            <b>TOKO MAUVIE</b><br>
            Swiss <br>
            ====================
        </div>

        Tanggal : <?= $waktu ?><br>
        Kasir : <?= $user['user_nama']; ?>

        <div class="line"></div>

        <?php
        $total = 0;
        while ($d = mysqli_fetch_array($data)) {
            $qty = round($d['total_harga'] / $d['harga_jual']);
            $total += $d['total_harga'];
        ?>
            <?= $d['nama_barang']; ?><br>
            <?= $qty ?> x <?= number_format($d['harga_jual']); ?>
            &nbsp;&nbsp;<?= number_format($d['total_harga']); ?><br>
        <?php } ?>

        <div class="line"></div>

        TOTAL : Rp <?= number_format($total); ?>

        <div class="line"></div>

        <div class="center">
            Terima Kasih<br>
            Selamat Belanja 🙂
        </div>

    </div>
</body>

</html>
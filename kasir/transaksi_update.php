<?php
include '../koneksi.php';

$id_jual = $_POST['id_jual'];
$total   = $_POST['total_harga'];

mysqli_query($koneksi, "
    UPDATE penjualan 
    SET total_harga='$total'
    WHERE id_jual='$id_jual'
");

header("location:transaksi.php?pesan=berhasil");
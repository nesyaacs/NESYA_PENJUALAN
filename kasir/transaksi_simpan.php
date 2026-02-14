<?php
include '../koneksi.php';
session_start();

$user_id = $_SESSION['user_id'];
$waktu = date('Y-m-d H:i:s');

$id_barang = $_POST['id_barang'];
$jumlah    = $_POST['jumlah'];    

for ($i = 0; $i < count($id_barang); $i++) {

    if ($id_barang[$i] == "" || $jumlah[$i] == "") {
        continue;
    }

    $id = $id_barang[$i];
    $qty = (int) $jumlah[$i];

    $q = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");
    $b = mysqli_fetch_assoc($q);

    $stok  = (int) $b['stok'];
    $harga = (int) $b['harga_jual'];

    if ($stok < $qty) {
        header("location:transaksi.php?pesan=stok_kurang");
        exit;
    }

    $total = $harga * $qty;

    mysqli_query($koneksi, "
        INSERT INTO penjualan (id_barang, tgl_jual, total_harga, user_id)
VALUES ('$id', '$waktu', '$total', '$user_id')
    ");

    mysqli_query($koneksi, "
        UPDATE barang SET stok = stok - $qty
        WHERE id_barang='$id'
    ");
}

header("location:transaksi.php?pesan=berhasil");
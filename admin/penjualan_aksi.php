<?php
session_start();
include '../koneksi.php';

$id_barang = $_POST['id_barang'];
$tgl       = date('Y-m-d');
$user_id  = $_SESSION['user_id'];

// Mengambil data barang
$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id_barang'");
$b = mysqli_fetch_assoc($data);

$harga = $b['harga_jual'];
$stok  = $b['stok'];

// Mengecek stok
if ($stok < 1) {
    header("location:../kasir/transaksi.php?pesan=stok_kurang");
    exit;
}

// Total harga = harga jual
$total = $harga;

// Simpan penjualan
mysqli_query($koneksi,
    "INSERT INTO penjualan (id_barang, tgl_jual, total_harga, user_id)
     VALUES ('$id_barang', '$tgl', '$total', '$user_id')"
);

// Mengurangi stok
$stok_baru = $stok - 1;
mysqli_query($koneksi,
    "UPDATE barang SET stok='$stok_baru' WHERE id_barang='$id_barang'"
);

header("location:../kasir/transaksi.php?pesan=berhasil");
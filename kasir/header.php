<?php
session_start();

if (!isset($_SESSION['user_status']) || $_SESSION['user_status'] != 2) {
    header("Location: ../index.php?pesan=akses_ditolak");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kasir | Sistem Penjualan</title>
    <link rel="stylesheet" type="text/css" href="../asset/css/bootstrap.css">
    <script type="text/javascript" src="../asset/js/jquery.js"></script>
    <script type="text/javascript" src="../asset/js/bootstrap.js"></script>
</head>
<body>

<nav class="navbar navbar-inverse">
    <div class="container-fluid">

        <!-- Brand -->
        <div class="navbar-header">
            <a class="navbar-brand" href="index.php">KASIR</a>
        </div>

        <!-- Menu kiri -->
        <ul class="nav navbar-nav">
            <li><a href="index.php">Dashboard</a></li>
            <li><a href="barang.php">Stok Barang</a></li>
            <li><a href="transaksi.php">Transaksi</a></li>
        </ul>

        <!-- Menu kanan -->
        <ul class="nav navbar-nav navbar-right">
            <li class="navbar-text">
                Halo, <b><?php echo $_SESSION['username']; ?></b>
            </li>
            <li>
                <a href="logout.php" onclick="return confirm('Yakin akan logout?')">
                    <span class="glyphicon glyphicon-log-out"></span> Logout
                </a>
            </li>
        </ul>

    </div>
</nav>
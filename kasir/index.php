<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">

    <div class="alert alert-info text-center">
        <h4 style="margin:0;">
            <b>Dashboard Kasir</b> | Sistem Penjualan
        </h4>
    </div>

    <div class="row">

        <!-- Total Barang -->
        <div class="col-md-4">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3>
                        <i class="glyphicon glyphicon-th-large"></i>
                        <span class="pull-right">
                            <?php
                            $barang = mysqli_query($koneksi, "SELECT * FROM barang");
                            echo mysqli_num_rows($barang);
                            ?>
                        </span>
                    </h3>
                    Total Barang
                </div>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="col-md-4">
            <div class="panel panel-warning">
                <div class="panel-heading">
                    <h3>
                        <i class="glyphicon glyphicon-random"></i>
                        <span class="pull-right">
                            <?php
                            $transaksi = mysqli_query($koneksi, "SELECT * FROM penjualan");
                            echo mysqli_num_rows($transaksi);
                            ?>
                        </span>
                    </h3>
                    Total Transaksi
                </div>
            </div>
        </div>

        <!-- Pemasukkan -->
        <div class="col-md-4">
            <div class="panel panel-success">
                <div class="panel-heading">
                    <h3>
                        <i class="glyphicon glyphicon-usd"></i>
                        <span class="pull-right">
                            <?php
                            $total = mysqli_query($koneksi, "SELECT SUM(total_harga) AS total FROM penjualan");
                            $t = mysqli_fetch_assoc($total);
                            echo "Rp " . number_format($t['total']);
                            ?>
                        </span>
                    </h3>
                    Total Pemasukan
                </div>
            </div>
        </div>

    </div>

</div>
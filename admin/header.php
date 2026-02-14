<!DOCTYPE html>
<html>
    <head>
        <title>Sistem Informasi Penjualan Toko</title>
        <link rel="stylesheet" type="text/css" href="../asset/css/bootstrap.css">
        <script type="text/javascript" src="../asset/js/jquery.js"></script>
        <script type="text/javascript" src="../asset/js/bootstrap.js"></script>
    </head>
    
    <body style="background: #f0f0f0">
        <?php
        session_start();
        if ($_SESSION['status'] != "login") {
            header("location:../index.php?pesan=belum_login");
            }
            ?>
            
            <nav class="navbar navbar-inverse" style="border-radius: 0px">
                <div class="container-fluid">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false"></button>
                        <a class="navbar-brand" href="index.php">Penjualan Toko</a>
                    </div>
                    
                    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                        <ul class="nav navbar-nav">
                            <li class="active"><a href="index.php"><i class="glyphicon glyphicon-home"></i> Dashboard</a></li>
                            <li><a href="barang.php"><i class="glyphicon glyphicon-briefcase"></i> Barang</a></li>
                            <li><a href="penjualan.php"><i class="glyphicon glyphicon-shopping-cart"></i> Penjualan</a></li>
                            <li><a href="laporan.php"><i class="glyphicon glyphicon-list-alt"></i> Laporan</a></li>
                        </ul> 
                        <ul class="nav navbar-nav navbar-right">
                            <li><p class="navbar-text">Halo, <b><?php echo $_SESSION['username']; ?></b></p></li>
                            <li><a href="logout.php" onclick="return confirm('Yakin mau logout?')">
                                    <span class="glyphicon glyphicon-log-out"></span> Logout</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
    </body>
</html>
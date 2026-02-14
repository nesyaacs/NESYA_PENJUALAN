<!DOCTYPE html>
<html>
<head>
    <title>Sistem Penjualan Toko</title>
    <link rel="stylesheet" type="text/css" href="asset/css/bootstrap.css">
    <script type="text/javascript" src="asset/js/jquery.js"></script>
    <script type="text/javascript" src="asset/js/bootstrap.js"></script>
</head>
<body style="background: #f0f0f0;">
<br><br><br>
<center>
    <h2>SELAMAT DATANG <br> SISTEM INFORMASI PENJUALAN TOKO</h2>
</center>
<br><br><br>

<div class="container">
    <div class="col-md-4 col-md-offset-4">
        <?php
        if (isset($_GET['pesan'])) {
            if ($_GET['pesan'] == "gagal") {
                echo "<div class='alert alert-danger'>Login gagal! Username atau password salah!</div>";
            } elseif ($_GET['pesan'] == "logout") {
                echo "<div class='alert alert-info'>Anda telah berhasil logout!</div>";
            } elseif ($_GET['pesan'] == "belum_login") {
                echo "<div class='alert alert-info'>Anda harus login untuk mengakses halaman admin!</div>";
            }
        }
        ?>
                
            <form method="POST" action="login.php">
            <div class="panel">
                <div class="panel-body">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <input type="submit" value="LOGIN" class="btn btn-primary">
                </div>
            </div>
        </form>
    </div>
</div>

</body>
</html>
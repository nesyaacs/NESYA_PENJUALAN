<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Data Stok Barang</h4>
        </div>

        <div class="panel-body">
            <table class="table table-bordered table-striped">
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>

                <?php
                $no = 1;
                $data = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY nama_barang ASC");
                while ($d = mysqli_fetch_array($data)) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $d['nama_barang']; ?></td>
                    <td>Rp <?php echo number_format($d['harga_jual']); ?></td>
                    <td>
                        <?php
                        if ($d['stok'] <= 5) {
                            echo "<span class='label label-danger'>".$d['stok']." (Hampir Habis)</span>";
                        } else {
                            echo "<span class='label label-success'>".$d['stok']."</span>";
                        }
                        ?>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>
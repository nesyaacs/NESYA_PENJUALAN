<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">

    <div class="panel">
        <div class="panel-heading">
            <h4>Transaksi Penjualan</h4>
        </div>
        <div class="panel-body">

            <?php
            if (isset($_GET['pesan'])) {
                if ($_GET['pesan'] == "stok_kurang") {
                    echo "<div class='alert alert-danger'>Stok barang tidak mencukupi!</div>";
                } elseif ($_GET['pesan'] == "berhasil") {
                    echo "<div class='alert alert-success'>Transaksi berhasil disimpan</div>";
                }
            }
            ?>

            <!-- FORM TRANSAKSI -->
             <form action="transaksi_simpan.php" method="post">
                <table class="table table-bordered">
                    <tr>
                        <th>Barang</th>
                        <th>Jumlah</th>
                    </tr>
                    
                    <?php for($i=0; $i<5; $i++){ ?>
                        <tr>
                            <td>
                                <select name="id_barang[]" class="form-control">
                                    <option value="">-- Pilih Barang --</option>
                                    <?php
                                    $barang = mysqli_query($koneksi, "SELECT * FROM barang WHERE stok > 0");
                                    while ($b = mysqli_fetch_assoc($barang)) {
                                        ?>
                                        <option value="<?= $b['id_barang']; ?>">
                                            <?= $b['nama_barang']; ?>
                                            (Stok: <?= $b['stok']; ?> | Rp<?= number_format($b['harga_jual']); ?>)</option>
                                            <?php } ?>
                                </select>
                            </td>

                            <td>
                                <input type="number" name="jumlah[]" class="form-control" min="1">
                            </td>
                        </tr>
                        
                        <?php } ?>
                </table>
                
                <button type="submit" class="btn btn-primary"><i class="glyphicon glyphicon-shopping-cart"></i> Simpan Transaksi</button>
            </form>
        </div>
    </div>

            <!-- RIWAYAT TRANSAKSI -->
             <div class="panel">
                <div class="panel-heading">
                    <h4>Riwayat Transaksi</h4>
                </div>

                <div class="panel-body">
                    <table class="table table-bordered table-striped">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Total</th>
                            <th width>Aksi</th>
                        </tr>
                        
                        <?php
                        $no = 1;
                        $data = mysqli_query($koneksi, "SELECT penjualan.*, barang.nama_barang FROM penjualan 
                        JOIN barang ON penjualan.id_barang = barang.id_barang ORDER BY penjualan.id_jual DESC");
                        while ($d = mysqli_fetch_assoc($data)) {
                            ?>
                            
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $d['tgl_jual']; ?></td>
                                <td><?php echo $d['nama_barang']; ?></td>
                                <td>Rp<?php echo number_format($d['total_harga']); ?></td>
                                <td><a href="transaksi_edit.php?id=<?= $d['id_jual']; ?>"class="btn btn-warning btn-sm">Edit</a>
                                &nbsp;
                                <a href="transaksi_cetak.php?id=<?= $d['id_jual']; ?>" target="_blank" class="btn btn-success btn-sm">Cetak</a>
                            </tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
</div>
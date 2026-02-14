<?php
    include 'header.php';
    include '../koneksi.php';
?>

<div class="container">
    <div class="alert alert-info text-center">
        <h4 style="margin-bottom: 0px;">
            <b>Data Barang</b>
        </h4>
    </div>

    <div class="panel">
        <div class="panel-heading">
            <a href="barang_tambah.php" class="btn btn-primary">
                <i class="glyphicon glyphicon-plus"></i> Tambah Barang
            </a>
        </div>

        <div class="panel-body">
            <table class="table table-bordered table-striped table-hover">
                <tr>
                    <th width="1%">No</th>
                    <th>Nama Barang</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th width="20%">Aksi</th>
                </tr>

                <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "SELECT * FROM barang");
                    while ($d = mysqli_fetch_array($data)) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $d['nama_barang']; ?></td>
                    <td><?php echo "Rp " . number_format($d['harga_beli']); ?></td>
                    <td><?php echo "Rp " . number_format($d['harga_jual']); ?></td>
                    <td><?php echo $d['stok']; ?></td>
                    <td>
                        <a href="barang_edit.php?id=<?php echo $d['id_barang']; ?>" class="btn btn-warning btn-sm">
                            <i class="glyphicon glyphicon-edit"></i> Edit
                        </a>
                        <a href="barang_hapus.php?id=<?php echo $d['id_barang']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus barang ini?')">
                            <i class="glyphicon glyphicon-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>
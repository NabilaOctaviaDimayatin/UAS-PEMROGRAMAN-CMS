<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>Daftar Produk (CI3)</h1>

    <a href="<?= site_url('produk/tambah') ?>" class="btn btn-primary mb-3">Tambah Produk</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (!empty($semua_produk)) {
                $no = 1;
                foreach($semua_produk as $row): 
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nama_produk'] ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td><?= $row['deskripsi'] ?></td>
                    <td>
                        <a href="<?= site_url('produk/edit/'.$row['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="<?= site_url('produk/hapus/'.$row['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php 
                endforeach; 
            } else {
            ?>
                <tr>
                    <td colspan="5" class="text-center">Belum ada data produk. Silakan tambah data.</td>
                </tr>
            <?php 
            } 
            ?>
        </tbody>
    </table>
</div>
</body>
</html>

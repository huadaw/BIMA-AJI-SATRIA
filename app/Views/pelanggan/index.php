<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-users"></i> Daftar Pelanggan
        </h5>
        <a href="/pelanggan/create" class="btn btn-success btn-sm">
            <i class="fas fa-plus"></i> Tambah Pelanggan
        </a>
    </div>
    <div class="card-body">
        <?php if (!empty($pelanggan)): ?>
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>No. KTP</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pelanggan as $p): ?>
                        <tr>
                            <td><strong><?= $p['nama'] ?></strong></td>
                            <td><?= $p['no_ktp'] ?></td>
                            <td><?= $p['no_hp'] ?></td>
                            <td><?= substr($p['alamat'], 0, 50) ?>...</td>
                            <td>
                                <a href="/pelanggan/edit/<?= $p['id_pelanggan'] ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="/pelanggan/delete/<?= $p['id_pelanggan'] ?>" style="display:inline;">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle"></i> Data pelanggan kosong. <a href="/pelanggan/create">Tambah pelanggan sekarang</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

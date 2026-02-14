<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-car-side"></i> Daftar Mobil
        </h5>
        <a href="/mobil/create" class="btn btn-success btn-sm">
            <i class="fas fa-plus"></i> Tambah Mobil
        </a>
    </div>
    <div class="card-body">
        <?php if (!empty($mobil)): ?>
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Merk</th>
                        <th>Tipe</th>
                        <th>Tahun</th>
                        <th>Plat Nomor</th>
                        <th>Harga/Hari</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mobil as $m): ?>
                        <tr>
                            <td><strong><?= $m['kode_mobil'] ?></strong></td>
                            <td><?= $m['merk'] ?></td>
                            <td><?= $m['tipe'] ?></td>
                            <td><?= $m['tahun'] ?></td>
                            <td><?= $m['plat_nomor'] ?></td>
                            <td><?= formatRupiah($m['harga_sewa']) ?></td>
                            <td>
                                <span class="badge <?= getStatusBadgeClass($m['status']) ?>">
                                    <?= getStatusLabel($m['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="/mobil/edit/<?= $m['id_mobil'] ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="/mobil/delete/<?= $m['id_mobil'] ?>" style="display:inline;">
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
                <i class="fas fa-info-circle"></i> Data mobil kosong. <a href="/mobil/create">Tambah mobil sekarang</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

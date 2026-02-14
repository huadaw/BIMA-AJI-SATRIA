<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-swap-left"></i> Daftar Transaksi Sewa
        </h5>
        <a href="/transaksi/sewa" class="btn btn-success btn-sm">
            <i class="fas fa-plus"></i> Transaksi Sewa Baru
        </a>
    </div>
    <div class="card-body">
        <?php if (!empty($transaksi)): ?>
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pelanggan</th>
                        <th>Mobil</th>
                        <th>Tgl Sewa</th>
                        <th>Tgl Kembali</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($transaksi as $t): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $t['nama'] ?></td>
                            <td><?= $t['kode_mobil'] ?> (<?= $t['merk'] ?>)</td>
                            <td><?= formatTanggal($t['tanggal_sewa']) ?></td>
                            <td><?= formatTanggal($t['tanggal_kembali_dijadwalkan']) ?></td>
                            <td><?= formatRupiah($t['total_sewa']) ?></td>
                            <td>
                                <span class="badge <?= getStatusBadgeClass($t['status']) ?>">
                                    <?= getStatusLabel($t['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($t['status'] === 'Proses'): ?>
                                    <a href="/transaksi/kembali/<?= $t['id_transaksi'] ?>" class="btn btn-sm btn-warning">
                                        <i class="fas fa-undo"></i> Kembalikan
                                    </a>
                                <?php endif; ?>
                                <a href="/transaksi/detail/<?= $t['id_transaksi'] ?>" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                                <form action="/transaksi/hapus/<?= $t['id_transaksi'] ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin hapus transaksi ini? Data mobil akan dikembalikan jadi Tersedia.');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle"></i> Tidak ada transaksi. <a href="/transaksi/sewa">Buat transaksi sewa sekarang</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

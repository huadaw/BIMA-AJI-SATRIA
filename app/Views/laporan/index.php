<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-chart-bar"></i> Laporan Transaksi
        </h5>
        <form method="GET" class="d-flex gap-2">
            <select name="bulan" class="form-select" style="width: auto;">
                <option value="all" <?= ($bulan == 'all') ? 'selected' : '' ?>>Semua Bulan</option>
                <?php for ($i = 1; $i <= 12; $i++): ?>
                    <option value="<?= str_pad($i, 2, '0', STR_PAD_LEFT) ?>" 
                            <?= ($i == $bulan) ? 'selected' : '' ?>>
                        <?= date('F', mktime(0, 0, 0, $i, 1)) ?>
                    </option>
                <?php endfor; ?>
            </select>
            <select name="tahun" class="form-select" style="width: auto;">
                <option value="all" <?= ($tahun == 'all') ? 'selected' : '' ?>>Semua Tahun</option>
                <?php for ($i = date('Y'); $i >= 2020; $i--): ?>
                    <option value="<?= $i ?>" <?= ($i == $tahun) ? 'selected' : '' ?>>
                        <?= $i ?>
                    </option>
                <?php endfor; ?>
            </select>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i> Filter
            </button>
            <a href="/laporan/pdf?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>" class="btn btn-danger" target="_blank">
                <i class="fas fa-file-pdf"></i> Export PDF
            </a>
        </form>
    </div>
    <div class="card-body">
        <div class="alert alert-light">
            <strong>Periode:</strong> <?= formatTanggal($dari) ?> s/d <?= formatTanggal($sampai) ?>
        </div>
        
        <?php if (!empty($laporan)): ?>
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Mobil</th>
                        <th>Tgl Sewa</th>
                        <th>Tgl Kembali</th>
                        <th>Lama Sewa</th>
                        <th>Total Sewa</th>
                        <th>Denda</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($laporan as $l): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>#<?= $l['id_transaksi'] ?></td>
                            <td><?= $l['nama'] ?></td>
                            <td><?= $l['kode_mobil'] ?></td>
                            <td><?= formatTanggal($l['tanggal_sewa']) ?></td>
                            <td>
                                <?php if ($l['tanggal_kembali_real']): ?>
                                    <?= formatTanggal($l['tanggal_kembali_real']) ?>
                                <?php else: ?>
                                    <span class="badge bg-warning">Belum Kembali</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $l['lama_sewa_dijadwalkan'] ?> hari</td>
                            <td><?= formatRupiah($l['total_sewa']) ?></td>
                            <td><?= formatRupiah($l['denda']) ?></td>
                            <td><strong><?= formatRupiah($l['total_pembayaran']) ?></strong></td>
                            <td>
                                <span class="badge <?= getStatusBadgeClass($l['status']) ?>">
                                    <?= getStatusLabel($l['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>
        <?php else: ?>
            <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle"></i> Tidak ada transaksi dalam periode yang dipilih
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

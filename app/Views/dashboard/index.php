<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-body">
        <div class="row">
            <!-- Statistik Mobil -->
            <div class="col-md-3">
                <div class="stat-card bg-success bg-opacity-10">
                    <div class="stat-value text-success">
                        <?= $statistik_mobil['tersedia'] ?>
                    </div>
                    <div class="stat-label">Mobil Tersedia</div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stat-card bg-warning bg-opacity-10">
                    <div class="stat-value text-warning">
                        <?= $statistik_mobil['disewa'] ?>
                    </div>
                    <div class="stat-label">Mobil Disewa</div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stat-card bg-danger bg-opacity-10">
                    <div class="stat-value text-danger">
                        <?= $statistik_mobil['maintenance'] ?>
                    </div>
                    <div class="stat-label">Maintenance</div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stat-card bg-info bg-opacity-10">
                    <div class="stat-value text-info">
                        <?= $statistik_mobil['total'] ?>
                    </div>
                    <div class="stat-label">Total Mobil</div>
                </div>
            </div>
        </div>
        
        <hr>
        
        <!-- Statistik Transaksi -->
        <div class="row">
            <div class="col-md-3">
                <div class="stat-card bg-primary bg-opacity-10">
                    <div class="stat-value text-primary">
                        <?= $statistik_transaksi['proses'] ?>
                    </div>
                    <div class="stat-label">Transaksi Proses</div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stat-card bg-success bg-opacity-10">
                    <div class="stat-value text-success">
                        <?= $statistik_transaksi['dikembalikan'] ?>
                    </div>
                    <div class="stat-label">Transaksi Selesai</div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stat-card bg-info bg-opacity-10">
                    <div class="stat-value text-info">
                        <?= $total_pelanggan ?>
                    </div>
                    <div class="stat-label">Total Pelanggan</div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stat-card bg-success bg-opacity-10">
                    <div class="stat-value text-success">
                        <?= formatRupiah($statistik_transaksi['total_pendapatan'], false) ?>
                    </div>
                    <div class="stat-label">Total Pendapatan</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transaksi Aktif -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-list"></i> Transaksi Sedang Berjalan
        </h5>
    </div>
    <div class="card-body">
        <?php if (!empty($transaksi_aktif)): ?>
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Mobil</th>
                        <th>Tgl Sewa</th>
                        <th>Tgl Kembali</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transaksi_aktif as $txn): ?>
                        <tr>
                            <td><?= $txn['id_transaksi'] ?></td>
                            <td><?= $txn['nama'] ?></td>
                            <td><?= $txn['kode_mobil'] ?> (<?= $txn['merk'] ?>)</td>
                            <td><?= formatTanggal($txn['tanggal_sewa']) ?></td>
                            <td><?= formatTanggal($txn['tanggal_kembali_dijadwalkan']) ?></td>
                            <td><?= formatRupiah($txn['total_sewa']) ?></td>
                            <td>
                                <a href="/transaksi/kembali/<?= $txn['id_transaksi'] ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-redo"></i> Kembalikan
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle"></i> Tidak ada transaksi aktif
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

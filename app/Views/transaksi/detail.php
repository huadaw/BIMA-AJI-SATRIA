<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-receipt"></i> Detail Transaksi #<?= $transaksi['id_transaksi'] ?>
        </h5>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <h6 class="fw-bold mb-3">Informasi Pelanggan</h6>
                <table class="table table-sm">
                    <tr>
                        <td style="width: 40%;">Nama</td>
                        <td>:</td>
                        <td><?= $transaksi['nama'] ?></td>
                    </tr>
                    <tr>
                        <td>No. KTP</td>
                        <td>:</td>
                        <td><?= $transaksi['no_ktp'] ?></td>
                    </tr>
                    <tr>
                        <td>No. HP</td>
                        <td>:</td>
                        <td><?= $transaksi['no_hp'] ?></td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>:</td>
                        <td><?= $transaksi['alamat'] ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="fw-bold mb-3">Informasi Mobil</h6>
                <table class="table table-sm">
                    <tr>
                        <td style="width: 40%;">Kode Mobil</td>
                        <td>:</td>
                        <td><?= $transaksi['kode_mobil'] ?></td>
                    </tr>
                    <tr>
                        <td>Merk/Tipe</td>
                        <td>:</td>
                        <td><?= $transaksi['merk'] ?> <?= $transaksi['tipe'] ?> (<?= $transaksi['tahun'] ?>)</td>
                    </tr>
                    <tr>
                        <td>Plat Nomor</td>
                        <td>:</td>
                        <td><?= $transaksi['plat_nomor'] ?></td>
                    </tr>
                    <tr>
                        <td>Harga/Hari</td>
                        <td>:</td>
                        <td><?= formatRupiah($transaksi['harga_sewa_per_hari']) ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <hr>
        
        <div class="row mb-3">
            <div class="col-md-6">
                <h6 class="fw-bold mb-3">Informasi Sewa</h6>
                <table class="table table-sm">
                    <tr>
                        <td style="width: 40%;">Tgl Sewa</td>
                        <td>:</td>
                        <td><?= formatTanggal($transaksi['tanggal_sewa'], true) ?></td>
                    </tr>
                    <tr>
                        <td>Tgl Kembali Rencana</td>
                        <td>:</td>
                        <td><?= formatTanggal($transaksi['tanggal_kembali_dijadwalkan'], true) ?></td>
                    </tr>
                    <tr>
                        <td>Lama Sewa Rencana</td>
                        <td>:</td>
                        <td><?= $transaksi['lama_sewa_dijadwalkan'] ?> hari</td>
                    </tr>
                    <tr>
                        <td>Total Sewa</td>
                        <td>:</td>
                        <td><?= formatRupiah($transaksi['total_sewa']) ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="fw-bold mb-3">Informasi Pengembalian</h6>
                <table class="table table-sm">
                    <tr>
                        <td style="width: 40%;">Tgl Kembali Aktual</td>
                        <td>:</td>
                        <td>
                            <?php if ($transaksi['tanggal_kembali_real']): ?>
                                <?= formatTanggal($transaksi['tanggal_kembali_real'], true) ?>
                            <?php else: ?>
                                <span class="badge bg-warning">Belum Dikembalikan</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <td>Lama Sewa Aktual</td>
                        <td>:</td>
                        <td><?= $transaksi['lama_sewa_real'] ?> hari</td>
                    </tr>
                    <tr>
                        <td>Denda</td>
                        <td>:</td>
                        <td><?= formatRupiah($transaksi['denda']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Total Pembayaran</strong></td>
                        <td>:</td>
                        <td><strong><?= formatRupiah($transaksi['total_pembayaran']) ?></strong></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <hr>
        
        <div class="alert alert-light">
            <strong>Status:</strong> 
            <span class="badge <?= getStatusBadgeClass($transaksi['status']) ?>">
                <?= getStatusLabel($transaksi['status']) ?>
            </span>
        </div>
        
        <div>
            <?php if ($transaksi['status'] === 'Proses'): ?>
                <a href="/transaksi/kembali/<?= $transaksi['id_transaksi'] ?>" class="btn btn-warning">
                    <i class="fas fa-undo"></i> Proses Pengembalian
                </a>
            <?php endif; ?>
            <a href="/transaksi" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

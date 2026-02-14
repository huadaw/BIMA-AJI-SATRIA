<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-undo"></i> Form Pengembalian Mobil
        </h5>
    </div>
    <div class="card-body">
        <!-- Detail Transaksi -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="alert alert-light">
                    <strong>No. Transaksi:</strong> #<?= $transaksi['id_transaksi'] ?><br>
                    <strong>Pelanggan:</strong> <?= $transaksi['nama'] ?> (<?= $transaksi['no_ktp'] ?>)<br>
                    <strong>Mobil:</strong> <?= $transaksi['kode_mobil'] ?> - <?= $transaksi['merk'] ?> <?= $transaksi['tipe'] ?><br>
                    <strong>Plat:</strong> <?= $transaksi['plat_nomor'] ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="alert alert-light">
                    <strong>Tgl Sewa:</strong> <?= formatTanggal($transaksi['tanggal_sewa'], true) ?><br>
                    <strong>Tgl Kembali Rencana:</strong> <?= formatTanggal($transaksi['tanggal_kembali_dijadwalkan'], true) ?><br>
                    <strong>Lama Sewa:</strong> <?= $transaksi['lama_sewa_dijadwalkan'] ?> hari<br>
                    <strong>Total Sewa:</strong> <strong><?= formatRupiah($transaksi['total_sewa']) ?></strong>
                </div>
            </div>
        </div>
        
        <!-- Form Pengembalian -->
        <form method="POST" action="/transaksi/proses_kembali/<?= $transaksi['id_transaksi'] ?>" id="form_kembali">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label for="tanggal_kembali_real" class="form-label">Tanggal & Jam Pengembalian Aktual *</label>
                <input type="datetime-local" class="form-control" id="tanggal_kembali_real" 
                       name="tanggal_kembali_real" required onchange="hitungDenda()">
                <small class="text-muted">Isi dengan tanggal dan waktu saat mobil dikembalikan</small>
            </div>
            
            <!-- Display Informasi Denda -->
            <div class="alert alert-warning" id="alert_denda" style="display:none;">
                <strong><i class="fas fa-exclamation-triangle"></i> Pemberitahuan Denda</strong><br>
                Mobil dikembalikan <strong id="hari_telat">0</strong> hari terlambat<br>
                <strong>Denda:</strong> <span id="denda_display">Rp 0</span><br>
                <strong>Total Pembayaran:</strong> <span id="total_bayar_display">Rp 0</span>
            </div>
            
            <div class="alert alert-success" id="alert_ontime" style="display:none;">
                <strong><i class="fas fa-check-circle"></i> Tepat Waktu</strong><br>
                Mobil dikembalikan tepat waktu atau lebih cepat<br>
                <strong>Total Pembayaran:</strong> <span id="total_bayar_ontime">Rp 0</span>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Proses Pengembalian
                </button>
                <a href="/transaksi" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    const TGL_KEMBALI_RENCANA = '<?= $transaksi['tanggal_kembali_dijadwalkan'] ?>';
    const TOTAL_SEWA = <?= $transaksi['total_sewa'] ?>;
    const HARGA_PER_HARI = <?= $transaksi['harga_sewa_per_hari'] ?>;
    
    function hitungDenda() {
        let tglReal = document.getElementById('tanggal_kembali_real').value;
        
        if (!tglReal) return;
        
        let rencana = new Date(TGL_KEMBALI_RENCANA);
        let real = new Date(tglReal);
        
        // Hitung selisih hari
        let diff = real - rencana;
        let hari = Math.ceil(diff / (1000 * 60 * 60 * 24));
        
        let denda = 0;
        if (hari > 0) {
            denda = hari * 50000; // Rp 50.000 per hari
        }
        
        let totalBayar = TOTAL_SEWA + denda;
        
        // Tampilkan alert sesuai kondisi
        if (hari > 0) {
            document.getElementById('alert_denda').style.display = 'block';
            document.getElementById('alert_ontime').style.display = 'none';
            document.getElementById('hari_telat').textContent = hari;
            document.getElementById('denda_display').textContent = 
                new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(denda);
            document.getElementById('total_bayar_display').textContent = 
                new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(totalBayar);
        } else {
            document.getElementById('alert_ontime').style.display = 'block';
            document.getElementById('alert_denda').style.display = 'none';
            document.getElementById('total_bayar_ontime').textContent = 
                new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(totalBayar);
        }
    }
</script>

<?= $this->endSection() ?>

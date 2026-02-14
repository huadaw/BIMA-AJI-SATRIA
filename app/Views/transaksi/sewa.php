<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-swap-left"></i> Form Sewa Mobil
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="/transaksi/proses_sewa" id="form_sewa">
            <?= csrf_field() ?>
            
            <!-- Pilih Pelanggan -->
            <div class="mb-3">
                <label for="id_pelanggan" class="form-label">Pelanggan *</label>
                <select class="form-select" id="id_pelanggan" name="id_pelanggan" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php foreach ($pelanggan as $p): ?>
                        <option value="<?= $p['id_pelanggan'] ?>"><?= $p['nama'] ?> - <?= $p['no_ktp'] ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted">
                    <a href="/pelanggan/create" target="_blank">Tambah pelanggan baru di sini</a>
                </small>
            </div>
            
            <!-- Pilih Mobil -->
            <div class="mb-3">
                <label for="id_mobil" class="form-label">Mobil Tersedia *</label>
                <select class="form-select" id="id_mobil" name="id_mobil" required onchange="updateHargaSewa()">
                    <option value="">-- Pilih Mobil --</option>
                    <?php foreach ($mobil_tersedia as $m): ?>
                        <option value="<?= $m['id_mobil'] ?>" data-harga="<?= $m['harga_sewa'] ?>">
                            <?= $m['merk'] ?> <?= $m['tipe'] ?> - <?= $m['plat_nomor'] ?> (<?= $m['status'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Harga Sewa Display -->
            <div class="alert alert-info">
                Harga sewa per hari: <strong id="harga_display">Rp 0</strong>
            </div>
            
            <!-- Tanggal Sewa -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tanggal_sewa" class="form-label">Tanggal Sewa *</label>
                    <input type="datetime-local" class="form-control" id="tanggal_sewa" 
                           name="tanggal_sewa" required onchange="hitungLamaSewa()">
                </div>
                <div class="col-md-6">
                    <label for="tanggal_kembali" class="form-label">Tanggal Kembali Direncanakan *</label>
                    <input type="datetime-local" class="form-control" id="tanggal_kembali" 
                           name="tanggal_kembali" required onchange="hitungLamaSewa()">
                </div>
            </div>
            
            <!-- Display Lama Sewa dan Total -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="alert alert-light">
                        <strong>Lama sewa:</strong> <span id="lama_sewa_display">0</span> hari
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-light">
                        <strong>Total sewa:</strong> <span id="total_sewa_display">Rp 0</span>
                    </div>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check"></i> Proses Sewa
                </button>
                <a href="/transaksi" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Data mobil sudah di-load via PHP, tidak perlu fetch JS lagi
    // Logic update harga sewa akan jalan saat user memilih mobil
    
    
    // Update harga sewa saat mobil dipilih
    function updateHargaSewa() {
        let select = document.getElementById('id_mobil');
        let hargaDisplay = document.getElementById('harga_display');
        
        if (select.value) {
            // Get harga dari data-attribute option yang dipilih
            let selectedOption = select.options[select.selectedIndex];
            let harga = selectedOption.getAttribute('data-harga');
            
            hargaDisplay.textContent = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(harga);
            
            hitungLamaSewa();
        }
    }
    
    // Hitung lama sewa dan total
    function hitungLamaSewa() {
        let tglSewa = document.getElementById('tanggal_sewa').value;
        let tglKembali = document.getElementById('tanggal_kembali').value;
        let hargaText = document.getElementById('harga_display').textContent;
        
        if (tglSewa && tglKembali) {
            let sewa = new Date(tglSewa);
            let kembali = new Date(tglKembali);
            let diff = kembali - sewa;
            let hari = Math.ceil(diff / (1000 * 60 * 60 * 24));
            
            document.getElementById('lama_sewa_display').textContent = hari;
            
            // Hitung total
            let harga = parseInt(hargaText.replace(/\D/g, ''));
            let total = hari * harga;
            
            document.getElementById('total_sewa_display').textContent = 
                new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(total);
        }
    }
</script>

<?= $this->endSection() ?>

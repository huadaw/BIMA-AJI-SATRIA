<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-edit"></i> Edit Data Mobil
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="/mobil/update/<?= $mobil['id_mobil'] ?>">
            <?= csrf_field() ?>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="kode_mobil" class="form-label">Kode Mobil *</label>
                    <input type="text" class="form-control" id="kode_mobil" name="kode_mobil" 
                           value="<?= old('kode_mobil', $mobil['kode_mobil']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="merk" class="form-label">Merk *</label>
                    <input type="text" class="form-control" id="merk" name="merk" 
                           value="<?= old('merk', $mobil['merk']) ?>" required>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tipe" class="form-label">Tipe *</label>
                    <input type="text" class="form-control" id="tipe" name="tipe" 
                           value="<?= old('tipe', $mobil['tipe']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="tahun" class="form-label">Tahun *</label>
                    <input type="number" class="form-control" id="tahun" name="tahun" 
                           value="<?= old('tahun', $mobil['tahun']) ?>" min="1990" max="2100" required>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="plat_nomor" class="form-label">Plat Nomor *</label>
                    <input type="text" class="form-control" id="plat_nomor" name="plat_nomor" 
                           value="<?= old('plat_nomor', $mobil['plat_nomor']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="harga_sewa" class="form-label">Harga Sewa/Hari (Rp) *</label>
                    <input type="number" class="form-control" id="harga_sewa" name="harga_sewa" 
                           value="<?= old('harga_sewa', $mobil['harga_sewa']) ?>" step="1000" min="0" required>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
                <a href="/mobil" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

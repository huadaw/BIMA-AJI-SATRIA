<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-plus-circle"></i> Tambah Mobil Baru
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="/mobil/store">
            <?= csrf_field() ?>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="kode_mobil" class="form-label">Kode Mobil *</label>
                    <input type="text" class="form-control" id="kode_mobil" name="kode_mobil" 
                           value="<?= old('kode_mobil') ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="merk" class="form-label">Merk *</label>
                    <input type="text" class="form-control" id="merk" name="merk" 
                           value="<?= old('merk') ?>" required>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="tipe" class="form-label">Tipe *</label>
                    <input type="text" class="form-control" id="tipe" name="tipe" 
                           value="<?= old('tipe') ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="tahun" class="form-label">Tahun *</label>
                    <input type="number" class="form-control" id="tahun" name="tahun" 
                           value="<?= old('tahun') ?>" min="1990" max="2100" required>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="plat_nomor" class="form-label">Plat Nomor *</label>
                    <input type="text" class="form-control" id="plat_nomor" name="plat_nomor" 
                           value="<?= old('plat_nomor') ?>" placeholder="B 1234 ABC" required>
                </div>
                <div class="col-md-6">
                    <label for="harga_sewa" class="form-label">Harga Sewa/Hari (Rp) *</label>
                    <input type="number" class="form-control" id="harga_sewa" name="harga_sewa" 
                           value="<?= old('harga_sewa') ?>" step="1000" min="0" required>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="/mobil" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-edit"></i> Edit Pelanggan
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="/pelanggan/update/<?= $pelanggan['id_pelanggan'] ?>">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap *</label>
                <input type="text" class="form-control" id="nama" name="nama" 
                       value="<?= old('nama', $pelanggan['nama']) ?>" required>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="no_ktp" class="form-label">No. KTP (16 digit) *</label>
                    <input type="text" class="form-control" id="no_ktp" name="no_ktp" 
                           value="<?= old('no_ktp', $pelanggan['no_ktp']) ?>" maxlength="16" required>
                </div>
                <div class="col-md-6">
                    <label for="no_hp" class="form-label">No. HP *</label>
                    <input type="text" class="form-control" id="no_hp" name="no_hp" 
                           value="<?= old('no_hp', $pelanggan['no_hp']) ?>" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat *</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= old('alamat', $pelanggan['alamat']) ?></textarea>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
                <a href="/pelanggan" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

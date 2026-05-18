<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class='card'>
    <div class='card-body'>
        <h4><?= esc($title ?? 'Form Kategori') ?></h4>
        <form method='post' action='<?= isset($kategori) && $kategori ? base_url('kategori/update/' . $kategori['id']) : base_url('kategori/simpan') ?>'>
            <?= csrf_field() ?>
            <div class='mb-3'>
                <label class='form-label'>Nama</label>
                <input type='text' name='nama' class='form-control <?= isset($validation) && $validation->hasError('nama') ? 'is-invalid' : '' ?>' value='<?= old('nama', isset($kategori['nama']) ? $kategori['nama'] : '') ?>'>
                <?php if (isset($validation) && $validation->hasError('nama')): ?>
                    <div class='invalid-feedback'><?= $validation->getError('nama') ?></div>
                <?php endif; ?>
            </div>
            <div class='mb-3'>
                <label class='form-label'>Deskripsi</label>
                <textarea name='deskripsi' class='form-control'><?= old('deskripsi', isset($kategori['deskripsi']) ? $kategori['deskripsi'] : '') ?></textarea>
            </div>
            <div class='d-flex gap-2'>
                <button class='btn btn-primary' type='submit'>Simpan</button>
                <a href='<?= base_url('kategori') ?>' class='btn btn-secondary'>Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
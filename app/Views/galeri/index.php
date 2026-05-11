<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-8">
        <h3 class="mb-3">Galeri Foto</h3>
        <p class="text-muted">Pilih kategori untuk melihat koleksi gambar berdasarkan tema.</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col">
        <div class="btn-group" role="group" aria-label="Filter kategori">
            <a href="<?= base_url('galeri') ?>" class="btn btn-sm <?= empty($kategori_terpilih) ? 'btn-primary' : 'btn-outline-primary' ?>">Semua</a>
            <?php foreach ($kategori_unik as $kategori): ?>
                <a href="<?= base_url('galeri') . '?kategori=' . esc($kategori) ?>"
                    class="btn btn-sm <?= ($kategori_terpilih === $kategori) ? 'btn-primary' : 'btn-outline-primary' ?>">
                    <?= ucfirst(esc($kategori)) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="row">
    <?php if (empty($galeri)): ?>
        <div class="col-12">
            <div class="alert alert-warning">Tidak ada item galeri untuk kategori yang dipilih.</div>
        </div>
    <?php endif; ?>

    <?php foreach ($galeri as $item): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="<?= esc($item['url_gambar']) ?>" class="card-img-top" alt="<?= esc($item['judul']) ?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= esc($item['judul']) ?></h5>
                    <p class="card-text text-muted mb-2">Kategori: <span class="badge bg-secondary"><?= esc($item['kategori']) ?></span></p>
                    <p class="card-text"><?= esc(truncate_text($item['deskripsi'], 110)) ?></p>
                    <div class="mt-auto">
                        <a href="<?= base_url('galeri') . '?kategori=' . esc($item['kategori']) ?>" class="btn btn-sm btn-outline-primary">Lihat kategori</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>

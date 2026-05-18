<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class='d-flex justify-content-between align-items-center mb-3'>
    <h3>Daftar Kategori</h3>
    <a href='<?= base_url('kategori/tambah') ?>' class='btn btn-primary'>
        <i class='bi bi-plus-lg'></i> Tambah Kategori
    </a>
</div>

<div class='card'>
    <div class='card-body p-0'>
        <table class='table table-hover mb-0'>
            <thead class='table-light'>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Buku</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($kategori)): ?>
                    <tr>
                        <td colspan='5' class='text-center'>Belum ada kategori.</td>
                    </tr>
                <?php else: ?>
                    <?php $i = 1;
                    foreach ($kategori as $k): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= esc($k['nama']) ?></td>
                            <td><?= esc($k['deskripsi']) ?></td>
                            <td><?= (int) $k['jumlah'] ?></td>
                            <td>
                                <a href='<?= base_url('kategori/edit/' . $k['id']) ?>' class='btn btn-sm btn-outline-secondary'>Edit</a>
                                <a href='<?= base_url('kategori/hapus/' . $k['id']) ?>' class='btn btn-sm btn-outline-danger' onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
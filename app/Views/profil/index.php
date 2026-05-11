<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-person-check"></i> Profil Mahasiswa
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-4">
                    <img src="<?= esc(avatar_url($profil['nama'], 120)) ?>" alt="Avatar <?= esc($profil['nama']) ?>" class="rounded-circle border" width="120" height="120">
                    <div class="ms-3">
                        <h4 class="mb-1"><?= esc($profil['nama']) ?></h4>
                        <p class="text-muted mb-0">Inisial: <strong><?= esc(inisial_nama($profil['nama'])) ?></strong></p>
                    </div>
                </div>
                <table class="table table-borderless">
                    <tr>
                        <th width="150">NPM</th>
                        <td><?= esc($profil['npm']) ?></td>
                    </tr>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td><?= esc($profil['nama']) ?></td>
                    </tr>
                    <tr>
                        <th>Program Studi</th>
                        <td><?= esc($profil['program_studi']) ?></td>
                    </tr>
                    <tr>
                        <th>Angkatan</th>
                        <td><?= esc($profil['angkatan']) ?></td>
                    </tr>
                    <tr>
                        <th>IPK</th>
                        <td><?= ipk_badge($profil['ipk']) ?></td>
                    </tr>
                </table>
                <h6 class="mt-4">Mata Kuliah yang Diambil:</h6>
                <ul class="list-group">
                    <?php foreach ($profil['mata_kuliah'] as $mk): ?>
                        <li class="list-group-item"><?= esc($mk) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
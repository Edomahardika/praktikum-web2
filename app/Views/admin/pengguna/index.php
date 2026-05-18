<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-people-fill text-primary"></i> Manajemen Pengguna</h2>
        <p class="text-muted mb-0">Kelola akun pengguna sistem.</p>
    </div>
    <div>
        <a href="<?= base_url('admin') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke Admin
        </a>
    </div>
</div>

<!-- Alert untuk feedback AJAX -->
<div id="alertContainer"></div>

<!-- Tabel Daftar Pengguna -->
<?php if (empty($pengguna)): ?>
    <div class="text-center py-5">
        <i class="bi bi-inbox display-1 text-muted"></i>
        <h4 class="mt-3 text-muted">Tidak ada pengguna ditemukan</h4>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-primary">
                <tr>
                    <th width="60">No.</th>
                    <th width="120">Username</th>
                    <th>Email</th>
                    <th>Nama Lengkap</th>
                    <th width="100">Role</th>
                    <th width="100">Status</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                foreach ($pengguna as $u):
                    $isSelf = $u['id'] == $userAktif;
                    $isAdmin = $u['role'] === 'admin';
                ?>
                    <tr>
                        <td class="text-center text-muted"><?= $no++ ?></td>
                        <td>
                            <strong><?= esc($u['username']) ?></strong>
                            <?php if ($isSelf): ?>
                                <span class="badge bg-success ms-2">Anda</span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($u['email']) ?></td>
                        <td><?= esc($u['nama_lengkap']) ?></td>
                        <td>
                            <?php if ($isSelf): ?>
                                <!-- Tampilkan role saja, tidak bisa diubah -->
                                <span class="badge bg-info"><?= ucfirst($u['role']) ?></span>
                            <?php else: ?>
                                <!-- Dropdown untuk ubah role -->
                                <select class="form-select form-select-sm role-select"
                                    data-id="<?= $u['id'] ?>"
                                    data-current="<?= $u['role'] ?>">
                                    <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                    <option value="petugas" <?= $u['role'] === 'petugas' ? 'selected' : '' ?>>Petugas</option>
                                    <option value="anggota" <?= $u['role'] === 'anggota' ? 'selected' : '' ?>>Anggota</option>
                                </select>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($isSelf): ?>
                                <!-- Tampilkan status saja, tidak bisa diubah -->
                                <span class="badge bg-<?= $u['aktif'] == 1 ? 'success' : 'danger' ?>">
                                    <?= $u['aktif'] == 1 ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            <?php else: ?>
                                <!-- Toggle button untuk ubah status -->
                                <button class="btn btn-sm toggle-status"
                                    data-id="<?= $u['id'] ?>"
                                    data-status="<?= $u['aktif'] ?>">
                                    <span class="badge bg-<?= $u['aktif'] == 1 ? 'success' : 'danger' ?> status-badge">
                                        <?= $u['aktif'] == 1 ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </button>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($isSelf): ?>
                                <span class="text-muted small">-</span>
                            <?php else: ?>
                                <button class="btn btn-sm btn-info" title="View Detail"
                                    onclick="alert('Detail: <?= esc($u['nama_lengkap'], 'js') ?>')">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-warning" title="Edit"
                                    onclick="alert('Edit feature coming soon')">
                                    <i class="bi bi-pencil"></i>
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<!-- Script untuk AJAX toggle status dan ubah role -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle Status
        document.querySelectorAll('.toggle-status').forEach(btn => {
            btn.addEventListener('click', function() {
                const userId = this.getAttribute('data-id');
                const currentStatus = this.getAttribute('data-status');

                if (!confirm('Yakin ingin mengubah status pengguna ini?')) return;

                fetch(`<?= base_url('admin/pengguna/ubah-status') ?>/${userId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            const badge = this.querySelector('.status-badge');
                            if (data.aktif_baru == 1) {
                                badge.textContent = 'Aktif';
                                badge.className = 'badge bg-success status-badge';
                                this.setAttribute('data-status', '1');
                            } else {
                                badge.textContent = 'Nonaktif';
                                badge.className = 'badge bg-danger status-badge';
                                this.setAttribute('data-status', '0');
                            }
                            showAlert('success', data.message);
                        } else {
                            showAlert('danger', data.message);
                        }
                    })
                    .catch(err => showAlert('danger', 'Terjadi kesalahan: ' + err.message));
            });
        });

        // Ubah Role
        document.querySelectorAll('.role-select').forEach(select => {
            const originalRole = select.getAttribute('data-current');
            select.addEventListener('change', function() {
                const userId = this.getAttribute('data-id');
                const roleBaru = this.value;

                if (!confirm(`Yakin ingin mengubah role pengguna ini menjadi ${roleBaru}?`)) {
                    this.value = originalRole;
                    return;
                }

                fetch(`<?= base_url('admin/pengguna/ubah-role') ?>/${userId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            role: roleBaru
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            showAlert('success', data.message);
                        } else {
                            showAlert('danger', data.message);
                            select.value = originalRole;
                        }
                    })
                    .catch(err => {
                        showAlert('danger', 'Terjadi kesalahan: ' + err.message);
                        select.value = originalRole;
                    });
            });
        });

        // Helper function untuk menampilkan alert
        function showAlert(type, message) {
            const alertContainer = document.getElementById('alertContainer');
            const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
            alertContainer.innerHTML = alertHtml;

            // Auto dismiss setelah 5 detik
            setTimeout(() => {
                const alert = alertContainer.querySelector('.alert');
                if (alert) {
                    alert.remove();
                }
            }, 5000);
        }
    });
</script>

<?= $this->endSection() ?>
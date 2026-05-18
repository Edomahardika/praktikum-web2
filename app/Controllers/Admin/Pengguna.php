<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Pengguna extends BaseController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Tampilkan daftar semua pengguna
     */
    public function index(): string
    {
        $pengguna = $this->userModel->getDaftarUser();
        $userAktif = session()->get('id');

        $data = [
            'title' => 'Manajemen Pengguna',
            'pengguna' => $pengguna,
            'userAktif' => $userAktif,
            'breadcrumb' => [
                ['label' => 'Admin', 'url' => base_url('admin')],
                ['label' => 'Pengguna', 'url' => base_url('admin/pengguna')],
            ]
        ];

        return view('admin/pengguna/index', $data);
    }

    /**
     * Toggle status aktif/nonaktif pengguna (AJAX POST)
     */
    public function ubahStatus(int $id)
    {
        // Proteksi: admin tidak bisa menonaktifkan akun sendiri
        if ($id == session()->get('id')) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Anda tidak bisa menonaktifkan akun sendiri.'
            ])->setStatusCode(403);
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Pengguna tidak ditemukan.'
            ])->setStatusCode(404);
        }

        $statusBaru = $user['aktif'] == 1 ? 0 : 1;
        $this->userModel->update($id, ['aktif' => $statusBaru]);

        $labelStatus = $statusBaru == 1 ? 'Aktif' : 'Nonaktif';

        return $this->response->setJSON([
            'status' => 'success',
            'message' => "Status pengguna berhasil diubah menjadi {$labelStatus}.",
            'aktif_baru' => $statusBaru
        ]);
    }

    /**
     * Ubah role pengguna (AJAX POST)
     */
    public function ubahRole(int $id)
    {
        // Proteksi: admin tidak bisa mengubah role akun sendiri
        if ($id == session()->get('id')) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Anda tidak bisa mengubah role akun sendiri.'
            ])->setStatusCode(403);
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Pengguna tidak ditemukan.'
            ])->setStatusCode(404);
        }

        $roleBaru = $this->request->getPost('role');
        $roleValid = ['admin', 'petugas', 'anggota'];

        if (!in_array($roleBaru, $roleValid)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Role tidak valid.'
            ])->setStatusCode(400);
        }

        $this->userModel->update($id, ['role' => $roleBaru]);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => "Role pengguna berhasil diubah menjadi {$roleBaru}.",
            'role_baru' => $roleBaru
        ]);
    }
}

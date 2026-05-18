<?php

namespace App\Controllers;

use App\Models\UserModel;

class Akun extends BaseController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function gantiPassword(): string
    {
        return view('akun/ganti_password', ['title' => 'Ganti Password']);
    }

    public function prosesGantiPassword()
    {
        $rules = [
            'password_lama' => 'required',
            'password_baru' => 'required|min_length[8]',
            'konfirmasi' => 'required|matches[password_baru]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId = session()->get('user_id');
        if (!$userId) {
            session()->setFlashdata('error', 'Anda harus login dahulu.');
            return redirect()->to('/login');
        }

        $user = $this->userModel->find($userId);
        if (!$user) {
            session()->setFlashdata('error', 'Akun tidak ditemukan.');
            return redirect()->to('/login');
        }

        $passwordLama = $this->request->getPost('password_lama');
        if (!password_verify($passwordLama, $user['password'])) {
            session()->setFlashdata('error', 'Password lama tidak cocok.');
            return redirect()->back()->withInput();
        }

        $passwordBaru = $this->request->getPost('password_baru');

        $this->userModel->update($userId, [
            'password' => password_hash($passwordBaru, PASSWORD_DEFAULT),
        ]);

        session()->setFlashdata('sukses', 'Password berhasil diperbarui.');
        return redirect()->to('/');
    }
}

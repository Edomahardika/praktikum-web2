<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\BukuModel;

class Kategori extends BaseController
{
    private KategoriModel $kategoriModel;
    private BukuModel $bukuModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
        $this->bukuModel = new BukuModel();
    }

    public function index(): string
    {
        $db = \Config\Database::connect();
        $dataKategori = $db->table('kategori')
            ->select('kategori.*, COUNT(buku.id) AS jumlah')
            ->join('buku', 'buku.kategori_id = kategori.id', 'left')
            ->groupBy('kategori.id')
            ->orderBy('kategori.nama', 'ASC')
            ->get()->getResultArray();

        return view('kategori/index', [
            'title' => 'Daftar Kategori',
            'kategori' => $dataKategori,
        ]);
    }

    public function tambah(): string
    {
        return view('kategori/form', [
            'title' => 'Tambah Kategori',
            'kategori' => null,
            'validation' => \Config\Services::validation(),
        ]);
    }

    public function simpan()
    {
        $nama = trim($this->request->getPost('nama')) ?: '';
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama' => ['label' => 'Nama', 'rules' => 'required'],
        ]);

        // JIKA VALIDASI GAGAL
        if (!$validation->withRequest($this->request)->run()) {
            // Tampilkan langsung view-nya (jangan di-redirect) agar $title dan $validation tetap terbaca
            return view('kategori/form', [
                'title'      => 'Tambah Kategori',
                'kategori'   => null,
                'validation' => $validation, // Variabel validation dikirim langsung ke view
            ]);
        }

        // cek duplikat
        if ($this->kategoriModel->where('nama', $nama)->countAllResults() > 0) {
            session()->setFlashdata('error', 'Nama kategori sudah digunakan.');

            // Kirim balik ke view dengan membawa inputan lama
            return view('kategori/form', [
                'title'      => 'Tambah Kategori',
                'kategori'   => null,
                'validation' => $validation,
            ]);
        }

        $this->kategoriModel->insert(['nama' => $nama, 'deskripsi' => $this->request->getPost('deskripsi')]);
        session()->setFlashdata('sukses', "Kategori '$nama' berhasil ditambahkan.");
        return redirect()->to('/kategori');
    }

    public function edit(int $id): string
    {
        $k = $this->kategoriModel->find($id);
        if (!$k) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori tidak ditemukan');
        }
        return view('kategori/form', [
            'title' => 'Edit Kategori: ' . $k['nama'],
            'kategori' => $k,
            'validation' => \Config\Services::validation(),
        ]);
    }

    public function update(int $id)
    {
        $k = $this->kategoriModel->find($id);
        if (!$k) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori tidak ditemukan');
        }

        $nama = trim($this->request->getPost('nama')) ?: '';
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama' => ['label' => 'Nama', 'rules' => 'required'],
        ]);

        // JIKA VALIDASI GAGAL
        if (!$validation->withRequest($this->request)->run()) {
            return view('kategori/form', [
                'title'      => 'Edit Kategori: ' . $k['nama'],
                'kategori'   => $k,
                'validation' => $validation,
            ]);
        }

        // cek duplikat kecuali sendiri
        $qb = $this->kategoriModel->where('nama', $nama)->where('id !=', $id);
        if ($qb->countAllResults() > 0) {
            session()->setFlashdata('error', 'Nama kategori sudah digunakan kategori lain.');

            return view('kategori/form', [
                'title'      => 'Edit Kategori: ' . $k['nama'],
                'kategori'   => $k,
                'validation' => $validation,
            ]);
        }

        $this->kategoriModel->update($id, ['nama' => $nama, 'deskripsi' => $this->request->getPost('deskripsi')]);
        session()->setFlashdata('sukses', "Kategori '$nama' berhasil diperbarui.");
        return redirect()->to('/kategori');
    }

    public function hapus(int $id)
    {
        $k = $this->kategoriModel->find($id);
        if (!$k) {
            session()->setFlashdata('error', 'Kategori tidak ditemukan.');
            return redirect()->to('/kategori');
        }
        // Cek apakah masih ada buku yang menggunakan kategori ini
        $count = $this->bukuModel->where('kategori_id', $id)->countAllResults();
        if ($count > 0) {
            session()->setFlashdata('error', 'Kategori masih digunakan oleh ' . $count . ' buku. Hapus batal.');
            return redirect()->to('/kategori');
        }
        $this->kategoriModel->delete($id);
        session()->setFlashdata('sukses', "Kategori '{$k['nama']}' berhasil dihapus.");
        return redirect()->to('/kategori');
    }
}

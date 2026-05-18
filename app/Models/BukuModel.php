<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kode_buku',
        'judul',
        'penulis',
        'penerbit',
        'tahun',
        'isbn',
        'deskripsi',
        'stok',
        'kategori_id'
    ];
    /**
     * Ambil semua buku beserta nama kategorinya (JOIN)
     */
    public function getBukuDenganKategori(): array
    {
        return $this
            ->select('buku.*, kategori.nama AS nama_kategori')
            ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
            ->orderBy('buku.judul', 'ASC')
            ->findAll();
    }
    /**
     * Cari buku berdasarkan keyword di judul atau penulis
     */
    public function cari(string $keyword): array
    {
        return $this
            ->select('buku.*, kategori.nama AS nama_kategori')
            ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
            ->groupStart()
            ->like('buku.judul', $keyword)
            ->orLike('buku.penulis', $keyword)
            ->orLike('buku.penerbit', $keyword)
            ->groupEnd()
            ->orderBy('buku.judul', 'ASC')
            ->findAll();
    }
    /**
     * Ambil buku dengan paginasi dan JOIN kategori
     */
    public function getBukuPaginate(int $perPage = 10, string $keyword = '')
    {
        $this->select('buku.*, kategori.nama AS nama_kategori')
            ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
            ->orderBy('buku.judul', 'ASC');
        if (!empty($keyword)) {
            $this->groupStart()
                ->like('buku.judul', $keyword)
                ->orLike('buku.penulis', $keyword)
                ->groupEnd();
        }
        return $this->paginate($perPage);
    }
    /**
     * Cek apakah kode buku sudah ada (untuk validasi unik saat edit)
     */
    public function isKodeTaken(string $kode, int $excludeId = 0): bool
    {
        $qb = $this->where('kode_buku', $kode);
        if ($excludeId > 0) {
            $qb->where('id !=', $excludeId);
        }
        return $qb->countAllResults() > 0;
    }
    /**
     * Ambil statistik buku
     */
    public function getStatistik(): array
    {
        $db = \Config\Database::connect();
        return [
            'total' => $this->countAll(),
            'total_stok' => (int)
            $db->table('buku')->selectSum('stok')->get()->getRow()->stok,
            'per_kategori' => $db->table('buku')
                ->select('kategori.nama, COUNT(buku.id) AS jumlah')
                ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
                ->groupBy('buku.kategori_id')
                ->orderBy('jumlah', 'DESC')
                ->get()->getResultArray(),
        ];
    }

    /**
     * Mengembalikan detail statistik yang lebih lengkap untuk halaman statistik.
     * - total_buku
     * - total_stok
     * - rata_stok
     * - distribusi_kategori (nama_kategori, jumlah_buku, jumlah_stok)
     * - stok_terbanyak (top 5)
     * - stok_kosong (stok = 0)
     */
    public function getStatistikDetail(): array
    {
        $db = \Config\Database::connect();

        $totalBuku = (int) $this->countAllResults(false);

        $row = $db->table('buku')->selectSum('stok', 'total_stok')->get()->getRowArray();
        $totalStok = isset($row['total_stok']) ? (int) $row['total_stok'] : 0;

        $rataStok = $totalBuku > 0 ? ($totalStok / $totalBuku) : 0;

        // Distribusi per kategori: nama_kategori, jumlah_buku, jumlah_stok
        $distribusi = $db->table('buku')
            ->select('kategori.nama AS nama_kategori, COUNT(buku.id) AS jumlah_buku, SUM(buku.stok) AS jumlah_stok')
            ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
            ->groupBy('buku.kategori_id')
            ->orderBy('jumlah_stok', 'DESC')
            ->get()->getResultArray();

        // 5 buku dengan stok terbanyak
        $stokTerbanyak = $this->select('buku.id, buku.judul, buku.penulis, buku.stok, buku.kode_buku, kategori.nama AS nama_kategori')
            ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
            ->orderBy('buku.stok', 'DESC')
            ->limit(5)
            ->findAll();

        // Buku dengan stok 0
        $stokKosong = $this->select('buku.id, buku.judul, buku.penulis, buku.kode_buku, kategori.nama AS nama_kategori')
            ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
            ->where('buku.stok', 0)
            ->orderBy('buku.judul', 'ASC')
            ->findAll();

        return [
            'total_buku' => $totalBuku,
            'total_stok' => $totalStok,
            'rata_stok' => $rataStok,
            'distribusi_kategori' => $distribusi,
            'stok_terbanyak' => $stokTerbanyak,
            'stok_kosong' => $stokKosong,
        ];
    }
}

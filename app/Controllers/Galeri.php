<?php

namespace App\Controllers;

class Galeri extends BaseController
{
    public function index(): string
    {
        $kategori = $this->request->getGet('kategori');

        $galeri = [
            [
                'judul' => 'Pemandangan Alam Pegunungan',
                'url_gambar' => 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Bukit hijau dan kabut pagi hari memberikan suasana tenang yang sempurna untuk relaksasi dan inspirasi perjalanan.',
                'kategori' => 'alam',
            ],
            [
                'judul' => 'Jalan Kota saat Malam',
                'url_gambar' => 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Lampu-lampu jalan dan refleksi di permukaan basah menonjolkan kehidupan urban yang dinamis dan penuh warna.',
                'kategori' => 'kota',
            ],
            [
                'judul' => 'Seni Tradisional Indonesia',
                'url_gambar' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Motif batik dan ukiran kayu menampilkan kekayaan budaya Nusantara dalam sentuhan artistik yang memukau.',
                'kategori' => 'budaya',
            ],
            [
                'judul' => 'Air Terjun Tropis',
                'url_gambar' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Cahaya matahari menari di atas tetesan air saat aliran air jatuh dengan gemuruh, menciptakan pemandangan alam yang mempesona.',
                'kategori' => 'alam',
            ],
            [
                'judul' => 'Pasar Malam Ramai',
                'url_gambar' => 'https://images.unsplash.com/photo-1531316794253-1997f9b0b3d4?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Suasana hidup di pasar malam dipenuhi dengan aroma makanan, warna kerlap-kerlip, dan keramahan para penjual.',
                'kategori' => 'kota',
            ],
            [
                'judul' => 'Fauna Hutan Tropis',
                'url_gambar' => 'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?auto=format&fit=crop&w=800&q=80',
                'deskripsi' => 'Hewan-hewan eksotis dan keanekaragaman hayati menonjolkan keindahan ekosistem hutan tropis yang masih alami.',
                'kategori' => 'alam',
            ],
        ];

        $kategoriUnik = array_unique(array_column($galeri, 'kategori'));

        if ($kategori) {
            $galeri = array_filter($galeri, fn($item) => strtolower($item['kategori']) === strtolower($kategori));
        }

        $data = [
            'title' => 'Galeri',
            'galeri' => array_values($galeri),
            'kategori_terpilih' => $kategori,
            'kategori_unik' => $kategoriUnik,
        ];

        return view('galeri/index', $data);
    }
}

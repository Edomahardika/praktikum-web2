<?php

namespace App\Controllers;

class Profil extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Profil Mahasiswa',
            'profil' => [
                'npm' => '2310010378',
                'nama' => 'Edo Mahardika',
                'program_studi' => 'Teknik Informatika',
                'angkatan' => 2023,
                'ipk' => 4.0,
                'mata_kuliah' => ['Pemrograman Web', 'Basis Data', 'Jaringan Komputer', 'Sistem Operasi', 'Kecerdasan Buatan']
            ]
        ];
        return view('profil/index', $data);
    }
}

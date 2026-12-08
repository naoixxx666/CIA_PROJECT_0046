<?php

namespace App\Controllers;

class Profil extends BaseController
{
    public function index(): string
    {
        $mhs = [
            'nama'     => 'Fathur Rizky Mutakin',
            'nim'      => '25.230.0046',
            'prodi'    => 'Sistem Informasi',
            'fakultas' => 'Fakultas Teknologi Informasi',
            'semester' => '3 (Tiga)',
            'email'    => 'mahasiswa@example.ac.id',
            'alamat'   => 'Jl. Kampus Merdeka No. 1, Indonesia',
        ];

        $data = [
            'title'     => 'Profil Mahasiswa',
            'nama_user' => $mhs['nama'],
            'nim_user'  => $mhs['nim'],
            'mhs'       => $mhs,
        ];

        return view('profil', $data);
    }
}

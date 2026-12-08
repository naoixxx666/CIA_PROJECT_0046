<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'     => 'Dashboard',
            'nama_user' => 'Fathur Rizky Mutakin',
            'nim_user'  => '25.230.0046',
            'stats'     => [
                'mata_kuliah' => 8,
                'sks'         => 22,
                'tugas'       => 5,
                'ipk'         => '3.75',
            ],
        ];

        return view('dashboard', $data);
    }
}

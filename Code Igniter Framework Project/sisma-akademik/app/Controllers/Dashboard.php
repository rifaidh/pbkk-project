<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\MataKuliahModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $mahasiswa = new MahasiswaModel();
        $dosen = new DosenModel();
        $mataKuliah = new MataKuliahModel();

        return view('dashboard/index', [
            'title' => 'Dashboard',
            'active' => 'dashboard',
            'metrics' => [
                ['label' => 'Mahasiswa', 'count' => $mahasiswa->countAllResults(), 'url' => 'mahasiswa', 'icon' => 'people', 'color' => 'blue'],
                ['label' => 'Dosen', 'count' => $dosen->countAllResults(), 'url' => 'dosen', 'icon' => 'person', 'color' => 'teal'],
                ['label' => 'Mata Kuliah', 'count' => $mataKuliah->countAllResults(), 'url' => 'mata-kuliah', 'icon' => 'book', 'color' => 'violet'],
            ],
            'recentStudents' => $mahasiswa->orderBy('id', 'DESC')->findAll(5),
            'programs' => $mahasiswa->select('prodi')->selectCount('id', 'total')
                ->groupBy('prodi')->orderBy('total', 'DESC')->orderBy('prodi', 'ASC')->findAll(5),
        ]);
    }
}

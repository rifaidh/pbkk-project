<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\MataKuliahModel;

class Dosen extends AcademicCrud
{
    protected string $modelClass = DosenModel::class;
    protected string $slug = 'dosen';
    protected string $title = 'Dosen';
    protected string $description = 'Daftar dosen dan program studi yang menaunginya.';
    protected string $identifier = 'nidn';
    protected bool $hasPhoto = true;

    protected array $fields = [
        'nidn' => ['label' => 'NIDN', 'rules' => 'required|is_natural|max_length[20]', 'maxlength' => 20, 'inputmode' => 'numeric'],
        'nama' => ['label' => 'Nama lengkap', 'rules' => 'required|max_length[120]', 'maxlength' => 120],
        'email' => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[150]', 'maxlength' => 150, 'type' => 'email'],
        'prodi' => ['label' => 'Program studi', 'rules' => 'required|max_length[100]', 'maxlength' => 100],
    ];

    protected function deleteRestriction(int $id): ?string
    {
        if ((new MataKuliahModel())->where('dosen_id', $id)->countAllResults() > 0) {
            return 'Dosen masih menjadi pengampu mata kuliah. Ubah pengampu sebelum menghapus dosen.';
        }

        return null;
    }
}

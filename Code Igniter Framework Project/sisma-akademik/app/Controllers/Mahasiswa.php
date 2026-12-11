<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends AcademicCrud
{
    protected string $modelClass = MahasiswaModel::class;
    protected string $slug = 'mahasiswa';
    protected string $title = 'Mahasiswa';
    protected string $description = 'Daftar mahasiswa, program studi, dan tahun angkatan.';
    protected string $identifier = 'nim';
    protected bool $hasPhoto = true;

    protected array $fields = [
        'nim' => ['label' => 'NIM', 'rules' => 'required|is_natural|max_length[20]', 'maxlength' => 20, 'inputmode' => 'numeric'],
        'nama' => ['label' => 'Nama lengkap', 'rules' => 'required|max_length[120]', 'maxlength' => 120],
        'email' => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[150]', 'maxlength' => 150, 'type' => 'email'],
        'prodi' => ['label' => 'Program studi', 'rules' => 'required|max_length[100]', 'maxlength' => 100],
        'angkatan' => ['label' => 'Angkatan', 'rules' => 'required|integer|greater_than_equal_to[1900]|less_than_equal_to[2100]', 'type' => 'number', 'min' => 1900, 'max' => 2100],
    ];
}

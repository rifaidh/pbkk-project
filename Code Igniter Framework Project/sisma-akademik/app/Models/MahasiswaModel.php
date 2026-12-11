<?php

namespace App\Models;

class MahasiswaModel extends AcademicModel
{
    protected $table = 'mahasiswa';
    protected $allowedFields = ['nim', 'nama', 'email', 'prodi', 'angkatan', 'foto'];
    protected array $searchFields = ['nim', 'nama', 'email', 'prodi'];
}

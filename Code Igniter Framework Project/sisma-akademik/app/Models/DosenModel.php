<?php

namespace App\Models;

class DosenModel extends AcademicModel
{
    protected $table = 'dosen';
    protected $allowedFields = ['nidn', 'nama', 'email', 'prodi', 'foto'];
    protected array $searchFields = ['nidn', 'nama', 'email', 'prodi'];
}

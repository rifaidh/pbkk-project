<?php

namespace App\Models;

class MataKuliahModel extends AcademicModel
{
    protected $table = 'mata_kuliah';
    protected $allowedFields = ['kode', 'nama', 'sks', 'semester', 'dosen_id'];
    protected array $searchFields = ['mata_kuliah.kode', 'mata_kuliah.nama', 'dosen.nama'];

    public function withDosen(): self
    {
        return $this->select('mata_kuliah.*, dosen.nama AS dosen_nama')
            ->join('dosen', 'dosen.id = mata_kuliah.dosen_id', 'left');
    }
}

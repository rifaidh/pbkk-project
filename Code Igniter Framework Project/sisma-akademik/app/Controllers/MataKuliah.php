<?php

namespace App\Controllers;

use App\Models\AcademicModel;
use App\Models\DosenModel;
use App\Models\MataKuliahModel;

class MataKuliah extends AcademicCrud
{
    protected string $modelClass = MataKuliahModel::class;
    protected string $slug = 'mata-kuliah';
    protected string $title = 'Mata Kuliah';
    protected string $description = 'Daftar mata kuliah, jumlah SKS, semester, dan dosen pengampu.';
    protected string $identifier = 'kode';

    protected array $fields = [
        'kode' => ['label' => 'Kode', 'rules' => 'required|max_length[20]|alpha_dash', 'maxlength' => 20],
        'nama' => ['label' => 'Nama mata kuliah', 'rules' => 'required|max_length[120]', 'maxlength' => 120],
        'sks' => ['label' => 'SKS', 'rules' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[24]', 'type' => 'number', 'min' => 1, 'max' => 24],
        'semester' => ['label' => 'Semester', 'rules' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[14]', 'type' => 'number', 'min' => 1, 'max' => 14],
        'dosen_id' => ['label' => 'Dosen pengampu', 'rules' => 'permit_empty|is_natural_no_zero|is_not_unique[dosen.id]', 'type' => 'select', 'optional' => true],
    ];

    protected function listQuery(AcademicModel $model): AcademicModel
    {
        return $model->withDosen();
    }

    protected function formOptions(): array
    {
        $lecturers = (new DosenModel())->select('id, nama, nidn')->orderBy('nama', 'ASC')->findAll();
        $options = [];
        foreach ($lecturers as $lecturer) {
            $options[$lecturer['id']] = $lecturer['nama'] . ' (' . $lecturer['nidn'] . ')';
        }

        return ['dosen_id' => $options];
    }
}

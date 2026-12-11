<?php

namespace App\Models;

use CodeIgniter\Model;

abstract class AcademicModel extends Model
{
    protected $useTimestamps = true;
    protected array $searchFields = [];

    public function tableName(): string
    {
        return $this->table;
    }

    public function search(string $query): self
    {
        if ($query === '') {
            return $this;
        }

        $this->groupStart();
        foreach ($this->searchFields as $field) {
            $this->orLike($field, $query);
        }
        $this->groupEnd();

        return $this;
    }
}

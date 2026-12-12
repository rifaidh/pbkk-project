<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use LogicException;

class AddUserRegistrationFields extends Migration
{
    public function up()
    {
        $fields = [
            'phone' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'address' => ['type' => 'TEXT', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ];

        $missing = array_diff_key($fields, array_flip($this->db->getFieldNames('users')));
        if ($missing !== []) {
            $this->forge->addColumn('users', $missing);
        }
    }

    public function down()
    {
        throw new LogicException('Migrasi ini menambahkan kolom yang dapat menyimpan data pengguna. Pulihkan database dari backup jika diperlukan.');
    }
}

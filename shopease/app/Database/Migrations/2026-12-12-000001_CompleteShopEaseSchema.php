<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use LogicException;

class CompleteShopEaseSchema extends Migration
{
    public function up()
    {
        $schema = file_get_contents(APPPATH . 'Database/schema.sql');
        foreach (explode(';', $schema) as $statement) {
            if (trim($statement) !== '') {
                $this->db->query(trim($statement));
            }
        }
    }

    public function down()
    {
        throw new LogicException('Migrasi ini melengkapi database yang mungkin sudah berisi data. Pulihkan dari backup jika diperlukan.');
    }
}

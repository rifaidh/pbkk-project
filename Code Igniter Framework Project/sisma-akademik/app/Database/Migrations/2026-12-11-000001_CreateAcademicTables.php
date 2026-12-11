<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAcademicTables extends Migration
{
    public function up()
    {
        $this->addRecordFields([
            'nama'          => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'          => ['type' => 'VARCHAR', 'constraint' => 10],
        ]);
        $this->forge->addUniqueKey('email')->createTable('users', true);

        $this->addRecordFields([
            'nim'      => ['type' => 'VARCHAR', 'constraint' => 20],
            'nama'     => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'    => ['type' => 'VARCHAR', 'constraint' => 150],
            'prodi'    => ['type' => 'VARCHAR', 'constraint' => 100],
            'angkatan' => ['type' => 'SMALLINT', 'unsigned' => true],
            'foto'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
        ]);
        $this->forge->addUniqueKey('nim')->createTable('mahasiswa', true);

        $this->addRecordFields([
            'nidn'  => ['type' => 'VARCHAR', 'constraint' => 20],
            'nama'  => ['type' => 'VARCHAR', 'constraint' => 120],
            'email' => ['type' => 'VARCHAR', 'constraint' => 150],
            'prodi' => ['type' => 'VARCHAR', 'constraint' => 100],
            'foto'  => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
        ]);
        $this->forge->addUniqueKey('nidn')->createTable('dosen', true);

        $this->addRecordFields([
            'kode'     => ['type' => 'VARCHAR', 'constraint' => 20],
            'nama'     => ['type' => 'VARCHAR', 'constraint' => 120],
            'sks'      => ['type' => 'SMALLINT', 'unsigned' => true],
            'semester' => ['type' => 'SMALLINT', 'unsigned' => true],
            'dosen_id' => ['type' => 'INTEGER', 'unsigned' => true, 'null' => true],
        ]);
        $this->forge->addUniqueKey('kode')
            ->addKey('dosen_id')
            ->addForeignKey('dosen_id', 'dosen', 'id', 'CASCADE', 'RESTRICT')
            ->createTable('mata_kuliah', true);
    }

    public function down()
    {
        $this->forge->dropTable('mata_kuliah', true);
        $this->forge->dropTable('dosen', true);
        $this->forge->dropTable('mahasiswa', true);
        $this->forge->dropTable('users', true);
    }

    private function addRecordFields(array $fields): void
    {
        $this->forge->addField([
            'id' => ['type' => 'INTEGER', 'unsigned' => true, 'auto_increment' => true],
            ...$fields,
            'created_at' => ['type' => 'DATETIME'],
            'updated_at' => ['type' => 'DATETIME'],
        ])->addKey('id', true);
    }
}

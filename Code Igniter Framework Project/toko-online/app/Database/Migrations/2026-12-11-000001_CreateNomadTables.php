<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;
use RuntimeException;
use Throwable;

class CreateNomadTables extends Migration
{
    private const TABLES = ['shop_sessions', 'users', 'categories', 'products', 'orders', 'order_items'];
    private const TABLE_OPTIONS = ['ENGINE' => 'InnoDB', 'CHARACTER SET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_unicode_ci'];
    private const ID = ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true];

    private array $created = [];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            if ($this->db->tableExists($table)) {
                throw new RuntimeException("Tabel {$table} sudah ada. Gunakan database baru untuk menjalankan migrasi awal NOMAD.");
            }
        }

        try {
            $this->createTables();
        } catch (Throwable $error) {
            foreach (array_reverse($this->created) as $table) {
                $this->forge->dropTable($table, true);
            }
            throw $error;
        }
    }

    public function down(): void
    {
        foreach (array_reverse(self::TABLES) as $table) {
            $this->forge->dropTable($table, true);
        }
    }

    private function createTables(): void
    {
        $currentTimestamp = new RawSql('CURRENT_TIMESTAMP');
        $createdAt = ['type' => 'DATETIME', 'default' => $currentTimestamp];

        $this->forge->addField([
            'id' => ['type' => 'VARCHAR', 'constraint' => 128],
            'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45],
            'timestamp' => ['type' => 'TIMESTAMP', 'default' => $currentTimestamp],
            'data' => ['type' => 'BLOB'],
        ])->addPrimaryKey('id')
            ->addKey('timestamp', false, false, 'idx_sessions_timestamp');
        $this->createTable('shop_sessions');

        $this->forge->addField([
            'id' => self::ID,
            'name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'email' => ['type' => 'VARCHAR', 'constraint' => 190],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role' => ['type' => 'ENUM', 'constraint' => ['customer', 'admin'], 'default' => 'customer'],
            'created_at' => $createdAt,
        ])->addPrimaryKey('id')
            ->addUniqueKey('email', 'email');
        $this->createTable('users');

        $this->forge->addField([
            'id' => self::ID,
            'name' => ['type' => 'VARCHAR', 'constraint' => 80],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 80],
        ])->addPrimaryKey('id')
            ->addUniqueKey('slug', 'slug');
        $this->createTable('categories');

        $this->forge->addField([
            'id' => self::ID,
            'category_id' => ['type' => 'INT', 'unsigned' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 150],
            'slug' => ['type' => 'VARCHAR', 'constraint' => 170],
            'description' => ['type' => 'TEXT'],
            'price' => ['type' => 'INT', 'unsigned' => true],
            'stock' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'image' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'version' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'created_at' => $createdAt,
        ])->addPrimaryKey('id')
            ->addUniqueKey('slug', 'slug')
            ->addForeignKey('category_id', 'categories', 'id');
        $this->createTable('products');

        $this->forge->addField([
            'id' => self::ID,
            'user_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'invoice' => ['type' => 'VARCHAR', 'constraint' => 18],
            'checkout_key' => ['type' => 'CHAR', 'constraint' => 64],
            'recipient' => ['type' => 'VARCHAR', 'constraint' => 100],
            'whatsapp' => ['type' => 'VARCHAR', 'constraint' => 20],
            'address' => ['type' => 'TEXT'],
            'total' => ['type' => 'BIGINT', 'unsigned' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['Pending', 'Processing', 'Completed', 'Cancelled'], 'default' => 'Pending'],
            'created_at' => $createdAt,
        ])->addPrimaryKey('id')
            ->addUniqueKey('invoice', 'invoice')
            ->addUniqueKey('checkout_key', 'checkout_key')
            ->addKey('status', false, false, 'idx_orders_status')
            ->addForeignKey('user_id', 'users', 'id', '', 'SET NULL');
        $this->createTable('orders');

        $this->forge->addField([
            'id' => self::ID,
            'order_id' => ['type' => 'INT', 'unsigned' => true],
            'product_id' => ['type' => 'INT', 'unsigned' => true],
            'product_name' => ['type' => 'VARCHAR', 'constraint' => 150],
            'unit_price' => ['type' => 'INT', 'unsigned' => true],
            'quantity' => ['type' => 'SMALLINT', 'unsigned' => true],
        ])->addPrimaryKey('id')
            ->addUniqueKey(['order_id', 'product_id'], 'order_id')
            ->addForeignKey('order_id', 'orders', 'id')
            ->addForeignKey('product_id', 'products', 'id');
        $this->createTable('order_items');
    }

    private function createTable(string $table): void
    {
        if (!$this->forge->createTable($table, false, self::TABLE_OPTIONS)) {
            throw new RuntimeException("Gagal membuat tabel {$table}.");
        }
        $this->created[] = $table;
    }
}

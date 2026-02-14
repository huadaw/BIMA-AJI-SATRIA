<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration: Create User Table
 * 
 * Membuat tabel user untuk menyimpan data admin/operator
 * dengan password yang di-hash menggunakan password_hash
 */
class CreateUserTable extends Migration
{
    public function up()
    {
        /**
         * Tabel user - Menyimpan akun login admin/operator
         */
        $this->forge->addField([
            'id_user' => [
                'type'           => 'INT',
                'auto_increment'  => true,
            ],
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'unique'     => true,
            ],
            'password' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'role' => [
                'type'    => 'ENUM',
                'constraint' => ['admin', 'operator'],
                'default' => 'operator',
            ],
            'created_at' => [
                'type'    => 'TIMESTAMP',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
            'updated_at' => [
                'type'    => 'TIMESTAMP',
                'default' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
                'on update' => new \CodeIgniter\Database\RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);
        
        $this->forge->addPrimaryKey('id_user');
        $this->forge->createTable('user');
    }

    public function down()
    {
        $this->forge->dropTable('user');
    }
}

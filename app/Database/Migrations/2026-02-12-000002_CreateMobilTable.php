<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration: Create Mobil Table
 * 
 * Membuat tabel mobil untuk menyimpan data kendaraan rental
 * dengan kolom status untuk tracking ketersediaan mobil
 */
class CreateMobilTable extends Migration
{
    public function up()
    {
        /**
         * Tabel mobil - Menyimpan data kendaraan rental
         */
        $this->forge->addField([
            'id_mobil' => [
                'type'           => 'INT',
                'auto_increment'  => true,
            ],
            'kode_mobil' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'unique'     => true,
            ],
            'merk' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'tipe' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'tahun' => [
                'type' => 'YEAR',
            ],
            'plat_nomor' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'unique'     => true,
            ],
            'harga_sewa' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'status' => [
                'type'    => 'ENUM',
                'constraint' => ['Tersedia', 'Disewa', 'Maintenance'],
                'default' => 'Tersedia',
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
        
        $this->forge->addPrimaryKey('id_mobil');
        $this->forge->addKey('status', false, false); // Index untuk query status
        $this->forge->createTable('mobil');
    }

    public function down()
    {
        $this->forge->dropTable('mobil');
    }
}

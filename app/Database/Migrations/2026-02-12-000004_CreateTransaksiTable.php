<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration: Create Transaksi Table
 * 
 * Membuat tabel transaksi untuk menyimpan data sewa dan pengembalian mobil
 * Menggunakan foreign key ke tabel pelanggan dan mobil
 */
class CreateTransaksiTable extends Migration
{
    public function up()
    {
        /**
         * Tabel transaksi - Menyimpan data sewa dan pengembalian
         * Kolom:
         * - lama_sewa_dijadwalkan: Hari sewa yang direncanakan
         * - lama_sewa_real: Hari sewa aktual (setelah dikembalikan)
         * - total_sewa: Harga sewa (lama sewa x harga per hari)
         * - denda: Denda keterlambatan (Rp 50.000 per hari)
         * - total_pembayaran: total_sewa + denda
         */
        $this->forge->addField([
            'id_transaksi' => [
                'type'           => 'INT',
                'auto_increment'  => true,
            ],
            'id_pelanggan' => [
                'type' => 'INT',
            ],
            'id_mobil' => [
                'type' => 'INT',
            ],
            'tanggal_sewa' => [
                'type' => 'DATETIME',
            ],
            'tanggal_kembali_dijadwalkan' => [
                'type' => 'DATETIME',
            ],
            'tanggal_kembali_real' => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'lama_sewa_dijadwalkan' => [
                'type'    => 'INT',
                'default' => 0,
                'comment' => 'Dalam hari',
            ],
            'lama_sewa_real' => [
                'type'    => 'INT',
                'default' => 0,
                'comment' => 'Dalam hari',
            ],
            'harga_sewa_per_hari' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'total_sewa' => [
                'type'    => 'DECIMAL',
                'constraint' => '12,2',
                'default' => 0,
            ],
            'denda' => [
                'type'    => 'DECIMAL',
                'constraint' => '12,2',
                'default' => 0,
            ],
            'total_pembayaran' => [
                'type'    => 'DECIMAL',
                'constraint' => '12,2',
                'default' => 0,
            ],
            'status' => [
                'type'    => 'ENUM',
                'constraint' => ['Proses', 'Dikembalikan', 'Dibatalkan'],
                'default' => 'Proses',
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
        
        $this->forge->addPrimaryKey('id_transaksi');
        $this->forge->addForeignKey('id_pelanggan', 'pelanggan', 'id_pelanggan', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('id_mobil', 'mobil', 'id_mobil', 'RESTRICT', 'CASCADE');
        $this->forge->addKey('status', false, false);
        $this->forge->addKey('id_pelanggan', false, false);
        $this->forge->addKey('id_mobil', false, false);
        $this->forge->createTable('transaksi');
    }

    public function down()
    {
        $this->forge->dropTable('transaksi');
    }
}

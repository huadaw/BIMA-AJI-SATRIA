<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * TransaksiModel
 * 
 * Model untuk menangani operasi data transaksi sewa/kembali
 * Mencakup query transaksi, perhitungan, dan update status
 * Menggunakan prepared statement untuk keamanan data
 */
class TransaksiModel extends Model
{
    protected $table         = 'transaksi';
    protected $primaryKey    = 'id_transaksi';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'id_pelanggan', 
        'id_mobil', 
        'tanggal_sewa', 
        'tanggal_kembali_dijadwalkan', 
        'tanggal_kembali_real',
        'lama_sewa_dijadwalkan',
        'lama_sewa_real',
        'harga_sewa_per_hari',
        'total_sewa',
        'denda',
        'total_pembayaran',
        'status'
    ];
    
    // Validation rules
    protected $validationRules = [
        'id_pelanggan'               => 'required|integer|greater_than[0]',
        'id_mobil'                   => 'required|integer|greater_than[0]',
        'tanggal_sewa'               => 'required|valid_date[Y-m-d H:i:s]',
        'tanggal_kembali_dijadwalkan' => 'required|valid_date[Y-m-d H:i:s]',
        'harga_sewa_per_hari'        => 'required|numeric|greater_than[0]',
    ];
    
    protected $validationMessages = [
        'id_pelanggan' => [
            'required'     => 'Pelanggan wajib dipilih',
            'integer'      => 'ID Pelanggan harus angka',
            'greater_than' => 'ID Pelanggan tidak valid',
        ],
        'id_mobil' => [
            'required'     => 'Mobil wajib dipilih',
            'integer'      => 'ID Mobil harus angka',
            'greater_than' => 'ID Mobil tidak valid',
        ],
        'tanggal_sewa' => [
            'required'    => 'Tanggal sewa wajib diisi',
            'valid_date'  => 'Format tanggal sewa tidak valid',
        ],
        'tanggal_kembali_dijadwalkan' => [
            'required'    => 'Tanggal kembali wajib diisi',
            'valid_date'  => 'Format tanggal kembali tidak valid',
        ],
        'harga_sewa_per_hari' => [
            'required'     => 'Harga sewa wajib diisi',
            'numeric'      => 'Harga sewa harus angka',
            'greater_than' => 'Harga sewa harus lebih dari 0',
        ],
    ];

    /**
     * Get transaksi dengan detail pelanggan dan mobil
     * Menggunakan JOIN untuk data lengkap
     * 
     * @return array
     */
    public function getTransaksiDetail(): array
    {
        return $this->select('transaksi.*, pelanggan.nama, pelanggan.no_ktp, mobil.kode_mobil, mobil.merk, mobil.plat_nomor')
                    ->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
                    ->join('mobil', 'mobil.id_mobil = transaksi.id_mobil')
                    ->orderBy('transaksi.id_transaksi', 'DESC')
                    ->findAll();
    }

    /**
     * Get transaksi aktif (status Proses)
     * 
     * @return array
     */
    public function getAktif(): array
    {
        return $this->where('transaksi.status', 'Proses')
                    ->select('transaksi.*, pelanggan.nama, mobil.kode_mobil, mobil.merk')
                    ->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
                    ->join('mobil', 'mobil.id_mobil = transaksi.id_mobil')
                    ->findAll();
    }

    /**
     * Get transaksi selesai (status Dikembalikan)
     * 
     * @return array
     */
    public function getSelesai(): array
    {
        return $this->where('transaksi.status', 'Dikembalikan')
                    ->select('transaksi.*, pelanggan.nama, mobil.kode_mobil')
                    ->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
                    ->join('mobil', 'mobil.id_mobil = transaksi.id_mobil')
                    ->ordersBy('transaksi.tanggal_kembali_real', 'DESC')
                    ->findAll();
    }

    /**
     * Get transaksi by ID dengan detail
     * 
     * @param int $id_transaksi
     * @return array|null
     */
    public function getDetailById($id_transaksi): ?array
    {
        return $this->select('transaksi.*, pelanggan.nama, pelanggan.no_ktp, pelanggan.alamat, pelanggan.no_hp, mobil.kode_mobil, mobil.merk, mobil.tipe, mobil.tahun, mobil.plat_nomor, mobil.harga_sewa, mobil.status as status_mobil')
                    ->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
                    ->join('mobil', 'mobil.id_mobil = transaksi.id_mobil')
                    ->where('transaksi.id_transaksi', $id_transaksi)
                    ->first();
    }

    /**
     * Hitung lama sewa dalam hari
     * 
     * @param string $tanggal_sewa Format: Y-m-d
     * @param string $tanggal_kembali Format: Y-m-d
     * @return int
     */
    public function hitungLamaSewa($tanggal_sewa, $tanggal_kembali): int
    {
        $sewa = new \DateTime($tanggal_sewa);
        $kembali = new \DateTime($tanggal_kembali);
        $interval = $sewa->diff($kembali);
        return $interval->days;
    }

    /**
     * Update transaksi dengan transaksi database (commit/rollback)
     * 
     * @param int $id_transaksi
     * @param array $data
     * @return bool
     */
    public function updateTransaksi($id_transaksi, $data): bool
    {
        $db = \Config\Database::connect();
        
        try {
            // Start transaction
            $db->transStart();
            
            // Update transaksi
            $this->update($id_transaksi, $data);
            
            // Complete transaction
            $db->transComplete();
            
            return $db->transStatus() === false ? false : true;
        } catch (\Exception $e) {
            $db->transRollback();
            return false;
        }
    }

    /**
     * Get statistik transaksi
     * 
     * @return array
     */
    public function getStatistik(): array
    {
        return [
            'total'        => $this->countAll(),
            'proses'       => $this->where('status', 'Proses')->countAllResults(),
            'dikembalikan'  => $this->where('status', 'Dikembalikan')->countAllResults(),
            'dibatalkan'    => $this->where('status', 'Dibatalkan')->countAllResults(),
            'total_pendapatan' => $this->selectSum('total_pembayaran')->first()['total_pembayaran'] ?? 0,
        ];
    }

    /**
     * Get transaksi berdasarkan range tanggal (untuk laporan)
     * 
     * @param string $dari Formato: Y-m-d
     * @param string $sampai Format: Y-m-d
     * @return array
     */
    public function getLaporanByRange($dari, $sampai): array
    {
        return $this->select('transaksi.*, pelanggan.nama, mobil.kode_mobil, mobil.merk')
                    ->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
                    ->join('mobil', 'mobil.id_mobil = transaksi.id_mobil')
                    ->where('DATE(transaksi.tanggal_sewa) >=', $dari)
                    ->where('DATE(transaksi.tanggal_sewa) <=', $sampai)
                    ->orderBy('transaksi.id_transaksi', 'DESC')
                    ->findAll();
    }
}

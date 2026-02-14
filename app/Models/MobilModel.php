<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * MobilModel
 * 
 * Model untuk menangani operasi data mobil
 * Mencakup CRUD dan query status mobil
 */
class MobilModel extends Model
{
    protected $table         = 'mobil';
    protected $primaryKey    = 'id_mobil';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['kode_mobil', 'merk', 'tipe', 'tahun', 'plat_nomor', 'harga_sewa', 'status'];
    
    // Validation rules
    protected $validationRules = [
        'kode_mobil'  => 'required|min_length[3]|is_unique[mobil.kode_mobil,id_mobil,{id_mobil}]',
        'merk'        => 'required|min_length[2]|max_length[50]',
        'tipe'        => 'required|min_length[2]|max_length[50]',
        'tahun'       => 'required|integer|greater_than[1990]|less_than[2100]',
        'plat_nomor'  => 'required|min_length[4]|is_unique[mobil.plat_nomor,id_mobil,{id_mobil}]',
        'harga_sewa'  => 'required|numeric|greater_than[0]',
        'status'      => 'in_list[Tersedia,Disewa,Maintenance]',
    ];
    
    protected $validationMessages = [
        'kode_mobil' => [
            'required'   => 'Kode mobil wajib diisi',
            'min_length' => 'Kode mobil minimal 3 karakter',
            'is_unique'  => 'Kode mobil sudah terdaftar',
        ],
        'merk' => [
            'required'   => 'Merk wajib diisi',
            'min_length' => 'Merk minimal 2 karakter',
            'max_length' => 'Merk maksimal 50 karakter',
        ],
        'tipe' => [
            'required'   => 'Tipe wajib diisi',
            'min_length' => 'Tipe minimal 2 karakter',
            'max_length' => 'Tipe maksimal 50 karakter',
        ],
        'tahun' => [
            'required'     => 'Tahun wajib diisi',
            'integer'      => 'Tahun harus berupa angka',
            'greater_than' => 'Tahun harus lebih dari 1990',
            'less_than'    => 'Tahun harus kurang dari 2100',
        ],
        'plat_nomor' => [
            'required'   => 'Plat nomor wajib diisi',
            'min_length' => 'Plat nomor minimal 4 karakter',
            'is_unique'  => 'Plat nomor sudah terdaftar',
        ],
        'harga_sewa' => [
            'required'     => 'Harga sewa wajib diisi',
            'numeric'      => 'Harga sewa harus berupa angka',
            'greater_than' => 'Harga sewa harus lebih dari 0',
        ],
        'status' => [
            'in_list' => 'Status harus Tersedia, Disewa, atau Maintenance',
        ],
    ];

    /**
     * Get mobil dengan status tertentu
     * 
     * @param string $status
     * @return array
     */
    public function getByStatus($status): array
    {
        return $this->where('status', $status)->findAll();
    }

    /**
     * Get mobil tersedia (untuk rental)
     * 
     * @return array
     */
    public function getTersedia(): array
    {
        return $this->getByStatus('Tersedia');
    }

    /**
     * Update status mobil
     * 
     * @param int $id_mobil
     * @param string $status
     * @return bool
     */
    public function updateStatus($id_mobil, $status): bool
    {
        return $this->update($id_mobil, ['status' => $status]);
    }

    /**
     * Get mobil by kode_mobil
     * 
     * @param string $kode_mobil
     * @return array|null
     */
    public function getByKode($kode_mobil): ?array
    {
        return $this->where('kode_mobil', $kode_mobil)->first();
    }

    /**
     * Get statistik mobil
     * 
     * @return array
     */
    public function getStatistik(): array
    {
        return [
            'total'      => $this->countAll(),
            'tersedia'   => $this->where('status', 'Tersedia')->countAllResults(),
            'disewa'     => $this->where('status', 'Disewa')->countAllResults(),
            'maintenance' => $this->where('status', 'Maintenance')->countAllResults(),
        ];
    }
}

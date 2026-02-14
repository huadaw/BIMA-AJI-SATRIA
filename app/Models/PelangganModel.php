<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * PelangganModel
 * 
 * Model untuk menangani operasi data pelanggan
 * Mencakup CRUD pelanggan
 */
class PelangganModel extends Model
{
    protected $table         = 'pelanggan';
    protected $primaryKey    = 'id_pelanggan';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['nama', 'alamat', 'no_ktp', 'no_hp'];
    
    // Validation rules
    protected $validationRules = [
        'nama'     => 'required|min_length[3]|max_length[100]|alpha_space',
        'alamat'   => 'required|min_length[5]|max_length[255]',
        'no_ktp'   => 'required|exact_length[16]|numeric|is_unique[pelanggan.no_ktp,id_pelanggan,{id_pelanggan}]',
        'no_hp'    => 'required|min_length[10]|max_length[15]|numeric',
    ];
    
    protected $validationMessages = [
        'nama' => [
            'required'   => 'Nama pelanggan wajib diisi',
            'min_length' => 'Nama minimal 3 karakter',
            'max_length' => 'Nama maksimal 100 karakter',
            'alpha_space' => 'Nama hanya boleh berisi huruf dan spasi',
        ],
        'alamat' => [
            'required'   => 'Alamat wajib diisi',
            'min_length' => 'Alamat minimal 5 karakter',
            'max_length' => 'Alamat maksimal 255 karakter',
        ],
        'no_ktp' => [
            'required'      => 'Nomor KTP wajib diisi',
            'exact_length'  => 'Nomor KTP harus 16 digit',
            'numeric'       => 'Nomor KTP hanya boleh angka',
            'is_unique'     => 'Nomor KTP sudah terdaftar',
        ],
        'no_hp' => [
            'required'   => 'Nomer HP wajib diisi',
            'min_length' => 'Nomor HP minimal 10 digit',
            'max_length' => 'Nomor HP maksimal 15 digit',
            'numeric'    => 'Nomor HP hanya boleh angka',
        ],
    ];

    /**
     * Get pelanggan by no_ktp
     * 
     * @param string $no_ktp
     * @return array|null
     */
    public function getByNoKTP($no_ktp): ?array
    {
        return $this->where('no_ktp', $no_ktp)->first();
    }

    /**
     * Search pelanggan berdasarkan nama atau no_ktp
     * 
     * @param string $keyword
     * @return array
     */
    public function search($keyword): array
    {
        return $this->like('nama', $keyword)
                    ->orLike('no_ktp', $keyword)
                    ->findAll();
    }

    /**
     * Get total pelanggan
     * 
     * @return int
     */
    public function getTotalPelanggan(): int
    {
        return $this->countAll();
    }
}

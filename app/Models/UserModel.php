<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * UserModel
 * 
 * Model untuk menangani operasi data user/admin
 * Menggunakan password_hash dan password_verify untuk keamanan
 */
class UserModel extends Model
{
    protected $table         = 'user';
    protected $primaryKey    = 'id_user';
    protected $useAutoIncrement = true;
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['username', 'password', 'role'];
    
    // Validation rules
    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[50]|is_unique[user.username,id_user,{id_user}]',
        'password' => 'required|min_length[8]',
        'role'     => 'required|in_list[admin,operator]',
    ];
    
    protected $validationMessages = [
        'username' => [
            'required'   => 'Username wajib diisi',
            'min_length' => 'Username minimal 3 karakter',
            'max_length' => 'Username maksimal 50 karakter',
            'is_unique'  => 'Username sudah terdaftar',
        ],
        'password' => [
            'required'   => 'Password wajib diisi',
            'min_length' => 'Password minimal 8 karakter',
        ],
        'role' => [
            'required'  => 'Role wajib dipilih',
            'in_list'   => 'Role harus admin atau operator',
        ],
    ];

    /**
     * Hash password sebelum disimpan ke database
     */
    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT);
        }
        return $data;
    }

    /**
     * Hook: Jalankan fungsi sebelum insert
     */
    protected $beforeInsert = ['hashPassword'];

    /**
     * Hook: Jalankan fungsi sebelum update
     */
    protected $beforeUpdate = ['hashPassword'];

    /**
     * Verifikasi username dan password
     * 
     * @param string $username
     * @param string $password
     * @return array|null User data jika login berhasil, null jika gagal
     */
    public function verify($username, $password): ?array
    {
        $user = $this->where('username', $username)->first();
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        
        return null;
    }

    /**
     * Cek apakah user memiliki role tertentu
     * 
     * @param int $userId
     * @param string $role
     * @return bool
     */
    public function hasRole($userId, $role): bool
    {
        $user = $this->find($userId);
        return $user && $user['role'] === $role;
    }

    /**
     * Get user by username
     * 
     * @param string $username
     * @return array|null
     */
    public function getByUsername($username): ?array
    {
        return $this->where('username', $username)->first();
    }
}

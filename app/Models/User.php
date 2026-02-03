<?php

namespace App\Models;

use CodeIgniter\Model;

class User extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';          // atau 'App\Entities\User' jika pakai Entity
    protected $allowedFields    = ['username', 'email', 'password', 'role'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    // protected $deletedField  = 'deleted_at';     // jika nanti pakai soft delete

    // Callback untuk hashing password
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    // Hash password sebelum insert atau update
    protected function hashPassword(array $data)
    {
        // Lebih aman: hanya hash jika password benar-benar dikirim
        if (isset($data['data']['password']) && ! empty($data['data']['password'])) {
            $data['data']['password'] = password_hash(
                $data['data']['password'],
                PASSWORD_DEFAULT
            );
        }

        return $data;
    }

    /**
     * Verifikasi password
     */
    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Optional: Cari user berdasarkan email atau username
     * Berguna untuk login yang fleksibel
     */
    public function findByCredentials(string $identifier): ?array
    {
        return $this->where('email', $identifier)
                    ->orWhere('username', $identifier)
                    ->first();
    }

    /**
     * Optional: Cek apakah email sudah terdaftar
     */
    public function isEmailExists(string $email, ?int $excludeId = null): bool
    {
        $builder = $this->where('email', $email);
        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }
        return $builder->countAllResults() > 0;
    }
}
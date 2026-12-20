<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'UserID';
    protected $returnType    = 'array';
    protected $allowedFields = ['FullName', 'Email', 'Password', 'Phone', 'Role', 'IsActive'];

    public function findByEmail(string $email): ?array
    {
        $row = $this->where('Email', $email)->where('IsActive', 1)->first();
        return $row ?: null;
    }
}

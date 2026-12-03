<?php

namespace App\Models;

use CodeIgniter\Model;

class BrandModel extends Model
{
    protected $table         = 'brands';
    protected $primaryKey    = 'BrandID';
    protected $returnType    = 'array';
    protected $allowedFields = ['BrandName', 'Description', 'Logo', 'Country', 'IsActive'];

    public function getActive(int $limit = 12): array
    {
        return $this->select('BrandID, BrandName, Logo, Country')
            ->where('IsActive', 1)
            ->orderBy('BrandName', 'ASC')
            ->findAll($limit);
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'CategoryID';
    protected $returnType    = 'array';
    protected $allowedFields = ['CategoryName', 'Description'];

    /** Danh mục kèm số sản phẩm đang bán, dùng cho menu và mục "Danh mục nổi bật" */
    public function getWithProductCount(): array
    {
        return $this->db->table('categories c')
            ->select('c.CategoryID, c.CategoryName, COUNT(p.ProductID) AS ProductCount')
            ->join('products p', 'p.CategoryID = c.CategoryID AND p.IsActive = 1', 'left')
            ->groupBy('c.CategoryID, c.CategoryName')
            ->orderBy('c.CategoryID', 'ASC')
            ->get()->getResultArray();
    }
}

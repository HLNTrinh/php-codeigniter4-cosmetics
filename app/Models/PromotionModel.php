<?php

namespace App\Models;

use CodeIgniter\Model;

class PromotionModel extends Model
{
    protected $table         = 'promotions';
    protected $primaryKey    = 'PromotionID';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'PromotionCode', 'PromotionName', 'DiscountType', 'DiscountValue',
        'StartDate', 'EndDate', 'Quantity', 'IsActive',
    ];

    /** Mã giảm giá đang trong thời gian áp dụng (mục VOUCHER HOT) */
    public function getActive(int $limit = 4): array
    {
        $now = date('Y-m-d H:i:s');

        return $this->where('IsActive', 1)
            ->where('StartDate <=', $now)
            ->where('EndDate >=', $now)
            ->orderBy('EndDate', 'ASC')
            ->findAll($limit);
    }
}

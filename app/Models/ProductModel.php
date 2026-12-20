<?php

namespace App\Models;

use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'ProductID';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'ProductCode',
        'ProductName',
        'Description',
        'Unit',
        'Price',
        'StockQuantity',
        'IsActive',
        'SupplierID',
        'CategoryID',
        'BrandID',
    ];

    /**
     * Truy vấn gốc cho thẻ sản phẩm: kèm thương hiệu, danh mục, ảnh chính,
     * số lượng đã bán (bỏ qua đơn đã hủy) và điểm đánh giá trung bình.
     */
    protected function cardQuery(): BaseBuilder
    {
        return $this->db->table('products p')
            ->select('p.ProductID, p.ProductCode, p.ProductName, p.Price, p.Unit, p.StockQuantity')
            ->select('b.BrandName, c.CategoryName')
            ->select(
                '(SELECT pi.ImageFile FROM product_images pi
                   WHERE pi.ProductID = p.ProductID
                   ORDER BY pi.IsPrimary DESC, pi.SortOrder ASC LIMIT 1) AS ImageFile',
                false
            )
            ->select(
                '(SELECT COALESCE(SUM(od.Quantity), 0) FROM orderdetail od
                   JOIN orders o ON o.OrderID = od.OrderID
                   LEFT JOIN order_status s ON s.StatusID = o.StatusID
                   WHERE od.ProductID = p.ProductID
                     AND COALESCE(s.StatusName, \'\') <> \'Đã hủy\') AS SoldQty',
                false
            )
            ->select('(SELECT ROUND(AVG(r.Rating), 1) FROM reviews r WHERE r.ProductID = p.ProductID) AS AvgRating', false)
            ->select('(SELECT COUNT(*) FROM reviews r2 WHERE r2.ProductID = p.ProductID) AS ReviewCount', false)
            ->join('brands b', 'b.BrandID = p.BrandID', 'left')
            ->join('categories c', 'c.CategoryID = p.CategoryID', 'left')
            ->where('p.IsActive', 1);
    }

    /** TOP BÁN CHẠY: sắp xếp theo số lượng đã bán */
    public function getBestSellers(int $limit = 10): array
    {
        return $this->cardQuery()
            ->orderBy('SoldQty', 'DESC')
            ->orderBy('AvgRating', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();
    }

    /** HÀNG MỚI VỀ: sản phẩm thêm gần nhất */
    public function getNewArrivals(int $limit = 10): array
    {
        return $this->cardQuery()
            ->orderBy('p.ProductID', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();
    }

    /**
     * Tìm / lọc sản phẩm (dùng cho trang products và API).
     * $filters: q (từ khóa), category (ID), brand (ID), sort (newest|best-selling|price-asc|price-desc)
     */
    public function search(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $builder = $this->cardQuery();

        if (! empty($filters['q'])) {
            $builder->groupStart()
                ->like('p.ProductName', $filters['q'])
                ->orLike('b.BrandName', $filters['q'])
                ->groupEnd();
        }
        if (! empty($filters['category'])) {
            $builder->where('p.CategoryID', (int) $filters['category']);
        }
        if (! empty($filters['brand'])) {
            $builder->where('p.BrandID', (int) $filters['brand']);
        }

        match ($filters['sort'] ?? '') {
            'best-selling' => $builder->orderBy('SoldQty', 'DESC'),
            'price-asc'    => $builder->orderBy('p.Price', 'ASC'),
            'price-desc'   => $builder->orderBy('p.Price', 'DESC'),
            default        => $builder->orderBy('p.ProductID', 'DESC'),
        };

        return $builder->limit($limit, $offset)->get()->getResultArray();
    }

    /**
     * Một sản phẩm đang bán, đầy đủ thông tin cho trang chi tiết
     * (thêm mô tả, mã sản phẩm, nhà cung cấp, ID danh mục và thương hiệu).
     */
    public function findDetail(int $id): ?array
    {
        $row = $this->cardQuery()
            ->select('p.Description, p.CategoryID, p.BrandID, s.SupplierName, b.Country AS BrandCountry')
            ->join('suppliers s', 's.SupplierID = p.SupplierID', 'left')
            ->where('p.ProductID', $id)
            ->get()->getRowArray();

        return $row ?: null;
    }

    /** Tất cả ảnh của sản phẩm, ảnh chính đứng đầu */
    public function getImages(int $id): array
    {
        return $this->db->table('product_images')
            ->select('ImageFile, AltText, IsPrimary')
            ->where('ProductID', $id)
            ->orderBy('IsPrimary', 'DESC')
            ->orderBy('SortOrder', 'ASC')
            ->get()->getResultArray();
    }

    /** Đánh giá của khách hàng, mới nhất trước */
    public function getReviews(int $id, int $limit = 10): array
    {
        return $this->db->table('reviews r')
            ->select('r.Rating, r.Comment, r.CreatedAt, u.FullName')
            ->join('users u', 'u.UserID = r.UserID', 'left')
            ->where('r.ProductID', $id)
            ->orderBy('r.CreatedAt', 'DESC')
            ->orderBy('r.ReviewID', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();
    }

    /** Sản phẩm liên quan: cùng danh mục, bỏ sản phẩm đang xem; thiếu thì bù bằng sản phẩm mới */
    public function getRelated(int $id, ?int $categoryId, int $limit = 6): array
    {
        $items = [];

        if ($categoryId) {
            $items = $this->cardQuery()
                ->where('p.CategoryID', $categoryId)
                ->where('p.ProductID !=', $id)
                ->orderBy('p.ProductID', 'DESC')
                ->limit($limit)
                ->get()->getResultArray();
        }

        if (count($items) < $limit) {
            $skip  = array_merge([$id], array_column($items, 'ProductID'));
            $items = array_merge($items, $this->cardQuery()
                ->whereNotIn('p.ProductID', $skip)
                ->orderBy('p.ProductID', 'DESC')
                ->limit($limit - count($items))
                ->get()->getResultArray());
        }

        return $items;
    }

    /** GỢI Ý HÔM NAY: lấy ngẫu nhiên các sản phẩm còn hàng */
    public function getSuggestions(int $limit = 15): array
    {
        return $this->cardQuery()
            ->where('p.StockQuantity >', 0)
            ->orderBy('p.ProductID', 'RANDOM')
            ->limit($limit)
            ->get()->getResultArray();
    }
}

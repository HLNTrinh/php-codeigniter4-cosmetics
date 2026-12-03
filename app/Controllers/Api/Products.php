<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * API sản phẩm (products-api.php)
 * GET /api/products?q=son&category=2&brand=3&sort=newest&limit=20
 * sort: newest | best-selling | price-asc | price-desc
 */
class Products extends BaseController
{
    public function index(): ResponseInterface
    {
        $filters = [
            'q'        => trim((string) $this->request->getGet('q')),
            'category' => (int) $this->request->getGet('category'),
            'brand'    => (int) $this->request->getGet('brand'),
            'sort'     => (string) $this->request->getGet('sort'),
        ];
        $limit = max(1, min(100, (int) ($this->request->getGet('limit') ?? 20)));

        $items = (new ProductModel())->search($filters, $limit);

        foreach ($items as &$item) {
            $item['ImageUrl']   = product_image_url($item['ImageFile'] ?? null);
            $item['DetailUrl']  = product_url($item['ProductID']);
            $item['PriceLabel'] = format_vnd($item['Price']);
        }
        unset($item);

        return $this->response->setJSON([
            'count' => count($items),
            'data'  => $items,
        ]);
    }
}

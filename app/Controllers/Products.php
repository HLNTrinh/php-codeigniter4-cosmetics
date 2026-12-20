<?php

namespace App\Controllers;

use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Danh sách sản phẩm (products.php) và chi tiết sản phẩm (product-detail.php) */
class Products extends BaseController
{
    public function index(): string
    {
        return $this->render('products', [
            'title'   => 'Sản phẩm',
            'heading' => 'Danh sách sản phẩm',
            'note'    => 'Lọc theo danh mục, thương hiệu, tìm kiếm và sắp xếp. Dữ liệu có sẵn qua ProductModel::search().',
        ]);
    }

    /** GET /product-detail/{id} */
    public function detail(int $id): string
    {
        $model   = new ProductModel();
        $product = $model->findDetail($id);

        if ($product === null) {
            throw PageNotFoundException::forPageNotFound('Không tìm thấy sản phẩm này.');
        }

        return $this->render('product-detail', [
            'title'   => $product['ProductName'],
            'product' => $product,
            'images'  => $model->getImages($id),
            'reviews' => $model->getReviews($id),
            'related' => $model->getRelated($id, $product['CategoryID'] ? (int) $product['CategoryID'] : null, 6),
        ]);
    }
}

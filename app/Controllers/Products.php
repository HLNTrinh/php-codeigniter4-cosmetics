<?php

namespace App\Controllers;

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

    public function detail(int $id): string
    {
        return $this->render('product-detail', [
            'title'     => 'Chi tiết sản phẩm',
            'heading'   => 'Chi tiết sản phẩm #' . $id,
            'note'      => 'Ảnh, giá, mô tả, đánh giá và nút thêm vào giỏ.',
            'productId' => $id,
        ]);
    }
}

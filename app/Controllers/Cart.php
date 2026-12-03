<?php

namespace App\Controllers;

/** Giỏ hàng (cart.php) */
class Cart extends BaseController
{
    public function index(): string
    {
        return $this->render('cart', [
            'title'   => 'Giỏ hàng',
            'heading' => 'Giỏ hàng của bạn',
            'note'    => 'Thêm, sửa số lượng, xóa sản phẩm trong giỏ và tính tổng tiền.',
        ]);
    }
}

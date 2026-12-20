<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

/** Thanh toán (checkout.php) và đặt hàng thành công (order-success.php) */
class Checkout extends BaseController
{
    public function index(): string|RedirectResponse
    {
        if (! session()->has('user')) {
            session()->set('returnTo', site_url('checkout'));
            return redirect()->to(site_url('login'))->with('error', 'Vui lòng đăng nhập để thanh toán.');
        }
        return $this->render('checkout', [
            'title'   => 'Thanh toán',
            'heading' => 'Thanh toán',
            'note'    => 'Nhập thông tin nhận hàng, chọn phương thức thanh toán, xác nhận và tạo đơn hàng.',
        ]);
    }

    public function success(): string
    {
        return $this->render('order-success', [
            'title'   => 'Đặt hàng thành công',
            'heading' => 'Đặt hàng thành công',
            'note'    => 'Hiển thị mã đơn, thông tin nhận hàng và tổng tiền của đơn vừa đặt.',
        ]);
    }
}

<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/**
 * Trang quản trị: /admin
 * Các trang quản trị khác (sản phẩm, danh mục, đơn hàng, khách hàng) đặt cùng thư mục này,
 * view tương ứng đặt trong app/Views/admin/.
 * Lưu ý: cần thêm filter kiểm tra quyền admin khi làm chức năng đăng nhập.
 */
class Dashboard extends BaseController
{
    public function index(): string
    {
        return view('admin/dashboard', ['title' => 'Quản trị - ' . config('Shop')->name]);
    }
}

<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

/** Đăng nhập (login.php), đăng ký (register.php), đăng xuất (logout.php) */
class Auth extends BaseController
{
    public function login(): string
    {
        return $this->render('login', [
            'title'   => 'Đăng nhập',
            'heading' => 'Đăng nhập',
            'note'    => 'Đăng nhập bằng email và mật khẩu, phân quyền khách hàng / quản trị viên.',
        ]);
    }

    public function register(): string
    {
        return $this->render('register', [
            'title'   => 'Đăng ký',
            'heading' => 'Đăng ký tài khoản',
            'note'    => 'Tạo tài khoản khách hàng mới (bảng users).',
        ]);
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('/');
    }
}

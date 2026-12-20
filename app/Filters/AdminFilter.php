<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');

        if (! $user) {
            session()->set('returnTo', current_url());
            return redirect()->to(site_url('login'))->with('notice', 'Vui lòng đăng nhập để tiếp tục.');
        }

        if (($user['role'] ?? '') !== 'admin') {
            return redirect()->to(site_url('/'))->with('notice', 'Tài khoản của bạn không có quyền truy cập trang quản trị.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}

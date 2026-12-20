<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Database\Exceptions\DatabaseException;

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

    public function attemptLogin(): RedirectResponse
    {
        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        try {
            $user = (new \App\Models\UserModel())->findByEmail($email);
        } catch (DatabaseException|\mysqli_sql_exception $e) {
            return redirect()->back()->withInput()->with('error', 'Không thể kết nối cơ sở dữ liệu.');
        }

        if (! $user || ! (bool) $user['IsActive'] || ! password_verify($password, $user['Password'])) {
            return redirect()->back()->withInput()->with('error', 'Email hoặc mật khẩu không chính xác.');
        }

        session()->set('user', [
            'id'   => (int) $user['UserID'],
            'name' => $user['FullName'],
            'email'=> $user['Email'],
            'role' => $user['Role'],
        ]);

        $returnTo = session()->get('returnTo');
        session()->remove('returnTo');
        if ($user['Role'] === 'admin') {
            return redirect()->to(site_url('admin'));
        }

        return redirect()->to($returnTo ?: site_url('/'));
    }

    public function register(): string
    {
        return $this->render('register', [
            'title'   => 'Đăng ký',
            'heading' => 'Đăng ký tài khoản',
            'note'    => 'Tạo tài khoản khách hàng mới (bảng users).',
        ]);
    }

    public function attemptRegister(): RedirectResponse
    {
        $name     = trim((string) $this->request->getPost('name'));
        $email    = trim((string) $this->request->getPost('email'));
        $phone    = trim((string) $this->request->getPost('phone'));
        $password = (string) $this->request->getPost('password');

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            return redirect()->back()->withInput()->with('error', 'Vui lòng nhập đầy đủ họ tên, email hợp lệ và mật khẩu ít nhất 6 ký tự.');
        }

        try {
            $model = new \App\Models\UserModel();
            if ($model->findByEmail($email)) {
                return redirect()->back()->withInput()->with('error', 'Email này đã được sử dụng.');
            }
            $model->insert([
                'FullName' => $name,
                'Email'    => $email,
                'Password' => password_hash($password, PASSWORD_DEFAULT),
                'Phone'    => $phone,
                'Role'     => 'customer',
                'IsActive' => 1,
            ]);
        } catch (DatabaseException|\mysqli_sql_exception $e) {
            return redirect()->back()->withInput()->with('error', 'Không thể tạo tài khoản lúc này.');
        }

        return redirect()->to(site_url('login'))->with('success', 'Đăng ký thành công. Vui lòng đăng nhập.');
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('/');
    }
}

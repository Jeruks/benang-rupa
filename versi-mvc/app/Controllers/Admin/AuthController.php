<?php
/**
 * Admin\AuthController
 * Mengelola login & logout pengelola studio Benang Rupa.
 */

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Admin;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (isAdminLoggedIn()) {
            redirect('admin');
        }

        $this->render('admin/auth/login', [
            'error'    => '',
            'username' => '',
        ], null);
    }

    public function login(): void
    {
        if (isAdminLoggedIn()) {
            redirect('admin');
        }

        $this->guardCsrf('admin/login');

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $error    = '';

        if ($username === '' || $password === '') {
            $error = 'Silakan masukkan username dan password.';
        } else {
            $adminModel = new Admin();
            $admin      = $adminModel->findByUsername($username);
            $hash       = $admin['password'] ?? $admin['password_hash'] ?? '';

            if ($admin && password_verify($password, $hash)) {
                session_regenerate_id(true);

                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id']        = $admin['id'];
                $_SESSION['admin_username']  = $admin['username'];
                $_SESSION['admin_name']      = $admin['full_name'];

                setFlash('success', "Selamat datang kembali, {$admin['full_name']}!");
                redirect('admin');
            } else {
                $error = 'Username atau kata sandi tidak cocok.';
            }
        }

        $this->render('admin/auth/login', [
            'error'    => $error,
            'username' => $username,
        ], null);
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        unset(
            $_SESSION['admin_logged_in'],
            $_SESSION['admin_id'],
            $_SESSION['admin_username'],
            $_SESSION['admin_name']
        );

        session_regenerate_id(true);
        setFlash('info', 'Anda telah berhasil keluar dari sistem pengelola.');
        redirect('admin/login');
    }
}

<?php
/**
 * Logout Pengelola / Admin
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hapus seluruh session yang berkaitan dengan admin
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);
unset($_SESSION['admin_name']);

// Regenerasi session ID baru yang bersih
session_regenerate_id(true);

setFlash('info', 'Anda telah berhasil keluar dari sistem pengelola.');
redirect('admin/login.php');

<?php
session_start();
require_once __DIR__ . '/config/koneksi.php';
require_once 'middleware/middleware.php';

if ($_SESSION['role'] == 'admin') {
    header("Location: views/admin/dashboard.php");
} else {
    header("Location: views/client/dashboard.php");
}

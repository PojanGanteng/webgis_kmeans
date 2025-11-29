<?php
session_start();

$page = $_GET['p'] ?? 'login';

switch ($page) {

    case 'login':
        include 'views/login.php';
        break;

    case 'logout':
        session_destroy();
        header("Location: index.php?p=login");
        break;

    case 'dashboard':
        if (!isset($_SESSION['admin'])) {
            header("Location: index.php?p=login");
            exit;
        }
        include 'views/dashboard.php';
        break;

    default:
        echo "404 - Halaman tidak ditemukan.";
}
?>

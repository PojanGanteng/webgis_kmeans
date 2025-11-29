<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



require_once __DIR__ . '/../controllers/auth_controller.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$auth = new AuthController();
$user = $auth->login($username, $password);

if ($user) {
    $_SESSION['admin'] = $user;
    header("Location: dashboard.php");
    exit;
} else {
    header("Location: ../index.php?p=login&err=1");
    exit;
}

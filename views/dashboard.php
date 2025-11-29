<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php?p=login");
    exit;
}

$content = __DIR__ . "/dashboard_content.php";
include __DIR__ . "/layout.php";

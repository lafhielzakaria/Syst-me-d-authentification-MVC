<?php
namespace Controllers;

class AdminController
{
    public function dashboard()
    {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php?route=login');
            exit;
        }
        include 'admin/dashboard.php';
    }
}
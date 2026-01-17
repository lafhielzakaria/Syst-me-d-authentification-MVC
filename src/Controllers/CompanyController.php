<?php
namespace Controllers;

class CompanyController
{
    public function dashboard()
    {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'company') {
            header('Location: index.php?route=login');
            exit;
        }
        include 'company/dashboard.php';
    }
}
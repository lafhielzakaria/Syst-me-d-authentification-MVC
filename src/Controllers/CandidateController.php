<?php
namespace Controllers;

class CandidateController
{
    public function dashboard()
    {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'candidate') {
            header('Location: index.php?route=login');
            exit;
        }
        include 'candidate/dashboard.php';
    }
}
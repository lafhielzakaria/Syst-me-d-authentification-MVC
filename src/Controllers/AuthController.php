<?php
namespace Controllers;

use Models\repository\UserRepository;

class AuthController
{
    private $userRepo;
    
    public function __construct()
    {
        $this->userRepo = new UserRepository();
    }
    
    public function login()
    {
        include 'login.php';
    }
    
    public function register()
    {
        include 'register.php';
    }
    
    public function authenticate()
    {
        if ($_POST) {
            $email = $_POST['email'];
            $password = $_POST['password'];
            
            $user = $this->userRepo->findByEmail($email);
            
            if ($user && password_verify($password, $user['password'])) {
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role_name'];
                
                switch($user['role_name']) {
                    case 'candidate':
                        header('Location: index.php?route=candidate/dashboard');
                        break;
                    case 'admin':
                        header('Location: index.php?route=admin/dashboard');
                        break;
                    case 'company':
                        header('Location: index.php?route=company/dashboard');
                        break;
                }
            } else {
                header('Location: index.php?route=login&error=1');
            }
        }
    }
    
    public function store()
    {
        if ($_POST) {
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role = $_POST['role'];
            
            $userId = $this->userRepo->create($email, $password, $role);
            
            if ($role == 'candidate') {
                $this->userRepo->createCandidate($userId, $_POST['firstName'], $_POST['lastName']);
            } elseif ($role == 'company') {
                $this->userRepo->createCompany($userId, $_POST['companyName']);
            }
            
            header('Location: index.php?route=login');
        }
    }
    
    public function logout()
    {
        session_start();
        session_destroy();
        header('Location: index.php?route=login');
    }
}
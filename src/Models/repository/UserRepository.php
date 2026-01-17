<?php
namespace Models\repository;

use \Connection;

class UserRepository
{
    private $conn;
    
    public function __construct()
    {
        $this->conn = Connection::getConnection();
    }
    
    public function findByEmail($email)
    {
        $stmt = $this->conn->prepare("
            SELECT u.*, r.name as role_name 
            FROM users u 
            JOIN roles r ON u.role_id = r.id 
            WHERE u.email = ?
        ");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    
    public function create($email, $password, $role)
    {
        $roleId = $this->getRoleId($role);
        $stmt = $this->conn->prepare("INSERT INTO users (email, password, role_id) VALUES (?, ?, ?)");
        $stmt->execute([$email, $password, $roleId]);
        return $this->conn->lastInsertId();
    }
    
    public function createCandidate($userId, $firstName, $lastName)
    {
        $stmt = $this->conn->prepare("INSERT INTO candidates (user_id, first_name, last_name) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $firstName, $lastName]);
    }
    
    public function createCompany($userId, $companyName)
    {
        $stmt = $this->conn->prepare("INSERT INTO companies (user_id, company_name) VALUES (?, ?)");
        $stmt->execute([$userId, $companyName]);
    }
    
    private function getRoleId($roleName)
    {
        $stmt = $this->conn->prepare("SELECT id FROM roles WHERE name = ?");
        $stmt->execute([$roleName]);
        return $stmt->fetchColumn();
    }
}
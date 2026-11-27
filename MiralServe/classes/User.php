<?php
require_once '../config/Database.php';

class User {
    private $conn;
    private $table = 'users'; 
    
    public $id;
    public $first_name;
    public $last_name;
    public $email;
    public $password;
    public $phone;
    public $address;
    public $dob;
    public $profile_photo;
    public $is_pwd;
    public $role;
    public $is_active;
    public $created_at;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }
    
    // Get all users
    public function getAll() {
        $query = "SELECT user_id as id, user_first_name as first_name, user_last_name as last_name, 
                         user_email as email, user_phone as phone, user_address as address, 
                         user_dob as dob, user_profile_photo as profile_photo, user_is_pwd as is_pwd, 
                         user_role as role, user_is_active as is_active, user_created_at as created_at
                  FROM " . $this->table . " ORDER BY user_created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get users by role
    public function getByRole($role) {
        $query = "SELECT user_id as id, user_first_name as first_name, user_last_name as last_name, 
                         user_email as email, user_phone as phone, user_address as address, 
                         user_dob as dob, user_profile_photo as profile_photo, user_is_pwd as is_pwd, 
                         user_role as role, user_is_active as is_active, user_created_at as created_at
                  FROM " . $this->table . " WHERE user_role = :role ORDER BY user_created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':role', $role);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get user by ID
    public function getById($id) {
        $query = "SELECT user_id as id, user_first_name as first_name, user_last_name as last_name, 
                         user_email as email, user_phone as phone, user_address as address, 
                         user_dob as dob, user_profile_photo as profile_photo, user_is_pwd as is_pwd, 
                         user_role as role, user_is_active as is_active, user_created_at as created_at
                  FROM " . $this->table . " WHERE user_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Get user by email
    public function getByEmail($email) {
        $query = "SELECT user_id as id, user_first_name as first_name, user_last_name as last_name, 
                         user_email as email, user_phone as phone, user_address as address, 
                         user_dob as dob, user_profile_photo as profile_photo, user_is_pwd as is_pwd, 
                         user_role as role, user_is_active as is_active, user_created_at as created_at
                  FROM " . $this->table . " WHERE user_email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Create new user 
    public function create() {
        // this code Check if email already exists
        if ($this->emailExists()) {
            throw new Exception("Email already exists.");
        }
        
        $query = "INSERT INTO " . $this->table . " 
                  (user_first_name, user_last_name, user_email, user_password, user_phone, user_address, user_dob, user_is_pwd, user_role) 
                  VALUES (:first_name, :last_name, :email, :password, :phone, :address, :dob, :is_pwd, :role)";
        
        $stmt = $this->conn->prepare($query);
        
        // Hash password
        $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);
        
        $stmt->bindParam(':first_name', $this->first_name);
        $stmt->bindParam(':last_name', $this->last_name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':address', $this->address);
        $stmt->bindParam(':dob', $this->dob);
        $stmt->bindParam(':is_pwd', $this->is_pwd, PDO::PARAM_BOOL);
        $stmt->bindParam(':role', $this->role);
        
        return $stmt->execute();
    }
    
    // Update user
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET user_first_name = :first_name, user_last_name = :last_name, user_email = :email, 
                      user_phone = :phone, user_address = :address, user_dob = :dob, user_is_pwd = :is_pwd 
                  WHERE user_id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':first_name', $this->first_name);
        $stmt->bindParam(':last_name', $this->last_name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':address', $this->address);
        $stmt->bindParam(':dob', $this->dob);
        $stmt->bindParam(':is_pwd', $this->is_pwd, PDO::PARAM_BOOL);
        $stmt->bindParam(':id', $this->id);
        
        return $stmt->execute();
    }
    
    // Update user status (active/inactive)
    public function updateStatus($user_id, $is_active) {
        $query = "UPDATE " . $this->table . " SET user_is_active = :is_active WHERE user_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':is_active', $is_active, PDO::PARAM_BOOL);
        $stmt->bindParam(':id', $user_id);
        return $stmt->execute();
    }
    
    // Authenticate user (login)
    public function login($email, $password) {
        $query = "SELECT user_id as id, user_first_name as first_name, user_last_name as last_name, 
                         user_email as email, user_password as password, user_phone as phone, 
                         user_address as address, user_dob as dob, user_profile_photo as profile_photo, 
                         user_is_pwd as is_pwd, user_role as role, user_is_active as is_active, 
                         user_created_at as created_at
                  FROM " . $this->table . " WHERE user_email = :email AND user_is_active = true";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            // Remove password from returned data for security
            unset($user['password']);
            return $user;
        }
        
        return false;
    }
    
    // Check if email exists
    public function emailExists() {
        $query = "SELECT COUNT(*) FROM " . $this->table . " WHERE user_email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $this->email);
        $stmt->execute();
        
        return $stmt->fetchColumn() > 0;
    }
    
    // Change password
    public function changePassword($user_id, $new_password) {
        $query = "UPDATE " . $this->table . " SET user_password = :password WHERE user_id = :id";
        $stmt = $this->conn->prepare($query);
        
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':id', $user_id);
        
        return $stmt->execute();
    }
    
    // Update profile photo
    public function updateProfilePhoto($user_id, $photo_filename) {
        $query = "UPDATE " . $this->table . " SET user_profile_photo = :profile_photo WHERE user_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':profile_photo', $photo_filename);
        $stmt->bindParam(':id', $user_id);
        return $stmt->execute();
    }
    
    // Get user statistics
    public function getStats() {
        $query = "SELECT 
                    COUNT(*) as total_users,
                    SUM(CASE WHEN user_role = 'admin' THEN 1 ELSE 0 END) as admin_users,
                    SUM(CASE WHEN user_role = 'user' THEN 1 ELSE 0 END) as regular_users,
                    SUM(CASE WHEN user_is_pwd = true THEN 1 ELSE 0 END) as pwd_users,
                    SUM(CASE WHEN user_is_active = true THEN 1 ELSE 0 END) as active_users
                  FROM " . $this->table;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Check if user can enroll in VRC for specific year
    public function canEnrollInVRC($user_id, $year) {
        $query = "SELECT COUNT(*) FROM enrollment e
                  JOIN programs p ON e.program_id = p.program_id
                  WHERE e.user_id = :user_id 
                  AND p.program_type = 'VRC'
                  AND e.enroll_year = :year";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':year', $year);
        $stmt->execute();
        
        return $stmt->fetchColumn() == 0;
    }
    
    // Get user's VRC enrollment history
    public function getVRCHistory($user_id) {
        $query = "SELECT e.*, p.program_name AS program_name, p.program_year_batch as year_batch, 
                         p.program_start_date as start_date, p.program_end_date as end_date
                  FROM enrollment e
                  JOIN programs p ON e.program_id = p.program_id
                  WHERE e.user_id = :user_id 
                  AND p.program_type = 'VRC'
                  ORDER BY e.enroll_created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Delete user (soft delete by setting inactive)
    public function delete($user_id) {
        return $this->updateStatus($user_id, false);
    }
    
    // Permanently delete user (hard delete)
    public function permanentDelete($user_id) {
        $query = "DELETE FROM " . $this->table . " WHERE user_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $user_id);
        return $stmt->execute();
    }
}
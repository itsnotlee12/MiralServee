<?php
require_once '../config/Database.php';

class Appointment {
    private $conn;
    private $table = 'appointment';
    
    public $id;
    public $user_id;
    public $title;
    public $description;
    public $appointment_date;
    public $status;
    public $created_at;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }
    
    // Get kuaon ang tanang appointments with user details
    public function getAll() {
        $query = "SELECT a.appointment_id as id, a.user_id, a.appointment_title as title, 
                         a.appointment_description as description, a.appointment_date, 
                         a.appointment_status as status, a.appointment_created_at as created_at,
                         u.user_first_name as first_name, u.user_last_name as last_name, 
                         u.user_email as email, u.user_phone as phone
                  FROM " . $this->table . " a 
                  JOIN users u ON a.user_id = u.user_id 
                  ORDER BY a.appointment_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get the appointments by status
    public function getByStatus($status) {
        $query = "SELECT a.appointment_id as id, a.user_id, a.appointment_title as title, 
                         a.appointment_description as description, a.appointment_date, 
                         a.appointment_status as status, a.appointment_created_at as created_at,
                         u.user_first_name as first_name, u.user_last_name as last_name, 
                         u.user_email as email, u.user_phone as phone
                  FROM " . $this->table . " a 
                  JOIN users u ON a.user_id = u.user_id 
                  WHERE a.appointment_status = :status
                  ORDER BY a.appointment_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get the appointment by ID
    public function getById($id) {
        $query = "SELECT a.appointment_id as id, a.user_id, a.appointment_title as title, 
                         a.appointment_description as description, a.appointment_date, 
                         a.appointment_status as status, a.appointment_created_at as created_at,
                         u.user_first_name as first_name, u.user_last_name as last_name, 
                         u.user_email as email, u.user_phone as phone
                  FROM " . $this->table . " a 
                  JOIN users u ON a.user_id = u.user_id 
                  WHERE a.appointment_id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Create new appointment
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, appointment_title, appointment_description, appointment_date, appointment_status) 
                  VALUES (:user_id, :title, :description, :appointment_date, :status)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':appointment_date', $this->appointment_date);
        $stmt->bindParam(':status', $this->status);
        
        return $stmt->execute();
    }
    
    // Update appointment
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET appointment_title = :title, appointment_description = :description, 
                      appointment_date = :appointment_date, appointment_status = :status 
                  WHERE appointment_id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':appointment_date', $this->appointment_date);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':id', $this->id);
        
        return $stmt->execute();
    }
    
    // Update appointment status
    public function updateStatus($id, $new_status) {
        $query = "UPDATE " . $this->table . " SET appointment_status = :status WHERE appointment_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $new_status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // Delete appointment
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE appointment_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // Get user's appointments
    public function getUserAppointments($user_id) {
        $query = "SELECT appointment_id as id, user_id, appointment_title as title, 
                         appointment_description as description, appointment_date, 
                         appointment_status as status, appointment_created_at as created_at
                  FROM " . $this->table . " 
                  WHERE user_id = :user_id 
                  ORDER BY appointment_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get upcoming appointments
    public function getUpcoming($limit = 10) {
        $query = "SELECT a.appointment_id as id, a.user_id, a.appointment_title as title, 
                         a.appointment_description as description, a.appointment_date, 
                         a.appointment_status as status, a.appointment_created_at as created_at,
                         u.user_first_name as first_name, u.user_last_name as last_name, 
                         u.user_email as email, u.user_phone as phone
                  FROM " . $this->table . " a 
                  JOIN users u ON a.user_id = u.user_id 
                  WHERE a.appointment_date >= NOW() 
                  AND a.appointment_status != 'Rejected'
                  ORDER BY a.appointment_date ASC 
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get recent appointments
    public function getRecent($limit = 5) {
        $query = "SELECT a.appointment_id as id, a.user_id, a.appointment_title as title, 
                         a.appointment_description as description, a.appointment_date, 
                         a.appointment_status as status, a.appointment_created_at as created_at,
                         u.user_first_name as first_name, u.user_last_name as last_name
                  FROM " . $this->table . " a 
                  JOIN users u ON a.user_id = u.user_id 
                  ORDER BY a.appointment_created_at DESC 
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get appointment statistics
    public function getStats() {
        $query = "SELECT 
                    COUNT(*) as total_appointments,
                    SUM(CASE WHEN appointment_status = 'Approved' THEN 1 ELSE 0 END) as approved,
                    SUM(CASE WHEN appointment_status = 'Pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN appointment_status = 'Rejected' THEN 1 ELSE 0 END) as rejected,
                    SUM(CASE WHEN appointment_status = 'Completed' THEN 1 ELSE 0 END) as completed
                  FROM " . $this->table;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
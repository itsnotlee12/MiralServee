<?php
require_once '../config/Database.php';

class Enrollment {
    private $conn;
    private $table = 'enrollment';
    
    public $id;
    public $user_id;
    public $program_id;
    public $status;
    public $notes;
    public $is_pwd;
    public $enrollment_year;
    public $created_at;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }
    
    // Get all enrollments with user and program details
    public function getAll() {
        $query = "SELECT e.enroll_id as id, e.user_id, e.program_id, e.enroll_status as status, 
                         e.enroll_notes as notes, e.enroll_is_pwd as is_pwd, e.enroll_year as enrollment_year,
                         e.enroll_created_at as created_at,
                         u.user_first_name as first_name, u.user_last_name as last_name, 
                         u.user_email as email, u.user_phone as phone, 
                         p.program_name AS program_name, p.program_start_date as start_date, 
                         p.program_end_date as end_date, p.program_type
                  FROM " . $this->table . " e 
                  JOIN users u ON e.user_id = u.user_id 
                  JOIN programs p ON e.program_id = p.program_id 
                  ORDER BY e.enroll_created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get enrollments by status
    public function getByStatus($status) {
        $query = "SELECT e.enroll_id as id, e.user_id, e.program_id, e.enroll_status as status, 
                         e.enroll_notes as notes, e.enroll_is_pwd as is_pwd, e.enroll_year as enrollment_year,
                         e.enroll_created_at as created_at,
                         u.user_first_name as first_name, u.user_last_name as last_name, 
                         u.user_email as email, u.user_phone as phone, 
                         p.program_name AS program_name, p.program_start_date as start_date, 
                         p.program_end_date as end_date, p.program_type
                  FROM " . $this->table . " e 
                  JOIN users u ON e.user_id = u.user_id 
                  JOIN programs p ON e.program_id = p.program_id 
                  WHERE e.enroll_status = :status
                  ORDER BY e.enroll_created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get VRC enrollments only
    public function getVRCEnrollments() {
        $query = "SELECT e.enroll_id as id, e.user_id, e.program_id, e.enroll_status as status, 
                         e.enroll_notes as notes, e.enroll_is_pwd as is_pwd, e.enroll_year as enrollment_year,
                         e.enroll_created_at as created_at,
                         u.user_first_name as first_name, u.user_last_name as last_name, 
                         u.user_email as email, u.user_phone as phone, 
                         p.program_name AS program_name, p.program_start_date as start_date, 
                         p.program_end_date as end_date, p.program_year_batch as year_batch
                  FROM " . $this->table . " e 
                  JOIN users u ON e.user_id = u.user_id 
                  JOIN programs p ON e.program_id = p.program_id 
                  WHERE p.program_type = 'VRC'
                  ORDER BY e.enroll_created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get approved enrollments for printing
    public function getApprovedEnrollments($program_id = null) {
        $query = "SELECT e.enroll_id as id, e.user_id, e.program_id, e.enroll_status as status, 
                         e.enroll_notes as notes, e.enroll_is_pwd as is_pwd, e.enroll_year as enrollment_year,
                         e.enroll_created_at as created_at,
                         u.user_first_name as first_name, u.user_last_name as last_name, 
                         u.user_email as email, u.user_phone as phone, 
                         p.program_name AS program_name, p.program_year_batch as year_batch, p.program_type
                  FROM " . $this->table . " e 
                  JOIN users u ON e.user_id = u.user_id 
                  JOIN programs p ON e.program_id = p.program_id 
                  WHERE e.enroll_status = 'Approved'";
        
        if ($program_id) {
            $query .= " AND e.program_id = :program_id";
        }
        
        $query .= " ORDER BY u.user_last_name, u.user_first_name";
        
        $stmt = $this->conn->prepare($query);
        
        if ($program_id) {
            $stmt->bindParam(':program_id', $program_id);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Create new enrollment
    public function create() {
        // Check if user already enrolled in VRC for this year
        if ($this->checkVRCYearLimit()) {
            throw new Exception("User has already enrolled in VRC program for this year.");
        }
        
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, program_id, enroll_status, enroll_notes, enroll_is_pwd, enroll_year) 
                  VALUES (:user_id, :program_id, :status, :notes, :is_pwd, :enrollment_year)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':user_id', $this->user_id);
        $stmt->bindParam(':program_id', $this->program_id);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':notes', $this->notes);
        $stmt->bindParam(':is_pwd', $this->is_pwd, PDO::PARAM_BOOL);
        $stmt->bindParam(':enrollment_year', $this->enrollment_year);
        
        return $stmt->execute();
    }
    
    // Update enrollment status
    public function updateStatus($id, $new_status) {
        $query = "UPDATE " . $this->table . " SET enroll_status = :status WHERE enroll_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $new_status);
        $stmt->bindParam(':id', $id);
        
        $result = $stmt->execute();
        
        // Update program enrolled count
        if ($result) {
            $this->updateProgramEnrolledCount($id);
        }
        
        return $result;
    }
    
    // Check if user can enroll in VRC for this year
    public function checkVRCYearLimit() {
        // Get program type first
        $program_query = "SELECT program_type FROM programs WHERE program_id = :program_id";
        $program_stmt = $this->conn->prepare($program_query);
        $program_stmt->bindParam(':program_id', $this->program_id);
        $program_stmt->execute();
        $program = $program_stmt->fetch(PDO::FETCH_ASSOC);
        
        // Only check for VRC programs
        if ($program && $program['program_type'] === 'VRC') {
            $query = "SELECT COUNT(*) FROM " . $this->table . " e
                      JOIN programs p ON e.program_id = p.program_id
                      WHERE e.user_id = :user_id 
                      AND p.program_type = 'VRC'
                      AND e.enroll_year = :enrollment_year";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $this->user_id);
            $stmt->bindParam(':enrollment_year', $this->enrollment_year);
            $stmt->execute();
            
            return $stmt->fetchColumn() > 0;
        }
        
        return false;
    }
    
    // Update program enrolled count after status change
    private function updateProgramEnrolledCount($enrollment_id) {
        $query = "UPDATE programs 
                  SET program_enrolled_count = (
                      SELECT COUNT(*) FROM enrollment 
                      WHERE program_id = (
                          SELECT program_id FROM enrollment WHERE enroll_id = :enrollment_id
                      ) AND enroll_status = 'Approved'
                  ) 
                  WHERE program_id = (
                      SELECT program_id FROM enrollment WHERE enroll_id = :enrollment_id
                  )";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':enrollment_id', $enrollment_id);
        return $stmt->execute();
    }
    
    // Get enrollment by ID
    public function getById($id) {
        $query = "SELECT e.enroll_id as id, e.user_id, e.program_id, e.enroll_status as status, 
                         e.enroll_notes as notes, e.enroll_is_pwd as is_pwd, e.enroll_year as enrollment_year,
                         e.enroll_created_at as created_at,
                         u.user_first_name as first_name, u.user_last_name as last_name, 
                         u.user_email as email, u.user_phone as phone, 
                         p.program_name AS program_name, p.program_type
                  FROM " . $this->table . " e 
                  JOIN users u ON e.user_id = u.user_id 
                  JOIN programs p ON e.program_id = p.program_id 
                  WHERE e.enroll_id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Get user's enrollment history
    public function getUserEnrollments($user_id) {
        $query = "SELECT e.enroll_id as id, e.user_id, e.program_id, e.enroll_status as status, 
                         e.enroll_notes as notes, e.enroll_is_pwd as is_pwd, e.enroll_year as enrollment_year,
                         e.enroll_created_at as created_at,
                         p.program_name AS program_name, p.program_type, p.program_year_batch as year_batch
                  FROM " . $this->table . " e 
                  JOIN programs p ON e.program_id = p.program_id 
                  WHERE e.user_id = :user_id
                  ORDER BY e.enroll_created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get enrollment statistics
    public function getStats() {
        $query = "SELECT 
                    COUNT(*) as total_enrollments,
                    SUM(CASE WHEN enroll_status = 'Approved' THEN 1 ELSE 0 END) as approved,
                    SUM(CASE WHEN enroll_status = 'Pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN enroll_status = 'Rejected' THEN 1 ELSE 0 END) as rejected,
                    SUM(CASE WHEN enroll_is_pwd = true THEN 1 ELSE 0 END) as pwd_enrollments
                  FROM " . $this->table;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
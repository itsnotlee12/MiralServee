<?php
require_once '../config/Database.php';

class Program {
    private $conn;
    private $table = 'programs';
    
    public $id;
    public $name;
    public $description;
    public $capacity;
    public $enrolled_count;
    public $start_date;
    public $end_date;
    public $location;
    public $program_type;
    public $year_batch;
    public $is_active;
    public $created_at;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }
    
    // Get all the programs
    public function getAll() {
        $query = "SELECT program_id as id, program_name as name, program_description as description, 
                         program_capacity as capacity, program_enrolled_count as enrolled_count,
                         program_start_date as start_date, program_end_date as end_date,
                         program_location as location, program_type, program_year_batch as year_batch,
                         program_is_active as is_active, program_created_at as created_at
                  FROM " . $this->table . " ORDER BY program_created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get VRC programs only
    public function getVRCPrograms() {
        $query = "SELECT program_id as id, program_name as name, program_description as description, 
                         program_capacity as capacity, program_enrolled_count as enrolled_count,
                         program_start_date as start_date, program_end_date as end_date,
                         program_location as location, program_type, program_year_batch as year_batch,
                         program_is_active as is_active, program_created_at as created_at
                  FROM " . $this->table . " WHERE program_type = 'VRC' 
                  ORDER BY program_year_batch DESC, program_created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get the program by ID
    public function getById($id) {
        $query = "SELECT program_id as id, program_name as name, program_description as description, 
                         program_capacity as capacity, program_enrolled_count as enrolled_count,
                         program_start_date as start_date, program_end_date as end_date,
                         program_location as location, program_type, program_year_batch as year_batch,
                         program_is_active as is_active, program_created_at as created_at
                  FROM " . $this->table . " WHERE program_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Create new program
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (program_name, program_description, program_capacity, program_start_date, program_end_date, 
                   program_location, program_type, program_year_batch, program_is_active) 
                  VALUES (:name, :description, :capacity, :start_date, :end_date, :location, :program_type, :year_batch, :is_active)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':capacity', $this->capacity);
        $stmt->bindParam(':start_date', $this->start_date);
        $stmt->bindParam(':end_date', $this->end_date);
        $stmt->bindParam(':location', $this->location);
        $stmt->bindParam(':program_type', $this->program_type);
        $stmt->bindParam(':year_batch', $this->year_batch);
        $stmt->bindParam(':is_active', $this->is_active, PDO::PARAM_BOOL);
        
        return $stmt->execute();
    }
    
    // Update program
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET program_name = :name, program_description = :description, program_capacity = :capacity, 
                      program_start_date = :start_date, program_end_date = :end_date, program_location = :location,
                      program_year_batch = :year_batch, program_is_active = :is_active 
                  WHERE program_id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':capacity', $this->capacity);
        $stmt->bindParam(':start_date', $this->start_date);
        $stmt->bindParam(':end_date', $this->end_date);
        $stmt->bindParam(':location', $this->location);
        $stmt->bindParam(':year_batch', $this->year_batch);
        $stmt->bindParam(':is_active', $this->is_active, PDO::PARAM_BOOL);
        $stmt->bindParam(':id', $this->id);
        
        return $stmt->execute();
    }
    
    // Delete program
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE program_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // Update enrolled count
    public function updateEnrolledCount($program_id) {
        $query = "UPDATE " . $this->table . " 
                  SET program_enrolled_count = (
                      SELECT COUNT(*) FROM enrollment 
                      WHERE program_id = :program_id AND enroll_status = 'Approved'
                  ) 
                  WHERE program_id = :program_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':program_id', $program_id);
        return $stmt->execute();
    }
    
    // Check if program is full
    public function isFull($program_id) {
        $query = "SELECT program_capacity as capacity, program_enrolled_count as enrolled_count 
                  FROM " . $this->table . " WHERE program_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $program_id);
        $stmt->execute();
        
        $program = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($program) {
            return $program['enrolled_count'] >= $program['capacity'];
        }
        
        return false;
    }
    
    // Get available VRC programs for specific year
    public function getAvailableVRCPrograms($year) {
        $query = "SELECT program_id as id, program_name as name, program_description as description, 
                         program_capacity as capacity, program_enrolled_count as enrolled_count,
                         program_start_date as start_date, program_end_date as end_date,
                         program_location as location, program_type, program_year_batch as year_batch,
                         program_is_active as is_active, program_created_at as created_at
                  FROM " . $this->table . " 
                  WHERE program_type = 'VRC' 
                  AND program_year_batch LIKE :year 
                  AND program_is_active = true 
                  AND program_enrolled_count < program_capacity 
                  ORDER BY program_start_date ASC";
        
        $year_pattern = $year . '%';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':year', $year_pattern);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get program statistics
    public function getStats() {
        $query = "SELECT 
                    COUNT(*) as total_programs,
                    SUM(CASE WHEN program_type = 'VRC' THEN 1 ELSE 0 END) as vrc_programs,
                    SUM(program_capacity) as total_capacity,
                    SUM(program_enrolled_count) as total_enrolled
                  FROM " . $this->table . " 
                  WHERE program_is_active = true";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
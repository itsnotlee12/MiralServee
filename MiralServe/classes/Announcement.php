<?php
require_once '../config/Database.php';

class Announcement {
    private $conn;
    private $table = 'announcement';
    
    public $id;
    public $title;
    public $description;
    public $date;
    public $status;
    public $created_at;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }
    
    // Get sa tanang announcements
    public function getAll() {
        $query = "SELECT announcement_id as id, announcement_title as title, 
                         announcement_description as description, announcement_date as date, 
                         announcement_status as status, announcement_created_at as created_at
                  FROM " . $this->table . " ORDER BY announcement_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get sa mga published announcements
    public function getPublished() {
        $query = "SELECT announcement_id as id, announcement_title as title, 
                         announcement_description as description, announcement_date as date, 
                         announcement_status as status, announcement_created_at as created_at
                  FROM " . $this->table . " WHERE announcement_status = 'Published' 
                  ORDER BY announcement_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get sa mga announcement by ID
    public function getById($id) {
        $query = "SELECT announcement_id as id, announcement_title as title, 
                         announcement_description as description, announcement_date as date, 
                         announcement_status as status, announcement_created_at as created_at
                  FROM " . $this->table . " WHERE announcement_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Code to create new announcement
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (announcement_title, announcement_description, announcement_date, announcement_status) 
                  VALUES (:title, :description, :date, :status)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':date', $this->date);
        $stmt->bindParam(':status', $this->status);
        
        return $stmt->execute();
    }
    
    // Update announcement
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET announcement_title = :title, announcement_description = :description, 
                      announcement_date = :date, announcement_status = :status 
                  WHERE announcement_id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':date', $this->date);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':id', $this->id);
        
        return $stmt->execute();
    }
    
    // Delete announcement
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE announcement_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // Get the recent announcements
    public function getRecent($limit = 5) {
        $query = "SELECT announcement_id as id, announcement_title as title, 
                         announcement_description as description, announcement_date as date, 
                         announcement_status as status, announcement_created_at as created_at
                  FROM " . $this->table . " 
                  WHERE announcement_status = 'Published' 
                  ORDER BY announcement_date DESC 
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get announcements by status
    public function getByStatus($status) {
        $query = "SELECT announcement_id as id, announcement_title as title, 
                         announcement_description as description, announcement_date as date, 
                         announcement_status as status, announcement_created_at as created_at
                  FROM " . $this->table . " WHERE announcement_status = :status 
                  ORDER BY announcement_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get the announcement statistics
    public function getStats() {
        $query = "SELECT 
                    COUNT(*) as total_announcements,
                    SUM(CASE WHEN announcement_status = 'Published' THEN 1 ELSE 0 END) as published,
                    SUM(CASE WHEN announcement_status = 'Draft' THEN 1 ELSE 0 END) as draft,
                    SUM(CASE WHEN announcement_status = 'Archived' THEN 1 ELSE 0 END) as archived
                  FROM " . $this->table;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
<?php
class Database {
    private $host = "localhost";
    private $db_name = "MiralServeBackend";
    private $username = "postgres";
    private $password = "";
    private $conn;

    public function __construct() {
        $this->loadConfig();
    }

    private function loadConfig() {
        // 1. Load from .env or .env.local in project root if present
        $envFiles = [
            dirname(__DIR__) . '/.env.local',
            dirname(__DIR__) . '/.env',
            dirname(__DIR__, 2) . '/.env.local',
            dirname(__DIR__, 2) . '/.env'
        ];

        $envVars = [];
        foreach ($envFiles as $envFile) {
            if (is_readable($envFile)) {
                $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '' || strpos($line, '#') === 0 || strpos($line, '=') === false) {
                        continue;
                    }
                    list($key, $val) = explode('=', $line, 2);
                    $envVars[trim($key)] = trim($val, " \t\n\r\0\x0B\"'");
                }
                break;
            }
        }

        // 2. Load from config/db.local.php if present
        $localConfig = [];
        $localConfigFile = __DIR__ . '/db.local.php';
        if (is_readable($localConfigFile)) {
            $loaded = include $localConfigFile;
            if (is_array($loaded)) {
                $localConfig = $loaded;
            }
        }

        $this->host = $envVars['DB_HOST'] ?? getenv('DB_HOST') ?: ($localConfig['host'] ?? $this->host);
        $this->db_name = $envVars['DB_NAME'] ?? getenv('DB_NAME') ?: ($localConfig['db_name'] ?? $this->db_name);
        $this->username = $envVars['DB_USER'] ?? getenv('DB_USER') ?: ($localConfig['username'] ?? $this->username);
        $this->password = $envVars['DB_PASS'] ?? (getenv('DB_PASS') !== false ? getenv('DB_PASS') : ($localConfig['password'] ?? $this->password));
    }
    
    public function connect() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO("pgsql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "Connection Error: " . $e->getMessage();
        }
        
        return $this->conn;
    }
    
    public function getConnection() {
        if ($this->conn === null) {
            $this->connect();
        }
        return $this->conn;
    }
    
    public function closeConnection() {
        $this->conn = null;
    }
}
/*
-- Complete New Database Schema for MiralServe VRC System
-- Drop existing database if needed: DROP DATABASE IF EXISTS "MiralServe";
-- Create database: CREATE DATABASE "MiralServe";
-- ENUM Types
CREATE TYPE user_role AS ENUM ('admin', 'user');
CREATE TYPE enrollment_status AS ENUM ('Pending', 'Approved', 'Rejected', 'Priority');
CREATE TYPE appointment_status AS ENUM ('Pending', 'Approved', 'Rejected', 'Rescheduled', 'Completed');
CREATE TYPE announcement_status AS ENUM ('Draft', 'Published', 'Archived');

-- USERS Table
CREATE TABLE USERS (
    USER_ID SERIAL PRIMARY KEY,
    USER_FIRST_NAME VARCHAR(50) NOT NULL,
    USER_LAST_NAME VARCHAR(50) NOT NULL,
    USER_EMAIL VARCHAR(100) NOT NULL UNIQUE,
    USER_PASSWORD VARCHAR(255) NOT NULL,
    USER_PHONE VARCHAR(20),
    USER_ADDRESS TEXT,
    USER_DOB DATE,
    USER_PROFILE_PHOTO VARCHAR(255),
    USER_IS_PWD BOOLEAN DEFAULT FALSE,
    USER_ROLE user_role NOT NULL DEFAULT 'user',
    USER_IS_ACTIVE BOOLEAN DEFAULT TRUE,
    USER_CREATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- PROGRAMS Table
CREATE TABLE PROGRAMS (
    PROGRAM_ID SERIAL PRIMARY KEY,
    PROGRAM_NAME VARCHAR(100) NOT NULL,
    PROGRAM_DESCRIPTION TEXT,
    PROGRAM_CAPACITY INT NOT NULL DEFAULT 25,
	PROGRAM_ENROLLED_COUNT INT DEFAULT 0,
    PROGRAM_START_DATE DATE NOT NULL,
    PROGRAM_END_DATE DATE NOT NULL,
    PROGRAM_LOCATION VARCHAR(100),
	PROGRAM_TYPE VARCHAR(20) DEFAULT 'General',
	PROGRAM_YEAR_BATCH VARCHAR(10) NOT NULL DEFAULT '2025',
    PROGRAM_IS_ACTIVE BOOLEAN DEFAULT TRUE,
    PROGRAM_CREATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ENROLLMENT Table
CREATE TABLE ENROLLMENT (
    ENROLL_ID SERIAL PRIMARY KEY,
    ENROLL_STATUS enrollment_status NOT NULL DEFAULT 'Pending',
    ENROLL_NOTES TEXT,
    ENROLL_IS_PWD BOOLEAN DEFAULT FALSE,
	ENROLL_YEAR VARCHAR(4) NOT NULL DEFAULT '2025',
    ENROLL_CREATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    USER_ID INT NOT NULL,
    PROGRAM_ID INT NOT NULL,
    FOREIGN KEY (USER_ID) REFERENCES USERS(USER_ID) ON DELETE CASCADE,
    FOREIGN KEY (PROGRAM_ID) REFERENCES PROGRAMS(PROGRAM_ID) ON DELETE CASCADE,
    -- Unique constraint to prevent duplicate VRC enrollments per year
    CONSTRAINT unique_user_vrc_year UNIQUE(user_id, enroll_year)
);

-- APPOINTMENT Table
CREATE TABLE APPOINTMENT (
    APPOINTMENT_ID SERIAL PRIMARY KEY,
    APPOINTMENT_TITLE VARCHAR(100) NOT NULL,
    APPOINTMENT_DESCRIPTION TEXT,
    APPOINTMENT_DATE TIMESTAMP NOT NULL,
    APPOINTMENT_STATUS appointment_status NOT NULL DEFAULT 'Pending',
    APPOINTMENT_CREATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    USER_ID INT NOT NULL,
    FOREIGN KEY (USER_ID) REFERENCES USERS(USER_ID) ON DELETE CASCADE
);

-- ANNOUNCEMENT Table
CREATE TABLE ANNOUNCEMENT (
    ANNOUNCEMENT_ID SERIAL PRIMARY KEY,
    ANNOUNCEMENT_TITLE VARCHAR(100) NOT NULL,
    ANNOUNCEMENT_DESCRIPTION TEXT NOT NULL,
    ANNOUNCEMENT_DATE DATE NOT NULL,
    ANNOUNCEMENT_STATUS announcement_status NOT NULL DEFAULT 'Draft',
    ANNOUNCEMENT_CREATED_AT TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- Create indexes for better performance
CREATE INDEX idx_enrollments_user_year ON enrollment(user_id, enroll_year);
CREATE INDEX idx_programs_type_year ON programs(program_type, program_year_batch);
CREATE INDEX idx_users_email ON users(user_email);
CREATE INDEX idx_users_role ON users(user_role);

-- Insert default admin user (replace <HASHED_ADMIN_PASSWORD> with password_hash() output)
INSERT INTO users (user_first_name, user_last_name, user_email, user_password, user_role, user_is_active) 
VALUES ('Admin', 'User', 'admin@example.com', '<HASHED_ADMIN_PASSWORD>', 'admin', TRUE);

-- Insert sample VRC programs
INSERT INTO programs (program_name, program_description, program_capacity, program_start_date, program_end_date, program_location, program_type, program_year_batch, program_is_active) 
VALUES 
('VRC Program 2025-A', 'Vocational training including barista, nail spa, and massage therapy for PWDs and vulnerable women. First batch of 2025.', 25, '2025-06-01', '2025-12-31', 'Cebu City Center', 'VRC', '2025-A', TRUE),
('VRC Program 2025-B', 'Second batch of VRC training for 2025. Advanced skills in hospitality and wellness services.', 30, '2025-08-01', '2026-02-28', 'Cebu City Center', 'VRC', '2025-B', TRUE),
('VRC Program 2026-A', 'First batch VRC training for 2026. Enhanced curriculum with digital skills.', 30, '2026-01-15', '2026-07-31', 'Cebu City Center', 'VRC', '2026-A', FALSE);

-- Insert sample general programs
INSERT INTO programs (program_name, program_description, program_capacity, program_start_date, program_end_date, program_location, program_type, program_year_batch, program_is_active) 
VALUES 
('Community Workshop 2025', 'General community skills workshop for all participants.', 50, '2025-07-01', '2025-09-30', 'Community Center', 'General', '2025', TRUE);

-- Insert sample announcements
INSERT INTO announcement (announcement_title, announcement_description, announcement_date, announcement_status) 
VALUES 
('VRC 2025-A Now Open', 'We are now accepting applications for VRC Program 2025-A. Limited to 25 participants only!', '2025-06-08', 'Published'),
('VRC 2025-B Coming Soon', 'Second batch of VRC training will open in August 2025. Stay tuned for announcements!', '2025-06-10', 'Draft');


-- Sample test user (replace <HASHED_USER_PASSWORD> with password_hash() output)
INSERT INTO users (user_first_name, user_last_name, user_email, user_password, user_phone, user_is_pwd, user_role, user_is_active) 
VALUES ('Juan', 'Dela Cruz', 'juan@example.com', '<HASHED_USER_PASSWORD>', '09000000000', TRUE, 'user', TRUE);

-- Sample enrollment
INSERT INTO enrollment (user_id, program_id, enroll_status, enroll_year, enroll_is_pwd) 
VALUES (2, 1, 'Approved', '2025', TRUE);


*/
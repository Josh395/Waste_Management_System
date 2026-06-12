CREATE DATABASE IF NOT EXISTS waste_management;
USE waste_management;

-- Users: registration and login for citizens, admins, and collectors
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    role ENUM('citizen', 'collector', 'admin') NOT NULL DEFAULT 'citizen',
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_role (role),
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- Bins: bin IDs, locations, and simulated fill levels
CREATE TABLE bins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bin_code VARCHAR(20) NOT NULL UNIQUE,
    location_lat DECIMAL(10, 7),
    location_lng DECIMAL(10, 7),
    address TEXT,
    fill_level INT NOT NULL DEFAULT 0 CHECK (fill_level >= 0 AND fill_level <= 100),
    capacity INT NOT NULL DEFAULT 100,
    status ENUM('active', 'inactive', 'maintenance') NOT NULL DEFAULT 'active',
    last_emptied_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_fill_level (fill_level)
) ENGINE=InnoDB;

-- Waste Reports: citizen reports regarding dumping or full bins
CREATE TABLE waste_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    bin_id INT NULL,
    location_lat DECIMAL(10, 7),
    location_lng DECIMAL(10, 7),
    address TEXT,
    description TEXT NOT NULL,
    report_type ENUM('full_bin', 'illegal_dumping', 'overflowing', 'damaged_bin', 'other') NOT NULL DEFAULT 'other',
    status ENUM('pending', 'in_progress', 'resolved') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (bin_id) REFERENCES bins(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_report_type (report_type)
) ENGINE=InnoDB;

-- Collection Tasks: tasks assigned to collectors and their completion status
CREATE TABLE collection_tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bin_id INT NOT NULL,
    collector_id INT NOT NULL,
    assigned_by INT NOT NULL,
    status ENUM('assigned', 'in_progress', 'completed', 'cancelled') NOT NULL DEFAULT 'assigned',
    notes TEXT,
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (bin_id) REFERENCES bins(id) ON DELETE CASCADE,
    FOREIGN KEY (collector_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_collector (collector_id)
) ENGINE=InnoDB;

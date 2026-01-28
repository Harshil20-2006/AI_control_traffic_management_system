-- database/schema.sql
-- Database schema for SmartCity_TrafficAI project
-- Main table for cameras + basic log table

-- Create cameras table (core table for CRUD operations)
CREATE TABLE IF NOT EXISTS cameras (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,               -- e.g., "Hospital Junction"
    url         VARCHAR(255) NOT NULL,               -- e.g., "http://192.168.43.1:8080/video"
    location    VARCHAR(150) DEFAULT NULL,           -- optional: "Ahmedabad SG Highway"
    is_active   TINYINT(1) DEFAULT 1,                -- 1 = active, 0 = disabled
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_url (url)                      -- prevent duplicate URLs
);

-- Optional: log table for emergency detections / signal changes
CREATE TABLE IF NOT EXISTS emergency_logs (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    camera_id       INT NOT NULL,
    detected_at     DATETIME DEFAULT CURRENT_TIMESTAMP,
    vehicle_type    VARCHAR(50),                     -- e.g., "ambulance", "fire_truck"
    confidence      DECIMAL(5,2) DEFAULT 0.00,
    action_taken    VARCHAR(100),                    -- e.g., "signal_green", "alert_sent"
    notes           TEXT DEFAULT NULL,
    
    FOREIGN KEY (camera_id) REFERENCES cameras(id) ON DELETE CASCADE
);

-- Optional: table for signal changes (for manual/semi-auto mode)
CREATE TABLE IF NOT EXISTS signal_changes (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    camera_id       INT NOT NULL,
    direction       ENUM('green', 'red', 'yellow') NOT NULL,
    duration_sec    SMALLINT UNSIGNED DEFAULT 30,
    triggered_by    ENUM('AI', 'manual', 'semi') DEFAULT 'AI',
    changed_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (camera_id) REFERENCES cameras(id) ON DELETE CASCADE
);

-- Optional: simple users table (for future login system)
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50) UNIQUE NOT NULL,
    password    VARCHAR(255) NOT NULL,                -- store hashed passwords
    full_name   VARCHAR(100),
    role        ENUM('admin', 'operator') DEFAULT 'operator',
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);
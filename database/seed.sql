-- database/seed.sql
-- Sample data for testing

-- Insert some example cameras (use your real IP Webcam URLs)
INSERT INTO cameras (name, url, location) VALUES
('Hospital Junction',     'http://192.168.43.10:8080/video',     'Civil Hospital, Ahmedabad'),
('Railway Crossing',      'http://192.168.43.11:8080/video',     'Kalupur Railway Station'),
('SG Highway Signal',     'http://192.168.43.12:8080/video',     'Prahlad Nagar, SG Highway'),
('Science City Road',     'http://192.168.43.13:8080/video',     'Jivraj Mehta Hospital');

-- Example emergency log (for demo)
INSERT INTO emergency_logs (camera_id, vehicle_type, confidence, action_taken) VALUES
(1, 'ambulance', 92.50, 'signal_green'),
(2, 'fire_truck', 87.30, 'alert_sent');

-- Example signal change
INSERT INTO signal_changes (camera_id, direction, duration_sec, triggered_by) VALUES
(1, 'green', 60, 'AI'),
(3, 'red', 30, 'manual');

-- Example user (password = 'demo123' hashed with bcrypt)
INSERT INTO users (username, password, full_name, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Harshil Patel', 'admin');
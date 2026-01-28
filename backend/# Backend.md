# Backend

This folder contains the server-side logic:

- **api/** - REST endpoints (PHP)
  - fetchCameraFeed.php → CRUD operations for cameras (add, list, update, delete)
  - detectEmergency.php → Simulated AI detection (replace with real call later)
  - changeSignal.php → Simulated traffic light control
  - logActivity.php → Logs events to file or DB

- **config/** - Database settings
- **middleware/** - Authentication helpers (basic session check for now)

To use:
1. Create database `smartcity_traffic`
2. Import database/schema.sql from root
3. Start XAMPP / MAMP / LAMP
4. Test endpoints like: http://localhost/SmartCity_TrafficAI/backend/api/fetchCameraFeed.php?action=list
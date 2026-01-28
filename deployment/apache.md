# deployment/apache.conf
# Example Apache VirtualHost configuration for SmartCity_TrafficAI
# Place this in /etc/apache2/sites-available/ or use in .htaccess for local testing

<VirtualHost *:80>
    ServerName smartcity-traffic.local
    ServerAlias localhost

    # Document root points to frontend public folder
    DocumentRoot "/path/to/SmartCity_TrafficAI/frontend/public"

    <Directory "/path/to/SmartCity_TrafficAI/frontend/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    # Proxy / alias for backend API
    Alias /api "/path/to/SmartCity_TrafficAI/backend/api"
    <Directory "/path/to/SmartCity_TrafficAI/backend/api">
        Options +ExecCGI
        AddHandler php-script .php
        Require all granted
    </Directory>

    # Enable PHP (if not already global)
    <FilesMatch \.php$>
        SetHandler application/x-httpd-php
    </FilesMatch>

    # Logging
    ErrorLog ${APACHE_LOG_DIR}/smartcity_error.log
    CustomLog ${APACHE_LOG_DIR}/smartcity_access.log combined

    # Optional: force HTTPS redirect (uncomment when SSL is set up)
    # RewriteEngine On
    # RewriteCond %{HTTPS} off
    # RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</VirtualHost>

# Quick setup steps:
# 1. Replace /path/to/SmartCity_TrafficAI with real path
# 2. Enable site: sudo a2ensite smartcity.conf
# 3. Restart Apache: sudo systemctl restart apache2
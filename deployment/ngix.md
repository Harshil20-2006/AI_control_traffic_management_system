# deployment/nginx.conf
# Example Nginx server block for SmartCity_TrafficAI

server {
    listen 80;
    server_name smartcity-traffic.local localhost;

    root /path/to/SmartCity_TrafficAI/frontend/public;
    index index.html index.htm;

    # Serve static frontend files
    location / {
        try_files $uri $uri/ /index.html;
    }

    # Proxy backend API requests to PHP-FPM
    location /api/ {
        alias /path/to/SmartCity_TrafficAI/backend/api/;
        try_files $uri $uri/ /fetchCameraFeed.php?$args;

        location ~ \.php$ {
            include fastcgi_params;
            fastcgi_pass unix:/run/php/php8.1-fpm.sock;  # adjust version: php8.2-fpm.sock, etc.
            fastcgi_index index.php;
            fastcgi_param SCRIPT_FILENAME $request_filename;
        }
    }

    # Optional: deny access to sensitive files
    location ~ /\.ht {
        deny all;
    }

    # Logging
    access_log /var/log/nginx/smartcity_access.log;
    error_log /var/log/nginx/smartcity_error.log;

    # Optional: force HTTPS (when SSL is configured)
    # if ($scheme != "https") {
    #     return 301 https://$host$request_uri;
    # }
}

# Quick setup steps:
# 1. Replace /path/to/... with real absolute path
# 2. Copy to /etc/nginx/sites-available/smartcity
# 3. Enable: sudo ln -s /etc/nginx/sites-available/smartcity /etc/nginx/sites-enabled/
# 4. Test config: sudo nginx -t
# 5. Reload: sudo systemctl reload nginx
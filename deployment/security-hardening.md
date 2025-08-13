# Security Hardening Guide for SMS Production Server

This guide provides comprehensive security hardening instructions for your SMS application production server.

## System Security

### 1. Operating System Hardening

#### Update System
```bash
# Update all packages
sudo apt update && sudo apt upgrade -y

# Enable automatic security updates
sudo apt install unattended-upgrades -y
sudo dpkg-reconfigure -plow unattended-upgrades
```

#### Configure Firewall
```bash
# Install and configure UFW
sudo apt install ufw -y

# Default policies
sudo ufw default deny incoming
sudo ufw default allow outgoing

# Allow SSH (change port if needed)
sudo ufw allow 22/tcp

# Allow HTTP/HTTPS
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp

# Allow MySQL (only from specific IPs)
sudo ufw allow from 192.168.1.0/24 to any port 3306

# Allow Redis (only from localhost)
sudo ufw allow from 127.0.0.1 to any port 6379

# Enable firewall
sudo ufw enable
```

#### Secure SSH Configuration
```bash
# Edit SSH configuration
sudo nano /etc/ssh/sshd_config

# Recommended settings:
Port 2222                    # Change default port
PermitRootLogin no          # Disable root login
PasswordAuthentication no   # Use key-based authentication only
PubkeyAuthentication yes    # Enable public key authentication
MaxAuthTries 3             # Limit authentication attempts
ClientAliveInterval 300    # Session timeout
ClientAliveCountMax 2      # Maximum idle sessions
AllowUsers deploy          # Only allow specific users
Protocol 2                 # Use SSH protocol 2 only

# Restart SSH service
sudo systemctl restart sshd
```

#### Set Up Fail2Ban
```bash
# Install Fail2Ban
sudo apt install fail2ban -y

# Configure Fail2Ban
sudo nano /etc/fail2ban/jail.local
```

**Fail2Ban Configuration:**
```ini
[DEFAULT]
bantime = 3600
findtime = 600
maxretry = 5
destemail = admin@your-domain.com
sender = fail2ban@your-domain.com

[sshd]
enabled = true
port = 2222
filter = sshd
logpath = /var/log/auth.log
maxretry = 3
bantime = 86400

[nginx-http-auth]
enabled = true
filter = nginx-http-auth
logpath = /var/log/nginx/error.log
maxretry = 3

[nginx-limit-req]
enabled = true
filter = nginx-limit-req
logpath = /var/log/nginx/error.log
maxretry = 10

[nginx-botsearch]
enabled = true
filter = nginx-botsearch
logpath = /var/log/nginx/access.log
maxretry = 2

[recidive]
enabled = true
filter = recidive
logpath = /var/log/fail2ban.log
maxretry = 5
bantime = 604800
```

### 2. Web Server Security

#### Nginx Security Headers
```nginx
# Add to nginx configuration
server {
    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
    
    # Hide server information
    server_tokens off;
    
    # Disable unused HTTP methods
    if ($request_method !~ ^(GET|HEAD|POST|PUT|DELETE|OPTIONS)$ ) {
        return 444;
    }
    
    # Block suspicious user agents
    if ($http_user_agent ~* (nmap|nikto|wikto|sf|sqlmap|bsqlbf|w3af|acunetix|havij|skygrid)) {
        return 444;
    }
    
    # Block requests with no referrer for sensitive paths
    location ~* ^/(admin|api|login) {
        if ($http_referer = "") {
            return 444;
        }
    }
}
```

#### Apache Security Configuration
```apache
# Security headers
Header always set X-Frame-Options "SAMEORIGIN"
Header always set X-Content-Type-Options "nosniff"
Header always set X-XSS-Protection "1; mode=block"
Header always set Referrer-Policy "no-referrer-when-downgrade"
Header always set Content-Security-Policy "default-src 'self'"
Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"

# Hide server information
ServerTokens Prod
ServerSignature Off
Header unset Server

# Disable TRACE method
TraceEnable Off

# Disable server-side includes
Options -Includes -ExecCGI

# Prevent access to sensitive files
<FilesMatch "^\.">
    Require all denied
</FilesMatch>

<FilesMatch "\.(bak|config|sql|fla|psd|ini|log|sh|inc|swp|dist)$">
    Require all denied
</FilesMatch>
```

### 3. Database Security

#### MySQL Security Configuration
```sql
-- Remove anonymous users
DELETE FROM mysql.user WHERE User='';

-- Remove remote root access
DELETE FROM mysql.user WHERE User='root' AND Host NOT IN ('localhost', '127.0.0.1', '::1');

-- Remove test database
DROP DATABASE IF EXISTS test;
DELETE FROM mysql.db WHERE Db='test' OR Db='test\\_%';

-- Flush privileges
FLUSH PRIVILEGES;
```

**MySQL Configuration (`/etc/mysql/mysql.conf.d/mysqld.cnf`):**
```ini
[mysqld]
# Security settings
local-infile = 0
skip-show-database
skip-symbolic-links
secure-file-priv = /var/lib/mysql-files/

# Network security
bind-address = 127.0.0.1
port = 3306
max_connections = 100
max_user_connections = 50

# Logging
log-error = /var/log/mysql/error.log
general-log = 1
general-log-file = /var/log/mysql/mysql.log
slow-query-log = 1
slow-query-log-file = /var/log/mysql/slow.log
long_query_time = 2

# SSL Configuration
ssl-ca = /etc/mysql/ca-cert.pem
ssl-cert = /etc/mysql/server-cert.pem
ssl-key = /etc/mysql/server-key.pem
require_secure_transport = ON
```

### 4. PHP Security

#### PHP Configuration (`/etc/php/8.2/fpm/php.ini`)
```ini
; Security settings
expose_php = Off
allow_url_fopen = Off
allow_url_include = Off
display_errors = Off
display_startup_errors = Off
log_errors = On
error_log = /var/log/php_errors.log

; File uploads
file_uploads = On
upload_max_filesize = 10M
max_file_uploads = 5
upload_tmp_dir = /tmp

; Session security
session.cookie_secure = 1
session.cookie_httponly = 1
session.use_strict_mode = 1
session.cookie_samesite = "Strict"
session.name = "SMS_SESSION"
session.gc_maxlifetime = 7200

; Disable dangerous functions
disable_functions = exec,passthru,shell_exec,system,proc_open,popen,curl_exec,curl_multi_exec,parse_ini_file,show_source,file_get_contents,fopen,fsockopen,file,fgets,fgetss,file_put_contents,fputs,fwrite,include,require,include_once,require_once,eval,assert

; Resource limits
max_execution_time = 300
max_input_time = 300
memory_limit = 512M
post_max_size = 50M
max_input_vars = 3000
```

### 5. Redis Security

#### Redis Configuration (`/etc/redis/redis.conf`)
```ini
# Network security
bind 127.0.0.1 ::1
protected-mode yes
port 6379
tcp-backlog 511

# Authentication
requirepass your_strong_redis_password
rename-command FLUSHALL ""
rename-command FLUSHDB ""
rename-command CONFIG "CONFIG_a1b2c3d4e5f6"
rename-command SHUTDOWN "SHUTDOWN_a1b2c3d4e5f6"
rename-command DEBUG ""
rename-command EVAL ""

# Logging
loglevel notice
logfile /var/log/redis/redis-server.log
syslog-enabled yes
syslog-ident redis

# Persistence security
dir /var/lib/redis
dbfilename dump.rdb
save 900 1
save 300 10
save 60 10000
```

### 6. SSL/TLS Configuration

#### Let's Encrypt SSL Certificate
```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx -y

# Obtain SSL certificate
sudo certbot --nginx -d your-domain.com -d www.your-domain.com

# Set up auto-renewal
sudo crontab -e
# Add this line:
0 12 * * * /usr/bin/certbot renew --quiet
```

#### SSL Security Test
```bash
# Test SSL configuration
curl -I https://your-domain.com
openssl s_client -connect your-domain.com:443 -servername your-domain.com
```

### 7. Application Security

#### Environment Variables Security
```bash
# Set proper permissions for .env file
chmod 600 /var/www/sms/.env
chown www-data:www-data /var/www/sms/.env

# Ensure .env is not accessible via web
# Add to .htaccess or nginx configuration
<Files ".env">
    Order allow,deny
    Deny from all
</Files>
```

#### Laravel Security Configuration
```php
// config/app.php
'debug' => env('APP_DEBUG', false),
'env' => env('APP_ENV', 'production'),

// config/session.php
'secure' => env('SESSION_SECURE_COOKIE', true),
'http_only' => true,
'same_site' => 'strict',

// config/cors.php
'allowed_origins' => ['https://your-domain.com'],
'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE'],
'allowed_headers' => ['Content-Type', 'Authorization'],
'supports_credentials' => true,
```

### 8. File System Security

#### Set Proper Permissions
```bash
# Set ownership
sudo chown -R www-data:www-data /var/www/sms

# Set directory permissions
sudo find /var/www/sms -type d -exec chmod 755 {} \;

# Set file permissions
sudo find /var/www/sms -type f -exec chmod 644 {} \;

# Make specific files executable
sudo chmod 755 /var/www/sms/artisan

# Secure sensitive directories
sudo chmod 775 /var/www/sms/storage
sudo chmod 775 /var/www/sms/bootstrap/cache

# Restrict access to sensitive files
sudo chmod 600 /var/www/sms/.env
sudo chmod 600 /var/www/sms/config/*.php
```

#### Set up AppArmor/SELinux
```bash
# Install AppArmor
sudo apt install apparmor apparmor-utils -y

# Enable AppArmor
sudo systemctl enable apparmor
sudo systemctl start apparmor

# Create profile for PHP-FPM
sudo nano /etc/apparmor.d/php-fpm
```

### 9. Monitoring and Logging

#### Set up Log Monitoring
```bash
# Install logwatch
sudo apt install logwatch -y

# Configure logwatch
sudo nano /etc/logwatch/conf/logwatch.conf
```

**Logwatch Configuration:**
```
LogDir = /var/log
Detail = High
Service = All
Range = yesterday
Output = mail
Format = text
MailTo = admin@your-domain.com
```

#### Set up Intrusion Detection
```bash
# Install AIDE (Advanced Intrusion Detection Environment)
sudo apt install aide -y

# Initialize AIDE database
sudo aide --init

# Move database
sudo mv /var/lib/aide/aide.db.new /var/lib/aide/aide.db

# Set up daily checks
echo "0 2 * * * /usr/bin/aide --check" | sudo crontab -
```

### 10. Security Maintenance

#### Regular Security Tasks
```bash
#!/bin/bash
# security-maintenance.sh

# Update system packages
sudo apt update && sudo apt upgrade -y

# Check for rootkits
sudo rkhunter --check --sk

# Scan for malware
sudo clamscan -r /var/www/sms/ --log=/var/log/clamscan.log

# Check file integrity
sudo aide --check

# Review failed login attempts
sudo grep "Failed password" /var/log/auth.log | tail -20

# Check Fail2Ban status
sudo fail2ban-client status

# Review disk usage
df -h

# Check running processes
ps aux | grep -v grep | sort -k 3 -n -r | head -20
```

#### Security Checklist
- [ ] System packages updated
- [ ] Firewall configured and enabled
- [ ] SSH hardened (key-based auth, non-standard port)
- [ ] Fail2Ban installed and configured
- [ ] SSL certificate installed and configured
- [ ] Database secured (no anonymous users, strong passwords)
- [ ] PHP security settings applied
- [ ] Redis authentication enabled
- [ ] File permissions set correctly
- [ ] Security headers configured
- [ ] Log monitoring enabled
- [ ] Intrusion detection system active
- [ ] Regular security scans scheduled
- [ ] Backup system implemented
- [ ] Monitoring and alerting configured

### 11. Incident Response Plan

#### Security Incident Response
1. **Detection**: Monitor logs and alerts
2. **Analysis**: Determine scope and impact
3. **Containment**: Isolate affected systems
4. **Eradication**: Remove threats
5. **Recovery**: Restore services
6. **Lessons Learned**: Document and improve

#### Emergency Contacts
- System Administrator: admin@your-domain.com
- Security Team: security@your-domain.com
- Hosting Provider: support@hosting-provider.com
- Emergency Phone: +1-XXX-XXX-XXXX

### 12. Compliance and Auditing

#### Regular Security Audits
```bash
# Run security audit
sudo lynis audit system

# Check for vulnerabilities
sudo apt install debian-security-support -y
check-support-status

# Network security scan
nmap -sV -sC localhost
```

#### Compliance Requirements
- GDPR compliance for data protection
- PCI DSS if handling payment data
- SOC 2 for service organizations
- ISO 27001 for information security

### 13. Backup Security

#### Secure Backup Strategy
```bash
# Encrypt backups
gpg --cipher-algo AES256 --compress-algo 1 --s2k-mode 3 \
    --s2k-digest-algo SHA512 --s2k-count 65536 --symmetric \
    --output backup.gpg backup.tar.gz

# Store backups off-site
rsync -avz --delete /var/backups/ user@backup-server:/backups/sms/

# Test backup restoration regularly
# Document recovery procedures
```

#### Backup Verification
```bash
#!/bin/bash
# verify-backup.sh

# Check backup integrity
tar -tzf /var/backups/sms_backup_latest.tar.gz > /dev/null
if [ $? -eq 0 ]; then
    echo "Backup integrity check passed"
else
    echo "Backup integrity check failed"
    exit 1
fi

# Verify database backup
mysql -u backup_user -p < /var/backups/sms_db_backup_latest.sql
```

This security hardening guide provides a comprehensive approach to securing your SMS application in production. Regular maintenance and monitoring are essential for maintaining security posture. 
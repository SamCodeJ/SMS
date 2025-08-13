#!/bin/bash

# Laravel SMS Production Deployment Script
# Automated deployment with rollback capabilities and health checks

set -e  # Exit on any error

# Configuration
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_DIR="$(dirname "$SCRIPT_DIR")"
DEPLOY_USER="deploy"
DEPLOY_GROUP="www-data"
WEB_USER="www-data"
WEB_GROUP="www-data"
BACKUP_DIR="/var/backups/sms"
DEPLOY_LOG="/var/log/deploy.log"
HEALTH_CHECK_URL="https://your-domain.com/health"
ROLLBACK_LIMIT=5

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Logging function
log() {
    local level=$1
    shift
    local message="$@"
    local timestamp=$(date '+%Y-%m-%d %H:%M:%S')
    
    case $level in
        "INFO")  echo -e "${GREEN}[INFO]${NC} $message" ;;
        "WARN")  echo -e "${YELLOW}[WARN]${NC} $message" ;;
        "ERROR") echo -e "${RED}[ERROR]${NC} $message" ;;
        "DEBUG") echo -e "${BLUE}[DEBUG]${NC} $message" ;;
    esac
    
    echo "[$timestamp] [$level] $message" >> "$DEPLOY_LOG"
}

# Check if running as root
check_root() {
    if [[ $EUID -eq 0 ]]; then
        log "ERROR" "This script should not be run as root"
        exit 1
    fi
}

# Check prerequisites
check_prerequisites() {
    log "INFO" "Checking prerequisites..."
    
    # Check required commands
    local required_commands=("git" "composer" "php" "npm" "mysql" "redis-cli")
    
    for cmd in "${required_commands[@]}"; do
        if ! command -v "$cmd" &> /dev/null; then
            log "ERROR" "Required command '$cmd' not found"
            exit 1
        fi
    done
    
    # Check PHP version
    local php_version=$(php -r "echo PHP_VERSION;")
    if [[ ! "$php_version" =~ ^8\.[2-9] ]]; then
        log "ERROR" "PHP 8.2+ required, found $php_version"
        exit 1
    fi
    
    # Check disk space (minimum 1GB free)
    local available_space=$(df "$PROJECT_DIR" | awk 'NR==2 {print $4}')
    if [[ $available_space -lt 1048576 ]]; then
        log "ERROR" "Insufficient disk space (minimum 1GB required)"
        exit 1
    fi
    
    log "INFO" "Prerequisites check passed"
}

# Backup current deployment
backup_deployment() {
    log "INFO" "Creating backup of current deployment..."
    
    local backup_timestamp=$(date '+%Y%m%d_%H%M%S')
    local backup_name="sms_backup_${backup_timestamp}"
    local backup_path="${BACKUP_DIR}/${backup_name}"
    
    # Create backup directory
    mkdir -p "$BACKUP_DIR"
    
    # Create backup
    tar -czf "${backup_path}.tar.gz" \
        --exclude='node_modules' \
        --exclude='vendor' \
        --exclude='storage/logs/*' \
        --exclude='storage/framework/cache/*' \
        --exclude='storage/framework/sessions/*' \
        --exclude='storage/framework/views/*' \
        -C "$(dirname "$PROJECT_DIR")" \
        "$(basename "$PROJECT_DIR")"
    
    # Keep only last N backups
    cd "$BACKUP_DIR"
    ls -t sms_backup_*.tar.gz | tail -n +$((ROLLBACK_LIMIT + 1)) | xargs -r rm --
    
    log "INFO" "Backup created: ${backup_path}.tar.gz"
    echo "$backup_name" > "${BACKUP_DIR}/latest_backup"
}

# Database backup
backup_database() {
    log "INFO" "Creating database backup..."
    
    local db_backup_timestamp=$(date '+%Y%m%d_%H%M%S')
    local db_backup_name="sms_db_backup_${db_backup_timestamp}.sql"
    local db_backup_path="${BACKUP_DIR}/${db_backup_name}"
    
    # Read database config from .env
    source "$PROJECT_DIR/.env"
    
    # Create database backup
    mysqldump -u"$DB_USERNAME" -p"$DB_PASSWORD" \
        --single-transaction \
        --routines \
        --triggers \
        --events \
        --hex-blob \
        --quick \
        --lock-tables=false \
        "$DB_DATABASE" > "$db_backup_path"
    
    # Compress backup
    gzip "$db_backup_path"
    
    # Keep only last N database backups
    cd "$BACKUP_DIR"
    ls -t sms_db_backup_*.sql.gz | tail -n +$((ROLLBACK_LIMIT + 1)) | xargs -r rm --
    
    log "INFO" "Database backup created: ${db_backup_path}.gz"
}

# Put application in maintenance mode
enable_maintenance() {
    log "INFO" "Enabling maintenance mode..."
    cd "$PROJECT_DIR"
    php artisan down --refresh=15 --secret="$(openssl rand -hex 16)"
    
    # Wait for existing requests to complete
    sleep 5
}

# Take application out of maintenance mode
disable_maintenance() {
    log "INFO" "Disabling maintenance mode..."
    cd "$PROJECT_DIR"
    php artisan up
}

# Update code from repository
update_code() {
    log "INFO" "Updating code from repository..."
    
    cd "$PROJECT_DIR"
    
    # Stash any local changes
    git stash
    
    # Fetch latest changes
    git fetch origin
    
    # Get current branch
    local current_branch=$(git rev-parse --abbrev-ref HEAD)
    
    # Pull latest changes
    git pull origin "$current_branch"
    
    # Get commit hash for logging
    local commit_hash=$(git rev-parse HEAD)
    log "INFO" "Updated to commit: $commit_hash"
}

# Install/Update dependencies
update_dependencies() {
    log "INFO" "Updating dependencies..."
    
    cd "$PROJECT_DIR"
    
    # Update PHP dependencies
    composer install --no-dev --optimize-autoloader --no-interaction
    
    # Update Node.js dependencies
    npm ci --production
    
    # Build assets
    npm run build
    
    log "INFO" "Dependencies updated successfully"
}

# Run database migrations
run_migrations() {
    log "INFO" "Running database migrations..."
    
    cd "$PROJECT_DIR"
    
    # Check for pending migrations
    if php artisan migrate:status | grep -q "N"; then
        log "INFO" "Found pending migrations, running them..."
        php artisan migrate --force
    else
        log "INFO" "No pending migrations"
    fi
}

# Clear and optimize caches
optimize_caches() {
    log "INFO" "Optimizing caches..."
    
    cd "$PROJECT_DIR"
    
    # Clear all caches
    php artisan cache:clear
    php artisan config:clear
    php artisan route:clear
    php artisan view:clear
    php artisan event:clear
    
    # Optimize for production
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan event:cache
    
    # Clear OPcache
    php -r "if (function_exists('opcache_reset')) opcache_reset();"
    
    log "INFO" "Caches optimized"
}

# Update file permissions
update_permissions() {
    log "INFO" "Updating file permissions..."
    
    cd "$PROJECT_DIR"
    
    # Set ownership
    sudo chown -R "$WEB_USER:$WEB_GROUP" .
    
    # Set permissions
    sudo find . -type f -exec chmod 644 {} \;
    sudo find . -type d -exec chmod 755 {} \;
    
    # Set special permissions
    sudo chmod -R 775 storage bootstrap/cache
    sudo chmod 755 artisan
    
    log "INFO" "File permissions updated"
}

# Health check
health_check() {
    log "INFO" "Performing health check..."
    
    local max_attempts=10
    local attempt=1
    
    while [[ $attempt -le $max_attempts ]]; do
        log "DEBUG" "Health check attempt $attempt/$max_attempts"
        
        if curl -f -s "$HEALTH_CHECK_URL" > /dev/null; then
            log "INFO" "Health check passed"
            return 0
        fi
        
        sleep 5
        ((attempt++))
    done
    
    log "ERROR" "Health check failed after $max_attempts attempts"
    return 1
}

# Send deployment notification
send_notification() {
    local status=$1
    local message=$2
    
    log "INFO" "Sending deployment notification..."
    
    # Send to monitoring system (implement based on your monitoring solution)
    # curl -X POST "https://your-monitoring-system.com/webhook" \
    #     -H "Content-Type: application/json" \
    #     -d "{\"status\": \"$status\", \"message\": \"$message\", \"timestamp\": \"$(date -Iseconds)\"}"
    
    # Send email notification (optional)
    # echo "$message" | mail -s "SMS Deployment $status" admin@your-domain.com
    
    log "INFO" "Notification sent: $status - $message"
}

# Rollback deployment
rollback_deployment() {
    log "WARN" "Rolling back deployment..."
    
    enable_maintenance
    
    # Get latest backup
    local latest_backup=$(cat "${BACKUP_DIR}/latest_backup" 2>/dev/null || echo "")
    
    if [[ -z "$latest_backup" ]]; then
        log "ERROR" "No backup found for rollback"
        return 1
    fi
    
    local backup_path="${BACKUP_DIR}/${latest_backup}.tar.gz"
    
    if [[ ! -f "$backup_path" ]]; then
        log "ERROR" "Backup file not found: $backup_path"
        return 1
    fi
    
    # Extract backup
    local parent_dir=$(dirname "$PROJECT_DIR")
    tar -xzf "$backup_path" -C "$parent_dir"
    
    # Update permissions
    update_permissions
    
    # Clear caches
    optimize_caches
    
    disable_maintenance
    
    log "INFO" "Rollback completed successfully"
}

# Main deployment function
deploy() {
    local start_time=$(date +%s)
    
    log "INFO" "Starting deployment process..."
    
    # Check prerequisites
    check_prerequisites
    
    # Create backups
    backup_deployment
    backup_database
    
    # Enable maintenance mode
    enable_maintenance
    
    # Update code and dependencies
    update_code
    update_dependencies
    
    # Run migrations
    run_migrations
    
    # Optimize caches
    optimize_caches
    
    # Update permissions
    update_permissions
    
    # Disable maintenance mode
    disable_maintenance
    
    # Health check
    if ! health_check; then
        log "ERROR" "Health check failed, rolling back..."
        rollback_deployment
        send_notification "FAILED" "Deployment failed health check and was rolled back"
        exit 1
    fi
    
    local end_time=$(date +%s)
    local duration=$((end_time - start_time))
    
    log "INFO" "Deployment completed successfully in ${duration}s"
    send_notification "SUCCESS" "Deployment completed successfully in ${duration}s"
}

# Script usage
usage() {
    echo "Usage: $0 [deploy|rollback|health-check|backup]"
    echo ""
    echo "Commands:"
    echo "  deploy      - Full deployment process"
    echo "  rollback    - Rollback to previous version"
    echo "  health-check - Check application health"
    echo "  backup      - Create backup only"
    echo ""
    echo "Options:"
    echo "  -h, --help  - Show this help message"
}

# Main script logic
main() {
    case "${1:-deploy}" in
        "deploy")
            deploy
            ;;
        "rollback")
            rollback_deployment
            ;;
        "health-check")
            health_check
            ;;
        "backup")
            backup_deployment
            backup_database
            ;;
        "-h"|"--help")
            usage
            ;;
        *)
            echo "Unknown command: $1"
            usage
            exit 1
            ;;
    esac
}

# Run main function
check_root
main "$@" 
#!/bin/bash

# SMS Testing Framework Runner
# This script runs the complete test suite for the School Management System

set -e

echo "🚀 Starting SMS Testing Framework..."

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if .env.testing exists
if [ ! -f .env.testing ]; then
    print_error ".env.testing file not found!"
    exit 1
fi

# Setup testing environment
print_status "Setting up testing environment..."
cp .env.testing .env
php artisan key:generate --force

# Clear and setup database
print_status "Setting up test database..."
php artisan migrate:fresh --force --seed

# Run Unit Tests
print_status "Running Unit Tests..."
./vendor/bin/phpunit --testsuite=Unit --coverage-html=reports/coverage/unit
if [ $? -eq 0 ]; then
    print_success "Unit Tests Passed ✅"
else
    print_error "Unit Tests Failed ❌"
    exit 1
fi

# Run Feature Tests
print_status "Running Feature Tests..."
./vendor/bin/phpunit --testsuite=Feature --coverage-html=reports/coverage/feature
if [ $? -eq 0 ]; then
    print_success "Feature Tests Passed ✅"
else
    print_error "Feature Tests Failed ❌"
    exit 1
fi

# Run API Tests
print_status "Running API Tests..."
./vendor/bin/phpunit --testsuite=API --coverage-html=reports/coverage/api
if [ $? -eq 0 ]; then
    print_success "API Tests Passed ✅"
else
    print_error "API Tests Failed ❌"
    exit 1
fi

# Run Security Tests
print_status "Running Security Tests..."
./vendor/bin/phpunit --testsuite=Security
if [ $? -eq 0 ]; then
    print_success "Security Tests Passed ✅"
else
    print_error "Security Tests Failed ❌"
    exit 1
fi

# Run Performance Tests
print_status "Running Performance Tests..."
./vendor/bin/phpunit --testsuite=Performance
if [ $? -eq 0 ]; then
    print_success "Performance Tests Passed ✅"
else
    print_warning "Performance Tests Failed ⚠️ (Non-blocking)"
fi

# Run Integration Tests
print_status "Running Integration Tests..."
./vendor/bin/phpunit --testsuite=Integration
if [ $? -eq 0 ]; then
    print_success "Integration Tests Passed ✅"
else
    print_error "Integration Tests Failed ❌"
    exit 1
fi

# Run Browser Tests (if available)
if [ -d "tests/Browser" ]; then
    print_status "Running Browser Tests..."
    php artisan dusk
    if [ $? -eq 0 ]; then
        print_success "Browser Tests Passed ✅"
    else
        print_warning "Browser Tests Failed ⚠️ (Non-blocking)"
    fi
fi

# Generate Coverage Report
print_status "Generating Coverage Report..."
./vendor/bin/phpunit --coverage-html=reports/coverage/all --coverage-clover=reports/coverage.xml

# Run Static Analysis
if command -v phpstan &> /dev/null; then
    print_status "Running Static Analysis..."
    ./vendor/bin/phpstan analyse app --level=5
    if [ $? -eq 0 ]; then
        print_success "Static Analysis Passed ✅"
    else
        print_warning "Static Analysis Issues Found ⚠️"
    fi
fi

# Run Code Style Check
if command -v php-cs-fixer &> /dev/null; then
    print_status "Checking Code Style..."
    ./vendor/bin/php-cs-fixer fix --dry-run --diff
    if [ $? -eq 0 ]; then
        print_success "Code Style Check Passed ✅"
    else
        print_warning "Code Style Issues Found ⚠️"
    fi
fi

# Security Scan (if available)
if command -v security-checker &> /dev/null; then
    print_status "Running Security Scan..."
    security-checker security:check composer.lock
    if [ $? -eq 0 ]; then
        print_success "Security Scan Passed ✅"
    else
        print_error "Security Vulnerabilities Found ❌"
        exit 1
    fi
fi

# Generate Test Report
print_status "Generating Test Report..."
cat > reports/test-summary.md << EOF
# SMS Test Suite Results

## Test Summary
- **Unit Tests**: ✅ Passed
- **Feature Tests**: ✅ Passed  
- **API Tests**: ✅ Passed
- **Security Tests**: ✅ Passed
- **Performance Tests**: ⚠️ Check logs
- **Integration Tests**: ✅ Passed

## Coverage
See \`reports/coverage/all/index.html\` for detailed coverage report.

## Generated on
$(date)

## Environment
- PHP Version: $(php -v | head -n1)
- Laravel Version: $(php artisan --version)
- Database: MySQL
EOF

print_success "🎉 All tests completed successfully!"
print_status "📊 Coverage report available at: reports/coverage/all/index.html"
print_status "📋 Test summary available at: reports/test-summary.md"

echo ""
echo "🏆 SMS Testing Framework Complete!"
echo "✨ Your application is ready for deployment!" 
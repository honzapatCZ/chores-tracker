#!/bin/bash

# Test build script for Chores Tracker
set -e

echo "=== Testing Chores Tracker Build Process ==="

# Check if we're in the right directory
if [ ! -f "composer.json" ]; then
    echo "Error: composer.json not found. Run this script from project root."
    exit 1
fi

echo "1. Checking PHP version..."
php -v

echo "2. Validating composer.json..."
composer validate --strict

echo "3. Installing dependencies..."
composer install --prefer-dist --no-progress --no-suggest

echo "4. Checking PHP syntax..."
find app -name "*.php" -print0 | xargs -0 -n1 php -l

echo "5. Running code style check..."
vendor/bin/phpcs --standard=PSR12 app/ || echo "Code style issues found (non-fatal)"

echo "6. Running static analysis..."
vendor/bin/phpstan analyse app --level=5 || echo "Static analysis issues found (non-fatal)"

echo "7. Running unit tests..."
vendor/bin/phpunit --configuration phpunit.xml.dist

echo "8. Testing Docker build..."
docker compose build

echo "9. Starting services..."
docker compose up -d

echo "10. Waiting for services to be ready..."
sleep 10

echo "11. Checking web service..."
curl -f http://localhost:8082 || (echo "Web service check failed"; docker compose logs web; exit 1)

echo "12. Checking database connection..."
docker compose exec -T db mysql -u root -proot_password -e "SELECT 1" chores_tracker || (echo "Database check failed"; docker compose logs db; exit 1)

echo "13. Stopping services..."
docker compose down

echo "=== Build test completed successfully! ==="
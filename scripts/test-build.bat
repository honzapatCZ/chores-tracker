@echo off
echo === Testing Chores Tracker Build Process ===

REM Check if we're in the right directory
if not exist "composer.json" (
    echo Error: composer.json not found. Run this script from project root.
    exit /b 1
)

echo 1. Checking PHP version...
php -v
if %errorlevel% neq 0 (
    echo Error: PHP not found or not working
    exit /b 1
)

echo 2. Validating composer.json...
composer validate --strict
if %errorlevel% neq 0 (
    echo Error: composer.json validation failed
    exit /b 1
)

echo 3. Installing dependencies...
composer install --prefer-dist --no-progress --no-suggest
if %errorlevel% neq 0 (
    echo Error: Dependency installation failed
    exit /b 1
)

echo 4. Checking PHP syntax...
for /r app %%f in (*.php) do (
    php -l "%%f" >nul
    if %errorlevel% neq 0 (
        echo Syntax error in: %%f
        exit /b 1
    )
)

echo 5. Running code style check...
call vendor\bin\phpcs --standard=PSR12 app\
if %errorlevel% neq 0 (
    echo Warning: Code style issues found (non-fatal)
)

echo 6. Running static analysis...
call vendor\bin\phpstan analyse app --level=5
if %errorlevel% neq 0 (
    echo Warning: Static analysis issues found (non-fatal)
)

echo 7. Running unit tests...
call vendor\bin\phpunit --configuration phpunit.xml.dist
if %errorlevel% neq 0 (
    echo Error: Unit tests failed
    exit /b 1
)

echo 8. Testing Docker build...
docker compose build
if %errorlevel% neq 0 (
    echo Error: Docker build failed
    exit /b 1
)

echo 9. Starting services...
docker compose up -d
if %errorlevel% neq 0 (
    echo Error: Failed to start Docker services
    exit /b 1
)

echo 10. Waiting for services to be ready...
timeout /t 10 /nobreak >nul

echo 11. Checking web service...
curl -f http://localhost:8082
if %errorlevel% neq 0 (
    echo Error: Web service check failed
    docker compose logs web
    docker compose down
    exit /b 1
)

echo 12. Checking database connection...
docker compose exec -T db mysql -u root -proot_password -e "SELECT 1" chores_tracker
if %errorlevel% neq 0 (
    echo Error: Database check failed
    docker compose logs db
    docker compose down
    exit /b 1
)

echo 13. Stopping services...
docker compose down

echo === Build test completed successfully! ===
pause
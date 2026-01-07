# Chores Tracker

A simple PHP application for tracking household chores and assigning them to family members or roommates.

## Features

- **Role-based Access Control**: Admins, Managers, and Users.
- **Chore Management**: Create, and complete chores.
- **Points System**: Earn points for completed chores.
- **Leaderboard**: Leaderboard of users with most points.
- **Dashboard**: Overview of activities and stats.

## Requirements

- PHP 8.1+
- MySQL 8.0+
- Web Server (Apache/Nginx)
- Composer
- Docker (optional)

## Installation

1.  Clone the repository.
2.  Install dependencies:
    ```bash
    composer install
    ```
3.  Configure environment:
    ```bash
    cp .env.example .env
    ```
    Update `.env` with your database credentials.
4.  Import database schema:
    - Run the scripts in `sql/database.sql`.
5.  Start the server (using built-in PHP server for example):
    ```bash
    cd public
    php -S localhost:8080
    ```

## Quick start with Docker (for development)

1.  Build and run containers:
    ```bash
    docker-compose up -d --build
    ```
2.  Access the application at `http://localhost:8080`.

### Use in production

Create and modify `docker-compose.local.yml` file to use your production environment variables. You will need to change DB, path, etc.

## Directory Structure

- `app/`: Core application PHP logic (Controllers, Models, Views).
- `config/`: Configuration files.
- `public/`: Web entry point and assets.
- `sql/`: Database schemas.
- `vendor/`: Composer dependencies.

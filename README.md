# Chores Tracker

A simple PHP application for tracking household chores and assigning them to family members or roommates.

## Features

- **Role-based Access Control**: Admins, Managers, and Users.
- **Chore Management**: Create, assign, and verify chores.
- **Points System**: Earn points for completed chores, leaderboard.
- **Notifications**: Real-time updates on assignments and status changes.
- **Dashboard**: Overview of activities and stats.

## Requirements

- PHP 8.1+
- MySQL 8.0+
- Web Server (Apache/Nginx)
- Composer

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
5.  Start the server (using built-in PHP server for development):
    ```bash
    cd public
    php -S localhost:8080
    ```

## Docker

1.  Build and run containers:
    ```bash
    docker-compose up -d --build
    ```
2.  Access the application at `http://localhost:8080`.

## Directory Structure

- `app/`: Core application logic (Controllers, Models, Views).
- `config/`: Configuration files.
- `public/`: Web entry point and assets.
- `sql/`: Database schemas.
- `vendor/`: Composer dependencies.

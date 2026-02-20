# API Repository (Laravel)

Backend API for authentication, geolocation lookup, and search history.

## Repository Links

- API Repo: https://github.com/Argusxiii13/ApiRepository.git
- Web Repo: https://github.com/Argusxiii13/WebRepository.git

## Tech Stack

- PHP 8.2+
- Laravel 12
- MySQL (XAMPP compatible)

## Setup

### 1) Prerequisites

Use XAMPP first. This project was built and tested with XAMPP.

Open XAMPP Control Panel and start:

- Apache
- MySQL

Install and verify:

- PHP 8.2+ (XAMPP PHP recommended)
- Composer 2+
- MySQL (XAMPP MySQL)

### 2) Install Dependencies

From this folder (`ApiRepository`):

```bash
composer install
```

### 3) Configure Environment

If `.env` does not exist:

```bash
copy .env.example .env
```

Generate app key:

```bash
php artisan key:generate
```

Set database values in `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=apirepository
DB_USERNAME=root
DB_PASSWORD=
```

### 4) Create Database

Create the database in phpMyAdmin (XAMPP):

```text
http://localhost/phpmyadmin/
```

In phpMyAdmin:

1. Click **New**
2. Enter database name: `apirepository`
3. Click **Create**

Database name to use:

```text
apirepository
```

### 5) Run Migrations + Seeder

```bash
php artisan migrate --seed
```

This creates all tables and seeds the login user.

### 6) Start API Server

```bash
php artisan serve
```

API base URL:

```text
http://localhost:8000/api
```

## Integration Requirement

- Run the web app from `WebRepository` on `http://localhost:3000`.
- Configure web API base URL to `http://localhost:8000/api` if needed.

## Seeded Login Credentials

- Email: `exam.user@example.com`
- Password: `Password123!`

## Important Notes

- This repository provides API endpoints only.

## Common Troubleshooting

- If database errors occur, confirm MySQL is running in XAMPP and `.env` values are correct.
- If API requests fail, ensure `php artisan serve` is running on port `8000`.


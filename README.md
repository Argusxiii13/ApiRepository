# API Repository (Laravel)

Backend API for authentication, geolocation lookup, and search history.

## Repository Links

- API Repo: https://github.com/Argusxiii13/ApiRepository.git
- Web Repo: https://github.com/Argusxiii13/WebRepository.git

## Tech Stack

- PHP 8.2+
- Laravel 12
- MySQL (XAMPP compatible)

## Fresh Machine Setup (No Guesswork)

### 1) Prerequisites

Use **XAMPP first (default setup path)** since this project was built and tested with XAMPP.

Open XAMPP Control Panel and start:

- Apache
- MySQL

Install and verify:

- PHP 8.2+ (from XAMPP PHP is recommended)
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

## Seeded Login Credentials

- Email: `exam.user@example.com`
- Password: `Password123!`

## Main Endpoints

- `POST /api/login`
- `POST /api/logout`
- `GET /api/me`
- `GET /api/geo` (current client IP)
- `GET /api/geo?ip={address}`
- `GET /api/history`
- `DELETE /api/history` (body: `{ "ids": [1,2] }`)

## Login Response Codes

`POST /api/login` returns:

- `200` for valid credentials
- `401` for wrong credentials
- `422` for validation errors (missing/invalid fields)
- `400` (or `422`) for malformed JSON payloads, never generic `500`

## Important Note

`/api/login` is an API endpoint (POST), not a browser page route.


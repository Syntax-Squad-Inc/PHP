# PHP Registration & Login System

A simple, secure user registration and login system built with PHP, MySQL, and Nginx, running on WSL (Windows Subsystem for Linux).

## Features

- User registration with validation (required fields, email format, password match, minimum length)
- Secure password storage using PHP's `password_hash()` / `password_verify()`
- SQL injection protection via prepared statements (`mysqli`)
- Session-based authentication
- Protected dashboard page (redirects to login if not authenticated)
- Logout functionality

## Tech Stack

- **OS**: WSL (Ubuntu)
- **Web server**: Nginx
- **App server**: PHP-FPM (PHP 8.3)
- **Database**: MySQL
- **Language**: PHP

## Project Structure

Project files live in `~/PHP` and are symlinked into Nginx's web root (`/var/www/html`):

```
~/PHP/
├── db.example.php  # Template DB config (committed)
├── db.php          # Real DB config with credentials (gitignored)
├── register.php    # Registration form + handling
├── login.php       # Login form + handling
├── dashboard.php   # Protected page (requires login)
├── logout.php      # Destroys session and logs out
└── .gitignore
```

## Setup Instructions

### 1. Install dependencies

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install nginx mysql-server php-fpm php-mysql php-cli php-curl php-gd php-mbstring php-xml php-zip php-bcmath -y
```

### 2. Start services

```bash
sudo service nginx start
sudo service mysql start
sudo service php8.3-fpm start   # adjust version number to match your install
sudo service php8.3-fpm start
```

### 3. Create the database

```bash
sudo mysql -u root -p
```

```sql
CREATE DATABASE app_db;
USE app_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE USER 'app_user'@'localhost' IDENTIFIED BY 'choose_a_strong_password';
GRANT ALL PRIVILEGES ON app_db.* TO 'app_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 4. Configure database credentials

This repo ships a `db.example.php` template instead of a real `db.php` (which is gitignored to avoid committing credentials).

```bash
cp db.example.php db.php
```

Edit `db.php` and update the `$host`, `$db`, `$user`, and `$pass` variables to match the database user you created above.

### 5. Link project into the web root

Nginx serves from `/var/www/html`. Rather than working directly in that directory, this project lives in `~/PHP` and is symlinked in:

```bash
sudo rm -rf /var/www/html
sudo ln -s ~/PHP /var/www/html
sudo chmod -R 755 ~/PHP
```

This lets you edit files normally (no `sudo` needed) while Nginx still serves them correctly.

### 6. Configure Nginx

Ensure `/etc/nginx/sites-available/default` routes `.php` requests to PHP-FPM via the correct socket (e.g. `/var/run/php/php8.3-fpm.sock`). Reload after any config changes:

```bash
sudo service nginx reload
```

## Usage

1. Open a browser and go to `http://localhost/register.php`
2. Create an account
3. You'll be redirected to `http://localhost/login.php` to sign in
4. On successful login, you'll land on `http://localhost/dashboard.php`
5. Click "Logout" to end your session

## Notes

- Files in `/var/www/html/` are served automatically by Nginx — no build step or manual "run" command needed. Just save your edits and refresh the browser.
- Keep project files inside the WSL filesystem (not under `/mnt/c/...`) for better performance.
- This is a learning/starter project. Before using in production, consider adding:
  - CSRF tokens on forms
  - Rate limiting on login attempts
  - Email verification on signup
  - HTTPS (TLS) termination
  - Environment-based config instead of hardcoded credentials in `db.php`



-- ============================================================
-- MyBlog — Full Database Schema
-- Run this in MySQL: sudo mysql -u root -p
-- ============================================================

CREATE DATABASE IF NOT EXISTS app_db;
USE app_db;

-- ============================================================
-- USERS
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    username        VARCHAR(50)  NOT NULL UNIQUE,
    email           VARCHAR(100) NOT NULL UNIQUE,
    password        VARCHAR(255) NOT NULL,
    full_name       VARCHAR(100) DEFAULT NULL,
    bio             TEXT         DEFAULT NULL,
    avatar          VARCHAR(255) DEFAULT NULL,
    phone           VARCHAR(20)  DEFAULT NULL,
    website         VARCHAR(255) DEFAULT NULL,
    location        VARCHAR(100) DEFAULT NULL,
    date_of_birth   DATE         DEFAULT NULL,
    gender          ENUM('male','female','other','prefer_not_to_say') DEFAULT NULL,
    twitter         VARCHAR(100) DEFAULT NULL,
    instagram       VARCHAR(100) DEFAULT NULL,
    linkedin        VARCHAR(100) DEFAULT NULL,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- CATEGORIES
-- ============================================================
CREATE TABLE IF NOT EXISTS categories (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE,
    slug        VARCHAR(100) NOT NULL UNIQUE,
    description TEXT         DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- POSTS
-- ============================================================
CREATE TABLE IF NOT EXISTS posts (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT          NOT NULL,
    category_id INT          DEFAULT NULL,
    title       VARCHAR(255) NOT NULL,
    slug        VARCHAR(255) NOT NULL UNIQUE,
    content     TEXT         NOT NULL,
    status      ENUM('draft','published') DEFAULT 'draft',
    views       INT          DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)     REFERENCES users(id)      ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ============================================================
-- TAGS
-- ============================================================
CREATE TABLE IF NOT EXISTS tags (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL UNIQUE,
    slug       VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- POST TAGS (pivot)
-- ============================================================
CREATE TABLE IF NOT EXISTS post_tags (
    post_id INT NOT NULL,
    tag_id  INT NOT NULL,
    PRIMARY KEY (post_id, tag_id),
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id)  REFERENCES tags(id)  ON DELETE CASCADE
);

-- ============================================================
-- COMMENTS
-- ============================================================
CREATE TABLE IF NOT EXISTS comments (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    post_id    INT  NOT NULL,
    user_id    INT  NOT NULL,
    content    TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id)   ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id)   ON DELETE CASCADE
);

-- ============================================================
-- SEED — starter categories
-- ============================================================
INSERT IGNORE INTO categories (name, slug) VALUES
    ('Technology', 'technology'),
    ('Lifestyle',  'lifestyle'),
    ('Travel',     'travel'),
    ('Food',       'food'),
    ('Health',     'health'),
    ('Business',   'business');

-- ============================================================
-- SUMMARY
-- users        — accounts, profiles, social links
-- categories   — one category per post
-- posts        — blog posts with status, views, slug
-- tags         — reusable labels
-- post_tags    — many-to-many posts <-> tags
-- comments     — comments on published posts
-- ============================================================





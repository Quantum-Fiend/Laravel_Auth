# Task Manager Application

A robust, secure, and modern Task Management System built with **Laravel**.

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=flat&logo=php)
![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=flat&logo=laravel)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=flat&logo=bootstrap)
![License](https://img.shields.io/badge/license-MIT-green)

## ✨ Features

- **Futuristic UI**: Fully animated, glassmorphism-based design with neon accents and deep space aesthetics.
- **SCSS Powered**: Custom animations (`fadeIn`, `slideUp`, `glow`) and modular styles using SASS.
- **Role-Based Access Control (RBAC)**: Distinct panels for Admins and Employees.
- **Secure Authentication**: Powered by Laravel's robust auth system with hashed passwords.
- **Task Management**: Create, assign, update, and track tasks with status indicators.
- **Security**:
    - CSRF Protection
    - SQL Injection Prevention (ORM)
    - XSS Protection Headers
    - Secure Session Management

## 🚀 Getting Started

### Prerequisites
- PHP 8.2+
- Composer
- SQLite (default) or MySQL

### Installation

1.  **Clone the repository** (if you haven't already):
    ```bash
    git clone https://github.com/yourusername/task-manager.git
    cd task-manager
    ```

2.  **Install Dependencies**:
    ```bash
    composer install
    ```

3.  **Environment Setup**:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Database Setup**:
    ```bash
    touch database/database.sqlite
    php artisan migrate --seed
    ```

5.  **Run Server**:
    ```bash
    php artisan serve
    ```
    Visit [http://127.0.0.1:8000](http://127.0.0.1:8000).

## 🔑 Default Credentials

**Admin Account**:
- **Email**: `admin@admin.com`
- **Password**: `123456`

## 🛡️ Security

This application uses a custom `SecurityHeadersMiddleware` to enforce:
- `X-Frame-Options: DENY`
- `X-XSS-Protection: 1; mode=block`
- `X-Content-Type-Options: nosniff`

## 🎨 Design

The application features a custom dark theme built on top of Bootstrap 5, utilizing CSS variables for consistent theming and `backdrop-filter` for glassmorphism effects.

## 📄 License

This project is licensed under the [MIT License](LICENSE).

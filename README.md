# translation-service-usa

Initial commit.

# Translation Service

A modern Laravel application for managing domains and subscription plans. This platform allows users to manage their domains, subscribe to different plans (Basic, Standard, Premium), and provides administrators with comprehensive tools to oversee all users and their activities.

## Features

- **User Authentication** - Secure registration and login system
- **Multi-tier Plans** - Three subscription tiers with different features and pricing
- **Domain Management** - Add, edit, and delete domains with automatic URL cleaning
- **Admin Dashboard** - Comprehensive user management interface
- **Modern UI** - Responsive Bootstrap 5 design
- **Smart Pagination** - Efficient simple pagination for large datasets

## Requirements

Ensure your system meets the following requirements:

- **PHP** >= 8.2
- **Composer** (latest version)
- **Node.js** >= 18.x and npm
- **MySQL** >= 8.0 or **SQLite**
- **Git** (optional)

## Installation

### 1. Install Dependencies

```bash
composer install
npm install
```

### 2. Environment Setup

Copy the environment file and generate application key:

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Configuration

Update your `.env` file with database credentials:

**For MySQL:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

**For SQLite:**
```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

If using SQLite, create the database file:
```bash
touch database/database.sqlite
```

### 4. Run Migrations & Seeders

```bash
php artisan migrate:fresh --seed
```

This creates:
- ✅ 3 subscription plans (Basic $10, Standard $25, Premium $50)
- ✅ 26 users (1 admin + 25 regular users)
- ✅ 625 domains (25 domains per user)

### 5. Build Frontend Assets

```bash
npm run build
```

For development with hot reload:
```bash
npm run dev
```

### 6. Start the Application

```bash
php artisan serve
```

Visit: **http://localhost:8000**

## Default Login Credentials

### Admin Access
- **Email:** admin@admin.com
- **Password:** password

### Test User Access
- **Email:** user@test.com
- **Password:** password

### Regular User Access
- **Password:** password (all seeded users)

## Available Routes

| Route | Description |
|-------|-------------|
| `/` | Redirects to login |
| `/register` | User registration |
| `/login` | User login |
| `/dashboard` | User dashboard with domain management |
| `/domains` | Domain CRUD operations |
| `/plans` | View and select subscription plans |
| `/users` | Admin-only user management |

## Key Functionality

### Domain Management
- Automatically cleans URLs (removes `https://`, `www.`, and paths)
- Example: `https://www.google.com/test` becomes `google.com`
- Unique domain validation

### Plans System
- Visual plan comparison
- One-click plan activation
- Highlights current user plan

### Admin Dashboard
- Paginated user list
- View user plans and domain counts
- Track registration dates

## Troubleshooting

### Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### Reset Database
```bash
php artisan migrate:fresh --seed
```

## Project Structure

- **Models:** User, Domain, Plan
- **Controllers:** DomainController, PlanUserController, Admin\UserController
- **Actions:** Business logic layer (ListPlansAction, ActivatePlanAction, etc.)
- **Views:** Blade templates with Bootstrap 5

---

**Built with Laravel 12 & Bootstrap 5**

# Expense Tracker (Laravel)

A simple CRUD-based Expense Tracker built with Laravel to understand core backend concepts: routing, controllers, models, migrations, Blade templates, and MySQL integration.

---

## Tech Stack

- Laravel (PHP Framework)
- MySQL (XAMPP)
- Blade (Templating Engine)
- Composer (Dependency Manager)

---

## Features

- Add expenses (title, amount, category)
- View all expenses
- Store data in MySQL database
- Simple UI using Blade + Tailwind CDN
- Full MVC flow implementation

---

## Project Structure (Core Files Used)

app/
- Http/Controllers/ExpenseController.php
- Models/Expense.php

database/
- migrations/create_expenses_table.php

resources/
- views/dashboard.blade.php

routes/
- web.php

---

## Setup Instructions

### 1. Install Project

composer create-project laravel/laravel expense-tracker
cd expense-tracker

---

### 2. Configure Environment

Edit `.env` file:

DB_CONNECTION=mysql  
DB_HOST=127.0.0.1  
DB_PORT=3307  
DB_DATABASE=expense_tracker  
DB_USERNAME=root  
DB_PASSWORD=

---

### 3. Create Database

Open phpMyAdmin and create:

expense_tracker

---

### 4. Run Migrations

php artisan migrate

---

### 5. Start Server

php artisan serve

Open:
http://127.0.0.1:8000/expenses

---

## Core Flow

Route → Controller → Model → Database → Controller → View

---

## API Routes

GET    /expenses   → Get all expenses  
POST   /expenses   → Create new expense

---

## Key Concepts Learned

- MVC architecture
- Routing system
- Eloquent ORM
- Migrations
- Blade templating
- Request handling
- .env configuration

---

## Future Improvements

- Update & Delete expenses
- Authentication (Login/Register)
- Category management
- Dashboard analytics
- REST API version

---

## Author

Built for learning Laravel backend fundamentals and MVC workflow.
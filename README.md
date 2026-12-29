# OMS

A small customer management app built with Laravel 13. It provides full CRUD for customers, including a status (`active` / `inactive`), form validation, flash messages, and tests.

## Tech Stack

- PHP 8.5
- Laravel 13
- Blade + Tailwind CSS 4 + Vite 8
- SQLite (default local database)
- Pest / PHPUnit tests
- GitHub Actions CI

## Requirements

- PHP 8.3+ with `pdo_sqlite`
- Composer
- Node.js 22+ and npm

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install
npm run build
```

Or use the Composer setup script, which handles environment, migrations, and frontend build:

```bash
composer run setup
```

## Running Locally

```bash
composer run dev
```

This starts the Laravel server, queue listener, Vite dev server, and logs.

## Features

- List all customers
- Create a customer with validated name, email, and status
- Edit an existing customer
- Delete a customer
- Flash messages for success and error feedback

## Routes

| Method | URI | Description |
| --- | --- | --- |
| GET | `/customer` | List customers |
| GET | `/customer/create` | Show create form |
| POST | `/customer/create` | Store customer |
| GET | `/customer/edit/{id}` | Show edit form |
| PUT | `/customer/edit/{id}` | Update customer |
| DELETE | `/customer/delete/{id}` | Delete customer |

Requests for a missing customer on update/delete redirect back to the customer list with an error message.

## Testing

```bash
php artisan test
```

Tests cover the customer CRUD endpoints (validation, update, delete, missing records) and customer model behavior.

CI runs the full test suite on every push to `main` via `.github/workflows/tests.yml`.

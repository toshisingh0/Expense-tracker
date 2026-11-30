# Laravel + Inertia + Vue CRUD Practice

A practice project built with Laravel, Inertia.js and Vue 3 to learn full-stack CRUD
with authentication. It contains multiple modules built one after another.

## Features

- Authentication (register, login, logout) using Laravel Breeze
- CRUD modules: Tasks, Posts, Expenses, Leads
- Expenses: filter by category and month, total amount
- Leads: validation, edit and delete
- Each user can see and change only their own data
- Server-side validation with error messages shown on the form

## Tech Stack

- Laravel [version]
- Inertia.js + Vue 3
- Laravel Breeze
- Tailwind CSS
- MySQL

## Setup

1. Clone the repo
   ```bash
   git clone https://github.com/toshisingh0/[repo-name].git
   ```

2. Install dependencies
   ```bash
   composer install
   npm install
   ```

3. Environment file
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Create a MySQL database, then update these values in `.env`
   ```
   DB_CONNECTION=mysql
   DB_DATABASE=expense
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Run migrations
   ```bash
   php artisan migrate
   ```

6. Start the app (two terminals)
   ```bash
   php artisan serve
   npm run dev
   ```

Open http://localhost:8000 and register a new user.


## What I learned

- Inertia flow: controller -> `Inertia::render` -> Vue props
- `useForm` for form submit, validation errors and processing state
- Authorization check (`abort_unless`) so users cannot edit other users' records
- Query filters, search and pagination in Laravel
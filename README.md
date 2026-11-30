# Laravel + Inertia.js + Vue 3 CRUD Practice

Laravel (Breeze, Inertia, Vue 3) par bane chhote CRUD modules. Har user sirf apna data dekh aur badal sakta hai.

## Modules
- **Leads**
- **Tasks**
- **Employees**
- **Posts**

Har module mein Create, Read, Update aur Delete hai.

## Features
- Register, Login, Logout (Laravel Breeze)
- Server-side validation, errors form ke andar dikhte hain
- Ownership check: dusre user ka record edit/delete nahi ho sakta (`abort_unless`)
- Delete se pehle confirmation
- Inertia `useForm` se bina page reload ke form submit

## Tech Stack
- Laravel
- Inertia.js
- Vue 3 (Composition API, `<script setup>`)
- Laravel Breeze
- Tailwind CSS
- MySQL

## Setup

```bash
git clone https://github.com/toshisingh0/<repo-name>.git
cd <repo-name>

composer install
npm install

cp .env.example .env
php artisan key:generate
```

`.env` mein database ki details bharo:

```
DB_CONNECTION=mysql
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=
```

Phir:

```bash
php artisan migrate
composer run dev
```

App `http://localhost:8000` par chalega. (`composer run dev` na
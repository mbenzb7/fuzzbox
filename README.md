# 🧸 Fuzz box

Inventory and catalog system for **Fuzz box**, a second-hand figure and collectible shop on Shopee.
Built to learn Laravel + Vue.js step by step, using real product data from the shop.

## ✨ Features

- **Product catalog** with real-time search, in-stock filter, sorting and pagination (server-side)
- **Product variations** (one product → many options), imported from a Shopee export file
- **Admin CRUD** for products with validation and Thai error messages
- **Authentication** — only the shop owner can add, edit or delete products
- **Shopping cart** that persists across pages and browser refresh (Pinia + localStorage)
- **Shopee import command** — `php artisan shopee:import` reads the Shopee CSV export and creates or updates products and variations
- **Automated tests** with Pest (21 tests)

## 🛠️ Tech Stack

| Layer    | Technology                                   |
|----------|----------------------------------------------|
| Backend  | Laravel 13, PHP 8.5, SQLite                  |
| Frontend | Vue 3 (Composition API), Inertia.js, Pinia   |
| Styling  | Tailwind CSS                                 |
| Testing  | Pest                                         |
| Tooling  | Vite, Laravel Herd                           |

## 🚀 Getting Started

```bash
git clone https://github.com/mbenzb7/fuzzbox.git
cd fuzzbox

composer install
npm install

cp .env.example .env
php artisan key:generate
php artisan migrate

npm run dev
```

Then open the site with Laravel Herd, or run `php artisan serve`.

### Create an admin user

```bash
php artisan tinker
```

```php
App\Models\User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'your-password']);
```

### Import products from Shopee

Export the "sales info" file from Shopee Seller Center, save it as **CSV UTF-8**, then run:

```bash
php artisan shopee:import path/to/shopee.csv
```

The command can be run again at any time — it updates existing products instead of duplicating them.

## 🧪 Running Tests

```bash
php artisan test
```

## 📚 What I Learned

- Laravel routing, controllers, Eloquent ORM, one-to-many relationships, migrations and Form Requests
- Authentication and route protection with middleware
- Writing custom Artisan commands to import real-world data
- Vue 3 components, props/emits and computed properties
- Building a single-page app with Inertia.js while keeping Laravel's routing and validation
- Global state management with Pinia
- Server-side search and pagination
- Feature testing with Pest and model factories
- Git workflow with branches
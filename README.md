# 🧸 Fuzz box

![tests](https://github.com/mbenzb7/fuzzbox/actions/workflows/tests.yml/badge.svg)

Inventory, order and catalog system for **Fuzz box**, a second-hand figure and collectible shop on Shopee.
Built to learn Laravel + Vue.js step by step, using real product data from the shop.

## ✨ Features

### Catalog & Inventory
- Product catalog with real-time search, in-stock filter, sorting and pagination (server-side)
- Product variations (one product → many options), imported from a Shopee export file
- Admin CRUD for products with validation and Thai error messages
- **Shopee import command** — `php artisan shopee:import` reads the Shopee CSV export and creates or updates products and variations

### Orders
- Shopping cart that persists across pages and browser refresh (Pinia + localStorage)
- Checkout that creates orders inside a database transaction, locks stock rows and **recalculates prices on the server** (never trusts prices from the browser)
- Order snapshots — product name and price are saved at order time, so old orders stay correct after products change
- Order status workflow (pending → paid → shipped → completed / cancelled) with stock returned on cancel

### Admin
- **Roles & permissions** with Laravel Policies — owner and staff see and do different things
- **Sales dashboard** — revenue, order counts, best sellers and low-stock products, with eager loading to avoid N+1 queries
- **Notifications** — email and in-app bell when a new order arrives, low-stock alerts, sent in the background through a queue

### API
- REST API with API Resources (`/api/figures`, `/api/orders`)
- Token authentication with Laravel Sanctum
- A separate Vue SPA ([fuzzbox-shop]) built with Vue Router and axios consumes the API

### Quality
- **62 automated tests** with Pest (pages, auth, CRUD, API, orders, dashboard, notifications)
- **Continuous Integration** — GitHub Actions runs the full test suite on every push and pull request

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 13, PHP 8.5, SQLite |
| Frontend | Vue 3 (Composition API), Inertia.js, Pinia |
| API | REST, API Resources, Laravel Sanctum |
| Styling | Tailwind CSS |
| Background jobs | Laravel Queue (database driver), Notifications |
| Testing | Pest |
| CI | GitHub Actions |
| Tooling | Vite, Laravel Herd, Git |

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

Notifications are sent through the queue, so run a worker in another terminal:

```bash
php artisan queue:work
```

### Create an owner account

```bash
php artisan tinker
```

```php
$user = App\Models\User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'your-password']);
$user->forceFill(['role' => 'owner'])->save();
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

Tests run on an in-memory SQLite database, so your real data is never touched.

## 🔌 API

Get a token by logging in, then send it in the `Authorization: Bearer <token>` header.

| Method | Endpoint | Description | Auth |
|---|---|---|---|
| POST | `/api/login` | Log in and receive a token | – |
| POST | `/api/logout` | Revoke the current token | ✅ |
| GET | `/api/figures` | List products (search, pagination) | – |
| GET | `/api/figures/{id}` | Product detail with variations | – |
| POST | `/api/orders` | Place an order | ✅ |
| GET | `/api/orders` | List my orders | ✅ |

## 📚 What I Learned

- Laravel routing, controllers, Eloquent ORM, relationships, migrations and Form Requests
- Authentication, middleware, and authorization with Policies and Gates
- Database transactions, row locking and why the server must calculate prices
- Building a REST API with API Resources and Sanctum tokens
- Queues, background jobs, mail and database notifications
- Avoiding N+1 queries with eager loading
- Writing custom Artisan commands to import real-world data
- Vue 3 components, props/emits, computed properties, Pinia, Vue Router and axios
- Building a single-page app with Inertia.js while keeping Laravel's routing and validation
- Feature testing with Pest and model factories
- Git workflow, GitHub, and CI with GitHub Actions
- Case-sensitive file paths: code that works on Windows can break on Linux servers
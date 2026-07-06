# Mithi Melody — Café Management System

A premium café management platform built entirely with **Laravel** — simple Blade views for the customer website and admin panel. Beginner-friendly structure, no React required.

## Features

- **Customer Website** — Home, Menu, Cart, Reservations, Gallery, Events, Contact
- **Authentication** — Register, login, profile (session-based)
- **Admin Dashboard** — Products, orders, customers, content management
- **Orders** — Session cart, coupons, tax, reward points
- **Reservations** — Table booking (public form)
- **Rewards** — Points earn & redeem

## Tech Stack

| Layer | Technology |
|-------|------------|
| App | Laravel 12, Blade templates |
| CSS | Tailwind (compiled to `public/css/site.css`) |
| Database | SQLite / MySQL |

## Project Structure

```
mithimelody/
├── routes/web.php               ← All URLs (start here!)
├── config/site.php              ← Brand name, address, nav links
├── app/helpers.php              ← Price + cart functions
├── app/Http/Controllers/        ← One file per customer page
├── app/Http/Controllers/Admin/  ← Admin pages
├── resources/views/             ← Blade HTML templates
└── public/                      ← CSS, images, index.php
```

## Quick Start

```bash
composer install
cp .env.example .env   # if needed
php artisan key:generate
php artisan migrate --seed
npm install
npm run build          # compiles public/css/site.css
php artisan serve
```

**Website:** http://localhost:8000  
**Admin:** http://localhost:8000/admin/login

### XAMPP

Point your site to the `public` folder, e.g.  
`http://localhost/laravel/mithimelody/public`

## Demo Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@mithimelody.com | password |
| Customer | customer@mithimelody.com | password |

## Demo Coupons

- `WELCOME10` — 10% off orders over ₹15
- `MELT5` — ₹5 off orders over ₹25

## How It Works (Beginners)

1. User visits a URL (e.g. `/menu`)
2. `routes/web.php` sends request to a Controller
3. Controller loads data from database
4. Controller returns a Blade view (HTML page)
5. Forms use normal POST — page reloads (no AJAX, no React)

## Customization

- **Brand text** — `config/site.php`
- **Website styles** — `resources/css/site.css` then run `npm run build`
- **Admin styles** — `public/css/admin.css`
- **Seed data** — `database/seeders/DatabaseSeeder.php`

See `BEGINNER_GUIDE.md` for a full walkthrough.

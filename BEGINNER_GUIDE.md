# Beginner Guide — Mithi Melody

One Laravel app. No React. No API. Just routes → controllers → Blade views.

---

## Start

```bash
composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Open http://localhost:8000

---

## How every page works

```
URL  →  routes/web.php  →  Controller  →  Blade view  →  HTML
```

**Example — Menu page**

1. User visits `/menu`
2. `routes/web.php` line: `Route::get('/menu', [MenuController::class, 'index']);`
3. `MenuController` loads products from database
4. Returns `resources/views/menu.blade.php`

---

## Folder map (read in this order)

| # | File / folder | What it does |
|---|---------------|--------------|
| 1 | `routes/web.php` | Every URL on the site |
| 2 | `config/site.php` | Café name, phone, address, menu links |
| 3 | `app/helpers.php` | `format_inr()`, cart functions |
| 4 | `app/Http/Controllers/HomeController.php` | Homepage logic |
| 5 | `app/Http/Controllers/MenuController.php` | Menu page logic |
| 6 | `app/Http/Controllers/CartController.php` | Cart page logic |
| 7 | `resources/views/layouts/site.blade.php` | Navbar + footer wrapper |
| 8 | `resources/views/menu.blade.php` | Menu HTML |
| 9 | `app/Http/Controllers/Admin/` | Admin panel (same pattern) |

---

## Customer pages

| URL | Controller | View |
|-----|------------|------|
| `/` | `HomeController` | `home.blade.php` |
| `/menu` | `MenuController` | `menu.blade.php` |
| `/cart` | `CartController` | `cart.blade.php` |
| `/login` | `AuthController` | `auth/login.blade.php` |
| `/register` | `AuthController` | `auth/register.blade.php` |
| `/profile` | `AuthController` | `profile.blade.php` |
| `/profile/orders` | `AuthController` | `profile-orders.blade.php` |
| `/profile/rewards` | `AuthController` | `profile-rewards.blade.php` |
| `/reservations` | `ReservationController` | `reservations.blade.php` |

---

## Shopping cart (simple)

Cart is saved in the **session** (browser visit memory).

All cart code is in **`app/helpers.php`**:

- `cart_add($productId)` — add item
- `cart_items()` — list items
- `cart_count()` — number in navbar
- `cart_clear()` — empty after checkout

`CartController` calls these helpers. No extra classes to learn.

---

## Forms (no JavaScript)

Every action uses a normal HTML form:

```html
<form action="/cart/add" method="POST">
    @csrf
    <input type="hidden" name="product_id" value="1">
    <button type="submit">Add</button>
</form>
```

Page reloads after submit. Easy to debug.

---

## Admin panel

| URL | Purpose |
|-----|---------|
| `/admin/login` | Admin sign in |
| `/admin` | Dashboard |
| `/admin/products` | Manage menu |
| `/admin/orders` | View orders |

Admin views are in `resources/views/admin/`.

---

## Edit brand text

Open `config/site.php` — change name, address, phone, hours.

---

## Tips

1. Always start from `routes/web.php`
2. One controller file = one page (easy to find)
3. Ignore `app/Http/Controllers/Api/` — old code, not used
4. Admin CRUD all follows the same pattern: index → create → store → edit → update → delete

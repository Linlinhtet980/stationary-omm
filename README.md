# SchoolStash — Laravel, MVC, Pure CSS

Two modules, sharing one database:

1. **Customer storefront** — the 12 Figma screens you shared (guard: `customer`)
2. **Admin/Staff dashboard** — catalog, orders, customers, staff management (guard: `staff`)

No CSS framework (Bootstrap/Tailwind) and no JS framework — just Blade,
hand-written `app.css` / `admin.css`, and vanilla JS.

## 1. Setup

This package is meant to be dropped into a fresh Laravel 11 app, since the
core framework files (`vendor/`, `artisan`, `bootstrap/`, etc.) aren't
something that's hand-written.

```bash
# 1. Scaffold a blank Laravel app
composer create-project laravel/laravel schoolstash
cd schoolstash

# 2. Copy everything from this package into it, overwriting:
#    - app/Models, app/Http/Controllers, app/Http/Middleware, app/Services, app/Providers
#    - config/auth.php
#    - routes/web.php, routes/admin.php
#    - resources/views
#    - database/migrations, database/seeders
#    - public/css, public/js

# 3. Register the "role" middleware alias — see §2 below, this is required
#    for Staff Accounts (RBAC) to work, and isn't something a hand-written
#    file package can do for you (it lives in core Laravel bootstrap files).

# 4. Configure your .env (MySQL/SQLite), then:
php artisan migrate
php artisan db:seed
php artisan storage:link      # for product/banner/profile images + payment proofs
php artisan serve
```

- Storefront: `http://localhost:8000`
- Admin: `http://localhost:8000/admin/login`

**Seeded admin login** (from `DatabaseSeeder`): `admin@schoolstash.test` /
`password123`. Change this immediately in any real deployment.

> Every `.php` file in this package (controllers, models, migrations,
> config, routes, seeders, middleware) was checked with `php -l` — zero
> syntax errors. Every `route()` call across every view/controller was
> cross-checked against the actual route names (including `Route::resource()`
> auto-generated ones) — zero unresolved. Every `view()`/`@extends`/`@include`
> was cross-checked against the actual `.blade.php` files — zero missing.

## 2. ⚠️ Required manual step: the `role` middleware alias

Staff Accounts (the admin-only RBAC section) are gated by
`Route::middleware('role:admin')` in `routes/admin.php`, which uses
`app/Http/Middleware/EnsureStaffHasRole.php`. Laravel needs this **alias**
registered — and that registration lives in a core file this package can't
ship (since we're not running `composer create-project` ourselves here).

**Laravel 11+** — in `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => \App\Http\Middleware\EnsureStaffHasRole::class,
    ]);
})
```

**Laravel 10 and earlier** — in `app/Http/Kernel.php`:
```php
protected $middlewareAliases = [
    // ...existing aliases...
    'role' => \App\Http\Middleware\EnsureStaffHasRole::class,
];
```

Without this, hitting `/admin/staff` throws `InvalidArgumentException` (alias
not found) instead of a clean 403 for non-admins.

## 3. Folder structure

```
schoolstash/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── RegisterController.php       # Image 10
│   │   │   │   └── LoginController.php          # Image 11
│   │   │   ├── HomeController.php                # Image 1
│   │   │   ├── ProductController.php             # Images 2, 3
│   │   │   ├── CartController.php                # Images 4, 5
│   │   │   ├── CheckoutController.php             # Images 6, 7, 8
│   │   │   ├── OrderController.php                # Image 9
│   │   │   ├── ProfileController.php              # Image 12
│   │   │   └── Admin/
│   │   │       ├── Auth/StaffLoginController.php  # staff guard login/logout
│   │   │       ├── DashboardController.php        # stat cards + panels
│   │   │       ├── BannerController.php           # homepage banner CRUD
│   │   │       ├── CategoryController.php         # category CRUD
│   │   │       ├── TypeController.php             # type CRUD
│   │   │       ├── ProductController.php          # product CRUD + toggle-status
│   │   │       ├── OrderController.php             # fulfillment + payment status
│   │   │       ├── CustomerController.php          # customer records + toggle-status
│   │   │       └── StaffController.php             # staff accounts (admin-only RBAC)
│   │   └── Middleware/
│   │       └── EnsureStaffHasRole.php             # `role:admin` route gate
│   ├── Models/
│   │   ├── Role.php          # matches ERD `role`, shared by customer/staff
│   │   ├── Staff.php         # matches ERD `staff` — Authenticatable, guard "staff"
│   │   ├── Customer.php      # Authenticatable, guard "customer"
│   │   ├── Category.php      # now includes staff_id, matching the ERD fully
│   │   ├── Type.php
│   │   ├── Item.php          # the actual "product"
│   │   ├── Banner.php        # NEW — homepage banner slider (not in your ERD)
│   │   ├── Address.php       # customer's saved address book (NEW, see §4)
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   └── ShippingAddress.php
│   ├── Services/CartService.php      # session-based cart (no cart table)
│   └── Providers/AppServiceProvider.php
│
├── config/auth.php            # "customer" guard + "staff" guard, side by side
│
├── database/
│   ├── migrations/            # 11 migrations, see §4 below
│   └── seeders/DatabaseSeeder.php   # roles, 1 admin staff account, sample catalog
│
├── routes/
│   ├── web.php                 # storefront routes + `require admin.php` under /admin
│   └── admin.php                # all Admin module routes, guard: staff
│
├── resources/views/
│   ├── layouts/, partials/, home.blade.php, products/, checkout/,
│   │   orders/, auth/, profile/             ← customer storefront (unchanged)
│   ├── pagination/schoolstash.blade.php     # custom pagination (no Tailwind classes)
│   └── admin/
│       ├── layouts/app.blade.php            # sidebar + topbar shell
│       ├── partials/sidebar.blade.php, topbar.blade.php
│       ├── auth/login.blade.php
│       ├── dashboard/index.blade.php        # stat cards, recent orders, low stock
│       ├── banners/   (index, create, edit, _form)
│       ├── categories/ (index, create, edit, _form)
│       ├── types/     (index, create, edit, _form)
│       ├── products/  (index, create, edit, _form)
│       ├── orders/    (index, show — status + payment-status update forms)
│       ├── customers/ (index, show — toggle-status)
│       └── staff/     (index, create, edit, _form — admin-only)
│
└── public/
    ├── css/app.css     # storefront design tokens + every storefront component
    ├── css/admin.css   # admin shell, tables, stat cards, badges, forms (reuses app.css tokens)
    ├── js/app.js        # storefront JS — drawer, AJAX add-to-cart, qty steppers
    └── js/admin.js      # admin JS — sidebar toggle, delete confirm, image preview
```

## 4. Database (MVC "Model" layer)

| Table | Purpose | Notes vs. your ERD |
|---|---|---|
| `roles` | matches ERD `role` — shared by `customer` and `staff` | seeded with `customer`, `staff`, **and `admin`** (extra role for RBAC tiering) |
| `staff` | matches ERD `staff` | now fully wired: own auth guard, login, dashboard, CRUD permissions |
| `customers` | matches ERD `customer` | includes `role_id` FK, auto-assigned to "customer" on sign-up |
| `categories` | matches ERD `category` | includes `staff_id` FK → `staff` (nullable; set automatically to whichever staff member creates it) |
| `types` | matches ERD `type` | |
| `items` | matches ERD `item` | |
| `banners` | **new, not in your ERD** | homepage banner slider (Image 1's hero) needed *some* backing table once an Admin module existed to manage it — added pragmatically |
| `addresses` | **new, not in your ERD** | customer's saved address *book* (Image 12), independent of any single order |
| `orders` | matches ERD `order` | `payment_method` is kbzpay/ayapay/cbpay/cod, matching the Payment screen — reconcile with the SRS's Kpay/Wave Money wording when you get the chance |
| `order_items` | matches ERD `orderItem` | |
| `shipping_addresses` | matches ERD `shippingAddress` | snapshot of the address used for that specific order |

## 5. RBAC, in practice

- `Role` has three rows: `customer`, `staff`, `admin`.
- Every `Staff` row has a `role_id`. The sidebar conditionally shows
  **Staff Accounts** only if `auth('staff')->user()->role->name === 'admin'`.
- The actual route protection is server-side, not just a hidden sidebar
  link: `Route::middleware('role:admin')` wraps the whole `staff` resource
  in `routes/admin.php`. A `staff`-role account hitting `/admin/staff/create`
  directly gets a 403, regardless of what the sidebar shows them.
- Both `admin` and `staff` roles can manage the catalog, orders, and
  customers — only staff-account management itself is admin-gated.

## 6. MVC flow, in one sentence per piece

- **Routes** map a URL to a **Controller** method (two route files now:
  `web.php` for the storefront, `admin.php` for the dashboard).
- **Controllers** validate input, talk to **Models** (Eloquent), and hand
  data to a **View**. Admin controllers additionally enforce ownership/role
  checks (e.g. `StaffController::destroy` blocks deleting your own account).
- **Models** are thin — relationships and small helpers only.
- **Views** (Blade) are pure presentation. Admin forms use a shared
  `_form.blade.php` partial per resource, included by both `create` and
  `edit`, so the markup only exists once per resource.
- The shopping **cart** is still session-based (`CartService`), unchanged
  from the customer module.

## 7. What's deliberately out of scope here

- Real payment gateway integration (KBZPay/AYA/CB Pay APIs) — the payment
  step records the chosen method + an uploaded proof image; the Admin
  order screen lets staff manually mark `payment_status` as paid/failed
  once they've checked the proof.
- Google/Apple social login on the customer Login screen — needs Socialite
  + OAuth credentials, and a `provider`/`provider_id` column on `customers`.
- Dashboard charts — the stat cards and panels show real numbers from the
  database, but there's no chart library wired in (kept consistent with
  the "no JS framework" constraint). Happy to add simple inline-SVG bar
  charts if you want them.
- Email/SMS notifications (order confirmation, status changes, password
  resets) — none of this package sends anything; it's all stored in the
  DB and viewed in-app.

# Landing Kit

A plug-and-play **Laravel landing page + error pages** package. Install it in any Laravel 11+ app via Composer, publish the config, and have a fully branded landing page with illustrated error pages running in minutes.

## Features

- ✅ Full landing page (Hero, Features, Pricing, Coming Soon, Contact, Footer)
- ✅ Five illustrated error pages (404, 403, 500, 503, 419) with full nav + footer
- ✅ Completely configurable via `config/landing-kit.php` (colors, logo, text, email, phone)
- ✅ Pricing section supports **static config array** or any **Eloquent model**
- ✅ Alpine.js v3 scroll-aware navbar (CDN, no extra deps)
- ✅ Tailwind v4 compatible (uses inline styles for brand colors — no rebuild needed for color changes)
- ✅ Publish views for full Blade-level customisation

---

## Installation

### Step 1 — Require via Composer

**From GitHub (no Packagist required):**

```json
// In your composer.json, add to the "repositories" array:
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/enterprisealxtexh/landing-page"
        }
    ]
}
```

Then run:

```bash
composer require enterprisealxtexh/landing-kit:dev-main
```

### Step 2 — Install

```bash
php artisan landing-kit:install
```

This publishes `config/landing-kit.php`.  
To also publish all Blade views for customisation:

```bash
php artisan landing-kit:install --views
```

### Step 3 — Configure

Edit `config/landing-kit.php`:

```php
'app_name'      => env('APP_NAME', 'MyApp'),
'tagline'       => 'Precision Messaging Redefined.',
'color_primary' => '#1a56db',
'color_accent'  => '#ff6600',
'logo_path'     => '/logo/logo.png',
'login_url'     => '/app/login',
'register_url'  => '/app/register',
'support_email' => 'support@yourdomain.com',
'phone'         => '+1 800 000 0000',
'location'      => 'Nairobi, Kenya',
'company_name'  => 'Your Company',
```

### Step 4 — Add your logo

Copy your logo to `public/logo/logo.png` (or set `logo_path` to your preferred path).

### Step 5 — Build assets

The package requires your app to have Tailwind CSS + Vite set up:

```bash
npm install && npm run build
```

---

## Configuration Reference

| Key | Default | Description |
|-----|---------|-------------|
| `register_routes` | `true` | Auto-register `GET /` → home view |
| `app_name` | `env('APP_NAME')` | App / brand name |
| `tagline` | `'Precision Communication Redefined.'` | Browser title tagline |
| `color_primary` | `'#1a56db'` | Brand blue (buttons, headings) |
| `color_accent` | `'#ff6600'` | Brand orange (highlights, CTAs) |
| `logo_path` | `'/logo/logo.png'` | Relative path from public/ |
| `login_url` | `'/login'` | Nav "Sign In" link |
| `register_url` | `'/register'` | Nav + hero CTA link |
| `support_email` | `''` | Footer + error pages email |
| `phone` | `''` | Footer + contact section phone |
| `location` | `''` | Contact section address |
| `company_name` | `'Alxtexh Enterprise'` | Footer copyright |
| `pricing.use_model` | `null` | Eloquent class e.g. `App\Models\SmsPackage::class` |
| `pricing.plans` | Array of 4 | Static plan cards |

---

## Dynamic Pricing from a Model

Set `use_model` in the pricing config to pull plans from your database:

```php
'pricing' => [
    'use_model' => App\Models\SmsPackage::class,
    // Model must have: package_name, base_price, units, cost_per_unit
],
```

---

## Customising Views

Run:
```bash
php artisan landing-kit:install --views
```

Views are published to `resources/views/vendor/landing-kit/`. Edit them freely — they take precedence over the package defaults.

---

## Disabling Auto Routes

If you want to define your own `GET /` route:

```php
// config/landing-kit.php
'register_routes' => false,

// routes/web.php
Route::get('/', fn() => view('landing-kit::home'));
```

---

## Error Pages

Error pages are automatically used by Laravel when you add the views to your app's error directory. Publish views first:

```bash
php artisan landing-kit:install --views
```

Then copy (or symlink) the error views:
```
resources/views/vendor/landing-kit/errors/ → resources/views/errors/
```

Or just publish and rename as needed.

---

## License

MIT © [Alxtexh Enterprise](https://github.com/alxtexh)
# landing-page

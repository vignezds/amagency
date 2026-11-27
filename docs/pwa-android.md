# Admin panel, PWA and Android APK

This document describes the admin panel, the sales order flow, the PWA layer and how to package the order builder as an Android APK. The Laravel application remains the single source of truth.

## Roles and sign-in

The application uses Laravel's built-in session authentication. There is no public registration.

| Role | Access |
| --- | --- |
| `admin` | `/admin/*` (dashboard, shops, products, categories, quantity types, shop catalogs) and `/order` |
| `sales` | `/order` only |

Demo accounts created by `AdminUserSeeder`:

```text
admin@amagencies.test / password
sales@amagencies.test / password
```

> Change these passwords before handing the app to real users. The demo accounts are only for the POC.

Seed the accounts and master data with:

```bash
php artisan db:seed
```

Seed the demo shops, products and catalogs with:

```bash
php artisan db:seed --class=DemoDataSeeder
```

## Admin panel

| Screen | Route | Notes |
| --- | --- | --- |
| Dashboard | `/admin` | Counts and quick links |
| Shops | `/admin/shops` | Search, filter, create, edit, activate/deactivate |
| Shop catalog | `/admin/shops/{shop}/catalog` | Assign products, quantity type, price, sort order, availability |
| Products | `/admin/products` | Search, category filter, create, edit, activate/deactivate |
| Categories | `/admin/categories` | Auto-generated slug, sort order, activate/deactivate |
| Quantity types | `/admin/quantity-types` | Abbreviation, sort order, activate/deactivate |
| Order builder | `/order` | Sales workspace; copies a WhatsApp-ready order message |

Master records are deactivated rather than deleted. Only shop-catalog mappings can be removed.

Prices are stored and editable in the admin panel for reference. The order page and the copied WhatsApp message remain price-free, matching the approved order-builder design.

## PWA layer

The application ships:

- `public/manifest.webmanifest` — installable app metadata, `start_url: /order`, standalone display.
- `public/sw.js` — caches the offline page, manifest and icons; navigations are network-first with an offline fallback.
- `public/offline.html` — shown when a navigation fails while offline.
- `public/icons/` — 192, 512, maskable 512 and Apple touch icons.
- `scripts/generate-pwa-icons.php` — regenerates the icons with GD.

The service worker is registered from `resources/js/app.js` only in production builds.

The app is online-first. It does **not** cache authenticated HTML, so a shared device cannot show another user's cached order page. If the catalog must work without a connection, the next step would be a Capacitor shell with bundled assets and a sync API.

Regenerate the icons after changing the artwork:

```bash
php scripts/generate-pwa-icons.php
```

## Android APK with PWABuilder

The APK is a Trusted Web Activity (TWA) that loads the hosted Laravel app. It contains no PHP or business logic.

### 1. Deploy over HTTPS

The TWA requires a stable HTTPS URL. For the demo, use a named Cloudflare Tunnel with a fixed subdomain. A quick tunnel URL changes when restarted, which breaks the installed APK.

Set the production URL in `.env`:

```dotenv
APP_URL=https://your-demo-url.example.com
```

Then deploy and build:

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm ci
npm run build
```

### 2. Check the manifest

Open `https://your-demo-url.example.com/manifest.webmanifest`. It must return JSON with `start_url: "/order"` and the icon URLs must load.

### 3. Build the APK

1. Open [PWABuilder](https://www.pwabuilder.com/).
2. Enter the HTTPS URL of the app.
3. Choose **Android** and download the generated package.
4. Set the app name (`AM Agencies Theni`) and package ID (`com.amagencies.theni`).
5. Keep the generated signing key safe. Future updates must be signed with the same key.

PWABuilder returns the APK/AAB and the SHA-256 signing fingerprint.

### 4. Add the signing fingerprint

Edit `public/.well-known/assetlinks.json` and replace the placeholder:

```json
"sha256_cert_fingerprints": [
    "AA:BB:CC:..."
]
```

Redeploy so the file is available at:

```text
https://your-demo-url.example.com/.well-known/assetlinks.json
```

Without a valid fingerprint the TWA opens with a browser address bar instead of full-screen.

### 5. Test on a real Android phone

Check:

- The app opens `/order` full-screen.
- Sign-in works with a sales account.
- The shop selector and product rows load.
- **Copy Order to Clipboard** works.
- Pasting into WhatsApp produces the formatted order.
- The back button behaves correctly.

## Security notes

- All admin routes require `auth` and the `admin` middleware.
- All order-builder routes require `auth`.
- Login attempts are throttled (5 attempts per minute per email/IP).
- CSRF protection is enabled for all forms.
- Use HTTPS in production; clipboard and PWA installation require a secure context.
- Change the seeded demo passwords before production use.
- Do not commit signing keys, `.env` files or tunnel credentials.

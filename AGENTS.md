# amagencies — AI Development Guidelines

## 1. Project Overview

amagencies is a Distributor–Retailer Supply Chain Management application designed to replace WhatsApp-based product ordering with a mobile-friendly product catalog and order builder.

### POC Goals
- Manage shops.
- Manage categories.
- Manage products.
- Manage quantity types.
- Manage shop-specific product catalogs.
- Build orders interactively.
- Generate formatted order messages.
- Share orders through WhatsApp.

### POC Scope Restrictions
- Orders are NOT stored in the database.
- Order history is NOT maintained.
- Orders are generated dynamically in the browser.
- Persistent data is limited to shops, categories, products, quantity types, shop-product mappings, and users.

## 2. Technology Stack

- PHP 8.4.27 (provided by MAMP at `/Applications/MAMP/bin/php/php8.4.27/bin`; already on `PATH`).
- Composer 2.x (installed and working).
- Laravel 13.
- MySQL 8 (database: `amagencies`).
- Blade templates.
- Tailwind CSS 4 with Vite. This is the established UI stack.
- Vanilla JavaScript initially.
- PWA-ready architecture.

### Frontend Rules
- Follow the existing Tailwind CSS 4 + Vite setup and its conventions.
- Do not introduce Bootstrap or any other CSS framework.
- Reuse the existing layout, styling, and component patterns once they exist.
- Do not change the frontend build tooling without explicit approval.

### Dependency Rules
- Laravel Boost is NOT installed and is NOT a prerequisite. Never require, install, or reference it as a setup step.
- Never install, upgrade, or remove Composer or npm packages without explicit approval.
- Never run `composer require`, `npm install <package>`, or equivalent without approval.

## 3. Architecture Principles

- Use Laravel's standard conventions wherever possible.
- Follow a modular monolith approach.
- Keep controllers thin.
- Use Form Request classes for validation.
- Use Eloquent ORM and relationships.
- Introduce service classes only when business logic warrants them.
- Avoid unnecessary repository patterns.
- Avoid unnecessary interfaces and abstractions.
- Keep code maintainable and readable.
- Reuse existing functionality before creating new implementations.
- Avoid overengineering.

## 4. Authentication and Authorization

- Shop CRUD and all administrative functionality must be auth-protected.
- Implement authentication before exposing any protected administrative CRUD functionality.
- Do not create publicly accessible administrative routes.
- Use Laravel's built-in authentication and authorization mechanisms.
- Get explicit approval before adding any authentication package or starter kit.

## 5. Development Rules

- Inspect existing files and understand the current implementation before changing anything.
- Verify the actual project state instead of assuming a feature is missing or complete.
- Make narrowly scoped changes; do not modify multiple unrelated features in one task.
- Do not rewrite unrelated files.
- Do not install packages without approval.
- Do not modify the database schema without explaining the impact.
- Do not delete existing data.
- Use migrations for schema changes.
- Use seeders for initial master data.
- Use transactions when multiple database operations must succeed together.
- Use appropriate indexes and foreign keys.
- Prefer deactivation over deleting master records.

## 6. Database Conventions

- Use MySQL 8.
- Use foreign keys wherever appropriate.
- Use appropriate indexes for filtering and lookup.
- Avoid duplicate data.
- Follow Laravel migration conventions.
- Preserve referential integrity.
- Use timestamps.
- Avoid unnecessary database complexity.

## 7. UI and UX Guidelines

- Mobile-first design.
- Tailwind CSS 4 for all styling.
- Responsive layouts.
- Clean and modern interface.
- Touch-friendly controls.
- Prioritize usability on mobile devices.
- Avoid unnecessary page reloads where appropriate.
- Keep forms simple.
- Make the order-building experience fast and intuitive.

## 8. Security Guidelines

- Validate all user input.
- Use Laravel's built-in protections.
- Protect against SQL injection.
- Protect against CSRF.
- Use authentication and authorization appropriately.
- Validate uploaded files.
- Do not expose credentials.
- Do not store secrets in source code.

## 9. Testing Guidelines

- Test important business functionality.
- Use Laravel testing conventions.
- Test validation and failure scenarios.
- Test CRUD operations.
- Run the relevant tests before reporting completion.
- Do not claim tests passed without actually running them.
- Report failures and skipped tests truthfully; explain when tests cannot be executed.

## 10. AI Agent Workflow

For every task:

1. Inspect the relevant existing files and verify the actual project state.
2. Explain briefly what will be changed and why.
3. Limit changes strictly to the requested scope.
4. Reuse existing code, conventions, and the Tailwind 4 stack.
5. Implement the changes.
6. Run the relevant tests and checks.
7. Report files changed, commands run, and truthful results.
8. Identify any remaining issues or risks.

Do not implement additional features beyond the requested task.
Do not install anything or change dependencies without explicit approval.

## 11. Current Project State

Verified on 2026-11-26. Re-verify before starting work; do not assume this list is still accurate.

### Implemented
- Laravel 13 project (framework 13.44.1 installed).
- PHP 8.4.27 via MAMP, available on `PATH`; Composer 2.x working.
- MySQL 8 configured and connected (`amagencies` database).
- All migrations have run, including `2026_11_26_000000_add_role_to_users_table` and `2026_11_26_000100_add_catalog_mode_to_shops_table`.
- Models and relationships: `Shop`, `Category`, `Product`, `QuantityType`, `ShopProduct`, `User`; `Shop::defaultQuantityType()` and `Shop::showsAllProducts()`.
- Roles: `App\Enums\UserRole` (`admin`, `sales`); `User::isAdmin()` / `User::isSales()`.
- Authentication: manual session auth (no Breeze/Jetstream), `GET/POST /login`, `POST /logout`, login throttling (5 attempts/minute), guest redirects, seeded admin and sales accounts.
- Authorization: `/admin/*` requires `auth` + `admin` middleware; `/order` requires `auth`. Sales users receive 403 on admin routes.
- Admin panel: dashboard, shops, products, categories, quantity types, and shop-catalog management. Search/filter, pagination, activate/deactivate, auto-generated category slugs, bulk catalog updates, and catalog mapping removal.
- Shop catalog modes (`App\Enums\CatalogMode`): `selected` uses only explicit `shop_products` rows; `all` shows every active product using the shop's `default_quantity_type_id`, with explicit rows acting as overrides and unavailable rows excluding a product. The shop form sets the mode and default quantity type.
- Order builder at `/order`: active shops, quantity-type groups, clipboard copy, and a WhatsApp-ready message. Both catalog modes are resolved server-side; prices stay out of the order message.
- Shared Blade layouts: `layouts/app`, `layouts/guest`, `layouts/admin`; green Tailwind 4 design language.
- PWA layer: `public/manifest.webmanifest`, `public/sw.js`, `public/offline.html`, generated icons in `public/icons`, and `public/.well-known/assetlinks.json` placeholder. Service worker registers only in production builds.
- Seeders: `AdminUserSeeder`, `QuantityTypeSeeder`, `CategorySeeder`, wired into `DatabaseSeeder`; `DemoDataSeeder` remains standalone and sets `Sri Lakshmi Stores` to all-products mode with `Piece` as the default quantity type.
- Seed data present in the local database: 4 shops (3 from `DemoDataSeeder`), 12 products, 27 shop-product mappings, 6 categories, 7 quantity types, 2 users.
- Frontend: Tailwind CSS 4 + Vite (no Bootstrap); `npm run build` succeeds.
- Tests: 60 passing, 176 assertions (`php artisan test --compact`).
- Documentation: `docs/pwa-android.md` covers roles, admin routes, PWA assets and PWABuilder/TWA steps.
- The five original application migration files start directly with `<?php` (no leading whitespace or BOM).

### Not Implemented
- Product image upload (`products.image_path` exists but no upload UI or storage link).
- Order persistence and order history (intentionally out of scope for the POC).
- Offline catalog data / background sync (online-first PWA only).
- Android APK build (requires a stable HTTPS URL and the signing fingerprint in `assetlinks.json`).
- Production deployment configuration.

### Next Planned Work
1. Build and test the TWA APK via PWABuilder once a stable HTTPS demo URL exists.
2. Optionally add product image upload.
3. Optionally add offline catalog caching or a Capacitor shell if the client requires offline order building.

# Lutong Pinoy — Filipino Recipe Collection (V7)

Laravel 13.32.0 / PHP 8.4.1+ / SQLite / Blade / Tailwind CSS 4 with custom dark culinary styling. Derived from the provided Game Review Board Laravel project; no game-review data, credentials, or .env files are bundled. This is a recipe platform, not a restaurant checkout or reservations system.

## Clean installation (Windows PowerShell)

Install PHP 8.4.1 or newer and Composer. Enable pdo_sqlite, sqlite3, mbstring, dom, xml, xmlwriter, fileinfo, openssl and the normal Laravel PHP extensions. Open the extracted `lutong-pinoy` folder in VS Code and run:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000. You can also run `setup.bat` once and then `php artisan serve`. The CSS is included precompiled; no npm install is needed. To rebuild Tailwind from source, use `npm install` then `npm run build` (or regenerate public/css/tailwind.css using Tailwind CLI). Local demo only; change demo credentials and APP_DEBUG before publishing. The included .env.example defaults to SQLite; never expose .env or the database via the web server.

## Upgrade an older Lutong Pinoy

Back up the entire existing folder, especially `.env`, `database/database.sqlite`, and `public/images/uploads`. Copy this ZIP's project files over the existing project (do not overwrite the existing database or .env). Run `composer install`, `php artisan migrate`, `php artisan db:seed`, `php artisan optimize:clear`. The added migration normalizes existing recipe category/ingredient snapshots and preserves owner IDs. The seeder adopts old unowned seeded dishes into the demo admin account and skips matching admin recipes already seeded. Never run migrate:fresh on a database you wish to retain. For a clean academic demo, install into a NEW folder instead.

## Demo accounts (not production credentials)

- Admin: admin@lutongpinoy.test / DemoAdmin2026!
- Normal user: cook@lutongpinoy.test / DemoCook2026!

## Relationships

User hasMany Recipe; Recipe belongsTo User. Recipe belongsToMany Category (`category_recipe`); Recipe belongsToMany Ingredient (`ingredient_recipe`, including amount and position); User belongsToMany Recipe (`favorites`). Pivot composite primary keys prevent duplicates. Owner/admin restrictions are checked server-side. `recipes.category` and `recipes.ingredients` remain compatibility snapshots, synchronized on save; filters/detail views read relational tables.

## Verification and academic documentation

See `docs/erd.png`, `docs/technical-document.md`, `docs/routes.json`, `docs/test-log.csv`, and `docs/screenshots`. Run `php artisan test` after install (SQLite in-memory, no production DB). Actual PHP lint, Blade compile, registered routes and asset checks succeeded in the build environment. The full DB-backed Laravel tests were blocked by missing PHP extensions; do not report them as passed. Screenshots of actual guest HTML responses for login, register and about are included; take the other required live screenshots after installation. The 116-recipe catalog has 116 local AI-generated photorealistic image assets; 65 are low-resolution crops from a 100-dish contact sheet. The former 12 SVG dish illustrations now have WebP replacements. Older SVG files remain as compatibility fallbacks. All images are illustrative, not evidence of cooked dishes. See docs/IMAGE-CREDITS.md.

## V6 upgrade
Live AJAX dish-name, category and ingredient filtering and pagination use the existing GET /recipes endpoint. No new migration is needed if V5 migrations are applied. After backup and copying the update, run `php artisan migrate`, `php artisan db:seed`, `php artisan optimize:clear`. Existing admin-owned dishes are skipped by the existing idempotent seeder, and new dishes are inserted with pivot links. Existing user-uploaded images and favorites are preserved. A fresh seed produces 116 catalog recipes; existing custom recipes can increase the total. V5 Word draft and guest screenshots are historical; refresh them before submission.


## V7 update
Adds 16 independently written recipe variants inspired by four cooking websites. See `docs/RECIPE-SOURCES.md` and `docs/V7-UPDATE.md`. Source references are shown on the seeded recipe detail pages. No schema change.

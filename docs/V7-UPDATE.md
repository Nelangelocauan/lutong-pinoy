# V7 catalog update

Adds 16 source-referenced Filipino recipes (116 on a clean seed), 16 local WebP images and reference links on seeded recipe detail pages. No migrations, new routes or controller changes. AJAX and V5 relational database remain unchanged.

1. Stop the Laravel server and back up `.env`, `database/database.sqlite` and `public/images/uploads`.
2. Extract the update archive into the existing project root. Replace matching files. Do not overwrite the database or `.env`.
3. Run `php artisan optimize:clear`, `php artisan db:seed`, then `php artisan serve`.
4. Search for Igado, Beef Pares and Ube Halaya. Open detail pages and check references.
5. Run `php artisan test` (test SQLite database only).

Existing seeded admin-owned recipes are skipped by the existing seeder; users, favorites and uploads are retained. The catalog may exceed 116 if custom recipes exist. If an admin has renamed a seed record, the title-based seeder can recreate the original title. Existing seed accounts are intended for local demonstration only.

Runtime DB and browser verification remain pending. The historical V5 Word draft and old screenshots require refresh before submission.

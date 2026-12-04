# V6 update (existing V5 project)
1. Stop php artisan serve. Back up `.env`, `database/database.sqlite` and `public/images/uploads`.
2. Extract the update ZIP directly into the project root and replace the files. It does not include `.env`, the database, or uploaded user images.
3. Run `php artisan migrate`, `php artisan db:seed`, `php artisan optimize:clear`, then `php artisan serve`.
4. Refresh with Ctrl+F5. Visit Recipes, type Adobo, select categories, filter by ingredient, and click Next. Results should change without navigating away. Clear filters returns all records.
5. Run `php artisan test` for automated feature checks (test database only). Check the upload separately if still unresolved.

The original 30 seeded recipes and existing user-created recipes are retained by the existing V5 seeder logic. 70 catalog entries are added (100 total on clean seed). Existing SVG paths are automatically resolved to WebP by the existing Recipe accessor. No schema change. 65 new photo-style assets are low-resolution crops. All images are AI-generated. PHP lint, JS syntax and image checks passed; Laravel DB/AJAX runtime tests were not run here. The V5 document/screenshots are historical and need updated counts and screenshots for submission.

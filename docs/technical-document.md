 Lutong Pinoy

WEBSYS2 — Final Project Technical Document

Working draft: complete the student details and live tests on the intended PC before submission.

| Item | Your answer |
| --- | --- |
| Project title | Lutong Pinoy — Filipino Recipe Collection |
| Theme | Filipino culinary recipe sharing |
| Student name | [Lastname, First Name] |
| Course and section | [Course and section] |
| Date submitted | [Date] |
| Laravel and PHP | Laravel 13.32.0; PHP 8.4.1+ |
| CSS approach | Tailwind CSS 4 + custom CSS |
| Database | SQLite |

# 1. Introduction

## 1.1 Purpose

Lutong Pinoy organizes Filipino home-cooking recipes in a searchable community collection. Visitors can find dishes and read the ingredients and preparation instructions. Members can publish their own recipes and save favorites. The application uses structured categories and ingredients to support reuse rather than duplicating them in each recipe.

## 1.2 Scope

| In scope | Out of scope |
| --- | --- |
| Browse, search and filter recipes | Restaurant ordering, payment or delivery |
| Registration, login, recipe CRUD and favorites | Email verification and password reset UI |
| Admin moderation, relational database, image upload | Nutrition, automated recipe recommendations |

## 1.3 Users and roles

| Role | Permissions | Enforced in |
| --- | --- | --- |
| Guest | Browse and read; register/login | Public routes; guest middleware |
| Logged-in user | Create, save favorites, view own recipes | auth route middleware |
| Owner | Edit/delete own recipe | RecipeController::owner; RecipeRequest |
| Admin | Edit/delete any recipe; dashboard | Admin middleware; RecipeController; RecipeRequest |

# 2. Requirements

## 2.1 Functional requirements

| ID | Requirement | Role | Status |
| --- | --- | --- | --- |
| FR-01 | Browse the recipe collection and details | Guest | Implemented; live DB test pending |
| FR-02 | Search recipe titles | Guest | Implemented; live DB test pending |
| FR-03 | Filter recipes by category | Guest | Implemented; live DB test pending |
| FR-04 | Search by shared ingredient | Guest | Implemented; live DB test pending |
| FR-05 | Register and log in/out | Guest / user | Implemented; live DB test pending |
| FR-06 | Create recipes with multiple categories and ingredients | User | Implemented; live DB test pending |
| FR-07 | Edit or delete owned recipes | Owner | Implemented; live DB test pending |
| FR-08 | Save or unsave favorite recipes | User | Implemented; live DB test pending |
| FR-09 | List recipes by author / My Kitchen | Guest / user | Implemented; live DB test pending |
| FR-10 | Manage all recipes in admin dashboard | Admin | Implemented; live DB test pending |
| FR-11 | Upload optional recipe photo | User / owner | Implemented; live DB test pending |

## 2.2 Non-functional requirements

| ID | Requirement | How project meets it |
| --- | --- | --- |
| NFR-01 | Passwords not stored in plaintext | Hash::make and hashed model cast. |
| NFR-02 | Server-side access control | auth middleware, Admin middleware, owner check and FormRequest authorize. |
| NFR-03 | Responsive readable UI | Tailwind utilities, custom responsive CSS, labels and contrast. |
| NFR-04 | Limit catalog query size | paginate(12); eager-loaded relationships. |
| NFR-05 | Offline bundled imagery | Local WebP/SVG paths; no third-party image service. |

# 3. Database Design

## 3.1 Entity Relationship Diagram (ERD)

![Figure 1. ERD of Lutong Pinoy. Composite pivot keys represent M:N relationships.](erd.png)

All declared foreign keys appear in the application group. Sessions.user_id is indexed, not constrained. The remaining infrastructure tables are independent. Column types below are logical Laravel migration types; SQLite uses type affinity. PK = primary key, FK = foreign key, UQ = unique, IDX = index.

## 3.2 Data dictionary

### Table: users

| Column | Type | Null? | Key | Purpose and constraints |
| --- | --- | --- | --- | --- |
| id | bigint | No | PK | Primary key |
| name | string | No | — | Display name |
| email | string | No | UQ | Unique sign-in address |
| email_verified_at | timestamp | Yes | — | Unused verification timestamp |
| password | string | No | — | Hashed password |
| remember_token | string(100) | Yes | — | Remember-me token (unused in UI) |
| created_at | timestamp | Yes | — | Creation timestamp |
| updated_at | timestamp | Yes | — | Last update timestamp |
| is_admin | boolean | No | — | Default false; seeder grants demo admin |

### Table: recipes

| Column | Type | Null? | Key | Purpose and constraints |
| --- | --- | --- | --- | --- |
| id | bigint | No | PK | Primary key |
| user_id | bigint | Yes | FK | users.id; SET NULL |
| title | string | No | — | Dish title, app max 150 |
| category | string | No | — | Compatibility category snapshot |
| description | text | No | — | Summary, app max 1000 |
| ingredients | text | No | — | Compatibility ingredient snapshot |
| instructions | text | No | — | Cooking steps, app max 20000 |
| minutes | unsigned int | No | — | 1–1440 in form |
| servings | unsigned int | No | — | 1–100 in form |
| created_at | timestamp | Yes | — | Creation timestamp |
| updated_at | timestamp | Yes | — | Last update timestamp |
| image_path | string | Yes | — | Relative public asset path |

### Table: categories

| Column | Type | Null? | Key | Purpose and constraints |
| --- | --- | --- | --- | --- |
| id | bigint | No | PK | Primary key |
| name | string | No | UQ | Unique category name |

### Table: ingredients

| Column | Type | Null? | Key | Purpose and constraints |
| --- | --- | --- | --- | --- |
| id | bigint | No | PK | Primary key |
| name | string | No | UQ | Unique normalized ingredient name |

### Table: category_recipe

| Column | Type | Null? | Key | Purpose and constraints |
| --- | --- | --- | --- | --- |
| category_id | bigint | No | PK/FK | categories.id; cascade |
| recipe_id | bigint | No | PK/FK | recipes.id; cascade; index |

### Table: ingredient_recipe

| Column | Type | Null? | Key | Purpose and constraints |
| --- | --- | --- | --- | --- |
| ingredient_id | bigint | No | PK/FK | ingredients.id; cascade |
| recipe_id | bigint | No | PK/FK | recipes.id; cascade; index |
| amount | string(100) | Yes | — | Quantity and unit text |
| position | unsigned int | No | — | Default 0; recipe display order |

### Table: favorites

| Column | Type | Null? | Key | Purpose and constraints |
| --- | --- | --- | --- | --- |
| user_id | bigint | No | PK/FK | users.id; cascade |
| recipe_id | bigint | No | PK/FK | recipes.id; cascade; index |

### Table: password_reset_tokens

| Column | Type | Null? | Key | Purpose and constraints |
| --- | --- | --- | --- | --- |
| email | string | No | PK | Primary key |
| token | string | No | — | Framework reset token; no reset route |
| created_at | timestamp | Yes | — | Token creation |

### Table: sessions

| Column | Type | Null? | Key | Purpose and constraints |
| --- | --- | --- | --- | --- |
| id | string | No | PK | Primary key |
| user_id | bigint | Yes | IDX | User reference; no FK constraint |
| ip_address | string(45) | Yes | — | Client IP |
| user_agent | text | Yes | — | Client user agent |
| payload | longText | No | — | Serialized session data |
| last_activity | integer | No | IDX | Last activity timestamp |

### Table: cache

| Column | Type | Null? | Key | Purpose and constraints |
| --- | --- | --- | --- | --- |
| key | string | No | PK | Primary key |
| value | mediumText | No | — | Cached value |
| expiration | bigint | No | IDX | Expiry timestamp |

### Table: cache_locks

| Column | Type | Null? | Key | Purpose and constraints |
| --- | --- | --- | --- | --- |
| key | string | No | PK | Primary key |
| owner | string | No | — | Lock owner token |
| expiration | bigint | No | IDX | Expiry timestamp |

### Table: jobs

| Column | Type | Null? | Key | Purpose and constraints |
| --- | --- | --- | --- | --- |
| id | bigint | No | PK | Primary key |
| queue | string | No | IDX | Queue name |
| payload | longText | No | — | Queued job payload |
| attempts | unsigned smallint | No | — | Attempt count |
| reserved_at | unsigned int | Yes | — | Reserved time |
| available_at | unsigned int | No | — | Available time |
| created_at | unsigned int | No | — | Created time |

### Table: job_batches

| Column | Type | Null? | Key | Purpose and constraints |
| --- | --- | --- | --- | --- |
| id | string | No | PK | Primary key |
| name | string | No | — | Batch name |
| total_jobs | integer | No | — | Job count |
| pending_jobs | integer | No | — | Pending count |
| failed_jobs | integer | No | — | Failure count |
| failed_job_ids | longText | No | — | Failed job IDs |
| options | mediumText | Yes | — | Batch options |
| cancelled_at | integer | Yes | — | Cancel time |
| created_at | integer | No | — | Created time |
| finished_at | integer | Yes | — | Finished time |

### Table: failed_jobs

| Column | Type | Null? | Key | Purpose and constraints |
| --- | --- | --- | --- | --- |
| id | bigint | No | PK | Primary key |
| uuid | string | No | UQ | Unique job identifier |
| connection | text | No | IDX* | Connection; composite with queue |
| queue | text | No | IDX* | Queue name |
| payload | longText | No | — | Failed job payload |
| exception | longText | No | — | Failure information |
| failed_at | timestamp | No | — | Default current timestamp |

### Table: migrations

| Column | Type | Null? | Key | Purpose and constraints |
| --- | --- | --- | --- | --- |
| id | integer | No | PK | Primary key |
| migration | string | No | — | Migration filename |
| batch | integer | No | — | Migration batch number |

## 3.3 Relationship summary

| Relationship | Type | Parent/child | Foreign key | Delete behavior and why |
| --- | --- | --- | --- | --- |
| User → recipe | 1:N | users / recipes | recipes.user_id | SET NULL; keep shared recipes if user deleted. |
| Recipe ↔ category | M:N | recipes/categories | category_recipe.* | CASCADE pivot only; recipes stay when category removed. |
| Recipe ↔ ingredient | M:N | recipes/ingredients | ingredient_recipe.* | CASCADE pivot only; shared ingredients remain. |
| User ↔ saved recipe | M:N | users/recipes | favorites.* | CASCADE removes saved links on parent deletion. |

Each pivot has two 1:N parent-to-pivot relationships. Composite primary keys prevent duplicate links. The application retains recipe category and ingredient snapshots for compatibility with V4; controllers synchronize them when changing a recipe.

## 3.4 Seeding

| Table | Rows on fresh seed | Notes |
| --- | --- | --- |
| users | 2 | admin@lutongpinoy.test; cook@lutongpinoy.test |
| recipes | 116 | Owned by demo admin |
| categories | 8 | Six food types + Main Dish and Merienda |
| category_recipe | 232 | Two categories per seeded recipe |
| ingredients | 192 expected | Calculated using the actual ingredient parser on seed JSON; DB verification pending |
| ingredient_recipe | 762 expected | Distinct ingredient links calculated from seed JSON; DB verification pending |
| favorites | 0 | Created through authenticated action |
| Framework tables | No demo records | Migration history and runtime records only |

# 4. Application Architecture

## 4.1 Route table

| Method | URI | Route name | Controller@method | Middleware |
| --- | --- | --- | --- | --- |
| GET\|HEAD | / | home | RecipeController@home | web |
| GET\|HEAD | /about | about | ViewController | web |
| GET\|HEAD | /admin | admin.index | AdminController@index | web, auth, Admin |
| GET\|HEAD | /authors/{user} | authors.show | RecipeController@author | web |
| GET\|HEAD | /favorites | favorites.index | FavoriteController@index | web, auth |
| GET\|HEAD | /login | login | ViewController | web, guest |
| POST | /login | login.store | AuthenticatedSessionController@store | web, guest, throttle:6,1 |
| POST | /logout | logout | AuthenticatedSessionController@destroy | web, auth |
| GET\|HEAD | /my-recipes | recipes.mine | RecipeController@mine | web, auth |
| GET\|HEAD | /recipes | recipes.index | RecipeController@index | web |
| POST | /recipes | recipes.store | RecipeController@store | web, auth |
| GET\|HEAD | /recipes/create | recipes.create | RecipeController@create | web, auth |
| PUT\|PATCH | /recipes/{recipe} | recipes.update | RecipeController@update | web, auth |
| DELETE | /recipes/{recipe} | recipes.destroy | RecipeController@destroy | web, auth |
| GET\|HEAD | /recipes/{recipe} | recipes.show | RecipeController@show | web |
| GET\|HEAD | /recipes/{recipe}/edit | recipes.edit | RecipeController@edit | web, auth |
| POST | /recipes/{recipe}/favorite | favorites.store | FavoriteController@store | web, auth |
| DELETE | /recipes/{recipe}/favorite | favorites.destroy | FavoriteController@destroy | web, auth |
| GET\|HEAD | /register | register | RegisteredUserController@create | web, guest |
| POST | /register | register.store | RegisteredUserController@store | web, guest, throttle:6,1 |
| GET\|HEAD | /storage/{path} | storage.local | Closure |  |
| PUT | /storage/{path} | storage.local.upload | Closure |  |
| GET\|HEAD | /up | — | Closure |  |

Source: actual php artisan route:list --json (20 application routes, 3 framework routes). Full output: docs/routes.json.

## 4.2 Controllers and Form Requests

| Class | Responsibility | Form Request |
| --- | --- | --- |
| RecipeController | Home, listing, details, authors, recipe CRUD | RecipeRequest for store/update; inline query validation |
| RegisteredUserController | Create account and authenticate | RegisterRequest |
| AuthenticatedSessionController | Login and logout | LoginRequest |
| FavoriteController | View, add and remove favorites | None; route binding and auth |
| AdminController | Moderation dashboard | None; Admin middleware |

## 4.3 Blade structure

| File under resources/views | Type | Used by |
| --- | --- | --- |
| components/layout.blade.php | Layout | All application views |
| components/recipe-card.blade.php | Component | Home and listing |
| components/pagination.blade.php | Component | Listing and admin |
| home.blade.php; about.blade.php | Page | Home and story |
| recipes/index.blade.php | Page | Catalog, author, My Kitchen, favorites |
| recipes/results.blade.php | Partial | Catalog results and AJAX responses |
| recipes/show.blade.php | Page | Recipe detail |
| recipes/form.blade.php | Page | Create and edit |
| auth/login.blade.php; auth/register.blade.php | Page | Authentication |
| admin/index.blade.php | Page | Moderation dashboard |

## 4.4 Request flow

A member submits the edit form with @csrf and @method('PUT'). The web middleware checks the CSRF token, auth requires a session, and route model binding resolves the recipe. RecipeRequest authorizes owner/admin and validates the submitted title, categories, ingredient lines, instructions, timing and photo. RecipeController::update repeats the owner check and calls save. A database transaction updates the Recipe model and syncs both pivot relations through RecipeRelations. On success the controller redirects to recipes.show; the detail view reads the persisted categories and ingredients. Invalid input returns with errors; unauthorized access returns 403.

# 5. Security and Validation

## 5.1 Authentication

| Step | Code action | Laravel feature |
| --- | --- | --- |
| 1 | Validate registration fields | RegisterRequest |
| 2 | Hash password and create user without admin flag | Hash::make, User::create |
| 3 | Authenticate and regenerate session | Auth::login, session()->regenerate |
| 4 | Login validates credentials and regenerates session | LoginRequest, Auth::attempt |
| 5 | Logout invalidates session and renews CSRF token | Auth::guard, invalidate, regenerateToken |

## 5.2 Authorization

| Rule | Enforced in | Violation |
| --- | --- | --- |
| Only users can create or save | routes/web.php auth middleware | Redirect to login |
| Only owner/admin can edit or delete | RecipeController::owner; RecipeRequest::authorize | 403 |
| Admin dashboard restricted | App/Http/Middleware/Admin.php | 403 |
| Registration cannot grant admin | RegisteredUserController; User fillable | Untrusted flag ignored |
| Favorites scoped to signed-in user | FavoriteController | No access to another user’s favorites |

## 5.3 Validation rules

| Form | Field | Rules | Reason |
| --- | --- | --- | --- |
| Create/update | title | required\|string\|max:150 | Reject empty or oversized titles |
| Create/update | description | required\|string\|max:1000 | Keep readable summary |
| Create/update | category_ids / .* | required\|array\|min:1\|max:8; integer\|distinct\|exists:categories,id | Valid unique category links |
| Create/update | ingredient_lines | required\|string\|max:10000; after(): unique names, max 80, name ≤150, amount ≤100 | Structured unique ingredients |
| Create/update | instructions | required\|string\|max:20000 | Require cooking steps |
| Create/update | minutes / servings | required\|integer\|min:1\|max:1440 or 100 | Bound numeric input |
| Create/update | image | nullable\|image\|mimes:jpg,jpeg,png,webp\|max:4096 | Limit uploads; reject SVG |
| Registration | name / email | required\|string\|max:255; email\|unique:users,email | Valid unique identity |
| Registration | password | required\|string\|confirmed; Password::min(8) | Minimum password length and confirmation |
| Login | email / password | required\|string\|email\|max:255; required\|string\|max:255 | Reject malformed sign-in input |

## 5.4 Protection measures

| Threat | Protection | File or code |
| --- | --- | --- |
| CSRF | @csrf + web middleware | All POST/PUT/DELETE forms |
| Mass assignment | Whitelisted data; owner from session | Recipe model, User model, RecipeController::save |
| Passwords exposed | Hashing | RegisteredUserController; User::casts |
| Session fixation | Regenerate on login/register | Authentication controllers |
| XSS | Escaped {{ }} expressions | Blade views |
| Changing another user’s record | Owner/admin check on edit/update/delete | RecipeController; RecipeRequest |
| Brute force | throttle:6,1 | routes/web.php login and registration |

# 6. Installation Guide

| Step | Command or action | Expected result |
| --- | --- | --- |
| 1 | Install PHP 8.4.1+ and Composer; enable pdo_sqlite, sqlite3, mbstring, dom, xmlwriter, fileinfo | Required extensions available |
| 2 | composer install | Dependencies installed |
| 3 | Copy-Item .env.example .env; php artisan key:generate | Local configuration and key |
| 4 | New-Item database/database.sqlite -ItemType File (fresh only) | SQLite file exists |
| 5 | php artisan migrate --seed | Tables and demo records |
| 6 | php artisan serve; open http://127.0.0.1:8000 | Application running |
| 7 | php artisan test | Feature suite runs in memory |

| Role | Email | Password (demo only) |
| --- | --- | --- |
| Admin | admin@lutongpinoy.test | DemoAdmin2026! |
| Normal user | cook@lutongpinoy.test | DemoCook2026! |

For an upgrade, back up the existing .env, database and uploaded images first; never use migrate:fresh on retained data. See README for clean and upgrade commands.

# 7. Testing

## 7.1 Test summary

| Total checks | Passed | Blocked / not run |
| --- | --- | --- |
| 15 | 6 | 2 blocked; 7 not run |

The full feature suite is provided but was not executable in the build environment because PDO SQLite, DOM, mbstring and XMLWriter are unavailable. The test log is an appendix and CSV.

## 7.2 Bugs found and fixed

| Problem | Cause | Fix |
| --- | --- | --- |
| Non-owner edits in original tutorial | Original game review edit/update/delete routes checked auth only | Added server-side owner/admin checks |
| Earlier ingredient text cannot support reusable ingredient lookup | Single text field | Added ingredient_recipe with amount and position; synced on save |
| Earlier recipes were assigned to only one string category | No category links | Added category_recipe and category IDs; filter with whereHas |
| Initial view:cache command failed | DOM extension unavailable for terminal renderer | Verified direct Blade compiler output; normal command still needs proper PHP |

The first three are code-inspection/design issues, not claims of passed runtime regression tests.

## 7.3 Known limitations

Database-backed flows need live verification. All 116 bundled dishes have photorealistic AI-generated WebP assets; 65 are low-resolution contact-sheet crops. No password reset UI, email verification, commerce, or recipe review workflow. Existing compatibility fields remain for safe upgrades.

# 8. User Interface

Captured from actual Laravel guest HTML responses using array session/cache and local assets. Four required database-backed screenshots remain pending; complete them on your own running app.

![Figure 2. Guest login page.](screenshots/login.png)

![Figure 3. Guest registration page.](screenshots/register.png)

![Figure 4. Guest About page (supplemental).](screenshots/about.png)

| Fig. | Required screen | Role | Status |
| --- | --- | --- | --- |
| 5 | Home or recipe list | Guest | Pending migration |
| 6 | Recipe detail | Guest | Pending migration |
| 7 | Invalid create/edit submission | User | Pending migration |
| 8 | My Kitchen / author recipes | User | Pending migration |
| 9 | Favorites / relational categories | User | Optional additional evidence |

# 9. Design Decisions and Evaluation

## 9.1 Important design decision

The main decision is to use pivot tables for ingredients, categories and favorites. Storing comma-separated ingredients is easier to implement, but it cannot reliably enforce shared ingredient identities or query individual relationships. The relational design adds joins and more validation, but enables shared ingredients, multiple classifications, unique saved links and cascading cleanup. Compatibility snapshots allow an upgrade without deleting existing recipe columns.

## 9.2 Potential abuse

A logged-in member could manually send an update or delete request for someone else’s recipe. A hidden button is not a security control. RecipeController::owner and RecipeRequest::authorize enforce ownership or admin status on the server. CSRF protection limits unauthorized cross-site submissions. Photo validation limits accepted file formats and size; production deployment should also enforce upload scanning and request size limits.

## 9.3 Scaling or new roles

For 100,000 recipes, move to a suitable managed database and add indexes supporting search and filters; use full-text search rather than leading-wildcard LIKE for large catalogs. Pagination and eager loading are already present. An editor role would replace the boolean is_admin with a role/permission model and policy rules. Migrate existing role assignments and test every route before release.

# 10. Sources and Acknowledgments

Provided Game Review Board Laravel project (source baseline); provided Final Project Technical Document Format (section order and rubric); user-provided dark culinary website reference (visual inspiration); Laravel framework and Tailwind CSS source included in the tutorial dependencies. ChatGPT assisted with code, generated food images, documentation and static checks. The student must inspect, test, and understand the code before submission.

# Appendix A. Test log

| ID | Case | Status | Evidence / next action |
| --- | --- | --- | --- |
| T01 | PHP source lint | PASS | All app, migration, route, bootstrap and test PHP sources parsed; php-lint.txt. |
| T02 | Compile Blade templates and lint compiled PHP | PASS | blade-check.txt; compilation successful. |
| T03 | Route registration | PASS | 20 application routes plus 3 framework routes; routes.json. |
| T04 | 116 distinct recipes and local image paths | PASS | 116 WebP files decoded. |
| T05 | Ingredient parsing examples | PASS | ingredient-check.txt; common quantities and singular aliases. |
| T06 | Guest login/register/about GET | PASS | HTTP 200; screenshots from actual HTML with array sessions/cache. |
| T07 | Migrations and seeding | BLOCKED | PHP PDO SQLite driver missing; migrate returned could not find driver. |
| T08 | PHPUnit feature suite | BLOCKED | PHP dom, mbstring and xmlwriter extensions unavailable. |
| T09 | Catalog, category and ingredient filter | NOT RUN | Run test_catalog_seed_and_relations after setup. |
| T10 | Guest write authorization and registration/login | NOT RUN | Run guest and registration tests. |
| T11 | Validation and owner CRUD | NOT RUN | Run validation and owner CRUD tests. |
| T12 | Non-owner and admin access | NOT RUN | Run non-owner/admin test. |
| T13 | Many-to-many favorites and uniqueness | NOT RUN | Run favorites test. |
| T14 | Upload new photo and replace/delete | NOT RUN | Manual browser test; check 4 MB upload limit and invalid SVG rejection. |
| T15 | Live responsive screenshots of database-backed routes | NOT RUN | Capture home, detail, invalid recipe form, My Kitchen, favorites/admin. |

Checklist: ERD and data dictionary included; actual route list included; feature tests included but not run; six required screenshots not yet complete; student details and reflection review pending.


## V6 catalog update
The existing recipes.index route serves partial HTML when X-Requested-With is XMLHttpRequest. public/js/recipe-search.js debounces inputs, cancels stale requests, and updates results and pagination without reloading. No schema or route changes. The V5 Word draft is historical and must be updated before submission. AJAX and database-backed feature tests are not run here.

## V7 recipe research update
See `docs/RECIPE-SOURCES.md` for 16 additional recipes and original source links. `config/recipe_sources.php` maps seeded recipe titles to publisher references; the recipe detail Blade view renders the link. No database or route changes. New cooking instructions are independently written and have not been kitchen-tested.

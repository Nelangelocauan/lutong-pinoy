Lutong Pinoy - Filipino Recipe Collection

About the Project

Lutong Pinoy is a web-based recipe collection that we developed for our final project at the University of Baguio.

We created this system to help users find Filipino recipes, check the ingredients, and follow cooking instructions. Users can also add their own recipes and save their favorite dishes.

Through this project, we applied what we learned about Laravel, CRUD operations, authentication, database management, and web development.

Features

- User registration and login
- Admin and regular user accounts
- Add, edit, view, and delete recipes
- Real-time recipe search
- Category and ingredient filtering
- Recipe image uploading
- Favorite recipes
- Responsive web design

Technologies Used

- Laravel 13
- PHP 8.4.1 or higher
- SQLite
- Blade
- Tailwind CSS
- JavaScript
- AJAX
- Git and GitHub

Installation Guide

Make sure PHP, Composer, Git, and the required PHP extensions are installed on your computer.

Step 1. Clone the repository

```
git clone https://github.com/Nelangelocauan/lutong-pinoy.git
cd lutong-pinoy
```

Step 2. Install dependencies

```
composer install
```

Step 3. Set up the environment

```
Copy-Item .env.example .env
php artisan key:generate
```

Step 4. Set up the database

```
if (!(Test-Path database/database.sqlite)) {
    New-Item database/database.sqlite -ItemType File
}
php artisan migrate --seed
```

Step 5. Run the application

```
php artisan serve
```

Open http://127.0.0.1:8000 in your browser.

The CSS files are already included in the project. Installing npm dependencies is not required unless you need to rebuild the CSS.

Demo Accounts

Admin Account

Email: admin@lutongpinoy.test

Password: DemoAdmin2026!

Regular User Account

Email: cook@lutongpinoy.test

Password: DemoCook2026!

These accounts are intended for local testing and demonstration only.

Database Relationships

- User to Recipe: One-to-Many
- Recipe to User: Many-to-One
- Recipe to Category: Many-to-Many
- Recipe to Ingredient: Many-to-Many
- User to Favorite Recipes: Many-to-Many

The system uses category_recipe, ingredient_recipe, and favorites as pivot tables.

The ingredient_recipe table also stores the amount and position of each ingredient.

Entity Relationship Diagram

The ERD can be found in docs/erd.png.

System Screenshots

The system screenshots are available in the docs/screenshots folder.

System Testing

To run the automated tests, enter the following command:

```
php artisan test
```

The test log is available in docs/test-log.csv.

Project Documentation

- docs/erd.png
- docs/technical-document.md
- docs/test-log.csv
- docs/screenshots
- docs/RECIPE-SOURCES.md
- docs/IMAGE-CREDITS.md

References

We used the provided Laravel starter project and online recipe references as guides during development. Recipe images include AI-generated illustrations for demonstration purposes. Source references and image credits are included in the documentation folder.

Developers

School of Information Technology

University of Baguio

This project was developed for academic purposes.

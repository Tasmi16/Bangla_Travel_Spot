# Bangla Travel Spot

A small, responsive PHP interface for discovering travel destinations in Bangladesh. This lab-stage version contains only the home page, user login page and registration page.

## Run locally with XAMPP

1. Place the project folder inside `C:\xampp\htdocs\`.
2. Start Apache in the XAMPP Control Panel.
3. Open `http://localhost/Test_Bangla-Travel-Spot/`.

If the folder has a different name, update `BASE_URL` in `config.php`.

## Included pages

- `index.php` — home page
- `auth/login.php` — user login design
- `auth/register.php` — registration design

The login and registration forms are visual previews only. Authentication, account storage, database setup, admin tools, dashboards and the other project modules are not included in this stage.

## Project structure

- `config.php` — session, timezone and base URL
- `includes/` — shared page layout and small rendering helpers
- `assets/` — shared styles, images and JavaScript
- `auth/` — login and registration pages

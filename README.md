# POS System: Forms, Validation, and File Upload (Laravel)

Extends the TFA6 Laravel POS app with create and edit forms for customers and users, request validation, and avatar upload with thumbnail generation.

## Features
- Create and edit customer accounts (`full_name` and a valid `email` required)
- Create and edit user accounts (`username` required and unique, `full_name` required)
- Validation errors shown on the form, with the user's old input kept
- Avatar upload on the user edit form: image only (JPG, PNG, WEBP), max 2MB
- A 150x150 thumbnail is generated with Intervention Image and stored on the `public` disk, and only its path is saved in `users.avatar`
- The Users list shows each avatar, with a placeholder when none is uploaded

## Routes
| URL | Description |
| --- | --- |
| /customers | Customer list |
| /customers/create | Create customer form |
| /customers/{id}/edit | Edit customer form |
| /users | User list with avatars |
| /users/create | Create user form |
| /users/{id}/edit | Edit user form with avatar upload |

## Requirements
- PHP (version required by Laravel 13) with the GD extension enabled
- Composer

## Setup
1. Clone the repository and open the folder:
   ```
   git clone https://github.com/ladiesman416/pos-laravel-forms.git
   cd pos-laravel-forms
   ```
2. Install dependencies:
   ```
   composer install
   ```
3. Create the environment file and app key:
   ```
   copy .env.example .env
   php artisan key:generate
   ```
   (Mac/Linux: use `cp` instead of `copy`.)
4. Create the SQLite database file:
   ```
   type nul > database\database.sqlite
   ```
   (Mac/Linux: `touch database/database.sqlite`.)
5. Run the migrations and seeders:
   ```
   php artisan migrate --seed
   ```
6. Link the public storage folder so uploaded avatars can be displayed:
   ```
   php artisan storage:link
   ```
7. Start the server and open http://127.0.0.1:8000/customers:
   ```
   php artisan serve
   ```

## Database
- `customers`: full_name, email, phone (optional), timestamps
- `users`: username (unique), full_name, avatar (nullable), timestamps

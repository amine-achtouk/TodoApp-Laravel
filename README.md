# TodoApp API
 
A REST API for managing todos and categories, built with Laravel and Sanctum.
 
## Features
 
- Register, login and logout with Sanctum API tokens
- CRUD for categories and todos
- Policies: users manage only their own data; admins can view everyone's data but not change it
- Search, filtering and pagination
- Admin dashboard: users, their categories and tasks, and global statistics
- Rate limiting on register and login (5 requests per minute)
- Feature tests
 
## Requirements
 
- PHP 8.3+
- Composer
- A database supported by Laravel
- The PHP SQLite extension (used by the tests)
 
## Installation
 
```bash
git clone https://github.com/USERNAME/TodoApp.git
cd TodoApp
composer install
cp .env.example .env
php artisan key:generate
```
 
Set your database settings in `.env`, then run:
 
```bash
php artisan migrate
php artisan serve
```
 
The API is available at `http://127.0.0.1:8000/api/v1`.
 
## Create an admin
 
Register a user first, then run `php artisan tinker`:
 
```php
$user = App\Models\User::where('email', 'you@example.com')->first();
$user->role = 'admin';
$user->save();
```
 
## Authentication
 
Send these headers:
 
```
Accept: application/json
Authorization: Bearer YOUR_TOKEN
```
 
The token is returned by `register` and `login`.
 
## Endpoints
 
All paths start with `/api/v1`.
 
### Auth
 
| Method | Path | Token | Body |
|---|---|---|---|
| POST | `/register` | No | `name`, `username`, `email`, `password`, `password_confirmation` |
| POST | `/login` | No | `email`, `password` |
| POST | `/logout` | Yes | none |
 
### Categories
 
| Method | Path | Description |
|---|---|---|
| GET | `/categories` | List (`search`, `page`) |
| POST | `/categories` | Create (`name`, optional `description`) |
| GET | `/categories/{category}` | Show |
| PUT/PATCH | `/categories/{category}` | Update (owner only) |
| DELETE | `/categories/{category}` | Delete with its todos (owner only) |
 
### Todos
 
| Method | Path | Description |
|---|---|---|
| GET | `/todos` | List (`status`, `priority`, `search`, `page`) |
| POST | `/todos` | Create |
| GET | `/todos/{todo}` | Show |
| PUT/PATCH | `/todos/{todo}` | Update (owner only) |
| DELETE | `/todos/{todo}` | Delete (owner only) |
 
Todo fields: `title`, `description`, `category_id`, `status`, `priority`, `due_date`.
Allowed `status` and `priority` values are defined in `app/Enums`.
 
For admins, the category and todo lists include every user's items.
 
### Admin (admin role only)
 
| Method | Path | Description |
|---|---|---|
| GET | `/admin/users` | List users with counts (`search`, `page`) |
| GET | `/admin/users/{user}` | One user with their categories |
| GET | `/admin/categories/{category}/todos` | Tasks of a category (`status`, `priority`, `page`) |
| GET | `/admin/stats` | Totals, todos by status, overdue todos |
 
## Tests
 
```bash
php artisan test
```
 
Tests use an in-memory SQLite database (see `phpunit.xml`).
 
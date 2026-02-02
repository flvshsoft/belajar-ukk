# Laravel Role-Based Authentication App - AI Coding Guidelines

## Architecture Overview

This is a Laravel 12 application implementing role-based authentication with two user types: 'admin' and 'user' (default). The app uses a custom `RoleMiddleware` for access control and redirects users to role-specific dashboards after login.

**Key Components:**

- **User Model** (`app/Models/User.php`): Includes `role` enum field ('admin', 'user')
- **LoginController** (`app/Http/Controllers/LoginController.php`): Handles authentication with username/email login, role-based redirects, and user registration
- **RoleMiddleware** (`app/Http\Middleware/RoleMiddleware.php`): Checks exact role match for protected routes
- **Routes** (`routes/web.php`): Role-protected routes using `middleware('role:admin')` and `middleware('role:user')`, plus registration routes
- **Views**: Separate dashboard views in `resources/views/admin/dashboard.blade.php` and `resources/views/user/dashboard.blade.php`, plus styled login/register forms

## Developer Workflows

### Setup & Development

- **Initial Setup**: Run `composer run setup` (installs deps, copies .env, generates key, migrates DB, builds assets)
- **Development Server**: Use `composer run dev` for concurrent execution of:
    - `php artisan serve` (app server)
    - `php artisan queue:listen` (background jobs)
    - `php artisan pail` (log tailing)
    - `npm run dev` (Vite hot reload)
- **Testing**: Run `composer run test` (clears config cache, runs PHPUnit tests)

### Database & Seeding

- **Migrations**: Standard Laravel migrations in `database/migrations/`
- **Seeders**: `database/seeders/DatabaseSeeder.php` creates test users:
    - Admin: username 'admin', email 'admin@example.com', password 'password'
    - User: username 'user', email 'user@example.com', password 'password'
    - 5 additional random users with 'user' role
- **Factories**: `UserFactory` generates users without roles (update factory if needed for role-specific testing)

## Code Patterns & Conventions

### Authentication & Authorization

- **Login Field**: Accepts both username and email in single 'username' field
- **Registration**: Creates users with default 'user' role, requires name, email, password confirmation
- **Role Checking**: Use `auth()->user()->role === 'exact_role'` (not `in_array` or similar)
- **Middleware Usage**: Apply `middleware('role:admin')` or `middleware('role:user')` to route groups
- **Error Messages**: Use Indonesian text for user-facing errors (e.g., "Anda tidak memiliki akses ke halaman ini.")

### Frontend Assets

- **CSS Framework**: Tailwind CSS v4 with custom font stack ('Instrument Sans')
- **Build Tool**: Vite with Laravel plugin, watches `resources/css/app.css` and `resources/js/app.js`
- **JavaScript**: Minimal setup with axios globally available as `window.axios`

### Testing

- **Test Structure**: Feature tests in `tests/Feature/`, Unit in `tests/Unit/`
- **Base Class**: Extends `Tests\TestCase` with standard Laravel testing traits

### File Structure Examples

- **Controllers**: Place in `app/Http/Controllers/` (e.g., `LoginController`)
- **Middleware**: `app/Http/Middleware/` with alias registration in `bootstrap/app.php`
- **Views**: Blade templates in `resources/views/`, organized by feature (admin/, user/)
- **Routes**: All web routes in `routes/web.php`, grouped by middleware

## Common Tasks

- **Add New Role**: Update User migration enum, RoleMiddleware logic, and routes
- **Create Protected Route**: Add to appropriate middleware group in `routes/web.php`
- **Add User Fields**: Update User model `$fillable`, migration, and factory
- **Style Views**: Use Tailwind classes directly in Blade templates (no custom CSS unless necessary)

## Dependencies

- **PHP**: ^8.2 with Laravel Framework ^12.0
- **Frontend**: Tailwind CSS ^4.0, Vite ^7.0, axios ^1.11
- **Dev Tools**: Pint (code style), Sail (Docker), Pail (logs), Concurrently (dev script)</content>
  <parameter name="filePath">/Applications/XAMPP/xamppfiles/htdocs/belajar/php_04/.github/copilot-instructions.md

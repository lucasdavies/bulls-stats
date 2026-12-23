# Agent Guide: Symfony Micro Starter

This project is a lightweight Symfony starter kit that integrates Laravel's Eloquent ORM and Phinx migrations. It is designed for developers who prefer the Symfony framework but enjoy Eloquent's developer experience.

## Core Tech Stack

- **Framework**: Symfony 8.x (Micro Kernel)
- **ORM**: Laravel Eloquent 13.x (`illuminate/database`)
- **Migrations/Seeds**: Phinx (`robmorgan/phinx`)
- **Templating**: Twig
- **Frontend**: Tailwind CSS 4 + Twig
- **Assets**: Symfony Asset Mapper
- **Security**: Symfony Security Bundle with custom `EloquentUserProvider`
- **Testing**: PHPUnit

## Key Architectural Patterns

### 1. Eloquent Integration
Eloquent is booted in `src/Kernel.php`. Models live in `src/Models` and should extend `App\Models\BaseModel`.
- **Global Access**: `Capsule` is set as global, so you can use `User::where(...)` anywhere.
- **Security**: The `User` model implements Symfony's `UserInterface`.

### 2. Controller Conventions
Controllers live in `src/Http/Controllers` and extend `App\Http\Controllers\BaseController`.
- **Automatic Rendering**: The `render()` method automatically maps to a Twig template based on the route name if no view is provided.
- **Dot Notation**: View paths support dot notation (e.g., `dashboard.home` -> `templates/dashboard/home.html.twig`).
- **Route Attributes**: Routes are defined using PHP attributes directly on controller methods.

### 3. Database Management
Standard Symfony/Doctrine migrations are **NOT** used. Use Phinx instead.
- **Migrations**: `database/migrations/`
- **Seeds**: `database/seeds/`
- **Config**: `phinx.php`

## Frontend & Styling

The project uses **Tailwind CSS 4** for styling, managed via **Symfony AssetMapper**.
- **CSS**: `assets/styles/app.css` scans `templates/` for utility classes.
- **Layout**: The main layout is `templates/layout.html.twig`.

## Directory Structure

```text
├── bin/                # Symfony console
├── config/             # Symfony configuration (routes, services, packages)
├── database/           # Phinx migrations and seeds
├── public/             # Web entry point (index.php)
├── src/
│   ├── Console/        # Custom console commands
│   ├── Http/
│   │   └── Controllers/
│   ├── Models/         # Eloquent Models
│   ├── Security/       # Custom security providers/logic
│   ├── Services/       # Application service layer
│   ├── View/           # Twig extensions and components
│   └── Kernel.php      # MicroKernel definition and Eloquent booting
├── templates/          # Twig templates
└── tests/              # PHPUnit tests
```

## Common Workflows & Commands

### Database
- **Create Migration**: `vendor/bin/phinx create MyMigration`
- **Run Migrations**: `vendor/bin/phinx migrate`
- **Rollback**: `vendor/bin/phinx rollback`
- **Seed**: `vendor/bin/phinx seed:run`

### Symfony CLI
- **List Routes**: `bin/console debug:router`
- **Clear Cache**: `bin/console cache:clear`
- **Generate Key**: `bin/console generate:app-secret-key`

### Development
- **Run Tests**: `vendor/bin/phpunit`
- **Static Analysis**: `vendor/bin/phpstan analyse`
- **Assets**: `php bin/console tailwind:build --watch`

## Coding Standards
- Use PHP 8.5+ features.
- Prefer constructor property promotion.
- Controllers should be thin; move complex logic to Services if needed.
- Models should use Eloquent's `$guarded` or `$fillable`.

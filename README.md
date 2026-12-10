# بزمِ سخن — PoetryPortal

**لفظوں کی خوشبو، خیالوں کی روشنی**

PoetryPortal is an Urdu poetry portal designed to make Urdu literature accessible to students, researchers, poetry enthusiasts, and the general public.

## Project overview

The portal supports the discovery and reading of Urdu poetry, poets and collections, structured poetry layouts, editorial management, and community contributions.

## Technology

- PHP 8.2 or later
- Laravel 12
- Filament 4
- Livewire 3
- MySQL-compatible database
- Composer
- Node.js and npm
- Vite

## Development setup

1. Clone the repository.
2. Install PHP dependencies using `composer install`.
3. Install JavaScript dependencies using `npm ci`.
4. Copy `.env.example` to `.env`.
5. Configure your local database and environment settings.
6. Generate a local application key using `php artisan key:generate`.
7. Build frontend assets using `npm run build`.
8. Configure the database before running migrations.

## Deployment notes

- Configure production environment variables outside version control.
- Use a production database configured for the hosting environment.
- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Point the web server document root to Laravel's `public` directory.
- Never expose `.env`, application source files, dependency directories, or database backups through the public web root.
- Never use development credentials in production.

## Security

Never commit application keys, passwords, access tokens, private keys, database exports, or production environment files.

## Project status

This repository is a deployment snapshot of the PoetryPortal application. Features and deployment requirements may evolve as development continues.

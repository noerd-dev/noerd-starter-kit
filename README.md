# Noerd Starter Kit

A Laravel starter kit powered by [Noerd](https://github.com/noerd-dev/noerd) - build YAML-driven admin panels with Livewire 4.

## Requirements

- PHP 8.2+
- MySQL
- Node.js 18+
- Composer

## Installation

```bash
laravel new my-app --using=noerd/noerd-starter-kit
```

## Setup

After installation, configure your MySQL database in `.env`:

```ini
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=
```

Then run the setup commands:

```bash
php artisan migrate
php artisan noerd:create-tenant --default
php artisan noerd:create-admin
php artisan db:seed
```

## Development

Start the development server:

```bash
composer dev
```

Or in separate terminals:

```bash
php artisan serve
npm run dev
```

## Creating Modules

Create new modules in `app-modules/` to extend your application. Each module is independent and can contain its own models, views, migrations, and tests.

## Documentation

For full documentation, visit the [Noerd repository](https://github.com/noerd-dev/noerd).

## License

MIT

# TalentBridge Jobs — Engineering & Data Science Job Board (Pure Laravel)

A crisp, lightweight recruitment & technical job board platform built with **Pure Laravel**, **Blade**, **Tailwind CSS**, **Alpine.js**, and **SQLite** (zero Filament)—customized and deployed by **Muhammad Hashim** ([hashim.me.uk](https://hashim.me.uk/)).

![TalentBridge Jobs Board](./screenshots/preview.png)

![TalentBridge Role Detail View](./screenshots/secondary.png)

## Highlights
- **Pure Laravel Blade + Tailwind + Alpine.js:** Fast server-rendered job directory with instant keyword search (`?s=...`), clickable stack tag pills (`?tag=...`), and featured highlighted listings.
- **Role Detail & Click Analytics:** Dedicated role views with formatted HTML/Markdown descriptions, role summary cards, and click-tracked employer apply links.
- **Employer Portal & Job Submission:** Built-in Laravel Breeze authentication, employer dashboard for active listings, and self-service job posting form (`/new`).
- **Zero-Backend Demo Mode:** Pre-seeded SQLite database featuring curated Backend, Distributed Systems, NGINX/Redis, and Data Science roles.

## Local Development
```bash
cp .env.example .env
# Set DB_CONNECTION=sqlite
touch database/database.sqlite
composer install
php artisan key:generate
php artisan migrate --force --seed
php artisan serve --host=127.0.0.1 --port=4367
```

## License & Attribution
Customized from the MIT-licensed **[aschmelyun/laravel-job-board](https://github.com/aschmelyun/laravel-job-board)** open-source project by Andrew Schmelyun. The original MIT `LICENSE` is preserved in full.

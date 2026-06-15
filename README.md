# Lone Digger

Lone Digger is a Laravel 12 event ticketing application for customers, organizers, and admins. It includes dark responsive Blade views, role middleware, booking and payment workflows, QR ticket issuing, dashboards, Chart.js reporting, seeders, factories, and production-oriented validation.

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
npm run build
php artisan serve
```

Demo accounts use the password `password`:

- `admin@lonedigger.test`
- `organizer@lonedigger.test`
- `customer@lonedigger.test`

## Notes

- Configure MySQL in `.env` before migrating.
- QR images are generated when an organizer or admin approves a payment.
- Ticket PDFs use `barryvdh/laravel-dompdf`.

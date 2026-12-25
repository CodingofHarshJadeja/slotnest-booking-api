# SlotNest – Salon / Turf Booking REST API

A REST API built with Laravel to book time slots for salon services or a turf.

## Features
- Register, login and logout with Laravel Sanctum tokens
- Admin and customer roles
- Free slot list for any date
- Double booking prevented with a database transaction and row lock
- Cancel upcoming bookings
- Feature tests

## Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
Set your MySQL details in `.env` before migrating.

Demo admin (local only): `admin@slotnest.test` / `password`

## Endpoints
| Method | URL | Access |
|---|---|---|
| POST | /api/register | Public |
| POST | /api/login | Public |
| POST | /api/logout | Logged in |
| GET | /api/services | Public |
| GET | /api/services/{id}/slots?date=YYYY-MM-DD | Public |
| POST | /api/services | Admin |
| PATCH | /api/services/{id} | Admin |
| GET | /api/bookings | Logged in |
| POST | /api/bookings | Logged in |
| PATCH | /api/bookings/{id}/cancel | Owner or admin |

Send `Accept: application/json`, and `Authorization: Bearer <token>` for protected routes.

## Tests
`php artisan test`

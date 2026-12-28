# SlotNest Salon

A salon booking website and REST API built with Laravel. Customers pick a service and a free time slot, and staff manage everything from an admin panel.

## Features

**Customers**
- Register, log in and reset a forgotten password
- See services with price and duration
- Book a free slot, view and cancel bookings
- Confirmation email after booking (queued)

**Admins**
- Dashboard with upcoming bookings and monthly earnings
- Manage services
- Filter all bookings by date, status and customer
- Add walk-in bookings
- Mark bookings as completed or no-show

**Super admin**
- Add and remove admins

**Booking safety**
- The website and API share one `BookingService`, which uses a database transaction and row lock to prevent double booking

## Tech

Laravel, MySQL, Blade, Bootstrap, JavaScript (Fetch API), SweetAlert2, Sanctum, PHPUnit

## Screenshots

![Home page](screenshots/site-home.png)
![Booking page](screenshots/site-booking.png)
![Admin dashboard](screenshots/site-admin.png)

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Set your MySQL details in `.env`, then:

```bash
php artisan migrate --seed
php artisan db:seed --class=SalonSeeder
php artisan db:seed --class=SuperAdminSeeder
php artisan serve
```

To send queued emails, run this in a second terminal:

```bash
php artisan queue:work
```

Demo logins (local only):

| Role | Email | Password |
|---|---|---|
| Super admin | `super@slotnest.test` | `password` |
| Admin | `admin@slotnest.test` | `password` |

Admins log in from the **Admin** tab. Set `SUPER_ADMIN_PASSWORD` in `.env` before seeding on any server.

## API endpoints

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

```bash
php artisan test
```

## Known limits

- Slots are blocked per service, not per stylist
- Earnings use the current service price

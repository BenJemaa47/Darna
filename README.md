<<<<<<< HEAD
# Darna Real Estate Management

Darna is a Laravel 13 real estate platform with authentication, role-based authorization, property management, visits, contracts, notifications, and an admin dashboard.

## Features

- Admin, owner, and client accounts
- Property creation, editing, deletion, filtering, and pagination
- Property visit requests and status management
- Rental and sale contracts
- Database notifications with a notification bell and center
- Admin statistics and Chart.js analytics
- MySQL/XAMPP support

## Requirements

- PHP 8.3 or newer
- Composer
- XAMPP or another MySQL server
- Node.js and npm for frontend assets

## Installation

1. Start Apache and MySQL from XAMPP.

2. Install dependencies:

```bash
composer install
npm install
```

3. Create the environment file if it does not exist:

```bash
cp .env.example .env
php artisan key:generate
```

4. Configure MySQL in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=DarnaDB
DB_USERNAME=root
DB_PASSWORD=
```

5. Create `DarnaDB` in phpMyAdmin or with MySQL:

```sql
CREATE DATABASE DarnaDB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

6. Migrate and seed:

```bash
php artisan migrate:fresh --seed --force
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Development Password

All seeded accounts use:

```text
password
```

This password is for local development only. Change it before production deployment.

## Seeded Accounts

| Role | Email | Password |
|---|---|---|
| Admin | `admin@darna.tn` | `password` |
| Owner | `owner1@darna.tn` | `password` |
| Owner | `owner2@darna.tn` through `owner5@darna.tn` | `password` |
| Client | `client1@darna.tn` through `client10@darna.tn` | `password` |

The seeder creates:

- 1 administrator
- 5 owners
- 10 clients
- 20 properties
- 15 visits
- 10 contracts

## Automated Tests

### Test Database

`phpunit.xml` uses a dedicated MySQL test database named `DarnaDB_test`.

Create it from phpMyAdmin or MySQL:

```sql
CREATE DATABASE DarnaDB_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

For XAMPP, the normal test settings are:

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_USERNAME=root
DB_PASSWORD=
```

### Run the Suite

```bash
php artisan test --compact
```

Run only one test file:

```bash
php artisan test --compact tests/Feature/PropertyCrudTest.php
php artisan test --compact tests/Feature/VisitManagementTest.php
php artisan test --compact tests/Feature/ContractManagementTest.php
php artisan test --compact tests/Feature/NotificationTest.php
php artisan test --compact tests/Feature/AdminDashboardTest.php
php artisan test --compact tests/Feature/SecurityAuditTest.php
```

Run a specific test:

```bash
php artisan test --compact --filter=test_owner_can_create_property
```

RefreshDatabase is used in feature tests, so tests create and roll back an isolated test database schema and data.

## Manual Testing

### Authentication

1. Open `/register`.
2. Register as a client and confirm the redirect to `/client/dashboard`.
3. Register as an owner and confirm the redirect to `/owner/dashboard`.
4. Attempt to submit `role=admin`; registration must fail with a validation error.
5. Log in with a seeded account.
6. Confirm incorrect passwords fail and correct passwords succeed.
7. Log out and confirm protected routes redirect to `/login`.

### Properties

Sign in as `owner1@darna.tn`:

1. Open `/properties/create`.
2. Create a property with valid and invalid values.
3. Confirm negative price and surface values fail validation.
4. Open `/owner/dashboard` and edit the property.
5. Attempt to edit or delete another owner's property; access must be denied.

Sign in as a client:

1. Open `/properties`.
2. Confirm only available properties are visible.
3. Apply city, type, transaction, price, surface, and bedroom filters together.
4. Confirm filters remain after pagination.
5. Open a property and confirm visit booking is available.

Sign in as an admin:

1. Open `/admin/dashboard`.
2. Confirm properties can be viewed, edited, and deleted across owners.
3. Confirm a property with contract history cannot be deleted.

### Visits

Sign in as a client:

1. Open an available property.
2. Select a future date and add notes.
3. Submit a visit request.
4. Open `/client/dashboard` or `/visits`.
5. Confirm past dates are rejected.
6. Confirm a conflicting pending or accepted appointment is rejected.
7. Cancel pending or accepted visits only.

Sign in as an owner:

1. Open `/visits`.
2. Confirm only visits for owned properties are visible.
3. Accept or reject pending requests.
4. Complete accepted requests.
5. Attempt to manage another owner's visit; access must be denied.

Sign in as an admin:

1. Open `/visits`.
2. Filter by status, date, property, owner, or period.
3. Confirm all visits are visible and status actions are available.

### Contracts

Sign in as an owner or admin:

1. Open `/contracts/create`.
2. Create a rental contract with an end date after the start date.
3. Create a sale contract without an end date.
4. Confirm sale contracts with an end date fail validation.
5. Confirm a second active contract for the same property is rejected.
6. Complete or cancel a contract.
7. Confirm the property becomes rented, sold, or available as appropriate.

Sign in as a client:

1. Open `/contracts`.
2. Confirm only personal contracts are visible.
3. Confirm the client cannot create or modify contracts.

### Notifications

1. Book a visit as a client and confirm the owner receives a notification.
2. Accept or reject a visit and confirm the client receives a notification.
3. Cancel a visit and confirm the owner receives a notification.
4. Create or cancel a contract and confirm the client receives a notification.
5. Publish a property and confirm administrators receive a notification.
6. Open the notification bell and confirm the unread count updates.
7. Mark individual or all notifications as read.
8. Delete a notification.
9. Attempt to open or delete another user's notification; access must be denied.

### Admin Dashboard

Sign in as `admin@darna.tn`:

1. Open `/admin/dashboard`.
2. Verify user, property, visit, and contract totals.
3. Verify all charts populate from database records.
4. Open `/admin/users`.
5. Search by name, email, or phone.
6. Filter users by role.
7. Edit a user and safely change their role.
8. Confirm an administrator cannot delete themselves.
9. Confirm users with related records cannot be deleted.

## Key Routes

| Area | Route |
|---|---|
| Login | `/login` |
| Registration | `/register` |
| Admin dashboard | `/admin/dashboard` |
| Owner dashboard | `/owner/dashboard` |
| Client dashboard | `/client/dashboard` |
| Properties | `/properties` |
| Visits | `/visits` |
| Contracts | `/contracts` |
| Notifications | `/notifications` |
| User management | `/admin/users` |

## Quality Checks

Before deployment, run:

```bash
vendor/bin/pint --format agent
php artisan view:clear
php artisan view:cache
php artisan test --compact
composer audit
```

Useful route and database checks:

```bash
php artisan route:list --except-vendor
php artisan migrate:status
php artisan about
```

## Security Notes

- State-changing web routes use Laravel CSRF protection.
- Protected resources use policies and role middleware.
- Owners are restricted to their own properties and visits.
- Clients are restricted to their own visits and contracts.
- Administrators are required for admin dashboards and user management.
- Blade output is escaped; no raw `{!! !!}` output is used.
- Login and registration routes are throttled.
- Passwords are hashed.
- Database notifications are scoped to their owning user.

## Test Data Warning

The seeded `password` value is intentionally known for development. Never reuse it in staging or production, and reset demo credentials before deployment.
=======
# Darna
>>>>>>> a037e9ae28284180ebc3ad9813c6ae90637aa5a7

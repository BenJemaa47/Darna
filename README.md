# Darna — Real Estate Management Platform

Darna is a full-stack real estate web application built with Laravel. It connects property owners, clients, and administrators through property listings, visit scheduling, contracts, notifications, and role-specific dashboards.

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-38B2AC?logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

## Table of Contents

- [Features](#features)
- [Screenshots and Diagrams](#screenshots-and-diagrams)
- [System Architecture](#system-architecture)
- [Database Model](#database-model)
- [Roles and Permissions](#roles-and-permissions)
- [Core Workflows](#core-workflows)
- [Technology Stack](#technology-stack)
- [Requirements](#requirements)
- [Installation](#installation)
- [Seeded Accounts](#seeded-accounts)
- [Running the Application](#running-the-application)
- [Testing](#testing)
- [Manual Testing](#manual-testing)
- [Project Structure](#project-structure)
- [Security](#security)
- [Quality Checks](#quality-checks)

## Features

- Role-based admin, owner, and client experiences
- Property listings with search, filtering, sorting, pagination, and image uploads
- Interactive property map for geolocated listings
- Visit requests, approval, rejection, completion, and cancellation
- Rental and sale contract management
- Automatic property status synchronization for active contracts
- Database notifications for visits, contracts, and newly published properties
- Admin analytics with Chart.js dashboards
- User management and role editing
- Search, pagination, and status filters across major resources
- Laravel Fortify authentication, password reset, email verification, 2FA, and passkeys

## Screenshots and Diagrams

### Application Architecture

```mermaid
flowchart LR
    Browser[Web Browser] -->|HTTP / HTTPS| Laravel[Laravel Application]
    Laravel --> Blade[Blade Views]
    Laravel --> Routes[Web Routes]
    Routes --> Middleware[Auth and Role Middleware]
    Middleware --> Controllers[Controllers]
    Controllers --> Requests[Form Request Validation]
    Controllers --> Policies[Policies]
    Controllers --> Models[Eloquent Models]
    Models --> Database[(SQLite / MySQL)]
    Controllers --> Storage[(Public File Storage)]
    Controllers --> Notifications[Database Notifications]
    Blade --> Tailwind[Tailwind CSS]
    Blade --> Vite[Vite Assets]
    Blade --> ChartJS[Chart.js]
```

### Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ PROPERTIES : owns
    USERS ||--o{ VISITS : requests
    USERS ||--o{ CONTRACTS : signs
    PROPERTIES ||--o{ VISITS : receives
    PROPERTIES ||--o{ CONTRACTS : has

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string phone
        enum role "admin owner client"
        timestamp email_verified_at
        timestamp created_at
        timestamp updated_at
    }

    PROPERTIES {
        bigint id PK
        bigint owner_id FK
        string title
        text description
        string image_path
        enum type "apartment house villa land commercial"
        enum transaction_type "sale rent"
        decimal price
        decimal surface
        string address
        string city
        string postal_code
        decimal latitude
        decimal longitude
        integer bedrooms
        integer bathrooms
        enum status "available rented sold"
        integer views
        timestamp created_at
        timestamp updated_at
    }

    VISITS {
        bigint id PK
        bigint property_id FK
        bigint client_id FK
        datetime visit_date
        enum status "pending accepted rejected completed cancelled"
        text notes
        timestamp created_at
        timestamp updated_at
    }

    CONTRACTS {
        bigint id PK
        bigint property_id FK
        bigint client_id FK
        enum contract_type "rent sale"
        date start_date
        date end_date
        decimal amount
        enum status "active completed cancelled"
        timestamp created_at
        timestamp updated_at
    }
```

## System Architecture

```mermaid
flowchart TB
    subgraph Public[Public Features]
        Home[Home Page]
        Listing[Property Listings]
        Map[Property Map]
        Details[Property Details]
    end

    subgraph Auth[Authentication]
        Login[Login]
        Register[Registration]
        Reset[Password Reset]
        Verify[Email Verification]
    end

    subgraph Owner[Owner Features]
        OwnerDashboard[Owner Dashboard]
        ManageProperty[Manage Properties]
        ManageVisits[Manage Visits]
        OwnerContracts[Manage Contracts]
    end

    subgraph Client[Client Features]
        ClientDashboard[Client Dashboard]
        RequestVisit[Request Visits]
        ViewContracts[View Contracts]
    end

    subgraph Admin[Admin Features]
        AdminDashboard[Analytics Dashboard]
        UserManagement[User Management]
        ManageAll[Manage All Resources]
    end

    Public --> Auth
    Auth --> Owner
    Auth --> Client
    Auth --> Admin
```

## Roles and Permissions

| Capability | Guest | Client | Owner | Admin |
|---|:---:|:---:|:---:|:---:|
| View property listings and details | Yes | Yes | Yes | Yes |
| Create property listing | No | No | Yes | Yes |
| Edit/delete own property | No | No | Yes | Yes |
| Edit/delete any property | No | No | No | Yes |
| Request a property visit | No | Yes | No | No |
| Cancel own visit | No | Yes | No | No |
| Accept/reject visits for own properties | No | No | Yes | Yes |
| Create contracts | No | No | Yes | Yes |
| View own contracts | No | Yes | Yes | Yes |
| View all contracts | No | No | No | Yes |
| Manage users and roles | No | No | No | Yes |
| Access admin analytics | No | No | No | Yes |
| Receive database notifications | No | Yes | Yes | Yes |

## Core Workflows

### Visit Request Lifecycle

```mermaid
stateDiagram-v2
    [*] --> Pending: Client requests visit
    Pending --> Accepted: Owner or admin accepts
    Pending --> Rejected: Owner or admin rejects
    Pending --> Cancelled: Client cancels
    Accepted --> Completed: Visit is completed
    Accepted --> Cancelled: Client cancels
    Accepted --> Rejected: Owner or admin rejects
    Rejected --> [*]
    Completed --> [*]
    Cancelled --> [*]
```

### Contract and Property Status Workflow

```mermaid
flowchart TD
    Start[Create Contract] --> Validate{Valid contract?}
    Validate -->|No| Error[Validation error]
    Validate -->|Yes| Transaction{Active contract already exists?}
    Transaction -->|Yes| Error
    Transaction -->|No| Save[Create contract]
    Save --> Active{Status is active?}
    Active -->|No| Keep[Keep property status unchanged]
    Active -->|Yes| RentOrSale{Contract type?}
    RentOrSale -->|Rent| Rented[Set property to rented]
    RentOrSale -->|Sale| Sold[Set property to sold]
    Rented --> Sync
    Sold --> Sync
    Sync[Complete or cancel contract] --> Remaining{Other active contract?}
    Remaining -->|Yes| KeepStatus[Keep rented or sold status]
    Remaining -->|No| Available[Set property to available]
```

### Notification Flow

```mermaid
sequenceDiagram
    actor Client
    participant App as Darna
    participant Owner
    participant Admin

    Client->>App: Request property visit
    App->>Owner: Notify "New visit request"
    Owner->>App: Accept or reject visit
    App->>Client: Notify visit decision

    Owner->>App: Create contract
    App->>Client: Notify "New contract created"
    Owner->>App: Cancel contract
    App->>Client: Notify contract cancellation

    Owner->>App: Publish property
    App->>Admin: Notify "New property published"
```

## Technology Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 13, PHP 8.3 |
| Frontend | Blade, Tailwind CSS 4, Alpine.js-compatible browser JavaScript |
| Build | Vite 8 |
| Database | SQLite by default, MySQL/MariaDB supported |
| Authentication | Laravel Fortify with 2FA and passkeys |
| Authorization | Policies and role middleware |
| Notifications | Laravel database notifications |
| Analytics | Chart.js |
| Testing | PHPUnit 12 |
| Code Style | Laravel Pint |

## Requirements

- PHP 8.3 or newer
- Composer 2
- Node.js 20 or newer
- npm
- SQLite or MySQL/MariaDB
- PHP extensions commonly required by Laravel: `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pdo`, `session`, `tokenizer`, `xml`

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/BenJemaa47/Darna.git
cd Darna
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Configure the environment

```bash
cp .env.example .env
php artisan key:generate
```

SQLite is configured in `.env.example`:

```env
DB_CONNECTION=sqlite
```

Create the SQLite database if it does not exist:

```bash
touch database/database.sqlite
```

For MySQL/XAMPP, configure:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=DarnaDB
DB_USERNAME=root
DB_PASSWORD=
```

Create the database:

```sql
CREATE DATABASE DarnaDB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Prepare the database and assets

```bash
php artisan migrate:fresh --seed
npm run build
```

## Seeded Accounts

All seeded accounts use `password` for local development only.

| Role | Email |
|---|---|
| Admin | `admin@darna.tn` |
| Owners | `owner1@darna.tn` through `owner5@darna.tn` |
| Clients | `client1@darna.tn` through `client10@darna.tn` |

The default seeder also creates 20 properties, 15 visits, and 10 contracts.

> Never use these credentials in staging or production.

## Running the Application

Start the Laravel server:

```bash
php artisan serve
```

For frontend development with hot reloading:

```bash
npm run dev
```

Open `http://127.0.0.1:8000`.

## Testing

Create a MySQL test database when using MySQL:

```sql
CREATE DATABASE DarnaDB_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Run the complete suite:

```bash
php artisan test --compact
```

Run one test file:

```bash
php artisan test --compact tests/Feature/AuthenticationAuthorizationTest.php
php artisan test --compact tests/Feature/PropertyCrudTest.php
php artisan test --compact tests/Feature/VisitManagementTest.php
php artisan test --compact tests/Feature/ContractManagementTest.php
php artisan test --compact tests/Feature/NotificationTest.php
php artisan test --compact tests/Feature/AdminDashboardTest.php
```

Run one test method:

```bash
php artisan test --compact --filter=test_owner_can_create_property
```

## Manual Testing

1. Register as a client or owner and verify the role-specific dashboard redirect.
2. Create a property as an owner; verify another owner cannot edit or delete it.
3. Add a property to the listings and filter it by city, type, transaction, price, area, and bedrooms.
4. Request a visit as a client and confirm the owner receives a notification.
5. Accept or reject the visit and confirm the client receives a notification.
6. Create an active rental or sale contract and verify property status changes.
7. Complete or cancel the contract and verify the property becomes available.
8. Open the admin dashboard and verify the charts and database totals.
9. Search and filter users, update roles, and verify protected deletion rules.
10. Confirm notifications can be read, marked as read, opened, and deleted only by their owner.

## Project Structure

```text
app/
├── Actions/              # Fortify actions
├── Http/
│   ├── Controllers/      # HTTP request handlers
│   ├── Middleware/       # Role middleware
│   └── Requests/         # Form request validation
├── Models/               # Eloquent models and relationships
├── Notifications/        # Database notification payloads
├── Policies/             # Authorization rules
└── Providers/            # Laravel service providers

database/
├── migrations/           # Database schema
├── factories/            # Test and seed data factories
└── seeders/              # Demo data seeders

resources/views/          # Blade templates and layouts
routes/web.php            # Web routes
 tests/                    # PHPUnit test suite
```

## Security

- All state-changing web routes use Laravel CSRF protection.
- Authentication is required for private routes.
- Role middleware and policies restrict resource access.
- Form Requests validate incoming property, visit, and contract data.
- Owners can manage only their own properties and related visits.
- Clients can manage only their own visits and view their own contracts.
- Only administrators can access user management and admin dashboards.
- Passwords are hashed and credentials are never stored in plain text.
- Blade output is escaped by default.
- Database notifications are scoped to their receiving user.
- Contract creation and property status updates use database transactions.

## Quality Checks

```bash
vendor/bin/pint --format agent
php artisan view:clear
php artisan view:cache
php artisan test --compact
composer audit
```

Useful operational checks:

```bash
php artisan route:list --except-vendor
php artisan migrate:status
php artisan about
```

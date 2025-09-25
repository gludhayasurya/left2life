# Left2Life Backend (Laravel 12)

A Laravel 12 API backend for a food donation platform.

## Requirements
- PHP 8.2+
- Composer
- PostgreSQL 14+

## Setup
1. Copy env and set app key
```
cp .env.example .env
php artisan key:generate
```
2. Configure database in `.env`
```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=left2life
DB_USERNAME=left2life
DB_PASSWORD=left2life
```
3. Install dependencies
```
composer install
```
4. Install Breeze API scaffolding (already installed here)
```
php artisan breeze:install api
```
5. Run migrations and seed sample data
```
php artisan migrate --seed
```
6. Serve
```
php artisan serve
```

## Authentication
- Sanctum token-based auth via Breeze API scaffolding
- Endpoints:
  - POST `api/register`
  - POST `api/login`
  - POST `api/logout` (auth required)

## Roles
- `donor`, `receiver`, `admin` stored on `users.role`.

## Entities
- User
- Organization
- FoodDonation
- Pickup

## API Endpoints
- Donations
  - GET `api/donations` (query: `status`)
  - POST `api/donations` (auth) body: `food_type`, `quantity`, `location`, `expiry_time`
  - GET `api/donations/{id}`
  - PUT `api/donations/{id}` (auth)
  - DELETE `api/donations/{id}` (auth)
  - POST `api/donations/{id}/assign` (auth) body: `organization_id`
  - POST `api/donations/{id}/pickup` (auth) body: `volunteer_name`, `volunteer_phone`, `pickup_time`
  - POST `api/donations/{id}/status` (auth) body: `status` in `[pending, assigned, picked_up, delivered, completed]`
- Organizations
  - GET `api/organizations`
  - POST `api/organizations` (auth)
  - GET `api/organizations/{id}`
  - PUT `api/organizations/{id}` (auth)
  - DELETE `api/organizations/{id}` (auth)

## Architecture
- Routes → Controllers → Services → Models
- Resources serialize JSON for frontend

## Seeded Data
- Users: 1 admin, 2 donors, 2 receivers
- Organizations: 2
- Donations: 3 pending

## Development
- Run tests: `php artisan test`
- Lint: `./vendor/bin/pint`

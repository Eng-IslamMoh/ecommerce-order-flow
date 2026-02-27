# E-commerce Order Flow (Laravel)

Simple store + admin flow built with Laravel.

## Requirements

- PHP 8.2+
- Composer

## Local setup

1. Install dependencies

    - composer install

2. Create env file

    - cp .env.example .env
    - php artisan key:generate

3. Database + seed

   - php artisan migrate
   - php artisan db:seed

4. Run server

    - php artisan serve

Base URL:

http://127.0.0.1:8000/

## Notes

- Uses SQLite to keep the environment setup simple and portable.
- Uses session storage for the cart to avoid persisting cart state in the database.
  This keeps the database focused on the core entities (products and orders) and avoids extra write load.
  File sessions are used to keep the setup simple (no Redis required) for local evaluation.
- During checkout, the code uses pessimistic locking (`lockForUpdate`) when supported.
  SQLite does not support `lockForUpdate`, so it is conditionally applied when:
  `DB::connection()->getDriverName() !== 'sqlite'`.

## Key routes

- Store
  - http://127.0.0.1:8000/ (products)
  - http://127.0.0.1:8000/cart
  - http://127.0.0.1:8000/checkout

- Admin
  - http://127.0.0.1:8000/admin/orders
# task-ecommerce-order-flow

# Multi-Role Product Approval REST API

A standalone **PHP / Laravel** RESTful API implementing role-based product submission, admin approval/rejection workflows, and standardized JSON responses backed by **PostgreSQL** and **Laravel Sanctum**.

## Architecture & Highlights

- **Authentication:** Token-based authentication via **Laravel Sanctum** (`auth:sanctum`).
- **Role-Based Access Control:** Custom `VendorMiddleware` and `AdminMiddleware` enforcing endpoint-level permissions.
- **Database:** **PostgreSQL** validation targeting the `pgsql_products` connection (`exists:pgsql_products.products,id`).
- **Standardized Responses:** Reusable `ApiResponseTrait` (`successResponse`, `createdResponse`, `validationErrorResponse`, `notFoundResponse`).
- **Key Files:** `routes/api.php`, `AuthController.php`, `ProductController.php`, `AdminMiddleware.php`, `VendorMiddleware.php`, `ApiResponseTrait.php`.

## API Endpoints

| Method | Endpoint | Access | Description |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | Public | Register a new user account |
| `POST` | `/api/login` | Public | Authenticate and issue a Sanctum Bearer token |
| `GET` | `/api/products` | Authenticated (`auth:sanctum`) | List all **approved** products |
| `POST` | `/api/products` | Vendor (`auth:sanctum`, `vendor`) | Submit a new product (`name`, `price`, `stock`, `description`) |
| `PUT` | `/api/products/approve` | Admin (`auth:sanctum`, `admin`) | Approve or reject a pending product (`product_id`, `status`) |

## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
# Configure PostgreSQL settings (including pgsql_products) in .env
php artisan migrate
php artisan serve
```

## Testing

Import the routes into **Postman**, authenticate via `/api/login`, and pass the returned token in `Authorization: Bearer <token>`.

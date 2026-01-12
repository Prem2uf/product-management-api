# Product Management API - Setup Guide

## Overview
This is a comprehensive Laravel API system with Admin and Seller functionality for product management with multiple brands support.

## Features

### Admin Side:
1. **Admin Login API** - Returns access token with role
2. **Create Seller API** - Create new sellers with validation
3. **List Sellers API** - Paginated listing of all sellers

### Seller Side:
1. **Seller Login API** - Returns access token with role
2. **Add Product API** - Add products with multiple brands and images
3. **List Products API** - Paginated listing of seller's products with PDF links
4. **Delete Product API** - Delete seller's own products
5. **Generate PDF API** - Generate detailed PDF reports for products

## Installation & Setup

### 1. Clone and Install Dependencies
```bash
git clone <repository-url>
cd <project-directory>
composer install
npm install
```

### 2. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Configuration
Update your `.env` file with database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Run Migrations and Seeders
```bash
php artisan migrate
php artisan db:seed
```

### 5. Storage Link (for image uploads)
```bash
php artisan storage:link
```

### 6. Start the Server
```bash
php artisan serve
```

## Default Admin Credentials
- **Email:** admin@example.com
- **Password:** password123

## API Endpoints

### Admin APIs
- `POST /api/admin/login` - Admin login
- `POST /api/admin/sellers` - Create seller (requires admin token)
- `GET /api/admin/sellers` - List sellers with pagination (requires admin token)

### Seller APIs
- `POST /api/seller/login` - Seller login
- `POST /api/seller/products` - Add product with brands (requires seller token)
- `GET /api/seller/products` - List products with pagination (requires seller token)
- `DELETE /api/seller/products/{id}` - Delete product (requires seller token)
- `GET /api/seller/products/{id}/pdf` - Generate product PDF (requires seller token)

## Postman Collection

Import the `postman_collection.json` file into Postman to test all APIs.

### Collection Variables:
- `base_url`: http://localhost:8000 (or your server URL)
- `admin_token`: Set after admin login
- `seller_token`: Set after seller login
- `product_id`: Set to test product-specific endpoints

## API Usage Examples

### 1. Admin Login
```json
POST /api/admin/login
{
    "email": "admin@example.com",
    "password": "password123"
}
```

### 2. Create Seller
```json
POST /api/admin/sellers
Authorization: Bearer {admin_token}
{
    "name": "John Doe",
    "email": "john@example.com",
    "mobile_no": "+1234567890",
    "country": "USA",
    "state": "California",
    "skills": ["PHP", "Laravel", "JavaScript"],
    "password": "password123",
    "password_confirmation": "password123"
}
```

### 3. Add Product (Form Data)
```
POST /api/seller/products
Authorization: Bearer {seller_token}
Content-Type: multipart/form-data

name: Mouse
description: High quality computer mouse
brands[0][name]: Dell
brands[0][detail]: Dell branded mouse
brands[0][price]: 1000
brands[0][image]: [file upload]
brands[1][name]: HP
brands[1][detail]: HP branded mouse
brands[1][price]: 2000
brands[1][image]: [file upload]
```

## Database Schema

### Users Table
- id, name, email, mobile_no, country, state, skills (JSON), role, password, timestamps

### Products Table
- id, name, description, seller_id, timestamps

### Brands Table
- id, product_id, name, detail, image, price, timestamps

## Features Implemented

✅ **Authentication & Authorization**
- Sanctum token-based authentication
- Role-based access control (Admin/Seller)
- Proper middleware protection

✅ **Validation & Error Handling**
- Custom request validation classes
- Comprehensive error messages
- Exception handling with proper HTTP status codes

✅ **File Upload**
- Image upload for brand images
- Storage in public disk with proper URLs

✅ **PDF Generation**
- Professional PDF reports for products
- Includes all product and brand details
- Downloadable format

✅ **Pagination**
- Implemented for both sellers and products listing
- Configurable per-page limits

✅ **Database Relations**
- Proper foreign key constraints
- Eloquent relationships
- Cascade delete for data integrity

## Testing the APIs

1. **Start with Admin Login** to get admin token
2. **Create a Seller** using admin token
3. **Login as Seller** to get seller token
4. **Add Products** with multiple brands
5. **List Products** to see created products
6. **Generate PDF** for any product
7. **Delete Products** as needed

## Security Features

- Password hashing using Laravel's Hash facade
- Token-based authentication with Sanctum
- Role-based authorization
- Input validation and sanitization
- File upload validation (type, size)
- CSRF protection for web routes

## Error Handling

All APIs return consistent JSON responses:
```json
{
    "success": true/false,
    "message": "Descriptive message",
    "data": {...}, // On success
    "error": "Error details" // On failure
}
```

## File Structure

```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── AdminController.php
│   │   ├── SellerController.php
│   │   └── ProductController.php
│   └── Requests/
│       ├── CreateSellerRequest.php
│       ├── LoginRequest.php
│       └── CreateProductRequest.php
├── Models/
│   ├── User.php
│   ├── Product.php
│   └── Brand.php
database/
├── migrations/
└── seeders/
resources/
└── views/
    └── pdf/
        └── product.blade.php
```

## Support

For any issues or questions, please check:
1. Laravel logs in `storage/logs/`
2. Database connection settings
3. File permissions for storage directory
4. Postman collection variables

## Production Deployment Notes

1. Set `APP_ENV=production` in `.env`
2. Run `php artisan config:cache`
3. Run `php artisan route:cache`
4. Set up proper file permissions
5. Configure web server (Apache/Nginx)
6. Set up SSL certificates
7. Configure database backups
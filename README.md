# Laravel E-Commerce Application - User Manual

## Overview

This is a comprehensive Laravel-based e-commerce application that supports multiple user roles (users, admins, and staff/petugas) with features like product management, shopping cart, transactions, likes/favorites, and administrative controls.

## Features

### For All Users
- User registration and authentication
- Product browsing and search
- Shopping cart functionality
- Product liking/favoriting
- Transaction history
- Responsive design

### For Administrators
- Full CRUD operations for users, products, and transactions
- Data export (Excel)
- Soft delete and restore functionality
- User role management
- Dashboard analytics
- Transaction status management

### For Staff (Petugas)
- Limited dashboard access
- View-only permissions for certain data
- Basic administrative functions

## Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- Node.js and npm
- MySQL or PostgreSQL database
- Laravel prerequisites (see Laravel documentation)

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd <project-directory>
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment configuration**
   ```bash
   cp .env.example .env
   ```
   Configure your database settings in `.env` file:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Run database migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed the database (optional)**
   ```bash
   php artisan db:seed
   ```

8. **Build assets**
   ```bash
   npm run build
   ```

9. **Start the development server**
   ```bash
   php artisan serve
   ```
   Access the application at `http://localhost:8000`

## User Roles and Permissions

### Guest Users
- View landing page
- Register new account
- Login to existing account
- Limited product browsing

### Authenticated Users (Role: 'user')
- All guest permissions
- Full product browsing and search
- Add products to cart
- Like/unlike products
- View favorites
- Create transactions
- View transaction history

### Administrators (Role: 'admin')
- All user permissions
- Manage users (CRUD, role changes, soft delete/restore)
- Manage products (CRUD, soft delete/restore, export)
- Manage transactions (CRUD, export)
- Access admin dashboard
- Data export functionality

### Staff/Petugas (Role: 'petugas')
- Limited admin access
- View dashboard
- Limited data viewing permissions

## Usage Guide

### For Regular Users

#### Registration and Login
1. Visit the landing page (`/`)
2. Click "Register" to create a new account
3. Fill in the registration form (name, email, password)
4. Login with your credentials

#### Browsing Products
1. Navigate to the products section
2. Use search functionality to find specific products
3. Click on products to view details
4. Use filters if available

#### Shopping Cart
1. From product details, click "Add to Cart"
2. Adjust quantities as needed
3. View cart contents
4. Proceed to checkout when ready

#### Liking Products
1. Click the heart icon on any product
2. View your favorites in the "Favorites" section
3. Unlike products by clicking the heart again

#### Transactions
1. Create new transactions from your cart
2. View transaction history
3. Track transaction status

### For Administrators

#### User Management
1. Access Admin Dashboard
2. Navigate to "Users" section
3. Create new users
4. Edit existing user information
5. Change user roles
6. Soft delete/restore users
7. Export user data

#### Product Management
1. Access "Products" section
2. Create new products (with image upload)
3. Edit product details
4. Soft delete/restore products
5. Export product data

#### Transaction Management
1. View all transactions
2. Edit transaction details
3. Update transaction status
4. Delete transactions
5. Export transaction data

### For Staff (Petugas)

#### Dashboard Access
1. Login with petugas credentials
2. Access limited dashboard
3. View assigned data and tasks

## API Endpoints

### Authentication
- `POST /login` - User login
- `POST /register` - User registration
- `POST /logout` - User logout

### Products
- `GET /products` - List products
- `POST /products` - Create product (admin)
- `GET /products/{id}` - Show product
- `PUT /products/{id}` - Update product (admin)
- `DELETE /products/{id}` - Delete product (admin)
- `POST /products/{product}/like` - Like/unlike product
- `GET /favorites` - User favorites
- `GET /products-export` - Export products (admin)
- `PATCH /products/{id}/restore` - Restore product (admin)
- `DELETE /products/{id}/force-delete` - Force delete product (admin)

### Transactions
- `GET /transactions` - List user transactions
- `POST /transactions` - Create transaction
- `GET /transactions/{id}` - Show transaction
- `PUT /transactions/{id}` - Update transaction
- `DELETE /transactions/{id}` - Delete transaction
- `GET /transactions/export` - Export transactions (admin)
- `PATCH /transactions/{id}/restore` - Restore transaction (admin)
- `DELETE /transactions/{id}/force-delete` - Force delete transaction (admin)

### Admin Routes
- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/users` - User management
- `GET /admin/products` - Product management
- `GET /admin/transactions` - Transaction management

## Database Schema

### Users Table
- id (primary key)
- name
- email (unique)
- password
- role (user/admin/petugas)
- timestamps
- soft deletes

### Products Table
- id (primary key)
- name
- brand
- category
- price
- stock
- description
- image
- user_id (foreign key)
- timestamps
- soft deletes

### Transactions Table
- id (primary key)
- user_id (foreign key)
- product_id (foreign key)
- quantity
- total_price
- status
- timestamps
- soft deletes

### Carts Table
- id (primary key)
- user_id (foreign key)
- product_id (foreign key)
- quantity
- timestamps

### Likes Table
- id (primary key)
- user_id (foreign key)
- product_id (foreign key)
- timestamps
- soft deletes

## Troubleshooting

### Common Issues

1. **Class not found errors**
   - Run `composer install` to install missing dependencies
   - Run `composer dump-autoload` to regenerate autoloader

2. **Database connection errors**
   - Check `.env` file for correct database credentials
   - Ensure database server is running
   - Run `php artisan migrate` if tables don't exist

3. **Permission errors**
   - Ensure web server has write permissions for `storage/` and `bootstrap/cache/` directories
   - Run `chmod -R 755 storage/` and `chmod -R 755 bootstrap/cache/`

4. **Asset compilation errors**
   - Run `npm install` to install Node dependencies
   - Run `npm run build` or `npm run dev` for asset compilation

5. **Route not found errors**
   - Clear route cache: `php artisan route:clear`
   - Clear config cache: `php artisan config:clear`

### Debug Mode
Enable debug mode in `.env`:
```env
APP_DEBUG=true
```

### Logs
Check Laravel logs in `storage/logs/laravel.log` for detailed error information.

## Security Features

- CSRF protection on all forms
- Input validation and sanitization
- Role-based access control
- Secure password hashing
- SQL injection prevention through Eloquent ORM
- XSS protection

## Performance Optimization

- Database query optimization
- Caching with Redis (optional)
- Asset minification
- Image optimization
- Lazy loading for relationships

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Run tests
5. Submit a pull request

## License

This project is licensed under the MIT License.

## Support

For support, please contact the development team or create an issue in the repository.

---

**Note:** This manual assumes you have basic knowledge of Laravel and web development. For detailed Laravel documentation, visit [Laravel Documentation](https://laravel.com/docs).

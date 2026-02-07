# ShopHub - E-Commerce Website with PHP

A complete e-commerce website similar to Jumia with PHP backend for user authentication and management.

## Features

- **User Authentication**
  - User registration with validation
  - Login with password hashing (bcrypt)
  - Remember me functionality
  - Password reset via email
  - Session management

- **Database**
  - User management
  - Product catalog
  - Shopping cart
  - Order management
  - Reviews and ratings
  - Wishlist

- **Pages**
  - Homepage with product showcase
  - Product details page
  - Shopping cart
  - User authentication (login/register/forgot password)
  - User profile management

## Installation & Setup

### Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Composer (optional, for advanced features)

### Step 1: Set up the Database

1. Open phpMyAdmin or MySQL command line
2. Run the SQL commands from `database.sql`:
   ```sql
   CREATE DATABASE IF NOT EXISTS shophub;
   USE shophub;
   -- Copy and paste the contents of database.sql
   ```

### Step 2: Configure Database Connection

Edit `config.php` and update the database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
define('DB_NAME', 'shophub');
```

### Step 3: File Structure

```
PROJECT/
├── index.html           (Homepage)
├── index.php            (PHP homepage version)
├── login.php            (Login page)
├── register.php         (Registration page)
├── forgot-password.php  (Password reset)
├── logout.php           (Logout functionality)
├── product.html         (Product details)
├── cart.html            (Shopping cart)
├── config.php           (Database configuration)
├── database.sql         (Database schema)
├── styles.css           (Stylesheet)
├── script.js            (JavaScript functionality)
└── README.md            (This file)
```

## File Descriptions

### PHP Files

- **login.php**
  - Handles user login
  - Validates email and password
  - Creates session
  - Supports remember me option

- **register.php**
  - User registration form
  - Input validation
  - Password hashing with bcrypt
  - Email verification check
  - Terms acceptance

- **forgot-password.php**
  - Password reset request
  - Generates reset token
  - Email notification (template provided)
  - Token expiration (1 hour)

- **logout.php**
  - Destroys user session
  - Clears cookies
  - Redirects to homepage

- **config.php**
  - Database configuration
  - Connection management
  - Error handling

## Security Features

1. **Password Security**
   - Bcrypt hashing for password storage
   - Minimum 8 characters required
   - Password confirmation validation

2. **SQL Injection Prevention**
   - Prepared statements
   - Parameter binding
   - Input sanitization

3. **Session Management**
   - Session timeout
   - Secure cookies
   - Remember me tokens

4. **Input Validation**
   - Email format validation
   - Required field checks
   - XSS prevention with htmlspecialchars()

## Database Tables

### users
- id (Primary Key)
- first_name, last_name
- email (Unique)
- phone
- password (hashed)
- reset_token, reset_token_expiry
- created_at, updated_at

### products
- id (Primary Key)
- name, description
- price, discount_percent
- stock, category
- rating, image_url
- created_at, updated_at

### orders
- id (Primary Key)
- user_id (Foreign Key)
- order_number (Unique)
- total_amount, status
- payment_method
- shipping details
- created_at, updated_at

### cart
- id (Primary Key)
- user_id (Foreign Key)
- product_id (Foreign Key)
- quantity
- created_at, updated_at

### wishlist
- id (Primary Key)
- user_id (Foreign Key)
- product_id (Foreign Key)
- created_at

### reviews
- id (Primary Key)
- product_id, user_id (Foreign Keys)
- rating (1-5)
- title, review
- created_at

## Usage

### Basic Login Flow

1. User navigates to `login.php`
2. Enters email and password
3. System validates credentials against database
4. On success: Creates session and redirects to homepage
5. On failure: Displays error message

### Registration Flow

1. User navigates to `register.php`
2. Fills in registration form
3. System validates input
4. Password is hashed with bcrypt
5. New user record created in database
6. User redirected to login page

### Password Reset Flow

1. User clicks "Forgot Password" on login page
2. Enters email address
3. System generates reset token
4. Token stored in database with 1-hour expiration
5. Reset email sent to user (template provided)
6. User clicks link to reset password

## Customization

### Styling
Edit `styles.css` to customize colors, fonts, and layout.

### Email Configuration
In production, configure email service in:
- `login.php` - Email verification
- `register.php` - Welcome email
- `forgot-password.php` - Password reset email

### Database Backup
```bash
mysqldump -u root -p shophub > shophub_backup.sql
```

## Troubleshooting

### "Database connection failed"
- Check MySQL is running
- Verify credentials in `config.php`
- Ensure database exists

### "Email already registered"
- User account already exists
- Use forgot password to reset
- Contact support

### "Invalid email or password"
- Check email spelling
- Verify password
- Try forgot password option

## Future Enhancements

- [ ] Email verification for new accounts
- [ ] Two-factor authentication
- [ ] Social login (Google, Facebook)
- [ ] Payment gateway integration
- [ ] Admin panel
- [ ] Order tracking
- [ ] Product recommendations
- [ ] Customer support chat

## Support

For issues or questions, please contact support@shophub.com

## License

This project is licensed under the MIT License.

---

**Created**: February 2026
**Version**: 1.0.0

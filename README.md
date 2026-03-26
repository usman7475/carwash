# Car Wash Service Management System

A full-stack web application for managing car wash services with user authentication, product management, order booking, and an admin dashboard.

## 📋 Features

### Customer Features
- **User Authentication**
  - User registration and login
  - Secure password handling
  - Account management

- **Service Browsing**
  - View available car wash services
  - Browse product categories
  - Detailed service information
  - Image galleries and product details

- **Shopping & Booking**
  - Add services to cart
  - Manage cart items
  - Complete booking/purchase
  - View order history

- **User Dashboard**
  - My Account page
  - Order tracking
  - User notifications
  - FAQ section

### Admin Features
- **Admin Dashboard**
  - User management
  - Product management (add, edit, delete)
  - Category management
  - Order management (approve, cancel)
  - Slide/Banner management
  - Review management
  - Admin notifications
  - Booking reports

## 🛠️ Technologies Used

- **Frontend**
  - HTML5
  - CSS3
  - Bootstrap
  - Font Awesome Icons
  - JavaScript

- **Backend**
  - PHP
  - MySQL/MySQLi
  - Apache (XAMPP)

- **Database**
  - MySQL with carwash database

## 📁 Project Structure

```
carwash/
├── index.php              # Home page with carousel slider
├── navbar.php             # Navigation bar component
├── footer.php             # Footer component
├── services.php           # Services listing page
├── catergory.php          # Category browsing
├── detail.php             # Product/Service details
├── cart2.php              # Shopping cart
├── login.php              # User login
├── registration.php       # User registration
├── logout.php             # Logout handler
├── myaccount.php          # User account dashboard
├── notification.php       # User notifications
├── faq.php                # FAQ page
├── conn.php               # Database connection
├── style.css              # Main stylesheet
│
├── admin/
│   ├── home.php           # Admin dashboard
│   ├── sidebar.php        # Admin sidebar navigation
│   ├── users.php          # User management
│   ├── product.php        # Product management
│   ├── category.php       # Category management
│   ├── editproduct.php    # Edit product form
│   ├── editcategory.php   # Edit category form
│   ├── slide.php          # Slider/Banner management
│   ├── editslide.php      # Edit slide form
│   ├── booking.php        # Booking management
│   ├── approveorderbtn.php    # Approve order handler
│   ├── cancelorderbtn.php     # Cancel order handler
│   ├── review.php         # Review management
│   ├── admin_notification.php # Admin notifications
│   ├── logout.php         # Admin logout
│   ├── update.php         # Update handler
│   ├── deletebtn.php      # Delete handler
│   └── upload/            # Image uploads directory
│
└── Database File sql/
    └── carwash.sql        # Database schema and initial data
```

## 🚀 Installation

### Prerequisites
- XAMPP or similar local server environment
- PHP 7.0+
- MySQL 5.7+
- Web browser

### Setup Steps

1. **Clone/Download the project**
   ```bash
   git clone <repository-url>
   cd carwash
   ```

2. **Setup XAMPP**
   - Place project in `htdocs/carwash` directory
   - Start Apache and MySQL services

3. **Create Database**
   ```bash
   # Open phpMyAdmin at http://localhost/phpmyadmin
   # Create new database named 'carwash'
   # Import the SQL file: Database File sql/carwash.sql
   ```

4. **Configure Database Connection**
   - Edit `conn.php` if needed (default: localhost, root user, no password)
   ```php
   $host = 'localhost';
   $user = 'root';
   $password = '';
   $database = 'carwash';
   ```

5. **Access the Application**
   - Customer: http://localhost/carwash/
   - Admin: http://localhost/carwash/admin/

## 👤 Default Credentials

Admin login credentials (check your database):
- **Username**: admin
- **Password**: (as set in database)

## 📖 Usage

### For Customers
1. Register a new account or login
2. Browse services by category
3. View product details
4. Add services to cart
5. Proceed to checkout
6. Track orders in My Account

### For Admins
1. Login to admin panel (`/admin/`)
2. Manage products, categories, and services
3. Approve or cancel customer orders
4. Manage user accounts
5. Update slider/banners
6. Monitor customer reviews

## 🔒 Security Notes

- Use strong passwords for admin accounts
- Keep database credentials secure in production
- Implement proper input validation and sanitization
- Use prepared statements to prevent SQL injection
- Consider implementing HTTPS in production
- Hash sensitive data appropriately

## 🔧 Configuration

Key files to configure:
- `conn.php` - Database connection settings
- `navbar.php` - Navigation menu
- `style.css` - CSS styling

## 📝 License

This project is provided as-is for educational and commercial use.

## 🤝 Contributing

To contribute to this project:
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Push to the branch
5. Submit a pull request

## 📧 Support

For issues or questions, please create an issue in the repository.

---

**Made with ❤️ for effortless car wash management**

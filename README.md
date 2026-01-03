# Hanimor Garments eCommerce Platform

A complete, scalable garment eCommerce website inspired by Ralph Lauren and Posh Garments. Features include product catalog, shopping cart, custom orders (minimum 200 units), live auctions with bidding, and a comprehensive admin panel for inventory and order management.

## Features

### Customer Features
- **Home Page**: Browse trending items and featured collections
- **Products**: Browse all items by category with images, descriptions, and prices
- **Shopping Cart**: Add items, manage quantities, proceed to checkout
- **Orders**: Place custom orders for bulk quantities (minimum 200 units)
- **Auctions**: Bid on exclusive items with real-time countdown
- **User Accounts**: Create account, login, manage orders and bids
- **Contact Form**: Get in touch with the team

### Admin Features
- **Admin Dashboard**: Overview of products, orders, auctions, customers
- **Product Management**: Create, update, delete products with image uploads
- **Auction Management**: Create auctions, set starting bids, manage bidding
- **Order Management**: Track and update order statuses
- **Custom Order Management**: View and manage bulk order requests
- **Image Upload**: Upload images directly from admin panel to organize/category-specific folders

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL (via XAMPP)
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **No Frameworks**: Clean, understandable code for beginners

## Installation

### 1. Prerequisites
- XAMPP installed (PHP 7.4+, MySQL)
- MySQL running

### 2. Setup

#### Step 1: Database Setup
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Import the database schema:
   - Click "Import" tab
   - Select `database/hanimor_schema.sql`
   - Click "Import"

#### Step 2: Create Admin User
```sql
-- Run this in phpMyAdmin to create the default admin account
INSERT INTO users (name, email, password, role, phone) VALUES 
('Admin User', 'admin@hanimor.test', '$2y$10$chaGXGgLn8BmRzJCHRFHmu2lmbWTk6U9tpfu7qtEStzyEgBaVxn..', 'admin', '+1-202-555-0199');

-- Password: admin123
```

#### Step 3: Create Test Customer
```sql
INSERT INTO users (name, email, password, role, phone) VALUES 
('Test Customer', 'customer@hanimor.test', '$2y$10$IhFa4O1ZPLbbyZ1fHgnmb.kpzwaQWbf7Ux0A1qhn.h3h3MzIL3zoy', 'customer', '+1-202-555-0147');

-- Password: password123
```

#### Step 4: Ensure images/ folder exists
The `images/` folder should be writable by the web server. If you get upload errors, check permissions.

## Usage

### Customer Site
- **Home**: `http://localhost/Hanimor/index.php`
- **Products**: `http://localhost/Hanimor/products.php`
- **Order**: `http://localhost/Hanimor/order.php` (minimum 200 units)
- **Auction**: `http://localhost/Hanimor/auction.php`
- **Contact**: `http://localhost/Hanimor/contact.php`
- **Login**: `http://localhost/Hanimor/login.php`
- **Sign Up**: `http://localhost/Hanimor/signup.php`
- **Cart**: `http://localhost/Hanimor/cart.php` (login required)
- **Profile**: `http://localhost/Hanimor/profile.php` (login required)

### Admin Panel
- **Admin Dashboard**: `http://localhost/Hanimor/admin/index.php` (after login as admin)
- **Admin Login**: `http://localhost/Hanimor/admin/login.php`
- **Manage Products**: Upload images, set prices, mark featured/trending
- **Manage Auctions**: Create auctions, set start prices, set end times
- **Manage Orders**: Track customer orders, update statuses
- **View Custom Orders**: Monitor bulk order requests

## File Structure

```
Hanimor/
├── index.php              # Home page
├── products.php           # Products catalog
├── order.php              # Custom order form
├── auction.php            # Auction listing
├── contact.php            # Contact form
├── login.php              # User login
├── signup.php             # User registration
├── cart.php               # Shopping cart
├── profile.php            # User profile & order history
├── logout.php             # Logout handler
├── includes/
│   ├── config.php         # Database config
│   ├── functions.php      # All business logic (auth, CRUD, cart, etc.)
│   ├── header.php         # Navigation & layout top
│   └── footer.php         # Footer
├── admin/
│   ├── index.php          # Admin dashboard
│   ├── login.php          # Admin login
│   ├── products.php       # Product management & upload
│   ├── auctions.php       # Auction management
│   ├── orders.php         # Order management
│   └── custom-orders.php  # Bulk order management
├── assets/
│   ├── css/
│   │   └── style.css      # Global styling
│   └── js/
│       └── main.js        # Countdown, cart interactions, validation
├── images/                # User-uploaded images (auto-created by admin)
│   ├── Products/
│   ├── Auction/
│   └── ...
└── database/
    └── hanimor_schema.sql # Database schema (import into MySQL)
```

## Database Schema

### Tables
- **users**: Store customer and admin accounts
- **products**: Inventory with prices, descriptions, images
- **cart**: Active shopping carts (one entry per item per user)
- **orders**: Completed orders with totals and statuses
- **order_items**: Individual items in each order (for future expansion)
- **custom_orders**: Bulk order requests (min 200 units)
- **auctions**: Auction listings
- **bids**: Bid history with amounts and statuses
- **payments**: Payment records (ready for integration)

## Key Functions (in includes/functions.php)

### Authentication
- `authenticate($email, $password)` - Login user
- `create_user($name, $email, $password, $phone, $role)` - Register
- `is_logged_in()`, `current_user()`, `is_admin()` - Check user status

### Products
- `fetch_products()` - Get all products
- `fetch_trending_products($limit)` - Get trending items
- `fetch_featured_products($limit)` - Get featured items
- `create_product(...)` - Add new product (admin)
- `update_product(...)` - Update product (admin)
- `delete_product($id)` - Delete product (admin)

### Cart & Orders
- `add_to_cart($user_id, $product_id, $quantity)` - Add item to cart
- `fetch_cart_items($user_id)` - Get user's cart
- `cart_total($items)` - Calculate cart total
- `create_order($user_id, $total)` - Create order from cart
- `fetch_orders_for_user($user_id)` - Get user's order history

### Auctions
- `create_auction($title, $desc, $start_price, $end_time, $image)` - Create auction
- `fetch_active_auctions()` - Get live auctions
- `place_bid($auction_id, $user_id, $bid_amount)` - Place bid
- `fetch_bids_for_auction($auction_id)` - Get bids for auction

### Image Upload
- `upload_image($file_input_name, $subfolder)` - Handle file upload with validation

## Customization Guide

### Change Site Name
Edit `includes/config.php`:
```php
define('SITE_NAME', 'Your Company Name');
```

### Add Product Categories
Modify the dropdown in `admin/products.php` or add a categories table.

### Adjust Minimum Order Quantity
Change the value in `order.php` (currently 200):
```php
if ($qty < 200) { // Change 200 to your value
```

### Modify Styling
Edit `assets/css/style.css` to customize colors, fonts, layout.

## Testing

### Test Accounts
- **Admin**: Email: `admin@hanimor.test` | Password: `admin123`
- **Customer**: Email: `customer@hanimor.test` | Password: `password123`

### Test Workflow
1. Sign up as a new customer
2. Browse products on the Products page
3. Add items to cart
4. Go to cart and checkout
5. Place a custom order (minimum 200 units)
6. View bids on Auction page
7. Log in as admin and manage products, auctions, orders

## Future Enhancements

- [x] Payment gateway integration (bKash, Credit Card, Cash on Delivery)
- [ ] Email notifications
- [ ] Advanced search and filtering
- [ ] Product reviews and ratings
- [ ] Wishlist feature
- [ ] Admin analytics and reports
- [ ] Multi-language support
- [ ] Mobile app
- [ ] Shipping integration
- [ ] Inventory alerts

## Payment Methods

### Supported Payment Options

#### 1. **Credit/Debit Card**
- Visa, MasterCard, and other international cards
- Secure card form with validation
- Real-time payment processing
- All prices in Bangladeshi Taka (৳)

#### 2. **bKash (Mobile Money)**
- Fast and secure mobile payment
- Requires bKash-registered phone number (11 digits starting with 01)
- Popular in Bangladesh
- Integration ready with bKash API

#### 3. **Cash on Delivery (COD)**
- Pay when your order arrives
- No upfront payment required
- Convenient for customers
- Track order status in real-time

### Payment Gateway Setup

#### bKash Integration

1. **Get API Credentials**
   - Create a bKash account at https://www.bkash.com
   - Go to Developer Portal
   - Create an app and get credentials

2. **Configure Keys**
   - Edit `includes/config.php`
   - Replace placeholders:
     ```php
     define('BKASH_APP_KEY', 'YOUR_BKASH_APP_KEY_HERE');
     define('BKASH_APP_SECRET', 'YOUR_BKASH_APP_SECRET_HERE');
     define('BKASH_USERNAME', 'YOUR_BKASH_USERNAME_HERE');
     define('BKASH_PASSWORD', 'YOUR_BKASH_PASSWORD_HERE');
     define('BKASH_MODE', 'sandbox'); // Change to 'production' for live
     ```

#### Credit Card Processing

- Currently configured for local integration
- Easy integration with SSLCommerz, 2Checkout, or other payment processors
- All card data is validated and secure

#### Cash on Delivery

- No configuration needed
- Automatic order confirmation
- Customer pays on delivery

### Currency

**All prices are in Bangladeshi Taka (BDT/৳)**

Example prices:
- T-Shirt: ৳ 599
- Jeans: ৳ 1,299
- Formal Shirt: ৳ 899

### Testing Payment Methods

1. **Credit Card** (for testing)
   - Use test card numbers in development mode
   - All fields are validated on the frontend

2. **bKash** (for testing)
   - Use test bKash numbers (01xxxxxxxxx format)
   - Redirects to bKash sandbox environment

3. **Cash on Delivery**
   - No setup needed
   - Perfect for immediate testing

### Payment Flow

1. **Add Items to Cart** → Browse products
2. **Review Cart** → View cart items and total
3. **Checkout** → Select payment method
4. **Payment Processing** → Complete payment via chosen method
5. **Order Confirmation** → Receive order details and tracking

## License

This project is open for educational and commercial use.

## Support

For questions or issues, refer to the code comments or contact the development team.

---

**Built with ❤️ for garment businesses worldwide.**

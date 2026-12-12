# Inventory Management System

A web-based Inventory Control & Shop Management System built with PHP, MySQL (PDO), jQuery, Bootstrap, and DataTables. It provides end-to-end management for items, purchases, sales, vendors, customers, search grids, and date-filtered reports.

## Features

- **User Authentication**: Session-based login, user registration, password reset, and logout (`login.php`).
- **Item Management**: Add, update, delete, and search items with stock tracking, unit pricing, discounts, descriptions, and image uploads (`data/item_images/`).
- **Purchase Management**: Record and manage stock purchases from vendors.
- **Sale Management**: Record and manage sales to customers with quantity, unit price, and discount support.
- **Vendor & Customer Management**: Create, update, and manage vendor and customer contact details, districts, and active/disabled statuses.
- **Search**: Interactive DataTables search views across Items, Customers, Sales, Purchases, and Vendors.
- **Reports**: Dedicated report tables for Items, Customers, and Vendors, plus date-range filtered reports for Sales and Purchases.

## Tech Stack

- **Backend**: PHP (PDO)
- **Database**: MySQL / MariaDB (`shop_inventory`)
- **Frontend**: HTML5, CSS3, Bootstrap (Cerulean theme), jQuery, DataTables, Chosen, Bootstrap Datepicker, Bootbox

## Project Structure

```text
Inventory Management/
├── assets/
│   ├── css/                # Custom stylesheets (shop-styles.css)
│   └── js/                 # Application & auth scripts
├── data/
│   └── item_images/        # Uploaded product images
├── inc/
│   ├── config/
│   │   ├── constants.php   # App URL and DB configuration constants
│   │   ├── db.php          # PDO database connection
│   │   └── shop_inventory.sql  # Database schema and sample data
│   ├── header.html         # HTML head and CSS includes
│   ├── navigation.php      # Top navigation bar
│   ├── footer.php          # Footer and JS vendor includes
│   ├── districtList.html   # District dropdown options
│   └── statusList.html     # Status dropdown options
├── model/                  # PHP backend endpoints (item, purchase, sale, customer, vendor, image, login)
├── screenshots/            # UI screenshots
├── vendor/                 # Bundled frontend libraries (Bootstrap, jQuery, DataTables, Chosen, Datepicker, Bootbox)
├── index.php               # Main dashboard
└── login.php               # Login, registration, and password reset page
```

## Setup & Installation

1. **Clone the repository** into your local web server root (for example, `htdocs/` in XAMPP):
   ```bash
   git clone https://github.com/tanayjagtap/Inventory-Management.git
   ```
2. **Import the database**:
   - Open phpMyAdmin (or your MySQL client) and create a database named `shop_inventory`.
   - Import `inc/config/shop_inventory.sql`.
3. **Configure application settings**:
   - Open `inc/config/constants.php` and update `ROOT_URL` to match your local folder URL (e.g., `http://localhost/Inventory-Management/`).
   - Update `DSN`, `DB_HOST`, `DB_USER`, `DB_PASSWORD`, and `DB_NAME` if your MySQL credentials differ from the defaults (`localhost`, user `root`, empty password).
4. **Run the application**:
   - Start Apache and MySQL.
   - Visit your configured `ROOT_URL` in a browser.
   - Sign in with an account from the `user` table or register a new account at `login.php?action=register`.

## Screenshots

| Items | Vendors |
| --- | --- |
| ![Items](screenshots/item.PNG) | ![Vendors](screenshots/vendor.PNG) |

| Sales | Customers |
| --- | --- |
| ![Sales](screenshots/sale.PNG) | ![Customers](screenshots/customer.PNG) |

| Search |
| --- |
| ![Search](screenshots/search.PNG) |

# Saffron & Spoon — Web Application Using PHP

A restaurant ordering web application built with **PHP, MySQL, HTML, CSS and JavaScript**, running on a local XAMPP server.

## Features

- **Home page** (`index.php`) — restaurant landing page with hero images
- **Menu** (`menu.php`) — food items with images and prices
- **Cart** (`cart.php`, `cart.js`) — session-based shopping cart with quantity and totals
- **Checkout** (`checkout.php`) — delivery details, Cash on Delivery / Easypaisa / JazzCash, Rs. 150 delivery charge
- **My Orders** (`orders.php`) — order history with status (Pending / Delivered / Cancelled) and cancel option
- **Login / Signup** (`login.php`, `signup.php`, `logout.php`) — Gmail-only accounts with password rules (minimum 9 characters, one capital letter, one special character)

## Tech Stack

- PHP (mysqli, prepared statements, sessions)
- MySQL database: `saffron_spoon`
- HTML / CSS (`style.css`) / JavaScript
- XAMPP (Apache + MySQL + phpMyAdmin)

## Database

Tables used by the project:

- `users` — `user_id`, `full_name`, `email`, `password`
- `orders` — one row per order (customer, phone, address, payment method, total, status, order date)
- `order_items` — one row per item in an order, linked to `orders` with a foreign key (`ON DELETE CASCADE`)

Menu items are stored in an array in `menu.php` and the cart lives in the session, so cart items are saved into `order_items` at checkout. See `database_details.txt` for the full table details.

## How to Run

1. Install XAMPP and start **Apache** and **MySQL**.
2. Copy this project folder into `C:\xampp\htdocs\`.
3. Open `localhost/phpmyadmin` and create a database named `saffron_spoon`.
4. Create the `users` table (`user_id` INT AUTO_INCREMENT PRIMARY KEY, `full_name`, `email`, `password`).
5. Select the `saffron_spoon` database, open the **SQL** tab, paste the contents of `orders_tables.sql`, and click **Go** — this creates the `orders` and `order_items` tables.
6. Open `localhost/<project-folder>/index.php` in your browser.

Database connection settings are in `db_connect.php` (localhost, root, `saffron_spoon`).

## Project Structure

```text
index.php            Home page
menu.php             Menu with items and prices
cart.php / cart.js   Session cart
checkout.php         Checkout and order placement
orders.php           My Orders and order cancellation
login.php            Login
login_check.php      Login session check
signup.php           Signup
logout.php           Logout
db_connect.php       MySQL connection
orders_tables.sql    orders + order_items table creation
database_details.txt Database notes
style.css            Styling
assets/              Logo, restaurant and menu images
```

-- orders_tables.sql (Member 4)
-- phpMyAdmin me saffron_spoon database select karo, SQL tab me paste karke Go dabao.

USE saffron_spoon;

-- Table 1: orders (har order ki main detail)
CREATE TABLE orders (
    order_id       INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT NOT NULL,
    customer_name  VARCHAR(100) NOT NULL,
    phone          VARCHAR(15) NOT NULL,
    address        VARCHAR(255) NOT NULL,
    payment_method VARCHAR(30) NOT NULL,
    total          INT NOT NULL,
    status         VARCHAR(20) NOT NULL DEFAULT 'Pending',
    order_date     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 2: order_items (har order ke andar items)
CREATE TABLE order_items (
    item_id   INT AUTO_INCREMENT PRIMARY KEY,
    order_id  INT NOT NULL,
    item_name VARCHAR(100) NOT NULL,
    price     INT NOT NULL,
    quantity  INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE
);

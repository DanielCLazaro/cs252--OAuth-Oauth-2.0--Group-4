CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password TEXT,
    role VARCHAR(20) CHECK (role IN ('admin', 'buyer')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id SERIAL PRIMARY KEY,
    name VARCHAR(150),
    description TEXT,
    price DECIMAL(10,2),
    stock INT,
    category_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);


CREATE TABLE orders (
    id SERIAL PRIMARY KEY,
    user_id INT,
    total DECIMAL(10,2),
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);


CREATE TABLE order_items (
    id SERIAL PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT,
    price DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);



INSERT INTO users (name, email, password, role) VALUES
('Daniel Cruz', 'daniel.cruz@email.com', 'hashedpass1', 'admin'),
('Angela Reyes', 'angela.reyes@email.com', 'hashedpass2', 'buyer'),
('Mark Santos', 'mark.santos@email.com', 'hashedpass3', 'buyer'),
('Jasmine Flores', 'jasmine.flores@email.com', 'hashedpass4', 'buyer'),
('Kevin Navarro', 'kevin.navarro@email.com', 'hashedpass5', 'buyer');

INSERT INTO categories (name) VALUES
('Electronics'),
('Clothing'),
('Home Essentials'),
('Food & Beverages'),
('School Supplies');



INSERT INTO products (name, description, price, stock, category_id) VALUES
('Wireless Mouse', 'Ergonomic wireless mouse', 599.00, 50, 1),
('Bluetooth Speaker', 'Portable speaker with deep bass', 1299.00, 30, 1),
('Cotton T-Shirt', 'Comfortable plain t-shirt', 299.00, 100, 2),
('Denim Jeans', 'Slim fit jeans', 899.00, 40, 2),
('Rice Cooker', '1.5L automatic rice cooker', 1500.00, 20, 3),
('Electric Fan', 'Stand fan 16 inches', 1800.00, 25, 3),
('Instant Noodles Pack', 'Pack of 6 noodles', 120.00, 200, 4),
('Chocolate Cookies', 'Sweet baked cookies', 150.00, 150, 4),
('Notebook Set', 'Set of 5 notebooks', 200.00, 80, 5),
('Ballpen Pack', 'Pack of 10 pens', 100.00, 120, 5);


INSERT INTO orders (user_id, total, status) VALUES
(2, 1898.00, 'completed'),
(3, 299.00, 'pending'),
(4, 150.00, 'completed');



INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(1, 1, 1, 599.00),
(1, 2, 1, 1299.00),
(2, 3, 1, 299.00),
(3, 8, 1, 150.00);
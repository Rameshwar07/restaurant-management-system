CREATE DATABASE restaurant;
USE restaurant;

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50)
);

INSERT INTO admin VALUES (1,'admin','admin123');

CREATE TABLE food (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    price INT,
    image VARCHAR(100),
    category VARCHAR(20)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    food_name VARCHAR(100),
    quantity INT,
    total INT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO food (name,price,image,category) VALUES
('Margherita Pizza',250,'pizza.jpg','Veg'),
('Cheese Burger',180,'burger.jpg','Non-Veg'),
('Masala Dosa',120,'dosa.jpg','Veg'),
('Paneer Butter Masala',220,'paneer.jpg','Veg'),
('Chicken Biryani',280,'biryani.jpg','Non-Veg'),
('Veg Hakka Noodles',150,'noodles.jpg','Veg'),
('Grilled Sandwich',140,'sandwich.jpg','Veg'),
('White Sauce Pasta',200,'pasta.jpg','Veg'),
('French Fries',100,'fries.jpg','Veg'),
('Vanilla Ice Cream',90,'icecream.jpg','Veg');

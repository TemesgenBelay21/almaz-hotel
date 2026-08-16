-- Almaz Hotel database schema
-- Import this in phpMyAdmin against a database named almaz_hotel
-- (or whatever name you set in config/database.php)

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30),
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE room_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(160) NOT NULL UNIQUE,
    description TEXT,
    price_per_night DECIMAL(10,2) NOT NULL,
    capacity INT NOT NULL DEFAULT 2,
    size_sqm INT DEFAULT NULL,
    total_rooms INT NOT NULL DEFAULT 5,
    amenities TEXT COMMENT 'comma-separated list, e.g. WiFi,Breakfast,AC,TV',
    image_main VARCHAR(255),
    status ENUM('active', 'hidden') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE room_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_type_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    FOREIGN KEY (room_type_id) REFERENCES room_types(id) ON DELETE CASCADE
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    guest_name VARCHAR(150) NOT NULL,
    guest_email VARCHAR(150) NOT NULL,
    guest_phone VARCHAR(30) NOT NULL,
    room_type_id INT NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    guests INT NOT NULL DEFAULT 1,
    nights INT NOT NULL,
    price_per_night DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    special_requests TEXT,
    status ENUM('Pending','Confirmed','CheckedIn','CheckedOut','Cancelled') NOT NULL DEFAULT 'Pending',
    payment_status ENUM('Unpaid','Paid') NOT NULL DEFAULT 'Unpaid',
    tx_ref VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (room_type_id) REFERENCES room_types(id)
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    tx_ref VARCHAR(100) NOT NULL UNIQUE,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','Success','Failed') NOT NULL DEFAULT 'Pending',
    provider VARCHAR(50) NOT NULL DEFAULT 'chapa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    booking_id INT NOT NULL,
    room_type_id INT NOT NULL,
    rating TINYINT NOT NULL,
    comment TEXT,
    status ENUM('Pending','Approved','Hidden') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (room_type_id) REFERENCES room_types(id) ON DELETE CASCADE
);

CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Starter data: 4 room types

INSERT INTO room_types (name, slug, description, price_per_night, capacity, size_sqm, total_rooms, amenities, image_main) VALUES
('Standard Room', 'standard-room', 'A comfortable and cozy room perfect for solo travelers or couples, featuring modern amenities and a warm ambiance.', 45.00, 2, 22, 8, 'WiFi,Air Conditioning,Flat-screen TV,Private Bathroom', 'https://images.pexels.com/photos/8082235/pexels-photo-8082235.jpeg?auto=compress&cs=tinysrgb&w=1200'),
('Deluxe Room', 'deluxe-room', 'Spacious deluxe rooms with premium furnishings, a seating area, and enhanced city views for a relaxing stay.', 75.00, 3, 32, 6, 'WiFi,Air Conditioning,Flat-screen TV,Mini Bar,City View,Room Service', 'https://images.pexels.com/photos/34559240/pexels-photo-34559240.jpeg?auto=compress&cs=tinysrgb&w=1200'),
('Executive Suite', 'executive-suite', 'An elegant suite with a separate living area, premium bedding, and a private balcony for the discerning traveler.', 120.00, 4, 48, 4, 'WiFi,Air Conditioning,Smart TV,Mini Bar,Balcony,Room Service,Bathrobe', 'https://images.pexels.com/photos/34672512/pexels-photo-34672512.jpeg?auto=compress&cs=tinysrgb&w=1200'),
('Presidential Suite', 'presidential-suite', 'The pinnacle of luxury - a grand suite with panoramic views, a private lounge, and dedicated concierge service.', 220.00, 4, 85, 2, 'WiFi,Air Conditioning,Smart TV,Mini Bar,Private Lounge,Jacuzzi,Concierge Service,Butler Service', 'https://images.pexels.com/photos/34769922/pexels-photo-34769922.jpeg?auto=compress&cs=tinysrgb&w=1200');

-- A few extra gallery images per room type
INSERT INTO room_images (room_type_id, image_path) VALUES
(1, 'https://images.pexels.com/photos/34645131/pexels-photo-34645131.jpeg?auto=compress&cs=tinysrgb&w=1200'),
(2, 'https://images.pexels.com/photos/34672503/pexels-photo-34672503.jpeg?auto=compress&cs=tinysrgb&w=1200'),
(3, 'https://images.pexels.com/photos/34672504/pexels-photo-34672504.jpeg?auto=compress&cs=tinysrgb&w=1200'),
(4, 'https://images.pexels.com/photos/34645081/pexels-photo-34645081.jpeg?auto=compress&cs=tinysrgb&w=1200');

-- A starter admin account (password is "admin1234" - hashed with password_hash())
-- IMPORTANT: log in and change this password immediately after your first deploy.
INSERT INTO users (first_name, last_name, email, phone, password, role) VALUES
('Almaz', 'Admin', 'admin@almazhotel.com', '0900000000', '$2y$10$HfPF79x05CyEBa8Vx.rw4uCS2sgUTDBAe3pZV53HvGbQ5pidiKhK2', 'admin');

CREATE DATABASE IF NOT EXISTS wanderly CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wanderly;
CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL, role ENUM('user','admin') NOT NULL DEFAULT 'user', bio TEXT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE categories (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(60) NOT NULL UNIQUE
);
CREATE TABLE destinations (
 id INT AUTO_INCREMENT PRIMARY KEY, category_id INT NULL, name VARCHAR(150) NOT NULL,
 country VARCHAR(100) NOT NULL, description TEXT NOT NULL, image_url VARCHAR(500) NULL,
 best_time VARCHAR(120) NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL
);
CREATE TABLE trips (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, title VARCHAR(150) NOT NULL,
 start_date DATE NULL, end_date DATE NULL, notes TEXT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE trip_itinerary (
 id INT AUTO_INCREMENT PRIMARY KEY, trip_id INT NOT NULL, destination_id INT NULL,
 day_number INT NOT NULL DEFAULT 1, activity VARCHAR(255) NOT NULL, notes TEXT NULL,
 FOREIGN KEY(trip_id) REFERENCES trips(id) ON DELETE CASCADE,
 FOREIGN KEY(destination_id) REFERENCES destinations(id) ON DELETE SET NULL
);
CREATE TABLE favorites (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, destination_id INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, UNIQUE(user_id,destination_id),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(destination_id) REFERENCES destinations(id) ON DELETE CASCADE
);
CREATE TABLE reviews (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, destination_id INT NOT NULL,
 rating TINYINT NOT NULL CHECK(rating BETWEEN 1 AND 5), review_text TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(destination_id) REFERENCES destinations(id) ON DELETE CASCADE
);
CREATE TABLE stories (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, title VARCHAR(200) NOT NULL,
 destination VARCHAR(150) NULL, body MEDIUMTEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE story_comments (
 id INT AUTO_INCREMENT PRIMARY KEY, story_id INT NOT NULL, user_id INT NOT NULL,
 comment_text TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(story_id) REFERENCES stories(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE expenses (
 id INT AUTO_INCREMENT PRIMARY KEY, trip_id INT NOT NULL, category VARCHAR(80) NOT NULL,
 amount DECIMAL(10,2) NOT NULL, notes VARCHAR(255) NULL, expense_date DATE NULL,
 FOREIGN KEY(trip_id) REFERENCES trips(id) ON DELETE CASCADE
);
INSERT IGNORE INTO categories(name) VALUES ('Beach'),('Mountain'),('City'),('Adventure'),('Nature');
INSERT INTO destinations(category_id,name,country,description,image_url,best_time) VALUES
 (1,'Bali','Indonesia','A tropical escape filled with beaches, temples and lush rice terraces.','https://images.unsplash.com/photo-1537992327203-8a4f4e4a5a5f?auto=format&fit=crop&w=1200&q=80','April–October'),
 (2,'Swiss Alps','Switzerland','Alpine trails, dramatic peaks and picturesque mountain villages.','https://images.unsplash.com/photo-1531366936337-7c912a4589a7?auto=format&fit=crop&w=1200&q=80','June–September'),
 (3,'Kyoto','Japan','Historic streets, serene gardens and beautiful traditional architecture.','https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1200&q=80','March–May'),
 (4,'Machu Picchu','Peru','An unforgettable ancient citadel set high in the Andes.','https://images.unsplash.com/photo-1526392060635-9d6019884377?auto=format&fit=crop&w=1200&q=80','May–September'),
 (5,'Cappadocia','Türkiye','Fairy chimneys, cave towns and sunrise balloon-filled skies.','https://images.unsplash.com/photo-1570939274717-7eda259b50ed?auto=format&fit=crop&w=1200&q=80','April–June');

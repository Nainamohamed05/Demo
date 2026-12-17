CREATE DATABASE IF NOT EXISTS cinema_plus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cinema_plus;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('user','admin') NOT NULL DEFAULT 'user',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS movies (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(180) NOT NULL,
 title_ta VARCHAR(180) DEFAULT NULL,
 description TEXT,
 genre VARCHAR(100),
 duration_minutes INT DEFAULT 150,
 language VARCHAR(80) DEFAULT 'Tamil',
 certificate VARCHAR(10) DEFAULT 'U/A',
 poster_url TEXT,
 release_date DATE DEFAULT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS theatres (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(180) NOT NULL,
 city VARCHAR(100) NOT NULL DEFAULT 'Trichy'
);

CREATE TABLE IF NOT EXISTS shows (
 id INT AUTO_INCREMENT PRIMARY KEY,
 movie_id INT NOT NULL,
 theatre_id INT NOT NULL,
 show_date DATE NOT NULL,
 show_time TIME NOT NULL,
 screen_name VARCHAR(50) DEFAULT 'Screen 1',
 ticket_price DECIMAL(10,2) NOT NULL DEFAULT 150.00,
 total_seats INT NOT NULL DEFAULT 60,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (movie_id) REFERENCES movies(id),
 FOREIGN KEY (theatre_id) REFERENCES theatres(id)
);

CREATE TABLE IF NOT EXISTS bookings (
 id INT AUTO_INCREMENT PRIMARY KEY,
 booking_code VARCHAR(30) NOT NULL UNIQUE,
 user_id INT NOT NULL,
 show_id INT NOT NULL,
 seat_count INT NOT NULL,
 total_amount DECIMAL(10,2) NOT NULL,
 status ENUM('CONFIRMED','CANCELLED') NOT NULL DEFAULT 'CONFIRMED',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id),
 FOREIGN KEY (show_id) REFERENCES shows(id)
);

CREATE TABLE IF NOT EXISTS booked_seats (
 id INT AUTO_INCREMENT PRIMARY KEY,
 show_id INT NOT NULL,
 seat_number VARCHAR(10) NOT NULL,
 booking_id INT NOT NULL,
 UNIQUE KEY unique_show_seat (show_id, seat_number),
 FOREIGN KEY (show_id) REFERENCES shows(id),
 FOREIGN KEY (booking_id) REFERENCES bookings(id)
);

INSERT INTO theatres (name, city)
SELECT 'Grand Cinemas', 'Trichy'
WHERE NOT EXISTS (SELECT 1 FROM theatres WHERE name='Grand Cinemas' AND city='Trichy');

INSERT INTO movies (title,title_ta,description,genre,duration_minutes,language,certificate,poster_url,release_date)
SELECT 'The Last Journey','கடைசி பயணம்','A gripping mystery that unfolds through an unexpected journey.','Thriller',142,'Tamil','U/A','https://images.unsplash.com/photo-1489599849927-2ee91d3cd3ba?w=900','2026-12-01'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE title='The Last Journey');

INSERT INTO movies (title,title_ta,description,genre,duration_minutes,language,certificate,poster_url,release_date)
SELECT 'City of Dreams','கனவுகளின் நகரம்','An inspiring story about ambition, friendship and courage.','Drama',135,'Tamil','U','https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?w=900','2026-12-05'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE title='City of Dreams');

INSERT INTO shows (movie_id,theatre_id,show_date,show_time,screen_name,ticket_price,total_seats)
SELECT m.id,t.id,CURDATE(), '18:30:00','Screen 1',150,60
FROM movies m CROSS JOIN theatres t
WHERE m.title='The Last Journey' AND t.name='Grand Cinemas'
AND NOT EXISTS (SELECT 1 FROM shows s WHERE s.movie_id=m.id AND s.theatre_id=t.id AND s.show_date=CURDATE() AND s.show_time='18:30:00');

INSERT INTO shows (movie_id,theatre_id,show_date,show_time,screen_name,ticket_price,total_seats)
SELECT m.id,t.id,CURDATE(), '21:30:00','Screen 2',180,60
FROM movies m CROSS JOIN theatres t
WHERE m.title='City of Dreams' AND t.name='Grand Cinemas'
AND NOT EXISTS (SELECT 1 FROM shows s WHERE s.movie_id=m.id AND s.theatre_id=t.id AND s.show_date=CURDATE() AND s.show_time='21:30:00');

-- Default admin is inserted by setup_admin.php on first page load if it does not exist.


DROP DATABASE IF EXISTS markit;

CREATE DATABASE markit CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE markit;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    age TINYINT UNSIGNED NOT NULL DEFAULT 18,
    address VARCHAR(200) NOT NULL DEFAULT '',
    email VARCHAR(190) NOT NULL UNIQUE,
    contact VARCHAR(11) NOT NULL DEFAULT '',
    password_hash VARCHAR(255) NOT NULL,
    verified TINYINT(1) NOT NULL DEFAULT 0,
    role ENUM('USER','BUSINESS','ADMIN') NOT NULL DEFAULT 'USER',
    reset_hash CHAR(64) NULL,
    reset_expires DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS shops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    owner_id INT NULL,
    name VARCHAR(100) NOT NULL,
    address VARCHAR(200) NULL,
    barangay VARCHAR(40) NULL,
    services VARCHAR(500) NULL,
    contact VARCHAR(11) NULL,
    open_time TIME NULL,
    close_time TIME NULL,
    schedule VARCHAR(40) NULL,
    min_price INT NULL,
    max_price INT NULL,
    pictures VARCHAR(1000) NULL,
    permit_file VARCHAR(60) NULL,
    clearance_file VARCHAR(60) NULL,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL,
    comment VARCHAR(500) NOT NULL DEFAULT '',
    edited TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY one_review_per_user (shop_id, user_id),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- USERS
-- Admin: admin@markit.local / admin12345
-- Demo users: demo.mika@markit.local, demo.carlo@markit.local,
-- demo.alyssa@markit.local, demo.paolo@markit.local
-- Demo password: DemoReview123!

INSERT INTO users
(id, name, age, address, email, contact, password_hash, verified, role)
VALUES
(1, 'MARKIT Admin', 30, 'Biñan City', 'admin@markit.local',
 '09000000000',
 '$2y$12$SyJPPZcCZEK62UzJAzHiFerOl2RSUkPfjfzYpBeNE91dF.DdiklLC',
 1, 'ADMIN'),

(2, 'Mika Santos (Demo)', 22, 'Biñan City', 'demo.mika@markit.local',
 '09011111111',
 '$2y$12$wRFtyjKKzr9hmosVECLUKeP8IN0mKeKyfmBRZV6psvGqUpMVHXfIO',
 1, 'USER'),

(3, 'Carlo Reyes (Demo)', 25, 'Biñan City', 'demo.carlo@markit.local',
 '09022222222',
 '$2y$12$wRFtyjKKzr9hmosVECLUKeP8IN0mKeKyfmBRZV6psvGqUpMVHXfIO',
 1, 'USER'),

(4, 'Alyssa Cruz (Demo)', 23, 'Biñan City', 'demo.alyssa@markit.local',
 '09033333333',
 '$2y$12$wRFtyjKKzr9hmosVECLUKeP8IN0mKeKyfmBRZV6psvGqUpMVHXfIO',
 1, 'USER'),

(5, 'Paolo Garcia (Demo)', 27, 'Biñan City', 'demo.paolo@markit.local',
 '09044444444',
 '$2y$12$wRFtyjKKzr9hmosVECLUKeP8IN0mKeKyfmBRZV6psvGqUpMVHXfIO',
 1, 'USER');


-- SHOPS

INSERT INTO shops
(id, name, pictures, barangay, address, min_price, max_price,
 contact, open_time, close_time, schedule, services, status)
VALUES

(1, 'Joel and Rosie',
 'photo/joelandrosie-shop.jpg,photo/joelandrosie-shop2.jpg,photo/joelandrosie-shop3.jpg',
 NULL, NULL, NULL, NULL, NULL,
 '09:00:00', '18:00:00', 'Mon,Tue,Wed,Thu,Fri,Sat',
 'Screen replacement,Battery replacement,Charging port repair',
 'approved'),

(3, 'Freddietech Repair Shop',
 'photo/freddietech-shop.png,photo/freddietech-shop2.png,photo/freddietech-shop3.png',
 'Malamig', 'Brgy. Malamig, Biñan City', 300, 2200, '09561234567',
 '08:30:00', '19:00:00', 'Mon,Tue,Wed,Thu,Fri,Sat',
 'Screen replacement,Battery replacement,Software troubleshooting,Charging port repair',
 'approved'),

(4, 'PhoneElite Repair Shop',
 'photo/phoneelite-shop.png,photo/phoneelite-shop2.png,photo/phoneelite-shop3.png',
 'Santo Tomas', 'Brgy. Santo Tomas, Biñan City', 150, 1500, '09192223333',
 '10:00:00', '19:00:00', 'Mon,Tue,Wed,Thu,Fri,Sat',
 'LCD replacement,Battery replacement,Phone diagnostics,Screen protector installation',
 'approved'),

(5, 'Zorro Repair Shop',
 'photo/zorro-repair-shop.png,photo/zorro-repair-shop2.png',
 'Platero', 'Brgy. Platero, Biñan City', 350, 2800, '09451234567',
 '09:00:00', '17:30:00', 'Mon,Tue,Wed,Thu,Fri',
 'Screen replacement,Charging port repair,Camera repair,Water damage inspection',
 'approved'),

(6, 'Kanto Repair Shop',
 'photo/kanto-shop.png,photo/kanto-shop2.png,photo/kanto-shop3.png',
 'San Antonio', 'Brgy. San Antonio, Biñan City', 250, 3000, '09281234567',
 '08:00:00', '20:00:00', 'Mon,Tue,Wed,Thu,Fri,Sat,Sun',
 'Battery replacement,Screen replacement,Speaker repair,Software troubleshooting',
 'approved'),

(7, 'HighTech Shop',
 'photo/hightech-shop.png,photo/hightech-shop2.png',
 'Zapote', 'Brgy. Zapote, Biñan City', 400, 3500, '09671234567',
 '10:00:00', '18:00:00', 'Mon,Tue,Wed,Thu,Fri,Sat',
 'Advanced diagnostics,Motherboard repair,Screen replacement,Data recovery',
 'approved'),

(8, 'JCB Shop',
 'photo/jcb-shop.png,photo/jcb-shop2.png,photo/jcb-shop3.png',
 'De La Paz', 'Brgy. De La Paz, Biñan City', 250, 2000, '09181112222',
 '09:30:00', '18:30:00', 'Mon,Tue,Wed,Thu,Fri,Sat',
 'Battery replacement,Charging port repair,Screen replacement,Phone cleaning',
 'approved'),

(9, 'Zach Repair Shop',
 'photo/zach-shop.png,photo/zach-shop2.png',
 'Poblacion', 'Brgy. Poblacion, Biñan City', 200, 1800, '09351234567',
 '08:00:00', '17:00:00', 'Mon,Tue,Wed,Thu,Fri',
 'Screen replacement,Battery replacement,Software troubleshooting',
 'approved'),

(10, 'Reboot Shop',
 'photo/reboot-shop.png,photo/reboot-shop2.png',
 'Mampalasan', 'Brgy. Mampalasan, Biñan City', 200, 2400, '09201234567',
 '11:00:00', '20:00:00', 'Tue,Wed,Thu,Fri,Sat,Sun',
 'Phone diagnostics,Software troubleshooting,Charging port repair,Data recovery',
 'approved'),

(11, 'CM ZONE Repair Shop',
 'photo/cmzone-shop.png,photo/cmzone-shop2.png,photo/cmzone-shop3.png',
 'Canlalay', 'Brgy. Canlalay, Biñan City', 300, 2500, '09171234567',
 '09:00:00', '18:00:00', 'Mon,Tue,Wed,Thu,Fri,Sat',
 'Screen replacement,Camera repair,Battery replacement,Speaker repair',
 'approved'),

(12, 'MJ Repair Shop',
 'photo/mj-shop.png,photo/mj-shop2.png',
 'Timbao', 'Brgy. Timbao, Biñan City', 280, 2900, '09231234567',
 '08:30:00', '17:30:00', 'Mon,Tue,Wed,Thu,Fri,Sat',
 'LCD replacement,Water damage inspection,Battery replacement,Phone diagnostics',
 'approved'),

(13, 'Secret Repair Shop',
 'photo/secret-shop.png',
 'Soro-soro', 'Brgy. Soro-soro, Biñan City', 180, 1900, '09221234567',
 '10:00:00', '19:00:00', 'Mon,Tue,Wed,Thu,Fri,Sat,Sun',
 'Screen replacement,Charging port repair,Phone cleaning,Software troubleshooting',
 'approved');


-- REVIEWS
-- Three reviewers per shop. Averages are grouped into 2, 3, 4 and 4.67.

INSERT INTO reviews
(shop_id, user_id, rating, comment, edited, created_at)
VALUES

-- Average: 2.00

(1, 2, 1, 'The repair did not meet my expectations.', 0, '2026-10-12 10:30:00'),
(1, 3, 2, 'The service was acceptable, but waiting time was long.', 0, '2026-10-18 14:20:00'),
(1, 4, 3, 'The repair worked, although the experience could improve.', 0, '2026-11-02 11:15:00'),

(3, 2, 3, 'The repair was completed, but communication could improve.', 0, '2026-10-15 09:40:00'),
(3, 3, 1, 'I was disappointed with the overall service.', 0, '2026-10-25 13:30:00'),
(3, 5, 2, 'The service was below my expectations.', 0, '2026-11-05 15:10:00'),

(4, 3, 2, 'The repair took longer than expected.', 0, '2026-10-20 12:00:00'),
(4, 4, 3, 'Average service and room for improvement.', 0, '2026-10-28 16:30:00'),
(4, 5, 1, 'I was not satisfied with the repair.', 0, '2026-11-08 10:45:00'),

-- Average: 3.00

(5, 2, 2, 'The service was okay, but the waiting time was long.', 0, '2026-10-22 11:20:00'),
(5, 4, 3, 'The repair was satisfactory overall.', 0, '2026-11-01 13:40:00'),
(5, 5, 4, 'Good repair quality and reasonable pricing.', 0, '2026-11-12 09:15:00'),

(6, 2, 4, 'Good service and helpful staff.', 0, '2026-10-17 15:00:00'),
(6, 3, 2, 'The repair was completed, but service was slow.', 0, '2026-10-30 10:20:00'),
(6, 4, 3, 'A decent experience overall.', 0, '2026-11-14 14:50:00'),

(7, 3, 3, 'The repair was satisfactory, but the price was high.', 0, '2026-10-19 09:10:00'),
(7, 4, 4, 'Professional service and clear explanations.', 0, '2026-11-03 12:25:00'),
(7, 5, 2, 'The experience could have been better.', 0, '2026-11-16 16:00:00'),

-- Average: 4.00

(8, 2, 3, 'My phone was repaired properly.', 0, '2026-10-21 10:00:00'),
(8, 3, 4, 'Good service and approachable staff.', 0, '2026-11-04 14:30:00'),
(8, 5, 5, 'Excellent repair experience.', 0, '2026-11-19 11:45:00'),

(9, 2, 5, 'Quick service and friendly staff.', 0, '2026-10-23 13:15:00'),
(9, 4, 3, 'The repair was good, but waiting time was long.', 0, '2026-11-06 09:50:00'),
(9, 5, 4, 'Satisfied with the repair results.', 0, '2026-11-21 15:30:00'),

(10, 2, 4, 'Helpful staff and good repair quality.', 0, '2026-10-24 10:40:00'),
(10, 3, 5, 'Very satisfied with the service.', 0, '2026-11-09 13:00:00'),
(10, 5, 3, 'The repair was satisfactory overall.', 0, '2026-11-23 16:20:00'),

-- Average: 4.67

(11, 2, 5, 'Excellent repair quality and accommodating staff.', 0, '2026-10-26 11:10:00'),
(11, 3, 5, 'Very good experience and efficient service.', 0, '2026-11-11 14:10:00'),
(11, 4, 4, 'Good service and reasonable pricing.', 0, '2026-11-25 10:30:00'),

(12, 2, 4, 'Helpful staff and clear repair explanations.', 0, '2026-10-27 09:30:00'),
(12, 4, 5, 'Very satisfied with the repair quality.', 0, '2026-11-13 12:15:00'),
(12, 5, 5, 'Excellent service. My phone works properly again.', 0, '2026-11-27 15:40:00'),

(13, 3, 5, 'Fast and reliable repair service.', 0, '2026-10-29 10:20:00'),
(13, 4, 4, 'Good service and reasonable pricing.', 0, '2026-11-15 13:45:00'),
(13, 5, 5, 'Satisfied with the overall experience.', 0, '2026-11-29 16:10:00');


-- VERIFY RATINGS

SELECT
    s.id,
    s.name,
    COUNT(r.id) AS review_count,
    ROUND(AVG(r.rating), 2) AS average_rating
FROM shops s
LEFT JOIN reviews r ON r.shop_id = s.id
GROUP BY s.id, s.name
ORDER BY s.id;

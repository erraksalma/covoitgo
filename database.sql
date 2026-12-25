CREATE DATABASE IF NOT EXISTS covoitgo;
USE covoitgo;

DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS trips;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS reviews;

CREATE TABLE users(
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone_number VARCHAR(20) NOT NULL,
    password VARCHAR(100) NOT NULL
);

CREATE TABLE trips(
    id INT PRIMARY KEY AUTO_INCREMENT,
    driver_id INT NOT NULL,
    departure_city VARCHAR(50) NOT NULL,
    arrival_city VARCHAR(50) NOT NULL,
    trip_hour TIME NOT NULL,
    trip_date DATE NOT NULL,
    price DECIMAL(8,2) NOT NULL CHECK ( price>0 ),
    available_seats INT NOT NULL CHECK ( available_seats>0 ),
    FOREIGN KEY (driver_id) REFERENCES users(id)
);

CREATE TABLE reservations(
    id INT PRIMARY KEY AUTO_INCREMENT,
    trip_id INT NOT NULL ,
    passenger_id INT NOT NULL ,
    seats_reserved INT NOT NULL CHECK ( seats_reserved>0 ),
    status ENUM('pending','finished','completed','cancelled') DEFAULT 'pending',
    FOREIGN KEY (trip_id) REFERENCES trips(id),
    FOREIGN KEY (passenger_id) REFERENCES users(id)
);

CREATE TABLE reviews(
    id INT PRIMARY KEY AUTO_INCREMENT,
    reservation_id INT NOT NULL,
    comment TEXT,
    FOREIGN KEY (reservation_id) REFERENCES reservations(id)
);

INSERT INTO reservations (trip_id, passenger_id, seats_reserved, status) VALUES
(1, 2, 1, 'completed'),
(1, 3, 2, 'completed'),
(2, 4, 1, 'completed'),
(3, 5, 1, 'pending'),
(3, 4, 1, 'pending'),
(4, 1, 1, 'completed'),
(5, 3, 1, 'cancelled'),
(6, 5, 2, 'pending');


USE covoitgo;

INSERT INTO users (full_name, email, phone_number, password) VALUES
('Youssef Alami', 'youssef@covoitgo.ma', '0611223344', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Salma Benali', 'salma@covoitgo.ma', '0622334455', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Amine Tazi', 'amine@covoitgo.ma', '0633445566', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Kenza Idrissi', 'kenza@covoitgo.ma', '0644556677', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Omar Chraibi', 'omar@covoitgo.ma', '0655667788', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO trips (driver_id, departure_city, arrival_city, trip_date, trip_hour, price, available_seats) VALUES
(1, 'Safi', 'Marrakech', '2026-12-20', '08:00:00', 80.00, 3),
(2, 'Casablanca', 'Rabat', '2026-12-22', '09:30:00', 50.00, 4),
(1, 'Safi', 'Casablanca', '2026-12-28', '07:00:00', 120.00, 3),
(3, 'Marrakech', 'Agadir', '2026-12-29', '14:00:00', 100.00, 2),
(2, 'Rabat', 'Tanger', '2026-12-30', '10:00:00', 110.00, 3),
(4, 'Fes', 'Meknes', '2027-01-05', '16:30:00', 40.00, 4);

INSERT INTO reviews (id, reservation_id, comment) VALUES
( 2,  'Trajet très agréable et conducteur ponctuel !'),
( 3,  'Bonne conduite, voiture confortable.'),
( 4,  'Super expérience, je recommande Salma sans hésiter.');

USE covoitgo;

-- 1. Tous les utilisateurs
SELECT * FROM users;

-- 2. Tous les trajets
SELECT * FROM trips;

-- 3. Informations des utilisateurs
SELECT id, full_name, email, phone_number
FROM users;

-- 4. Trajets et prix
SELECT id, departure_city, arrival_city, price, available_seats
FROM trips;




-- 5. Trajets au départ de Safi
SELECT *
FROM trips
WHERE departure_city = 'Safi';

-- 6. Trajets de Safi vers Casablanca
SELECT *
FROM trips
WHERE departure_city = 'Safi'
AND arrival_city = 'Casablanca';

-- 7. Trajets à moins de 100 DH
SELECT *
FROM trips
WHERE price < 100;

-- 8. Réservations terminées
SELECT *
FROM reservations
WHERE status = 'completed';

-- 9. Réservations en attente
SELECT *
FROM reservations
WHERE status = 'pending';

-- 10. Utilisateurs dont le nom contient Salma
SELECT *
FROM users
WHERE full_name LIKE '%Salma%';




-- 11. Trajets du moins cher au plus cher
SELECT *
FROM trips
ORDER BY price ASC;

-- 12. Les trois trajets les plus chers
SELECT *
FROM trips
ORDER BY price DESC
LIMIT 3;

-- 13. Trajets triés par date et heure
SELECT *
FROM trips
ORDER BY trip_date ASC, trip_hour ASC;




-- 14. Trajets avec le nom du conducteur
SELECT
    t.id,
    u.full_name AS driver,
    t.departure_city,
    t.arrival_city,
    t.trip_date,
    t.trip_hour,
    t.price
FROM trips t
INNER JOIN users u ON t.driver_id = u.id;

-- 15. Réservations avec passagers et trajets
SELECT
    r.id AS reservation_id,
    u.full_name AS passenger,
    t.departure_city,
    t.arrival_city,
    r.seats_reserved,
    r.status
FROM reservations r
INNER JOIN users u ON r.passenger_id = u.id
INNER JOIN trips t ON r.trip_id = t.id;

-- 16. Avis avec passagers et trajets
SELECT
    rv.id AS review_id,
    u.full_name AS passenger,
    t.departure_city,
    t.arrival_city,
    rv.comment
FROM reviews rv
INNER JOIN reservations r ON rv.reservation_id = r.id
INNER JOIN users u ON r.passenger_id = u.id
INNER JOIN trips t ON r.trip_id = t.id;

-- 17. Nombre de trajets par conducteur
SELECT
    u.id,
    u.full_name,
    COUNT(t.id) AS total_trips
FROM users u
LEFT JOIN trips t ON u.id = t.driver_id
GROUP BY u.id, u.full_name;



-- 18. Prix moyen des trajets
SELECT AVG(price) AS average_price
FROM trips;

-- 19. Prix maximum
SELECT MAX(price) AS maximum_price
FROM trips;

-- 20. Nombre total de trajets
SELECT COUNT(*) AS total_trips
FROM trips;

-- 21. Nombre de réservations par statut
SELECT status, COUNT(*) AS total
FROM reservations
GROUP BY status;

-- 22. Places réservées par trajet (hors annulations)
SELECT
    t.id,
    t.departure_city,
    t.arrival_city,
    COALESCE(
        SUM(
            CASE
                WHEN r.status != 'cancelled'
                THEN r.seats_reserved
                ELSE 0
            END
        ), 0
    ) AS booked_seats
FROM trips t
LEFT JOIN reservations r ON t.id = r.trip_id
GROUP BY t.id, t.departure_city, t.arrival_city;




-- 23. Modifier le prix du trajet 1
UPDATE trips
SET price = 90.00
WHERE id = 1;

-- 24. Modifier le statut de la réservation 12
UPDATE reservations
SET status = 'completed'
WHERE id = 12;

-- 25. Modifier les places disponibles du trajet 1
UPDATE trips
SET available_seats = 2
WHERE id = 1;




-- 26. Supprimer l'avis numéro 4
DELETE FROM reviews
WHERE id = 4;
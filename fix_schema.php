<?php
require_once 'config/db.php';

try {
    // 1. Rename existing tables to backup if they exist and schema is wrong
    // Check flights schema
    $stmt = $pdo->query("SHOW COLUMNS FROM flights LIKE 'departure_airport_id'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("RENAME TABLE flights TO flights_backup_" . time());
        echo "Renamed incompatible 'flights' table.\n";
    }

    // Check bookings schema (missing schedule_id)
    $stmt = $pdo->query("SHOW COLUMNS FROM bookings LIKE 'schedule_id'");
    if ($stmt->rowCount() == 0) {
        // Only rename if it exists
        $stmt = $pdo->query("SHOW TABLES LIKE 'bookings'");
        if ($stmt->rowCount() > 0) {
            $pdo->exec("RENAME TABLE bookings TO bookings_backup_" . time());
            echo "Renamed incompatible 'bookings' table.\n";
        }
    }
    
    // 2. Run SQL from database.sql (manually or parsing)
    // I will execute the creation commands directly here for control
    
    // Airports
    $pdo->exec("CREATE TABLE IF NOT EXISTS airports (
        airport_id INT AUTO_INCREMENT PRIMARY KEY,
        airport_name VARCHAR(100) NOT NULL,
        city VARCHAR(100) NOT NULL,
        country VARCHAR(100) NOT NULL,
        airport_code VARCHAR(10) NOT NULL UNIQUE, 
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Insert Airports if empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM airports");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO airports (airport_name, city, country, airport_code) VALUES 
        ('JFK International', 'New York', 'USA', 'JFK'),
        ('Heathrow Airport', 'London', 'UK', 'LHR'),
        ('Dubai International', 'Dubai', 'UAE', 'DXB'),
        ('Singapore Changi', 'Singapore', 'Singapore', 'SIN'),
        ('Haneda Airport', 'Tokyo', 'Japan', 'HND')");
        echo "Inserted sample airports.\n";
    }

    // Flights
    $pdo->exec("CREATE TABLE IF NOT EXISTS flights (
        flight_id INT AUTO_INCREMENT PRIMARY KEY,
        flight_number VARCHAR(20) NOT NULL UNIQUE,
        airline VARCHAR(100) NOT NULL,
        departure_airport_id INT NOT NULL,
        arrival_airport_id INT NOT NULL,
        price DECIMAL(10, 2) NOT NULL,
        FOREIGN KEY (departure_airport_id) REFERENCES airports(airport_id),
        FOREIGN KEY (arrival_airport_id) REFERENCES airports(airport_id),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Flight Schedule
    $pdo->exec("CREATE TABLE IF NOT EXISTS flight_schedule (
        schedule_id INT AUTO_INCREMENT PRIMARY KEY,
        flight_id INT NOT NULL,
        departure_time DATETIME NOT NULL,
        arrival_time DATETIME NOT NULL,
        seat_capacity INT NOT NULL,
        status ENUM('Scheduled', 'Delayed', 'Cancelled', 'Landed') DEFAULT 'Scheduled',
        FOREIGN KEY (flight_id) REFERENCES flights(flight_id) ON DELETE CASCADE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Bookings
    $pdo->exec("CREATE TABLE IF NOT EXISTS bookings (
        booking_id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        schedule_id INT NOT NULL,
        passenger_name VARCHAR(100) NOT NULL, 
        seat_count INT NOT NULL DEFAULT 1,
        total_price DECIMAL(10, 2) NOT NULL,
        booking_reference VARCHAR(20) NOT NULL UNIQUE,
        status ENUM('confirmed', 'cancelled', 'pending') DEFAULT 'confirmed',
        booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(user_id),
        FOREIGN KEY (schedule_id) REFERENCES flight_schedule(schedule_id)
    )");
    
    // Payments
    $pdo->exec("CREATE TABLE IF NOT EXISTS payments (
        payment_id INT AUTO_INCREMENT PRIMARY KEY,
        booking_id INT NOT NULL,
        amount DECIMAL(10, 2) NOT NULL,
        payment_method VARCHAR(50) DEFAULT 'Credit Card',
        transaction_ref VARCHAR(100),
        payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status ENUM('paid', 'refunded', 'pending') DEFAULT 'paid',
        FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE
    )");
    
    // Insert Sample Flights & Schedules
    $stmt = $pdo->query("SELECT COUNT(*) FROM flights");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO flights (flight_number, airline, departure_airport_id, arrival_airport_id, price) VALUES 
        ('DL123', 'Delta Airlines', 1, 2, 500.00),
        ('EK202', 'Emirates', 3, 1, 800.00),
        ('SQ345', 'Singapore Airlines', 4, 5, 450.00)");
        
        $flight_ids = $pdo->query("SELECT flight_id FROM flights")->fetchAll(PDO::FETCH_COLUMN);
        
        foreach($flight_ids as $fid) {
            $pdo->exec("INSERT INTO flight_schedule (flight_id, departure_time, arrival_time, seat_capacity, status) VALUES 
            ($fid, DATE_ADD(NOW(), INTERVAL 1 DAY), DATE_ADD(NOW(), INTERVAL 1 DAY + INTERVAL 6 HOUR), 150, 'Scheduled'),
            ($fid, DATE_ADD(NOW(), INTERVAL 3 DAY), DATE_ADD(NOW(), INTERVAL 3 DAY + INTERVAL 6 HOUR), 150, 'Scheduled')");
        }
        echo "Inserted sample flights and schedules.\n";
    }

    echo "Database schema fixed successfully.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

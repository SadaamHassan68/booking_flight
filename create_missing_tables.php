<?php
require_once 'config/db.php';

try {
    // Check if airports table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'airports'");
    if ($stmt->rowCount() == 0) {
        $sql = "CREATE TABLE IF NOT EXISTS airports (
            airport_id INT AUTO_INCREMENT PRIMARY KEY,
            airport_name VARCHAR(100) NOT NULL,
            city VARCHAR(100) NOT NULL,
            country VARCHAR(100) NOT NULL,
            airport_code VARCHAR(10) NOT NULL UNIQUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $pdo->exec($sql);
        echo "Created 'airports' table.\n";
        
        // Insert sample airports
        $sql = "INSERT INTO airports (airport_name, city, country, airport_code) VALUES 
        ('JFK International', 'New York', 'USA', 'JFK'),
        ('Heathrow Airport', 'London', 'UK', 'LHR'),
        ('Dubai International', 'Dubai', 'UAE', 'DXB'),
        ('Singapore Changi', 'Singapore', 'Singapore', 'SIN'),
        ('Haneda Airport', 'Tokyo', 'Japan', 'HND')";
        $pdo->exec($sql);
        echo "Inserted sample airports.\n";
    } else {
        echo "'airports' table exists.\n";
    }

    // Check if flight_schedule table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'flight_schedule'");
    if ($stmt->rowCount() == 0) {
        $sql = "CREATE TABLE IF NOT EXISTS flight_schedule (
            schedule_id INT AUTO_INCREMENT PRIMARY KEY,
            flight_id INT NOT NULL,
            departure_time DATETIME NOT NULL,
            arrival_time DATETIME NOT NULL,
            seat_capacity INT NOT NULL,
            status ENUM('Scheduled', 'Delayed', 'Cancelled', 'Landed') DEFAULT 'Scheduled',
            FOREIGN KEY (flight_id) REFERENCES flights(flight_id) ON DELETE CASCADE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $pdo->exec($sql);
        echo "Created 'flight_schedule' table.\n";
    } else {
        echo "'flight_schedule' table exists.\n";
    }

    // Check if payments table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'payments'");
    if ($stmt->rowCount() == 0) {
        $sql = "CREATE TABLE IF NOT EXISTS payments (
            payment_id INT AUTO_INCREMENT PRIMARY KEY,
            booking_id INT NOT NULL,
            amount DECIMAL(10, 2) NOT NULL,
            payment_method VARCHAR(50) DEFAULT 'Credit Card',
            transaction_ref VARCHAR(100),
            payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            status ENUM('paid', 'refunded', 'pending') DEFAULT 'paid',
            FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE
        )";
        $pdo->exec($sql);
        echo "Created 'payments' table.\n";
    } else {
         echo "'payments' table exists.\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

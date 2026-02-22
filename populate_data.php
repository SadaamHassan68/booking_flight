<?php
require_once 'config/db.php';

try {
    // Verify bookings table
    $stmt = $pdo->query("SHOW TABLES LIKE 'bookings'");
    if ($stmt->rowCount() == 0) {
        $sql = "CREATE TABLE bookings (
            booking_id INT(11) NOT NULL AUTO_INCREMENT,
            user_id INT(11) NOT NULL,
            schedule_id INT(11) NOT NULL,
            passenger_name VARCHAR(100) NOT NULL, 
            seat_count INT(11) NOT NULL DEFAULT 1,
            total_price DECIMAL(10, 2) NOT NULL,
            booking_reference VARCHAR(20) NOT NULL UNIQUE,
            status ENUM('confirmed', 'cancelled', 'pending') DEFAULT 'confirmed',
            booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (booking_id),
            CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id),
            CONSTRAINT fk_bookings_schedule FOREIGN KEY (schedule_id) REFERENCES flight_schedule(schedule_id)
        ) ENGINE=InnoDB";
        $pdo->exec($sql);
        echo "Created bookings table (retry).\n";
    } else {
        echo "Bookings table exists.\n";
    }

    // Insert Flights if empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM flights");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO flights (flight_number, airline, departure_airport_id, arrival_airport_id, price) VALUES 
        ('DL123', 'Delta Airlines', 1, 2, 500.00),
        ('EK202', 'Emirates', 3, 1, 800.00),
        ('SQ345', 'Singapore Airlines', 4, 5, 450.00)");
        echo "Inserted flights.\n";
    }

    // Insert Schedules if empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM flight_schedule");
    if ($stmt->fetchColumn() == 0) {
        $flight_ids = $pdo->query("SELECT flight_id FROM flights")->fetchAll(PDO::FETCH_COLUMN);
        
        foreach($flight_ids as $fid) {
            // Using simpler DATE_ADD syntax
            $sql = "INSERT INTO flight_schedule (flight_id, departure_time, arrival_time, seat_capacity, status) VALUES 
            ($fid, DATE_ADD(NOW(), INTERVAL 24 HOUR), DATE_ADD(NOW(), INTERVAL 30 HOUR), 150, 'Scheduled'),
            ($fid, DATE_ADD(NOW(), INTERVAL 72 HOUR), DATE_ADD(NOW(), INTERVAL 78 HOUR), 150, 'Scheduled')";
            $pdo->exec($sql);
            echo "Inserted schedules for flight $fid.\n";
        }
    } else {
        echo "Flight schedules exist.\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

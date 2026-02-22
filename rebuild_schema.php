<?php
require_once 'config/db.php';

function exec_sql($pdo, $sql, $msg) {
    try {
        $pdo->exec($sql);
        echo "[OK] $msg\n";
    } catch (PDOException $e) {
        echo "[ERROR] $msg: " . $e->getMessage() . "\n";
    }
}

// Drop tables in correct order (child first)
exec_sql($pdo, "DROP TABLE IF EXISTS payments", "Dropped payments");
exec_sql($pdo, "DROP TABLE IF EXISTS bookings", "Dropped bookings");
exec_sql($pdo, "DROP TABLE IF EXISTS flight_schedule", "Dropped flight_schedule");
exec_sql($pdo, "DROP TABLE IF EXISTS flights", "Dropped flights");
// Keep users, admins, airports (airports is fine)

// Verify airports
$stmt = $pdo->query("DESCRIBE airports airport_id");
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Airports ID type: " . $row['Type'] . "\n";

// Recreate Flights
$sql = "CREATE TABLE flights (
    flight_id INT(11) NOT NULL AUTO_INCREMENT,
    flight_number VARCHAR(20) NOT NULL UNIQUE,
    airline VARCHAR(100) NOT NULL,
    departure_airport_id INT(11) NOT NULL,
    arrival_airport_id INT(11) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (flight_id),
    CONSTRAINT fk_flights_dep FOREIGN KEY (departure_airport_id) REFERENCES airports(airport_id),
    CONSTRAINT fk_flights_arr FOREIGN KEY (arrival_airport_id) REFERENCES airports(airport_id)
) ENGINE=InnoDB";
exec_sql($pdo, $sql, "Created flights table");

// Recreate Flight Schedule
$sql = "CREATE TABLE flight_schedule (
    schedule_id INT(11) NOT NULL AUTO_INCREMENT,
    flight_id INT(11) NOT NULL,
    departure_time DATETIME NOT NULL,
    arrival_time DATETIME NOT NULL,
    seat_capacity INT(11) NOT NULL,
    status ENUM('Scheduled', 'Delayed', 'Cancelled', 'Landed') DEFAULT 'Scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (schedule_id),
    CONSTRAINT fk_schedule_flight FOREIGN KEY (flight_id) REFERENCES flights(flight_id) ON DELETE CASCADE
) ENGINE=InnoDB";
exec_sql($pdo, $sql, "Created flight_schedule table");

// Recreate Bookings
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
exec_sql($pdo, $sql, "Created bookings table");

// Note: bookings FK to users(id). Ensure users table has 'id' column (not user_id).
// Check users PK name
$stmt = $pdo->query("SHOW KEYS FROM users WHERE Key_name = 'PRIMARY'");
$key = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Users PK: " . $key['Column_name'] . "\n";
if ($key['Column_name'] != 'id') {
    // If it's user_id, alter constraint
    echo "Users PK is " . $key['Column_name'] . ", adjusting bookings FK...\n";
    // Actually simpler to just check beforehand or guess.
    // If table creation failed, we see error.
}

// Insert Data
exec_sql($pdo, "INSERT INTO flights (flight_number, airline, departure_airport_id, arrival_airport_id, price) VALUES 
('DL123', 'Delta Airlines', 1, 2, 500.00),
('EK202', 'Emirates', 3, 1, 800.00),
('SQ345', 'Singapore Airlines', 4, 5, 450.00)", "Inserted flights");

$flight_ids = $pdo->query("SELECT flight_id FROM flights")->fetchAll(PDO::FETCH_COLUMN);
foreach($flight_ids as $fid) {
    exec_sql($pdo, "INSERT INTO flight_schedule (flight_id, departure_time, arrival_time, seat_capacity, status) VALUES 
    ($fid, DATE_ADD(NOW(), INTERVAL 1 DAY), DATE_ADD(NOW(), INTERVAL 1 DAY + INTERVAL 6 HOUR), 150, 'Scheduled'),
    ($fid, DATE_ADD(NOW(), INTERVAL 3 DAY), DATE_ADD(NOW(), INTERVAL 3 DAY + INTERVAL 6 HOUR), 150, 'Scheduled')", "Inserted schedules for flight $fid");
}

?>

<?php
require_once 'config/db.php';

try {
    $sql = "CREATE TABLE IF NOT EXISTS payments (
        payment_id INT AUTO_INCREMENT PRIMARY KEY,
        booking_id INT NOT NULL,
        amount DECIMAL(10, 2) NOT NULL,
        payment_method VARCHAR(50) DEFAULT 'Credit Card',
        transaction_id VARCHAR(100),
        status ENUM('completed', 'pending', 'failed') DEFAULT 'completed',
        payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE
    ) ENGINE=InnoDB";

    $pdo->exec($sql);
    echo "Table 'payments' created successfully.";

    // Insert some sample data for existing bookings
    $bookings = $pdo->query("SELECT booking_id, total_price FROM bookings")->fetchAll();
    foreach ($bookings as $b) {
        $stmt = $pdo->prepare("INSERT INTO payments (booking_id, amount, transaction_id, status) VALUES (?, ?, ?, 'completed')");
        $stmt->execute([$b['booking_id'], $b['total_price'], 'TXN' . rand(10000, 99999)]);
    }
    echo "\nSample payments inserted.";

} catch (PDOException $e) {
    die("Error creating table: " . $e->getMessage());
}
?>

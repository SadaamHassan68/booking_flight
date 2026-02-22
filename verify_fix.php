<?php
require_once 'config/db.php';

try {
    echo "--- BOOKINGS TABLE ---\n";
    $stmt = $pdo->query("DESCRIBE bookings");
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        echo $row['Field'] . "\n";
    }

    echo "\n--- TEST QUERY (admin/dashboard.php) ---\n";
    $count = $pdo->query("SELECT COUNT(*) FROM flight_schedule")->fetchColumn();
    echo "Flight Schedules: $count\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

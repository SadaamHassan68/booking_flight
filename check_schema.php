<?php
require_once 'config/db.php';

$output = "";
try {
    $output .= "--- USERS TABLE ---\n";
    $stmt = $pdo->query("DESCRIBE users");
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $output .= $row['Field'] . "\n";
    }

    $output .= "\n--- BOOKINGS TABLE ---\n";
    $stmt = $pdo->query("DESCRIBE bookings");
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $output .= $row['Field'] . "\n";
    }

    $output .= "\n--- ADMINS TABLE ---\n";
    $stmt = $pdo->query("DESCRIBE admins");
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $output .= $row['Field'] . "\n";
    }

    file_put_contents('schema_check.txt', $output);

} catch (PDOException $e) {
    file_put_contents('schema_check.txt', "Error: " . $e->getMessage());
}
?>

<?php
require_once 'config/db.php';

try {
    echo "--- FLIGHTS TABLE ---\n";
    $stmt = $pdo->query("DESCRIBE flights");
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

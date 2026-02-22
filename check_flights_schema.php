<?php
require_once 'config/db.php';

try {
    echo "--- FLIGHTS TABLE ---\n";
    $stmt = $pdo->query("DESCRIBE flights");
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        // Echo out the row details
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
    
    // Check primary key
    $stmt = $pdo->query("SHOW KEYS FROM flights WHERE Key_name = 'PRIMARY'");
    if ($stmt->rowCount() > 0) {
        $key = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "Primary Key: " . $key['Column_name'] . "\n";
    } else {
        echo "NO PRIMARY KEY FOUND!\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

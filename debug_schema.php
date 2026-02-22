<?php
require_once 'config/db.php';

echo "--- AIRPORTS TABLE ---\n";
$stmt = $pdo->query("DESCRIBE airports");
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}

echo "\n--- FLIGHTS TABLE ---\n";
// Check if flights table exists
$stmt = $pdo->query("SHOW TABLES LIKE 'flights'");
if ($stmt->rowCount() > 0) {
    $stmt = $pdo->query("DESCRIBE flights");
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
} else {
    echo "Table 'flights' does not exist.\n";
}
?>

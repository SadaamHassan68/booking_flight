<?php
require_once 'config/db.php';
$stmt = $pdo->query("SELECT COUNT(*) FROM flights");
echo "Flights count: " . $stmt->fetchColumn() . "\n";

$stmt = $pdo->query("SELECT * FROM flights LIMIT 1");
print_r($stmt->fetch(PDO::FETCH_ASSOC));
?>

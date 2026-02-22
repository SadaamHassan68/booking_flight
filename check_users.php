<?php
require_once 'config/db.php';

echo "--- USERS ---\n";
$stmt = $pdo->query("SELECT id, name, email, role, password FROM users");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "ID: " . $row['id'] . " | Name: " . $row['name'] . " | Email: " . $row['email'] . " | Role: " . $row['role'] . "\n";
    // We won't print the full password hash for security/brevity, just the start
    echo "Hash: " . substr($row['password'], 0, 10) . "...\n\n";
}
?>

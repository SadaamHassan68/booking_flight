<?php
require_once 'config/db.php';

echo "--- ALL USERS ---\n";
$stmt = $pdo->query("SELECT id, name, email, role, password FROM users");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "ID: " . $row['id'] . "\n";
    echo "Name: " . $row['name'] . "\n";
    echo "Email: " . $row['email'] . "\n";
    echo "Role: " . $row['role'] . "\n";
    
    // Check common passwords
    $passwords = ['password', '123456', 'admin123', 'admin', 'user123'];
    $found = false;
    foreach ($passwords as $p) {
        if (password_verify($p, $row['password'])) {
            echo "MATCHED PASSWORD: " . $p . "\n";
            $found = true;
            break;
        }
    }
    if (!$found) echo "PASSWORD: [Unknown]\n";
    echo "--------------------------\n";
}
?>

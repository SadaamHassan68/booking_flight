<?php
require_once 'config/db.php';

$emails = ['admin@flight.com', 'admin@flightbooking.com', 'admin@gmail.com'];

foreach ($emails as $email) {
    echo "Checking $email...\n";
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        echo "FOUND ID: " . $user['id'] . ", Role: " . $user['role'] . "\n";
        if (password_verify('password', $user['password'])) {
            echo "PASS: 'password' is correct.\n";
        } else {
            echo "FAIL: 'password' is incorrect.\n";
        }
        if (password_verify('admin123', $user['password'])) {
            echo "PASS: 'admin123' is correct.\n";
        }
    } else {
        echo "NOT FOUND.\n";
    }
    echo "----------------\n";
}
?>

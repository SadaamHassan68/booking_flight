<?php
require_once 'config/db.php';

$email = 'admin@flight.com';
$password = 'password';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$name = 'Admin';
$role = 'admin';

// Check if user exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->rowCount() == 0) {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$name, $email, $hashed_password, $role])) {
        echo "User '$email' created successfully with password '$password'.\n";
    } else {
        echo "Error creating user.\n";
    }
} else {
    echo "User '$email' already exists. Updating password/role.\n";
    $stmt = $pdo->prepare("UPDATE users SET password = ?, role = ? WHERE email = ?");
    if ($stmt->execute([$hashed_password, $role, $email])) {
        echo "User updated.\n";
    }
}
?>

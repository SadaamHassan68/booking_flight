<?php
require_once 'config/db.php';

try {
    // 1. Add role column to users if not exists
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'role'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN role VARCHAR(20) DEFAULT 'user'");
        echo "Added role column to users table.\n";
    }

    // 2. Migrate admins to users
    $admins = $pdo->query("SELECT * FROM admins")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($admins as $admin) {
        // Check if email already exists in users
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$admin['email']]);
        if ($stmt->rowCount() == 0) {
            // Insert admin as user
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
            // Map full_name to name. If full_name is empty, use username.
            $name = !empty($admin['full_name']) ? $admin['full_name'] : $admin['username'];
            
            $stmt->execute([$name, $admin['email'], $admin['password']]);
            echo "Migrated admin: " . $admin['email'] . "\n";
        } else {
            // Update existing user to be admin? 
            // Better to just update the role if email matches
            $pdo->prepare("UPDATE users SET role = 'admin' WHERE email = ?")->execute([$admin['email']]);
            echo "Updated existing user to admin: " . $admin['email'] . "\n";
        }
    }
    
    echo "Migration completed.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

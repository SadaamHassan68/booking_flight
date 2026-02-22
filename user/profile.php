<?php
require_once '../config/db.php';
require_once '../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Fetch current user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch booking count for stats
$stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
$stmt->execute([$user_id]);
$booking_count = $stmt->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        $username = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);

        if (empty($username) || empty($email)) {
            $error = "Name and Email are required.";
        } else {
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?");
            if ($stmt->execute([$username, $email, $phone, $user_id])) {
                $_SESSION['user_name'] = $username;
                $success = "Profile updated successfully!";
                // Refresh user data
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$user_id]);
                $user = $stmt->fetch();
            } else {
                $error = "Failed to update profile.";
            }
        }
    } elseif (isset($_POST['update_password'])) {
        // ... (password update logic) ...
        if (password_verify($current_pass, $user['password'])) {
            if ($new_pass === $confirm_pass) {
                if (strlen($new_pass) >= 6) {
                    $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$hashed_pass, $user_id]);
                    $success = "Password changed successfully!";
                } else {
                    $error = "New password must be at least 6 characters.";
                }
            } else {
                $error = "New passwords do not match.";
            }
        } else {
            $error = "Incorrect current password.";
        }
    }
}
?>

<div class="user-container" style="padding-top: 2rem;">
    <!-- Profile Header/Cover -->
    <div style="background: linear-gradient(135deg, var(--secondary-color) 0%, #1e293b 100%); height: 200px; border-radius: 2rem; position: relative; margin-bottom: 5rem;">
        <div style="position: absolute; bottom: -60px; left: 3rem; display: flex; align-items: flex-end; gap: 2rem;">
            <div style="width: 150px; height: 150px; background: white; padding: 5px; border-radius: 2rem; box-shadow: var(--shadow-xl);">
                <div style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; border-radius: 1.8rem; display: flex; align-items: center; justify-content: center; font-size: 4rem; font-weight: 800; text-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                </div>
            </div>
            <div style="padding-bottom: 1.5rem;">
                <h1 style="color: white; font-size: 2.2rem; margin-bottom: 0.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.2);"><?php echo htmlspecialchars($user['name']); ?></h1>
                
                <!-- ... header badges ... -->
            </div>
        </div>
    </div>

    <!-- ... rest of layout ... -->

            <!-- Personal Info Card -->
            <div class="glass-card" style="padding: 3rem; margin-bottom: 3rem;">
                <!-- ... header ... -->

                <form method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                        <div class="form-group" style="grid-column: span 2;">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required style="height: 55px; border-radius: 12px; padding: 0 1.5rem; border: 1px solid #e2e8f0; font-weight: 500;">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required style="height: 55px; border-radius: 12px; padding: 0 1.5rem; border: 1px solid #e2e8f0; font-weight: 500;">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" style="height: 55px; border-radius: 12px; padding: 0 1.5rem; border: 1px solid #e2e8f0; font-weight: 500;">
                        </div>
                    </div>
                    <div style="margin-top: 1rem; display: flex; justify-content: flex-end;">
                        <button type="submit" name="update_profile" class="btn btn-primary" style="padding: 1rem 2.5rem; border-radius: 12px; font-weight: 700; box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);">Save Changes</button>
                    </div>
                </form>
            </div>

            <!-- Security Card -->
            <div class="glass-card" style="padding: 3rem;">
                <div style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 3rem;">
                    <div style="width: 50px; height: 50px; background: rgba(244, 63, 94, 0.1); color: var(--error-color); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div>
                        <h2 style="margin: 0; font-size: 1.5rem;">Security & Password</h2>
                        <p style="margin: 0; font-size: 0.9rem; color: var(--text-secondary);">Manage your password and account protection</p>
                    </div>
                </div>

                <form method="POST">
                    <div class="form-group">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required style="height: 55px; border-radius: 12px; border: 1px solid #e2e8f0;">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                        <div class="form-group">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control" placeholder="Min. 6 characters" required style="height: 55px; border-radius: 12px; border: 1px solid #e2e8f0;">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" required style="height: 55px; border-radius: 12px; border: 1px solid #e2e8f0;">
                        </div>
                    </div>
                    <div style="margin-top: 1rem; display: flex; justify-content: flex-end;">
                        <button type="submit" name="update_password" class="btn btn-outline" style="padding: 1rem 2.5rem; border-radius: 12px; font-weight: 700; border-color: var(--secondary-color); color: var(--secondary-color);">Update Password</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>

<style>
@keyframes slideIn {
    from { transform: translateY(-20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
</style>

<?php require_once '../includes/footer.php'; ?>


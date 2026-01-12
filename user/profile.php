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
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch booking count for stats
$stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
$stmt->execute([$user_id]);
$booking_count = $stmt->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_profile'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);

        if (empty($username) || empty($email)) {
            $error = "Name and Email are required.";
        } else {
            $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, phone = ? WHERE user_id = ?");
            if ($stmt->execute([$username, $email, $phone, $user_id])) {
                $_SESSION['user_name'] = $username;
                $success = "Profile updated successfully!";
                // Refresh user data
                $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
                $stmt->execute([$user_id]);
                $user = $stmt->fetch();
            } else {
                $error = "Failed to update profile.";
            }
        }
    } elseif (isset($_POST['update_password'])) {
        $current_pass = $_POST['current_password'];
        $new_pass = $_POST['new_password'];
        $confirm_pass = $_POST['confirm_password'];

        if (password_verify($current_pass, $user['password'])) {
            if ($new_pass === $confirm_pass) {
                if (strlen($new_pass) >= 6) {
                    $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?");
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
                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                </div>
            </div>
            <div style="padding-bottom: 1.5rem;">
                <h1 style="color: white; font-size: 2.2rem; margin-bottom: 0.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.2);"><?php echo htmlspecialchars($user['username']); ?></h1>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <span class="badge badge-confirmed" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.3); color: white;">Verified Member</span>
                    <span style="color: rgba(255,255,255,0.7); font-size: 0.95rem;">
                        <i class="far fa-calendar-alt"></i> Joined <?php echo date('M Y', strtotime($user['created_at'])); ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 3rem; margin-top: 2rem;">
        <!-- Left Sidebar: Stats & Info -->
        <aside>
            <div class="glass-card" style="padding: 2.5rem; margin-bottom: 2rem;">
                <h3 style="margin-bottom: 1.5rem; font-size: 1.2rem;">Travel Statistics</h3>
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 1rem; color: var(--text-secondary);">
                            <i class="fas fa-plane-departure" style="width: 20px;"></i>
                            <span>Total Trips</span>
                        </div>
                        <span style="font-weight: 700; color: var(--secondary-color); font-size: 1.2rem;"><?php echo $booking_count; ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 1rem; color: var(--text-secondary);">
                            <i class="fas fa-crown" style="width: 20px; color: #fbbf24;"></i>
                            <span>Status</span>
                        </div>
                        <span style="font-weight: 700; color: #fbbf24;">Elite Member</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 1rem; color: var(--text-secondary);">
                            <i class="fas fa-shield-alt" style="width: 20px;"></i>
                            <span>Security</span>
                        </div>
                        <span style="font-weight: 700; color: var(--success-color);">High</span>
                    </div>
                </div>
            </div>

            <div class="card" style="padding: 2rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 1.5rem;">
                <h4 style="margin-bottom: 1rem;">Privacy Notice</h4>
                <p style="font-size: 0.85rem; color: var(--text-secondary); line-height: 1.6;">
                    Your personal information is securely stored and handled according to our Privacy Policy. Daalo Airlines uses advanced encryption to protect your data.
                </p>
                <a href="#" style="font-size: 0.85rem; color: var(--primary-color); font-weight: 600; text-decoration: none;">Read more &rarr;</a>
            </div>
        </aside>

        <!-- Right Content: Forms -->
        <main>
            <?php if ($success): ?> 
                <div class="alert alert-success" style="margin-bottom: 2rem; animation: slideIn 0.3s ease-out;">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div> 
            <?php endif; ?>
            
            <?php if ($error): ?> 
                <div class="alert alert-error" style="margin-bottom: 2rem; animation: slideIn 0.3s ease-out;">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div> 
            <?php endif; ?>

            <!-- Personal Info Card -->
            <div class="glass-card" style="padding: 3rem; margin-bottom: 3rem;">
                <div style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 3rem;">
                    <div style="width: 50px; height: 50px; background: rgba(37, 99, 235, 0.1); color: var(--primary-color); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div>
                        <h2 style="margin: 0; font-size: 1.5rem;">Personal Information</h2>
                        <p style="margin: 0; font-size: 0.9rem; color: var(--text-secondary);">Update your profile and contact details</p>
                    </div>
                </div>

                <form method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                        <div class="form-group" style="grid-column: span 2;">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required style="height: 55px; border-radius: 12px; padding: 0 1.5rem; border: 1px solid #e2e8f0; font-weight: 500;">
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


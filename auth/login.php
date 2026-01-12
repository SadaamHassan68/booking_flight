<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        // Check Admin First
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_name'] = $admin['username'];
            header("Location: ../admin/dashboard.php");
            exit;
        }

        // Check User
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['username'];
            header("Location: ../user/dashboard.php");
            exit;
        }

        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Daalo Airlines</title>
    <link rel="stylesheet" href="/Booking%20flight/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="margin: 0; padding: 0; background: #f8fafc;">

<div class="auth-container" style="background: linear-gradient(135deg, rgba(37, 99, 235, 0.4) 0%, rgba(15, 23, 42, 0.8) 100%), url('https://images.unsplash.com/photo-1542296332-2e4473faf563?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem;">
    <div class="glass-card auth-card" style="max-width: 480px; width: 100%; animation: fadeInUp 0.8s ease-out; position: relative;">
        <!-- Back to Home -->
        <a href="../index.php" style="position: absolute; top: 2rem; left: 2rem; color: var(--text-secondary); text-decoration: none; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-arrow-left"></i> Home
        </a>

        <div class="auth-header" style="text-align: center; margin-bottom: 3rem; margin-top: 2rem;">
            <div style="width: 70px; height: 70px; background: var(--primary-color); color: white; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1.5rem; box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);">
                <i class="fas fa-plane"></i>
            </div>
            <h2 style="font-size: 2.2rem; color: var(--secondary-color); margin-bottom: 0.5rem; letter-spacing: -0.5px;">Welcome Back</h2>
            <p style="color: var(--text-secondary); font-size: 1.1rem;">Sign in to manage your bookings</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error" style="border-radius: 12px; margin-bottom: 2rem; display: flex; align-items: center; gap: 0.75rem;">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label class="form-label" style="font-weight: 600; font-size: 0.95rem;">Email Address</label>
                <div style="position: relative;">
                    <i class="far fa-envelope" style="position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: var(--text-secondary);"></i>
                    <input type="email" name="email" class="form-control" required placeholder="name@company.com" style="height: 55px; padding-left: 3.5rem; border-radius: 12px; border: 1px solid #e2e8f0; font-weight: 500;">
                </div>
            </div>
            
            <div class="form-group" style="margin-bottom: 1rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <label class="form-label" style="font-weight: 600; font-size: 0.95rem; margin-bottom: 0;">Password</label>
                    <a href="#" style="font-size: 0.85rem; color: var(--primary-color); font-weight: 600;">Forgot password?</a>
                </div>
                <div style="position: relative;">
                    <i class="fas fa-key" style="position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: var(--text-secondary);"></i>
                    <input type="password" name="password" class="form-control" required placeholder="••••••••" style="height: 55px; padding-left: 3.5rem; border-radius: 12px; border: 1px solid #e2e8f0; font-weight: 500;">
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 2rem;">
                <input type="checkbox" id="remember" style="width: 18px; height: 18px; cursor: pointer;">
                <label for="remember" style="font-size: 0.9rem; color: var(--text-secondary); cursor: pointer;">Remember me for 30 days</label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; height: 55px; border-radius: 12px; font-weight: 700; font-size: 1.1rem; box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2); display: flex; align-items: center; justify-content: center; gap: 0.75rem;">
                Sign In <i class="fas fa-arrow-right"></i>
            </button>
        </form>

        <div style="margin-top: 2.5rem; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 2rem;">
            <p style="color: var(--text-secondary);">
                Don't have an account? <a href="register.php" style="color: var(--primary-color); font-weight: 700; text-decoration: none;">Create an account</a>
            </p>
        </div>
    </div>
</div>

</body>
</html>


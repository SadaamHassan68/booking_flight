<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = trim($_POST['phone']);

    if (empty($username) || empty($email) || empty($password) || empty($phone)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $error = "Email is already registered.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            try {
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password, phone) VALUES (?, ?, ?, ?)");
                if ($stmt->execute([$username, $email, $hashed_password, $phone])) {
                    $success = "Registration successful! You can now login.";
                } else {
                    $error = "Something went wrong. Please try again.";
                }
            } catch (PDOException $e) {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Daalo Airlines</title>
    <link rel="stylesheet" href="/Booking%20flight/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="margin: 0; padding: 0;">

<div class="auth-container" style="background: linear-gradient(135deg, rgba(37, 99, 235, 0.4) 0%, rgba(15, 23, 42, 0.8) 100%), url('https://images.unsplash.com/photo-1542296332-2e4473faf563?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 4rem 2rem;">
    <div class="glass-card auth-card" style="max-width: 550px; width: 100%; animation: fadeInUp 0.8s ease-out; position: relative;">
        <!-- Back to Home -->
        <a href="../index.php" style="position: absolute; top: 2rem; left: 2rem; color: var(--text-secondary); text-decoration: none; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-arrow-left"></i> Home
        </a>

        <div class="auth-header" style="text-align: center; margin-bottom: 3rem; margin-top: 2rem;">
            <div style="width: 70px; height: 70px; background: var(--primary-color); color: white; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1.5rem; box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);">
                <i class="fas fa-user-plus"></i>
            </div>
            <h2 style="font-size: 2.2rem; color: var(--secondary-color); margin-bottom: 0.5rem; letter-spacing: -0.5px;">Create Account</h2>
            <p style="color: var(--text-secondary); font-size: 1.1rem;">Join Daalo Airlines for exclusive travel deals</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error" style="border-radius: 12px; margin-bottom: 2rem; display: flex; align-items: center; gap: 0.75rem;">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success" style="border-radius: 12px; margin-bottom: 2rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                    <i class="fas fa-check-circle"></i>
                    <span style="font-weight: 600;"><?php echo $success; ?></span>
                </div>
                <a href="login.php" class="btn btn-primary" style="width: 100%; margin-top: 1rem; text-align: center; text-decoration: none;">Login Now</a>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group" style="margin-bottom: 1.5rem; grid-column: span 2;">
                    <label class="form-label" style="font-weight: 600; font-size: 0.95rem;">Full Name</label>
                    <div style="position: relative;">
                        <i class="far fa-user" style="position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: var(--text-secondary);"></i>
                        <input type="text" name="username" class="form-control" required placeholder="John Doe" style="height: 55px; padding-left: 3.5rem; border-radius: 12px; border: 1px solid #e2e8f0; font-weight: 500;">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 600; font-size: 0.95rem;">Email Address</label>
                    <div style="position: relative;">
                        <i class="far fa-envelope" style="position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: var(--text-secondary);"></i>
                        <input type="email" name="email" class="form-control" required placeholder="name@email.com" style="height: 55px; padding-left: 3.5rem; border-radius: 12px; border: 1px solid #e2e8f0; font-weight: 500;">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 600; font-size: 0.95rem;">Phone Number</label>
                    <div style="position: relative;">
                        <i class="fas fa-phone-alt" style="position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: var(--text-secondary);"></i>
                        <input type="tel" name="phone" class="form-control" required placeholder="+252 ..." style="height: 55px; padding-left: 3.5rem; border-radius: 12px; border: 1px solid #e2e8f0; font-weight: 500;">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 600; font-size: 0.95rem;">Password</label>
                    <div style="position: relative;">
                        <i class="fas fa-key" style="position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: var(--text-secondary);"></i>
                        <input type="password" name="password" class="form-control" required placeholder="••••••••" style="height: 55px; padding-left: 3.5rem; border-radius: 12px; border: 1px solid #e2e8f0; font-weight: 500;">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" style="font-weight: 600; font-size: 0.95rem;">Confirm Password</label>
                    <div style="position: relative;">
                        <i class="fas fa-lock" style="position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: var(--text-secondary);"></i>
                        <input type="password" name="confirm_password" class="form-control" required placeholder="••••••••" style="height: 55px; padding-left: 3.5rem; border-radius: 12px; border: 1px solid #e2e8f0; font-weight: 500;">
                    </div>
                </div>
            </div>

            <div style="display: flex; align-items: flex-start; gap: 0.75rem; margin-bottom: 2rem;">
                <input type="checkbox" id="terms" required style="width: 18px; height: 18px; cursor: pointer; margin-top: 0.2rem;">
                <label for="terms" style="font-size: 0.9rem; color: var(--text-secondary); cursor: pointer; line-height: 1.4;">
                    I agree to the <a href="#" style="color: var(--primary-color); font-weight: 600;">Terms of Service</a> and <a href="#" style="color: var(--primary-color); font-weight: 600;">Privacy Policy</a>.
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; height: 55px; border-radius: 12px; font-weight: 700; font-size: 1.1rem; box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2); display: flex; align-items: center; justify-content: center; gap: 0.75rem;">
                Create Account <i class="fas fa-user-plus"></i>
            </button>
        </form>

        <div style="margin-top: 2.5rem; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 2rem;">
            <p style="color: var(--text-secondary);">
                Already have an account? <a href="login.php" style="color: var(--primary-color); font-weight: 700; text-decoration: none;">Sign in here</a>
            </p>
        </div>
    </div>
</div>

</body>
</html>


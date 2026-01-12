<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daalo Airlines | Flight Booking System</title>
    <link rel="stylesheet" href="/Booking%20flight/assets/css/style.css">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-container">
            <a href="/Booking%20flight/index.php" class="logo">
                <i class="fas fa-plane-departure"></i> Daalo
            </a>
            <ul class="nav-links">
                <?php 
                $current_uri = $_SERVER['REQUEST_URI'];
                $is_admin_area = (strpos($current_uri, '/admin/') !== false);
                $is_user_area = (strpos($current_uri, '/user/') !== false);
                
                if ($is_admin_area): ?>
                    <!-- Minimal Admin Header -->
                    <li><a href="/Booking%20flight/index.php" class="nav-link"><i class="fas fa-external-link-alt"></i> View Website</a></li>
                    <li style="margin-left: 2rem; color: var(--secondary-color); font-weight: 600; display: flex; align-items: center; gap: 0.5rem;">
                        <div style="width: 32px; height: 32px; background: var(--primary-color); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);">
                            <?php echo strtoupper(substr($_SESSION['admin_name'], 0, 1)); ?>
                        </div>
                        <?php echo htmlspecialchars($_SESSION['admin_name']); ?>
                    </li>
                <?php else: ?>
                    <!-- Regular Site Header -->
                    <li><a href="/Booking%20flight/index.php" class="nav-link <?php echo ($current_uri == '/Booking%20flight/index.php' || $current_uri == '/Booking%20flight/') ? 'active-nav' : ''; ?>">Home</a></li>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="/Booking%20flight/user/dashboard.php" class="nav-link <?php echo (strpos($current_uri, 'dashboard.php') !== false) ? 'active-nav' : ''; ?>">Dashboard</a></li>
                        <li><a href="/Booking%20flight/user/my_bookings.php" class="nav-link <?php echo (strpos($current_uri, 'my_bookings.php') !== false) ? 'active-nav' : ''; ?>">My Bookings</a></li>
                        
                        <li class="user-profile-nav" style="margin-left: 1.5rem; position: relative;">
                            <a href="/Booking%20flight/user/profile.php" style="display: flex; align-items: center; gap: 0.75rem; text-decoration: none; color: var(--secondary-color); font-weight: 600;">
                                <div style="width: 36px; height: 36px; background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: white; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);">
                                    <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                                </div>
                                <span class="hide-mobile"><?php echo explode(' ', $_SESSION['user_name'])[0]; ?></span>
                            </a>
                        </li>
                        <li><a href="/Booking%20flight/auth/logout.php" class="nav-link btn btn-outline" style="padding: 0.4rem 1rem; margin-left: 1rem; font-size: 0.9rem;">Logout</a></li>
                        
                    <?php elseif (isset($_SESSION['admin_id'])): ?>
                        <li><a href="/Booking%20flight/admin/dashboard.php" class="nav-link btn btn-primary" style="padding: 0.4rem 1rem; color: white;">Admin Panel</a></li>
                    <?php else: ?>
                        <li><a href="/Booking%20flight/auth/login.php" class="nav-link">Login</a></li>
                        <li><a href="/Booking%20flight/auth/register.php" class="btn btn-primary" style="padding: 0.5rem 1.25rem; border-radius: 30px;">Register</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

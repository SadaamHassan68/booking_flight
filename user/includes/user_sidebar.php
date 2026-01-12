<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="user-sidebar">
    <div class="sidebar-user-profile">
        <div class="avatar">
            <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
        </div>
        <div class="info">
            <span class="name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            <span class="role">Passenger</span>
        </div>
    </div>
    <div class="sidebar-menu">
        <a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-th-large"></i> Dashboard
        </a>
        <a href="../index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
            <i class="fas fa-search"></i> Search Flights
        </a>
        <a href="my_bookings.php" class="<?php echo $current_page == 'my_bookings.php' ? 'active' : ''; ?>">
            <i class="fas fa-ticket-alt"></i> My Bookings
        </a>
        <a href="#" class="nav-link">
            <i class="fas fa-user-circle"></i> Profile
        </a>
        <a href="../auth/logout.php" class="logout-link">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>

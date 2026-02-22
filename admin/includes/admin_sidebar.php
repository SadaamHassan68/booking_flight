<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="admin-sidebar">
    <div class="sidebar-header">
        <i class="fas fa-plane-departure" style="color: var(--primary-color);"></i>
        <span>Daalo Admin</span>
    </div>
    <div class="sidebar-menu">
        <a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a href="airports.php" class="<?php echo $current_page == 'airports.php' ? 'active' : ''; ?>">
            <i class="fas fa-building"></i> Airports
        </a>
        <a href="flights.php" class="<?php echo $current_page == 'flights.php' ? 'active' : ''; ?>">
            <i class="fas fa-map-marked-alt"></i> Airlines & Routes
        </a>
        <a href="schedules.php" class="<?php echo $current_page == 'schedules.php' ? 'active' : ''; ?>">
            <i class="fas fa-calendar-check"></i> Flight Schedules
        </a>
        <a href="bookings.php" class="<?php echo $current_page == 'bookings.php' ? 'active' : ''; ?>">
            <i class="fas fa-ticket-alt"></i> Bookings
        </a>
        <a href="users.php" class="<?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i> Passengers
        </a>
        <a href="../auth/logout.php" class="logout-link">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>

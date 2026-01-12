<?php
require_once '../config/db.php';
require_once '../includes/header.php';

// Ensure Admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch Stats
$stats = [
    'flights' => $pdo->query("SELECT COUNT(*) FROM flights")->fetchColumn(),
    'schedules' => $pdo->query("SELECT COUNT(*) FROM flight_schedule")->fetchColumn(),
    'bookings' => $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn(),
    'users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'revenue' => $pdo->query("SELECT SUM(total_price) FROM bookings WHERE status = 'confirmed'")->fetchColumn()
];
?>

<div class="admin-container">
    <?php include 'includes/admin_sidebar.php'; ?>
    
    <div class="admin-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Admin Dashboard</h1>
            <p class="text-secondary">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></p>
        </div>

        <!-- Stats Grid -->
        <div class="dashboard-grid">
            <div class="stat-card card">
                <div>
                    <span class="stat-label">Total Flights</span>
                    <span class="stat-value"><?php echo $stats['flights']; ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                    <i class="fas fa-route" style="color: var(--accent-color); font-size: 1.5rem;"></i>
                    <a href="flights.php" style="font-size: 0.8rem; color: var(--primary-color);">Manage &rarr;</a>
                </div>
            </div>
            <div class="stat-card card">
                <div>
                    <span class="stat-label">Active Schedules</span>
                    <span class="stat-value"><?php echo $stats['schedules']; ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                    <i class="fas fa-calendar-alt" style="color: var(--accent-color); font-size: 1.5rem;"></i>
                    <a href="schedules.php" style="font-size: 0.8rem; color: var(--primary-color);">Manage &rarr;</a>
                </div>
            </div>
            <div class="stat-card card">
                <div>
                    <span class="stat-label">Total Bookings</span>
                    <span class="stat-value"><?php echo $stats['bookings']; ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                    <i class="fas fa-ticket-alt" style="color: var(--accent-color); font-size: 1.5rem;"></i>
                    <a href="bookings.php" style="font-size: 0.8rem; color: var(--primary-color);">View All &rarr;</a>
                </div>
            </div>
            <div class="stat-card card">
                <div>
                    <span class="stat-label">Registered Users</span>
                    <span class="stat-value"><?php echo $stats['users']; ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                    <i class="fas fa-users" style="color: var(--accent-color); font-size: 1.5rem;"></i>
                    <a href="users.php" style="font-size: 0.8rem; color: var(--primary-color);">Manage &rarr;</a>
                </div>
            </div>
            <div class="stat-card card">
                <div>
                    <span class="stat-label">Total Revenue</span>
                    <span class="stat-value">$<?php echo number_format($stats['revenue'] ?? 0, 2); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
                    <i class="fas fa-dollar-sign" style="color: var(--success-color); font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

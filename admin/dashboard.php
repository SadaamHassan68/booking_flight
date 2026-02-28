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

// Fetch Recent Bookings
$recent_bookings = $pdo->query("
    SELECT b.*, u.name as user_name, f.flight_number, f.airline
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN flight_schedule fs ON b.schedule_id = fs.schedule_id
    JOIN flights f ON fs.flight_id = f.flight_id
    ORDER BY b.booking_date DESC
    LIMIT 5
")->fetchAll();

// Fetch Booking Stats for Chart (Last 7 days)
$chart_data = $pdo->query("
    SELECT DATE(booking_date) as date, COUNT(*) as count 
    FROM bookings 
    WHERE booking_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(booking_date)
    ORDER BY date ASC
")->fetchAll(PDO::FETCH_KEY_PAIR);

// Fill in missing dates with 0
$dates = [];
$counts = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $dates[] = date('M d', strtotime($date));
    $counts[] = $chart_data[$date] ?? 0;
}
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="admin-container">
    <?php include 'includes/admin_sidebar.php'; ?>
    
    <div class="admin-content animate-up">
        <!-- New Greeting Section -->
        <div style="background: var(--admin-sidebar-bg); padding: 2.5rem; border-radius: 16px; color: white; margin-bottom: 2rem; position: relative; overflow: hidden;">
            <div style="position: relative; z-index: 2;">
                <h1 style="color: white; font-size: 2.5rem; margin-bottom: 0.5rem; font-weight: 700;">Hello, <?php echo htmlspecialchars(explode(' ', $_SESSION['admin_name'] ?? 'Admin')[0]); ?>! 👋</h1>
                <p style="color: rgba(255,255,255,0.8); font-size: 1rem;">Here's what's happening in your aviation network today.</p>
            </div>
            <!-- Decorative circle -->
            <div style="position: absolute; right: -50px; top: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
        </div>

        <!-- Stats Grid (5 Cards) -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.25rem; margin-bottom: 2rem;">
            <!-- Revenue Card -->
            <div class="stat-card-premium" style="padding: 1.5rem; border-bottom: 4px solid #8b5cf6; background: linear-gradient(to bottom right, #ffffff, #f5f3ff);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <div style="font-size: 0.75rem; color: var(--text-secondary); font-weight: 700; text-transform: uppercase;">Total Revenue</div>
                    <div style="color: #8b5cf6; background: rgba(139, 92, 246, 0.1); width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
                <div style="font-size: 1.75rem; font-weight: 800; color: var(--text-primary);">$<?php echo number_format($stats['revenue'], 0); ?></div>
                <div style="font-size: 0.7rem; color: #8b5cf6; margin-top: 0.5rem; font-weight: 600;">
                    <i class="fas fa-wallet" style="margin-right: 4px;"></i> Settled
                </div>
            </div>

            <!-- Flights Card -->
            <div class="stat-card-premium" style="padding: 1.5rem; border-bottom: 4px solid var(--primary-color);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <div style="font-size: 0.75rem; color: var(--text-secondary); font-weight: 700; text-transform: uppercase;">Active Flights</div>
                    <div style="color: var(--primary-color); background: rgba(99, 102, 241, 0.1); width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-plane"></i>
                    </div>
                </div>
                <div style="font-size: 1.75rem; font-weight: 800; color: var(--text-primary);"><?php echo number_format($stats['flights']); ?></div>
                <div style="font-size: 0.7rem; color: var(--success-color); margin-top: 0.5rem; font-weight: 600;">
                    <i class="fas fa-circle" style="font-size: 0.5rem; vertical-align: middle; margin-right: 4px;"></i> Live Now
                </div>
            </div>

            <!-- Schedules Card -->
            <div class="stat-card-premium" style="padding: 1.5rem; border-bottom: 4px solid #10b981;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <div style="font-size: 0.75rem; color: var(--text-secondary); font-weight: 700; text-transform: uppercase;">Total Schedules</div>
                    <div style="color: #10b981; background: rgba(16, 185, 129, 0.1); width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                </div>
                <div style="font-size: 1.75rem; font-weight: 800; color: var(--text-primary);"><?php echo number_format($stats['schedules']); ?></div>
                <div style="font-size: 0.7rem; color: var(--text-secondary); margin-top: 0.5rem; font-weight: 600;">
                    <i class="fas fa-check-circle" style="margin-right: 4px;"></i> Active
                </div>
            </div>

            <!-- Bookings Card -->
            <div class="stat-card-premium" style="padding: 1.5rem; border-bottom: 4px solid #3b82f6;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <div style="font-size: 0.75rem; color: var(--text-secondary); font-weight: 700; text-transform: uppercase;">Reservations</div>
                    <div style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                </div>
                <div style="font-size: 1.75rem; font-weight: 800; color: var(--text-primary);"><?php echo number_format($stats['bookings']); ?></div>
                <div style="font-size: 0.7rem; color: #3b82f6; margin-top: 0.5rem; font-weight: 600;">
                    <i class="fas fa-chart-line" style="margin-right: 4px;"></i> 100% Growth
                </div>
            </div>

            <!-- Users Card -->
            <div class="stat-card-premium" style="padding: 1.5rem; border-bottom: 4px solid #f97316;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <div style="font-size: 0.75rem; color: var(--text-secondary); font-weight: 700; text-transform: uppercase;">Total Users</div>
                    <div style="color: #f97316; background: rgba(249, 115, 22, 0.1); width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div style="font-size: 1.75rem; font-weight: 800; color: var(--text-primary);"><?php echo number_format($stats['users']); ?></div>
                <div style="font-size: 0.7rem; color: #f97316; margin-top: 0.5rem; font-weight: 600;">
                    <i class="fas fa-info-circle" style="margin-right: 4px;"></i> Active
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            <!-- Left Side: Analytics -->
            <div class="premium-table-container" style="padding: 2rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--text-primary);">Booking Analytics</h3>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <a href="reports.php" style="font-size: 13px; color: var(--primary-color); font-weight: 700; text-decoration: none; padding-right: 15px;">Full Report</a>
                        <button style="background: #f8fafc; border: 1px solid var(--border-color); padding: 0.5rem 1rem; border-radius: 8px; font-size: 0.8rem; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-download"></i> Export
                        </button>
                    </div>
                </div>
                <div style="height: 350px;">
                    <canvas id="bookingChart"></canvas>
                </div>
            </div>

            <!-- Right Side: Recent Activity -->
            <div class="premium-table-container" style="padding: 2rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--text-primary);">Recent Bookings</h3>
                    <a href="bookings.php" style="font-size: 0.75rem; color: var(--primary-color); font-weight: 700;">View All</a>
                </div>

                <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                    <?php foreach($recent_bookings as $booking): ?>
                    <div style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 1rem; border-bottom: 1px solid #f1f5f9;">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <div style="width: 40px; height: 40px; border-radius: 10px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; font-weight: 800; color: var(--primary-color);">
                                <?php echo strtoupper(substr($booking['user_name'], 0, 1)); ?>
                            </div>
                            <div>
                                <div style="font-size: 0.9rem; font-weight: 700; color: var(--text-primary);"><?php echo htmlspecialchars($booking['user_name']); ?></div>
                                <div style="font-size: 0.75rem; color: var(--text-secondary);">ID: #<?php echo $booking['booking_id']; ?></div>
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <span class="status-pill <?php echo 'status-' . strtolower($booking['status']); ?>" style="font-size: 0.65rem; padding: 0.25rem 0.6rem;">
                                <?php echo ucfirst($booking['status']); ?>
                            </span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div style="margin-top: 2rem; background: #f8fafc; padding: 1.5rem; border-radius: 12px; border: 1px solid #f1f5f9;">
                    <h4 style="font-size: 0.85rem; font-weight: 800; margin-bottom: 1rem; color: var(--text-primary);">System Health</h4>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 0.7rem; font-weight: 700; margin-bottom: 0.4rem;">
                                <span>SERVER UPTIME</span>
                                <span style="color: var(--success-color);">99.9%</span>
                            </div>
                            <div style="height: 6px; background: #e2e8f0; border-radius: 10px;">
                                <div style="width: 99.9%; height: 100%; background: var(--success-color); border-radius: 10px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('bookingChart').getContext('2d');
        
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(99, 102, 241, 0.15)');
        gradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($dates); ?>,
                datasets: [{
                    label: 'Bookings',
                    data: <?php echo json_encode($counts); ?>,
                    borderColor: '#6366f1',
                    backgroundColor: gradient,
                    borderWidth: 4,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#6366f1',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    pointHoverBorderWidth: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 15,
                        titleFont: { size: 14, weight: 'bold', family: "'Outfit', sans-serif" },
                        bodyFont: { size: 14, family: "'Outfit', sans-serif" },
                        cornerRadius: 12,
                        displayColors: false,
                        boxPadding: 10
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.03)', drawBorder: false },
                        ticks: { font: { size: 11, weight: '700' }, color: '#94a3b8', padding: 10 }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11, weight: '700' }, color: '#94a3b8', padding: 10 }
                    }
                }
            }
        });
    });
</script>





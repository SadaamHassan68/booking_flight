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
    
    <div class="admin-content">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="welcome-text">
                <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_name']); ?> 👋</h1>
                <p>Here's what's happening with your flights today.</p>
            </div>
            <div class="date-display">
                <i class="far fa-calendar-alt"></i>
                <span><?php echo date('F d, Y'); ?></span>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="dashboard-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon-wrapper" style="background: #e0f2fe; color: #0284c7;">
                        <i class="fas fa-plane-departure"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo number_format($stats['flights']); ?></div>
                <div class="stat-label">Total Flights</div>
                <div class="stat-trend trend-neutral">
                    <i class="fas fa-minus"></i> Stable
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon-wrapper" style="background: #fef3c7; color: #d97706;">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo number_format($stats['schedules']); ?></div>
                <div class="stat-label">Active Schedules</div>
                <div class="stat-trend trend-up">
                    <i class="fas fa-arrow-up"></i> 12% increase
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon-wrapper" style="background: #dcfce7; color: #16a34a;">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo number_format($stats['bookings']); ?></div>
                <div class="stat-label">Total Bookings</div>
                <div class="stat-trend trend-up">
                    <i class="fas fa-arrow-up"></i> 8% this week
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon-wrapper" style="background: #f3e8ff; color: #9333ea;">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo number_format($stats['users']); ?></div>
                <div class="stat-label">Total Passengers</div>
                <div class="stat-trend trend-up">
                    <i class="fas fa-arrow-up"></i> 5 new today
                </div>
            </div>

             <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon-wrapper" style="background: #ecfdf5; color: #059669;">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
                <div class="stat-value">$<?php echo number_format($stats['revenue'], 2); ?></div>
                <div class="stat-label">Total Revenue</div>
                <div class="stat-trend trend-up">
                    <i class="fas fa-arrow-up"></i> 15% vs last month
                </div>
            </div>
        </div>

        
        <!-- Charts Section -->
        <div class="recent-activity" style="margin-bottom: 2rem;">
            <div class="section-header">
                <div class="section-Title">Booking Trends</div>
                <select style="padding: 0.5rem; border-radius: 8px; border: 1px solid #e2e8f0; color: #64748b;">
                    <option>Last 7 Days</option>
                </select>
            </div>
            <div style="height: 300px; width: 100%;">
                <canvas id="bookingChart"></canvas>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            <!-- Recent Activity -->
            <div class="recent-activity">
                <div class="section-header">
                    <div class="section-Title">Recent Bookings</div>
                    <a href="bookings.php" class="view-all-btn">View All</a>
                </div>
                
                <div class="table-container">
                    <table class="recent-table">
                        <thead>
                            <tr>
                                <th>Passenger</th>
                                <th>Flight</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_bookings as $booking): 
                                $initials = strtoupper(substr($booking['user_name'], 0, 2));
                            ?>
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="user-avatar-sm"><?php echo $initials; ?></div>
                                        <div>
                                            <div style="font-weight: 600;"><?php echo htmlspecialchars($booking['user_name']); ?></div>
                                            <div style="font-size: 0.75rem; color: #94a3b8;"><?php echo htmlspecialchars($booking['booking_reference']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 600;"><?php echo $booking['flight_number']; ?></div>
                                    <div style="font-size: 0.75rem; color: #94a3b8;"><?php echo $booking['airline']; ?></div>
                                </td>
                                <td>
                                    <?php echo date('M d, H:i', strtotime($booking['booking_date'])); ?>
                                </td>
                                <td>
                                    <span class="badge badge-<?php echo strtolower($booking['status']); ?>">
                                        <?php echo ucfirst($booking['status']); ?>
                                    </span>
                                </td>
                                <td style="font-weight: 600;">
                                    $<?php echo number_format($booking['total_price'], 2); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($recent_bookings)): ?>
                                <tr><td colspan="5" style="text-align: center; padding: 2rem;">No bookings found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Actions / Mini Calendar placeholder -->
            <div class="recent-activity">
                 <div class="section-header">
                    <div class="section-Title">Quick Actions</div>
                </div>
                <!-- ... existing quick actions ... -->
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <a href="schedules.php" style="padding: 1rem; background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border-radius: 12px; display: flex; align-items: center; gap: 1rem; text-decoration: none; font-weight: 600; transition: transform 0.2s;">
                        <div style="background: rgba(255,255,255,0.2); width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-plus"></i>
                        </div>
                        Add Schedule
                    </a>
                    <a href="flights.php" style="padding: 1rem; background: white; border: 1px solid #e2e8f0; color: #1e293b; border-radius: 12px; display: flex; align-items: center; gap: 1rem; text-decoration: none; font-weight: 600; transition: background 0.2s;">
                        <div style="background: #f1f5f9; width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #64748b;">
                            <i class="fas fa-plane"></i>
                        </div>
                        Manage Flights
                    </a>
                    <a href="users.php" style="padding: 1rem; background: white; border: 1px solid #e2e8f0; color: #1e293b; border-radius: 12px; display: flex; align-items: center; gap: 1rem; text-decoration: none; font-weight: 600; transition: background 0.2s;">
                        <div style="background: #f1f5f9; width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #64748b;">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        Add Passenger
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    const ctx = document.getElementById('bookingChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($dates); ?>,
            datasets: [{
                label: 'Bookings',
                data: <?php echo json_encode($counts); ?>,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#2563eb',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    titleFont: { size: 13 },
                    bodyFont: { size: 14, weight: 'bold' },
                    cornerRadius: 8,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#f1f5f9',
                        drawBorder: false
                    },
                    ticks: {
                        stepSize: 1,
                        font: { family: "'Outfit', sans-serif" }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: { family: "'Outfit', sans-serif" }
                    }
                }
            }
        }
    });
</script>



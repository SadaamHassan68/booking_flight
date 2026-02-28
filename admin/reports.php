<?php
require_once '../config/db.php';
require_once '../includes/header.php';

// Ensure Admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// 1. Overall Stats
$overall_stats = $pdo->query("
    SELECT 
        COUNT(*) as total_bookings,
        SUM(CASE WHEN status = 'confirmed' THEN total_price ELSE 0 END) as total_revenue,
        SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_bookings,
        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_bookings
    FROM bookings
")->fetch();

// 2. Monthly Bookings & Revenue (Current Year)
$monthly_data = $pdo->query("
    SELECT 
        MONTHNAME(booking_date) as month,
        COUNT(*) as booking_count,
        SUM(CASE WHEN status = 'confirmed' THEN total_price ELSE 0 END) as revenue
    FROM bookings
    WHERE YEAR(booking_date) = YEAR(CURDATE())
    GROUP BY MONTH(booking_date)
    ORDER BY MONTH(booking_date)
")->fetchAll();

$months = [];
$booking_counts = [];
$revenues = [];

foreach ($monthly_data as $row) {
    $months[] = $row['month'];
    $booking_counts[] = $row['booking_count'];
    $revenues[] = (float)$row['revenue'];
}

// 3. Top Flights (by revenue)
$top_flights = $pdo->query("
    SELECT 
        f.flight_number, 
        f.airline,
        COUNT(b.booking_id) as total_bookings,
        SUM(b.total_price) as total_revenue
    FROM bookings b
    JOIN flight_schedule fs ON b.schedule_id = fs.schedule_id
    JOIN flights f ON fs.flight_id = f.flight_id
    WHERE b.status = 'confirmed'
    GROUP BY f.flight_id
    ORDER BY total_revenue DESC
    LIMIT 5
")->fetchAll();

// 4. Passenger Demographics (Top Users by Bookings)
$top_users = $pdo->query("
    SELECT 
        u.name,
        u.email,
        COUNT(b.booking_id) as booking_count,
        SUM(b.total_price) as total_spent
    FROM users u
    JOIN bookings b ON u.id = b.user_id
    GROUP BY u.id
    ORDER BY booking_count DESC
    LIMIT 5
")->fetchAll();

?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="admin-container">
    <?php include 'includes/admin_sidebar.php'; ?>
    
    <div class="admin-content animate-up">
        <div style="margin-bottom: 2rem;">
            <h1 style="font-size: 2rem; font-weight: 800; color: var(--text-primary); margin-bottom: 0.5rem;">Analytical Reports</h1>
            <p style="color: var(--text-secondary);">Comprehensive overview of system performance and business metrics.</p>
        </div>

        <!-- Summary Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
            <div class="stat-card-premium" style="padding: 1.5rem; border-left: 4px solid var(--primary-color);">
                <div style="color: var(--text-secondary); font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">Total Revenue</div>
                <div style="font-size: 1.8rem; font-weight: 800; color: var(--text-primary); margin: 0.5rem 0;">$<?php echo number_format($overall_stats['total_revenue'], 2); ?></div>
                <div style="font-size: 0.7rem; color: var(--success-color); font-weight: 600;"><i class="fas fa-arrow-up"></i> All-time earnings</div>
            </div>
            <div class="stat-card-premium" style="padding: 1.5rem; border-left: 4px solid #10b981;">
                <div style="color: var(--text-secondary); font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">Confirmed Bookings</div>
                <div style="font-size: 1.8rem; font-weight: 800; color: var(--text-primary); margin: 0.5rem 0;"><?php echo number_format($overall_stats['confirmed_bookings']); ?></div>
                <div style="font-size: 0.7rem; color: var(--success-color); font-weight: 600;"><i class="fas fa-check-circle"></i> Success rate</div>
            </div>
            <div class="stat-card-premium" style="padding: 1.5rem; border-left: 4px solid #ef4444;">
                <div style="color: var(--text-secondary); font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">Cancelled Bookings</div>
                <div style="font-size: 1.8rem; font-weight: 800; color: var(--text-primary); margin: 0.5rem 0;"><?php echo number_format($overall_stats['cancelled_bookings']); ?></div>
                <div style="font-size: 0.7rem; color: #ef4444; font-weight: 600;"><i class="fas fa-times-circle"></i> Loss potential</div>
            </div>
        </div>

        <!-- Charts Row -->
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-bottom: 2rem;">
            <div class="premium-table-container" style="padding: 2rem;">
                <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; font-weight: 800;">Monthly Revenue (Current Year)</h3>
                <div style="height: 300px;">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
            <div class="premium-table-container" style="padding: 2rem;">
                <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; font-weight: 800;">Booking Status</h3>
                <div style="height: 300px; display: flex; align-items: center; justify-content: center;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Tables Row -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <!-- Top Flights -->
            <div class="premium-table-container" style="padding: 2rem;">
                <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; font-weight: 800;">Top 5 Flights by Revenue</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid #f1f5f9;">
                            <th style="padding: 1rem 0.5rem; font-size: 0.75rem; color: var(--text-secondary); text-transform: uppercase;">Flight</th>
                            <th style="padding: 1rem 0.5rem; font-size: 0.75rem; color: var(--text-secondary); text-transform: uppercase;">Bookings</th>
                            <th style="padding: 1rem 0.5rem; font-size: 0.75rem; color: var(--text-secondary); text-transform: uppercase; text-align: right;">Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($top_flights as $flight): ?>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 1rem 0.5rem;">
                                <div style="font-weight: 700; color: var(--text-primary);"><?php echo htmlspecialchars($flight['flight_number']); ?></div>
                                <div style="font-size: 0.7rem; color: var(--text-secondary);"><?php echo htmlspecialchars($flight['airline']); ?></div>
                            </td>
                            <td style="padding: 1rem 0.5rem; color: var(--text-secondary); font-size: 0.9rem;"><?php echo $flight['total_bookings']; ?></td>
                            <td style="padding: 1rem 0.5rem; text-align: right; font-weight: 700; color: var(--primary-color);">$<?php echo number_format($flight['total_revenue'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Top Customers -->
            <div class="premium-table-container" style="padding: 2rem;">
                <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; font-weight: 800;">Top 5 Most Frequent Passengers</h3>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid #f1f5f9;">
                            <th style="padding: 1rem 0.5rem; font-size: 0.75rem; color: var(--text-secondary); text-transform: uppercase;">Passenger</th>
                            <th style="padding: 1rem 0.5rem; font-size: 0.75rem; color: var(--text-secondary); text-transform: uppercase;">Bookings</th>
                            <th style="padding: 1rem 0.5rem; font-size: 0.75rem; color: var(--text-secondary); text-transform: uppercase; text-align: right;">Total Spent</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($top_users as $user): ?>
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td style="padding: 1rem 0.5rem;">
                                <div style="font-weight: 700; color: var(--text-primary);"><?php echo htmlspecialchars($user['name']); ?></div>
                                <div style="font-size: 0.7rem; color: var(--text-secondary);"><?php echo htmlspecialchars($user['email']); ?></div>
                            </td>
                            <td style="padding: 1rem 0.5rem; color: var(--text-secondary); font-size: 0.9rem;"><?php echo $user['booking_count']; ?></td>
                            <td style="padding: 1rem 0.5rem; text-align: right; font-weight: 700; color: #10b981;">$<?php echo number_format($user['total_spent'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Chart
    const revCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revCtx, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'Revenue ($)',
                data: <?php echo json_encode($revenues); ?>,
                backgroundColor: 'rgba(99, 102, 241, 0.8)',
                borderRadius: 8,
                hoverBackgroundColor: 'rgba(99, 102, 241, 1)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)', drawBorder: false },
                    ticks: { callback: value => '$' + value }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    // Status Pie Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Confirmed', 'Cancelled'],
            datasets: [{
                data: [<?php echo $overall_stats['confirmed_bookings']; ?>, <?php echo $overall_stats['cancelled_bookings']; ?>],
                backgroundColor: ['#10b981', '#ef4444'],
                borderWidth: 0,
                cutout: '70%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
});
</script>

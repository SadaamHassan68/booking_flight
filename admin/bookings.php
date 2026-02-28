<?php
require_once '../config/db.php';
require_once '../includes/header.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Handle Status Updates
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $booking_id = $_POST['booking_id'];
    $new_status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE booking_id = ?");
    $stmt->execute([$new_status, $booking_id]);
    header("Location: bookings.php?msg=Status updated successfully");
    exit;
}

// Fetch Bookings with massive join
$query = "
    SELECT b.booking_id, b.booking_reference, b.passenger_name, b.booking_date, b.status, b.total_price,
           u.name as booked_by,
           f.flight_number, f.airline,
           s.departure_time,
           d.airport_code as dep_code, a.airport_code as arr_code
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN flight_schedule s ON b.schedule_id = s.schedule_id
    JOIN flights f ON s.flight_id = f.flight_id
    JOIN airports d ON f.departure_airport_id = d.airport_id
    JOIN airports a ON f.arrival_airport_id = a.airport_id
    ORDER BY b.booking_date DESC
";
$bookings = $pdo->query($query)->fetchAll();

// Stats for Header
$total_revenue = 0;
$confirmed_bookings = 0;
foreach($bookings as $b) {
    if(strtolower($b['status']) == 'confirmed') {
        $total_revenue += $b['total_price'];
        $confirmed_bookings++;
    }
}
?>

<div class="admin-container">
    <?php include 'includes/admin_sidebar.php'; ?>
    
    <div class="admin-content animate-up">
        <!-- Premium Page Header -->
        <div class="page-header">
            <div class="page-title">
                <h1>Reservation Ledger</h1>
                <p>Strategic oversight of passenger reservations and revenue streams.</p>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button class="stat-card-premium" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1.5rem; cursor: pointer; border: 1px solid var(--border-color); background: white; color: var(--text-secondary); font-weight: 800; font-size: 0.75rem; text-transform: uppercase;">
                    <i class="fas fa-file-export"></i> Export Data
                </button>
            </div>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div style="background: rgba(16, 185, 129, 0.1); color: #059669; padding: 1rem 1.5rem; border-radius: 12px; margin-bottom: 2rem; font-weight: 700; display: flex; align-items: center; gap: 0.75rem; border: 1px solid rgba(16, 185, 129, 0.2);" class="animate-fade">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($_GET['msg']); ?>
            </div>
        <?php endif; ?>

        <!-- Quick Stats Area -->
        <div class="dashboard-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
            <div class="stat-card-premium">
                <div class="icon-box" style="background: rgba(59, 130, 246, 0.1); color: var(--primary-color);">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <p>Total Ledger Entries</p>
                <h3><?php echo number_format(count($bookings)); ?></h3>
                <div style="font-size: 0.75rem; color: var(--text-secondary); font-weight: 700;">Complete history</div>
            </div>
            
            <div class="stat-card-premium" style="background: linear-gradient(135deg, var(--secondary-color) 0%, #1e293b 100%); color: white; border: none;">
                <div class="icon-box" style="background: rgba(255, 255, 255, 0.1); color: #fbbf24;">
                    <i class="fas fa-coins"></i>
                </div>
                <p style="color: rgba(255,255,255,0.7);">Settled Revenue</p>
                <h3 style="color: white;">$<?php echo number_format($total_revenue, 0); ?></h3>
                <div style="font-size: 0.75rem; color: #fbbf24; font-weight: 700;">Verified Transactions</div>
            </div>

            <div class="stat-card-premium">
                <div class="icon-box" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                    <i class="fas fa-check-double"></i>
                </div>
                <p>Confirmed Status</p>
                <h3><?php echo $confirmed_bookings; ?></h3>
                <div style="font-size: 0.75rem; color: #10b981; font-weight: 700;">Active Reservations</div>
            </div>
        </div>

        <!-- Bookings Ledger -->
        <div class="premium-table-container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding: 0 0.5rem;">
                <h4 style="font-weight: 800; letter-spacing: -0.5px;">Transaction Manifest</h4>
                <div style="font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px;">
                    GLOBAL LOGS <i class="fas fa-shield-alt" style="margin-left: 0.5rem; color: var(--success-color);"></i>
                </div>
            </div>
            
            <div style="overflow-x: auto;">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th style="width: 15%;">Ref ID</th>
                            <th>Passenger & Source</th>
                            <th>Aviation Unit</th>
                            <th>Operations Log</th>
                            <th>Settlement</th>
                            <th style="text-align: right;">State</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td>
                                <div style="font-family: monospace; font-weight: 900; color: var(--primary-color); letter-spacing: 1px; font-size: 0.9rem; background: #f0f7ff; padding: 0.4rem 0.6rem; border-radius: 6px; display: inline-block;">
                                    <?php echo htmlspecialchars($b['booking_reference']); ?>
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <div style="width: 36px; height: 36px; background: #f1f5f9; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; color: var(--secondary-color); font-size: 0.8rem;">
                                        <?php echo strtoupper(substr($b['passenger_name'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; color: var(--secondary-color); font-size: 0.9rem;"><?php echo htmlspecialchars($b['passenger_name']); ?></div>
                                        <div style="font-size: 0.7rem; color: #94a3b8; font-weight: 600;">SOURCE: <?php echo htmlspecialchars($b['booked_by']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: var(--text-primary); font-size: 0.85rem;"><?php echo $b['flight_number']; ?></div>
                                <div style="font-size: 0.7rem; font-weight: 800; color: #94a3b8; text-transform: uppercase;"><?php echo $b['airline']; ?></div>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: var(--text-primary); font-size: 0.85rem; display: flex; align-items: center; gap: 0.4rem;">
                                    <span><?php echo $b['dep_code']; ?></span>
                                    <i class="fas fa-long-arrow-alt-right" style="color: #cbd5e1; font-size: 0.7rem;"></i>
                                    <span><?php echo $b['arr_code']; ?></span>
                                </div>
                                <div style="font-size: 0.7rem; color: #94a3b8; font-weight: 600;">DEP: <?php echo date('H:i', strtotime($b['departure_time'])); ?> - <?php echo date('M d', strtotime($b['departure_time'])); ?></div>
                            </td>
                            <td>
                                <div style="font-weight: 800; color: var(--secondary-color); font-size: 0.95rem;">
                                    $<?php echo number_format($b['total_price'], 2); ?>
                                </div>
                            </td>
                            <td style="text-align: right;">
                                <?php 
                                    $s = strtolower($b['status']);
                                    $cls = "status-" . $s;
                                ?>
                                <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 0.5rem;">
                                    <span class="status-pill <?php echo $cls; ?>"><?php echo ucfirst($b['status']); ?></span>
                                    
                                    <div style="display: flex; gap: 0.25rem;">
                                        <?php if ($s !== 'confirmed'): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="booking_id" value="<?php echo $b['booking_id']; ?>">
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" name="update_status" title="Confirm Booking" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2); width: 28px; height: 28px; border-radius: 6px; cursor: pointer; transition: all 0.2s;">
                                                <i class="fas fa-check" style="font-size: 0.75rem;"></i>
                                            </button>
                                        </form>
                                        <?php endif; ?>

                                        <?php if ($s !== 'cancelled'): ?>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                            <input type="hidden" name="booking_id" value="<?php echo $b['booking_id']; ?>">
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" name="update_status" title="Cancel Booking" style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); width: 28px; height: 28px; border-radius: 6px; cursor: pointer; transition: all 0.2s;">
                                                <i class="fas fa-times" style="font-size: 0.75rem;"></i>
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

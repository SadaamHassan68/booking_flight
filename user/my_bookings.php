<?php
require_once '../config/db.php';
require_once '../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Cancel Booking Logic
if (isset($_POST['cancel_booking'])) {
    $booking_id = $_POST['booking_id'];
    // Verify ownership
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE booking_id = ? AND user_id = ?");
    $stmt->execute([$booking_id, $_SESSION['user_id']]);
    if ($stmt->fetch()) {
        // Cancel
        $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE booking_id = ?")->execute([$booking_id]);
        echo "<script>alert('Booking cancelled successfully.');</script>";
    }
}

// Fetch User Bookings
$query = "
    SELECT b.*, f.flight_number, f.airline, 
           d.city as dep_city, a.city as arr_city,
           s.departure_time, s.status as flight_status
    FROM bookings b
    JOIN flight_schedule s ON b.schedule_id = s.schedule_id
    JOIN flights f ON s.flight_id = f.flight_id
    JOIN airports d ON f.departure_airport_id = d.airport_id
    JOIN airports a ON f.arrival_airport_id = a.airport_id
    WHERE b.user_id = ?
    ORDER BY b.booking_date DESC
";
$stmt = $pdo->prepare($query);
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();
?>

<div class="container" style="margin-top: 3rem; margin-bottom: 5rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
        <div>
            <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">My Bookings</h1>
            <p style="color: var(--text-secondary);">Manage your travel plans and view your tickets.</p>
        </div>
        <a href="../index.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> New Booking
        </a>
    </div>
    
    <div style="display: grid; gap: 2rem;"> 
        <?php foreach ($bookings as $b): ?>
        <div class="card glass-card booking-card" style="border-left: 6px solid <?php echo $b['status'] == 'confirmed' ? 'var(--success-color)' : 'var(--error-color)'; ?>; padding: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 2rem;">
                
                <!-- Flight Info -->
                <div style="flex: 1; min-width: 300px;">
                    <div style="display: flex; align-items: center; gap: 1.5rem; margin-bottom: 1.5rem;">
                        <span style="font-size: 1.5rem; font-weight: 700;"><?php echo $b['dep_city']; ?></span>
                        <div style="display: flex; flex-direction: column; align-items: center; color: var(--text-secondary);">
                            <i class="fas fa-plane" style="font-size: 0.9rem;"></i>
                            <div style="width: 80px; height: 1px; background: var(--border-color); margin: 0.5rem 0;"></div>
                        </div>
                        <span style="font-size: 1.5rem; font-weight: 700;"><?php echo $b['arr_city']; ?></span>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 1.5rem;">
                        <div>
                            <span style="font-size: 0.75rem; font-weight: 700; color: var(--text-secondary); text-transform: uppercase;">Date & Time</span>
                            <div style="font-weight: 600; margin-top: 0.25rem;">
                                <?php echo date('D, M d, Y', strtotime($b['departure_time'])); ?><br>
                                <span style="color: var(--primary-color);"><?php echo date('H:i', strtotime($b['departure_time'])); ?></span>
                            </div>
                        </div>
                        <div>
                            <span style="font-size: 0.75rem; font-weight: 700; color: var(--text-secondary); text-transform: uppercase;">Airline</span>
                            <div style="font-weight: 600; margin-top: 0.25rem;">
                                <?php echo $b['airline']; ?>
                                <div style="font-weight: 400; font-size: 0.85rem; color: var(--text-secondary);"><?php echo $b['flight_number']; ?></div>
                            </div>
                        </div>
                        <div>
                            <span style="font-size: 0.75rem; font-weight: 700; color: var(--text-secondary); text-transform: uppercase;">Booking Ref</span>
                            <div style="font-weight: 700; margin-top: 0.25rem; font-family: monospace; letter-spacing: 1px;">
                                <?php echo $b['booking_reference']; ?>
                            </div>
                        </div>
                        <div>
                            <span style="font-size: 0.75rem; font-weight: 700; color: var(--text-secondary); text-transform: uppercase;">Flight Status</span>
                            <div style="margin-top: 0.25rem;">
                                <?php 
                                    $status_class = 'badge-scheduled';
                                    if($b['flight_status'] == 'Delayed') $status_class = 'badge-warning';
                                    if($b['flight_status'] == 'Cancelled') $status_class = 'badge-error';
                                    if($b['flight_status'] == 'Landed') $status_class = 'badge-success';
                                ?>
                                <span class="badge <?php echo $status_class; ?>" style="font-weight: 700;">
                                    <?php echo strtoupper($b['flight_status'] ?? 'Scheduled'); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div style="display: flex; flex-direction: column; gap: 0.75rem; min-width: 180px; align-items: flex-end;">
                    <div style="margin-bottom: 0.5rem;">
                        <span class="badge badge-<?php echo strtolower($b['status']); ?>" style="padding: 0.5rem 1rem; border-radius: 10px; font-weight: 700; font-size: 0.9rem;">
                            <?php echo strtoupper($b['status']); ?>
                        </span>
                    </div>
                    
                    <?php if ($b['status'] == 'confirmed'): ?>
                        <a href="ticket.php?booking_id=<?php echo $b['booking_id']; ?>" class="btn btn-primary" style="width: 100%; text-align: center; background: var(--secondary-color); border-color: var(--secondary-color); display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                            <i class="fas fa-file-pdf"></i> Download Ticket
                        </a>
                        <?php if (strtotime($b['departure_time']) > time() + 86400): // Only show cancel if > 24h before ?>
                        <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?');" style="width: 100%;">
                            <input type="hidden" name="booking_id" value="<?php echo $b['booking_id']; ?>">
                            <button type="submit" name="cancel_booking" class="btn btn-outline" style="width: 100%; border-color: var(--error-color); color: var(--error-color); background: transparent;">
                                Cancel Booking
                            </button>
                        </form>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

            </div>
        </div>
        <?php endforeach; ?>
        
        <?php if (count($bookings) == 0): ?>
            <div class="card glass-card" style="text-align: center; padding: 5rem 2rem;">
                <div style="font-size: 4rem; color: var(--border-color); margin-bottom: 2rem;">
                    <i class="fas fa-plane-slash"></i>
                </div>
                <h2>No Bookings Found</h2>
                <p style="color: var(--text-secondary); margin-bottom: 2rem;">You haven't booked any flights yet. Ready to explore?</p>
                <a href="../index.php" class="btn btn-primary btn-lg">Find a Flight</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

<?php
require_once '../config/db.php';
require_once '../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    // Redirect to login with return url
    header("Location: ../auth/login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

$schedule_id = $_GET['schedule_id'] ?? 0;
$error = '';
$success = '';

// Fetch Schedule Info
$stmt = $pdo->prepare("
    SELECT s.*, f.flight_number, f.airline, f.price,
           d.city as dep_city, a.city as arr_city,
           d.airport_code as dep_code, a.airport_code as arr_code
    FROM flight_schedule s
    JOIN flights f ON s.flight_id = f.flight_id
    JOIN airports d ON f.departure_airport_id = d.airport_id
    JOIN airports a ON f.arrival_airport_id = a.airport_id
    WHERE s.schedule_id = ?
");
$stmt->execute([$schedule_id]);
$flight = $stmt->fetch();

if (!$flight) {
    echo "<div class='container'><div class='alert alert-error'>Flight not found.</div></div>";
    require_once '../includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $passenger_name = trim($_POST['passenger_name']);
    $seat_count = (int)$_POST['seats'];
    
    if (empty($passenger_name) || $seat_count < 1) {
        $error = "Detailed required.";
    } elseif ($seat_count > $flight['seat_capacity']) {
        $error = "Not enough seats available.";
    } else {
        $total_price = $flight['price'] * $seat_count;
        $booking_ref = strtoupper(substr(md5(uniqid()), 0, 8)); // Random Ref

        try {
            $pdo->beginTransaction();

            // Insert Booking
            $stmt = $pdo->prepare("INSERT INTO bookings (user_id, schedule_id, passenger_name, seat_count, total_price, booking_reference, status) VALUES (?, ?, ?, ?, ?, ?, 'confirmed')");
            $stmt->execute([$_SESSION['user_id'], $schedule_id, $passenger_name, $seat_count, $total_price, $booking_ref]);
            $booking_id = $pdo->lastInsertId();

            // Update Capacity
            $stmt = $pdo->prepare("UPDATE flight_schedule SET seat_capacity = seat_capacity - ? WHERE schedule_id = ?");
            $stmt->execute([$seat_count, $schedule_id]);

            // Add Payment Record (Simulated)
            $stmt = $pdo->prepare("INSERT INTO payments (booking_id, amount, payment_method, transaction_ref, status) VALUES (?, ?, 'Card', ?, 'paid')");
            $stmt->execute([$booking_id, $total_price, 'TXN'.rand(10000,99999)]);

            $pdo->commit();
            $success = "Booking Confirmed! Reference: " . $booking_ref;
            
            // Redirect to My Bookings after 2 seconds
            header("refresh:2;url=my_bookings.php");
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Booking failed: " . $e->getMessage();
        }
    }
}
?>

<div class="container" style="margin-top: 3rem; margin-bottom: 5rem; max-width: 1000px;">
    <div style="text-align: center; margin-bottom: 3rem;">
        <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Complete Your Booking</h1>
        <p style="color: var(--text-secondary);">Fill in your details to secure your flight.</p>
    </div>
    
    <div class="dashboard-grid" style="grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 3rem; align-items: start;">
        
        <!-- Flight Details Card -->
        <div class="card glass-card" style="padding: 2.5rem; border-top: 6px solid var(--primary-color);">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem;">
                <h3 style="margin: 0;">Flight Summary</h3>
                <span class="badge badge-scheduled" style="padding: 0.4rem 0.8rem; border-radius: 8px; font-weight: 700;"><?php echo $flight['flight_number']; ?></span>
            </div>
            
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem;">
                <div style="text-align: left;">
                    <div style="font-size: 1.8rem; font-weight: 800; color: var(--secondary-color);"><?php echo $flight['dep_code']; ?></div>
                    <div style="font-size: 0.9rem; color: var(--text-secondary);"><?php echo $flight['dep_city']; ?></div>
                </div>
                <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; position: relative;">
                    <i class="fas fa-plane" style="color: var(--primary-color); font-size: 1.2rem; transform: rotate(90deg);"></i>
                    <div style="width: 100%; height: 1px; background: var(--border-color); position: absolute; top: 50%; z-index: -1;"></div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 1.8rem; font-weight: 800; color: var(--secondary-color);"><?php echo $flight['arr_code']; ?></div>
                    <div style="font-size: 0.9rem; color: var(--text-secondary);"><?php echo $flight['arr_city']; ?></div>
                </div>
            </div>

            <div style="display: grid; gap: 1.5rem; border-top: 1px solid var(--border-color); padding-top: 2rem;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <i class="far fa-calendar-alt" style="color: var(--primary-color); width: 20px;"></i>
                    <div>
                        <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-secondary); text-transform: uppercase;">Departure Date</div>
                        <div style="font-weight: 600;"><?php echo date('l, M d, Y', strtotime($flight['departure_time'])); ?></div>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <i class="far fa-clock" style="color: var(--primary-color); width: 20px;"></i>
                    <div>
                        <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-secondary); text-transform: uppercase;">Flight Time</div>
                        <div style="font-weight: 600;"><?php echo date('H:i', strtotime($flight['departure_time'])); ?> - <?php echo date('H:i', strtotime($flight['arrival_time'])); ?></div>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <i class="fas fa-building" style="color: var(--primary-color); width: 20px;"></i>
                    <div>
                        <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-secondary); text-transform: uppercase;">Airline</div>
                        <div style="font-weight: 600;"><?php echo $flight['airline']; ?></div>
                    </div>
                </div>
            </div>

            <div style="margin-top: 2rem; padding: 1.5rem; background: #f8fafc; border-radius: 12px; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: 700;">Price per seat</span>
                <span style="font-size: 1.4rem; font-weight: 800; color: var(--primary-color);">$<?php echo number_format($flight['price'], 2); ?></span>
            </div>
        </div>

        <!-- Booking Form Card -->
        <div class="card" style="padding: 2.5rem; box-shadow: var(--shadow-xl);">
            <h3 style="margin-bottom: 2rem;">Passenger Details</h3>
            
            <?php if ($error): ?> <div class="alert alert-error" style="margin-bottom: 1.5rem;"><?php echo $error; ?></div> <?php endif; ?>
            <?php if ($success): ?> 
                <div class="alert alert-success" style="margin-bottom: 1.5rem; text-align: center;">
                    <i class="fas fa-check-circle" style="font-size: 2rem; display: block; margin-bottom: 1rem;"></i>
                    <?php echo $success; ?>
                    <p style="font-size: 0.85rem; margin-top: 0.5rem; opacity: 0.8;">Redirecting to your bookings...</p>
                </div> 
            <?php endif; ?>
            
            <form method="POST" id="bookingForm">
                <div class="form-group">
                    <label class="form-label">Full Name (as per Passport)</label>
                    <div style="position: relative;">
                        <i class="far fa-user" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-secondary);"></i>
                        <input type="text" name="passenger_name" class="form-control" style="padding-left: 2.5rem;" placeholder="e.g. John Doe" required value="<?php echo $_SESSION['user_name'] ?? ''; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Number of Seats</label>
                    <div style="position: relative;">
                        <i class="fas fa-chair" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-secondary);"></i>
                        <input type="number" name="seats" class="form-control" style="padding-left: 2.5rem;" value="1" min="1" max="<?php echo $flight['seat_capacity']; ?>" required onchange="updateTotal(this.value)">
                    </div>
                    <small style="color: var(--text-secondary); margin-top: 0.5rem; display: block;">Available seats: <?php echo $flight['seat_capacity']; ?></small>
                </div>
                
                <div style="margin: 2.5rem 0; padding-top: 2rem; border-top: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: flex-end;">
                    <div style="font-weight: 600; color: var(--text-secondary);">Total Payable</div>
                    <div style="text-align: right;">
                        <div style="font-size: 2rem; font-weight: 900; color: var(--secondary-color);">$<span id="totalPrice"><?php echo number_format($flight['price'], 2); ?></span></div>
                        <div style="font-size: 0.8rem; color: var(--text-secondary);">Inclusive of all taxes</div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; height: 60px; font-size: 1.1rem; font-weight: 700; box-shadow: 0 10px 20px rgba(59, 130, 246, 0.2);">
                    Confirm & Pay Securely
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function updateTotal(seats) {
    const price = <?php echo $flight['price']; ?>;
    document.getElementById('totalPrice').innerText = (price * seats).toFixed(2);
}
</script>

<?php require_once '../includes/footer.php'; ?>

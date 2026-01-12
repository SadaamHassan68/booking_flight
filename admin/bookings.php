<?php
require_once '../config/db.php';
require_once '../includes/header.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch Bookings with massive join
$query = "
    SELECT b.booking_id, b.booking_reference, b.passenger_name, b.booking_date, b.status, b.total_price,
           u.username as booked_by,
           f.flight_number, f.airline,
           s.departure_time,
           d.airport_code as dep_code, a.airport_code as arr_code
    FROM bookings b
    JOIN users u ON b.user_id = u.user_id
    JOIN flight_schedule s ON b.schedule_id = s.schedule_id
    JOIN flights f ON s.flight_id = f.flight_id
    JOIN airports d ON f.departure_airport_id = d.airport_id
    JOIN airports a ON f.arrival_airport_id = a.airport_id
    ORDER BY b.booking_date DESC
";
$bookings = $pdo->query($query)->fetchAll();
?>

<div class="admin-container">
    <?php include 'includes/admin_sidebar.php'; ?>
    
    <div class="admin-content">
        <h1>All Bookings</h1>

        <div class="card">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Ref</th>
                            <th>Passenger</th>
                            <th>Flight Info</th>
                            <th>Date & Time</th>
                            <th>Booked By</th>
                            <th>Cost</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td style="font-family: monospace; font-weight: bold;"><?php echo htmlspecialchars($b['booking_reference']); ?></td>
                            <td><?php echo htmlspecialchars($b['passenger_name']); ?></td>
                            <td>
                                <?php echo $b['flight_number']; ?> <br>
                                <span style="font-size: 0.85rem; color: var(--text-secondary);">
                                    <?php echo $b['dep_code'] . ' -> ' . $b['arr_code']; ?>
                                </span>
                            </td>
                            <td>
                                <?php echo date('M d, Y', strtotime($b['departure_time'])); ?><br>
                                <span style="font-size: 0.85rem;"><?php echo date('H:i', strtotime($b['departure_time'])); ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($b['booked_by']); ?></td>
                            <td>$<?php echo number_format($b['total_price'], 2); ?></td>
                            <td>
                                <span class="badge badge-<?php echo strtolower($b['status']); ?>">
                                    <?php echo ucfirst($b['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (count($bookings) == 0): ?>
                            <tr><td colspan="7" style="text-align: center;">No bookings yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

<?php
require_once '../config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$booking_id = $_GET['booking_id'] ?? 0;

// Fetch full booking details
$stmt = $pdo->prepare("
    SELECT b.*, u.username, u.email,
           f.flight_number, f.airline, 
           s.departure_time, s.arrival_time, s.status as flight_status,
           d.city as dep_city, d.airport_name as dep_name, d.airport_code as dep_code,
           a.city as arr_city, a.airport_name as arr_name, a.airport_code as arr_code
    FROM bookings b
    JOIN users u ON b.user_id = u.user_id
    JOIN flight_schedule s ON b.schedule_id = s.schedule_id
    JOIN flights f ON s.flight_id = f.flight_id
    JOIN airports d ON f.departure_airport_id = d.airport_id
    JOIN airports a ON f.arrival_airport_id = a.airport_id
    WHERE b.booking_id = ? AND b.user_id = ?
");
$stmt->execute([$booking_id, $_SESSION['user_id']]);
$ticket = $stmt->fetch();

if (!$ticket) {
    die("Ticket not found or access denied.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-Ticket - <?php echo $ticket['booking_reference']; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #e2e8f0; padding: 2rem; }
        .ticket {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .ticket-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .ticket-body {
            padding: 2rem;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }
        .flight-route {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
        }
        .airport { text-align: center; }
        .airport-code { font-size: 2.5rem; font-weight: 800; color: var(--secondary-color); }
        .airport-city { color: var(--text-secondary); }
        .flight-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .label { font-size: 0.85rem; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.05em; }
        .value { font-size: 1.1rem; font-weight: 600; color: var(--secondary-color); }
        .ticket-footer {
            background: #f8fafc;
            padding: 1.5rem 2rem;
            text-align: center;
            border-top: 1px dashed var(--border-color);
        }
        .barcode {
            font-family: 'Courier New', Courier, monospace;
            letter-spacing: 4px;
            font-size: 1.2rem;
            margin-top: 0.5rem;
        }
        @media print {
            body { background: white; padding: 0; }
            .ticket { box-shadow: none; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="max-width: 800px; margin: 0 auto 1rem; text-align: right;">
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Print Ticket</button>
        <a href="my_bookings.php" class="btn btn-outline" style="margin-left: 0.5rem;">Back</a>
    </div>

    <div class="ticket">
        <div class="ticket-header">
            <div>
                <h2 style="color: white; margin: 0;">Daalo Airlines</h2>
                <span style="opacity: 0.8;">Boarding Pass / E-Ticket</span>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 1.5rem; font-weight: bold;"><?php echo $ticket['airline']; ?></div>
                <div><?php echo $ticket['flight_number']; ?></div>
            </div>
        </div>
        
        <div class="ticket-body">
            <div style="border-right: 1px dashed var(--border-color); padding-right: 2rem;">
                <div class="flight-route">
                    <div class="airport">
                        <div class="airport-code"><?php echo $ticket['dep_code']; ?></div>
                        <div class="airport-city"><?php echo $ticket['dep_city']; ?></div>
                    </div>
                    <div style="flex: 1; text-align: center; padding: 0 1rem;">
                        <i class="fas fa-plane" style="color: var(--primary-color); font-size: 1.5rem;"></i>
                        <div style="border-bottom: 2px dotted var(--border-color); margin: -10px 0 0;"></div>
                        <div style="margin-top: 5px; font-size: 0.8rem; color: var(--text-secondary);"><?php echo strtoupper($ticket['flight_status']); ?></div>
                    </div>
                    <div class="airport">
                        <div class="airport-code"><?php echo $ticket['arr_code']; ?></div>
                        <div class="airport-city"><?php echo $ticket['arr_city']; ?></div>
                    </div>
                </div>

                <div class="flight-info">
                    <div>
                        <div class="label">Passenger</div>
                        <div class="value"><?php echo htmlspecialchars($ticket['passenger_name']); ?></div>
                    </div>
                    <div>
                        <div class="label">Date</div>
                        <div class="value"><?php echo date('M d, Y', strtotime($ticket['departure_time'])); ?></div>
                    </div>
                    <div>
                        <div class="label">Departure</div>
                        <div class="value"><?php echo date('H:i', strtotime($ticket['departure_time'])); ?></div>
                    </div>
                    <div>
                        <div class="label">Arrival</div>
                        <div class="value"><?php echo date('H:i', strtotime($ticket['arrival_time'])); ?></div>
                    </div>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; justify-content: center;">
                <div style="margin-bottom: 1.5rem;">
                    <div class="label">Seat(s)</div>
                    <div class="value" style="font-size: 2rem;"><?php echo $ticket['seat_count']; ?></div>
                </div>
                <div style="margin-bottom: 1.5rem;">
                    <div class="label">Class</div>
                    <div class="value">Economy</div>
                </div>
                <div>
                    <div class="label">Booking Ref</div>
                    <div class="value" style="color: var(--primary-color);"><?php echo $ticket['booking_reference']; ?></div>
                </div>
            </div>
        </div>

        <div class="ticket-footer">
            <div class="label">Electronic Ticket Number</div>
            <div class="barcode">*<?php echo $ticket['booking_reference']; ?>-<?php echo $booking_id; ?>*</div>
            <p style="margin-top: 1rem; font-size: 0.8rem; color: var(--text-secondary);">
                Please present this document at the check-in counter. Gate closes 30 minutes before departure.
            </p>
        </div>
    </div>

</body>
</html>

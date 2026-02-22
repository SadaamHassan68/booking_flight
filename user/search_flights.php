<?php
require_once '../config/db.php';
require_once '../includes/header.php';

// Support both 'date' and 'departure_date' parameter names for backward compatibility
$from_id = $_GET['from'] ?? '';
$to_id = $_GET['to'] ?? '';
$date = $_GET['departure_date'] ?? $_GET['date'] ?? '';

$schedules = [];
$has_search_params = !empty($from_id) && !empty($to_id) && !empty($date);

if ($has_search_params) {
    $sql = "
        SELECT s.*, f.flight_number, f.airline, f.price,
               d.city as dep_city, A.city as arr_city,
               d.airport_code as dep_code, a.airport_code as arr_code
        FROM flight_schedule s
        JOIN flights f ON s.flight_id = f.flight_id
        JOIN airports d ON f.departure_airport_id = d.airport_id
        JOIN airports a ON f.arrival_airport_id = a.airport_id
        WHERE f.departure_airport_id = ? 
          AND f.arrival_airport_id = ?
          AND DATE(s.departure_time) = ?
          AND s.seat_capacity > 0
          AND (s.status = 'Scheduled' OR s.status IS NULL)
        ORDER BY s.departure_time ASC
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$from_id, $to_id, $date]);
    $schedules = $stmt->fetchAll();
}
?>

<div class="container" style="margin-top: 3rem; margin-bottom: 5rem;">
    <div style="margin-bottom: 3rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Available Flights</h1>
            <?php if ($has_search_params && !empty($date)): ?>
            <p style="color: var(--text-secondary);">
                <i class="fas fa-map-marker-alt" style="color: var(--primary-color);"></i> Results for your search on <strong><?php echo date('M d, Y', strtotime($date)); ?></strong>
            </p>
            <?php else: ?>
            <p style="color: var(--text-secondary);">
                <i class="fas fa-search" style="color: var(--primary-color);"></i> Please use the search form to find flights
            </p>
            <?php endif; ?>
        </div>
        <a href="../index.php" class="btn btn-outline" style="border-radius: 30px; padding: 0.75rem 1.5rem;">
            <i class="fas fa-search" style="margin-right: 0.5rem;"></i> Modify Search
        </a>
    </div>

    <?php if (!$has_search_params): ?>
        <div class="card glass-card" style="text-align: center; padding: 5rem 2rem;">
            <div style="font-size: 4rem; color: var(--primary-color); opacity: 0.2; margin-bottom: 2rem;">
                <i class="fas fa-search"></i>
            </div>
            <h2>Start Your Search</h2>
            <p style="color: var(--text-secondary); margin-bottom: 2rem;">Use the search form on the homepage to find available flights for your desired route and date.</p>
            <a href="../index.php" class="btn btn-primary btn-lg">Go to Search</a>
        </div>
    <?php elseif (empty($schedules)): ?>
        <div class="card glass-card" style="text-align: center; padding: 5rem 2rem;">
            <div style="font-size: 4rem; color: var(--error-color); opacity: 0.2; margin-bottom: 2rem;">
                <i class="fas fa-plane-slash"></i>
            </div>
            <h2>No Flights Found</h2>
            <p style="color: var(--text-secondary); margin-bottom: 2rem;">Unfortunately, we couldn't find any flights for the selected route and date.</p>
            <a href="../index.php" class="btn btn-primary btn-lg">Try Another Date</a>
        </div>
    <?php else: ?>
        <div style="display: grid; gap: 1.5rem;"> 
            <?php foreach ($schedules as $s): ?>
                <div class="card glass-card booking-card" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 2rem; padding: 1.5rem 2.5rem;">
                    
                    <!-- Airline Info -->
                    <div style="display: flex; align-items: center; gap: 1.5rem; min-width: 200px;">
                        <div style="width: 60px; height: 60px; background: #f1f5f9; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: var(--secondary-color);">
                            <i class="fas fa-plane"></i>
                        </div>
                        <div>
                            <h3 style="margin: 0; font-size: 1.1rem;"><?php echo $s['airline']; ?></h3>
                            <span style="font-size: 0.85rem; color: var(--text-secondary);"><?php echo $s['flight_number']; ?></span>
                        </div>
                    </div>

                    <!-- Route Info -->
                    <div style="flex: 1; display: flex; align-items: center; justify-content: center; gap: 3rem; min-width: 300px;">
                        <div style="text-align: right;">
                            <div style="font-size: 1.5rem; font-weight: 800; color: var(--secondary-color);"><?php echo date('H:i', strtotime($s['departure_time'])); ?></div>
                            <div style="font-size: 1rem; font-weight: 600;"><?php echo $s['dep_code']; ?></div>
                            <div style="font-size: 0.8rem; color: var(--text-secondary);"><?php echo $s['dep_city']; ?></div>
                        </div>
                        
                        <div style="flex: 0 1 150px; text-align: center; color: var(--text-secondary); position: relative;">
                            <div style="font-size: 0.75rem; margin-bottom: 0.5rem;">DIRECT</div>
                            <div style="width: 100%; height: 1px; background: var(--border-color); position: relative;">
                                <i class="fas fa-plane" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 0 0.5rem; font-size: 0.8rem;"></i>
                            </div>
                        </div>

                        <div style="text-align: left;">
                            <div style="font-size: 1.5rem; font-weight: 800; color: var(--secondary-color);"><?php echo date('H:i', strtotime($s['arrival_time'])); ?></div>
                            <div style="font-size: 1rem; font-weight: 600;"><?php echo $s['arr_code']; ?></div>
                            <div style="font-size: 0.8rem; color: var(--text-secondary);"><?php echo $s['arr_city']; ?></div>
                        </div>
                    </div>
                    
                    <!-- Pricing & Action -->
                    <div style="text-align: right; border-left: 1px solid var(--border-color); padding-left: 2.5rem; min-width: 180px;">
                        <div style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: -0.25rem;">Best Price</div>
                        <div style="font-size: 2.2rem; font-weight: 900; color: var(--primary-color);">$<?php echo number_format($s['price'], 2); ?></div>
                        <div style="font-size: 0.75rem; color: var(--text-secondary); margin-bottom: 1.5rem;">Per Passenger</div>
                        
                        <form action="book_flight.php" method="GET">
                            <input type="hidden" name="schedule_id" value="<?php echo $s['schedule_id']; ?>">
                            <button type="submit" class="btn btn-primary" style="width: 100%; font-weight: 700;">Select & Continue</button>
                        </form>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>

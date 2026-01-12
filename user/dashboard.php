<?php
require_once '../config/db.php';
require_once '../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Fetch some stats and data for the user
try {
    // 1. Total bookings count
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $total_bookings = $stmt->fetchColumn();

    // 2. Total miles (calculated based on count for now)
    $stmt = $pdo->prepare("SELECT SUM(seat_count) FROM bookings WHERE user_id = ? AND status='confirmed'");
    $stmt->execute([$user_id]);
    $total_seats = (int)$stmt->fetchColumn();

    // 3. Latest booking with schedule and airport details
    $stmt = $pdo->prepare("SELECT b.*, f.flight_number, fs.departure_time, fs.arrival_time, 
                           a_from.city as from_city, a_from.airport_code as from_code,
                           a_to.city as to_city, a_to.airport_code as to_code
                           FROM bookings b 
                           JOIN flight_schedule fs ON b.schedule_id = fs.schedule_id
                           JOIN flights f ON fs.flight_id = f.flight_id 
                           JOIN airports a_from ON f.departure_airport_id = a_from.airport_id 
                           JOIN airports a_to ON f.arrival_airport_id = a_to.airport_id 
                           WHERE b.user_id = ? 
                           ORDER BY b.booking_date DESC LIMIT 1");
    $stmt->execute([$user_id]);
    $latest_booking = $stmt->fetch();

    // 4. Fetch upcoming flights for the "Special Offers" or "Next Trip" section
    $stmt = $pdo->prepare("SELECT fs.*, f.flight_number, f.price, a_from.city as from_city, a_to.city as to_city 
                           FROM flight_schedule fs 
                           JOIN flights f ON fs.flight_id = f.flight_id 
                           JOIN airports a_from ON f.departure_airport_id = a_from.airport_id 
                           JOIN airports a_to ON f.arrival_airport_id = a_to.airport_id 
                           WHERE fs.departure_time > NOW() 
                           ORDER BY fs.departure_time ASC LIMIT 3");
    $stmt->execute();
    $upcoming_deals = $stmt->fetchAll();

} catch (PDOException $e) {
    // Debug: echo $e->getMessage(); 
    $total_bookings = 0;
    $total_seats = 0;
    $latest_booking = null;
    $upcoming_deals = [];
}
?>

<div class="user-container">
    <!-- Main Content -->
    <main class="user-content">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
            <div>
                <h1 style="font-size: 2.2rem; margin-bottom: 0.5rem;">Welcome, <?php echo explode(' ', htmlspecialchars($user_name))[0]; ?>! 👋</h1>
                <p style="color: var(--text-secondary);">Manage your journeys and explore new horizons.</p>
            </div>
            <div style="display: flex; gap: 1rem;">
                <div style="text-align: right;" class="hide-mobile">
                    <div style="font-weight: 700; color: var(--secondary-color);"><?php echo date('l, d M'); ?></div>
                    <div style="font-size: 0.85rem; color: var(--text-secondary);">Your journey continues</div>
                </div>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="dashboard-grid" style="grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
            <div class="glass-card stat-card" style="border-left: 5px solid var(--primary-color);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                    <span class="stat-label">Total Bookings</span>
                    <div style="width: 40px; height: 40px; background: rgba(37, 99, 235, 0.1); color: var(--primary-color); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo $total_bookings; ?></div>
                <div style="font-size: 0.85rem; color: var(--success-color); margin-top: 0.5rem;">
                    <i class="fas fa-check-circle"></i> Active traveller
                </div>
            </div>

            <div class="glass-card stat-card" style="border-left: 5px solid var(--accent-color);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                    <span class="stat-label">Miles Earned</span>
                    <div style="width: 40px; height: 40px; background: rgba(251, 191, 36, 0.1); color: var(--accent-color); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-route"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo $total_seats * 1250; ?></div>
                <div style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 0.5rem;">
                    Total reward points
                </div>
            </div>

            <div class="glass-card stat-card" style="border-left: 5px solid var(--success-color); background: linear-gradient(135deg, white, #f0fdf4);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                    <span class="stat-label">Membership Rank</span>
                    <div style="width: 40px; height: 40px; background: rgba(16, 185, 129, 0.1); color: var(--success-color); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-crown"></i>
                    </div>
                </div>
                <div class="stat-value" style="font-size: 1.8rem; color: var(--success-color);">
                    <?php 
                    if($total_bookings >= 10) echo "Gold Elite";
                    elseif($total_bookings >= 5) echo "Silver Elite";
                    else echo "Blue Member";
                    ?>
                </div>
                <div style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 0.5rem;">
                    Next rank at <?php echo ($total_bookings < 5) ? 5 : 10; ?> bookings
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2.5rem;">
            <!-- Latest Booking -->
            <section>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h2 style="font-size: 1.5rem;">Recent Activity</h2>
                    <a href="my_bookings.php" style="color: var(--primary-color); font-weight: 600; font-size: 0.9rem; text-decoration: none;">View History &rarr;</a>
                </div>

                <?php if ($latest_booking): ?>
                    <div class="glass-card" style="padding: 2rem; position: relative; overflow: hidden;">
                        <div style="position: absolute; right: -20px; top: -20px; font-size: 8rem; color: rgba(37, 99, 235, 0.03); transform: rotate(-15deg);">
                            <i class="fas fa-plane"></i>
                        </div>
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; position: relative; z-index: 1;">
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <div style="padding: 0.5rem 1rem; background: #f1f5f9; border-radius: 8px; font-weight: 700; color: var(--secondary-color);">FLIGHT <?php echo $latest_booking['flight_number']; ?></div>
                                <span class="badge badge-<?php echo strtolower($latest_booking['status']); ?>"><?php echo ucfirst($latest_booking['status']); ?></span>
                            </div>
                            <div style="color: var(--text-secondary); font-size: 0.9rem;">
                                Ref: <?php echo $latest_booking['booking_reference']; ?>
                            </div>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; text-align: center;">
                            <div style="flex: 1;">
                                <div style="font-size: 2.2rem; font-weight: 800; color: var(--secondary-color);"><?php echo $latest_booking['from_code'] ?? strtoupper(substr($latest_booking['from_city'], 0, 3)); ?></div>
                                <div style="color: var(--text-secondary);"><?php echo $latest_booking['from_city']; ?></div>
                            </div>
                            
                            <div style="flex: 1; position: relative; display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
                                <div style="width: 100%; height: 2px; border-top: 2px dashed #cbd5e1; position: absolute; top: 45%; z-index: 0;"></div>
                                <div style="width: 40px; height: 40px; background: white; border-radius: 50%; border: 1px solid var(--border-color); display: flex; align-items: center; justify-content: center; position: relative; z-index: 1; color: var(--primary-color);">
                                    <i class="fas fa-plane"></i>
                                </div>
                            </div>

                            <div style="flex: 1;">
                                <div style="font-size: 2.2rem; font-weight: 800; color: var(--secondary-color);"><?php echo $latest_booking['to_code'] ?? strtoupper(substr($latest_booking['to_city'], 0, 3)); ?></div>
                                <div style="color: var(--text-secondary);"><?php echo $latest_booking['to_city']; ?></div>
                            </div>
                        </div>

                        <div style="margin-top: 3rem; pt-3; border-top: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center; padding-top: 1.5rem;">
                            <div style="display: flex; gap: 3rem;">
                                <div>
                                    <div style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 0.25rem;">DEPARTURE</div>
                                    <div style="font-weight: 700; color: var(--secondary-color);"><?php echo date('H:i, d M', strtotime($latest_booking['departure_time'])); ?></div>
                                </div>
                                <div>
                                    <div style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 0.25rem;">PASSENGER</div>
                                    <div style="font-weight: 700; color: var(--secondary-color); text-transform: capitalize;"><?php echo $latest_booking['passenger_name']; ?></div>
                                </div>
                            </div>
                            <a href="my_bookings.php" class="btn btn-outline" style="padding: 0.6rem 1.25rem; font-size: 0.9rem;">View Ticket</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="glass-card" style="text-align: center; padding: 4rem 2rem; border: 2px dashed var(--border-color); background: transparent;">
                        <div style="width: 80px; height: 80px; background: #f1f5f9; color: #cbd5e1; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 1.5rem;">
                            <i class="fas fa-plane-slash"></i>
                        </div>
                        <h3>Ready for takeoff?</h3>
                        <p style="color: var(--text-secondary); margin-bottom: 2rem;">Explore the world with Daalo Airlines' exclusive routes.</p>
                        <a href="../index.php" class="btn btn-primary">Book Your First Flight</a>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Quick Actions & Recommendations -->
            <aside>
                <h2 style="font-size: 1.5rem; margin-bottom: 1.5rem;">Smart Actions</h2>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <a href="../index.php" class="card" style="padding: 1.25rem; text-decoration: none; display: flex; align-items: center; gap: 1rem; transition: 0.3s;" onmouseover="this.style.transform='translateX(10px)'" onmouseout="this.style.transform='translateX(0)'">
                        <div style="width: 45px; height: 45px; background: rgba(37, 99, 235, 0.1); color: var(--primary-color); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-search-location"></i>
                        </div>
                        <div>
                            <div style="font-weight: 700; color: var(--secondary-color);">Search Routes</div>
                            <div style="font-size: 0.8rem; color: var(--text-secondary);">Direct connections</div>
                        </div>
                    </a>
                    
                    <a href="profile.php" class="card" style="padding: 1.25rem; text-decoration: none; display: flex; align-items: center; gap: 1rem; transition: 0.3s;" onmouseover="this.style.transform='translateX(10px)'" onmouseout="this.style.transform='translateX(0)'">
                        <div style="width: 45px; height: 45px; background: rgba(251, 191, 36, 0.1); color: var(--accent-color); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-fingerprint"></i>
                        </div>
                        <div>
                            <div style="font-weight: 700; color: var(--secondary-color);">Security</div>
                            <div style="font-weight: 700; color: var(--secondary-color);">Security</div>
                            <div style="font-size: 0.8rem; color: var(--text-secondary);">Password & Privacy</div>
                        </div>
                    </a>
                </div>

                <!-- Promotions Card -->
                <?php if (!empty($upcoming_deals)): ?>
                <div class="card" style="margin-top: 2rem; background: linear-gradient(135deg, var(--secondary-color), #334155); color: white; border: none; padding: 2rem; position: relative; overflow: hidden;">
                    <h3 style="color: white; margin-bottom: 1rem;">Hot Deals 🔥</h3>
                    <?php foreach($upcoming_deals as $deal): ?>
                    <div style="margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid rgba(255,255,255,0.1);">
                        <div style="font-weight: 700; font-size: 0.9rem;"><?php echo $deal['from_city']; ?> &rarr; <?php echo $deal['to_city']; ?></div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.25rem;">
                            <span style="font-size: 0.8rem; opacity: 0.7;"><?php echo date('d M', strtotime($deal['departure_time'])); ?></span>
                            <span style="font-weight: 800; color: var(--accent-color);">$<?php echo number_format($deal['price'], 0); ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <a href="../index.php" style="color: white; font-size: 0.85rem; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 0.5rem;">View More Offers <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i></a>
                </div>
                <?php endif; ?>
            </aside>
        </div>
    </main>
</div>

<?php require_once '../includes/footer.php'; ?>



<?php
require_once 'config/db.php';
require_once 'includes/header.php';
?>

<style>
    :root {
        --primary: #0066CC;
        --primary-dark: #0052A3;
        --secondary: #1A2B4C;
        --accent: #FF6B35;
        --light: #F8FAFC;
        --light-gray: #E2E8F0;
        --dark: #0F172A;
        --success: #10B981;
        --gradient-primary: linear-gradient(135deg, #0066CC 0%, #0099FF 100%);
        --gradient-dark: linear-gradient(135deg, #1A2B4C 0%, #2D3748 100%);
        --gradient-accent: linear-gradient(135deg, #FF6B35 0%, #FF9E6D 100%);
        --glass: rgba(255, 255, 255, 0.1);
        --glass-dark: rgba(15, 23, 42, 0.8);
        --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 10px 25px rgba(0, 0, 0, 0.15);
        --shadow-lg: 0 20px 50px rgba(0, 0, 0, 0.2);
        --radius-sm: 12px;
        --radius-md: 20px;
        --radius-lg: 35px;
        --font-main: 'Outfit', sans-serif;
    }

    body {
        font-family: var(--font-main);
        background: #fff;
        color: var(--dark);
        overflow-x: hidden;
    }

    /* Navbar styling override for premium look */
    .navbar {
        background: rgba(255, 255, 255, 0.8) !important;
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.3);
    }

    /* Hero Section */
    .hero-section {
        position: relative;
        height: 95vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(rgba(10, 25, 47, 0.3), rgba(10, 25, 47, 0.4)),
                    url('assets/images/hero-bg.png');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        padding-top: 80px;
    }

    .hero-content {
        max-width: 1000px;
        text-align: center;
        z-index: 10;
        padding: 0 2rem;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 100px;
        color: #fff;
        font-weight: 500;
        font-size: 0.9rem;
        margin-bottom: 2rem;
        animation: fadeInUp 1s ease-out;
    }

    .hero-title {
        font-size: clamp(3.5rem, 8vw, 6.5rem);
        font-weight: 800;
        line-height: 1;
        color: #fff;
        margin-bottom: 2rem;
        text-shadow: 0 20px 40px rgba(0,0,0,0.3);
        animation: fadeInUp 1s ease-out 0.2s backwards;
    }

    .hero-title span {
        background: var(--gradient-accent);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Search Container with Glassmorphism */
    .search-container {
        position: relative;
        margin-top: -6rem;
        z-index: 100;
        padding: 0 1rem;
    }

    .search-glass {
        max-width: 1200px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(30px);
        border: 1px solid rgba(255, 255, 255, 0.6);
        border-radius: var(--radius-lg);
        padding: 3rem;
        box-shadow: 0 40px 100px rgba(0,0,0,0.15);
    }

    .search-nav {
        display: flex;
        gap: 2rem;
        margin-bottom: 2.5rem;
        border-bottom: 2px solid #F1F5F9;
    }

    .search-nav-btn {
        padding: 1rem 0;
        background: none;
        border: none;
        font-size: 1.1rem;
        font-weight: 700;
        color: #64748B;
        cursor: pointer;
        position: relative;
        transition: all 0.3s ease;
    }

    .search-nav-btn.active {
        color: var(--primary);
    }

    .search-nav-btn.active::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 100%;
        height: 2px;
        background: var(--primary);
    }

    .search-grid {
        display: grid;
        grid-template_columns: repeat(4, 1fr);
        gap: 20px;
    }

    @media (max-width: 1024px) {
        .search-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 640px) {
        .search-grid { grid-template-columns: 1fr; }
    }

    .input-box {
        position: relative;
    }

    .input-box label {
        display: block;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748B;
        margin-bottom: 0.75rem;
        letter-spacing: 1px;
    }

    .input-box i {
        position: absolute;
        left: 1.25rem;
        top: 3.2rem;
        color: var(--primary);
        font-size: 1.1rem;
    }

    .input-field {
        width: 100%;
        height: 65px;
        padding: 0 1.5rem 0 3.2rem;
        background: #F8FAFC;
        border: 2px solid transparent;
        border-radius: var(--radius-sm);
        font-size: 1rem;
        font-weight: 600;
        color: var(--secondary);
        transition: all 0.3s ease;
    }

    .input-field:focus {
        background: #fff;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(0, 102, 204, 0.1);
        outline: none;
    }

    .btn-search {
        width: 100%;
        height: 65px;
        background: var(--gradient-primary);
        color: #fff;
        border: none;
        border-radius: var(--radius-sm);
        font-size: 1.1rem;
        font-weight: 800;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .btn-search:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 102, 204, 0.3);
    }

    /* Featured Destinations */
    .section-padding { padding: 120px 0; }

    .section-header {
        text-align: center;
        margin-bottom: 80px;
    }

    .section-tag {
        color: var(--primary);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 3px;
        font-size: 0.9rem;
        margin-bottom: 1rem;
        display: block;
    }

    .section-title {
        font-size: 3.5rem;
        font-weight: 800;
        color: var(--secondary);
    }

    .dest-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 40px;
        max-width: 1300px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    @media (max-width: 900px) {
        .dest-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 600px) {
        .dest-grid { grid-template-columns: 1fr; }
    }

    .dest-card {
        background: #fff;
        border-radius: var(--radius-md);
        overflow: hidden;
        box-shadow: var(--shadow-md);
        transition: all 0.5s ease;
        position: relative;
    }

    .dest-card:hover {
        transform: translateY(-20px);
        box-shadow: var(--shadow-lg);
    }

    .dest-img-wrap {
        height: 300px;
        overflow: hidden;
        position: relative;
    }

    .dest-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 1s ease;
    }

    .dest-card:hover .dest-img-wrap img {
        transform: scale(1.1);
    }

    .dest-price {
        position: absolute;
        top: 20px;
        right: 20px;
        background: #fff;
        padding: 1rem;
        border-radius: 15px;
        text-align: center;
        box-shadow: var(--shadow-sm);
        z-index: 5;
    }

    .dest-price .from { font-size: 0.7rem; color: #64748B; display: block; }
    .dest-price .amount { font-size: 1.5rem; font-weight: 800; color: var(--primary); }

    .dest-content {
        padding: 2.5rem;
    }

    .dest-name {
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--secondary);
        margin-bottom: 0.5rem;
    }

    .dest-loc {
        color: var(--primary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
    }

    /* Why Us Section */
    .why-us {
        background: #F1F5F9;
        border-radius: 80px 80px 0 0;
    }

    .why-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    @media (max-width: 1024px) { .why-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 600px) { .why-grid { grid-template-columns: 1fr; } }

    .why-card {
        background: #fff;
        padding: 3rem 2rem;
        border-radius: var(--radius-md);
        text-align: center;
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }

    .why-card:hover {
        border-color: var(--primary);
        transform: translateY(-10px);
    }

    .why-icon {
        width: 80px;
        height: 80px;
        background: #F0F7FF;
        color: var(--primary);
        font-size: 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin: 0 auto 1.5rem;
        transition: all 0.3s ease;
    }

    .why-card:hover .why-icon {
        background: var(--primary);
        color: #fff;
        transform: rotateY(360deg);
    }

    .why-card h3 {
        font-size: 1.3rem;
        font-weight: 800;
        margin-bottom: 1rem;
    }

    .why-card p {
        color: #64748B;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    /* Premium Experience */
    .premium-exp {
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        gap: 80px;
        max-width: 1300px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    @media (max-width: 1024px) {
        .premium-exp { grid-template-columns: 1fr; gap: 40px; }
    }

    .exp-image {
        position: relative;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }

    .exp-content h2 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        line-height: 1.1;
    }

    .exp-list {
        list-style: none;
        padding: 0;
        margin-top: 2rem;
    }

    .exp-list li {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .exp-list li i {
        color: var(--success);
        font-size: 1.2rem;
    }

    /* CTA Section */
    .cta-v2 {
        background: var(--secondary);
        padding: 100px 0;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .cta-v2::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle at 50% 50%, rgba(0,102,204,0.1), transparent);
    }

    .cta-content {
        position: relative;
        z-index: 5;
    }

    .cta-h { font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 800; margin-bottom: 1.5rem; }
    .cta-p { font-size: 1.2rem; margin-bottom: 3rem; opacity: 0.8; max-width: 700px; margin-left: auto; margin-right: auto; }

    .btn-large {
        padding: 1.5rem 4rem;
        background: var(--gradient-accent);
        color: #fff;
        text-decoration: none;
        border-radius: 100px;
        font-weight: 800;
        font-size: 1.2rem;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .btn-large:hover {
        transform: scale(1.05);
        box-shadow: 0 20px 40px rgba(255, 107, 53, 0.3);
    }

    /* Animations */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

</style>

<!-- Hero Section -->
<header class="hero-section">
    <div class="hero-content">
        <div class="hero-badge">
            <i class="fas fa-crown"></i> Awarded World's Safest Airline 2026
        </div>
        <h1 class="hero-title">Your Gateway to the <span>Infinite Sky</span></h1>
        <p style="color: rgba(255,255,255,0.9); font-size: 1.3rem; margin-bottom: 3rem; max-width: 600px; margin: 0 auto 3rem;">
            Experience unparalleled luxury and seamless connections across 150+ global destinations.
        </p>
    </div>
</header>

<!-- Search Section -->
<section class="search-container">
    <div class="search-glass">
        <div class="search-nav">
            <button class="search-nav-btn active">Flights</button>
            <button class="search-nav-btn">Hotels</button>
            <button class="search-nav-btn">Car Hire</button>
        </div>

        <form action="user/search_flights.php" method="GET">
            <div class="search-grid">
                <div class="input-box">
                    <label>From</label>
                    <i class="fas fa-plane-departure"></i>
                    <select name="from" class="input-field" required>
                        <option value="">Origin City</option>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM airports ORDER BY city");
                        while($row = $stmt->fetch()) {
                            echo "<option value='".$row['airport_id']."'>".$row['city']." (".$row['airport_code'].")</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="input-box">
                    <label>To</label>
                    <i class="fas fa-plane-arrival"></i>
                    <select name="to" class="input-field" required>
                        <option value="">Destination City</option>
                        <?php
                        $stmt->execute();
                        while($row = $stmt->fetch()) {
                            echo "<option value='".$row['airport_id']."'>".$row['city']." (".$row['airport_code'].")</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="input-box">
                    <label>Departure</label>
                    <i class="fas fa-calendar-alt"></i>
                    <input type="date" name="departure_date" class="input-field" required min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d', strtotime('+3 days')) ?>">
                </div>

                <div class="input-box">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn-search">
                        <i class="fas fa-search"></i> Find Flights
                    </button>
                </div>
            </div>
            
            <div style="display: flex; gap: 2rem; margin-top: 2rem; font-weight: 600; color: #64748B;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="radio" name="trip" checked style="accent-color: var(--primary)"> Round Trip
                </label>
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="radio" name="trip" style="accent-color: var(--primary)"> One Way
                </label>
            </div>
        </form>
    </div>
</section>

<!-- Available Flights Section -->
<?php
// Fetch upcoming flight schedules
$upcoming_flights = $pdo->query("
    SELECT s.*, f.flight_number, f.airline, f.price,
           d.city as dep_city, d.airport_code as dep_code, d.country as dep_country,
           a.city as arr_city, a.airport_code as arr_code, a.country as arr_country
    FROM flight_schedule s
    JOIN flights f ON s.flight_id = f.flight_id
    JOIN airports d ON f.departure_airport_id = d.airport_id
    JOIN airports a ON f.arrival_airport_id = a.airport_id
    WHERE s.departure_time > NOW() 
    AND (s.status = 'Scheduled' OR s.status IS NULL)
    ORDER BY s.departure_time ASC
    LIMIT 6
")->fetchAll();
?>

<section class="section-padding" style="background: linear-gradient(180deg, #F8FAFC 0%, #fff 100%);">
    <div class="section-header">
        <span class="section-tag">Book Your Journey</span>
        <h2 class="section-title">Available Flights</h2>
        <p style="color: #64748B; font-size: 1.1rem; max-width: 600px; margin: 1rem auto 0;">
            Browse our upcoming flights and secure your seat today
        </p>
    </div>

    <?php if (count($upcoming_flights) > 0): ?>
    <div style="max-width: 1300px; margin: 0 auto; padding: 0 2rem;">
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(380px, 1fr)); gap: 30px;">
            <?php foreach ($upcoming_flights as $flight): 
                $dep_time = new DateTime($flight['departure_time']);
                $arr_time = new DateTime($flight['arrival_time']);
                $duration = $dep_time->diff($arr_time);
            ?>
            <div class="flight-card animate-scroll" style="
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(0, 102, 204, 0.1);
                border-radius: var(--radius-md);
                padding: 2rem;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
                transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                position: relative;
                overflow: hidden;
            ">
                <!-- Airline Badge -->
                <div style="
                    position: absolute;
                    top: 1.5rem;
                    right: 1.5rem;
                    background: var(--gradient-primary);
                    color: #fff;
                    padding: 0.5rem 1rem;
                    border-radius: 50px;
                    font-size: 0.75rem;
                    font-weight: 800;
                    text-transform: uppercase;
                    letter-spacing: 1px;
                ">
                    <?php echo htmlspecialchars($flight['airline']); ?>
                </div>

                <!-- Flight Number -->
                <div style="margin-bottom: 1.5rem;">
                    <div style="color: #64748B; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.25rem;">
                        Flight Number
                    </div>
                    <div style="font-size: 1.5rem; font-weight: 800; color: var(--secondary);">
                        <?php echo htmlspecialchars($flight['flight_number']); ?>
                    </div>
                </div>

                <!-- Route -->
                <div style="
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    margin-bottom: 2rem;
                    padding: 1.5rem;
                    background: #F8FAFC;
                    border-radius: var(--radius-sm);
                ">
                    <div style="flex: 1; text-align: center;">
                        <div style="font-size: 2rem; font-weight: 800; color: var(--primary); margin-bottom: 0.25rem;">
                            <?php echo htmlspecialchars($flight['dep_code']); ?>
                        </div>
                        <div style="font-size: 0.9rem; color: #64748B; font-weight: 600;">
                            <?php echo htmlspecialchars($flight['dep_city']); ?>
                        </div>
                    </div>

                    <div style="flex: 0 0 60px; text-align: center;">
                        <i class="fas fa-plane" style="color: var(--primary); font-size: 1.5rem; transform: rotate(90deg);"></i>
                        <div style="font-size: 0.7rem; color: #64748B; margin-top: 0.5rem; font-weight: 600;">
                            <?php echo $duration->h . 'h ' . $duration->i . 'm'; ?>
                        </div>
                    </div>

                    <div style="flex: 1; text-align: center;">
                        <div style="font-size: 2rem; font-weight: 800; color: var(--primary); margin-bottom: 0.25rem;">
                            <?php echo htmlspecialchars($flight['arr_code']); ?>
                        </div>
                        <div style="font-size: 0.9rem; color: #64748B; font-weight: 600;">
                            <?php echo htmlspecialchars($flight['arr_city']); ?>
                        </div>
                    </div>
                </div>

                <!-- Time Details -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <div style="color: #64748B; font-size: 0.75rem; font-weight: 600; margin-bottom: 0.5rem;">
                            <i class="fas fa-plane-departure" style="margin-right: 0.25rem;"></i> DEPARTURE
                        </div>
                        <div style="font-weight: 700; color: var(--secondary);">
                            <?php echo $dep_time->format('M d, Y'); ?>
                        </div>
                        <div style="font-size: 1.1rem; font-weight: 800; color: var(--primary);">
                            <?php echo $dep_time->format('H:i'); ?>
                        </div>
                    </div>
                    <div>
                        <div style="color: #64748B; font-size: 0.75rem; font-weight: 600; margin-bottom: 0.5rem;">
                            <i class="fas fa-plane-arrival" style="margin-right: 0.25rem;"></i> ARRIVAL
                        </div>
                        <div style="font-weight: 700; color: var(--secondary);">
                            <?php echo $arr_time->format('M d, Y'); ?>
                        </div>
                        <div style="font-size: 1.1rem; font-weight: 800; color: var(--primary);">
                            <?php echo $arr_time->format('H:i'); ?>
                        </div>
                    </div>
                </div>

                <!-- Seats Available -->
                <div style="
                    background: linear-gradient(135deg, #10B981 0%, #059669 100%);
                    color: #fff;
                    padding: 0.75rem;
                    border-radius: var(--radius-sm);
                    text-align: center;
                    margin-bottom: 1.5rem;
                    font-weight: 700;
                ">
                    <i class="fas fa-chair" style="margin-right: 0.5rem;"></i>
                    <?php echo $flight['seat_capacity']; ?> Seats Available
                </div>

                <!-- Price and Book Button -->
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                    <div>
                        <div style="color: #64748B; font-size: 0.8rem; font-weight: 600;">Starting from</div>
                        <div style="font-size: 2rem; font-weight: 800; color: var(--primary);">
                            $<?php echo number_format($flight['price'], 0); ?>
                        </div>
                    </div>
                    <a href="user/book_flight.php?schedule_id=<?php echo $flight['schedule_id']; ?>" 
                       style="
                        background: var(--gradient-primary);
                        color: #fff;
                        padding: 1rem 2rem;
                        border-radius: 50px;
                        font-weight: 800;
                        text-decoration: none;
                        display: inline-flex;
                        align-items: center;
                        gap: 0.5rem;
                        transition: all 0.3s ease;
                        box-shadow: 0 4px 15px rgba(0, 102, 204, 0.3);
                    " onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 25px rgba(0, 102, 204, 0.4)';" 
                       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0, 102, 204, 0.3)';">
                        Book Now <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- View All Flights Button -->
        <div style="text-align: center; margin-top: 4rem;">
            <a href="user/search_flights.php" style="
                display: inline-flex;
                align-items: center;
                gap: 0.75rem;
                padding: 1.25rem 3rem;
                background: var(--secondary);
                color: #fff;
                text-decoration: none;
                border-radius: 50px;
                font-weight: 800;
                font-size: 1.1rem;
                transition: all 0.3s ease;
                box-shadow: 0 10px 30px rgba(26, 43, 76, 0.3);
            " onmouseover="this.style.transform='scale(1.05)';" onmouseout="this.style.transform='scale(1)';">
                View All Flights <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
    <?php else: ?>
    <div style="text-align: center; padding: 4rem 2rem; max-width: 600px; margin: 0 auto;">
        <div style="
            width: 120px;
            height: 120px;
            background: #F0F7FF;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
        ">
            <i class="fas fa-plane-slash" style="font-size: 3rem; color: var(--primary);"></i>
        </div>
        <h3 style="font-size: 1.8rem; font-weight: 800; color: var(--secondary); margin-bottom: 1rem;">
            No Flights Scheduled Yet
        </h3>
        <p style="color: #64748B; font-size: 1.1rem; line-height: 1.6;">
            We're currently updating our flight schedules. Please check back soon or use the search above to find available routes.
        </p>
    </div>
    <?php endif; ?>
</section>

<!-- Featured Destinations -->
<section class="section-padding">
    <div class="section-header">
        <span class="section-tag">Explore The world</span>
        <h2 class="section-title">Trending Destinations</h2>
    </div>

    <div class="dest-grid">
        <!-- Mogadishu -->
        <div class="dest-card animate-scroll">
            <div class="dest-img-wrap">
                <img src="assets/images/mogadishu.png" alt="Mogadishu">
                <div class="dest-price">
                    <span class="from">FROM</span>
                    <span class="amount">$499</span>
                </div>
            </div>
            <div class="dest-content">
                <div class="dest-loc"><i class="fas fa-map-marker-alt"></i> Somalia</div>
                <h3 class="dest-name">Mogadishu</h3>
                <p style="color: #64748B; margin-bottom: 1.5rem;">The pearl of the Indian Ocean awaits you with pristine beaches.</p>
                <a href="#search" style="color: var(--primary); font-weight: 800; text-decoration: none;">Book Now →</a>
            </div>
        </div>

        <!-- Dubai -->
        <div class="dest-card animate-scroll">
            <div class="dest-img-wrap">
                <img src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c?q=80&w=2070&auto=format&fit=crop" alt="Dubai">
                <div class="dest-price">
                    <span class="from">FROM</span>
                    <span class="amount">$699</span>
                </div>
            </div>
            <div class="dest-content">
                <div class="dest-loc"><i class="fas fa-map-marker-alt"></i> UAE</div>
                <h3 class="dest-name">Dubai</h3>
                <p style="color: #64748B; margin-bottom: 1.5rem;">Where the desert meets the tomorrow. Luxury redefined.</p>
                <a href="#search" style="color: var(--primary); font-weight: 800; text-decoration: none;">Book Now →</a>
            </div>
        </div>

        <!-- Istanbul -->
        <div class="dest-card animate-scroll">
            <div class="dest-img-wrap">
                <img src="https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?q=80&w=2071&auto=format&fit=crop" alt="Istanbul">
                <div class="dest-price">
                    <span class="from">FROM</span>
                    <span class="amount">$599</span>
                </div>
            </div>
            <div class="dest-content">
                <div class="dest-loc"><i class="fas fa-map-marker-alt"></i> Turkey</div>
                <h3 class="dest-name">Istanbul</h3>
                <p style="color: #64748B; margin-bottom: 1.5rem;">Bridge between continents, a journey through history.</p>
                <a href="#search" style="color: var(--primary); font-weight: 800; text-decoration: none;">Book Now →</a>
            </div>
        </div>
    </div>
</section>

<!-- Why Us Section -->
<section class="section-padding why-us">
    <div class="section-header">
        <span class="section-tag">Why Choose Daalo</span>
        <h2 class="section-title">Flight Perfection</h2>
    </div>

    <div class="why-grid">
        <div class="why-card">
            <div class="why-icon"><i class="fas fa-shield-alt"></i></div>
            <h3>Safety First</h3>
            <p>Our fleet undergoes rigorous 24/7 maintenance checks by master certified engineers.</p>
        </div>
        <div class="why-card">
            <div class="why-icon"><i class="fas fa-utensils"></i></div>
            <h3>Gourmet Dining</h3>
            <p>Enjoy world-class cuisine designed by Michelin-starred chefs for the ultimate sky dining.</p>
        </div>
        <div class="why-card">
            <div class="why-icon"><i class="fas fa-wifi"></i></div>
            <h3>Always Connected</h3>
            <p>High-speed StarLink satellite Wi-Fi available on all our modern long-haul aircraft.</p>
        </div>
        <div class="why-card">
            <div class="why-icon"><i class="fas fa-headset"></i></div>
            <h3>24/7 Support</h3>
            <p>Our dedicated premium support team is available around the clock for any assistance.</p>
        </div>
    </div>
</section>

<!-- Premium Experience -->
<section class="section-padding">
    <div class="premium-exp">
        <div class="exp-image animate-scroll">
            <img src="assets/images/luxury-cabin.png" alt="First Class Cabin" style="width: 100%;">
            <div style="position: absolute; bottom: 30px; left: 30px; background: rgba(0,0,0,0.6); backdrop-filter: blur(10px); padding: 1.5rem; border-radius: 20px; color: #fff;">
                <h4 style="margin:0">First Class Suites</h4>
                <p style="margin:0; opacity:0.8; font-size:0.9rem">Available on Boeing 787 & Airbus A350</p>
            </div>
        </div>
        <div class="exp-content animate-scroll">
            <span class="section-tag">Elite Travel</span>
            <h2>Experience The<br><span>Cloud Nine</span> Luxury</h2>
            <p style="color: #64748B; font-size: 1.15rem; line-height: 1.8;">
                Redefining the standards of air travel. From our door-to-door limousine service 
                to our private onboard suites, every detail is crafted for your ultimate comfort.
            </p>
            <ul class="exp-list">
                <li><i class="fas fa-check-circle"></i> Private 180° Flatbed Suites</li>
                <li><i class="fas fa-check-circle"></i> Personal Mini Bar & Entertainment</li>
                <li><i class="fas fa-check-circle"></i> Luxury SPA & Onboard Shower</li>
                <li><i class="fas fa-check-circle"></i> Door-to-Door Limousine Transfer</li>
            </ul>
            <a href="user/book_flight.php" class="btn-search" style="max-width: 250px; margin-top: 2rem; text-decoration: none;">
                Explore Luxury →
            </a>
        </div>
    </div>
</section>

<!-- Stats Bar -->
<section style="background: var(--light); padding: 60px 0;">
    <div class="why-grid">
        <div style="text-align:center">
            <h4 style="font-size: 3rem; font-weight: 800; color: var(--primary); margin:0">50+</h4>
            <p style="font-weight:700; color:#64748B">Modern Aircraft</p>
        </div>
        <div style="text-align:center">
            <h4 style="font-size: 3rem; font-weight: 800; color: var(--primary); margin:0">12M</h4>
            <p style="font-weight:700; color:#64748B">Passengers/Year</p>
        </div>
        <div style="text-align:center">
            <h4 style="font-size: 3rem; font-weight: 800; color: var(--primary); margin:0">100%</h4>
            <p style="font-weight:700; color:#64748B">Safe Flights</p>
        </div>
        <div style="text-align:center">
            <h4 style="font-size: 3rem; font-weight: 800; color: var(--primary); margin:0">150+</h4>
            <p style="font-weight:700; color:#64748B">Global Destinations</p>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-v2">
    <div class="cta-content">
        <h2 class="cta-h">Ready for Your Next Adventure?</h2>
        <p class="cta-p">Join the Daalo SkyClub today and start earning miles on every flight. Exclusive rewards, lounge access, and seat upgrades await.</p>
        <a href="auth/register.php" class="btn-large">Join The SkyClub Now</a>
    </div>
</section>

<script>
    // Smooth scroll reveal animation
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.animate-scroll').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(50px)';
        el.style.transition = 'all 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
        observer.observe(el);
    });

    // Parallax effect for hero
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const hero = document.querySelector('.hero-section');
        hero.style.backgroundPositionY = -(scrolled * 0.3) + 'px';
    });
</script>

<?php require_once 'includes/footer.php'; ?>
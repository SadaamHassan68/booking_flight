<?php
require_once '../config/db.php';
require_once '../includes/header.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$message = '';
$error = '';

// Handle Add/Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_flight'])) {
        $flight_number = trim($_POST['flight_number']);
        $airline = trim($_POST['airline']);
        $dep_id = $_POST['departure_airport_id'];
        $arr_id = $_POST['arrival_airport_id'];
        $price = $_POST['price'];

        if ($dep_id == $arr_id) {
            $error = "Departure and Arrival airports cannot be the same.";
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO flights (flight_number, airline, departure_airport_id, arrival_airport_id, price) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$flight_number, $airline, $dep_id, $arr_id, $price]);
                $message = "Flight route added successfully!";
            } catch (PDOException $e) {
                $error = "Error: " . $e->getMessage();
            }
        }
    } elseif (isset($_POST['delete_flight'])) {
        $id = $_POST['flight_id'];
        try {
            $pdo->prepare("DELETE FROM flights WHERE flight_id = ?")->execute([$id]);
            $message = "Flight route deleted successfully!";
        } catch (PDOException $e) {
            $error = "Cannot delete route. It might be linked to existing schedules.";
        }
    }
}

// Fetch Data
$flights = $pdo->query("
    SELECT f.*, 
           d.city as dep_city, d.airport_code as dep_code,
           a.city as arr_city, a.airport_code as arr_code
    FROM flights f
    JOIN airports d ON f.departure_airport_id = d.airport_id
    JOIN airports a ON f.arrival_airport_id = a.airport_id
    ORDER BY f.flight_number ASC
")->fetchAll();

$airports = $pdo->query("SELECT * FROM airports ORDER BY city ASC")->fetchAll();
?>

<div class="admin-container">
    <?php include 'includes/admin_sidebar.php'; ?>
    
    <div class="admin-content animate-up">
        <!-- Premium Page Header -->
        <div class="page-header">
            <div class="page-title">
                <h1>Flight Operations</h1>
                <p>Manage strategic aviation routes, pricing structures, and global hub connections.</p>
            </div>
            <button id="toggleFormBtn" class="stat-card-premium" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1.5rem; cursor: pointer; border: 1px solid var(--primary-light); background: var(--glass-bg); color: var(--primary-color); font-weight: 800; font-size: 0.85rem; text-transform: uppercase;">
                <i class="fas fa-plus-circle"></i> New Route
            </button>
        </div>

        <?php if ($message): ?> 
            <div style="background: rgba(16, 185, 129, 0.1); color: #059669; padding: 1rem 1.5rem; border-radius: 12px; margin-bottom: 2rem; font-weight: 700; display: flex; align-items: center; gap: 0.75rem; border: 1px solid rgba(16, 185, 129, 0.2);" class="animate-fade">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
            </div> 
        <?php endif; ?>
        
        <?php if ($error): ?> 
            <div style="background: rgba(239, 68, 68, 0.1); color: #dc2626; padding: 1rem 1.5rem; border-radius: 12px; margin-bottom: 2rem; font-weight: 700; display: flex; align-items: center; gap: 0.75rem; border: 1px solid rgba(239, 68, 68, 0.2);" class="animate-fade">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
            </div> 
        <?php endif; ?>

        <!-- Route Configuration Card -->
        <div id="addFlightForm" class="premium-table-container" style="display: none; margin-bottom: 2.5rem; border: 1px solid var(--primary-light); background: linear-gradient(135deg, white 0%, #f8fafc 100%);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h4 style="font-weight: 800; letter-spacing: -0.5px; display: flex; align-items: center; gap: 0.75rem; color: var(--secondary-color);">
                    <i class="fas fa-project-diagram" style="color: var(--primary-color);"></i> Route Configuration Node
                </h4>
                <button type="button" id="closeFormBtn" style="background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 1.1rem; transition: color 0.3s;" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#94a3b8'">
                    <i class="fas fa-times-circle"></i>
                </button>
            </div>
            
            <form method="POST" action="flights.php" id="mainFlightForm">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                    <div class="form-group">
                        <label style="display: block; font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Flight Index</label>
                        <input type="text" name="flight_number" style="width: 100%; padding: 0.85rem 1rem; border: 1px solid #e2e8f0; border-radius: 12px; font-weight: 800; color: var(--primary-color);" placeholder="e.g. DA772" required>
                    </div>
                    <div class="form-group">
                        <label style="display: block; font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Operational Airline</label>
                        <input type="text" name="airline" style="width: 100%; padding: 0.85rem 1rem; border: 1px solid #e2e8f0; border-radius: 12px; font-weight: 600;" placeholder="e.g. Daalo Aviation" required>
                    </div>
                    <div class="form-group">
                        <label style="display: block; font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Origin Hub</label>
                        <select name="departure_airport_id" id="dep_airport" style="width: 100%; padding: 0.85rem 1rem; border: 1px solid #e2e8f0; border-radius: 12px; font-weight: 600; background: white;" required>
                            <option value="">Select Origin</option>
                            <?php foreach($airports as $ap): ?>
                                <option value="<?php echo $ap['airport_id']; ?>"><?php echo htmlspecialchars($ap['city'] . ' (' . $ap['airport_code'] . ')'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label style="display: block; font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Destination Hub</label>
                        <select name="arrival_airport_id" id="arr_airport" style="width: 100%; padding: 0.85rem 1rem; border: 1px solid #e2e8f0; border-radius: 12px; font-weight: 600; background: white;" required>
                            <option value="">Select Destination</option>
                            <?php foreach($airports as $ap): ?>
                                <option value="<?php echo $ap['airport_id']; ?>"><?php echo htmlspecialchars($ap['city'] . ' (' . $ap['airport_code'] . ')'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label style="display: block; font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Base Fare Unit ($)</label>
                        <input type="number" name="price" style="width: 100%; padding: 0.85rem 1rem; border: 1px solid #e2e8f0; border-radius: 12px; font-weight: 800; color: var(--success-color);" placeholder="0.00" step="0.01" required>
                    </div>
                </div>
                <div style="display: flex; justify-content: flex-end;">
                    <button type="submit" name="add_flight" style="background: var(--primary-color); color: white; border: none; padding: 1rem 2.5rem; border-radius: 14px; font-weight: 800; font-size: 0.9rem; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);">
                        Establish Data Route
                    </button>
                </div>
            </form>
        </div>

        <!-- Flights Ledger -->
        <div class="premium-table-container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding: 0 0.5rem;">
                <h4 style="font-weight: 800; letter-spacing: -0.5px;">Aviation Route Manifest</h4>
                <div style="font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px;">
                    ACTIVE SECTORS: <span style="color: var(--primary-color);"><?php echo count($flights); ?></span>
                </div>
            </div>
            
            <div style="overflow-x: auto;">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th style="width: 15%;">Flight Index</th>
                            <th>Operational Airline</th>
                            <th>Logistical Path</th>
                            <th>Economy Unit</th>
                            <th style="text-align: right;">State Controls</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($flights as $f): ?>
                        <tr>
                            <td>
                                <div style="font-family: monospace; font-weight: 900; color: var(--primary-color); letter-spacing: 1px; font-size: 0.95rem; background: #eff6ff; padding: 0.4rem 0.8rem; border-radius: 8px; display: inline-block; border: 1px solid rgba(59, 130, 246, 0.1);">
                                    <?php echo htmlspecialchars($f['flight_number']); ?>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: var(--secondary-color); font-size: 0.95rem; display: flex; align-items: center; gap: 0.6rem;">
                                    <div style="width: 8px; height: 8px; background: var(--primary-color); border-radius: 50%;"></div>
                                    <?php echo htmlspecialchars($f['airline']); ?>
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 1.25rem;">
                                    <div style="text-align: right;">
                                        <div style="font-weight: 800; color: var(--secondary-color); font-size: 0.9rem;"><?php echo htmlspecialchars($f['dep_code']); ?></div>
                                        <div style="font-size: 0.7rem; color: #94a3b8; font-weight: 600; text-transform: uppercase;"><?php echo htmlspecialchars($f['dep_city']); ?></div>
                                    </div>
                                    <div style="display: flex; flex-direction: column; align-items: center; gap: 4px; flex-shrink: 0; width: 60px;">
                                        <i class="fas fa-plane" style="font-size: 0.75rem; color: var(--primary-light); transform: rotate(45deg);"></i>
                                        <div style="width: 100%; height: 2px; background: linear-gradient(90deg, transparent, #e2e8f0 50%, transparent); position: relative;">
                                            <div style="position: absolute; width: 4px; height: 4px; background: #3b82f6; border-radius: 50%; left: 50%; top: -1px; transform: translateX(-50%);"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div style="font-weight: 800; color: var(--secondary-color); font-size: 0.9rem;"><?php echo htmlspecialchars($f['arr_code']); ?></div>
                                        <div style="font-size: 0.7rem; color: #94a3b8; font-weight: 600; text-transform: uppercase;"><?php echo htmlspecialchars($f['arr_city']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 900; color: var(--secondary-color); font-size: 1.1rem; letter-spacing: -0.5px;">
                                    $<?php echo number_format($f['price'], 2); ?>
                                </div>
                            </td>
                            <td style="text-align: right;">
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this route?');">
                                    <input type="hidden" name="flight_id" value="<?php echo $f['flight_id']; ?>">
                                    <button type="submit" name="delete_flight" style="background: rgba(239, 68, 68, 0.05); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.1); width: 36px; height: 36px; border-radius: 10px; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.background='#ef4444'; this.style.color='white';" onmouseout="this.style.background='rgba(239, 68, 68, 0.05)'; this.style.color='#ef4444';">
                                        <i class="fas fa-trash-alt" style="font-size: 0.85rem;"></i>
                                    </button>
                                </form>
                            </td>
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
        const toggleBtn = document.getElementById('toggleFormBtn');
        const closeBtn = document.getElementById('closeFormBtn');
        const formDiv = document.getElementById('addFlightForm');
        const flightForm = document.getElementById('mainFlightForm');

        toggleBtn.addEventListener('click', () => {
            if (formDiv.style.display === 'none') {
                formDiv.style.display = 'block';
                formDiv.classList.add('animate-up');
                toggleBtn.innerHTML = '<i class="fas fa-times-circle"></i> Abort Configuration';
                toggleBtn.style.color = '#ef4444';
            } else {
                formDiv.style.display = 'none';
                toggleBtn.innerHTML = '<i class="fas fa-plus-circle"></i> New Route';
                toggleBtn.style.color = 'var(--primary-color)';
            }
        });

        closeBtn.addEventListener('click', () => {
            formDiv.style.display = 'none';
            toggleBtn.innerHTML = '<i class="fas fa-plus-circle"></i> New Route';
            toggleBtn.style.color = 'var(--primary-color)';
        });

        flightForm.addEventListener('submit', function(e) {
            const dep = document.getElementById('dep_airport').value;
            const arr = document.getElementById('arr_airport').value;
            if (dep === arr && dep !== '') {
                e.preventDefault();
                alert('CRITICAL ERROR: Departure and Arrival airports must be distinct nodes.');
            }
        });
    });
</script>






<?php
require_once '../config/db.php';
require_once '../includes/header.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$message = '';
$error = '';

// Handle Add/Delete/Update Status
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_schedule'])) {
        $flight_id = $_POST['flight_id'];
        $dep_time = $_POST['departure_time'];
        $arr_time = $_POST['arrival_time'];
        $capacity = $_POST['seat_capacity'];

        if (strtotime($dep_time) >= strtotime($arr_time)) {
            $error = "Arrival time must be after departure time.";
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO flight_schedule (flight_id, departure_time, arrival_time, seat_capacity, status) VALUES (?, ?, ?, ?, 'Scheduled')");
                $stmt->execute([$flight_id, $dep_time, $arr_time, $capacity]);
                $message = "Schedule added successfully!";
            } catch (PDOException $e) {
                $error = "Error: " . $e->getMessage();
            }
        }
    } elseif (isset($_POST['delete_schedule'])) {
        $id = $_POST['schedule_id'];
        try {
            $pdo->prepare("DELETE FROM flight_schedule WHERE schedule_id = ?")->execute([$id]);
            $message = "Schedule deleted successfully!";
        } catch (PDOException $e) {
            $error = "Cannot delete schedule. It may have active bookings.";
        }
    } elseif (isset($_POST['update_status'])) {
        $id = $_POST['schedule_id'];
        $new_status = $_POST['status'];
        try {
            $pdo->prepare("UPDATE flight_schedule SET status = ? WHERE schedule_id = ?")->execute([$new_status, $id]);
            $message = "Flight status updated to: $new_status";
        } catch (PDOException $e) {
            $error = "Error updating status.";
        }
    }
}

// Fetch Schedules
$schedules = $pdo->query("
    SELECT s.*, f.flight_number, f.airline, 
           d.airport_code as dep_code, d.city as dep_city,
           a.airport_code as arr_code, a.city as arr_city
    FROM flight_schedule s
    JOIN flights f ON s.flight_id = f.flight_id
    JOIN airports d ON f.departure_airport_id = d.airport_id
    JOIN airports a ON f.arrival_airport_id = a.airport_id
    ORDER BY s.departure_time ASC
")->fetchAll();

// Fetch Flights for Dropdown
$flights = $pdo->query("
    SELECT f.flight_id, f.flight_number, d.city as dep, a.city as arr 
    FROM flights f
    JOIN airports d ON f.departure_airport_id = d.airport_id
    JOIN airports a ON f.arrival_airport_id = a.airport_id
")->fetchAll();
?>

<div class="admin-container">
    <?php include 'includes/admin_sidebar.php'; ?>
    
    <div class="admin-content animate-up">
        <!-- Premium Page Header -->
        <div class="page-header">
            <div class="page-title">
                <h1>Operational Timeline</h1>
                <p>Live synchronized management of aviation schedules and fleet deployments.</p>
            </div>
            <button id="toggleFormBtn" class="stat-card-premium" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1.5rem; cursor: pointer; border: 1px solid var(--primary-light); background: var(--glass-bg); color: var(--primary-color); font-weight: 800; font-size: 0.85rem; text-transform: uppercase;">
                <i class="fas fa-calendar-plus"></i> Initialize Schedule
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

        <!-- Deployment Planning Card -->
        <div id="addScheduleForm" class="premium-table-container" style="display: none; margin-bottom: 2.5rem; border: 1px solid var(--primary-light); background: linear-gradient(135deg, white 0%, #f0fdfa 100%);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h4 style="font-weight: 800; letter-spacing: -0.5px; display: flex; align-items: center; gap: 0.75rem; color: var(--secondary-color);">
                    <i class="fas fa-clock" style="color: #0d9488;"></i> Mission Deployment Planning
                </h4>
                <button type="button" id="closeFormBtn" style="background: none; border: none; color: #94a3b8; cursor: pointer; transition: color 0.3s;" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#94a3b8'">
                    <i class="fas fa-times-circle"></i>
                </button>
            </div>
            
            <form method="POST" action="schedules.php" id="mainScheduleForm">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                    <div class="form-group">
                        <label style="display: block; font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Route Designation</label>
                        <select name="flight_id" style="width: 100%; padding: 0.85rem 1rem; border: 1px solid #e2e8f0; border-radius: 12px; font-weight: 600; background: white;" required>
                            <option value="">Select Operational Route</option>
                            <?php foreach($flights as $f): ?>
                                <option value="<?php echo $f['flight_id']; ?>">
                                     <?php echo htmlspecialchars($f['flight_number'] . " (" . $f['dep'] . " ➔ " . $f['arr'] . ")"); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php $now = date('Y-m-d\TH:i'); ?>
                    <div class="form-group">
                        <label style="display: block; font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Scheduled Take-off</label>
                        <input type="datetime-local" name="departure_time" id="dep_time" style="width: 100%; padding: 0.85rem 1rem; border: 1px solid #e2e8f0; border-radius: 12px; font-weight: 700; color: var(--primary-color);" required min="<?php echo $now; ?>">
                    </div>
                    <div class="form-group">
                        <label style="display: block; font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Estimated Arrival</label>
                        <input type="datetime-local" name="arrival_time" id="arr_time" style="width: 100%; padding: 0.85rem 1rem; border: 1px solid #e2e8f0; border-radius: 12px; font-weight: 700; color: var(--secondary-color);" required min="<?php echo $now; ?>">
                    </div>
                    <div class="form-group">
                        <label style="display: block; font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Payload Capacity</label>
                        <input type="number" name="seat_capacity" style="width: 100%; padding: 0.85rem 1rem; border: 1px solid #e2e8f0; border-radius: 12px; font-weight: 800;" placeholder="150" value="150" required min="1">
                    </div>
                </div>
                <div style="display: flex; justify-content: flex-end;">
                    <button type="submit" name="add_schedule" style="background: #0d9488; color: white; border: none; padding: 1rem 2.5rem; border-radius: 14px; font-weight: 800; font-size: 0.9rem; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 15px rgba(13, 148, 136, 0.3);">
                        Confirm Mission Deployment
                    </button>
                </div>
            </form>
        </div>

        <!-- Operational Manifest -->
        <div class="premium-table-container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding: 0 0.5rem;">
                <h4 style="font-weight: 800; letter-spacing: -0.5px;">Operational Fleet Manifest</h4>
                <div style="font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px;">
                    ACTIVE TIMELINE <i class="fas fa-radar" style="margin-left: 0.5rem; color: var(--primary-color);"></i>
                </div>
            </div>
            
            <div style="overflow-x: auto;">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th style="width: 25%;">Flight Configuration</th>
                            <th>Time Horizons</th>
                            <th style="width: 200px;">Control State</th>
                            <th style="text-align: right;">System Options</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($schedules as $s): ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <div style="width: 42px; height: 42px; background: #f8fafc; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--primary-color); border: 1px solid #e2e8f0;">
                                        <i class="fas fa-plane-departure" style="font-size: 0.9rem;"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 800; color: var(--secondary-color); font-size: 1rem;"><?php echo htmlspecialchars($s['flight_number']); ?></div>
                                        <div style="font-size: 0.7rem; font-weight: 700; color: #94a3b8; text-transform: uppercase;">
                                            <?php echo $s['dep_code']; ?> ➔ <?php echo $s['arr_code']; ?> <span style="margin-left: 4px; color: #cbd5e1;">(<?php echo $s['dep_city']; ?>)</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 0.4rem;">
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div style="font-size: 0.65rem; font-weight: 900; color: var(--primary-color); background: #eff6ff; padding: 0.2rem 0.4rem; border-radius: 4px; width: 32px; text-align: center;">DEP</div>
                                        <div style="font-weight: 700; color: var(--secondary-color); font-size: 0.85rem;"><?php echo date('M d, H:i', strtotime($s['departure_time'])); ?></div>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div style="font-size: 0.65rem; font-weight: 900; color: #64748b; background: #f1f5f9; padding: 0.2rem 0.4rem; border-radius: 4px; width: 32px; text-align: center;">ARR</div>
                                        <div style="font-weight: 600; color: #64748b; font-size: 0.85rem;"><?php echo date('M d, H:i', strtotime($s['arrival_time'])); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <form method="POST" style="margin: 0;">
                                    <input type="hidden" name="schedule_id" value="<?php echo $s['schedule_id']; ?>">
                                    <select name="status" onchange="this.form.submit()" style="width: 100%; padding: 0.6rem 0.75rem; border-radius: 10px; border: 1px solid #e2e8f0; font-size: 0.8rem; font-weight: 700; background: #f8fafc; color: var(--secondary-color); appearance: none; background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%2364748b%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22/%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 0.7rem top 50%; background-size: 0.65rem auto; cursor: pointer;">
                                        <option value="Scheduled" <?php if(($s['status'] ?? '') == 'Scheduled') echo 'selected'; ?>>● Operational</option>
                                        <option value="Delayed" <?php if(($s['status'] ?? '') == 'Delayed') echo 'selected'; ?>>● Delayed State</option>
                                        <option value="Cancelled" <?php if(($s['status'] ?? '') == 'Cancelled') echo 'selected'; ?>>● Mission Aborted</option>
                                        <option value="Landed" <?php if(($s['status'] ?? '') == 'Landed') echo 'selected'; ?>>● Arrived Hub</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                    <button class="stat-card-premium" style="width: 36px; height: 36px; padding: 0; display: flex; align-items: center; justify-content: center; background: rgba(59, 130, 246, 0.05); color: var(--primary-color); border: 1px solid rgba(59, 130, 246, 0.1); cursor: pointer;" title="Payload View">
                                        <i class="fas fa-users" style="font-size: 0.8rem;"></i>
                                    </button>
                                    <form method="POST" onsubmit="return confirm('DANGER: This will delete the schedule and potentially affect bookings. Proceed?');" style="margin: 0;">
                                        <input type="hidden" name="schedule_id" value="<?php echo $s['schedule_id']; ?>">
                                        <button type="submit" name="delete_schedule" style="width: 36px; height: 36px; background: rgba(239, 68, 68, 0.05); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.1); border-radius: 10px; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.background='#ef4444'; this.style.color='white';" onmouseout="this.style.background='rgba(239, 68, 68, 0.05)'; this.style.color='#ef4444';">
                                            <i class="fas fa-trash-alt" style="font-size: 0.85rem;"></i>
                                        </button>
                                    </form>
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('toggleFormBtn');
        const closeBtn = document.getElementById('closeFormBtn');
        const formDiv = document.getElementById('addScheduleForm');
        const depTime = document.getElementById('dep_time');
        const arrTime = document.getElementById('arr_time');

        toggleBtn.addEventListener('click', () => {
            if (formDiv.style.display === 'none') {
                formDiv.style.display = 'block';
                formDiv.classList.add('animate-up');
                toggleBtn.innerHTML = '<i class="fas fa-times-circle"></i> Cancel Mission';
                toggleBtn.style.color = '#ef4444';
            } else {
                formDiv.style.display = 'none';
                toggleBtn.innerHTML = '<i class="fas fa-calendar-plus"></i> Initialize Schedule';
                toggleBtn.style.color = 'var(--primary-color)';
            }
        });

        closeBtn.addEventListener('click', () => {
            formDiv.style.display = 'none';
            toggleBtn.innerHTML = '<i class="fas fa-calendar-plus"></i> Initialize Schedule';
            toggleBtn.style.color = 'var(--primary-color)';
        });

        depTime.addEventListener('change', function() {
            if (this.value) {
                arrTime.min = this.value;
            }
        });

        document.getElementById('mainScheduleForm').addEventListener('submit', function(e) {
            if (arrTime.value <= depTime.value) {
                e.preventDefault();
                alert('CHRONOLOGICAL ERROR: Arrival time must occur after departure.');
            }
        });
    });
</script>






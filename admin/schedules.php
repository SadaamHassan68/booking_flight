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
            $error = "Error: " . $e->getMessage();
        }
    } elseif (isset($_POST['update_status'])) {
        $id = $_POST['schedule_id'];
        $new_status = $_POST['status'];
        try {
            $pdo->prepare("UPDATE flight_schedule SET status = ? WHERE schedule_id = ?")->execute([$new_status, $id]);
            $message = "Flight status updated!";
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}

// Fetch Schedules
$schedules = $pdo->query("
    SELECT s.*, f.flight_number, f.airline, 
           d.airport_code as dep_code, a.airport_code as arr_code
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
    
    <div class="admin-content">
        <h1>Manage Flight Schedules</h1>

        <?php if ($message): ?> <div class="alert alert-success"><?php echo $message; ?></div> <?php endif; ?>
        <?php if ($error): ?> <div class="alert alert-error"><?php echo $error; ?></div> <?php endif; ?>

        <div class="dashboard-grid">
            <!-- Add Schedule Form -->
            <div class="card">
                <h3>Add New Schedule</h3>
                <form method="POST" action="schedules.php" id="scheduleForm" style="margin-top: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Select Route</label>
                        <select name="flight_id" class="form-control" required>
                            <option value="">Select Flight Route</option>
                            <?php foreach($flights as $f): ?>
                                <option value="<?php echo $f['flight_id']; ?>">
                                     <?php echo $f['flight_number'] . " (" . $f['dep'] . " -> " . $f['arr'] . ")"; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php $now = date('Y-m-d\TH:i'); ?>
                    <div class="form-group">
                        <label class="form-label">Departure Time</label>
                        <input type="datetime-local" name="departure_time" id="dep_time" class="form-control" required min="<?php echo $now; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Arrival Time</label>
                        <input type="datetime-local" name="arrival_time" id="arr_time" class="form-control" required min="<?php echo $now; ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Seat Capacity</label>
                        <input type="number" name="seat_capacity" class="form-control" placeholder="150" value="150" required min="1">
                    </div>
                    <button type="submit" name="add_schedule" class="btn btn-primary" style="width: 100%;">Add Schedule</button>
                </form>
            </div>

            <script>
                const depTime = document.getElementById('dep_time');
                const arrTime = document.getElementById('arr_time');

                depTime.addEventListener('change', function() {
                    if (this.value) {
                        arrTime.min = this.value;
                        if (arrTime.value && arrTime.value < this.value) {
                            arrTime.value = this.value;
                        }
                    }
                });

                document.getElementById('scheduleForm').addEventListener('submit', function(e) {
                    if (arrTime.value <= depTime.value) {
                        e.preventDefault();
                        alert('Arrival time must be after departure time!');
                    }
                });
            </script>

            <!-- Schedule List -->
            <div class="card" style="grid-column: span 2;">
                <h3>Active Schedules</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Route</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($schedules as $s): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($s['flight_number']); ?></strong><br>
                                    <span style="font-size: 0.85rem; color: var(--text-secondary);">
                                        <?php echo $s['dep_code'] . ' -> ' . $s['arr_code']; ?>
                                    </span>
                                </td>
                                <td>
                                    Dep: <?php echo date('M d, H:i', strtotime($s['departure_time'])); ?><br>
                                    Arr: <?php echo date('M d, H:i', strtotime($s['arrival_time'])); ?>
                                </td>
                                <td>
                                    <form method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                                        <input type="hidden" name="schedule_id" value="<?php echo $s['schedule_id']; ?>">
                                        <select name="status" style="padding: 0.25rem; border-radius: 4px; border: 1px solid var(--border-color);">
                                            <option value="Scheduled" <?php if(($s['status'] ?? '') == 'Scheduled') echo 'selected'; ?>>Scheduled</option>
                                            <option value="Delayed" <?php if(($s['status'] ?? '') == 'Delayed') echo 'selected'; ?>>Delayed</option>
                                            <option value="Cancelled" <?php if(($s['status'] ?? '') == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                                            <option value="Landed" <?php if(($s['status'] ?? '') == 'Landed') echo 'selected'; ?>>Landed</option>
                                        </select>
                                        <button type="submit" name="update_status" class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">Update</button>
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" onsubmit="return confirm('Are you sure?');">
                                        <input type="hidden" name="schedule_id" value="<?php echo $s['schedule_id']; ?>">
                                        <button type="submit" name="delete_schedule" style="background: none; border: none; color: var(--error-color); cursor: pointer;">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (count($schedules) == 0): ?>
                                <tr><td colspan="4" style="text-align: center;">No schedules added. Add one!</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

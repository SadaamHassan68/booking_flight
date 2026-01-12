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
            $error = "Error: " . $e->getMessage();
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
    
    <div class="admin-content">
        <h1>Manage Flight Routes</h1>

        <?php if ($message): ?> <div class="alert alert-success"><?php echo $message; ?></div> <?php endif; ?>
        <?php if ($error): ?> <div class="alert alert-error"><?php echo $error; ?></div> <?php endif; ?>

        <div class="dashboard-grid">
            <!-- Add Flight Form -->
            <div class="card">
                <h3>Add New Route</h3>
                <form method="POST" action="flights.php" id="flightForm" style="margin-top: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Flight Number</label>
                        <input type="text" name="flight_number" class="form-control" placeholder="AA123" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Airline</label>
                        <input type="text" name="airline" class="form-control" placeholder="American Airlines" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Departure Airport</label>
                        <select name="departure_airport_id" id="dep_airport" class="form-control" required>
                            <option value="">Select Departure</option>
                            <?php foreach($airports as $ap): ?>
                                <option value="<?php echo $ap['airport_id']; ?>"><?php echo $ap['city'] . ' (' . $ap['airport_code'] . ')'; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Arrival Airport</label>
                        <select name="arrival_airport_id" id="arr_airport" class="form-control" required>
                            <option value="">Select Arrival</option>
                            <?php foreach($airports as $ap): ?>
                                <option value="<?php echo $ap['airport_id']; ?>"><?php echo $ap['city'] . ' (' . $ap['airport_code'] . ')'; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Base Price ($)</label>
                        <input type="number" name="price" class="form-control" placeholder="150.00" step="0.01" required>
                    </div>
                    <button type="submit" name="add_flight" class="btn btn-primary" style="width: 100%;">Add Route</button>
                </form>
            </div>

            <script>
                document.getElementById('flightForm').addEventListener('submit', function(e) {
                    const dep = document.getElementById('dep_airport').value;
                    const arr = document.getElementById('arr_airport').value;
                    if (dep === arr && dep !== '') {
                        e.preventDefault();
                        alert('Departure and Arrival airports cannot be the same!');
                    }
                });
            </script>

            <!-- Flights List -->
            <div class="card" style="grid-column: span 2;">
                <h3>Existing Routes</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Airline</th>
                                <th>Route</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($flights as $f): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($f['flight_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($f['airline']); ?></td>
                                <td>
                                    <?php echo $f['dep_city'] . ' (' . $f['dep_code'] . ')'; ?> 
                                    <i class="fas fa-long-arrow-alt-right" style="margin: 0 0.5rem; color: var(--text-secondary);"></i> 
                                    <?php echo $f['arr_city'] . ' (' . $f['arr_code'] . ')'; ?>
                                </td>
                                <td>$<?php echo number_format($f['price'], 2); ?></td>
                                <td>
                                    <form method="POST" onsubmit="return confirm('Are you sure?');">
                                        <input type="hidden" name="flight_id" value="<?php echo $f['flight_id']; ?>">
                                        <button type="submit" name="delete_flight" style="background: none; border: none; color: var(--error-color); cursor: pointer;">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (count($flights) == 0): ?>
                                <tr><td colspan="5" style="text-align: center;">No routes found. Add one!</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

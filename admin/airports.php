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
    if (isset($_POST['add_airport'])) {
        $name = trim($_POST['airport_name']);
        $city = trim($_POST['city']);
        $country = trim($_POST['country']);
        $code = trim($_POST['airport_code']);

        if (empty($name) || empty($city) || empty($country) || empty($code)) {
            $error = "All fields are required.";
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO airports (airport_name, city, country, airport_code) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $city, $country, strtoupper($code)]);
                $message = "Airport added successfully!";
            } catch (PDOException $e) {
                $error = "Error: " . $e->getMessage();
            }
        }
    } elseif (isset($_POST['delete_airport'])) {
        $id = $_POST['airport_id'];
        try {
            $pdo->prepare("DELETE FROM airports WHERE airport_id = ?")->execute([$id]);
            $message = "Airport deleted successfully!";
        } catch (PDOException $e) {
            $error = "Error computing request (likely dependency in flights): " . $e->getMessage();
        }
    }
}

// Fetch Airpots
$airports = $pdo->query("SELECT * FROM airports ORDER BY city ASC")->fetchAll();
?>

<div class="admin-container">
    <?php include 'includes/admin_sidebar.php'; ?>
    
    <div class="admin-content">
        <h1>Manage Airports</h1>

        <?php if ($message): ?> <div class="alert alert-success"><?php echo $message; ?></div> <?php endif; ?>
        <?php if ($error): ?> <div class="alert alert-error"><?php echo $error; ?></div> <?php endif; ?>

        <div class="dashboard-grid">
            <!-- Add Airport Form -->
            <div class="card">
                <h3>Add New Airport</h3>
                <form method="POST" action="airports.php" style="margin-top: 1rem;">
                    <div class="form-group">
                        <label class="form-label">Airport Name</label>
                        <input type="text" name="airport_name" class="form-control" placeholder="John F. Kennedy Intl" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" placeholder="New York" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Country</label>
                        <input type="text" name="country" class="form-control" placeholder="USA" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Airport Code (IATA)</label>
                        <input type="text" name="airport_code" class="form-control" placeholder="JFK" maxlength="3" required style="text-transform: uppercase;">
                    </div>
                    <button type="submit" name="add_airport" class="btn btn-primary" style="width: 100%;">Add Airport</button>
                </form>
            </div>

            <!-- Airport List -->
            <div class="card" style="grid-column: span 2;">
                <h3>Existing Airports</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Name</th>
                                <th>City, Country</th>
                                <th>Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($airports as $ap): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($ap['airport_code']); ?></strong></td>
                                <td><?php echo htmlspecialchars($ap['airport_name']); ?></td>
                                <td><?php echo htmlspecialchars($ap['city'] . ', ' . $ap['country']); ?></td>
                                <td>International</td> <!-- Placeholder -->
                                <td>
                                    <form method="POST" onsubmit="return confirm('Are you sure?');">
                                        <input type="hidden" name="airport_id" value="<?php echo $ap['airport_id']; ?>">
                                        <button type="submit" name="delete_airport" style="background: none; border: none; color: var(--error-color); cursor: pointer;">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (count($airports) == 0): ?>
                                <tr><td colspan="5" style="text-align: center;">No airports found. Add one!</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

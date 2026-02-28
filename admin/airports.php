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
            $error = "Cannot delete airport. It might be linked to existing flights/schedules.";
        }
    }
}

// Fetch Airports
$airports = $pdo->query("SELECT * FROM airports ORDER BY city ASC")->fetchAll();
?>

<div class="admin-container">
    <?php include 'includes/admin_sidebar.php'; ?>
    
    <div class="admin-content animate-up">
        <!-- Premium Page Header -->
        <div class="page-header">
            <div class="page-title">
                <h1>Aviation Hubs</h1>
                <p>Strategic management of global airport nodes and terminal configurations.</p>
            </div>
            <button id="toggleFormBtn" class="stat-card-premium" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1.5rem; cursor: pointer; border: 1px solid var(--primary-light); background: var(--glass-bg); color: var(--primary-color); font-weight: 800; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;">
                <i class="fas fa-plus-circle"></i> Register Hub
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

        <!-- Registration Form (Premium Card) -->
        <div id="addAirportForm" class="premium-table-container" style="display: none; margin-bottom: 2.5rem; border: 1px solid var(--primary-light); background: linear-gradient(135deg, white 0%, #f8fafc 100%);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h4 style="font-weight: 800; letter-spacing: -0.5px; display: flex; align-items: center; gap: 0.75rem; color: var(--secondary-color);">
                    <i class="fas fa-satellite-dish" style="color: var(--primary-color);"></i> New Node Configuration
                </h4>
                <button type="button" id="closeFormBtn" style="background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 1.1rem; transition: color 0.3s;" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#94a3b8'">
                    <i class="fas fa-times-circle"></i>
                </button>
            </div>
            
            <form method="POST" action="airports.php">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
                    <div class="form-group">
                        <label style="display: block; font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Airport Designator</label>
                        <input type="text" name="airport_name" style="width: 100%; padding: 0.85rem 1rem; border: 1px solid #e2e8f0; border-radius: 12px; font-weight: 600; font-size: 0.9rem;" placeholder="e.g. Heathrow Int'l" required>
                    </div>
                    <div class="form-group">
                        <label style="display: block; font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">City Coordinates</label>
                        <input type="text" name="city" style="width: 100%; padding: 0.85rem 1rem; border: 1px solid #e2e8f0; border-radius: 12px; font-weight: 600; font-size: 0.9rem;" placeholder="e.g. London" required>
                    </div>
                    <div class="form-group">
                        <label style="display: block; font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">Country / Region</label>
                        <input type="text" name="country" style="width: 100%; padding: 0.85rem 1rem; border: 1px solid #e2e8f0; border-radius: 12px; font-weight: 600; font-size: 0.9rem;" placeholder="e.g. UK" required>
                    </div>
                    <div class="form-group">
                        <label style="display: block; font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">IATA System Code</label>
                        <input type="text" name="airport_code" style="width: 100%; padding: 0.85rem 1rem; border: 1px solid #e2e8f0; border-radius: 12px; font-weight: 800; font-size: 1rem; text-transform: uppercase; letter-spacing: 2px; color: var(--primary-color);" placeholder="LHR" maxlength="3" required>
                    </div>
                </div>
                <div style="display: flex; justify-content: flex-end;">
                    <button type="submit" name="add_airport" style="background: var(--primary-color); color: white; border: none; padding: 1rem 2.5rem; border-radius: 14px; font-weight: 800; font-size: 0.9rem; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 20px rgba(59, 130, 246, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(59, 130, 246, 0.3)';">
                        Deploy Hub Configuration
                    </button>
                </div>
            </form>
        </div>

        <!-- Airport List -->
        <div class="premium-table-container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding: 0 0.5rem;">
                <h4 style="font-weight: 800; letter-spacing: -0.5px;">Aviation Ledger</h4>
                <div style="font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px;">
                    TOTAL HUBS: <span style="color: var(--primary-color);"><?php echo count($airports); ?></span>
                </div>
            </div>
            
            <div style="overflow-x: auto;">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th style="width: 15%;">Hub Identifier</th>
                            <th>Station Name</th>
                            <th>Geographic Location</th>
                            <th>Operational Status</th>
                            <th style="text-align: right;">System Options</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($airports as $ap): ?>
                        <tr>
                            <td>
                                <div style="width: 54px; height: 36px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 0.85rem; color: var(--secondary-color); border: 1px solid #e2e8f0; letter-spacing: 1px;">
                                    <?php echo htmlspecialchars($ap['airport_code']); ?>
                                </div>
                            </td>
                            <td style="font-weight: 700; color: var(--secondary-color); font-size: 0.95rem;">
                                <?php echo htmlspecialchars($ap['airport_name']); ?>
                            </td>
                            <td>
                                <div style="display: flex; flex-direction: column;">
                                    <span style="font-weight: 700; color: var(--text-primary); font-size: 0.85rem;"><?php echo htmlspecialchars($ap['city']); ?></span>
                                    <span style="font-size: 0.75rem; color: var(--text-secondary); font-weight: 600; text-transform: uppercase;"><?php echo htmlspecialchars($ap['country']); ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="status-pill status-confirmed" style="background: rgba(16, 185, 129, 0.08); color: #059669; font-size: 0.65rem; padding: 0.4rem 0.8rem;">ACTIVE NODE</span>
                            </td>
                            <td style="text-align: right;">
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Deleting this airport may affect related flights. Proceed?');">
                                    <input type="hidden" name="airport_id" value="<?php echo $ap['airport_id']; ?>">
                                    <button type="submit" name="delete_airport" style="background: rgba(239, 68, 68, 0.05); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.1); width: 36px; height: 36px; border-radius: 10px; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.background='#ef4444'; this.style.color='white';" onmouseout="this.style.background='rgba(239, 68, 68, 0.05)'; this.style.color='#ef4444';">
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
        const formDiv = document.getElementById('addAirportForm');

        toggleBtn.addEventListener('click', () => {
            if (formDiv.style.display === 'none') {
                formDiv.style.display = 'block';
                formDiv.classList.add('animate-up');
                toggleBtn.innerHTML = '<i class="fas fa-times-circle"></i> Cancel Registration';
                toggleBtn.style.color = '#ef4444';
                toggleBtn.style.borderColor = 'rgba(239, 68, 68, 0.2)';
            } else {
                formDiv.style.display = 'none';
                toggleBtn.innerHTML = '<i class="fas fa-plus-circle"></i> Register Hub';
                toggleBtn.style.color = 'var(--primary-color)';
                toggleBtn.style.borderColor = 'var(--primary-light)';
            }
        });

        closeBtn.addEventListener('click', () => {
            formDiv.style.display = 'none';
            toggleBtn.innerHTML = '<i class="fas fa-plus-circle"></i> Register Hub';
            toggleBtn.style.color = 'var(--primary-color)';
            toggleBtn.style.borderColor = 'var(--primary-light)';
        });
    });
</script>






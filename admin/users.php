<?php
require_once '../config/db.php';
require_once '../includes/header.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$message = '';
$error = '';

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_user'])) {
    $id = $_POST['user_id'];
    try {
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
        $message = "User account has been permanently removed.";
    } catch (PDOException $e) {
        $error = "Cannot delete user. They might have active bookings.";
    }
}

// Fetch Users with additional statistics
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();

// Statistics
$total_users = count($users);
$recent_users = $pdo->query("SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn();
$today_users = $pdo->query("SELECT COUNT(*) FROM users WHERE DATE(created_at) = CURDATE()")->fetchColumn();

// Get user booking counts
$user_bookings = [];
$booking_stmt = $pdo->query("SELECT user_id, COUNT(*) as booking_count FROM bookings GROUP BY user_id");
while ($row = $booking_stmt->fetch()) {
    $user_bookings[$row['user_id']] = $row['booking_count'];
}
?>

<div class="admin-container">
    <?php include 'includes/admin_sidebar.php'; ?>
    
    <div class="admin-content animate-up">
        <!-- Premium Page Header -->
        <div class="page-header">
            <div class="page-title">
                <h1>Passenger Directory</h1>
                <p>Manage registered accounts and monitor global traveler engagement.</p>
            </div>
            <div class="admin-search-wrapper" style="width: 320px;">
                <i class="fas fa-filter"></i>
                <input type="text" id="searchInput" placeholder="Filter manifest..." onkeyup="searchUsers()">
            </div>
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

        <!-- Statistics Overview -->
        <div class="dashboard-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
            <div class="stat-card-premium">
                <div class="icon-box" style="background: rgba(59, 130, 246, 0.1); color: var(--primary-color);">
                    <i class="fas fa-users"></i>
                </div>
                <p>Total Registered</p>
                <h3><?php echo number_format($total_users); ?></h3>
                <div style="font-size: 0.75rem; color: var(--text-secondary); font-weight: 700;">Global user base</div>
            </div>
            
            <div class="stat-card-premium">
                <div class="icon-box" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                    <i class="fas fa-user-plus"></i>
                </div>
                <p>Recent Growth</p>
                <h3><?php echo number_format($recent_users); ?></h3>
                <div style="font-size: 0.75rem; color: #10b981; font-weight: 700;">+ Past 30 Days</div>
            </div>

            <div class="stat-card-premium">
                <div class="icon-box" style="background: rgba(249, 115, 22, 0.1); color: #f97316;">
                    <i class="fas fa-bolt"></i>
                </div>
                <p>Daily Traffic</p>
                <h3><?php echo number_format($today_users); ?></h3>
                <div style="font-size: 0.75rem; color: var(--text-secondary); font-weight: 700;">Joined within 24h</div>
            </div>
        </div>

        <!-- Passengers List -->
        <div class="premium-table-container">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; padding: 0 0.5rem;">
                <h4 style="font-weight: 800; letter-spacing: -0.5px;">Passenger Manifest</h4>
                <div style="font-size: 0.7rem; font-weight: 800; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px;">
                    Displaying <span style="color: var(--primary-color);" id="userCount"><?php echo count($users); ?></span> Entities
                </div>
            </div>
            
            <table class="premium-table" id="usersTable">
                <thead>
                    <tr>
                        <th style="width: 35%;">Identity & Profile</th>
                        <th>Connection Info</th>
                        <th>Usage</th>
                        <th>Onboarded</th>
                        <th style="text-align: right;">Operations</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): 
                        $initials = strtoupper(substr($u['name'], 0, 1) . (explode(' ', $u['name'])[1][0] ?? ''));
                        $booking_count = $user_bookings[$u['id']] ?? 0;
                        $days_ago = floor((time() - strtotime($u['created_at'])) / 86400);
                    ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <div style="width: 44px; height: 44px; background: #f1f5f9; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-weight: 800; color: var(--primary-color);">
                                    <?php echo $initials ?: 'U'; ?>
                                </div>
                                <div>
                                    <div class="user-name" style="font-weight: 700; color: var(--secondary-color); font-size: 0.95rem;"><?php echo htmlspecialchars($u['name']); ?></div>
                                    <div class="user-email" style="font-size: 0.75rem; color: var(--text-secondary);"><?php echo htmlspecialchars($u['email']); ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-size: 0.85rem; font-weight: 600; color: var(--text-primary); display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-phone-alt" style="font-size: 0.7rem; color: #94a3b8;"></i>
                                <?php echo htmlspecialchars($u['phone'] ?: 'N/A'); ?>
                            </div>
                        </td>
                        <td>
                            <?php if ($booking_count > 0): ?>
                                <span class="status-pill status-confirmed" style="font-size: 0.7rem;">
                                    <?php echo $booking_count; ?> Booking<?php echo $booking_count > 1 ? 's' : ''; ?>
                                </span>
                            <?php else: ?>
                                <span style="font-size: 0.7rem; color: #94a3b8; font-weight: 700; text-transform: uppercase;">Idle</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="font-weight: 700; font-size: 0.85rem; color: var(--text-primary);">
                                <?php echo date('M d, Y', strtotime($u['created_at'])); ?>
                            </div>
                            <div style="font-size: 0.7rem; color: var(--text-secondary); font-weight: 600;">
                                <?php echo $days_ago == 0 ? 'Today' : ($days_ago == 1 ? 'Yesterday' : "$days_ago days ago"); ?>
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <form method="POST" onsubmit="return confirm('WARNING: Are you sure you want to permanently delete this user account?');" style="display: inline-block;">
                                <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                <button type="submit" name="delete_user" style="background: rgba(239, 68, 68, 0.05); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.1); width: 36px; height: 36px; border-radius: 10px; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.background='#ef4444'; this.style.color='white';" onmouseout="this.style.background='rgba(239, 68, 68, 0.05)'; this.style.color='#ef4444';">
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

<script>
function searchUsers() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('usersTable');
    const rows = table.getElementsByTagName('tr');
    let vcount = 0;

    for (let i = 1; i < rows.length; i++) {
        const nameCell = rows[i].querySelector('.user-name');
        const emailCell = rows[i].querySelector('.user-email');
        if (nameCell && emailCell) {
            const text = (nameCell.textContent + emailCell.textContent).toLowerCase();
            if (text.includes(filter)) {
                rows[i].style.display = '';
                vcount++;
            } else {
                rows[i].style.display = 'none';
            }
        }
    }
    document.getElementById('userCount').innerText = vcount;
}
</script>

<?php include '../includes/footer.php'; ?>

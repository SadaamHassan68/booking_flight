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
// Handle Add/Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_user'])) {
        $username = trim($_POST['name']); // Form likely sends 'name' now or should
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $password = $_POST['password'];

        if (empty($username) || empty($email) || empty($password)) {
            $error = "Name, Email and Password are required.";
        } else {
            // Check if email exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->rowCount() > 0) {
                $error = "Email is already registered.";
            } else {
                try {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$username, $email, $phone, $hashed_password]);
                    $message = "User added successfully!";
                } catch (PDOException $e) {
                    $error = "Error: " . $e->getMessage();
                }
            }
        }
    } elseif (isset($_POST['delete_user'])) {
        $id = $_POST['user_id']; // Keep as user_id from form hidden input
        try {
            // Note: In a real app, you might want to check for existing bookings before deleting
            $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
            $message = "User deleted successfully!";
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}

// Fetch Users with additional statistics
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();

// Calculate statistics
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

<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: linear-gradient(135deg, var(--primary-color) 0%, #0052A3 100%);
        padding: 2rem;
        border-radius: var(--radius-md);
        color: #fff;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 102, 204, 0.3);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 3s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }

    .stat-card.green {
        background: linear-gradient(135deg, #10B981 0%, #059669 100%);
    }

    .stat-card.orange {
        background: linear-gradient(135deg, #FF6B35 0%, #F97316 100%);
    }

    .stat-icon {
        font-size: 2.5rem;
        opacity: 0.9;
        margin-bottom: 1rem;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .users-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .search-box {
        position: relative;
        flex: 1;
        max-width: 400px;
    }

    .search-box input {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 3rem;
        border: 2px solid var(--border-color);
        border-radius: 50px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .search-box input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(0, 102, 204, 0.1);
        outline: none;
    }

    .search-box i {
        position: absolute;
        left: 1.25rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
    }

    .user-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .user-table thead th {
        background: #F8FAFC;
        padding: 1rem 1.5rem;
        text-align: left;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--text-secondary);
        border-bottom: 2px solid var(--border-color);
    }

    .user-table tbody tr {
        transition: all 0.2s ease;
        border-bottom: 1px solid var(--border-color);
    }

    .user-table tbody tr:hover {
        background: #F8FAFC;
        transform: scale(1.01);
    }

    .user-table tbody td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
    }

    .user-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), #0099FF);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 800;
        font-size: 1.1rem;
        margin-right: 1rem;
        flex-shrink: 0;
    }

    .user-info {
        display: flex;
        align-items: center;
    }

    .user-details {
        flex: 1;
    }

    .user-name {
        font-weight: 700;
        font-size: 1rem;
        color: var(--secondary-color);
        margin-bottom: 0.25rem;
    }

    .user-email {
        font-size: 0.85rem;
        color: var(--text-secondary);
    }

    .badge {
        display: inline-block;
        padding: 0.35rem 0.75rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-success {
        background: #D1FAE5;
        color: #065F46;
    }

    .badge-info {
        background: #DBEAFE;
        color: #1E40AF;
    }

    .action-btn {
        background: none;
        border: none;
        padding: 0.5rem 1rem;
        cursor: pointer;
        border-radius: 8px;
        transition: all 0.2s ease;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .action-btn:hover {
        background: #FEE2E2;
        color: #DC2626;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-icon {
        font-size: 4rem;
        color: var(--text-secondary);
        opacity: 0.3;
        margin-bottom: 1.5rem;
    }
</style>

<div class="admin-container">
    <?php include 'includes/admin_sidebar.php'; ?>
    
    <div class="admin-content">
        <h1 style="margin-bottom: 2rem;">
            <i class="fas fa-users" style="color: var(--primary-color); margin-right: 0.5rem;"></i>
            Passenger Management
        </h1>

        <?php if ($message): ?> 
            <div class="alert alert-success" style="margin-bottom: 1.5rem;">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
            </div> 
        <?php endif; ?>
        
        <?php if ($error): ?> 
            <div class="alert alert-error" style="margin-bottom: 1.5rem;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div> 
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-value"><?php echo number_format($total_users); ?></div>
                <div class="stat-label">Total Passengers</div>
            </div>

            <div class="stat-card green">
                <div class="stat-icon"><i class="fas fa-user-plus"></i></div>
                <div class="stat-value"><?php echo number_format($recent_users); ?></div>
                <div class="stat-label">New This Month</div>
            </div>

            <div class="stat-card orange">
                <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
                <div class="stat-value"><?php echo number_format($today_users); ?></div>
                <div class="stat-label">Joined Today</div>
            </div>
        </div>

        <!-- Users Table Card -->
        <div class="card" style="padding: 0; overflow: hidden;">
            <div class="users-header" style="padding: 2rem 2rem 1.5rem;">
                <div>
                    <h3 style="margin: 0 0 0.5rem 0; font-size: 1.5rem;">
                        Registered Passengers
                    </h3>
                    <p style="margin: 0; color: var(--text-secondary); font-size: 0.9rem;">
                        Manage and view all registered users
                    </p>
                </div>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Search by name or email..." onkeyup="searchUsers()">
                </div>
            </div>

            <?php if (count($users) > 0): ?>
            <div style="overflow-x: auto;">
                <table class="user-table" id="usersTable">
                    <thead>
                        <tr>
                            <th>Passenger</th>
                            <th>Contact</th>
                            <th>Bookings</th>
                            <th>Joined</th>
                            <th style="text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): 
                            $initials = strtoupper(substr($u['name'], 0, 2));
                            $booking_count = $user_bookings[$u['id']] ?? 0;
                            $days_ago = floor((time() - strtotime($u['created_at'])) / 86400);
                        ?>
                        <tr>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar"><?php echo $initials; ?></div>
                                    <div class="user-details">
                                        <div class="user-name"><?php echo htmlspecialchars($u['name']); ?></div>
                                        <div class="user-email">
                                            <i class="fas fa-envelope" style="margin-right: 0.25rem;"></i>
                                            <?php echo htmlspecialchars($u['email']); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php if (!empty($u['phone'])): ?>
                                    <i class="fas fa-phone" style="color: var(--primary-color); margin-right: 0.5rem;"></i>
                                    <?php echo htmlspecialchars($u['phone']); ?>
                                <?php else: ?>
                                    <span style="color: var(--text-secondary); font-style: italic;">Not provided</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($booking_count > 0): ?>
                                    <span class="badge badge-success">
                                        <i class="fas fa-ticket-alt"></i> <?php echo $booking_count; ?> Booking<?php echo $booking_count > 1 ? 's' : ''; ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-info">No Bookings</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: var(--secondary-color);">
                                    <?php echo date('M d, Y', strtotime($u['created_at'])); ?>
                                </div>
                                <div style="font-size: 0.8rem; color: var(--text-secondary);">
                                    <?php 
                                    if ($days_ago == 0) echo 'Today';
                                    elseif ($days_ago == 1) echo 'Yesterday';
                                    else echo $days_ago . ' days ago';
                                    ?>
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <form method="POST" onsubmit="return confirm('⚠️ Delete user: <?php echo htmlspecialchars($u['name']); ?>?\n\nThis action cannot be undone.');" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                    <button type="submit" name="delete_user" class="action-btn" title="Delete User">
                                        <i class="fas fa-trash-alt"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-users-slash"></i>
                </div>
                <h3 style="color: var(--secondary-color); margin-bottom: 0.5rem;">No Passengers Yet</h3>
                <p style="color: var(--text-secondary);">
                    Users can register through the website to book flights
                </p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function searchUsers() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toLowerCase();
    const table = document.getElementById('usersTable');
    const rows = table.getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) {
        const nameCell = rows[i].getElementsByClassName('user-name')[0];
        const emailCell = rows[i].getElementsByClassName('user-email')[0];
        
        if (nameCell && emailCell) {
            const nameText = nameCell.textContent || nameCell.innerText;
            const emailText = emailCell.textContent || emailCell.innerText;
            
            if (nameText.toLowerCase().indexOf(filter) > -1 || emailText.toLowerCase().indexOf(filter) > -1) {
                rows[i].style.display = '';
            } else {
                rows[i].style.display = 'none';
            }
        }
    }
}
</script>

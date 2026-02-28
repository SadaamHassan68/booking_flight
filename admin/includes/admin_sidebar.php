<script>
    // Immediate scroll reset to prevent "jumping" during page load
    if ('scrollRestoration' in history) {
        history.scrollRestoration = 'manual';
    }
    window.scrollTo(0, 0);
</script>

<?php 
// Automatically set $current_page if not defined
if (!isset($current_page)) {
    $current_page = basename($_SERVER['PHP_SELF']);
}
?>

<div class="admin-sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo-icon" style="background: white; color: var(--admin-sidebar-bg); border-radius: 8px; width: 32px; height: 32px; box-shadow: none;">
            <i class="fas fa-plane"></i>
        </div>
        <div class="sidebar-brand">
            <div style="font-weight: 800; color: #ffffff; font-size: 1.1rem; line-height: 1;">Daalo</div>
            <div style="font-size: 0.6rem; color: rgba(255, 255, 255, 0.7); margin-top: 2px;">Aviation Admin</div>
        </div>
    </div>
    
    <div class="sidebar-menu">
        <div style="padding: 1rem; font-size: 0.65rem; font-weight: 700; color: rgba(255, 255, 255, 0.5); text-transform: uppercase; letter-spacing: 1px;">Main Navigation</div>
        
        <a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-th-large"></i> <span>Dashboard</span>
        </a>
        <a href="reports.php" class="<?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-bar"></i> <span>Reports</span>
        </a>

        <div style="padding: 1.5rem 1rem 0.5rem; font-size: 0.65rem; font-weight: 700; color: rgba(255, 255, 255, 0.5); text-transform: uppercase; letter-spacing: 1px;">Fleet Operations</div>
        
        <a href="airports.php" class="<?php echo $current_page == 'airports.php' ? 'active' : ''; ?>">
            <i class="fas fa-building"></i> <span>Airports</span>
        </a>
        <a href="flights.php" class="<?php echo $current_page == 'flights.php' ? 'active' : ''; ?>">
            <i class="fas fa-plane"></i> <span>Flights</span>
        </a>
        <a href="schedules.php" class="<?php echo $current_page == 'schedules.php' ? 'active' : ''; ?>">
            <i class="fas fa-calendar-alt"></i> <span>Schedules</span>
        </a>
        <a href="users.php" class="<?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i> <span>Users</span>
        </a>

        <div style="padding: 1.5rem 1rem 0.5rem; font-size: 0.65rem; font-weight: 700; color: rgba(255, 255, 255, 0.5); text-transform: uppercase; letter-spacing: 1px;">Customer Care</div>
        
        <a href="bookings.php" class="<?php echo $current_page == 'bookings.php' ? 'active' : ''; ?>">
            <i class="fas fa-ticket-alt"></i> <span>Bookings</span>
        </a>
        
        <div style="margin-top: auto; padding: 1rem;">
            <a href="../auth/logout.php" style="background: rgba(255,255,255,0.1); border-radius: 8px; justify-content: center; gap: 0.5rem;">
                <i class="fas fa-sign-out-alt"></i> <span style="font-size: 0.8rem;">Logout</span>
            </a>
        </div>
    </div>
</div>

<div class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()">
    <i class="fas fa-chevron-left"></i>
</div>

<script>
function toggleSidebar() {
    const sidebar = document.querySelector('.admin-sidebar');
    const content = document.querySelector('.admin-content');
    const toggle = document.getElementById('sidebarToggle');
    
    sidebar.classList.toggle('collapsed');
    if (content) content.classList.toggle('expanded');
    toggle.classList.toggle('collapsed');
    
    localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
}

document.addEventListener('DOMContentLoaded', () => {
    // Force another scroll reset after DOM is ready
    window.scrollTo(0, 0);
    
    if (localStorage.getItem('sidebarCollapsed') === 'true') {
        const sidebar = document.querySelector('.admin-sidebar');
        const content = document.querySelector('.admin-content');
        const toggle = document.getElementById('sidebarToggle');
        
        if (sidebar) sidebar.classList.add('collapsed');
        if (content) content.classList.add('expanded');
        if (toggle) toggle.classList.add('collapsed');
    }
});
</script>

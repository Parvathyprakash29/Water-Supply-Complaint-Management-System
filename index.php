<?php 
require 'db_config.php';
require 'header.php'; 

$users_count = 0;
$areas_count = 0;
$complaints_count = 0;
$pending_count = 0;
$resolved_count = 0;

try {
    $users_count = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'] ?? 0;
    $areas_count = $conn->query("SELECT COUNT(*) as count FROM areas")->fetch_assoc()['count'] ?? 0;
    $complaints_count = $conn->query("SELECT COUNT(*) as count FROM complaints")->fetch_assoc()['count'] ?? 0;
    $pending_count = $conn->query("SELECT COUNT(*) as count FROM complaints WHERE status != 'Resolved'")->fetch_assoc()['count'] ?? 0;
    $resolved_count = $conn->query("SELECT COUNT(*) as count FROM complaints WHERE status = 'Resolved'")->fetch_assoc()['count'] ?? 0;
} catch (Exception $e) {
    // DB not connected or tables not created
}
?>

<div class="card" style="text-align: center; padding: 3rem 2rem;">
    <h1 style="font-size: 2.5rem; margin-bottom: 1rem;"><ion-icon name="water" style="color: var(--accent); vertical-align: middle;"></ion-icon> Welcome to AquaFlow</h1>
    <p style="font-size: 1.1rem; max-width: 800px; margin: 0 auto;">
        An intelligent and structured platform to efficiently record and manage water supply complaints. 
        Keep track of area schedules, user details, and ensure timely resolution of problems.
    </p>
    <?php if ($users_count == 0 && $areas_count == 0 && $complaints_count == 0): ?>
        <br>
        <a href="init_db.php" class="btn" style="background:var(--success); color:#fff;">Initialize Database</a>
    <?php endif; ?>
</div>

<div class="grid">
    <div class="card" style="text-align: center;">
        <ion-icon name="people" style="font-size: 3.5rem; color: var(--accent);"></ion-icon>
        <h2 style="font-size: 2.5rem; margin: 0.5rem 0;"><?php echo $users_count; ?></h2>
        <p>Registered Residents</p>
        <a href="users.php" class="btn" style="margin-top: 1.5rem; width: 100%;">Manage Users</a>
    </div>
    
    <div class="card" style="text-align: center;">
        <ion-icon name="map" style="font-size: 3.5rem; color: var(--success);"></ion-icon>
        <h2 style="font-size: 2.5rem; margin: 0.5rem 0;"><?php echo $areas_count; ?></h2>
        <p>Areas Tracked</p>
        <a href="areas.php" class="btn" style="margin-top: 1.5rem; width: 100%; background: var(--success);">Manage Areas</a>
    </div>
    
    <div class="card" style="text-align: center;">
        <ion-icon name="alert-circle" style="font-size: 3.5rem; color: var(--warning);"></ion-icon>
        <h2 style="font-size: 2.5rem; margin: 0.5rem 0;"><?php echo $pending_count; ?> / <?php echo $complaints_count; ?></h2>
        <p>Pending / Total Complaints</p>
        <a href="complaints.php" class="btn" style="margin-top: 1.5rem; width: 100%; background: var(--warning); color: #000;">View Complaints</a>
    </div>
    
    <div class="card" style="text-align: center;">
        <ion-icon name="checkmark-circle" style="font-size: 3.5rem; color: var(--accent);"></ion-icon>
        <h2 style="font-size: 2.5rem; margin: 0.5rem 0;"><?php echo $resolved_count; ?></h2>
        <p>Resolved Issues</p>
        <a href="complaints.php" class="btn" style="margin-top: 1.5rem; width: 100%;"><ion-icon name="eye"></ion-icon> Details</a>
    </div>
</div>

<?php require 'footer.php'; ?>

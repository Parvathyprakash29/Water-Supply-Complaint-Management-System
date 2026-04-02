<?php 
require 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_area'])) {
    $name = $_POST['area_name'];
    $pincode = $_POST['pincode'];
    $schedule = $_POST['supply_schedule'];
    $status = $_POST['status'];

    try {
        $stmt = $conn->prepare("INSERT INTO areas (area_name, pincode, supply_schedule, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $pincode, $schedule, $status);
        if($stmt->execute()){
            $success = "Area saved successfully.";
        } else {
            $error = "Error adding area: " . $conn->error;
        }
    } catch (Exception $e) {
        $error = "Error: Area might already exist.";
    }
}

// Handle delete
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $del_id = $_POST['delete_id'];
    $conn->query("DELETE FROM areas WHERE id = $del_id");
    $success = "Area deleted.";
}

require 'header.php'; 
?>

<div class="grid">
    <div class="card">
        <h2><ion-icon name="navigate"></ion-icon> Configure Areas</h2>
        <?php if(isset($success)) echo "<div style='background:rgba(34,197,94,0.1); color:var(--success); padding:1rem; border-radius:8px; margin-bottom:1rem;'>$success</div>"; ?>
        <?php if(isset($error)) echo "<div style='background:rgba(239,68,68,0.1); color:var(--danger); padding:1rem; border-radius:8px; margin-bottom:1rem;'>$error</div>"; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Area / Sector Name</label>
                <input type="text" name="area_name" required placeholder="Sector 14">
            </div>
            <div class="form-group">
                <label>Postal Code / Pincode</label>
                <input type="text" name="pincode" required placeholder="10001">
            </div>
            <div class="form-group">
                <label>Supply Schedule</label>
                <input type="text" name="supply_schedule" required placeholder="Morning 6:00 AM - 8:00 AM">
            </div>
            <div class="form-group">
                <label>Current Status</label>
                <select name="status" required>
                    <option value="Normal">🟢 Normal Supply</option>
                    <option value="Interrupted">🔴 Interrupted Pipeline</option>
                    <option value="Maintenance">🚧 Maintenance Mode</option>
                </select>
            </div>
            <button type="submit" name="add_area" style="background:var(--success); color:#fff;"><ion-icon name="checkbox-outline"></ion-icon> Save Record</button>
        </form>
    </div>

    <div class="card" style="overflow-x: auto;">
        <h2><ion-icon name="map"></ion-icon> Zonal Distribution</h2>
        <table>
            <thead>
                <tr>
                    <th>Location ID</th>
                    <th>Area Details</th>
                    <th>Timings</th>
                    <th>State</th>
                    <th>Del</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    $result = $conn->query("SELECT * FROM areas ORDER BY area_name ASC");
                    if($result && $result->num_rows > 0){
                        while($row = $result->fetch_assoc()){
                            $badge = 'status-resolved';
                            if($row['status'] == 'Interrupted') $badge = 'status-pending';
                            if($row['status'] == 'Maintenance') $badge = 'status-inprogress';
                            
                            echo "<tr>
                                <td>#L-{$row['id']}</td>
                                <td><strong>{$row['area_name']}</strong> [{$row['pincode']}]</td>
                                <td>{$row['supply_schedule']}</td>
                                <td><span class='status-badge {$badge}'>{$row['status']}</span></td>
                                <td>
                                    <form method='POST' style='margin:0;' onsubmit=\"return confirm('Delete this area and all its complaints?');\">
                                        <input type='hidden' name='delete_id' value='{$row['id']}'>
                                        <button type='submit' style='background:var(--danger); padding:0.4rem 0.8rem; font-size:0.8rem;'><ion-icon name='trash'></ion-icon></button>
                                    </form>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No regions set up. Add your first area pipeline schedule.</td></tr>";
                    }
                } catch (Exception $e) {
                     echo "<tr><td colspan='5'>Error retrieving details. Make sure you initialize the database.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'footer.php'; ?>

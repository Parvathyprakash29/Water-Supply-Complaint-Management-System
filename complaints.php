<?php 
require 'db_config.php';

// Handle adding complaint
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_complaint'])) {
    $user_id = $_POST['user_id'];
    $area_id = $_POST['area_id'];
    $type = $_POST['complaint_type'];
    $desc = $_POST['description'];

    try {
        $stmt = $conn->prepare("INSERT INTO complaints (user_id, area_id, complaint_type, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $user_id, $area_id, $type, $desc);
        if($stmt->execute()){
            $success = "Complaint lodged successfully. Engineers have been notified.";
        } else {
            $error = "Error registering complaint: " . $conn->error;
        }
    } catch (Exception $e) {
         $error = "Database constraint violation.";
    }
}

// Handle updating status
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $comp_id = $_POST['complaint_id'];
    $new_status = $_POST['new_status'];
    
    $stmt = $conn->prepare("UPDATE complaints SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $comp_id);
    if($stmt->execute()){
        $success = "Resolution status updated.";
    }
}

require 'header.php'; 
?>

<div class="card" style="margin-bottom: 2rem;">
    <h2><ion-icon name="alert-circle"></ion-icon> Lodge a Complaint</h2>
    <?php if(isset($success)) echo "<div style='background:rgba(34,197,94,0.1); color:var(--success); padding:1rem; border-radius:8px; margin-bottom:1rem;'>$success</div>"; ?>
    <?php if(isset($error)) echo "<div style='background:rgba(239,68,68,0.1); color:var(--danger); padding:1rem; border-radius:8px; margin-bottom:1rem;'>$error</div>"; ?>
    
    <form method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
        <div class="form-group">
            <label>Resident (Who is reporting?)</label>
            <select name="user_id" required>
                <option value="">-- Choose Name --</option>
                <?php
                try {
                    $users = $conn->query("SELECT id, full_name, phone FROM users ORDER BY full_name");
                    if($users) while($u = $users->fetch_assoc()) echo "<option value='{$u['id']}'>{$u['full_name']} ({$u['phone']})</option>";
                } catch(Exception $e) {}
                ?>
            </select>
        </div>
        <div class="form-group">
            <label>Affected Locality</label>
            <select name="area_id" required>
                <option value="">-- Area Name --</option>
                <?php
                $areas = $conn->query("SELECT id, area_name, pincode FROM areas ORDER BY area_name");
                if($areas) while($a = $areas->fetch_assoc()) echo "<option value='{$a['id']}'>{$a['area_name']} / {$a['pincode']}</option>";
                ?>
            </select>
        </div>
        <div class="form-group">
            <label>Nature of the Problem</label>
            <select name="complaint_type" required>
                <option value="No Water Supply">🚫 No Water Supply</option>
                <option value="Low Pressure">⬇️ Low Pressure</option>
                <option value="Contaminated / Dirty Water">🦠 Contaminated / Dirty Water</option>
                <option value="Main Pipe Leakage">💧 Main Pipe Leakage</option>
                <option value="Billing / Meter Issue">🧾 Billing / Meter Issue</option>
                <option value="Other">❓ Other (Describe Below)</option>
            </select>
        </div>
        <div class="form-group" style="grid-column: 1 / -1;">
            <label>Detailed Observations (Optional)</label>
            <textarea name="description" rows="3" placeholder="Explain the symptoms... E.g., How long it has been going on?"></textarea>
        </div>
        <div class="form-group" style="grid-column: 1 / -1;">
            <button type="submit" name="add_complaint" style="background:var(--warning); color:#000; font-size:1.1rem;"><ion-icon name="send"></ion-icon> Submit Ticket to Tech Team</button>
        </div>
    </form>
</div>

<div class="card" style="overflow-x: auto;">
    <h2><ion-icon name="clipboard"></ion-icon> Complete Log</h2>
    <table>
        <thead>
            <tr>
                <th>Ticket#</th>
                <th>Opened By</th>
                <th>Location</th>
                <th>Anomaly Type</th>
                <th>Timestamp</th>
                <th>Resolution Status</th>
                <th>Admin Override</th>
            </tr>
        </thead>
        <tbody>
            <?php
            try {
                $query = "
                    SELECT c.id, c.complaint_type, c.status, c.created_at, u.full_name, a.area_name 
                    FROM complaints c 
                    JOIN users u ON c.user_id = u.id 
                    JOIN areas a ON c.area_id = a.id
                    ORDER BY c.status DESC, c.id DESC
                ";
                $result = $conn->query($query);
                if($result && $result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        $badge = 'status-pending';
                        if($row['status'] == 'Resolved') $badge = 'status-resolved';
                        if($row['status'] == 'In Progress') $badge = 'status-inprogress';
                        
                        echo "<tr>
                            <td><strong>T-#{$row['id']}</strong></td>
                            <td>{$row['full_name']}</td>
                            <td>{$row['area_name']}</td>
                            <td>{$row['complaint_type']}</td>
                            <td>" . date('M j, Y h:i A', strtotime($row['created_at'])) . "</td>
                            <td><span class='status-badge {$badge}'>{$row['status']}</span></td>
                            <td>
                                <form method='POST' style='display:flex; gap:0.5rem; margin-top:0;'>
                                    <input type='hidden' name='complaint_id' value='{$row['id']}'>
                                    <select name='new_status' style='padding:0.4rem; max-width:120px; font-size:0.8rem;' onchange='this.form.submit()'>
                                        <option value='Pending' ".($row['status']=='Pending'?'selected':'').">Pending</option>
                                        <option value='In Progress' ".($row['status']=='In Progress'?'selected':'').">In Progress</option>
                                        <option value='Resolved' ".($row['status']=='Resolved'?'selected':'').">Resolved</option>
                                    </select>
                                    <input type='hidden' name='update_status' value='1'>
                                </form>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='7'>System is clear. No complaints logged yet.</td></tr>";
                }
            } catch (Exception $e) {
                echo "<tr><td colspan='7'>Database not configured properly. Try running initialization.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php require 'footer.php'; ?>

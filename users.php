<?php 
require 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_user'])) {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    try {
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, address) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $phone, $address);
        if($stmt->execute()){
            $success = "User registered successfully.";
        } else {
            $error = "Error adding user: " . $conn->error;
        }
    } catch (Exception $e) {
        $error = "Error: Email might already be registered.";
    }
}

// Handle delete
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $del_id = $_POST['delete_id'];
    $conn->query("DELETE FROM users WHERE id = $del_id");
    $success = "User deleted.";
}

require 'header.php'; 
?>

<div class="grid">
    <div class="card">
        <h2><ion-icon name="person-add"></ion-icon> Register New User</h2>
        <?php if(isset($success)) echo "<div style='background:rgba(34,197,94,0.1); color:var(--success); padding:1rem; border-radius:8px; margin-bottom:1rem;'>$success</div>"; ?>
        <?php if(isset($error)) echo "<div style='background:rgba(239,68,68,0.1); color:var(--danger); padding:1rem; border-radius:8px; margin-bottom:1rem;'>$error</div>"; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required placeholder="John Doe">
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required placeholder="john@example.com">
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" required placeholder="+1 234 567 8900">
            </div>
            <div class="form-group">
                <label>Home Address / Flat No.</label>
                <textarea name="address" rows="3" required placeholder="Apt 4B, Building Name..."></textarea>
            </div>
            <button type="submit" name="add_user"><ion-icon name="save"></ion-icon> Register User</button>
        </form>
    </div>

    <div class="card" style="overflow-x: auto;">
        <h2><ion-icon name="list"></ion-icon> Registered Users</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    $result = $conn->query("SELECT * FROM users ORDER BY id DESC LIMIT 50");
                    if($result && $result->num_rows > 0){
                        while($row = $result->fetch_assoc()){
                            echo "<tr>
                                <td>#{$row['id']}</td>
                                <td><strong>{$row['full_name']}</strong></td>
                                <td>{$row['phone']}</td>
                                <td>{$row['email']}</td>
                                <td>
                                    <form method='POST' style='margin:0;' onsubmit=\"return confirm('Delete this user?');\">
                                        <input type='hidden' name='delete_id' value='{$row['id']}'>
                                        <button type='submit' style='background:var(--danger); padding:0.4rem 0.8rem; font-size:0.8rem;'><ion-icon name='trash'></ion-icon></button>
                                    </form>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No users found. Start by registering above.</td></tr>";
                    }
                } catch (Exception $e) {
                     echo "<tr><td colspan='5'>Error retrieving data. Did you <a href='init_db.php'>initialize the db</a>?</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'footer.php'; ?>

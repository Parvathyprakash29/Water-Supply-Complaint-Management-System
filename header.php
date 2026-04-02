<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaFlow - Water Supply Complaint System</title>
    <link rel="stylesheet" href="style.css">
    <!-- Ionicons for beautiful icons -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="navbar-brand">
            <ion-icon name="water-outline"></ion-icon> AquaFlow
        </a>
        <div class="nav-links">
            <?php
            $current_page = basename($_SERVER['PHP_SELF']);
            ?>
            <a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="users.php" class="<?= $current_page == 'users.php' ? 'active' : '' ?>">Users</a>
            <a href="areas.php" class="<?= $current_page == 'areas.php' ? 'active' : '' ?>">Areas</a>
            <a href="complaints.php" class="<?= $current_page == 'complaints.php' ? 'active' : '' ?>">Complaints</a>
        </div>
    </nav>
    <div class="container">

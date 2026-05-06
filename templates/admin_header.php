<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/theme.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .nav-item{
            margin-right: 20px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg top-nav">
        <a class="navbar-brand" href="index.php">NextGen Admin</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a href="index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                        <i class="fas fa-tachometer-alt"></i>   💻Dashboard    
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage_buses.php" class="nav-link <?php echo ($current_page == 'manage_buses.php') ? 'active' : ''; ?>">
                        <i class="fas fa-bus"></i>   🚐Buses    
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage_users.php" class="nav-link <?php echo ($current_page == 'manage_users.php') ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i>   👥Users    
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage_bookings.php" class="nav-link <?php echo ($current_page == 'manage_bookings.php') ? 'active' : ''; ?>">
                        <i class="fas fa-ticket-alt"></i>   🎟️Bookings    
                    </a>
                </li>
                <li class="nav-item">
                    <a href="manage_cities.php" class="nav-link <?php echo ($current_page == 'manage_cities.php') ? 'active' : ''; ?>">
                        <i class="fas fa-city"></i>    🏬Cities    
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="../logout.php" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i>   Logout ➜]
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    <div class="main-content">
        <div class="main-header">
            <h2>  </h2>
        </div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Next Gen </title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/theme.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php" style="color: #ee3d3dff; font-weight: 700; font-size:xx-large;">🚌Next Gen </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item" style="margin-left: 15px;">
                        <a class="nav-link" href="index.php" style="font-size:large;">  🏠Home  </a>
                    </li>
                    <li class="nav-item" style="margin-left: 15px;">
                        <a class="nav-link" href="search.php" style="font-size:large;">  🔍Search  </a>
                    </li>
                    <?php if (isset($_SESSION['user'])) : ?>
                        <li class="nav-item" style="margin-left: 15px;">
                            <a class="nav-link" href="profile.php" style="font-size:large;">  🪪Profile  </a>
                        </li>
                        <li class="nav-item"  style="margin-left: 15px;">
                            <a class="nav-link" href="my_bookings.php" style="font-size:large;">  🎟️My Bookings  </a>
                        </li>
                       <li class="nav-item" style="margin-left: 100px;">
                            <a class="nav-link" href="logout.php" style="font-size:large;">⏻Logout </a>
                        </li>
                    <?php else : ?>
                        <li class="nav-item" style="margin-left: 15px;">
                            <a class="nav-link" href="login.php" style="font-size:large;">Login ➜]</a>
                        </li>
                        <li class="nav-item" style="margin-left: 15px;">
                            <a class="nav-link" href="register.php" style="font-size:large;"> Register ➡️</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <div style="width:100%">
